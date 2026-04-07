<?= $this->include('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Edit Transaction</h6>
            </div>
            <div class="card-body">
                <form action="<?= site_url('/transaction/update/' . $transaction['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="account_id" class="form-label">Account *</label>
                            <select class="form-select" id="account_id" name="account_id" required>
                                <option value="">Select Account</option>
                                <?php foreach ($accounts as $account): ?>
                                    <option value="<?= $account['id'] ?>" 
                                            <?= $transaction['account_id'] == $account['id'] ? 'selected' : '' ?>>
                                        <?= esc($account['account_name']) ?> - <?= esc($account['account_type']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="transaction_type" class="form-label">Transaction Type *</label>
                            <select class="form-select" id="transaction_type" name="transaction_type" required>
                                <option value="">Select Type</option>
                                <option value="income" <?= $transaction['transaction_type'] == 'income' ? 'selected' : '' ?>>Income</option>
                                <option value="expense" <?= $transaction['transaction_type'] == 'expense' ? 'selected' : '' ?>>Expense</option>
                                <option value="transfer" <?= $transaction['transaction_type'] == 'transfer' ? 'selected' : '' ?>>Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <input type="text" class="form-control" id="category" name="category" 
                                   value="<?= esc($transaction['category']) ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">Amount *</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="amount" name="amount" 
                                       step="0.01" min="0" value="<?= $transaction['amount'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="transaction_date" class="form-label">Transaction Date *</label>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" 
                                   value="<?= $transaction['transaction_date'] ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="reference_number" class="form-label">Reference Number</label>
                            <input type="text" class="form-control" id="reference_number" name="reference_number" 
                                   value="<?= esc($transaction['reference_number'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= esc($transaction['description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="attachment" class="form-label">Attachment</label>
                        <input type="file" class="form-control" id="attachment" name="attachment" 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <div class="form-text">Supported formats: PDF, JPG, PNG, DOC (Max 5MB)</div>
                        <?php if ($transaction['attachment']): ?>
                            <div class="mt-2">
                                <small class="text-muted">Current attachment: <?= esc($transaction['attachment']) ?></small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= site_url('/transaction') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('transaction_type').addEventListener('change', function() {
    const categoryInput = document.getElementById('category');
    const type = this.value;
    
    // Pre-fill common categories based on transaction type
    if (type === 'income') {
        categoryInput.placeholder = 'e.g., Sales, Services, Investment';
    } else if (type === 'expense') {
        categoryInput.placeholder = 'e.g., Rent, Utilities, Supplies';
    } else if (type === 'transfer') {
        categoryInput.placeholder = 'e.g., Bank Transfer';
    }
});
</script>

<?= $this->include('templates/footer') ?>
