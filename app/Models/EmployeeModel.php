<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $allowedFields = ['employee_id', 'user_id', 'first_name', 'last_name', 'email', 'phone', 'address', 'department', 'position', 'salary', 'hire_date', 'birth_date', 'gender', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getEmployeesWithUser($employeeId = null)
    {
        if ($employeeId) {
            return $this->select('employees.*, users.email, users.username, users.role')
                ->join('users', 'users.id = employees.user_id', 'left')
                ->where('employees.id', $employeeId)
                ->findAll();
        } else {
            return $this->select('employees.*, users.email, users.username, users.role')
                ->join('users', 'users.id = employees.user_id', 'left')
                ->findAll();
        }
    }

    public function getActiveEmployees()
    {
        return $this->select('employees.*, users.email, users.username, users.role')
            ->join('users', 'users.id = employees.user_id', 'left')
            ->where('employees.status', 'active')
            ->findAll();
    }

    public function getEmployeeByDepartment($department)
    {
        return $this->select('employees.*, users.email, users.username, users.role')
            ->join('users', 'users.id = employees.user_id', 'left')
            ->where('employees.department', $department)
            ->where('employees.status', 'active')
            ->findAll();
    }

    public function generateEmployeeId()
    {
        $prefix = 'EMP';
        $lastEmployee = $this->like('employee_id', $prefix, 'after')
            ->orderBy('employee_id', 'DESC')
            ->first();

        if ($lastEmployee) {
            $lastNumber = (int) substr($lastEmployee['employee_id'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getTotalSalaryExpense()
    {
        $row = $this->selectSum('salary')
            ->where('status', 'active')
            ->get()
            ->getRow();
        return $row ? $row->salary : 0;
    }

    public function getEmployeeCountByDepartment()
    {
        return $this->select('department, COUNT(*) as count')
            ->where('status', 'active')
            ->groupBy('department')
            ->findAll();
    }
}
