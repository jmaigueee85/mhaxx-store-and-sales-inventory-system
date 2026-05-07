<?= $this->include('layouts/sidebar') ?>

<style>
    .page-header {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 2.5rem 3rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-xl);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .page-header-content h1 {
        font-size: 2.1rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.875rem;
    }

    .page-header-content h1 i {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.3));
    }

    .page-header-content p {
        color: var(--gray-600);
        font-size: 1rem;
        font-weight: 500;
    }

    .header-actions {
        display: flex;
        gap: 1.1rem;
        align-items: center;
    }

    .search-box {
        position: relative;
    }

    .search-box input {
        padding: 0.9375rem 1.25rem 0.9375rem 3.25rem;
        border: 2px solid var(--gray-200);
        border-radius: 16px;
        font-size: 0.98rem;
        width: 300px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: var(--gray-50);
        font-weight: 500;
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        transform: translateY(-2px);
    }

    .search-box i {
        position: absolute;
        left: 1.1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 1.15rem;
        transition: all 0.3s ease;
    }

    .search-box input:focus + i {
        color: var(--primary);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.9375rem 1.875rem;
        border-radius: 16px;
        font-weight: 700;
        font-size: 0.98rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        text-decoration: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.45);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(99, 102, 241, 0.55);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
        gap: 1.75rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 2.25rem;
        box-shadow: var(--shadow-xl);
        display: flex;
        align-items: center;
        gap: 1.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.5);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-2xl);
    }

    .stat-icon {
        width: 80px;
        height: 80px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.25rem;
        box-shadow: var(--shadow-lg);
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .stat-content h3 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 0.25rem;
    }

    .stat-content p {
        color: var(--gray-600);
        font-size: 1.05rem;
        font-weight: 600;
    }

    .table-container {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 2.75rem;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.25rem;
        padding-bottom: 1.75rem;
        border-bottom: 2px solid var(--gray-100);
    }

    .table-header h2 {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 0.875rem;
    }

    .filter-group {
        display: flex;
        gap: 1rem;
    }

    .filter-btn {
        padding: 0.75rem 1.5rem;
        border: 2px solid var(--gray-200);
        background: white;
        border-radius: 14px;
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--gray-600);
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .filter-btn:hover, .filter-btn.active {
        border-color: var(--primary);
        color: var(--primary);
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(139, 92, 246, 0.08));
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
    }

    .table-wrapper {
        overflow-x: auto;
        border-radius: 24px;
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-md);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    }

    th {
        padding: 1.5rem 1.75rem;
        text-align: left;
        font-size: 0.82rem;
        font-weight: 800;
        color: var(--gray-600);
        text-transform: uppercase;
        letter-spacing: 0.12em;
    }

    th:first-child {
        border-top-left-radius: 24px;
    }

    th:last-child {
        border-top-right-radius: 24px;
    }

    td {
        padding: 1.75rem;
        border-bottom: 1px solid var(--gray-100);
        color: var(--gray-800);
        font-weight: 500;
    }

    tbody tr {
        transition: all 0.25s ease;
    }

    tbody tr:hover {
        background: linear-gradient(90deg, rgba(99, 102, 241, 0.06), rgba(139, 92, 246, 0.06));
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .product-avatar {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 1.5rem;
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
    }

    .product-info:hover .product-avatar {
        transform: scale(1.1) rotate(5deg);
        box-shadow: var(--shadow-2xl);
    }

    .product-name {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.375rem;
        font-size: 1.15rem;
    }

    .product-sku {
        font-size: 0.875rem;
        color: var(--gray-500);
        font-weight: 500;
    }

    .price {
        font-weight: 800;
        color: var(--dark);
        font-size: 1.4rem;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.125rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 700;
    }

    .badge-success {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(16, 185, 129, 0.18));
        color: #059669;
    }

    .badge-warning {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.12), rgba(245, 158, 11, 0.18));
        color: #d97706;
    }

    .badge-danger {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.18));
        color: #dc2626;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
    }

    .action-btn {
        width: 50px;
        height: 50px;
        border: none;
        border-radius: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 1.1rem;
    }

    .action-btn.edit {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(59, 130, 246, 0.18));
        color: #2563eb;
    }

    .action-btn.edit:hover {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        transform: translateY(-3px) rotate(5deg);
        box-shadow: var(--shadow-lg);
    }

    .action-btn.delete {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.18));
        color: #dc2626;
    }

    .action-btn.delete:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        transform: translateY(-3px) rotate(-5deg);
        box-shadow: var(--shadow-lg);
    }

    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
    }

    .empty-state i {
        font-size: 5.5rem;
        color: var(--gray-300);
        margin-bottom: 1.75rem;
        filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.05));
    }

    .empty-state h3 {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--gray-700);
        margin-bottom: 0.875rem;
    }

    .empty-state p {
        color: var(--gray-500);
        font-size: 1.05rem;
        margin-bottom: 2.25rem;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeInUp 0.6s ease backwards;
    }

    .fade-in:nth-child(1) { animation-delay: 0.1s; }
    .fade-in:nth-child(2) { animation-delay: 0.2s; }
    .fade-in:nth-child(3) { animation-delay: 0.3s; }
    .fade-in:nth-child(4) { animation-delay: 0.4s; }
