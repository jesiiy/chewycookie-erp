<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Create default admin user
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $this->db->table('users')->insert([
            'username' => 'admin',
            'email' => 'admin@erp.com',
            'password' => $password,
            'full_name' => 'System Administrator',
            'role' => 'admin',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Create permissions
        $permissions = [
            ['name' => 'dashboard_view', 'description' => 'View Dashboard', 'module' => 'dashboard'],
            ['name' => 'money_view', 'description' => 'View Money Management', 'module' => 'money'],
            ['name' => 'money_create', 'description' => 'Create Money Records', 'module' => 'money'],
            ['name' => 'money_edit', 'description' => 'Edit Money Records', 'module' => 'money'],
            ['name' => 'money_delete', 'description' => 'Delete Money Records', 'module' => 'money'],
            ['name' => 'transaction_view', 'description' => 'View Transactions', 'module' => 'transaction'],
            ['name' => 'transaction_create', 'description' => 'Create Transactions', 'module' => 'transaction'],
            ['name' => 'transaction_edit', 'description' => 'Edit Transactions', 'module' => 'transaction'],
            ['name' => 'transaction_delete', 'description' => 'Delete Transactions', 'module' => 'transaction'],
            ['name' => 'storage_view', 'description' => 'View Storage', 'module' => 'storage'],
            ['name' => 'storage_create', 'description' => 'Create Storage Records', 'module' => 'storage'],
            ['name' => 'storage_edit', 'description' => 'Edit Storage Records', 'module' => 'storage'],
            ['name' => 'storage_delete', 'description' => 'Delete Storage Records', 'module' => 'storage'],
            ['name' => 'hr_view', 'description' => 'View Human Resources', 'module' => 'hr'],
            ['name' => 'hr_create', 'description' => 'Create HR Records', 'module' => 'hr'],
            ['name' => 'hr_edit', 'description' => 'Edit HR Records', 'module' => 'hr'],
            ['name' => 'hr_delete', 'description' => 'Delete HR Records', 'module' => 'hr'],
            ['name' => 'promotion_view', 'description' => 'View Promotions', 'module' => 'promotion'],
            ['name' => 'promotion_create', 'description' => 'Create Promotions', 'module' => 'promotion'],
            ['name' => 'promotion_edit', 'description' => 'Edit Promotions', 'module' => 'promotion'],
            ['name' => 'promotion_delete', 'description' => 'Delete Promotions', 'module' => 'promotion'],
            ['name' => 'log_view', 'description' => 'View Activity Logs', 'module' => 'log'],
            ['name' => 'user_manage', 'description' => 'Manage Users', 'module' => 'user'],
        ];

        foreach ($permissions as $permission) {
            $permission['created_at'] = date('Y-m-d H:i:s');
            $permission['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('permissions')->insert($permission);
        }

        // Assign all permissions to admin user
        $adminUser = $this->db->table('users')->where('username', 'admin')->get()->getRow();
        $allPermissions = $this->db->table('permissions')->get()->getResult();
        
        foreach ($allPermissions as $permission) {
            $this->db->table('user_permissions')->insert([
                'user_id' => $adminUser->id,
                'permission_id' => $permission->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // Create sample warehouse
        $this->db->table('warehouses')->insert([
            'warehouse_code' => 'WH001',
            'warehouse_name' => 'Main Warehouse',
            'address' => 'Jl. Example No. 123',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
            'phone' => '0211234567',
            'email' => 'warehouse@erp.com',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Create sample account
        $this->db->table('accounts')->insert([
            'account_name' => 'Main Bank Account',
            'account_number' => '1234567890',
            'account_type' => 'bank',
            'bank_name' => 'BCA',
            'balance' => 10000000.00,
            'currency' => 'IDR',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
