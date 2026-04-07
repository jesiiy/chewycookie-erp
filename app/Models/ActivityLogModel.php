<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'action', 'module', 'description', 'ip_address', 'user_agent', 'created_at'];
    protected $useTimestamps = false;

    public function logActivity($userId, $action, $module, $description = null)
    {
        $request = service('request');
        return $this->insert([
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getRecentLogs($limit = 50, $userId = null, $isAdmin = true)
    {
        $query = $this->select('activity_logs.*, users.full_name, users.username')
            ->join('users', 'users.id = activity_logs.user_id', 'left');
        
        // If not admin, filter by user ID
        if (!$isAdmin && $userId) {
            $query->where('activity_logs.user_id', $userId);
        }
        
        return $query->orderBy('activity_logs.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getLogsByModule($module, $limit = 50, $userId = null, $isAdmin = true)
    {
        $query = $this->select('activity_logs.*, users.full_name, users.username')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->where('activity_logs.module', $module);
        
        // If not admin, filter by user ID
        if (!$isAdmin && $userId) {
            $query->where('activity_logs.user_id', $userId);
        }
        
        return $query->orderBy('activity_logs.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
