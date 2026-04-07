<?php
function getRoleBadgeColor($role) {
    $colors = [
        'admin' => 'danger',
        'manager' => 'warning',
        'accountant' => 'info',
        'warehouse' => 'secondary',
        'employee' => 'primary'
    ];
    return $colors[$role] ?? 'secondary';
}
?>

<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2" style="color: #878e23ff; font-weight: 700;">User Management</h1>
        <p class="text-muted">Manage system users and their permissions</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/users/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add User
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">System Users</h6>
    </div>
    <div class="card-body">
        <?php if (empty($users)): ?>
            <div class="text-center py-4">
                <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No users found. Create your first user to get started.</p>
                <a href="<?= site_url('/users/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add User
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Permissions</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($user['username']) ?></strong>
                                </td>
                                <td><?= esc($user['full_name']) ?></td>
                                <td><?= esc($user['email']) ?></td>
                                <td>
                                    <span class="badge bg-<?= getRoleBadgeColor($user['role']) ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $user['is_active'] ? 'success' : 'secondary' ?>">
                                        <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= $user['permission_count'] ?> permissions</span>
                                </td>
                                <td>
                                    <?php if ($user['last_login']): ?>
                                        <?= \App\Helpers\SettingsHelper::formatDateTime($user['last_login']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" 
                                                class="btn btn-outline-info" 
                                                onclick="editUser(<?= $user['id'] ?>)"
                                                data-bs-toggle="tooltip" 
                                                title="Edit User">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-outline-<?= $user['is_active'] ? 'warning' : 'success' ?>" 
                                                onclick="toggleUserStatus(<?= $user['id'] ?>, <?= $user['is_active'] ? 'false' : 'true' ?>)"
                                                data-bs-toggle="tooltip" 
                                                title="<?= $user['is_active'] ? 'Deactivate' : 'Activate' ?> User">
                                            <i class="fas fa-<?= $user['is_active'] ? 'ban' : 'check' ?>"></i>
                                        </button>
                                        <?php if ($user['id'] != session()->get('user_id')): ?>
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                onclick="deleteUser(<?= $user['id'] ?>, '<?= esc($user['username']) ?>')"
                                                data-bs-toggle="tooltip" 
                                                title="Delete User">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <?php endif; ?>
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
function editUser(id) {
    window.location.href = `<?= site_url('/users/edit/') ?>${id}`;
}

function toggleUserStatus(id, activate) {
    if (confirm(`Are you sure you want to ${activate ? 'activate' : 'deactivate'} this user?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= site_url('/users/toggleStatus/') ?>${id}`;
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

function deleteUser(id, username) {
    if (confirm(`Are you sure you want to delete "${username}"?\n\nThis action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= site_url('/users/delete/') ?>${id}`;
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
