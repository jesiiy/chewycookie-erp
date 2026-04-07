<?php

namespace App\Controllers;

use App\Models\WarehouseModel;
use App\Models\ProductModel;
use App\Models\InventoryModel;
use App\Models\ActivityLogModel;

class Storage extends BaseController
{
    public function index()
    {
        $warehouseModel = new WarehouseModel();
        $productModel = new ProductModel();
        $inventoryModel = new InventoryModel();
        
        $data['warehouses'] = $warehouseModel->getActiveWarehouses();
        $data['products'] = $productModel->getProductWithInventory();
        $data['low_stock_items'] = $inventoryModel->getLowStockItems();
        $data['title'] = 'Storage Management';
        
        return view('storage/index', $data);
    }

    // Warehouse Management
    public function warehouses()
    {
        $warehouseModel = new WarehouseModel();
        $data['warehouses'] = $warehouseModel->getActiveWarehouses();
        $data['title'] = 'Warehouses';
        
        return view('storage/warehouses', $data);
    }

    public function createWarehouse()
    {
        $data['title'] = 'Add Warehouse';
        return view('storage/create_warehouse', $data);
    }

    public function storeWarehouse()
    {
        $warehouseModel = new WarehouseModel();
        $activityLogModel = new ActivityLogModel();

        $data = [
            'warehouse_code' => $warehouseModel->generateWarehouseCode(),
            'warehouse_name' => $this->request->getPost('warehouse_name'),
            'address' => $this->request->getPost('address'),
            'city' => $this->request->getPost('city'),
            'province' => $this->request->getPost('province'),
            'postal_code' => $this->request->getPost('postal_code'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'manager_id' => $this->request->getPost('manager_id') ?: null,
            'is_active' => 1,
        ];

        if ($warehouseModel->insert($data)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'create',
                'storage',
                'Created warehouse: ' . $data['warehouse_name']
            );
            return redirect()->to('/storage/warehouses')->with('success', 'Warehouse created successfully');
        }

        return redirect()->back()->with('error', 'Failed to create warehouse');
    }

    public function editWarehouse($id)
    {
        $warehouseModel = new WarehouseModel();
        $data['warehouse'] = $warehouseModel->getWarehouseWithManager($id);
        $data['title'] = 'Edit Warehouse';
        
        if (!$data['warehouse']) {
            return redirect()->to('/storage/warehouses')->with('error', 'Warehouse not found');
        }
        
        return view('storage/edit_warehouse', $data);
    }

