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

    .btn-outline-primary {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(59, 130, 246, 0.18));
        color: #2563eb;
        border: 2px solid rgba(59, 130, 246, 0.3);
    }

    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn-outline-danger {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.18));
        color: #dc2626;
        border: 2px solid rgba(239, 68, 68, 0.3);
    }

    .btn-outline-danger:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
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

    .stat-icon.purple {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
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

    .category-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .category-avatar {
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

    .category-info:hover .category-avatar {
        transform: scale(1.1) rotate(5deg);
        box-shadow: var(--shadow-2xl);
    }

    .category-name {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.375rem;
        font-size: 1.15rem;
    }

    .category-id {
        font-size: 0.875rem;
        color: var(--gray-500);
        font-weight: 500;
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

    .alert {
        padding: 1.5rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 1rem;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: var(--shadow-xl);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .alert-success {
        border-left: 5px solid #10b981;
        color: #059669;
    }

    .alert-success i {
        font-size: 1.75rem;
        color: #10b981;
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
</style>

<?php if(session()->getFlashdata('success')): ?>
    <div class="fade-in alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="fade-in page-header">
    <div class="page-header-content">
        <h1>
            <i class="fas fa-tags"></i>
            Categories
        </h1>
        <p>Organize and manage your product categories</p>
    </div>
    <a href="/categories/create" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Add Category
    </a>
</div>

<div class="stats-grid">
    <div class="fade-in stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-tags"></i>
        </div>
        <div class="stat-content">
            <h3><?= count($categories) ?></h3>
            <p>Total Categories</p>
        </div>
    </div>
</div>

<div class="fade-in table-container">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($categories) > 0): ?>
                    <?php foreach($categories as $category): ?>
                        <tr>
                            <td>
                                <div class="category-info">
                                    <div class="category-avatar">
                                        <?= strtoupper(substr($category['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="category-name"><?= esc($category['name']) ?></div>
                                        <div class="category-id">ID: <?= $category['id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?= esc($category['description']) ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/categories/<?= $category['id'] ?>/edit" class="action-btn edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="/categories/<?= $category['id'] ?>" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="action-btn delete" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h3>No categories found</h3>
                                <p>Add your first category to organize your products!</p>
                                <a href="/categories/create" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First Category
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->include('layouts/sidebar_footer') ?>
