<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2" style="color: #878e23ff; font-weight: 700;">Create User</h1>
        <p class="text-muted">Add a new system user</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/users') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Users
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">User Details</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= site_url('/users/store') ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Username *</label>
                    <input type="text" class="form-control" id="username" name="username" required
                           value="<?= old('username') ?>"
                           placeholder="Enter username">
                    <?php if (isset($validation['username'])): ?>
                        <div class="text-danger small"><?= esc($validation['username']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" required
                           value="<?= old('email') ?>"
                           placeholder="Enter email address">
                    <?php if (isset($validation['email'])): ?>
                        <div class="text-danger small"><?= esc($validation['email']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="full_name" class="form-label">Full Name *</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" required
                           value="<?= old('full_name') ?>"
                           placeholder="Enter full name">
                    <?php if (isset($validation['full_name'])): ?>
                        <div class="text-danger small"><?= esc($validation['full_name']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="role" class="form-label">Role *</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="">Select Role</option>
                        <option value="admin" <?= (old('role') == 'admin') ? 'selected' : '' ?>>Administrator</option>
                        <option value="manager" <?= (old('role') == 'manager') ? 'selected' : '' ?>>Manager</option>
                        <option value="accountant" <?= (old('role') == 'accountant') ? 'selected' : '' ?>>Accountant</option>
                        <option value="warehouse" <?= (old('role') == 'warehouse') ? 'selected' : '' ?>>Warehouse Staff</option>
                        <option value="employee" <?= (old('role') == 'employee') ? 'selected' : '' ?>>Employee</option>
                    </select>
                    <?php if (isset($validation['role'])): ?>
                        <div class="text-danger small"><?= esc($validation['role']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password *</label>
                    <input type="password" class="form-control" id="password" name="password" required
                           placeholder="Enter password">
                    <?php if (isset($validation['password'])): ?>
                        <div class="text-danger small"><?= esc($validation['password']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="password_confirm" class="form-label">Confirm Password *</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" required
                           placeholder="Confirm password">
                    <?php if (isset($validation['password_confirm'])): ?>
                        <div class="text-danger small"><?= esc($validation['password_confirm']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Create User
                    </button>
                    <a href="<?= site_url('/users') ?>" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Role Information -->
<div class="card shadow mt-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Role Information</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Administrator</h6>
                <ul>
                    <li>Full system access</li>
                    <li>Can manage all users</li>
                    <li>Can access system settings</li>
                    <li>Can manage permissions</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Manager</h6>
                <ul>
                    <li>Business operations management</li>
                    <li>Can manage users (except deletion)</li>
                    <li>Cannot access system settings</li>
                    <li>Full reporting access</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Accountant</h6>
                <ul>
                    <li>Financial operations</li>
                    <li>Money and transaction management</li>
                    <li>Payroll access</li>
                    <li>Limited user management</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Warehouse Staff</h6>
                <ul>
                    <li>Inventory management</li>
                    <li>Storage operations</li>
                    <li>Basic transaction creation</li>
                    <li>Limited reporting</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Employee</h6>
                <ul>
                    <li>Basic system access</li>
                    <li>View and create transactions</li>
                    <li>View inventory levels</li>
                    <li>View reports</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
