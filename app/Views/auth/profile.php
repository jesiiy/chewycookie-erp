<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2">My Profile</h1>
        <p class="text-muted">Manage your personal information and account settings</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <!-- Profile Card -->
        <div class="card shadow mb-4">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <h5 class="card-title"><?= esc($user['full_name']) ?></h5>
                <p class="text-muted"><?= esc($user['role']) ?></p>
                <hr>
                <div class="text-start">
                    <p class="mb-2"><strong>Username:</strong> <?= esc($user['username']) ?></p>
                    <p class="mb-2"><strong>Email:</strong> <?= esc($user['email']) ?></p>
                    <p class="mb-2"><strong>Status:</strong> 
                        <?php if ($user['is_active']): ?>
                            <span class="badge bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php endif; ?>
                    </p>
                    <p class="mb-0"><strong>Member Since:</strong> <?= \App\Helpers\SettingsHelper::formatDate($user['created_at']) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Edit Profile Form -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Edit Profile</h6>
            </div>
            <div class="card-body">
                <form action="<?= site_url('/auth/updateProfile') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?= esc($user['full_name']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   value="<?= esc($user['username']) ?>" readonly>
                            <small class="text-muted">Username cannot be changed</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= esc($user['email']) ?>" required>
                    </div>

                    <hr>
                    <h6 class="mb-3">Change Password</h6>
                    <p class="text-muted mb-3">Leave blank if you don't want to change your password</p>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   minlength="6">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   minlength="6">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="<?= site_url('/dashboard') ?>" class="btn btn-outline-primary me-2">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <a href="<?= site_url('/logs') ?>" class="btn btn-outline-primary w-100">
                            <i class="fas fa-history me-2"></i>View Activity Logs
                        </a>
                    </div>
                    <div class="col-md-6 mb-2">
                        <button type="button" class="btn btn-outline-danger w-100" 
                                onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt me-2"></i>Sign Out
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmLogout() {
    if (confirm('Are you sure you want to sign out?')) {
        window.location.href = '<?= site_url('/auth/logout') ?>';
    }
}

// Password confirmation validation
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password && password !== confirmPassword) {
        e.preventDefault();
        alert('New password and confirm password do not match!');
        return false;
    }
});
</script>

<?= $this->include('templates/footer') ?>
