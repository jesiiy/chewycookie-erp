<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#promotionCreateModal">
                <i class="fas fa-plus me-2"></i>Add Promotion
            </button>
            <a href="<?= site_url('/promotion/report') ?>" class="btn btn-outline-info">
                <i class="fas fa-chart-bar me-2"></i>Report
            </a>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Active Promotions
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($active_promotions) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Upcoming
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($upcoming_promotions) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Promotions
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($promotions) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Usage
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= array_sum(array_column($promotions, 'usage_count')) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">All Promotions</h6>
    </div>
    <div class="card-body">
        <?php if (empty($promotions)): ?>
            <div class="text-center py-4">
                <i class="fas fa-tags fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No promotions found. Create your first promotion to get started.</p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#promotionCreateModal">
                    <i class="fas fa-plus me-2"></i>Add Promotion
                </button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Promotion Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Discount</th>
                            <th>Period</th>
                            <th>Usage</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($promotions as $promotion): ?>
                            <tr>
                                <td>
                                    <code><?= esc($promotion['promotion_code']) ?></code>
                                </td>
                                <td>
                                    <strong><?= esc($promotion['promotion_name']) ?></strong>
                                    <?php if ($promotion['description']): ?>
                                        <br><small class="text-muted"><?= (strlen($promotion['description']) > 50) 
                                            ? substr($promotion['description'], 0, 50) . '...' 
                                            : $promotion['description'] ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= ucfirst($promotion['promotion_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($promotion['discount_type'] == 'percentage'): ?>
                                        <?= $promotion['discount_value'] ?>%
                                    <?php else: ?>
                                        <?= 'Rp ' . number_format($promotion['discount_value'], 0, ',', '.') ?>
                                    <?php endif; ?>
                                    <?php if ($promotion['min_purchase']): ?>
                                        <br><small class="text-muted">Min: <?= 'Rp ' . number_format($promotion['min_purchase'], 0, ',', '.') ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small>
                                        <?= \App\Helpers\SettingsHelper::formatDate($promotion['start_date']) ?>
                                        <br>
                                        <?= \App\Helpers\SettingsHelper::formatDate($promotion['end_date']) ?>
                                    </small>
                                </td>
                                <td>
                                    <small>
                                        <?= $promotion['usage_count'] ?>
                                        <?php if ($promotion['usage_limit']): ?>
                                            / <?= $promotion['usage_limit'] ?>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <?php
                                    $currentDate = \App\Helpers\SettingsHelper::formatDate(date('Y-m-d'));
                                    $status = 'secondary';
                                    $statusText = 'Inactive';
                                    
                                    if ($promotion['is_active'] && $currentDate >= $promotion['start_date'] && $currentDate <= $promotion['end_date']) {
                                        $status = 'success';
                                        $statusText = 'Active';
                                    } elseif ($promotion['is_active'] && $currentDate < $promotion['start_date']) {
                                        $status = 'info';
                                        $statusText = 'Upcoming';
                                    } elseif (!$promotion['is_active']) {
                                        $status = 'secondary';
                                        $statusText = 'Inactive';
                                    } else {
                                        $status = 'warning';
                                        $statusText = 'Expired';
                                    }
                                    ?>
                                    <span class="badge bg-<?= $status ?>">
                                        <?= $statusText ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-warning" 
                                                onclick="editPromotion(<?= $promotion['id'] ?>)"
                                                data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= site_url('/promotion/toggleStatus/' . $promotion['id']) ?>" 
                                           class="btn btn-outline-<?= $promotion['is_active'] ? 'secondary' : 'success' ?>" 
                                           data-bs-toggle="tooltip" 
                                           title="<?= $promotion['is_active'] ? 'Deactivate' : 'Activate' ?>">
                                            <i class="fas fa-<?= $promotion['is_active'] ? 'pause' : 'play' ?>"></i>
                                        </a>
                                        <a href="<?= site_url('/promotion/delete/' . $promotion['id']) ?>" 
                                           class="btn btn-outline-danger" 
                                           onclick="return confirmDelete(event)"
                                           data-bs-toggle="tooltip" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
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

<?= $this->include('templates/modals') ?>
<?= $this->include('templates/modal_scripts') ?>
<?= $this->include('templates/footer') ?>
