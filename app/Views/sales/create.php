<?= $this->include('layouts/sidebar') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>New Sale</h3>
    <a href="/sales" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="/sales" method="post" id="saleForm">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Customer Name</label>
                <input type="text" class="form-control" name="customer_name" required>
            </div>
            
            <h5 class="mb-3">Products</h5>
            <div id="productsContainer">
                <div class="product-item mb-3 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-5">
                            <label class="form-label">Product</label>
                            <select class="form-select product-select" name="product_id[]" required>
                                <option value="">Select Product</option>
                                <?php foreach($products as $product): ?>
                                    <option value="<?= $product['id'] ?>" data-price="<?= $product['price'] ?>" data-quantity="<?= $product['quantity'] ?>">
                                        <?= $product['name'] ?> - ₱<?= number_format($product['price'], 2) ?> (Stock: <?= $product['quantity'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control quantity-input" name="quantity[]" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Subtotal</label>
                            <input type="text" class="form-control subtotal-input" readonly value="₱0.00">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-product" style="display: none;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="button" class="btn btn-outline-primary mb-3" id="addProduct">
                <i class="bi bi-plus-lg me-2"></i>Add Product
            </button>
            
            <div class="d-flex justify-content-end">
                <h4>Total: <span id="totalAmount">₱0.00</span></h4>
            </div>
            
            <button type="submit" class="btn btn-primary mt-3">
                <i class="bi bi-check-circle me-2"></i>Complete Sale
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productsContainer = document.getElementById('productsContainer');
    const addProductBtn = document.getElementById('addProduct');
    const totalAmountSpan = document.getElementById('totalAmount');
    
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal-input').forEach(input => {
            const value = parseFloat(input.value.replace('₱', '').replace(',', '')) || 0;
            total += value;
        });
        totalAmountSpan.textContent = '₱' + total.toLocaleString('en-US', {minimumFractionDigits: 2});
    }
    
    function updateSubtotal(item) {
        const select = item.querySelector('.product-select');
        const quantityInput = item.querySelector('.quantity-input');
        const subtotalInput = item.querySelector('.subtotal-input');
        
        const selectedOption = select.options[select.selectedIndex];
        const price = parseFloat(selectedOption.dataset.price) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        const maxQuantity = parseInt(selectedOption.dataset.quantity) || 0;
        
        if (quantity > maxQuantity) {
            quantityInput.value = maxQuantity;
        }
        
        const subtotal = price * quantity;
        subtotalInput.value = '₱' + subtotal.toLocaleString('en-US', {minimumFractionDigits: 2});
        calculateTotal();
    }
    
    productsContainer.addEventListener('change', function(e) {
        if (e.target.classList.contains('product-select') || e.target.classList.contains('quantity-input')) {
            updateSubtotal(e.target.closest('.product-item'));
        }
    });
    
    addProductBtn.addEventListener('click', function() {
        const firstItem = productsContainer.querySelector('.product-item');
        const newItem = firstItem.cloneNode(true);
        
        newItem.querySelector('.product-select').value = '';
        newItem.querySelector('.quantity-input').value = '';
        newItem.querySelector('.subtotal-input').value = '₱0.00';
        newItem.querySelector('.remove-product').style.display = 'block';
        
        productsContainer.appendChild(newItem);
    });
    
    productsContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-product')) {
            const item = e.target.closest('.product-item');
            if (productsContainer.querySelectorAll('.product-item').length > 1) {
                item.remove();
                calculateTotal();
            }
        }
    });
});
</script>

<?= $this->include('layouts/sidebar_footer') ?>
