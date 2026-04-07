<?= $this->include('templates/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <div></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#moneyCreateModal">
                <i class="fas fa-plus me-2"></i>Add Account
            </button>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Account Summary</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-primary"><?= 'Rp ' . number_format($total_balance, 0, ',', '.') ?></h3>
                            <p class="text-muted">Total Balance</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-success"><?= count($accounts) ?></h3>
                            <p class="text-muted">Active Accounts</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h3 class="text-info"><?= count(array_filter($accounts, fn($a) => $a['account_type'] == 'bank')) ?></h3>
                            <p class="text-muted">Bank Accounts</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Accounts</h6>
            </div>
            <div class="card-body">
                <?php if (empty($accounts)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-wallet fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">No accounts found. Create your first account to get started.</p>
                        <a href="<?= site_url('/money/create') ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Account
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Account Name</th>
                                    <th>Account Number</th>
                                    <th>Type</th>
                                    <th>Bank</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($accounts as $account): ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($account['account_name']) ?></strong>
                                        </td>
                                        <td><?= esc($account['account_number']) ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= ucfirst($account['account_type']) ?>
                                            </span>
                                        </td>
                                        <td><?= esc($account['bank_name'] ?? '-') ?></td>
                                        <td class="fw-bold">
                                            <?= 'Rp ' . number_format($account['balance'], 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $account['is_active'] ? 'success' : 'secondary' ?>">
                                                <?= $account['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= site_url('/money/detail/' . $account['id']) ?>" 
                                                   class="btn btn-outline-primary" data-bs-toggle="tooltip" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="editMoney(<?= $account['id'] ?>)"
                                                        data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?= site_url('/money/delete/' . $account['id']) ?>" 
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
    </div>
</div>

<?= $this->include('templates/modals') ?>
<?= $this->include('templates/modal_scripts') ?>
<?= $this->include('templates/footer') ?>
