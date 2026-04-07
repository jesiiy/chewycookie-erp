<?= $this->include('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add New Promotion</h6>
            </div>
            <div class="card-body">
                <form action="<?= site_url('/promotion/store') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Basic Information</h6>
                            
                            <div class="mb-3">
                                <label for="promotion_name" class="form-label">Promotion Name *</label>
                                <input type="text" class="form-control" id="promotion_name" name="promotion_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="promotion_type" class="form-label">Promotion Type *</label>
                                <select class="form-select" id="promotion_type" name="promotion_type" required>
                                    <option value="">Select Type</option>
                                    <option value="discount">Discount</option>
                                    <option value="buy_one_get_one">Buy One Get One</option>
                                    <option value="bundle">Bundle</option>
                                    <option value="cashback">Cashback</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Discount Settings</h6>
                            
                            <div class="mb-3">
                                <label for="discount_type" class="form-label">Discount Type</label>
                                <select class="form-select" id="discount_type" name="discount_type">
                                    <option value="">Select Type</option>
                                    <option value="percentage">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="discount_value" class="form-label">Discount Value</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="discount_value" name="discount_value" 
                                           step="0.01" min="0">
                                    <span class="input-group-text" id="discountSuffix">%</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="min_purchase" class="form-label">Minimum Purchase</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="min_purchase" name="min_purchase" 
                                           step="0.01" min="0">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="max_discount" class="form-label">Maximum Discount</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="max_discount" name="max_discount" 
                                           step="0.01" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Schedule</h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_date" class="form-label">Start Date *</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="end_date" class="form-label">End Date *</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="usage_limit" class="form-label">Usage Limit</label>
                                    <input type="number" class="form-control" id="usage_limit" name="usage_limit" 
                                           min="1">
                                    <div class="form-text">Leave empty for unlimited usage</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Applicable Products</h6>
                            
                            <div class="mb-3">
                                <label for="applicable_products" class="form-label">Product Codes</label>
                                <textarea class="form-control" id="applicable_products" name="applicable_products" rows="4" 
                                          placeholder="Enter product codes separated by commas&#10;e.g., PRD0001, PRD0002, PRD0003&#10;Leave empty for all products"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= site_url('/promotion') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Promotion
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('discount_type').addEventListener('change', function() {
    const discountValue = document.getElementById('discount_value');
    const discountSuffix = document.getElementById('discountSuffix');
    
    if (this.value === 'percentage') {
        discountValue.max = 100;
        discountSuffix.textContent = '%';
        discountValue.placeholder = 'Enter percentage (0-100)';
    } else if (this.value === 'fixed') {
        discountValue.removeAttribute('max');
        discountSuffix.textContent = 'Rp';
        discountValue.placeholder = 'Enter amount';
    } else {
        discountValue.removeAttribute('max');
        discountSuffix.textContent = '';
        discountValue.placeholder = 'Enter value';
    }
});

document.getElementById('promotion_type').addEventListener('change', function() {
    const discountType = document.getElementById('discount_type');
    const discountValue = document.getElementById('discount_value');
    const discountSuffix = document.getElementById('discountSuffix');
    
    // Reset discount fields
    discountType.value = '';
    discountValue.value = '';
    discountSuffix.textContent = '';
    
    if (this.value === 'buy_one_get_one' || this.value === 'bundle') {
        discountType.disabled = true;
        discountValue.disabled = true;
        discountType.value = 'fixed';
        discountValue.value = '0';
        discountSuffix.textContent = 'Rp';
    } else {
        discountType.disabled = false;
        discountValue.disabled = false;
    }
});

// Set default dates
document.getElementById('start_date').valueAsDate = new Date();
const endDate = new Date();
endDate.setDate(endDate.getDate() + 30);
document.getElementById('end_date').valueAsDate = endDate;
</script>

<?= $this->include('templates/footer') ?>
