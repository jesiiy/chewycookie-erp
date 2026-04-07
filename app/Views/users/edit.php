<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2" style="color: #5C7F32; font-weight: 700;">Edit User</h1>
        <p class="text-muted">Modify user information and permissions</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/users') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Users
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- User Form -->
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">User Information</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= site_url('/users/update/' . $user['id']) ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" required
                                   value="<?= old('username', $user['username']) ?>"
                                   placeholder="Enter username">
                            <?php if (isset($validation['username'])): ?>
                                <div class="text-danger small"><?= esc($validation['username']) ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?= old('email', $user['email']) ?>"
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
                                   value="<?= old('full_name', $user['full_name']) ?>"
                                   placeholder="Enter full name">
                            <?php if (isset($validation['full_name'])): ?>
                                <div class="text-danger small"><?= esc($validation['full_name']) ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role *</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin" <?= (old('role', $user['role']) == 'admin') ? 'selected' : '' ?>>Administrator</option>
                                <option value="manager" <?= (old('role', $user['role']) == 'manager') ? 'selected' : '' ?>>Manager</option>
                                <option value="accountant" <?= (old('role', $user['role']) == 'accountant') ? 'selected' : '' ?>>Accountant</option>
                                <option value="warehouse" <?= (old('role', $user['role']) == 'warehouse') ? 'selected' : '' ?>>Warehouse Staff</option>
                                <option value="employee" <?= (old('role', $user['role']) == 'employee') ? 'selected' : '' ?>>Employee</option>
                            </select>
                            <?php if (isset($validation['role'])): ?>
                                <div class="text-danger small"><?= esc($validation['role']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="Leave blank to keep current password">
                            <div class="form-text">Leave blank to keep current password</div>
                            <?php if (isset($validation['password'])): ?>
                                <div class="text-danger small"><?= esc($validation['password']) ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                   placeholder="Confirm new password">
                            <?php if (isset($validation['password_confirm'])): ?>
                                <div class="text-danger small"><?= esc($validation['password_confirm']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update User
                            </button>
                            <a href="<?= site_url('/users') ?>" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Permissions Management -->
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= site_url('/permissions') ?>" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-shield-alt me-2"></i>Manage Permissions
                    </a>
                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="window.location.reload()">
                        <i class="fas fa-sync me-2"></i>Refresh
                    </button>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <h6>User Info</h6>
                    <p><strong>ID:</strong> <?= $user['id'] ?></p>
                    <p><strong>Created:</strong> <?= \App\Helpers\SettingsHelper::formatDateTime($user['created_at']) ?></p>
                    <p><strong>Last Login:</strong> 
                        <?php if ($user['last_login']): ?>
                            <?= \App\Helpers\SettingsHelper::formatDateTime($user['last_login']) ?>
                        <?php else: ?>
                            <span class="text-muted">Never</span>
                        <?php endif; ?>
                    </p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?= $user['is_active'] ? 'success' : 'secondary' ?>">
                            <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Current Permissions --><style>
    /* Styling for a cleaner permission layout */
    .permission-module-title {
        color: #5C7F32;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 5px;
        margin-bottom: 12px;
    }

    .permission-item {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 8px 12px;
        margin-bottom: 8px;
        transition: all 0.2s;
        border: 1px solid transparent;
    }

    .permission-item:hover {
        background: #fff;
        border-color: #6b8e23;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .perm-icon {
        color: #6b8e23;
        margin-right: 8px;
    }
    
    .main-card {
        border-radius: 1.5rem !important;
        border: none !important;
    }
</style>

<div class="card shadow main-card mt-4">
    <div class="card-header py-3" style="background:  #6b8e23;">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-shield-alt me-2"></i> Current Permissions
        </h6>
    </div>
    <div class="card-body p-4">
        <?php if (empty($user_permissions)): ?>
            <div class="text-center py-5">
                <i class="fas fa-user-shield fa-3x text-muted mb-3"></i>
                <p class="text-muted">No specific permissions assigned to this user.</p>
                <a href="<?= site_url('/permissions') ?>" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i>Assign Permissions
                </a>
            </div>
        <?php else: ?>
            <?php 
            $permissionsByModule = [];
            foreach ($user_permissions as $permission) {
                $permissionsByModule[$permission['module']][] = $permission;
            }
            ?>
            
            <div class="row">
                <?php foreach ($permissionsByModule as $module => $modulePermissions): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="permission-module-title">
                            <i class="fas fa-folder-open me-2"></i><?= ucfirst($module) ?>
                        </div>
                        <div class="d-flex flex-column">
                            <?php foreach ($modulePermissions as $permission): ?>
                                <div class="permission-item d-flex align-items-center">
                                    <i class="fas fa-check-circle perm-icon"></i>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                            <?= esc($permission['name']) ?>
                                        </div>
                                        <?php if ($permission['description']): ?>
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                <?= esc($permission['description']) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <hr class="my-4 opacity-25">
            
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    <i class="fas fa-info-circle me-1"></i> These permissions are currently active for this account.
                </span>
                <a href="<?= site_url('/permissions') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                    <i class="fas fa-edit me-2"></i>Modify Permissions
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('templates/footer') ?>
