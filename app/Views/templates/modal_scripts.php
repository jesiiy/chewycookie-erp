<script>
// Global modal functions
function showLoading() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
    btn.disabled = true;
    setTimeout(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }, 1000);
}

function closeModal(modalId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) {
        modal.hide();
    }
}

function showModal(modalId) {
    const modal = new bootstrap.Modal(document.getElementById(modalId));
    modal.show();
}

function resetForm(formId) {
    document.getElementById(formId).reset();
}

// Money Management Modal Functions
function editMoney(id) {
    fetch(`<?= site_url('/money/getData/') ?>${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('money_edit_id').value = data.id;
            document.getElementById('edit_account_name').value = data.account_name;
            document.getElementById('edit_account_number').value = data.account_number;
            document.getElementById('edit_account_type').value = data.account_type;
            document.getElementById('edit_bank_name').value = data.bank_name || '';
            document.getElementById('edit_balance').value = data.balance;
            document.getElementById('edit_currency').value = data.currency;
            
            document.getElementById('moneyEditForm').action = `<?= site_url('/money/update/') ?>${id}`;
            showModal('moneyEditModal');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading account data');
        });
}

// Transaction Modal Functions
function editTransaction(id) {
    fetch(`<?= site_url('/transaction/getData/') ?>${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('trans_edit_id').value = data.id;
            document.getElementById('edit_trans_account_id').value = data.account_id;
            document.getElementById('edit_transaction_type').value = data.transaction_type;
            document.getElementById('edit_trans_category').value = data.category;
            document.getElementById('edit_trans_amount').value = data.amount;
            document.getElementById('edit_transaction_date').value = data.transaction_date;
            document.getElementById('edit_reference_number').value = data.reference_number || '';
            document.getElementById('edit_trans_description').value = data.description || '';
            
            if (data.attachment) {
                const fileExtension = data.attachment.split('.').pop().toLowerCase();
                const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileExtension);
                
                if (isImage) {
                    document.getElementById('current_attachment_info').innerHTML = 
                        `<div class="mt-2">
                            <small class="text-muted d-block">Current attachment:</small>
                            <a href="<?= base_url('uploads/attachments/') ?>${data.attachment}" target="_blank">
                                <img src="<?= base_url('uploads/attachments/') ?>${data.attachment}" 
                                     alt="Current attachment" 
                                     style="max-width: 100px; max-height: 100px; border-radius: 4px;"
                                     class="img-thumbnail">
                            </a>
                            <br><small class="text-muted">Click to view full size</small>
                        </div>`;
                } else {
                    document.getElementById('current_attachment_info').innerHTML = 
                        `<div class="mt-2">
                            <small class="text-muted d-block">Current attachment:</small>
                            <a href="<?= base_url('uploads/attachments/') ?>${data.attachment}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> ${data.attachment}
                            </a>
                        </div>`;
                }
            } else {
                document.getElementById('current_attachment_info').innerHTML = '';
            }
            
            document.getElementById('transactionEditForm').action = `<?= site_url('/transaction/update/') ?>${id}`;
            showModal('transactionEditModal');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading transaction data');
        });
}

