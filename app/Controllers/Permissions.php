<?php

namespace App\Controllers;

use App\Models\PermissionModel;
use App\Models\UserModel;

class Permissions extends BaseController
{
    public function index()
    {
        $permissionModel = new PermissionModel();
        $userModel = new UserModel();
        
        $module = $this->request->getGet('module');
        
        if ($module) {
            $data['permissions'] = $permissionModel->getPermissionsByModule($module);
        } else {
            $data['permissions'] = $permissionModel->getPermissionsByModule();
        }
        
        $data['modules'] = $permissionModel->getModules();
        $data['selected_module'] = $module;
        $data['users'] = $userModel->findAll();
        $data['title'] = 'Role Permissions Management';
        
        return view('permissions/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Create Permission';
        return view('permissions/create', $data);
    }

    public function store()
    {
        $permissionModel = new PermissionModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'module' => $this->request->getPost('module'),
        ];

        if ($permissionModel->insert($data)) {
            return redirect()->to('/permissions')->with('success', 'Permission created successfully');
        }

        return redirect()->back()->with('error', 'Failed to create permission');
    }

    public function edit($id)
    {
        $permissionModel = new PermissionModel();
        $data['permission'] = $permissionModel->find($id);
        
        if (!$data['permission']) {
            return redirect()->to('/permissions')->with('error', 'Permission not found');
        }
        
        $data['title'] = 'Edit Permission';
        return view('permissions/edit', $data);
    }

    public function update($id)
    {
        $permissionModel = new PermissionModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'module' => $this->request->getPost('module'),
        ];

        if ($permissionModel->update($id, $data)) {
            return redirect()->to('/permissions')->with('success', 'Permission updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update permission');
    }

    public function delete($id)
    {
        $permissionModel = new PermissionModel();
        $permission = $permissionModel->find($id);
        
        if (!$permission) {
            return redirect()->to('/permissions')->with('error', 'Permission not found');
        }

        if ($permissionModel->delete($id)) {
            return redirect()->to('/permissions')->with('success', 'Permission deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete permission');
    }

    public function assignPermissions()
    {
        $permissionModel = new PermissionModel();
        $userModel = new UserModel();
        
        $userId = $this->request->getPost('user_id');
        $permissions = $this->request->getPost('permissions') ?? [];
        
        // Remove all existing permissions for this user
        $db = \Config\Database::connect();
        $db->table('user_permissions')->where('user_id', $userId)->delete();
        
        // Assign new permissions
        foreach ($permissions as $permissionId) {
            $permissionModel->assignPermissionToUser($userId, $permissionId);
        }
        
        $user = $userModel->find($userId);
        return redirect()->to('/permissions')->with('success', 'Permissions updated for ' . $user['full_name']);
    }

    public function getUserPermissions($userId)
    {
        $permissionModel = new PermissionModel();
        $userModel = new UserModel();
        
        $data['user'] = $userModel->find($userId);
        $data['user_permissions'] = $permissionModel->getUserPermissions($userId);
        $data['all_permissions'] = $permissionModel->getPermissionsByModule();
        
        return $this->response->setJSON($data);
    }
}
