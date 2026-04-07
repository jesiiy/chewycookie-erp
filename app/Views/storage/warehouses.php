<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/storage/createWarehouse') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Warehouse
            </a>
            <a href="<?= site_url('/storage') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Storage
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Warehouses</h6>
    </div>
    <div class="card-body">
        <?php if (empty($warehouses)): ?>
            <div class="text-center py-4">
                <i class="fas fa-warehouse fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No warehouses found. Create your first warehouse to get started.</p>
                <a href="<?= site_url('/storage/createWarehouse') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Warehouse
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Warehouse Code</th>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Contact</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($warehouses as $warehouse): ?>
                            <tr>
                                <td><code><?= esc($warehouse['warehouse_code']) ?></code></td>
                                <td>
                                    <strong><?= esc($warehouse['warehouse_name']) ?></strong>
                                    <?php if ($warehouse['address']): ?>
                                        <br><small class="text-muted"><?= (strlen($warehouse['address']) > 50) 
                                            ? substr($warehouse['address'], 0, 50) . '...' 
                                            : $warehouse['address'] ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($warehouse['city'] ?? '-') ?>,
                                    <?= esc($warehouse['province'] ?? '-') ?>
                                </td>
                                <td>
                                    <?php if ($warehouse['phone']): ?>
                                        <div><?= esc($warehouse['phone']) ?></div>
                                    <?php endif; ?>
                                    <?php if ($warehouse['email']): ?>
                                        <small class="text-muted"><?= esc($warehouse['email']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($warehouse['manager_name'] ?? 'Not Assigned') ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $warehouse['is_active'] ? 'success' : 'secondary' ?>">
                                        <?= $warehouse['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= site_url('/storage/inventory/' . $warehouse['id']) ?>" 
                                           class="btn btn-outline-info" data-bs-toggle="tooltip" title="View Inventory">
                                            <i class="fas fa-boxes"></i>
                                        </a>
                                        <a href="<?= site_url('/storage/editWarehouse/' . $warehouse['id']) ?>" 
                                           class="btn btn-outline-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                onclick="deleteWarehouse(<?= $warehouse['id'] ?>, '<?= esc($warehouse['warehouse_name']) ?>')"
                                                data-bs-toggle="tooltip" 
                                                title="Delete Warehouse">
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
function deleteWarehouse(id, warehouseName) {
    if (confirm(`Are you sure you want to delete "${warehouseName}"?\n\nThis action cannot be undone and will also delete all inventory records for this warehouse.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= site_url('/storage/deleteWarehouse/') ?>${id}`;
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
