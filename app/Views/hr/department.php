<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h5 class="text-muted">Department: <?= esc($department) ?></h5>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/hr/departments') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Departments
            </a>
            <a href="<?= site_url('/hr') ?>" class="btn btn-outline-primary">
                <i class="fas fa-users me-2"></i>All Employees
            </a>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Employees in <?= esc($department) ?></h6>
    </div>
    <div class="card-body">
        <?php if (empty($employees)): ?>
            <div class="text-center py-4">
                <i class="fas fa-user-slash fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No employees found in this department.</p>
                <a href="<?= site_url('/hr/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Employee
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $employee): ?>
                            <tr>
                                <td><code><?= esc($employee['employee_id']) ?></code></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                             style="width: 32px; height: 32px; font-size: 12px;">
                                            <?= strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'] ?? '', 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong><?= esc($employee['first_name'] . ' ' . ($employee['last_name'] ?? '')) ?></strong>
                                            <?php if ($employee['username']): ?>
                                                <br><small class="text-muted">@<?= esc($employee['username']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= esc($employee['position'] ?? 'Not assigned') ?></td>
                                <td>
                                    <?php if ($employee['email']): ?>
                                        <a href="mailto:<?= esc($employee['email']) ?>" class="text-decoration-none">
                                            <?= esc($employee['email']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Not provided</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($employee['phone'] ?? 'Not provided') ?></td>
                                <td>
                                    <span class="badge bg-<?= $employee['status'] == 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($employee['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= site_url('/hr/detail/' . $employee['id']) ?>" 
                                           class="btn btn-outline-info" 
                                           data-bs-toggle="tooltip" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= site_url('/hr/edit/' . $employee['id']) ?>" 
                                           class="btn btn-outline-warning" 
                                           data-bs-toggle="tooltip" 
                                           title="Edit Employee">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Department Statistics -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card border-left-primary shadow py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Employees
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?= count($employees) ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card border-left-success shadow py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Active Employees
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?= count(array_filter($employees, fn($e) => $e['status'] == 'active')) ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-check fa-2x text-gray-300"></i>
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
                                        With User Accounts
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?= count(array_filter($employees, fn($e) => !empty($e['username']))) ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-shield fa-2x text-gray-300"></i>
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
                                        Total Monthly Payroll
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?= 'Rp ' . number_format(array_sum(array_filter(array_column($employees, 'salary'))), 0, ',', '.') ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('templates/footer') ?>