    public function updateWarehouse($id)
    {
        $warehouseModel = new WarehouseModel();
        $activityLogModel = new ActivityLogModel();

        $data = [
            'warehouse_name' => $this->request->getPost('warehouse_name'),
            'address' => $this->request->getPost('address'),
            'city' => $this->request->getPost('city'),
            'province' => $this->request->getPost('province'),
            'postal_code' => $this->request->getPost('postal_code'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'manager_id' => $this->request->getPost('manager_id') ?: null,
        ];

        if ($warehouseModel->update($id, $data)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'storage',
                'Updated warehouse: ' . $data['warehouse_name']
            );
            return redirect()->to('/storage/warehouses')->with('success', 'Warehouse updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update warehouse');
    }

    // Product Management
    public function products()
    {
        $productModel = new ProductModel();
        $data['products'] = $productModel->getProductWithInventory();
        $data['title'] = 'Products';
        
        return view('storage/products', $data);
    }

    public function createProduct()
    {
        $warehouseModel = new WarehouseModel();
        $data['warehouses'] = $warehouseModel->getActiveWarehouses();
        $data['title'] = 'Add Product';
        return view('storage/create_product', $data);
    }

    public function storeProduct()
    {
        $productModel = new ProductModel();
        $inventoryModel = new InventoryModel();
        $warehouseModel = new WarehouseModel();
        $activityLogModel = new ActivityLogModel();

        $data = [
            'product_code' => $productModel->generateProductCode(),
            'product_name' => $this->request->getPost('product_name'),
            'category' => $this->request->getPost('category'),
            'unit' => $this->request->getPost('unit'),
            'purchase_price' => $this->request->getPost('purchase_price'),
            'selling_price' => $this->request->getPost('selling_price'),
            'min_stock' => $this->request->getPost('min_stock'),
            'max_stock' => $this->request->getPost('max_stock'),
            'description' => $this->request->getPost('description'),
            'is_active' => 1,
        ];

        // Handle image upload
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/products', $newName);
            $data['image'] = $newName;
        }

        if ($productModel->insert($data)) {
            $productId = $productModel->getInsertID();
            $warehouseId = $this->request->getPost('warehouse_id');
            $initialStock = (int) $this->request->getPost('initial_stock');
            
            // Create inventory entries for all active warehouses
            $warehouses = $warehouseModel->getActiveWarehouses();
            foreach ($warehouses as $warehouse) {
                $quantity = ($warehouse['id'] == $warehouseId) ? $initialStock : 0;
                $inventoryModel->insert([
                    'product_id' => $productId,
                    'warehouse_id' => $warehouse['id'],
                    'quantity' => $quantity,
                    'reserved_quantity' => 0,
                    'last_updated' => date('Y-m-d H:i:s')
                ]);
            }
            
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'create',
                'storage',
                'Created product: ' . $data['product_name'] . ($initialStock > 0 ? " with {$initialStock} units in stock" : '')
            );
            return redirect()->to('/storage/products')->with('success', 'Product created successfully');
        }

