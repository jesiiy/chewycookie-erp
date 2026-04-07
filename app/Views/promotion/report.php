<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h5 class="text-muted">Promotion Report</h5>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/promotion') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Promotions
            </a>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Report
            </button>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-left-success shadow py-2">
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
    
    <div class="col-md-3">
        <div class="card border-left-info shadow py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Upcoming Promotions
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
    
    <div class="col-md-3">
        <div class="card border-left-warning shadow py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Expired Promotions
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($expired_promotions) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-left-primary shadow py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Promotions
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($active_promotions) + count($upcoming_promotions) + count($expired_promotions) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Promotions -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Active Promotions</h6>
    </div>
    <div class="card-body">
        <?php if (empty($active_promotions)): ?>
            <div class="text-center py-3">
                <i class="fas fa-tags fa-2x text-gray-300 mb-2"></i>
                <p class="text-muted">No active promotions at the moment.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Discount</th>
                            <th>Usage</th>
                            <th>End Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($active_promotions as $promotion): ?>
                            <tr>
                                <td><code><?= esc($promotion['promotion_code']) ?></code></td>
                                <td><?= esc($promotion['promotion_name']) ?></td>
                                <td>
                                    <span class="badge bg-info"><?= ucfirst($promotion['promotion_type']) ?></span>
                                </td>
                                <td>
                                    <?php if ($promotion['discount_type'] == 'percentage'): ?>
                                        <?= $promotion['discount_value'] ?>%
                                    <?php else: ?>
                                        Rp <?= number_format($promotion['discount_value'], 0, ',', '.') ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= $promotion['usage_count'] ?></span>
                                    <?php if ($promotion['usage_limit']): ?>
                                        / <?= $promotion['usage_limit'] ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-success"><?= \App\Helpers\SettingsHelper::formatDate($promotion['end_date']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Upcoming Promotions -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Upcoming Promotions</h6>
    </div>
    <div class="card-body">
        <?php if (empty($upcoming_promotions)): ?>
            <div class="text-center py-3">
                <i class="fas fa-calendar fa-2x text-gray-300 mb-2"></i>
                <p class="text-muted">No upcoming promotions scheduled.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Discount</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcoming_promotions as $promotion): ?>
                            <tr>
                                <td><code><?= esc($promotion['promotion_code']) ?></code></td>
                                <td><?= esc($promotion['promotion_name']) ?></td>
                                <td>
                                    <span class="badge bg-info"><?= ucfirst($promotion['promotion_type']) ?></span>
                                </td>
                                <td>
                                    <?php if ($promotion['discount_type'] == 'percentage'): ?>
                                        <?= $promotion['discount_value'] ?>%
                                    <?php else: ?>
                                        Rp <?= number_format($promotion['discount_value'], 0, ',', '.') ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-info"><?= date('d M Y', strtotime($promotion['start_date'])) ?></span>
                                </td>
                                <td>
                                    <span class="text-warning"><?= date('d M Y', strtotime($promotion['end_date'])) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Expired Promotions -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Expired Promotions</h6>
    </div>
    <div class="card-body">
        <?php if (empty($expired_promotions)): ?>
            <div class="text-center py-3">
                <i class="fas fa-clock fa-2x text-gray-300 mb-2"></i>
                <p class="text-muted">No expired promotions.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Discount</th>
                            <th>Total Usage</th>
                            <th>Expired Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expired_promotions as $promotion): ?>
                            <tr class="text-muted">
                                <td><code><?= esc($promotion['promotion_code']) ?></code></td>
                                <td><?= esc($promotion['promotion_name']) ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?= ucfirst($promotion['promotion_type']) ?></span>
                                </td>
                                <td>
                                    <?php if ($promotion['discount_type'] == 'percentage'): ?>
                                        <?= $promotion['discount_value'] ?>%
                                    <?php else: ?>
                                        Rp <?= number_format($promotion['discount_value'], 0, ',', '.') ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= $promotion['usage_count'] ?></span>
                                </td>
                                <td>
                                    <span class="text-danger"><?= date('d M Y', strtotime($promotion['end_date'])) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
@media print {
    .btn-toolbar, .no-print {
        display: none !important;
    }
    
    .card {
        page-break-inside: avoid;
    }
    
    .table {
        page-break-inside: auto;
    }
}
</style>

<?= $this->include('templates/footer') ?>
