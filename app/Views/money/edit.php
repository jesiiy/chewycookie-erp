<?= $this->include('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Edit Account</h6>
            </div>
            <div class="card-body">
                <form action="<?= site_url('/money/update/' . $account['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="account_name" class="form-label">Account Name *</label>
                            <input type="text" class="form-control" id="account_name" name="account_name" 
                                   value="<?= esc($account['account_name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="account_number" class="form-label">Account Number *</label>
                            <input type="text" class="form-control" id="account_number" name="account_number" 
                                   value="<?= esc($account['account_number']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="account_type" class="form-label">Account Type *</label>
                            <select class="form-select" id="account_type" name="account_type" required>
                                <option value="">Select Type</option>
                                <option value="bank" <?= $account['account_type'] == 'bank' ? 'selected' : '' ?>>Bank Account</option>
                                <option value="cash" <?= $account['account_type'] == 'cash' ? 'selected' : '' ?>>Cash</option>
                                <option value="digital" <?= $account['account_type'] == 'digital' ? 'selected' : '' ?>>Digital Wallet</option>
                                <option value="credit" <?= $account['account_type'] == 'credit' ? 'selected' : '' ?>>Credit Card</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="bank_name" class="form-label">Bank Name</label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name" 
                                   value="<?= esc($account['bank_name'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="balance" class="form-label">Balance *</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="balance" name="balance" 
                                       step="0.01" min="0" value="<?= $account['balance'] ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="currency" class="form-label">Currency *</label>
                            <select class="form-select" id="currency" name="currency" required>
                                <option value="IDR" <?= $account['currency'] == 'IDR' ? 'selected' : '' ?>>Indonesian Rupiah (IDR)</option>
                                <option value="USD" <?= $account['currency'] == 'USD' ? 'selected' : '' ?>>US Dollar (USD)</option>
                                <option value="EUR" <?= $account['currency'] == 'EUR' ? 'selected' : '' ?>>Euro (EUR)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= site_url('/money') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
