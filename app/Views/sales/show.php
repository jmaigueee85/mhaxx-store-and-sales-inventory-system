<?= $this->include('layouts/sidebar') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Sale #<?= $sale['id'] ?></h3>
    <a href="/sales" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Sales
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <p class="text-muted mb-1">Customer Name</p>
                <h5><?= $sale['customer_name'] ?></h5>
            </div>
            <div class="col-md-4">
                <p class="text-muted mb-1">Date</p>
                <h5><?= date('F d, Y h:i A', strtotime($sale['created_at'])) ?></h5>
            </div>
            <div class="col-md-4">
                <p class="text-muted mb-1">Total Amount</p>
                <h5 class="text-primary">₱<?= number_format($sale['total_amount'], 2) ?></h5>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Items</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $item): ?>
                        <tr>
                            <td><?= $item['product_name'] ?></td>
                            <td>₱<?= number_format($item['price'], 2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>₱<?= number_format($item['subtotal'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="3" class="text-end">Total:</td>
                        <td>₱<?= number_format($sale['total_amount'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layouts/sidebar_footer') ?>