// Employee Modal Functions
function editEmployee(id) {
    fetch(`<?= site_url('/hr/getData/') ?>${id}`)
        .then(response => response.json())
        .then(response => {
            if (response.success && response.data) {
                const data = response.data;
                console.log('Employee data:', data); // Debug log
                
                // Check if elements exist before trying to access them
                const elements = {
                    emp_edit_id: document.getElementById('emp_edit_id'),
                    edit_emp_first_name: document.getElementById('edit_emp_first_name'),
                    edit_emp_last_name: document.getElementById('edit_emp_last_name'),
                    edit_emp_email: document.getElementById('edit_emp_email'),
                    edit_emp_phone: document.getElementById('edit_emp_phone'),
                    edit_emp_address: document.getElementById('edit_emp_address'),
                    edit_emp_department: document.getElementById('edit_emp_department'),
                    edit_emp_position: document.getElementById('edit_emp_position'),
                    edit_emp_salary: document.getElementById('edit_emp_salary'),
                    edit_emp_hire_date: document.getElementById('edit_emp_hire_date'),
                    edit_emp_status: document.getElementById('edit_emp_status')
                };
                
                // Log missing elements
                Object.keys(elements).forEach(key => {
                    if (!elements[key]) {
                        console.error(`Missing element: ${key}`);
                    }
                });
                
                // Set values if elements exist
                if (elements.emp_edit_id) elements.emp_edit_id.value = data.id;
                if (elements.edit_emp_first_name) elements.edit_emp_first_name.value = data.first_name || '';
                if (elements.edit_emp_last_name) elements.edit_emp_last_name.value = data.last_name || '';
                if (elements.edit_emp_email) elements.edit_emp_email.value = data.email || '';
                if (elements.edit_emp_phone) elements.edit_emp_phone.value = data.phone || '';
                if (elements.edit_emp_address) elements.edit_emp_address.value = data.address || '';
                if (elements.edit_emp_department) elements.edit_emp_department.value = data.department || '';
                if (elements.edit_emp_position) elements.edit_emp_position.value = data.position || '';
                if (elements.edit_emp_salary) elements.edit_emp_salary.value = data.salary || '';
                if (elements.edit_emp_hire_date) elements.edit_emp_hire_date.value = data.hire_date || '';
                if (elements.edit_emp_status) elements.edit_emp_status.value = data.status || 'active';
                
                const form = document.getElementById('employeeEditForm');
                if (form) {
                    form.action = `<?= site_url('/hr/update/') ?>${id}`;
                    showModal('employeeEditModal');
                } else {
                    console.error('Form not found');
                }
            } else {
                alert('Error: ' + (response.message || 'Failed to load employee data'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading employee data');
        });
}

// Promotion Modal Functions
function editPromotion(id) {
    fetch(`<?= site_url('/promotion/getData/') ?>${id}`)
        .then(response => response.json())
        .then(response => {
            if (response.success && response.data) {
                const data = response.data;
                console.log('Promotion data:', data); // Debug log
                
                // Check if elements exist before trying to access them
                const elements = {
                    promo_edit_id: document.getElementById('promo_edit_id'),
                    edit_promo_name: document.getElementById('edit_promo_name'),
                    edit_promo_type: document.getElementById('edit_promo_type'),
                    edit_promo_description: document.getElementById('edit_promo_description'),
                    edit_promo_discount_type: document.getElementById('edit_promo_discount_type'),
                    edit_promo_discount_value: document.getElementById('edit_promo_discount_value'),
                    edit_promo_min_purchase: document.getElementById('edit_promo_min_purchase'),
                    edit_promo_start_date: document.getElementById('edit_promo_start_date'),
                    edit_promo_end_date: document.getElementById('edit_promo_end_date'),
                    edit_promo_usage_limit: document.getElementById('edit_promo_usage_limit'),
                    edit_promo_applicable_products: document.getElementById('edit_promo_applicable_products')
                };
                
                // Log missing elements
                Object.keys(elements).forEach(key => {
                    if (!elements[key]) {
                        console.error(`Missing element: ${key}`);
                    }
                });
                
                // Set values if elements exist
                if (elements.promo_edit_id) elements.promo_edit_id.value = data.id;
                if (elements.edit_promo_name) elements.edit_promo_name.value = data.promotion_name || '';
                if (elements.edit_promo_type) elements.edit_promo_type.value = data.promotion_type || '';
                if (elements.edit_promo_description) elements.edit_promo_description.value = data.description || '';
                if (elements.edit_promo_discount_type) elements.edit_promo_discount_type.value = data.discount_type || '';
                if (elements.edit_promo_discount_value) elements.edit_promo_discount_value.value = data.discount_value || '';
                if (elements.edit_promo_min_purchase) elements.edit_promo_min_purchase.value = data.min_purchase || '';
                if (elements.edit_promo_start_date) elements.edit_promo_start_date.value = data.start_date || '';
                if (elements.edit_promo_end_date) elements.edit_promo_end_date.value = data.end_date || '';
                if (elements.edit_promo_usage_limit) elements.edit_promo_usage_limit.value = data.usage_limit || '';
                if (elements.edit_promo_applicable_products) elements.edit_promo_applicable_products.value = data.applicable_products || '';
                
                const form = document.getElementById('promotionEditForm');
                if (form) {
                    form.action = `<?= site_url('/promotion/update/') ?>${id}`;
                    showModal('promotionEditModal');
                } else {
                    console.error('Form not found');
                }
            } else {
                alert('Error: ' + (response.message || 'Failed to load promotion data'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading promotion data');
        });
}

// Form submission handlers
document.addEventListener('DOMContentLoaded', function() {
    // Money forms
    const moneyCreateForm = document.getElementById('moneyCreateForm');
    if (moneyCreateForm) {
        moneyCreateForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    closeModal('moneyCreateModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating account');
            });
        });
    }

    const moneyEditForm = document.getElementById('moneyEditForm');
    if (moneyEditForm) {
        moneyEditForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('moneyEditModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating account');
            });
        });
    }

    // Transaction forms
    const transactionCreateForm = document.getElementById('transactionCreateForm');
    if (transactionCreateForm) {
        transactionCreateForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('transactionCreateModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating transaction');
            });
        });
    }

    const transactionEditForm = document.getElementById('transactionEditForm');
    if (transactionEditForm) {
        transactionEditForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('transactionEditModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating transaction');
            });
        });
    }

    // Employee forms
    const employeeCreateForm = document.getElementById('employeeCreateForm');
    if (employeeCreateForm) {
        employeeCreateForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('employeeCreateModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating employee');
            });
        });
    }

    const employeeEditForm = document.getElementById('employeeEditForm');
    if (employeeEditForm) {
        employeeEditForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('employeeEditModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating employee');
            });
        });
    }

    // Promotion forms
    const promotionCreateForm = document.getElementById('promotionCreateForm');
    if (promotionCreateForm) {
        promotionCreateForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('promotionCreateModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating promotion');
            });
        });
    }

    const promotionEditForm = document.getElementById('promotionEditForm');
    if (promotionEditForm) {
        promotionEditForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('promotionEditModal');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating promotion');
            });
        });
    }

    // Transaction type change handler
    const transactionType = document.getElementById('transaction_type');
    if (transactionType) {
        transactionType.addEventListener('change', function() {
            const categoryInput = document.getElementById('trans_category');
            const type = this.value;
            
            if (type === 'income') {
                categoryInput.placeholder = 'e.g., Sales, Services, Investment';
            } else if (type === 'expense') {
                categoryInput.placeholder = 'e.g., Rent, Utilities, Supplies';
            } else if (type === 'transfer') {
                categoryInput.placeholder = 'e.g., Bank Transfer';
            }
        });
    }

    const editTransactionType = document.getElementById('edit_transaction_type');
    if (editTransactionType) {
        editTransactionType.addEventListener('change', function() {
            const categoryInput = document.getElementById('edit_trans_category');
            const type = this.value;
            
            if (type === 'income') {
                categoryInput.placeholder = 'e.g., Sales, Services, Investment';
            } else if (type === 'expense') {
                categoryInput.placeholder = 'e.g., Rent, Utilities, Supplies';
            } else if (type === 'transfer') {
                categoryInput.placeholder = 'e.g., Bank Transfer';
            }
        });
    }

    // Promotion discount type handlers
    const promoDiscountType = document.getElementById('promo_discount_type');
    if (promoDiscountType) {
        promoDiscountType.addEventListener('change', function() {
            const discountValue = document.getElementById('promo_discount_value');
            const discountSuffix = document.getElementById('promo_discount_suffix');
            
            if (this.value === 'percentage') {
                discountValue.max = 100;
                discountSuffix.textContent = '%';
            } else if (this.value === 'fixed') {
                discountValue.removeAttribute('max');
                discountSuffix.textContent = 'Rp';
            } else {
                discountValue.removeAttribute('max');
                discountSuffix.textContent = '';
            }
        });
    }

    const editPromoDiscountType = document.getElementById('edit_promo_discount_type');
    if (editPromoDiscountType) {
        editPromoDiscountType.addEventListener('change', function() {
            const discountValue = document.getElementById('edit_promo_discount_value');
            const discountSuffix = document.getElementById('edit_promo_discount_suffix');
            
            if (this.value === 'percentage') {
                discountValue.max = 100;
                discountSuffix.textContent = '%';
            } else if (this.value === 'fixed') {
                discountValue.removeAttribute('max');
                discountSuffix.textContent = 'Rp';
            } else {
                discountValue.removeAttribute('max');
                discountSuffix.textContent = '';
            }
        });
    }

    // Load accounts for transaction modals
    function loadAccounts() {
        fetch('<?= site_url('/money/getAccounts') ?>')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                const transSelect = document.getElementById('trans_account_id');
                const editTransSelect = document.getElementById('edit_trans_account_id');
                
                if (transSelect) {
                    transSelect.innerHTML = '<option value="">Select Account</option>';
                    if (Array.isArray(data)) {
                        data.forEach(account => {
                            transSelect.innerHTML += `<option value="${account.id}">${account.account_name} - ${account.account_type}</option>`;
                        });
                    }
                }
                
                if (editTransSelect) {
                    editTransSelect.innerHTML = '<option value="">Select Account</option>';
                    if (Array.isArray(data)) {
                        data.forEach(account => {
                            editTransSelect.innerHTML += `<option value="${account.id}">${account.account_name} - ${account.account_type}</option>`;
                        });
                    }
                }
            })
            .catch(error => {
                console.error('Error loading accounts:', error);
                // Fallback: Add default options
                const transSelect = document.getElementById('trans_account_id');
                const editTransSelect = document.getElementById('edit_trans_account_id');
                if (transSelect) {
                    transSelect.innerHTML = '<option value="">Select Account</option><option value="1">Main Bank Account - bank</option>';
                }
                if (editTransSelect) {
                    editTransSelect.innerHTML = '<option value="">Select Account</option><option value="1">Main Bank Account - bank</option>';
                }
            });
    }

    // Load accounts when page loads
    loadAccounts();
});
</script>
