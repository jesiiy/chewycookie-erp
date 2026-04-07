<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\ActivityLogModel;

class HR extends BaseController
{
    public function index()
    {
        $employeeModel = new EmployeeModel();
        
        $data['employees'] = $employeeModel->getEmployeesWithUser();
        $data['total_employees'] = $employeeModel->where('status', 'active')->countAllResults();
        $data['total_salary'] = $employeeModel->getTotalSalaryExpense();
        $data['departments'] = $employeeModel->getEmployeeCountByDepartment();
        $data['title'] = 'Human Resources';
        
        return view('hr/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Employee';
        return view('hr/create', $data);
    }

    public function store()
    {
        $employeeModel = new EmployeeModel();
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();

        // Create user account first
        $userData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password') ?: 'password123', PASSWORD_DEFAULT),
            'full_name' => $this->request->getPost('first_name') . ' ' . $this->request->getPost('last_name'),
            'role' => $this->request->getPost('role') ?: 'employee',
            'is_active' => 1,
        ];

        $userId = null;
        if ($this->request->getPost('create_user_account')) {
            $userId = $userModel->insert($userData);
        }

        $employeeData = [
            'employee_id' => $employeeModel->generateEmployeeId(),
            'user_id' => $userId,
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'department' => $this->request->getPost('department'),
            'position' => $this->request->getPost('position'),
            'salary' => $this->request->getPost('salary'),
            'hire_date' => $this->request->getPost('hire_date'),
            'birth_date' => $this->request->getPost('birth_date'),
            'gender' => $this->request->getPost('gender'),
            'status' => 'active',
        ];

        if ($employeeModel->insert($employeeData)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'create',
                'hr',
                'Created employee: ' . $employeeData['first_name'] . ' ' . $employeeData['last_name']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Employee created successfully']);
            }
            
            return redirect()->to('/hr')->with('success', 'Employee created successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create employee']);
        }

        return redirect()->back()->with('error', 'Failed to create employee');
    }

    public function edit($id)
    {
        $employeeModel = new EmployeeModel();
        $employees = $employeeModel->getEmployeesWithUser($id);
        $data['employee'] = $employees ? $employees[0] : null;
        $data['title'] = 'Edit Employee';
        
        if (!$data['employee']) {
            return redirect()->to('/hr')->with('error', 'Employee not found');
        }
        
        return view('hr/edit', $data);
    }

    public function update($id)
    {
        $employeeModel = new EmployeeModel();
        $userModel = new UserModel();
        $activityLogModel = new ActivityLogModel();

        $employee = $employeeModel->find($id);
        if (!$employee) {
            return redirect()->to('/hr')->with('error', 'Employee not found');
        }

        $employeeData = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'department' => $this->request->getPost('department'),
            'position' => $this->request->getPost('position'),
            'salary' => $this->request->getPost('salary'),
            'hire_date' => $this->request->getPost('hire_date'),
            'birth_date' => $this->request->getPost('birth_date'),
            'gender' => $this->request->getPost('gender'),
            'status' => $this->request->getPost('status'),
        ];

        // Update user account if exists
        if ($employee['user_id']) {
            $userData = [
                'email' => $this->request->getPost('email'),
                'full_name' => $this->request->getPost('first_name') . ' ' . $this->request->getPost('last_name'),
            ];
            
            if ($this->request->getPost('password')) {
                $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            }
            
            $userModel->update($employee['user_id'], $userData);
        }

        if ($employeeModel->update($id, $employeeData)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'hr',
                'Updated employee: ' . $employeeData['first_name'] . ' ' . $employeeData['last_name']
            );
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Employee updated successfully']);
            }
            
            return redirect()->to('/hr')->with('success', 'Employee updated successfully');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update employee']);
        }

        return redirect()->back()->with('error', 'Failed to update employee');
    }

    public function delete($id)
    {
        $employeeModel = new EmployeeModel();
        $activityLogModel = new ActivityLogModel();
        
        $employee = $employeeModel->find($id);
        if (!$employee) {
            return redirect()->to('/hr')->with('error', 'Employee not found');
        }

        if ($employeeModel->delete($id)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'delete',
                'hr',
                'Deleted employee: ' . $employee['first_name'] . ' ' . $employee['last_name']
            );
            return redirect()->to('/hr')->with('success', 'Employee deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete employee');
    }

    public function detail($id)
    {
        $employeeModel = new EmployeeModel();
        $employees = $employeeModel->getEmployeesWithUser($id);
        $data['employee'] = $employees ? $employees[0] : null;
        $data['title'] = 'Employee Detail';
        
        if (!$data['employee']) {
            return redirect()->to('/hr')->with('error', 'Employee not found');
        }
        
        return view('hr/detail', $data);
    }

    public function departments()
    {
        $employeeModel = new EmployeeModel();
        $data['departments'] = $employeeModel->getEmployeeCountByDepartment();
        $data['title'] = 'Departments';
        
        return view('hr/departments', $data);
    }

    public function department($department)
    {
        $employeeModel = new EmployeeModel();
        $data['employees'] = $employeeModel->getEmployeeByDepartment($department);
        $data['department'] = $department;
        $data['title'] = 'Department: ' . $department;
        
        return view('hr/department', $data);
    }

    public function payroll()
    {
        $employeeModel = new EmployeeModel();
        $data['employees'] = $employeeModel->getActiveEmployees();
        $data['total_payroll'] = $employeeModel->getTotalSalaryExpense();
        $data['title'] = 'Payroll';
        
        return view('hr/payroll', $data);
    }

    public function getData($id)
    {
        $employeeModel = new EmployeeModel();
        $employees = $employeeModel->getEmployeesWithUser($id);
        
        if (!$employees) {
            return $this->response->setJSON(['success' => false, 'message' => 'Employee not found']);
        }
        
        return $this->response->setJSON(['success' => true, 'data' => $employees[0]]);
    }
}
