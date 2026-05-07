<?= $this->include('layouts/header') ?>

<aside class="premium-sidebar">
    <div class="premium-sidebar-header">
        <a href="/dashboard" class="premium-sidebar-logo">
            <i class="fas fa-store"></i>
            Mhaxx Store
        </a>
    </div>
    <nav class="premium-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <a class="premium-nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>" href="/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
        </div>
        <div class="nav-section">
            <div class="nav-section-title">Inventory</div>
            <a class="premium-nav-link <?= strpos(uri_string(), 'products') !== false ? 'active' : '' ?>" href="/products">
                <i class="fas fa-box"></i>
                Products
            </a>
            <a class="premium-nav-link <?= strpos(uri_string(), 'categories') !== false ? 'active' : '' ?>" href="/categories">
                <i class="fas fa-tags"></i>
                Categories
            </a>
        </div>
        <div class="nav-section">
            <div class="nav-section-title">Sales</div>
            <a class="premium-nav-link <?= strpos(uri_string(), 'sales') !== false ? 'active' : '' ?>" href="/sales">
                <i class="fas fa-receipt"></i>
                Sales
            </a>
        </div>
        <div class="nav-section">
            <div class="nav-section-title">System</div>
            <a class="premium-nav-link <?= strpos(uri_string(), 'users') !== false ? 'active' : '' ?>" href="/users">
                <i class="fas fa-users"></i>
                Users
            </a>
        </div>
    </nav>
</aside>

<div class="premium-topbar">
    <div class="premium-topbar-title">
    </div>
    <div class="premium-topbar-user">
        <div class="premium-topbar-avatar">
            <?= strtoupper(substr(session()->get('username'), 0, 1)) ?>
        </div>
        <span class="premium-topbar-username">Welcome, <?= session()->get('username') ?></span>
        <a href="/logout" class="premium-logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</div>

<main class="main-content">
