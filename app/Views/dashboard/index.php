<?= $this->include('layouts/sidebar') ?>

<style>
    .dashboard-header {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.95));
        border-radius: 28px;
        padding: 2.5rem 3rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-xl);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .dashboard-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .dashboard-header h1 i {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2.75rem;
    }

    .dashboard-header p {
        color: var(--gray-600);
        font-size: 1rem;
    }

    .dashboard-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-top: 0.75rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.75rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 24px;
        padding: 2.25rem;
        box-shadow: var(--shadow-xl);
        display: flex;
        flex-direction: column;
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
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-2xl);
    }

    .stat-icon-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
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
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #10b981, #047857);
        color: white;
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #f59e0b, #b45309);
        color: white;
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: white;
    }

    .stat-icon.pink {
        background: linear-gradient(135deg, #ec4899, #be185d);
        color: white;
    }

    .stat-icon.cyan {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
    }

    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .stat-trend.up {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
    }

    .stat-content h3 {
        font-size: 3rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 0.25rem;
        line-height: 1;
    }

    .stat-content p {
        color: var(--gray-600);
        font-size: 1rem;
        font-weight: 600;
    }

    .stat-description {
        color: var(--gray-500);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.75rem;
    }

    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    .table-container {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 2.5rem;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid var(--gray-100);
    }

    .table-header h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .table-header h2 i {
        color: var(--primary);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.875rem 1.75rem;
        border-radius: 16px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(99, 102, 241, 0.5);
    }

    .table-wrapper {
        overflow-x: auto;
        border-radius: 20px;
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
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-size: 0.8rem;
        font-weight: 800;
        color: var(--gray-600);
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    th:first-child {
        border-top-left-radius: 20px;
    }

    th:last-child {
        border-top-right-radius: 20px;
    }

    td {
        padding: 1.5rem;
        border-bottom: 1px solid var(--gray-100);
        color: var(--gray-800);
        font-weight: 500;
    }

    tbody tr {
        transition: all 0.2s ease;
    }

    tbody tr:hover {
        background: linear-gradient(90deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    .customer-info {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .customer-avatar {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 1.25rem;
        box-shadow: var(--shadow-md);
    }

    .customer-name {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.25rem;
        font-size: 1.05rem;
    }

    .customer-id {
        font-size: 0.8125rem;
        color: var(--gray-500);
        font-weight: 500;
    }

    .amount {
        font-weight: 800;
        color: var(--dark);
        font-size: 1.25rem;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.8125rem;
        font-weight: 700;
    }

    .badge-success {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.2));
        color: #059669;
    }

    .quick-actions {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 2.5rem;
        box-shadow: var(--shadow-xl);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .quick-actions h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .quick-actions h2 i {
        color: var(--primary);
    }

    .action-grid {
        display: grid;
        gap: 1rem;
    }

    .action-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem;
        border-radius: 18px;
        background: var(--gray-50);
        border: 2px solid transparent;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }

    .action-card:hover {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
        border-color: var(--primary);
        transform: translateX(8px);
    }

    .action-card i {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
    }

    .action-card-content h3 {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.25rem;
    }

    .action-card-content p {
        font-size: 0.875rem;
        color: var(--gray-500);
    }

    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
    }

    .empty-state i {
        font-size: 5rem;
        color: var(--gray-300);
        margin-bottom: 1.5rem;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gray-700);
        margin-bottom: 0.75rem;
    }

    .empty-state p {
        color: var(--gray-500);
        font-size: 1rem;
        margin-bottom: 2rem;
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

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }

    .fade-in {
        animation: fadeInUp 0.6s ease backwards;
    }

    .fade-in:nth-child(1) { animation-delay: 0.1s; }
    .fade-in:nth-child(2) { animation-delay: 0.2s; }
    .fade-in:nth-child(3) { animation-delay: 0.3s; }
    .fade-in:nth-child(4) { animation-delay: 0.4s; }
    .fade-in:nth-child(5) { animation-delay: 0.5s; }
    .fade-in:nth-child(6) { animation-delay: 0.6s; }

    .stat-trend {
        animation: pulse 2s ease-in-out infinite;
    }

    .chart-container {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 2.5rem;
        box-shadow: var(--shadow-xl);
        margin-bottom: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid var(--gray-100);
    }

    .chart-header h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .chart-header h2 i {
        color: var(--primary);
    }

    .chart-wrapper {
        position: relative;
        height: 350px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="fade-in dashboard-header">
    <h1>
        <i class="fas fa-tachometer-alt"></i>
        Dashboard
    </h1>
    <p>Welcome back! Here's what's happening with your store today.</p>
    <div class="dashboard-badge">
        <i class="fas fa-check-circle"></i>
        System Status: Online
    </div>
</div>

<div class="stats-grid">
    <div class="fade-in stat-card">
        <div class="stat-icon-wrapper">
            <div class="stat-icon blue">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                +12%
            </div>
        </div>
        <div class="stat-content">
            <h3><?= $total_products ?></h3>
            <p>Total Products</p>
            <p class="stat-description">Active products in inventory</p>
        </div>
    </div>
    <div class="fade-in stat-card">
        <div class="stat-icon-wrapper">
            <div class="stat-icon green">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                +8%
            </div>
        </div>
        <div class="stat-content">
            <h3><?= $total_categories ?></h3>
            <p>Total Categories</p>
            <p class="stat-description">Product categories available</p>
        </div>
    </div>
    <div class="fade-in stat-card">
        <div class="stat-icon-wrapper">
            <div class="stat-icon orange">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                +24%
            </div>
        </div>
        <div class="stat-content">
            <h3><?= $total_sales ?></h3>
            <p>Total Sales</p>
            <p class="stat-description">Transactions completed</p>
        </div>
    </div>
    <div class="fade-in stat-card">
        <div class="stat-icon-wrapper">
            <div class="stat-icon purple">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                +18%
            </div>
        </div>
        <div class="stat-content">
            <h3>₱<?= number_format($total_revenue, 2) ?></h3>
            <p>Total Revenue</p>
            <p class="stat-description">All time earnings</p>
        </div>
    </div>
    <div class="fade-in stat-card">
        <div class="stat-icon-wrapper">
            <div class="stat-icon pink">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                +15%
            </div>
        </div>
        <div class="stat-content">
            <h3>₱<?= number_format($today_revenue, 2) ?></h3>
            <p>Today's Revenue</p>
            <p class="stat-description">Earnings today (<?= $today_sales ?> sales)</p>
        </div>
    </div>
    <div class="fade-in stat-card">
        <div class="stat-icon-wrapper">
            <div class="stat-icon cyan">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                +22%
            </div>
        </div>
        <div class="stat-content">
            <h3>₱<?= number_format($month_revenue, 2) ?></h3>
            <p>This Month's Revenue</p>
            <p class="stat-description">Earnings this month (<?= $month_sales ?> sales)</p>
        </div>
    </div>
</div>

<div class="fade-in chart-container">
    <div class="chart-header">
        <h2>
            <i class="fas fa-chart-line"></i>
            Sales Trend
        </h2>
    </div>
    <div class="chart-wrapper">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($last7DaysLabels) ?>,
            datasets: [{
                label: 'Revenue',
                data: <?= json_encode($last7DaysData) ?>,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#6366f1',
                pointBorderColor: 'white',
                pointBorderWidth: 3,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(31, 41, 55, 0.95)',
                    titleFont: {
                        family: 'Inter',
                        size: 14,
                        weight: '700'
                    },
                    bodyFont: {
                        family: 'Inter',
                        size: 13,
                        weight: '500'
                    },
                    padding: 12,
                    cornerRadius: 12,
                    callbacks: {
                        label: function(context) {
                            return '₱' + context.parsed.y.toFixed(2);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 13,
                            weight: '600'
                        },
                        color: '#64748b'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(229, 231, 235, 0.5)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500'
                        },
                        color: '#9ca3af',
                        callback: function(value) {
                            return '₱' + value;
                        }
                    }
                }
            }
        }
    });
