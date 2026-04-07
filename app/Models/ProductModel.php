<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_code', 'product_name', 'category', 'unit', 'purchase_price', 'selling_price', 'min_stock', 'max_stock', 'description', 'image', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getActiveProducts()
    {
        return $this->where('is_active', 1)->findAll();
    }

    public function getProductWithInventory($productId = null)
    {
        if ($productId) {
            return $this->select('products.*, COALESCE(SUM(inventory.quantity), 0) as total_stock')
                ->join('inventory', 'inventory.product_id = products.id', 'left')
                ->where('products.id', $productId)
                ->groupBy('products.id')
                ->first();
        } else {
            return $this->select('products.*, COALESCE(SUM(inventory.quantity), 0) as total_stock')
                ->join('inventory', 'inventory.product_id = products.id', 'left')
                ->where('products.is_active', 1)
                ->groupBy('products.id')
                ->findAll();
        }
    }

    public function getLowStockProducts()
    {
        return $this->select('products.*, COALESCE(SUM(inventory.quantity), 0) as total_stock')
            ->join('inventory', 'inventory.product_id = products.id', 'left')
            ->where('products.is_active', 1)
            ->where('products.min_stock >', 0)
            ->groupBy('products.id')
            ->having('total_stock <= products.min_stock')
            ->findAll();
    }

    public function generateProductCode()
    {
        $prefix = 'PRD' . date('Ymd');
        $lastProduct = $this->like('product_code', $prefix, 'after')
            ->orderBy('product_code', 'DESC')
            ->first();

        if ($lastProduct) {
            $lastNumber = (int) substr($lastProduct['product_code'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
