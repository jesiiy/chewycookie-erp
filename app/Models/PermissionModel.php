<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description', 'module'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getPermissionsByModule($module = null)
    {
        if ($module) {
            return $this->where('module', $module)->findAll();
        }
        return $this->orderBy('module', 'ASC')->orderBy('name', 'ASC')->findAll();
    }

    public function getModules()
    {
        return $this->select('module')->distinct()->findAll();
    }

    public function assignPermissionToUser($userId, $permissionId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('user_permissions');
        
        // Check if already assigned
        $existing = $builder->where('user_id', $userId)
                           ->where('permission_id', $permissionId)
                           ->get()
                           ->getRow();
        
        if (!$existing) {
            return $builder->insert([
                'user_id' => $userId,
                'permission_id' => $permissionId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        return true;
    }

    public function removePermissionFromUser($userId, $permissionId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('user_permissions');
        
        return $builder->where('user_id', $userId)
                     ->where('permission_id', $permissionId)
                     ->delete();
    }

    public function getUserPermissions($userId)
    {
        $db = \Config\Database::connect();
        return $db->table('user_permissions')
            ->select('permissions.*, user_permissions.user_id')
            ->join('permissions', 'permissions.id = user_permissions.permission_id')
            ->where('user_permissions.user_id', $userId)
            ->get()
            ->getResultArray();
    }
}
