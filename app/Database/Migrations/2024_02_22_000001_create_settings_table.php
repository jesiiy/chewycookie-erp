<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'setting_key' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true,
            ],
            'setting_value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'setting_type' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
                'default' => 'string',
                'comment' => 'string, number, boolean, json',
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'default' => 'general',
                'comment' => 'general, security, backup, regional',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');
        
        // Insert default settings
        $this->db->table('settings')->insertBatch([
            [
                'setting_key' => 'company_name',
                'setting_value' => 'ERP System',
                'setting_type' => 'string',
                'description' => 'Company name displayed in the system',
                'category' => 'general',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'company_email',
                'setting_value' => 'admin@erp.com',
                'setting_type' => 'string',
                'description' => 'Company contact email',
                'category' => 'general',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'company_phone',
                'setting_value' => '+1234567890',
                'setting_type' => 'string',
                'description' => 'Company contact phone number',
                'category' => 'general',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'company_address',
                'setting_value' => '123 Business St, City, Country',
                'setting_type' => 'string',
                'description' => 'Company physical address',
                'category' => 'general',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'currency_symbol',
                'setting_value' => '$',
                'setting_type' => 'string',
                'description' => 'Currency symbol for financial displays',
                'category' => 'regional',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'date_format',
                'setting_value' => 'Y-m-d',
                'setting_type' => 'string',
                'description' => 'Default date format for the system',
                'category' => 'regional',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'timezone',
                'setting_value' => 'UTC',
                'setting_type' => 'string',
                'description' => 'System timezone',
                'category' => 'regional',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'backup_frequency',
                'setting_value' => 'daily',
                'setting_type' => 'string',
                'description' => 'Automatic backup frequency',
                'category' => 'backup',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'last_backup',
                'setting_value' => null,
                'setting_type' => 'datetime',
                'description' => 'Timestamp of last successful backup',
                'category' => 'backup',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'max_login_attempts',
                'setting_value' => '5',
                'setting_type' => 'number',
                'description' => 'Maximum failed login attempts before lockout',
                'category' => 'security',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key' => 'session_timeout',
                'setting_value' => '30',
                'setting_type' => 'number',
                'description' => 'User session timeout in minutes',
                'category' => 'security',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}
