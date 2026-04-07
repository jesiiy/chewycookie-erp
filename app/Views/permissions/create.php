<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2" style="color: #878e23ff; font-weight: 700;">Create Permission</h1>
        <p class="text-muted">Add new permission for access control</p>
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
        <form method="POST" action="<?= site_url('/permissions/store') ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Permission Name *</label>
                    <input type="text" class="form-control" id="name" name="name" required
                           placeholder="e.g., user_view, transaction_create">
                    <div class="form-text">Use format: module_action (e.g., user_view, transaction_create)</div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="module" class="form-label">Module *</label>
                    <select class="form-select" id="module" name="module" required>
                        <option value="">Select Module</option>
                        <option value="auth">Authentication</option>
                        <option value="user">User Management</option>
                        <option value="transaction">Transactions</option>
                        <option value="money">Money Management</option>
                        <option value="storage">Storage Management</option>
                        <option value="hr">Human Resources</option>
                        <option value="promotion">Promotions</option>
                        <option value="reports">Reports</option>
                        <option value="settings">Settings</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"
                              placeholder="Describe what this permission allows users to do"></textarea>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Create Permission
                    </button>
                    <a href="<?= site_url('/permissions') ?>" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Common Permissions Examples -->
<div class="card shadow mt-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Common Permission Examples</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Standard Actions:</h6>
                <ul class="list-unstyled">
                    <li><code>module_view</code> - View module pages</li>
                    <li><code>module_create</code> - Create new records</li>
                    <li><code>module_edit</code> - Edit existing records</li>
                    <li><code>module_delete</code> - Delete records</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Module Examples:</h6>
                <ul class="list-unstyled">
                    <li><code>user_view</code> - View user list</li>
                    <li><code>transaction_create</code> - Create transactions</li>
                    <li><code>storage_edit</code> - Edit storage items</li>
                    <li><code>hr_delete</code> - Delete HR records</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
