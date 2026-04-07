<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h5 class="text-muted">Department Overview</h5>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/hr') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Employees
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Departments</h6>
    </div>
    <div class="card-body">
        <?php if (empty($departments)): ?>
            <div class="text-center py-4">
                <i class="fas fa-building fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No departments found.</p>
                <a href="<?= site_url('/hr/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Employee
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($departments as $department): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            <?= esc($department['department']) ?>
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?= $department['count'] ?> Employee<?= $department['count'] > 1 ? 's' : '' ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <a href="<?= site_url('/hr/department/' . urlencode($department['department'])) ?>" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-4">
                <h6 class="text-primary mb-3">Department Summary</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Employee Count</th>
                                <th>Percentage</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalEmployees = array_sum(array_column($departments, 'count'));
                            foreach ($departments as $department): 
                                $percentage = $totalEmployees > 0 ? ($department['count'] / $totalEmployees) * 100 : 0;
                            ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($department['department']) ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= $department['count'] ?></span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: <?= $percentage ?>%"
                                                 aria-valuenow="<?= $percentage ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                                <?= number_format($percentage, 1) ?>%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="<?= site_url('/hr/department/' . urlencode($department['department'])) ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td>Total</td>
                                <td>
                                    <span class="badge bg-success"><?= $totalEmployees ?></span>
                                </td>
                                <td>100%</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('templates/footer') ?>
