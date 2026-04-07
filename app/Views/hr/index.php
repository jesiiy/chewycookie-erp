<?= $this->include('templates/header') ?>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Employees
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $total_employees ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Monthly Payroll
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= 'Rp ' . number_format($total_salary, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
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
                            Departments
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= count($departments) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-building fa-2x text-gray-300"></i>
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
                            Avg Salary
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= 'Rp ' . number_format($total_employees > 0 ? $total_salary / $total_employees : 0, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white">Recent Employees</h6>
                <div class="btn-group btn-group-sm">
                    <a href="<?= site_url('/hr') ?>" class="btn btn-outline-white">
                        View All
                    </a>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeCreateModal">
                        <i class="fas fa-plus me-2"></i>Add Employee
                    </button>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($employees)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">No employees found. Add your first employee to get started.</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeCreateModal">
                            <i class="fas fa-plus me-2"></i>Add Employee
                        </button>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($employees, 0, 5) as $employee): ?>
                                    <tr>
                                        <td><?= esc($employee['employee_id']) ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                                    <?= strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'] ?? '', 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?= esc($employee['first_name'] . ' ' . ($employee['last_name'] ?? '')) ?></div>
                                                    <small class="text-muted"><?= esc($employee['email']) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= esc($employee['department'] ?? '-') ?></td>
                                        <td><?= esc($employee['position'] ?? '-') ?></td>
                                        <td>
                                            <span class="badge bg-<?= $employee['status'] == 'active' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($employee['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= site_url('/hr/detail/' . $employee['id']) ?>" 
                                                   class="btn btn-outline-primary" data-bs-toggle="tooltip" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="editEmployee(<?= $employee['id'] ?>)"
                                                        data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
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
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white">Departments</h6>
                <a href="<?= site_url('/hr/departments') ?>" class="btn btn-sm btn-outline-white">
                    View All
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($departments)): ?>
                    <p class="text-muted text-center">No departments found.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($departments as $department): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= esc($department['department']) ?></h6>
                                        <small class="text-muted">Department</small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">
                                        <?= $department['count'] ?> employees
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-white">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeCreateModal">
                        <i class="fas fa-user-plus me-2"></i>Add Employee
                    </button>
                    <a href="<?= site_url('/hr/departments') ?>" class="btn btn-outline-info">
                        <i class="fas fa-building me-2"></i>View Departments
                    </a>
                    <a href="<?= site_url('/hr/payroll') ?>" class="btn btn-outline-success">
                        <i class="fas fa-money-bill-wave me-2"></i>Payroll Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/modals') ?>
<?= $this->include('templates/modal_scripts') ?>
<?= $this->include('templates/footer') ?>
