<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/hr/edit/' . $employee['id']) ?>" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit Employee
            </a>
            <a href="<?= site_url('/hr') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Employees
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" 
                     style="width: 100px; height: 100px; font-size: 36px;">
                    <?= strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'] ?? '', 0, 1)) ?>
                </div>
                <h5 class="card-title"><?= esc($employee['first_name'] . ' ' . ($employee['last_name'] ?? '')) ?></h5>
                <p class="text-muted"><?= esc($employee['position'] ?? 'Not Assigned') ?></p>
                
                <span class="badge bg-<?= $employee['status'] == 'active' ? 'success' : 'secondary' ?>">
                    <?= ucfirst($employee['status']) ?>
                </span>
            </div>
        </div>

        <div class="card shadow mt-3">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= site_url('/hr/edit/' . $employee['id']) ?>" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>Edit Employee
                    </a>
                    <?php if ($employee['user_id']): ?>
                        <a href="<?= site_url('/auth/profile') ?>" class="btn btn-outline-info">
                            <i class="fas fa-user me-2"></i>User Account
                        </a>
                    <?php endif; ?>
                    <a href="<?= site_url('/hr/payroll') ?>" class="btn btn-outline-success">
                        <i class="fas fa-money-bill-wave me-2"></i>Payroll Info
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Employee Details</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Personal Information</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Employee ID:</strong></td>
                                <td><code><?= esc($employee['employee_id']) ?></code></td>
                            </tr>
                            <tr>
                                <td><strong>Full Name:</strong></td>
                                <td><?= esc($employee['first_name'] . ' ' . ($employee['last_name'] ?? '')) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?= esc($employee['email'] ?? 'Not provided') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Phone:</strong></td>
                                <td><?= esc($employee['phone'] ?? 'Not provided') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Address:</strong></td>
                                <td><?= esc($employee['address'] ?? 'Not provided') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Birth Date:</strong></td>
                                <td><?= $employee['birth_date'] ? date('d M Y', strtotime($employee['birth_date'])) : 'Not provided' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Gender:</strong></td>
                                <td><?= ucfirst($employee['gender'] ?? 'Not specified') ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Job Information</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Department:</strong></td>
                                <td><?= esc($employee['department'] ?? 'Not assigned') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Position:</strong></td>
                                <td><?= esc($employee['position'] ?? 'Not assigned') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Salary:</strong></td>
                                <td>
                                    <?php if ($employee['salary']): ?>
                                        <?= 'Rp ' . number_format($employee['salary'], 0, ',', '.') ?>
                                    <?php else: ?>
                                        Not specified
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Hire Date:</strong></td>
                                <td><?= $employee['hire_date'] ? date('d M Y', strtotime($employee['hire_date'])) : 'Not specified' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-<?= $employee['status'] == 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($employee['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php if ($employee['username']): ?>
                                <tr>
                                    <td><strong>Username:</strong></td>
                                    <td><?= esc($employee['username']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Role:</strong></td>
                                    <td><?= ucfirst($employee['role']) ?></td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($employee['salary']): ?>
            <div class="card shadow mt-3">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-white">Salary Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h5 class="text-primary">Monthly Salary</h5>
                                <h3><?= 'Rp ' . number_format($employee['salary'], 0, ',', '.') ?></h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h5 class="text-success">Annual Salary</h5>
                                <h3><?= 'Rp ' . number_format($employee['salary'] * 12, 0, ',', '.') ?></h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h5 class="text-info">Daily Rate</h5>
                                <h3><?= 'Rp ' . number_format($employee['salary'] / 22, 0, ',', '.') ?></h3>
                                <small class="text-muted">(Based on 22 work days)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('templates/footer') ?>
