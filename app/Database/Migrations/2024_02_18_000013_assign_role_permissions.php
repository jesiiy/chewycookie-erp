<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AssignRolePermissions extends Migration
{
    public function up()
    {
        // Get all permissions
        $permissions = $this->db->table('permissions')->get()->getResultArray();
        
        // Define role permissions
        $rolePermissions = [
            // Admin - All permissions
            'admin' => array_column($permissions, 'id'),
            
            // Manager - Most permissions except system settings
            'manager' => array_filter(array_column($permissions, 'id'), function($permId) use ($permissions) {
                $perm = array_filter($permissions, fn($p) => $p['id'] == $permId)[0];
                $restrictedPerms = ['settings_edit', 'settings_backup', 'logs_clear'];
                return !in_array($perm['name'], $restrictedPerms);
            }),
            
            // Accountant - Financial permissions
            'accountant' => array_filter(array_column($permissions, 'id'), function($permId) use ($permissions) {
                $perm = array_filter($permissions, fn($p) => $p['id'] == $permId)[0];
                $allowedPerms = [
                    'auth_view', 'auth_login', 'auth_logout',
                    'transaction_view', 'transaction_create', 'transaction_edit', 'transaction_report',
                    'money_view', 'money_create', 'money_edit', 'money_transfer', 'money_report',
                    'reports_view', 'reports_export',
                    'hr_view', 'hr_payroll'
                ];
                return in_array($perm['name'], $allowedPerms);
            }),
            
            // Warehouse - Storage permissions
            'warehouse' => array_filter(array_column($permissions, 'id'), function($permId) use ($permissions) {
                $perm = array_filter($permissions, fn($p) => $p['id'] == $permId)[0];
                $allowedPerms = [
                    'auth_view', 'auth_login', 'auth_logout',
                    'storage_view', 'storage_create', 'storage_edit', 'inventory_view', 'inventory_adjust',
                    'transaction_view', 'transaction_create',
                    'reports_view'
                ];
                return in_array($perm['name'], $allowedPerms);
            }),
            
            // Employee - Basic permissions
            'employee' => array_filter(array_column($permissions, 'id'), function($permId) use ($permissions) {
                $perm = array_filter($permissions, fn($p) => $p['id'] == $permId)[0];
                $allowedPerms = [
                    'auth_view', 'auth_login', 'auth_logout',
                    'transaction_view', 'transaction_create',
                    'storage_view', 'inventory_view',
                    'hr_view',
                    'promotion_view',
                    'reports_view'
                ];
                return in_array($perm['name'], $allowedPerms);
            }),
        ];

        // For each role, find users and assign permissions
        foreach ($rolePermissions as $role => $permissionIds) {
            // Get users with this role
            $users = $this->db->table('users')->where('role', $role)->get()->getResultArray();
            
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
        }
    }

    public function down()
    {
        $this->db->table('user_permissions')->truncate();
    }
}
