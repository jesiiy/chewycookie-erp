<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class FixAdminLogs extends BaseCommand
{
    protected $group = 'Custom';
    protected $name = 'fix:admin_logs';
    protected $description = 'Fix admin permissions for activity logs';
    
    public function run(array $params)
    {
        $db = \Config\Database::connect();
        
        CLI::write('Checking admin permissions for logs...', 'white');
        
        // Get admin users
        $adminUsers = $db->table('users')->where('role', 'admin')->get()->getResultArray();
        
        CLI::write('Found ' . count($adminUsers) . ' admin users', 'green');
        
        // Get logs_view permission (check both possible names)
        $logsPermission = $db->table('permissions')->where('name', 'log_view')->get()->getRowArray();
        
        if (!$logsPermission) {
            CLI::write('log_view not found, trying logs_view...', 'yellow');
            $logsPermission = $db->table('permissions')->where('name', 'logs_view')->get()->getRowArray();
        }
        
        if (!$logsPermission) {
            CLI::error('ERROR: Neither log_view nor logs_view permission found!');
            return;
        }
        
        CLI::write('log_view permission ID: ' . $logsPermission['id'], 'cyan');
        
        // Check each admin user
        foreach ($adminUsers as $admin) {
            CLI::write("\nChecking admin user: " . $admin['username'] . ' (ID: ' . $admin['id'] . ')', 'yellow');
            
            // Check if admin has log_view permission
            $existingPermission = $db->table('user_permissions')
                ->where('user_id', $admin['id'])
                ->where('permission_id', $logsPermission['id'])
                ->get()
                ->getRowArray();
            
            if ($existingPermission) {
                CLI::write('  ✓ Already has log_view permission', 'green');
            } else {
                CLI::write('  ✗ Missing log_view permission - adding...', 'red');
                
                // Add the missing permission
                $db->table('user_permissions')->insert([
                    'user_id' => $admin['id'],
                    'permission_id' => $logsPermission['id'],
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                CLI::write('  ✓ Added log_view permission', 'green');
            }
        }
        
        CLI::write("\nDone! Admin users should now have access to activity logs.", 'green');
    }
}
