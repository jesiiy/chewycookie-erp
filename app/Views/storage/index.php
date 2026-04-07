<?= $this->include('templates/header') ?>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Warehouses
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($warehouses) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-warehouse fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Products
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($products) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Low Stock Items
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($low_stock_items) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Stock Value
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= 'Rp ' . number_format(
                                array_sum(array_column($products, 'total_stock') ?: [0]) * 
                                array_sum(array_column($products, 'purchase_price') ?: [0]), 
                                0, ',', '.') 
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white">Products</h6>
                <div class="btn-group btn-group-sm">
                    <a href="<?= site_url('/storage/products') ?>" class="btn btn-outline-white">
                        View All
                    </a>
                    <a href="<?= site_url('/storage/createProduct') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Add Product
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($products)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-box fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">No products found. Add your first product to get started.</p>
                        <a href="<?= site_url('/storage/createProduct') ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Product
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product Code</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($products, 0, 5) as $product): ?>
                                    <tr>
                                        <td><?= esc($product['product_code']) ?></td>
                                        <td><?= esc($product['product_name']) ?></td>
                                        <td><?= esc($product['category'] ?? '-') ?></td>
                                        <td>
                                            <span class="badge bg-<?= $product['total_stock'] <= $product['min_stock'] ? 'danger' : 'success' ?>">
                                                <?= $product['total_stock'] ?> <?= $product['unit'] ?>
                                            </span>
                                        </td>
                                        <td><?= 'Rp ' . number_format($product['selling_price'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="badge bg-<?= $product['is_active'] ? 'success' : 'secondary' ?>">
                                                <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white">Low Stock Alert</h6>
                <a href="<?= site_url('/storage/inventory') ?>" class="btn btn-sm btn-outline-warning">
                    View Inventory
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($low_stock_items)): ?>
                    <p class="text-muted text-center">All products have sufficient stock.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($low_stock_items, 0, 5) as $item): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= esc($item['product_name']) ?></h6>
                                        <small class="text-muted"><?= esc($item['warehouse_name']) ?></small>
                                    </div>
                                    <span class="badge bg-danger rounded-pill">
                                        <?= $item['quantity'] ?> / <?= $item['min_stock'] ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= site_url('/storage/warehouses') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-warehouse me-2"></i>Manage Warehouses
                    </a>
                    <a href="<?= site_url('/storage/products') ?>" class="btn btn-outline-success">
                        <i class="fas fa-box me-2"></i>Manage Products
                    </a>
                    <a href="<?= site_url('/storage/inventory') ?>" class="btn btn-outline-info">
                        <i class="fas fa-list me-2"></i>View Inventory
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
