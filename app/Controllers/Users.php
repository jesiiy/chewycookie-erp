<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PermissionModel;
use App\Models\ActivityLogModel;

class Users extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        
        $data['users'] = $userModel->select('users.*, COUNT(user_permissions.user_id) as permission_count')
            ->join('user_permissions', 'user_permissions.user_id = users.id', 'left')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();
        
        $data['title'] = 'User Management';
        return view('users/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Create User';
        return view('users/create', $data);
    }

    public function store()
    {
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();
        
        // Get all POST data for debugging
        $postData = $this->request->getPost();
        
        $validation = [
            'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'full_name' => 'required|min_length[3]|max_length[255]',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'role' => 'required|in_list[admin,manager,accountant,warehouse,employee]',
        ];

        if (!$this->validate($validation)) {
            $errors = $this->validator->getErrors();
            
            // Debug: Log the errors
            log_message('error', 'User creation validation errors: ' . print_r($errors, true));
            log_message('error', 'POST data: ' . print_r($postData, true));
            
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role'),
            'is_active' => 1,
        ];

        // Debug: Log the data being inserted
        log_message('info', 'User data to insert: ' . print_r($data, true));
        
        if ($userModel->insert($data)) {
            $userId = $userModel->getInsertID();
            
            // Assign role-based permissions
            $this->assignRolePermissions($userId, $data['role']);
            
            // Log activity
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'create',
                'user',
                'Created user: ' . $data['username']
            );
            
            return redirect()->to('/users')->with('success', 'User created successfully');
        } else {
            // Debug: Log database error
            log_message('error', 'Failed to insert user. Database error: ' . print_r($userModel->errors(), true));
        }

        return redirect()->back()->with('error', 'Failed to create user');
    }

    public function edit($id)
    {
        $userModel = new UserModel();
        $permissionModel = new PermissionModel();
        
        $data['user'] = $userModel->find($id);
        
        if (!$data['user']) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        $data['user_permissions'] = $permissionModel->getUserPermissions($id);
        $data['all_permissions'] = $permissionModel->getPermissionsByModule();
        $data['title'] = 'Edit User';
        
        return view('users/edit', $data);
    }

    public function update($id)
    {
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();
        
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }

        $validation = [
            'username' => "required|min_length[3]|max_length[100]|is_unique[users.username,id,$id]",
            'email' => "required|valid_email|is_unique[users.email,id,$id]",
            'full_name' => 'required|min_length[3]|max_length[255]',
            'role' => 'required|in_list[admin,manager,accountant,warehouse,employee]',
        ];

        // Only validate password if it's being changed
        if ($this->request->getPost('password')) {
            $validation['password'] = 'required|min_length[6]';
            $validation['password_confirm'] = 'required|matches[password]';
        }

        if (!$this->validate($validation)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
        ];

        // Update password if provided
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        if ($userModel->update($id, $data)) {
            // Update permissions if role changed
            if ($user['role'] !== $data['role']) {
                $this->assignRolePermissions($id, $data['role']);
            }
            
            // Log activity
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'user',
                'Updated user: ' . $data['username']
            );
            
            return redirect()->to('/users')->with('success', 'User updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update user');
    }

    public function delete($id)
    {
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();
        
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }

        // Prevent deletion of self
        if ($user['id'] == session()->get('user_id')) {
            return redirect()->to('/users')->with('error', 'Cannot delete your own account');
        }

        if ($userModel->delete($id)) {
            // Log activity
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'delete',
                'user',
                'Deleted user: ' . $user['username']
            );
            
            return redirect()->to('/users')->with('success', 'User deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete user');
    }

    public function toggleStatus($id)
    {
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();
        
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }

        // Prevent deactivation of self
        if ($user['id'] == session()->get('user_id')) {
            return redirect()->to('/users')->with('error', 'Cannot deactivate your own account');
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        
        if ($userModel->update($id, ['is_active' => $newStatus])) {
            $statusText = $newStatus ? 'activated' : 'deactivated';
            
            // Log activity
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'user',
                ucfirst($statusText) . ' user: ' . $user['username']
            );
            
            return redirect()->to('/users')->with('success', 'User ' . $statusText . ' successfully');
        }

        return redirect()->back()->with('error', 'Failed to update user status');
    }

    public function getData($id)
    {
        $userModel = new UserModel();
        $permissionModel = new PermissionModel();
        
        $user = $userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found']);
        }
        
        $user['permissions'] = $permissionModel->getUserPermissions($id);
        
        return $this->response->setJSON(['success' => true, 'data' => $user]);
    }

    /**
     * Assign permissions to user based on their role
     */
    private function assignRolePermissions($userId, $role)
    {
        $permissionModel = new PermissionModel();
        
        // Define role permissions
        $rolePermissions = [
            'admin' => [
                'auth_view', 'auth_login', 'auth_logout',
                'user_view', 'user_create', 'user_edit', 'user_delete', 'user_permissions',
                'transaction_view', 'transaction_create', 'transaction_edit', 'transaction_delete', 'transaction_report',
                'money_view', 'money_create', 'money_edit', 'money_delete', 'money_transfer', 'money_report',
                'storage_view', 'storage_create', 'storage_edit', 'storage_delete', 'inventory_view', 'inventory_adjust',
                'hr_view', 'hr_create', 'hr_edit', 'hr_delete', 'hr_payroll', 'hr_departments',
                'promotion_view', 'promotion_create', 'promotion_edit', 'promotion_delete', 'promotion_report', 'promotion_validate',
                'reports_view', 'reports_export', 'logs_view', 'logs_clear',
                'settings_view', 'settings_edit', 'settings_backup'
            ],
            'manager' => [
                'auth_view', 'auth_login', 'auth_logout',
                'user_view', 'user_create', 'user_edit', 'user_permissions',
                'transaction_view', 'transaction_create', 'transaction_edit', 'transaction_delete', 'transaction_report',
                'money_view', 'money_create', 'money_edit', 'money_delete', 'money_transfer', 'money_report',
                'storage_view', 'storage_create', 'storage_edit', 'storage_delete', 'inventory_view', 'inventory_adjust',
                'hr_view', 'hr_create', 'hr_edit', 'hr_delete', 'hr_payroll', 'hr_departments',
                'promotion_view', 'promotion_create', 'promotion_edit', 'promotion_delete', 'promotion_report', 'promotion_validate',
                'reports_view', 'reports_export', 'logs_view'
            ],
            'accountant' => [
                'auth_view', 'auth_login', 'auth_logout',
                'transaction_view', 'transaction_create', 'transaction_edit', 'transaction_report',
                'money_view', 'money_create', 'money_edit', 'money_transfer', 'money_report',
                'reports_view', 'reports_export',
                'hr_view', 'hr_payroll'
            ],
            'warehouse' => [
                'auth_view', 'auth_login', 'auth_logout',
                'storage_view', 'storage_create', 'storage_edit', 'inventory_view', 'inventory_adjust',
                'transaction_view', 'transaction_create',
                'reports_view'
            ],
            'employee' => [
                'auth_view', 'auth_login', 'auth_logout',
                'transaction_view', 'transaction_create',
                'storage_view', 'inventory_view',
                'hr_view',
                'promotion_view',
                'reports_view'
            ],
        ];

        // Get permission IDs for the role
        $permissionNames = $rolePermissions[$role] ?? [];
        $permissionIds = [];
        
        foreach ($permissionNames as $permName) {
            $permission = $permissionModel->where('name', $permName)->first();
            if ($permission) {
                $permissionIds[] = $permission['id'];
            }
        }

        // Clear existing permissions and assign new ones
        $this->db->disableForeignKeyChecks();
        $this->db->table('user_permissions')->where('user_id', $userId)->delete();
        
        if (!empty($permissionIds)) {
            $assignments = [];
            foreach ($permissionIds as $permissionId) {
                $assignments[] = [
                    'user_id' => $userId,
                    'permission_id' => $permissionId,
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
            $this->db->table('user_permissions')->insertBatch($assignments);
        }
        $this->db->enableForeignKeyChecks();
    }
}
