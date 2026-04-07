<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transactionCreateModal">
                <i class="fas fa-plus me-2"></i>Add Transaction
            </button>
            <a href="<?= site_url('/transaction/report') ?>" class="btn btn-outline-info">
                <i class="fas fa-chart-bar me-2"></i>Report
            </a>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary">Total Transactions</h5>
                <h2><?= count($transactions) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">Income</h5>
                <h2>
                    <?php 
                    $income = 0;
                    if (is_array($transactions)) {
                        foreach ($transactions as $transaction) {
                            if (isset($transaction['transaction_type']) && $transaction['transaction_type'] == 'income') {
                                $income += isset($transaction['amount']) ? (float)$transaction['amount'] : 0;
                            }
                        }
                    }
                    echo 'Rp ' . number_format($income, 0, ',', '.');
                    ?>
                </h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-danger">Expense</h5>
                <h2>
                    <?php 
                    $expense = 0;
                    if (is_array($transactions)) {
                        foreach ($transactions as $transaction) {
                            if (isset($transaction['transaction_type']) && $transaction['transaction_type'] == 'expense') {
                                $expense += isset($transaction['amount']) ? (float)$transaction['amount'] : 0;
                            }
                        }
                    }
                    echo 'Rp ' . number_format($expense, 0, ',', '.');
                    ?>
                </h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-info">Net</h5>
                <h2>
                    <?php 
                    $net = $income - $expense;
                    echo 'Rp ' . number_format($net, 0, ',', '.');
                    ?>
                </h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-white">Recent Transactions</h6>
    </div>
    <div class="card-body">
        <?php if (empty($transactions)): ?>
            <div class="text-center py-4">
                <i class="fas fa-exchange-alt fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted">No transactions found. Create your first transaction to get started.</p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transactionCreateModal">
                    <i class="fas fa-plus me-2"></i>Add Transaction
                </button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($transaction['transaction_number']) ?></strong>
                                </td>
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
                                        $filePath = WRITEPATH . 'uploads/attachments/' . $transaction['attachment'];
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
                                                     style="max-width: 50px; max-height: 50px; border-radius: 4px; cursor: pointer;"
                                                     class="img-thumbnail">
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= base_url('uploads/attachments/' . $transaction['attachment']) ?>" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary"
                                               data-bs-toggle="tooltip" 
                                               title="Download File">
                                                <i class="fas fa-download"></i>
                                                <?= strtoupper($fileExtension) ?>
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-warning" 
                                                onclick="editTransaction(<?= $transaction['id'] ?>)"
                                                data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= site_url('/transaction/delete/' . $transaction['id']) ?>" 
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
