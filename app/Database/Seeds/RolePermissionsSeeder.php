<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolePermissionsSeeder extends Seeder
{
    public function run()
    {
        // Clear existing user permissions (disable foreign key checks first)
        $this->db->disableForeignKeyChecks();
        $this->db->table('user_permissions')->truncate();
        $this->db->enableForeignKeyChecks();
        
        // Get all permissions
        $permissions = $this->db->table('permissions')->get()->getResultArray();
        
        // Define role permissions by permission names
        $rolePermissionNames = [
            // Admin - All permissions
            'admin' => array_column($permissions, 'name'),
            
            // Manager - Most permissions except system settings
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
            
            // Accountant - Financial permissions
            'accountant' => [
                'auth_view', 'auth_login', 'auth_logout',
                'transaction_view', 'transaction_create', 'transaction_edit', 'transaction_report',
                'money_view', 'money_create', 'money_edit', 'money_transfer', 'money_report',
                'reports_view', 'reports_export',
                'hr_view', 'hr_payroll'
            ],
            
            // Warehouse - Storage permissions
            'warehouse' => [
                'auth_view', 'auth_login', 'auth_logout',
                'storage_view', 'storage_create', 'storage_edit', 'inventory_view', 'inventory_adjust',
                'transaction_view', 'transaction_create',
                'reports_view'
            ],
            
            // Employee - Basic permissions
            'employee' => [
                'auth_view', 'auth_login', 'auth_logout',
                'transaction_view', 'transaction_create',
                'storage_view', 'inventory_view',
                'hr_view',
                'promotion_view',
                'reports_view'
            ],
        ];

        // For each role, find users and assign permissions
        foreach ($rolePermissionNames as $role => $permissionNames) {
            // Get users with this role
            $users = $this->db->table('users')->where('role', $role)->get()->getResultArray();
            
            if (empty($users)) {
                echo "No users found for role: $role\n";
                continue;
            }
            
            // Get permission IDs for this role
            $permissionIds = [];
            foreach ($permissionNames as $permName) {
                $perm = array_filter($permissions, fn($p) => $p['name'] === $permName);
                if (!empty($perm)) {
                    $permissionIds[] = array_values($perm)[0]['id'];
                }
            }
            
            // Assign permissions to each user in this role
            foreach ($users as $user) {
                $assignments = [];
                foreach ($permissionIds as $permissionId) {
                    $assignments[] = [
                        'user_id' => $user['id'],
                        'permission_id' => $permissionId,
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
                
                if (!empty($assignments)) {
                    $this->db->table('user_permissions')->insertBatch($assignments);
                }
            }
            
            echo "Assigned " . count($permissionIds) . " permissions to " . count($users) . " users with role: $role\n";
        }
        
        echo "\nRole permissions assigned successfully!\n";
    }
}
