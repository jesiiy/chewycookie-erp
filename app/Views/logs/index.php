<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/logs/search') ?>" class="btn btn-outline-info">
                <i class="fas fa-search me-2"></i>Search Logs
            </a>
            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#clearLogsModal">
                <i class="fas fa-trash me-2"></i>Clear Old Logs
            </button>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="get" action="<?= site_url('/logs') ?>">
                    <div class="input-group">
                        <select class="form-select" name="module">
                            <option value="">All Modules</option>
                            <?php foreach ($modules as $key => $name): ?>
                                <option value="<?= $key ?>" <?= $selected_module == $key ? 'selected' : '' ?>>
                                    <?= $name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select class="form-select" name="limit">
                            <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                            <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                            <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                        </select>
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="<?= site_url('/logs') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">
            Activity Logs 
            <?php if ($selected_module): ?>
                - <?= $modules[$selected_module] ?>
            <?php endif; ?>
        </h6>
    </div>
    <div class="card-body">
        <?php if (empty($logs)): ?>
            <div class="text-center py-4">
                <i class="fas fa-history fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No activity logs found.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td>
                                    <small><?= date('d M Y H:i:s', strtotime($log['created_at'])) ?></small>
                                </td>
                                <td>
                                    <?php if ($log['full_name']): ?>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; font-size: 10px;">
                                                <?= strtoupper(substr($log['full_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold"><?= esc($log['full_name']) ?></div>
                                                <small class="text-muted"><?= esc($log['username']) ?></small>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">System</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= ucfirst($log['action']) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= ucfirst($log['module']) ?></span>
                                </td>
                                <td>
                                    <small><?= esc($log['description'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <small class="text-muted"><?= esc($log['ip_address'] ?? '-') ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Showing <?= count($logs) ?> recent entries
                </small>
                <a href="<?= site_url('/logs/search') ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search me-1"></i>Advanced Search
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Clear Logs Modal -->
<div class="modal fade" id="clearLogsModal" tabindex="-1" aria-labelledby="clearLogsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clearLogsModalLabel">Clear Old Activity Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('/logs/clear') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p>This will permanently delete activity logs older than the specified number of days.</p>
                    <div class="mb-3">
                        <label for="days" class="form-label">Delete logs older than (days):</label>
                        <select class="form-select" id="days" name="days">
                            <option value="7">7 days</option>
                            <option value="30" selected>30 days</option>
                            <option value="90">90 days</option>
                            <option value="180">180 days</option>
                            <option value="365">1 year</option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Clear Logs
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
