<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <?php if (isset($warehouse)): ?>
            <h5 class="text-muted">Warehouse: <?= esc($warehouse['warehouse_name']) ?></h5>
        <?php endif; ?>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <?php if (isset($warehouse)): ?>
                <a href="<?= site_url('/storage') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Storage
                </a>
                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#bulkStockModal">
                    <i class="fas fa-plus me-2"></i>Bulk Add Stock
                </button>
            <?php else: ?>
                <a href="<?= site_url('/storage/warehouses') ?>" class="btn btn-outline-info">
                    <i class="fas fa-warehouse me-2"></i>View Warehouses
                </a>
                <a href="<?= site_url('/storage/products') ?>" class="btn btn-outline-success">
                    <i class="fas fa-box me-2"></i>View Products
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (isset($warehouse)): ?>
    <!-- Single Warehouse Inventory -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-white">Inventory - <?= esc($warehouse['warehouse_name']) ?></h6>
        </div>
        <div class="card-body">
            <?php if (empty($inventory)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-boxes fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">No inventory found in this warehouse.</p>
                    <a href="<?= site_url('/storage/createProduct') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Product
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Product</th>
                                <th style="width: 25%;">Details</th>
                                <th style="width: 25%;">Stock Status</th>
                                <th style="width: 10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inventory as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($item['image']): ?>
                                                <img src="<?= base_url('uploads/products/' . $item['image']) ?>" 
                                                     alt="<?= esc($item['product_name']) ?>" 
                                                     class="img-thumbnail me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;"
                                                     data-bs-toggle="tooltip" 
                                                     title="<?= esc($item['product_name']) ?>">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 50px; height: 50px; font-size: 16px;"
                                                     data-bs-toggle="tooltip" 
                                                     title="<?= esc($item['product_name']) ?>">
                                                    <?= strtoupper(substr($item['product_name'], 0, 2)) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= esc($item['product_name']) ?></strong>
                                                <br><small class="text-muted"><code><?= esc($item['product_code']) ?></code></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><strong>Category:</strong> <?= esc($item['category'] ?? '-') ?></div>
                                            <div><strong>Unit:</strong> <?= esc($item['unit']) ?></div>
                                            <?php if ($item['min_stock'] > 0): ?>
                                                <div><strong>Min Stock:</strong> <?= $item['min_stock'] ?> <?= $item['unit'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                        $stockStatus = 'success';
                                        if ($item['min_stock'] > 0 && $item['quantity'] <= $item['min_stock']) {
                                            $stockStatus = 'danger';
                                        } elseif ($item['min_stock'] > 0 && $item['quantity'] <= ($item['min_stock'] * 1.5)) {
                                            $stockStatus = 'warning';
                                        }
                                        ?>
                                        <div class="text-center">
                                            <div class="mb-2">
                                                <span class="badge bg-<?= $stockStatus ?> fs-6">
                                                    <?= $item['quantity'] ?> <?= $item['unit'] ?>
                                                </span>
                                            </div>
                                            <div class="small">
                                                <div><strong>Reserved:</strong> <?= $item['reserved_quantity'] ?> <?= $item['unit'] ?></div>
                                                <div><strong>Available:</strong> 
                                                    <span class="text-success fw-bold">
                                                        <?= ($item['quantity'] - $item['reserved_quantity']) ?> <?= $item['unit'] ?>
                                                    </span>
                                                </div>
                                                <?php if ($item['min_stock'] > 0): ?>
                                                    <div class="text-muted">Min: <?= $item['min_stock'] ?> <?= $item['unit'] ?></div>
                                                <?php endif; ?>
                                                <div class="text-muted"><?= date('d M Y H:i', strtotime($item['last_updated'])) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#adjustStockModal" 
                                                data-product-id="<?= $item['product_id'] ?>" data-product-name="<?= esc($item['product_name']) ?>">
                                            <i class="fas fa-edit"></i> Adjust
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <!-- Inventory Overview -->
    <?php if (!empty($low_stock_items)): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Low Stock Alert</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Warehouse</th>
                                <th>Current Stock</th>
                                <th>Min Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($low_stock_items as $item): ?>
                                <tr>
                                    <td><?= esc($item['product_name']) ?></td>
                                    <td><?= esc($item['warehouse_name']) ?></td>
                                    <td>
                                        <span class="badge bg-danger"><?= $item['quantity'] ?> <?= $item['unit'] ?></span>
                                    </td>
                                    <td><?= $item['min_stock'] ?> <?= $item['unit'] ?></td>
                                    <td>
                                        <span class="badge bg-warning">Critical</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-white">Warehouses Overview</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <?php foreach ($warehouses as $warehouse): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title"><?= esc($warehouse['warehouse_name']) ?></h6>
                                <p class="card-text">
                                    <small class="text-muted"><?= esc($warehouse['warehouse_code']) ?></small><br>
                                    <?= esc($warehouse['city'] ?? 'No location') ?>
                                </p>
                                <a href="<?= site_url('/storage/inventory/' . $warehouse['id']) ?>" class="btn btn-sm btn-primary">
                                    View Inventory
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Adjust Stock Modal -->
<div class="modal fade" id="adjustStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adjust Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('/storage/adjustStock') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" id="modalProductId" name="product_id">
                    <input type="hidden" name="warehouse_id" value="<?= isset($warehouse) ? $warehouse['id'] : '' ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <input type="text" class="form-control" id="modalProductName" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="operation" class="form-label">Operation</label>
                        <select class="form-select" id="operation" name="operation" required>
                            <option value="add">Add Stock</option>
                            <option value="subtract">Subtract Stock</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason</label>
                        <textarea class="form-control" id="reason" name="reason" rows="2" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Adjust Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Stock Modal -->
<div class="modal fade" id="bulkStockModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Add Stock - <?= isset($warehouse) ? esc($warehouse['warehouse_name']) : '' ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('/storage/bulkAdjustStock') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="warehouse_id" value="<?= isset($warehouse) ? $warehouse['id'] : '' ?>">
                <input type="hidden" name="operation" value="add">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bulk_reason" class="form-label">Reason for Bulk Addition</label>
                        <textarea class="form-control" id="bulk_reason" name="reason" rows="2" required placeholder="e.g., New stock arrival, Transfer from supplier"></textarea>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Current Stock</th>
                                    <th>Add Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($inventory) && !empty($inventory)): ?>
                                    <?php foreach ($inventory as $item): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($item['product_name']) ?></strong>
                                                <br><small class="text-muted"><?= esc($item['product_code']) ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?= $item['quantity'] ?> <?= $item['unit'] ?></span>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm" 
                                                       name="stock[<?= $item['product_id'] ?>]" 
                                                       min="0" value="0" placeholder="0">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const adjustStockModal = document.getElementById('adjustStockModal');
if (adjustStockModal) {
    adjustStockModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const productId = button.getAttribute('data-product-id');
        const productName = button.getAttribute('data-product-name');
        
        document.getElementById('modalProductId').value = productId;
        document.getElementById('modalProductName').value = productName;
    });
}
</script>

<?= $this->include('templates/footer') ?>
