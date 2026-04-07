<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div>
        <h5 class="text-muted">Payroll Report</h5>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/hr') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Employees
            </a>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Report
            </button>
        </div>
    </div>
</div>

<!-- Payroll Summary Cards -->
<div class="row mb-4">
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
                            Monthly Payroll
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= 'Rp ' . number_format($total_payroll, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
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
                            Annual Payroll
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= 'Rp ' . number_format($total_payroll * 12, 0, ',', '.') ?>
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
                            Average Salary
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= 'Rp ' . number_format($total_payroll / max(count($employees), 1), 0, ',', '.') ?>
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

<!-- Payroll Table -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Employee Payroll Details</h6>
    </div>
    <div class="card-body">
        <?php if (empty($employees)): ?>
            <div class="text-center py-4">
                <i class="fas fa-money-bill-wave fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No employees found for payroll calculation.</p>
                <a href="<?= site_url('/hr/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Employee
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover" id="payrollTable">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Monthly Salary</th>
                            <th>Annual Salary</th>
                            <th>Daily Rate</th>
                            <th>Hourly Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalMonthly = 0;
                        $totalAnnual = 0;
                        foreach ($employees as $employee): 
                            $monthlySalary = $employee['salary'] ?? 0;
                            $annualSalary = $monthlySalary * 12;
                            $dailyRate = $monthlySalary / 22; // Based on 22 work days
                            $hourlyRate = $dailyRate / 8; // Based on 8 work hours
                            
                            $totalMonthly += $monthlySalary;
                            $totalAnnual += $annualSalary;
                        ?>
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
                                <td><?= esc($employee['department'] ?? 'Not assigned') ?></td>
                                <td><?= esc($employee['position'] ?? 'Not assigned') ?></td>
                                <td>
                                    <span class="badge bg-<?= $employee['status'] == 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($employee['status']) ?>
                                    </span>
                                </td>
                                <td class="fw-bold">
                                    <?= 'Rp ' . number_format($monthlySalary, 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?= 'Rp ' . number_format($annualSalary, 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?= 'Rp ' . number_format($dailyRate, 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?= 'Rp ' . number_format($hourlyRate, 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold bg-light">
                            <td colspan="5">TOTAL</td>
                            <td class="text-success">
                                <?= 'Rp ' . number_format($totalMonthly, 0, ',', '.') ?>
                            </td>
                            <td class="text-info">
                                <?= 'Rp ' . number_format($totalAnnual, 0, ',', '.') ?>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <!-- Department Breakdown -->
            <div class="mt-4">
                <h6 class="text-primary mb-3">Payroll by Department</h6>
                <div class="row">
                    <?php 
                    $departmentPayroll = [];
                    foreach ($employees as $employee) {
                        $dept = $employee['department'] ?? 'Unassigned';
                        if (!isset($departmentPayroll[$dept])) {
                            $departmentPayroll[$dept] = [
                                'count' => 0,
                                'total' => 0
                            ];
                        }
                        $departmentPayroll[$dept]['count']++;
                        $departmentPayroll[$dept]['total'] += $employee['salary'] ?? 0;
                    }
                    
                    foreach ($departmentPayroll as $dept => $data): 
                        $percentage = $totalMonthly > 0 ? ($data['total'] / $totalMonthly) * 100 : 0;
                    ?>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title"><?= esc($dept) ?></h6>
                                    <p class="card-text">
                                        <small class="text-muted"><?= $data['count'] ?> employee<?= $data['count'] > 1 ? 's' : '' ?></small><br>
                                        <strong><?= 'Rp ' . number_format($data['total'], 0, ',', '.') ?></strong><br>
                                        <small class="text-muted"><?= number_format($percentage, 1) ?>% of total payroll</small>
                                    </p>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: <?= $percentage ?>%"
                                             aria-valuenow="<?= $percentage ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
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
    
    .table thead {
        display: table-header-group;
    }
    
    .table tfoot {
        display: table-footer-group;
    }
}
</style>

<?= $this->include('templates/footer') ?>
