<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['setting_key', 'setting_value', 'setting_type', 'description', 'category', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getSetting($key)
    {
        $setting = $this->where('setting_key', $key)->first();
        return $setting ? $setting['setting_value'] : null;
    }

    public function setSetting($key, $value)
    {
        $existing = $this->where('setting_key', $key)->first();
        
        if ($existing) {
            return $this->update($existing['id'], ['setting_value' => $value]);
        } else {
            return $this->insert([
                'setting_key' => $key,
                'setting_value' => $value,
                'setting_type' => 'string',
                'category' => 'general'
            ]);
        }
    }

    public function getAllSettings()
    {
        $settings = [];
        $results = $this->findAll();
        
        foreach ($results as $setting) {
            $settings[$setting['setting_key']] = $setting['setting_value'];
        }
        
        // Set default values for missing settings
        if (!isset($settings['company_name'])) {
            $settings['company_name'] = 'ERP System';
        }
        if (!isset($settings['company_logo'])) {
            $settings['company_logo'] = '';
        }
        
        return $settings;
    }

    public function getSettingsByCategory($category)
    {
        return $this->where('category', $category)->findAll();
    }

    public function updateSettings($data)
    {
        foreach ($data as $key => $value) {
            $this->setSetting($key, $value);
        }
        return true;
    }
}
