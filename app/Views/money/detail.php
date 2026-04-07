<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="<?= site_url('/money/edit/' . $account['id']) ?>" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit Account
            </a>
            <a href="<?= site_url('/money') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Accounts
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Account Details</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Account Name:</strong></td>
                        <td><?= esc($account['account_name']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Account Number:</strong></td>
                        <td><code><?= esc($account['account_number']) ?></code></td>
                    </tr>
                    <tr>
                        <td><strong>Account Type:</strong></td>
                        <td>
                            <span class="badge bg-info">
                                <?= ucfirst($account['account_type']) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Bank Name:</strong></td>
                        <td><?= esc($account['bank_name'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Currency:</strong></td>
                        <td><?= esc($account['currency']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <span class="badge bg-<?= $account['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $account['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                    </tr>
                </table>
                
                <div class="mt-3">
                    <h5 class="text-primary">Current Balance</h5>
                    <h2><?= 'Rp ' . number_format($account['balance'], 0, ',', '.') ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Recent Transactions</h6>
            </div>
            <div class="card-body">
                <?php if (empty($transactions)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-exchange-alt fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">No transactions found for this account.</p>
                        <a href="<?= site_url('/transaction/create') ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Transaction
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Transaction #</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $transaction): ?>
                                    <tr>
                                        <td><strong><?= esc($transaction['transaction_number']) ?></strong></td>
                                        <td><?= date('d M Y', strtotime($transaction['transaction_date'])) ?></td>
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
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="<?= site_url('/transaction') ?>" class="btn btn-outline-primary">
                            View All Transactions
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
