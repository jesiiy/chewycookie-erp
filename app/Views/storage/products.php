<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/storage/createProduct') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Product
            </a>
            <a href="<?= site_url('/storage') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Storage
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Products</h6>
    </div>
    <div class="card-body">
        <?php if (empty($products)): ?>
            <div class="text-center py-4">
                <i class="fas fa-box fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No products found. Create your first product to get started.</p>
                <a href="<?= site_url('/storage/createProduct') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Product
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Details</th>
                            <th>Stock Status</th>
                            <th>Pricing</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($product['image']): ?>
                                            <img src="<?= base_url('uploads/products/' . $product['image']) ?>" 
                                                 alt="<?= esc($product['product_name']) ?>" 
                                                 class="img-thumbnail me-3" 
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                                 data-bs-toggle="tooltip" 
                                                 title="<?= esc($product['product_name']) ?>">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 60px; height: 60px; font-size: 20px;"
                                                 data-bs-toggle="tooltip" 
                                                 title="<?= esc($product['product_name']) ?>">
                                                <?= strtoupper(substr($product['product_name'], 0, 2)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= esc($product['product_name']) ?></strong>
                                            <br><small class="text-muted"><code><?= esc($product['product_code']) ?></code></small>
                                            <?php if ($product['description']): ?>
                                                <br><small class="text-muted"><?= (strlen($product['description']) > 60) 
                                                    ? substr($product['description'], 0, 60) . '...' 
                                                    : $product['description'] ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><strong>Category:</strong> <?= esc($product['category'] ?? '-') ?></div>
                                        <div><strong>Unit:</strong> <?= esc($product['unit']) ?></div>
                                        <?php if ($product['min_stock'] > 0): ?>
                                            <div><strong>Min Stock:</strong> <?= $product['min_stock'] ?> <?= $product['unit'] ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <span class="badge bg-<?= $product['total_stock'] <= $product['min_stock'] ? 'danger' : 'success' ?> fs-6">
                                            <?= $product['total_stock'] ?> <?= $product['unit'] ?>
                                        </span>
                                        <?php if ($product['min_stock'] > 0): ?>
                                            <br><small class="text-muted">Min: <?= $product['min_stock'] ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><strong>Purchase:</strong> <span class="text-info"><?= 'Rp ' . number_format($product['purchase_price'], 0, ',', '.') ?></span></div>
                                        <div><strong>Selling:</strong> <span class="text-success"><?= 'Rp ' . number_format($product['selling_price'], 0, ',', '.') ?></span></div>
                                        <?php 
                                        $margin = $product['selling_price'] - $product['purchase_price'];
                                        $marginPercent = $product['purchase_price'] > 0 ? ($margin / $product['purchase_price']) * 100 : 0;
                                        ?>
                                        <div><strong>Margin:</strong> 
                                            <span class="<?= $margin > 0 ? 'text-success' : 'text-danger' ?>">
                                                <?= 'Rp ' . number_format($margin, 0, ',', '.') ?> (<?= number_format($marginPercent, 1) ?>%)
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $product['is_active'] ? 'success' : 'secondary' ?>">
                                        <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= site_url('/storage/inventory') ?>" 
                                           class="btn btn-outline-info" data-bs-toggle="tooltip" title="View Inventory">
                                            <i class="fas fa-boxes"></i>
                                        </a>
                                        <a href="<?= site_url('/storage/editProduct/' . $product['id']) ?>" 
                                           class="btn btn-outline-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                onclick="deleteProduct(<?= $product['id'] ?>, '<?= esc($product['product_name']) ?>')"
                                                data-bs-toggle="tooltip" 
                                                title="Delete Product">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function deleteProduct(id, productName) {
    if (confirm(`Are you sure you want to delete "${productName}"?\n\nThis action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= site_url('/storage/deleteProduct/') ?>${id}`;
        form.style.display = 'none';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '<?= csrf_token() ?>';
        csrfToken.value = '<?= csrf_hash() ?>';
        form.appendChild(csrfToken);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>

<?= $this->include('templates/footer') ?>