</script>

<div class="content-grid">
    <div class="table-container">
        <div class="table-header">
            <h2>
                <i class="fas fa-history"></i>
                Recent Sales
            </h2>
            <a href="/sales" class="btn btn-primary">
                <i class="fas fa-eye"></i> View All Sales
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Transaction</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($recent_sales) > 0): ?>
                        <?php foreach($recent_sales as $sale): ?>
                            <tr>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-avatar">
                                            #
                                        </div>
                                        <div>
                                            <div class="customer-name">TRX-<?= str_pad($sale['id'], 4, '0', STR_PAD_LEFT) ?></div>
                                            <div class="customer-id">Transaction ID</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="font-weight-bold" style="font-size: 1.05rem; font-weight: 700;"><?= $sale['customer_name'] ?></span>
                                </td>
                                <td class="amount">₱<?= number_format($sale['total_amount'], 2) ?></td>
                                <td><?= date('M d, Y', strtotime($sale['created_at'])) ?></td>
                                <td>
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle"></i> Completed
                                    </span>
                                </td>
                                <td>
                                    <a href="/sales/<?= $sale['id'] ?>" class="btn btn-primary" style="padding: 0.625rem 1.25rem; font-size: 0.875rem;">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h3>No sales yet</h3>
                                    <p>Make your first sale to get started!</p>
                                    <a href="/sales/create" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Make First Sale
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="quick-actions">
        <h2>
            <i class="fas fa-bolt"></i>
            Quick Actions
        </h2>
        <div class="action-grid">
            <a href="/products" class="action-card">
                <i class="fas fa-box"></i>
                <div class="action-card-content">
                    <h3>Manage Products</h3>
                    <p>View and edit your inventory</p>
                </div>
            </a>
            <a href="/categories" class="action-card">
                <i class="fas fa-tags"></i>
                <div class="action-card-content">
                    <h3>Categories</h3>
                    <p>Organize your products</p>
                </div>
            </a>
            <a href="/sales/create" class="action-card">
                <i class="fas fa-plus-circle"></i>
                <div class="action-card-content">
                    <h3>New Sale</h3>
                    <p>Process a new transaction</p>
                </div>
            </a>
            <a href="/users" class="action-card">
                <i class="fas fa-users"></i>
                <div class="action-card-content">
                    <h3>Users</h3>
                    <p>Manage system accounts</p>
                </div>
            </a>
        </div>
    </div>
</div>

<?= $this->include('layouts/sidebar_footer') ?>