        return redirect()->back()->with('error', 'Failed to create product');
    }

    public function editProduct($id)
    {
        $productModel = new ProductModel();
        $data['product'] = $productModel->getProductWithInventory($id);
        $data['title'] = 'Edit Product';
        
        if (!$data['product']) {
            return redirect()->to('/storage/products')->with('error', 'Product not found');
        }
        
        return view('storage/edit_product', $data);
    }

    public function updateProduct($id)
    {
        $productModel = new ProductModel();
        $activityLogModel = new ActivityLogModel();

        $data = [
            'product_name' => $this->request->getPost('product_name'),
            'category' => $this->request->getPost('category'),
            'unit' => $this->request->getPost('unit'),
            'purchase_price' => $this->request->getPost('purchase_price'),
            'selling_price' => $this->request->getPost('selling_price'),
            'min_stock' => $this->request->getPost('min_stock'),
            'max_stock' => $this->request->getPost('max_stock'),
            'description' => $this->request->getPost('description'),
        ];

        // Handle image upload
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/products', $newName);
            $data['image'] = $newName;
        }

        if ($productModel->update($id, $data)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'update',
                'storage',
                'Updated product: ' . $data['product_name']
            );
            return redirect()->to('/storage/products')->with('success', 'Product updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update product');
    }

    // Inventory Management
    public function inventory($warehouseId = null)
    {
        $inventoryModel = new InventoryModel();
        $warehouseModel = new WarehouseModel();
        
        if ($warehouseId) {
            $data['inventory'] = $inventoryModel->getInventoryByWarehouse($warehouseId);
            $data['warehouse'] = $warehouseModel->find($warehouseId);
            $data['title'] = 'Inventory - ' . $data['warehouse']['warehouse_name'];
        } else {
            $data['low_stock_items'] = $inventoryModel->getLowStockItems();
            $data['warehouses'] = $warehouseModel->getActiveWarehouses();
            $data['title'] = 'Inventory Overview';
        }
        
        return view('storage/inventory', $data);
    }

    public function adjustStock()
    {
        $inventoryModel = new InventoryModel();
        $activityLogModel = new ActivityLogModel();

        $productId = $this->request->getPost('product_id');
        $warehouseId = $this->request->getPost('warehouse_id');
        $quantity = $this->request->getPost('quantity');
        $operation = $this->request->getPost('operation');
        $reason = $this->request->getPost('reason');

        if ($inventoryModel->updateStock($productId, $warehouseId, $quantity, $operation)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'adjust_stock',
                'storage',
                "Stock $operation: Product ID $productId, Warehouse ID $warehouseId, Quantity: $quantity. Reason: $reason"
            );
            return redirect()->back()->with('success', 'Stock adjusted successfully');
        }

        return redirect()->back()->with('error', 'Failed to adjust stock');
    }

    public function bulkAdjustStock()
    {
        $inventoryModel = new InventoryModel();
        $productModel = new ProductModel();
        $activityLogModel = new ActivityLogModel();

        $warehouseId = $this->request->getPost('warehouse_id');
        $operation = $this->request->getPost('operation');
        $reason = $this->request->getPost('reason');
        $stockUpdates = $this->request->getPost('stock');

        $successCount = 0;
        $failureCount = 0;

        if ($stockUpdates && is_array($stockUpdates)) {
            foreach ($stockUpdates as $productId => $quantity) {
                $quantity = (int) $quantity;
                if ($quantity > 0) {
                    if ($inventoryModel->updateStock($productId, $warehouseId, $quantity, $operation)) {
                        $successCount++;
                        
                        // Log individual product update
                        $product = $productModel->find($productId);
                        if ($product) {
                            $activityLogModel->logActivity(
                                session()->get('user_id'),
                                'bulk_stock',
                                'storage',
                                "Bulk stock $operation: {$product['product_name']}, Quantity: $quantity. Reason: $reason"
                            );
                        }
                    } else {
                        $failureCount++;
                    }
                }
            }
        }

        if ($successCount > 0) {
            $message = "Successfully updated stock for $successCount product(s)";
            if ($failureCount > 0) {
                $message .= ". Failed to update $failureCount product(s)";
            }
            return redirect()->back()->with('success', $message);
        }

        return redirect()->back()->with('error', 'No stock updates were performed');
    }

    public function deleteProduct($id)
    {
        $productModel = new ProductModel();
        $inventoryModel = new InventoryModel();
        $activityLogModel = new ActivityLogModel();
        
        $product = $productModel->find($id);
        if (!$product) {
            return redirect()->to('/storage/products')->with('error', 'Product not found');
        }

        // Check if product has inventory records
        $inventoryCount = $inventoryModel->where('product_id', $id)->countAllResults();
        if ($inventoryCount > 0) {
            return redirect()->to('/storage/products')->with('error', 'Cannot delete product with existing inventory records');
        }

        // Delete product image if exists
        if ($product['image']) {
            $imagePath = WRITEPATH . 'uploads/products/' . $product['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        if ($productModel->delete($id)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'delete',
                'storage',
                'Deleted product: ' . $product['product_name']
            );
            return redirect()->to('/storage/products')->with('success', 'Product deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete product');
    }

    public function deleteWarehouse($id)
    {
        $warehouseModel = new WarehouseModel();
        $inventoryModel = new InventoryModel();
        $activityLogModel = new ActivityLogModel();
        
        $warehouse = $warehouseModel->find($id);
        if (!$warehouse) {
            return redirect()->to('/storage/warehouses')->with('error', 'Warehouse not found');
        }

        // Check if warehouse has inventory records
        $inventoryCount = $inventoryModel->where('warehouse_id', $id)->countAllResults();
        if ($inventoryCount > 0) {
            return redirect()->to('/storage/warehouses')->with('error', 'Cannot delete warehouse with existing inventory records');
        }

        if ($warehouseModel->delete($id)) {
            $activityLogModel->logActivity(
                session()->get('user_id'),
                'delete',
                'storage',
                'Deleted warehouse: ' . $warehouse['warehouse_name']
            );
            return redirect()->to('/storage/warehouses')->with('success', 'Warehouse deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete warehouse');
    }
}
