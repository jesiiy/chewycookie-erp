<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryModel extends Model
{
    protected $table = 'inventory';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'warehouse_id', 'quantity', 'reserved_quantity', 'last_updated'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getInventoryByWarehouse($warehouseId)
    {
        return $this->select('inventory.*, products.product_name, products.product_code, products.category, products.unit, products.min_stock, products.image')
            ->join('products', 'products.id = inventory.product_id')
            ->where('inventory.warehouse_id', $warehouseId)
            ->where('products.is_active', 1)
            ->findAll();
    }

    public function getInventoryByProduct($productId)
    {
        return $this->select('inventory.*, warehouses.warehouse_name, warehouses.warehouse_code')
            ->join('warehouses', 'warehouses.id = inventory.warehouse_id')
            ->where('inventory.product_id', $productId)
            ->where('warehouses.is_active', 1)
            ->findAll();
    }

    public function updateStock($productId, $warehouseId, $quantity, $operation = 'add')
    {
        $inventory = $this->where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        if ($inventory) {
            $newQuantity = $operation == 'add' ? 
                $inventory['quantity'] + $quantity : 
                $inventory['quantity'] - $quantity;
            
            return $this->update($inventory['id'], [
                'quantity' => max(0, $newQuantity),
                'last_updated' => date('Y-m-d H:i:s')
            ]);
        } else {
            return $this->insert([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity' => max(0, $quantity),
                'last_updated' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public function getTotalStock($productId)
    {
        return $this->selectSum('quantity')
            ->where('product_id', $productId)
            ->get()
            ->getRow()->quantity ?? 0;
    }

    public function getLowStockItems()
    {
        return $this->select('inventory.*, products.product_name, products.min_stock, warehouses.warehouse_name')
            ->join('products', 'products.id = inventory.product_id')
            ->join('warehouses', 'warehouses.id = inventory.warehouse_id')
            ->where('inventory.quantity <= products.min_stock')
            ->where('products.min_stock >', 0)
            ->where('products.is_active', 1)
            ->findAll();
    }
}
