<?php

namespace App\Controllers;

use App\Models\SettingsModel;
use App\Models\ActivityLogModel;

class Settings extends BaseController
{
    public function index()
    {
        $settingsModel = new SettingsModel();
        
        $data = [
            'title' => 'System Settings',
            'settings' => $settingsModel->getAllSettings()
        ];
        
        return view('settings/index', $data);
    }

    public function update()
    {
        $settingsModel = new SettingsModel();
        $activityLogModel = new ActivityLogModel();
        $userId = session()->get('user_id');
        
        $settings = [
            'company_name' => $this->request->getPost('company_name'),
            'company_email' => $this->request->getPost('company_email'),
            'company_phone' => $this->request->getPost('company_phone'),
            'company_address' => $this->request->getPost('company_address'),
            'currency_symbol' => $this->request->getPost('currency_symbol'),
            'date_format' => $this->request->getPost('date_format'),
            'timezone' => $this->request->getPost('timezone'),
            'backup_frequency' => $this->request->getPost('backup_frequency'),
            'max_login_attempts' => $this->request->getPost('max_login_attempts'),
            'session_timeout' => $this->request->getPost('session_timeout'),
        ];

        // Handle logo upload
        $logoFile = $this->request->getFile('company_logo');
        if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($logoFile->getMimeType(), $allowedTypes)) {
                return redirect()->to('/settings')->with('error', 'Invalid logo file type. Only JPEG, PNG, GIF, and WebP images are allowed.');
            }
            
            // Validate file size (max 2MB)
            if ($logoFile->getSize() > 2 * 1024 * 1024) {
                return redirect()->to('/settings')->with('error', 'Logo file too large. Maximum size is 2MB.');
            }
            
            // Delete old logo if exists
            $oldLogo = $settingsModel->getSetting('company_logo');
            if ($oldLogo) {
                $this->deleteOldLogo($oldLogo);
            }
            
            $logoPath = $this->handleLogoUpload($logoFile);
            if ($logoPath) {
                $settings['company_logo'] = $logoPath;
            }
        }

        // Handle favicon upload
        $faviconFile = $this->request->getFile('favicon');
        if ($faviconFile && $faviconFile->isValid() && !$faviconFile->hasMoved()) {
            // Validate file type
            $allowedTypes = ['image/x-icon', 'image/png', 'image/jpeg', 'image/gif'];
            if (!in_array($faviconFile->getMimeType(), $allowedTypes)) {
                return redirect()->to('/settings')->with('error', 'Invalid favicon file type. Only ICO, PNG, JPEG, and GIF images are allowed.');
            }
            
            // Validate file size (max 500KB for favicon)
            if ($faviconFile->getSize() > 500 * 1024) {
                return redirect()->to('/settings')->with('error', 'Favicon file too large. Maximum size is 500KB.');
            }
            
            // Delete old favicon if exists
            $oldFavicon = $settingsModel->getSetting('favicon');
            if ($oldFavicon) {
                $this->deleteOldLogo($oldFavicon);
            }
            
            $faviconPath = $this->handleFaviconUpload($faviconFile);
            if ($faviconPath) {
                $settings['favicon'] = $faviconPath;
            }
        }

        $settingsModel->updateSettings($settings);
        
        $activityLogModel->logActivity($userId, 'update', 'settings', 'System settings updated');
        
        return redirect()->to('/settings')->with('success', 'Settings updated successfully');
    }

    private function deleteOldLogo($logoPath)
    {
        $fullPath = ROOTPATH . 'public/' . $logoPath;
        
        if (file_exists($fullPath)) {
            if (unlink($fullPath)) {
                log_message('info', 'Old logo deleted: ' . $logoPath);
            } else {
                log_message('error', 'Failed to delete old logo: ' . $logoPath);
            }
        }
    }

    private function handleFaviconUpload($file)
    {
        $uploadPath = ROOTPATH . 'public/uploads/logos/';
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0755, true)) {
                log_message('error', 'Failed to create upload directory: ' . $uploadPath);
                return false;
            }
        }
        
        // Generate unique filename with favicon prefix
        $newName = 'favicon_' . $file->getRandomName();
        
        // Move file
        if ($file->move($uploadPath, $newName)) {
            log_message('info', 'Favicon uploaded successfully: ' . $newName);
            return 'uploads/logos/' . $newName;
        } else {
            log_message('error', 'Failed to move uploaded favicon: ' . $file->getError());
            return false;
        }
    }

    private function handleLogoUpload($file)
    {
        $uploadPath = ROOTPATH . 'public/uploads/logos/';
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0755, true)) {
                log_message('error', 'Failed to create upload directory: ' . $uploadPath);
                return false;
            }
        }
        
        // Generate unique filename
        $newName = $file->getRandomName();
        
        // Move file
        if ($file->move($uploadPath, $newName)) {
            log_message('info', 'Logo uploaded successfully: ' . $newName);
            return 'uploads/logos/' . $newName;
        } else {
            log_message('error', 'Failed to move uploaded file: ' . $file->getError());
            return false;
        }
    }

    public function backup()
    {
        $activityLogModel = new ActivityLogModel();
        $settingsModel = new SettingsModel();
        $userId = session()->get('user_id');
        
        try {
            $backupFile = $this->createSystemBackup();
            
            // Update last backup timestamp
            $settingsModel->setSetting('last_backup', date('Y-m-d H:i:s'));
            
            $activityLogModel->logActivity($userId, 'backup', 'settings', 'System backup created: ' . $backupFile);
            
            // Download the backup file
            return $this->response->download($backupFile, null)->setFileName(basename($backupFile));
            
        } catch (\Exception $e) {
            return redirect()->to('/settings')->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    private function createSystemBackup()
    {
        $db = \Config\Database::connect();
        $backupDir = WRITEPATH . 'backups/';
        
        // Create backup directory if it doesn't exist
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        $backupFile = $backupDir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        
        // Get all tables
        $tables = $db->listTables();
        
        $sql = "-- ERP System Database Backup\n";
        $sql .= "-- Generated on: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: " . $db->database . "\n\n";
        
        // Disable foreign key checks
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach ($tables as $table) {
            // Get table structure
            $structure = $db->query("SHOW CREATE TABLE `$table`")->getRowArray();
            $sql .= "-- Table structure for `$table`\n";
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $structure['Create Table'] . ";\n\n";
            
            // Get table data
            $data = $db->query("SELECT * FROM `$table`")->getResultArray();
            if (!empty($data)) {
                $sql .= "-- Data for `$table`\n";
                foreach ($data as $row) {
                    $values = array_map(function($value) use ($db) {
                        if ($value === null) {
                            return 'NULL';
                        }
                        return "'" . $db->escape($value) . "'";
                    }, $row);
                    
                    $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
                }
                $sql .= "\n";
            }
        }
        
        // Re-enable foreign key checks
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        
        // Write backup to file
        if (file_put_contents($backupFile, $sql) === false) {
            throw new \Exception('Failed to write backup file');
        }
        
        return $backupFile;
    }
}
