<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h1 class="h2" style="color: #878e23ff; font-weight: 700;">Role Permissions Management</h1>
        <p class="text-muted">Manage user permissions and access control</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/permissions/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Permission
            </a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#assignPermissionsModal">
                <i class="fas fa-user-shield me-2"></i>Assign Permissions
            </button>
        </div>
    </div>
</div>

<!-- Module Filter -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Filter by Module</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= site_url('/permissions') ?>">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label for="module" class="form-label">Module</label>
                    <select class="form-select" id="module" name="module">
                        <option value="">All Modules</option>
                        <?php foreach ($modules as $module): ?>
                            <option value="<?= $module['module'] ?>" <?= ($selected_module == $module['module']) ? 'selected' : '' ?>>
                                <?= ucfirst($module['module']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Permissions Table -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Permissions</h6>
    </div>
    <div class="card-body">
        <?php if (empty($permissions)): ?>
            <div class="text-center py-4">
                <i class="fas fa-shield-alt fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No permissions found for this module.</p>
                <a href="<?= site_url('/permissions/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Permission
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Permission Name</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($permissions as $permission): ?>
                            <tr>
                                <td><strong><?= esc($permission['name']) ?></strong></td>
                                <td>
                                    <span class="badge bg-info"><?= ucfirst($permission['module']) ?></span>
                                </td>
                                <td><?= esc($permission['description'] ?? '-') ?></td>
                                <td><?= \App\Helpers\SettingsHelper::formatDate($permission['created_at']) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= site_url('/permissions/edit/' . $permission['id']) ?>" 
                                           class="btn btn-outline-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                onclick="deletePermission(<?= $permission['id'] ?>, '<?= esc($permission['name']) ?>')"
                                                data-bs-toggle="tooltip" 
                                                title="Delete">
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

<!-- Assign Permissions Modal -->
<div class="modal fade" id="assignPermissionsModal" tabindex="-1" aria-labelledby="assignPermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignPermissionsModalLabel">Assign Permissions to User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= site_url('/permissions/assignPermissions') ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Select User</label>
                        <select class="form-select" id="user_id" name="user_id" required onchange="loadUserPermissions(this.value)">
                            <option value="">Choose a user...</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id'] ?>"><?= esc($user['full_name']) ?> (<?= esc($user['username']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div id="permissionsContainer" style="display: none;">
                        <label class="form-label">Permissions</label>
                        <div class="row">
                            <?php 
                            $permissionsByModule = [];
                            foreach ($permissions as $permission) {
                                $permissionsByModule[$permission['module']][] = $permission;
                            }
                            
                            foreach ($permissionsByModule as $module => $modulePermissions): 
                            ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0"><?= ucfirst($module) ?></h6>
                                        </div>
                                        <div class="card-body p-2">
                                            <?php foreach ($modulePermissions as $permission): ?>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="<?= $permission['id'] ?>" 
                                                           id="perm_<?= $permission['id'] ?>" name="permissions[]">
                                                    <label class="form-check-label" for="perm_<?= $permission['id'] ?>">
                                                        <?= esc($permission['name']) ?>
                                                        <?php if ($permission['description']): ?>
                                                            <small class="text-muted">(<?= esc($permission['description']) ?>)</small>
                                                        <?php endif; ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Assign Permissions</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function deletePermission(id, permissionName) {
    if (confirm(`Are you sure you want to delete "${permissionName}"?\n\nThis action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= site_url('/permissions/delete/') ?>${id}`;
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

function loadUserPermissions(userId) {
    if (!userId) {
        document.getElementById('permissionsContainer').style.display = 'none';
        return;
    }
    
    fetch(`<?= site_url('/permissions/getUserPermissions/') ?>${userId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('permissionsContainer').style.display = 'block';
            
            // Clear all checkboxes
            document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Check user's permissions
            if (data.user_permissions) {
                data.user_permissions.forEach(permission => {
                    const checkbox = document.getElementById(`perm_${permission.id}`);
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error loading user permissions:', error);
        });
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
