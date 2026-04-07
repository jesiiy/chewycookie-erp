<?php

namespace App\Models;

use CodeIgniter\Model;

class WarehouseModel extends Model
{
    protected $table = 'warehouses';
    protected $primaryKey = 'id';
    protected $allowedFields = ['warehouse_code', 'warehouse_name', 'address', 'city', 'province', 'postal_code', 'phone', 'email', 'manager_id', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActiveWarehouses()
    {
        return $this->select('warehouses.*, users.full_name as manager_name')
            ->join('users', 'users.id = warehouses.manager_id', 'left')
            ->where('warehouses.is_active', 1)
            ->findAll();
    }

    public function getWarehouseWithManager($warehouseId)
    {
        return $this->select('warehouses.*, users.full_name as manager_name')
            ->join('users', 'users.id = warehouses.manager_id', 'left')
            ->where('warehouses.id', $warehouseId)
            ->first();
    }

    public function generateWarehouseCode()
    {
        $prefix = 'WH';
        $lastWarehouse = $this->like('warehouse_code', $prefix, 'after')
            ->orderBy('warehouse_code', 'DESC')
            ->first();

        if ($lastWarehouse) {
            $lastNumber = (int) substr($lastWarehouse['warehouse_code'], -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}
