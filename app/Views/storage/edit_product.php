<?= $this->include('templates/header') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-white">Edit Product</h6>
            </div>
            <div class="card-body">
                <form action="<?= site_url('/storage/updateProduct/' . $product['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="product_name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="product_name" name="product_name" 
                                   value="<?= esc($product['product_name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category" 
                                   value="<?= esc($product['category'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="unit" class="form-label">Unit</label>
                            <select class="form-select" id="unit" name="unit">
                                <option value="pcs" <?= $product['unit'] == 'pcs' ? 'selected' : '' ?>>Pieces</option>
                                <option value="kg" <?= $product['unit'] == 'kg' ? 'selected' : '' ?>>Kilograms</option>
                                <option value="ltr" <?= $product['unit'] == 'ltr' ? 'selected' : '' ?>>Liters</option>
                                <option value="box" <?= $product['unit'] == 'box' ? 'selected' : '' ?>>Boxes</option>
                                <option value="meter" <?= $product['unit'] == 'meter' ? 'selected' : '' ?>>Meters</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="purchase_price" class="form-label">Purchase Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="purchase_price" name="purchase_price" 
                                       step="0.01" min="0" value="<?= $product['purchase_price'] ?>">
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="selling_price" class="form-label">Selling Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="selling_price" name="selling_price" 
                                       step="0.01" min="0" value="<?= $product['selling_price'] ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="min_stock" class="form-label">Min Stock</label>
                            <input type="number" class="form-control" id="min_stock" name="min_stock" 
                                   min="0" value="<?= $product['min_stock'] ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="max_stock" class="form-label">Max Stock</label>
                            <input type="number" class="form-control" id="max_stock" name="max_stock" 
                                   min="0" value="<?= $product['max_stock'] ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="image" class="form-label">Product Image</label>
                            <input type="file" class="form-control" id="image" name="image" 
                                   accept=".jpg,.jpeg,.png">
                            <div class="form-text">Optional: JPG, PNG (Max 2MB)</div>
                            <?php if ($product['image']): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current image: <?= esc($product['image']) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= esc($product['description'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= site_url('/storage/products') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
