<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2" style="color: #5C7F32; font-weight: 700;">Edit Permission</h1>
        <p class="text-muted">Modify permission details</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/permissions') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Permissions
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Permission Details</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= site_url('/permissions/update/' . $permission['id']) ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Permission Name *</label>
                    <input type="text" class="form-control" id="name" name="name" required
                           value="<?= esc($permission['name']) ?>"
                           placeholder="e.g., user_view, transaction_create">
                    <div class="form-text">Use format: module_action (e.g., user_view, transaction_create)</div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="module" class="form-label">Module *</label>
                    <select class="form-select" id="module" name="module" required>
                        <option value="">Select Module</option>
                        <option value="auth" <?= ($permission['module'] == 'auth') ? 'selected' : '' ?>>Authentication</option>
                        <option value="user" <?= ($permission['module'] == 'user') ? 'selected' : '' ?>>User Management</option>
                        <option value="transaction" <?= ($permission['module'] == 'transaction') ? 'selected' : '' ?>>Transactions</option>
                        <option value="money" <?= ($permission['module'] == 'money') ? 'selected' : '' ?>>Money Management</option>
                        <option value="storage" <?= ($permission['module'] == 'storage') ? 'selected' : '' ?>>Storage Management</option>
                        <option value="hr" <?= ($permission['module'] == 'hr') ? 'selected' : '' ?>>Human Resources</option>
                        <option value="promotion" <?= ($permission['module'] == 'promotion') ? 'selected' : '' ?>>Promotions</option>
                        <option value="reports" <?= ($permission['module'] == 'reports') ? 'selected' : '' ?>>Reports</option>
                        <option value="settings" <?= ($permission['module'] == 'settings') ? 'selected' : '' ?>>Settings</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"
                              placeholder="Describe what this permission allows users to do"><?= esc($permission['description'] ?? '') ?></textarea>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Permission
                    </button>
                    <a href="<?= site_url('/permissions') ?>" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Permission Info -->
<div class="card shadow mt-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Permission Information</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Permission ID:</strong> <?= $permission['id'] ?></p>
                <p><strong>Created:</strong> <?= \App\Helpers\SettingsHelper::formatDateTime($permission['created_at']) ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Last Updated:</strong> <?= \App\Helpers\SettingsHelper::formatDateTime($permission['updated_at']) ?></p>
                <p><strong>Current Module:</strong> <span class="badge bg-info"><?= ucfirst($permission['module']) ?></span></p>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
