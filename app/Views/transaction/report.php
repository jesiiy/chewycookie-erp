<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/transaction') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Transactions
            </a>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Transaction Report Filters</h6>
    </div>
    <div class="card-body">
        <form method="get" action="<?= site_url('/transaction/report') ?>">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" 
                           value="<?= esc($start_date) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" 
                           value="<?= esc($end_date) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>Generate Report
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">Total Income</h5>
                <h2><?= 'Rp ' . number_format($summary['income'], 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-danger">Total Expense</h5>
                <h2><?= 'Rp ' . number_format($summary['expense'], 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary">Net Amount</h5>
                <h2 class="<?= $summary['net'] >= 0 ? 'text-success' : 'text-danger' ?>">
                    <?= 'Rp ' . number_format($summary['net'], 0, ',', '.') ?>
                </h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-white">
            Transaction Report 
            <small class="text-muted"> (<?= \App\Helpers\SettingsHelper::formatDate($start_date) ?> - <?= \App\Helpers\SettingsHelper::formatDate($end_date) ?>)</small>
        </h6>
        <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-success" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Print
            </button>
            <button class="btn btn-outline-primary" onclick="exportToExcel()">
                <i class="fas fa-file-excel me-1"></i>Export
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($transactions)): ?>
            <div class="text-center py-4">
                <i class="fas fa-exchange-alt fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No transactions found in the selected date range.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm" id="transactionTable">
                    <thead>
                        <tr>
                            <th>Transaction #</th>
                            <th>Date</th>
                            <th>Account</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Attachment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><strong><?= esc($transaction['transaction_number']) ?></strong></td>
                                <td><?= \App\Helpers\SettingsHelper::formatDate($transaction['transaction_date']) ?></td>
                                <td><?= esc($transaction['account_name']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $transaction['transaction_type'] == 'income' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($transaction['transaction_type']) ?>
                                    </span>
                                </td>
                                <td><?= esc($transaction['category']) ?></td>
                                <td class="fw-bold">
                                    <span class="<?= $transaction['transaction_type'] == 'income' ? 'text-success' : 'text-danger' ?>">
                                        <?= $transaction['transaction_type'] == 'income' ? '+' : '-' ?>
                                        <?= 'Rp ' . number_format($transaction['amount'], 0, ',', '.') ?>
                                    </span>
                                </td>
                                <td>
                                    <span title="<?= esc($transaction['description'] ?? '') ?>">
                                        <?= (strlen($transaction['description'] ?? '') > 30) 
                                            ? esc(substr($transaction['description'], 0, 30)) . '...' 
                                            : esc($transaction['description'] ?? '-') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($transaction['attachment'])): ?>
                                        <?php 
                                        $fileExtension = strtolower(pathinfo($transaction['attachment'], PATHINFO_EXTENSION));
                                        $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        ?>
                                        
                                        <?php if ($isImage): ?>
                                            <a href="<?= base_url('uploads/attachments/' . $transaction['attachment']) ?>" 
                                               target="_blank" 
                                               data-bs-toggle="tooltip" 
                                               title="View Image">
                                                <img src="<?= base_url('uploads/attachments/' . $transaction['attachment']) ?>" 
                                                     alt="Attachment" 
                                                     style="max-width: 40px; max-height: 40px; border-radius: 4px; cursor: pointer;"
                                                     class="img-thumbnail">
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= base_url('uploads/attachments/' . $transaction['attachment']) ?>" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary"
                                               data-bs-toggle="tooltip" 
                                               title="Download File">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="6">TOTAL</td>
                            <td class="text-success">+<?= 'Rp ' . number_format($summary['income'], 0, ',', '.') ?></td>
                            <td></td>
                        </tr>
                        <tr class="fw-bold">
                            <td colspan="6">TOTAL</td>
                            <td class="text-danger">-<?= 'Rp ' . number_format($summary['expense'], 0, ',', '.') ?></td>
                            <td></td>
                        </tr>
                        <tr class="fw-bold">
                            <td colspan="6">NET</td>
                            <td class="<?= $summary['net'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                <?= 'Rp ' . number_format($summary['net'], 0, ',', '.') ?>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function exportToExcel() {
    // Simple CSV export
    let csv = 'Transaction Number,Date,Account,Type,Category,Amount,Description\n';
    
    <?php foreach ($transactions as $transaction): ?>
    csv += '<?= esc($transaction['transaction_number']) ?>,' +
           '<?= \App\Helpers\SettingsHelper::formatDate($transaction['transaction_date']) ?>,' +
           '<?= esc($transaction['account_name']) ?>,' +
           '<?= ucfirst($transaction['transaction_type']) ?>,' +
           '<?= esc($transaction['category']) ?>,' +
           '<?= $transaction['transaction_type'] == 'income' ? '+' : '-' ?><?= number_format($transaction['amount'], 2, '.', '') ?>,' +
           '<?= str_replace('"', '""', esc($transaction['description'] ?? '')) ?>\n';
    <?php endforeach; ?>
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'transaction_report_' . \App\Helpers\SettingsHelper::formatDate(date('Y-m-d')) . '.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>

<?= $this->include('templates/footer') ?>
