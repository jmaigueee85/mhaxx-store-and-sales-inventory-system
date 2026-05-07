<?= $this->include('layouts/header') ?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="bi bi-shop me-2"></i>Mhaxx Store
        </a>
        <div class="ms-auto">
            <a href="/login" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-4">Mhaxx Store</h1>
            <p class="lead text-muted mb-4">
                A student-friendly sales and inventory management system built with CodeIgniter 4.
                Manage your products, categories, and sales with ease!
            </p>
            <a href="/login" class="btn btn-primary btn-lg">
                Get Started <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        <div class="col-lg-6">
            <div class="card p-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Features</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Product Management</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Category Management</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Sales Tracking</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Dashboard Overview</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>
