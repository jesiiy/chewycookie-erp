<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    public function run()
    {
        // Clear existing permissions (disable foreign key checks first)
        $this->db->disableForeignKeyChecks();
        $this->db->table('permissions')->truncate();
        $this->db->enableForeignKeyChecks();
        
        $permissions = [
            // Authentication permissions
            ['name' => 'auth_view', 'description' => 'View authentication pages', 'module' => 'auth'],
            ['name' => 'auth_login', 'description' => 'Login to system', 'module' => 'auth'],
            ['name' => 'auth_logout', 'description' => 'Logout from system', 'module' => 'auth'],
            
            // User management permissions
            ['name' => 'user_view', 'description' => 'View user list and details', 'module' => 'user'],
            ['name' => 'user_create', 'description' => 'Create new users', 'module' => 'user'],
            ['name' => 'user_edit', 'description' => 'Edit user information', 'module' => 'user'],
            ['name' => 'user_delete', 'description' => 'Delete users', 'module' => 'user'],
            ['name' => 'user_permissions', 'description' => 'Manage user permissions', 'module' => 'user'],
            
            // Transaction permissions
            ['name' => 'transaction_view', 'description' => 'View transaction list and details', 'module' => 'transaction'],
            ['name' => 'transaction_create', 'description' => 'Create new transactions', 'module' => 'transaction'],
            ['name' => 'transaction_edit', 'description' => 'Edit transactions', 'module' => 'transaction'],
            ['name' => 'transaction_delete', 'description' => 'Delete transactions', 'module' => 'transaction'],
            ['name' => 'transaction_report', 'description' => 'View transaction reports', 'module' => 'transaction'],
            
            // Money management permissions
            ['name' => 'money_view', 'description' => 'View money accounts and balances', 'module' => 'money'],
            ['name' => 'money_create', 'description' => 'Create money accounts', 'module' => 'money'],
            ['name' => 'money_edit', 'description' => 'Edit money accounts', 'module' => 'money'],
            ['name' => 'money_delete', 'description' => 'Delete money accounts', 'module' => 'money'],
            ['name' => 'money_transfer', 'description' => 'Transfer money between accounts', 'module' => 'money'],
            ['name' => 'money_report', 'description' => 'View money reports', 'module' => 'money'],
            
            // Storage management permissions
            ['name' => 'storage_view', 'description' => 'View storage dashboard', 'module' => 'storage'],
            ['name' => 'storage_create', 'description' => 'Create warehouses and products', 'module' => 'storage'],
            ['name' => 'storage_edit', 'description' => 'Edit warehouses and products', 'module' => 'storage'],
            ['name' => 'storage_delete', 'description' => 'Delete warehouses and products', 'module' => 'storage'],
            ['name' => 'inventory_view', 'description' => 'View inventory levels', 'module' => 'storage'],
            ['name' => 'inventory_adjust', 'description' => 'Adjust inventory stock levels', 'module' => 'storage'],
            
            // Human Resources permissions
            ['name' => 'hr_view', 'description' => 'View HR dashboard and employee list', 'module' => 'hr'],
            ['name' => 'hr_create', 'description' => 'Create new employees', 'module' => 'hr'],
            ['name' => 'hr_edit', 'description' => 'Edit employee information', 'module' => 'hr'],
            ['name' => 'hr_delete', 'description' => 'Delete employees', 'module' => 'hr'],
            ['name' => 'hr_payroll', 'description' => 'View and manage payroll', 'module' => 'hr'],
            ['name' => 'hr_departments', 'description' => 'View department information', 'module' => 'hr'],
            
            // Promotion permissions
            ['name' => 'promotion_view', 'description' => 'View promotion list and details', 'module' => 'promotion'],
            ['name' => 'promotion_create', 'description' => 'Create new promotions', 'module' => 'promotion'],
            ['name' => 'promotion_edit', 'description' => 'Edit promotions', 'module' => 'promotion'],
            ['name' => 'promotion_delete', 'description' => 'Delete promotions', 'module' => 'promotion'],
            ['name' => 'promotion_report', 'description' => 'View promotion reports', 'module' => 'promotion'],
            ['name' => 'promotion_validate', 'description' => 'Validate promotion codes', 'module' => 'promotion'],
            
            // Reports permissions
            ['name' => 'reports_view', 'description' => 'View all reports', 'module' => 'reports'],
            ['name' => 'reports_export', 'description' => 'Export reports to PDF/Excel', 'module' => 'reports'],
            ['name' => 'logs_view', 'description' => 'View activity logs', 'module' => 'reports'],
            ['name' => 'logs_clear', 'description' => 'Clear old activity logs', 'module' => 'reports'],
            
            // Settings permissions
            ['name' => 'settings_view', 'description' => 'View system settings', 'module' => 'settings'],
            ['name' => 'settings_edit', 'description' => 'Edit system settings', 'module' => 'settings'],
            ['name' => 'settings_backup', 'description' => 'Create system backups', 'module' => 'settings'],
        ];

        $this->db->table('permissions')->insertBatch($permissions);
        
        echo "Permissions seeded successfully!\n";
        echo "Total permissions: " . count($permissions) . "\n";
    }
}