</style>

<div class="fade-in page-header">
    <div class="page-header-content">
        <h1>
            <i class="fas fa-box-open"></i>
            Products Management
        </h1>
        <p>Manage and organize your product inventory</p>
    </div>
    <div class="header-actions">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search products...">
        </div>
        <a href="/products/create" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Add Product
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="fade-in stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-content">
            <h3><?= count($products) ?></h3>
            <p>Total Products</p>
        </div>
    </div>
    <div class="fade-in stat-card">
        <div class="stat-icon green">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3><?= count(array_filter($products, fn($p) => $p['stock'] > 20)) ?></h3>
            <p>In Stock</p>
        </div>
    </div>
    <div class="fade-in stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-content">
            <h3><?= count(array_filter($products, fn($p) => $p['stock'] <= 20)) ?></h3>
            <p>Low Stock</p>
        </div>
    </div>
</div>

<div class="fade-in table-container">
    <div class="table-header">
        <h2>Product Inventory</h2>
        <div class="filter-group">
            <button class="filter-btn active">All</button>
            <button class="filter-btn">In Stock</button>
            <button class="filter-btn">Low Stock</button>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $index => $product): ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <div class="product-avatar">
                                        <?= strtoupper(substr($product['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="product-name"><?= esc($product['name']) ?></div>
                                        <div class="product-sku">SKU: PRD-<?= str_pad($product['id'], 4, '0', STR_PAD_LEFT) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-success">General</span>
                            </td>
                            <td class="price">₱<?= number_format($product['price'], 2) ?></td>
                            <td><?= $product['stock'] ?> units</td>
                            <td>
                                <?php if ($product['stock'] > 50): ?>
                                    <span class="badge badge-success"><i class="fas fa-check-circle"></i> In Stock</span>
                                <?php elseif ($product['stock'] > 20): ?>
                                    <span class="badge badge-warning"><i class="fas fa-exclamation-circle"></i> Low Stock</span>
                                <?php else: ?>
                                    <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Critical</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/products/<?= $product['id'] ?>/edit" class="action-btn edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="/products/<?= $product['id'] ?>" method="post" style="display: inline;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="action-btn delete" title="Delete" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h3>No products found</h3>
                                <p>Start by adding your first product to the inventory</p>
                                <a href="/products/create" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First Product
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    const searchInput = document.querySelector('.search-box input');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const productName = row.querySelector('.product-name')?.textContent.toLowerCase();
                if (productName && productName.includes(searchTerm)) {
                    row.style.display = '';
                } else if (!row.querySelector('.empty-state')) {
                    row.style.display = searchTerm ? 'none' : '';
                }
            });
        });
    }
</script>

<?= $this->include('layouts/sidebar_footer') ?>
