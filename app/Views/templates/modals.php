<!-- Money Management Modals -->
<div class="modal fade" id="moneyCreateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="moneyCreateForm" action="<?= site_url('/money/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="account_name" class="form-label">Account Name *</label>
                            <input type="text" class="form-control" id="account_name" name="account_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="account_number" class="form-label">Account Number *</label>
                            <input type="text" class="form-control" id="account_number" name="account_number" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="account_type" class="form-label">Account Type *</label>
                            <select class="form-select" id="account_type" name="account_type" required>
                                <option value="">Select Type</option>
                                <option value="bank">Bank Account</option>
                                <option value="cash">Cash</option>
                                <option value="digital">Digital Wallet</option>
                                <option value="credit">Credit Card</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="bank_name" class="form-label">Bank Name</label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="balance" class="form-label">Initial Balance *</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="balance" name="balance" step="0.01" min="0" value="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="currency" class="form-label">Currency *</label>
                            <select class="form-select" id="currency" name="currency" required>
                                <option value="IDR" selected>Indonesian Rupiah (IDR)</option>
                                <option value="USD">US Dollar (USD)</option>
                                <option value="EUR">Euro (EUR)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="moneyEditModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="moneyEditForm" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" id="money_edit_id" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_account_name" class="form-label">Account Name *</label>
                            <input type="text" class="form-control" id="edit_account_name" name="account_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_account_number" class="form-label">Account Number *</label>
                            <input type="text" class="form-control" id="edit_account_number" name="account_number" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_account_type" class="form-label">Account Type *</label>
                            <select class="form-select" id="edit_account_type" name="account_type" required>
                                <option value="">Select Type</option>
                                <option value="bank">Bank Account</option>
                                <option value="cash">Cash</option>
                                <option value="digital">Digital Wallet</option>
                                <option value="credit">Credit Card</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_bank_name" class="form-label">Bank Name</label>
                            <input type="text" class="form-control" id="edit_bank_name" name="bank_name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_balance" class="form-label">Balance *</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="edit_balance" name="balance" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_currency" class="form-label">Currency *</label>
                            <select class="form-select" id="edit_currency" name="currency" required>
                                <option value="IDR">Indonesian Rupiah (IDR)</option>
                                <option value="USD">US Dollar (USD)</option>
                                <option value="EUR">Euro (EUR)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Transaction Modals -->
<div class="modal fade" id="transactionCreateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="transactionCreateForm" action="<?= site_url('/transaction/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="trans_account_id" class="form-label">Account *</label>
                            <select class="form-select" id="trans_account_id" name="account_id" required>
                                <option value="">Select Account</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="transaction_type" class="form-label">Transaction Type *</label>
                            <select class="form-select" id="transaction_type" name="transaction_type" required>
                                <option value="">Select Type</option>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="trans_category" class="form-label">Category *</label>
                            <input type="text" class="form-control" id="trans_category" name="category" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="trans_amount" class="form-label">Amount *</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="trans_amount" name="amount" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="transaction_date" class="form-label">Transaction Date *</label>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="reference_number" class="form-label">Reference Number</label>
                            <input type="text" class="form-control" id="reference_number" name="reference_number">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="trans_description" class="form-label">Description</label>
                        <textarea class="form-control" id="trans_description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="attachment" class="form-label">Attachment</label>
                        <input type="file" class="form-control" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <div class="form-text">Supported formats: PDF, JPG, PNG, DOC (Max 5MB)</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="transactionEditModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="transactionEditForm" action="" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" id="trans_edit_id" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_trans_account_id" class="form-label">Account *</label>
                            <select class="form-select" id="edit_trans_account_id" name="account_id" required>
                                <option value="">Select Account</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_transaction_type" class="form-label">Transaction Type *</label>
                            <select class="form-select" id="edit_transaction_type" name="transaction_type" required>
                                <option value="">Select Type</option>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_trans_category" class="form-label">Category *</label>
                            <input type="text" class="form-control" id="edit_trans_category" name="category" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_trans_amount" class="form-label">Amount *</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="edit_trans_amount" name="amount" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_transaction_date" class="form-label">Transaction Date *</label>
                            <input type="date" class="form-control" id="edit_transaction_date" name="transaction_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_reference_number" class="form-label">Reference Number</label>
                            <input type="text" class="form-control" id="edit_reference_number" name="reference_number">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_trans_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_trans_description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_attachment" class="form-label">Attachment</label>
                        <input type="file" class="form-control" id="edit_attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <div class="form-text">Supported formats: PDF, JPG, PNG, DOC (Max 5MB)</div>
                        <div id="current_attachment_info" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Employee Modals -->
<div class="modal fade" id="employeeCreateModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="employeeCreateForm" action="<?= site_url('/hr/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Personal Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="emp_first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="emp_first_name" name="first_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="emp_last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="emp_last_name" name="last_name">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="emp_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="emp_email" name="email">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="emp_phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="emp_phone" name="phone">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="emp_address" class="form-label">Address</label>
                                <textarea class="form-control" id="emp_address" name="address" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Job Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="emp_department" class="form-label">Department</label>
                                    <input type="text" class="form-control" id="emp_department" name="department">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="emp_position" class="form-label">Position</label>
                                    <input type="text" class="form-control" id="emp_position" name="position">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="emp_salary" class="form-label">Salary</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control" id="emp_salary" name="salary" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="emp_hire_date" class="form-label">Hire Date</label>
                                    <input type="date" class="form-control" id="emp_hire_date" name="hire_date">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="employeeEditModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="employeeEditForm" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" id="emp_edit_id" name="id">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Personal Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="edit_emp_first_name" name="first_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="edit_emp_last_name" name="last_name">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="edit_emp_email" name="email">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="edit_emp_phone" name="phone">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="edit_emp_address" class="form-label">Address</label>
                                <textarea class="form-control" id="edit_emp_address" name="address" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Job Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_department" class="form-label">Department</label>
                                    <input type="text" class="form-control" id="edit_emp_department" name="department">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_position" class="form-label">Position</label>
                                    <input type="text" class="form-control" id="edit_emp_position" name="position">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_salary" class="form-label">Salary</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control" id="edit_emp_salary" name="salary" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_emp_hire_date" class="form-label">Hire Date</label>
                                    <input type="date" class="form-control" id="edit_emp_hire_date" name="hire_date">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="edit_emp_status" class="form-label">Status</label>
                                <select class="form-select" id="edit_emp_status" name="status">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="terminated">Terminated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Promotion Modals -->
<div class="modal fade" id="promotionCreateModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Promotion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="promotionCreateForm" action="<?= site_url('/promotion/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Basic Information</h6>
                            <div class="mb-3">
                                <label for="promo_name" class="form-label">Promotion Name *</label>
                                <input type="text" class="form-control" id="promo_name" name="promotion_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="promo_type" class="form-label">Promotion Type *</label>
                                <select class="form-select" id="promo_type" name="promotion_type" required>
                                    <option value="">Select Type</option>
                                    <option value="discount">Discount</option>
                                    <option value="buy_one_get_one">Buy One Get One</option>
                                    <option value="bundle">Bundle</option>
                                    <option value="cashback">Cashback</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="promo_description" class="form-label">Description</label>
                                <textarea class="form-control" id="promo_description" name="description" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Discount Settings</h6>
                            <div class="mb-3">
                                <label for="promo_discount_type" class="form-label">Discount Type</label>
                                <select class="form-select" id="promo_discount_type" name="discount_type">
                                    <option value="">Select Type</option>
                                    <option value="percentage">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="promo_discount_value" class="form-label">Discount Value</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="promo_discount_value" name="discount_value" step="0.01" min="0">
                                    <span class="input-group-text" id="promo_discount_suffix">%</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="promo_min_purchase" class="form-label">Minimum Purchase</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="promo_min_purchase" name="min_purchase" step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Schedule</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="promo_start_date" class="form-label">Start Date *</label>
                                    <input type="date" class="form-control" id="promo_start_date" name="start_date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="promo_end_date" class="form-label">End Date *</label>
                                    <input type="date" class="form-control" id="promo_end_date" name="end_date" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Settings</h6>
                            <div class="mb-3">
                                <label for="promo_usage_limit" class="form-label">Usage Limit</label>
                                <input type="number" class="form-control" id="promo_usage_limit" name="usage_limit" min="1">
                                <div class="form-text">Leave empty for unlimited usage</div>
                            </div>
                            <div class="mb-3">
                                <label for="promo_applicable_products" class="form-label">Product Codes</label>
                                <textarea class="form-control" id="promo_applicable_products" name="applicable_products" rows="2" placeholder="Enter product codes separated by commas&#10;Leave empty for all products"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Promotion</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="promotionEditModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Promotion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="promotionEditForm" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" id="promo_edit_id" name="id">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Basic Information</h6>
                            <div class="mb-3">
                                <label for="edit_promo_name" class="form-label">Promotion Name *</label>
                                <input type="text" class="form-control" id="edit_promo_name" name="promotion_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_promo_type" class="form-label">Promotion Type *</label>
                                <select class="form-select" id="edit_promo_type" name="promotion_type" required>
                                    <option value="">Select Type</option>
                                    <option value="discount">Discount</option>
                                    <option value="buy_one_get_one">Buy One Get One</option>
                                    <option value="bundle">Bundle</option>
                                    <option value="cashback">Cashback</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_promo_description" class="form-label">Description</label>
                                <textarea class="form-control" id="edit_promo_description" name="description" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Discount Settings</h6>
                            <div class="mb-3">
                                <label for="edit_promo_discount_type" class="form-label">Discount Type</label>
                                <select class="form-select" id="edit_promo_discount_type" name="discount_type">
                                    <option value="">Select Type</option>
                                    <option value="percentage">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_promo_discount_value" class="form-label">Discount Value</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="edit_promo_discount_value" name="discount_value" step="0.01" min="0">
                                    <span class="input-group-text" id="edit_promo_discount_suffix">%</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="edit_promo_min_purchase" class="form-label">Minimum Purchase</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="edit_promo_min_purchase" name="min_purchase" step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Schedule</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_promo_start_date" class="form-label">Start Date *</label>
                                    <input type="date" class="form-control" id="edit_promo_start_date" name="start_date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_promo_end_date" class="form-label">End Date *</label>
                                    <input type="date" class="form-control" id="edit_promo_end_date" name="end_date" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Settings</h6>
                            <div class="mb-3">
                                <label for="edit_promo_usage_limit" class="form-label">Usage Limit</label>
                                <input type="number" class="form-control" id="edit_promo_usage_limit" name="usage_limit" min="1">
                                <div class="form-text">Leave empty for unlimited usage</div>
                            </div>
                            <div class="mb-3">
                                <label for="edit_promo_applicable_products" class="form-label">Product Codes</label>
                                <textarea class="form-control" id="edit_promo_applicable_products" name="applicable_products" rows="2" placeholder="Enter product codes separated by commas&#10;Leave empty for all products"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Promotion</button>
                </div>
            </form>
        </div>
    </div>
</div>
