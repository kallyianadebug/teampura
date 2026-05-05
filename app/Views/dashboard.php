<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - MixMixStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f5f7fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            overflow-y: auto;
            z-index: 1000;
        }
        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .store-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff6b35;
            margin: 0;
        }
        .sidebar-menu {
            padding: 1rem 0;
        }
        .menu-item {
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s;
        }
        .menu-item:hover, .menu-item.active {
            background: rgba(255,107,53,0.2);
            color: #ff6b35;
            border-left: 3px solid #ff6b35;
        }
        .menu-item i {
            width: 24px;
            font-size: 1.1rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 1rem;
            min-height: 100vh;
        }
        .top-bar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #ff6b35;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            height: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Recent Table */
        .recent-table {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-top: 1rem;
        }
        .alert-box {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: 100%;
        }
        .low-stock-item {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 0.5rem;
            margin-bottom: 0.5rem;
            border-radius: 5px;
        }
        
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar-menu .menu-item span { display: none; }
            .main-content { margin-left: 70px; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3 class="store-name">🥄 MixMixStore</h3>
            <small>Inventory System</small>
        </div>
        <div class="sidebar-menu">
            <a href="<?= base_url('/dashboard') ?>" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= base_url('/sales/pos') ?>" class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                <span>Point of Sale</span>
            </a>
            <a href="<?= base_url('/products') ?>" class="menu-item">
                <i class="fas fa-boxes"></i>
                <span>Products</span>
            </a>
            <a href="<?= base_url('/categories') ?>" class="menu-item">
                <i class="fas fa-tags"></i>
                <span>Categories</span>
            </a>
            <a href="<?= base_url('/sales') ?>" class="menu-item">
                <i class="fas fa-receipt"></i>
                <span>Sales</span>
            </a>
            <a href="<?= base_url('/reports') ?>" class="menu-item">
                <i class="fas fa-chart-line"></i>
                <span>Reports</span>
            </a>
            <a href="<?= base_url('/profile') ?>" class="menu-item">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
            <a href="<?= base_url('/logout') ?>" class="menu-item" onclick="return confirm('Logout?')">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1 class="page-title">Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <?= session()->get('user_name') ?></span>
                <div class="user-avatar">
                    <?= substr(session()->get('user_name'), 0, 1) ?>
                </div>
            </div>
        </div>
        
        
             <!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <a href="<?= base_url('/products') ?>" style="text-decoration: none;">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value"><?= $total_products ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="<?= base_url('/products') ?>" style="text-decoration: none;">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value text-warning"><?= $low_stock ?></div>
                    <div class="stat-label">Low Stock Items</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="<?= base_url('/sales') ?>" style="text-decoration: none;">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">₱<?= number_format($total_sales_today, 2) ?></div>
                    <div class="stat-label">Today's Sales</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="<?= base_url('/sales') ?>" style="text-decoration: none;">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value"><?= $today_transactions ?></div>
                    <div class="stat-label">Today's Transactions</div>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
        </a>
    </div>
</div>
        
        <!-- Chart and Low Stock Alert -->
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="recent-table">
                    <h5><i class="fas fa-chart-line"></i> Sales Overview (Last 7 Days)</h5>
                    <canvas id="salesChart" style="max-height: 300px; width: 100%;"></canvas>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="alert-box">
                    <h5><i class="fas fa-exclamation-triangle text-warning"></i> Low Stock Alert</h5>
                    <?php if(!empty($low_stock_products)): ?>
                        <?php foreach($low_stock_products as $product): ?>
                            <div class="low-stock-item">
                                <strong><?= $product['name'] ?></strong><br>
                                Stock: <?= $product['quantity'] ?> <?= $product['unit'] ?? 'piece' ?> 
                                (Min: <?= $product['min_stock'] ?? 5 ?>)
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-success mt-2">All products have sufficient stock!</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Recent Transactions -->
<div class="recent-table">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="fas fa-history"></i> Recent Transactions</h5>
        <a href="<?= base_url('/sales') ?>" class="btn btn-sm btn-outline-primary">View All Sales</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th style="width: 15%">Invoice #</th>
                    <th style="width: 20%">Customer Name</th>
                    <th style="width: 15%">Total Amount</th>
                    <th style="width: 15%">Cashier</th>
                    <th style="width: 25%">Date & Time</th>
                    <th style="width: 10%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($recent_sales)): ?>
                    <?php foreach($recent_sales as $sale): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= $sale['invoice_no'] ?></span></td>
                        <td><?= htmlspecialchars($sale['customer_name']) ?></td>
                        <td class="text-success fw-bold">₱<?= number_format($sale['grand_total'], 2) ?></td>
                        <td><i class="fas fa-user-circle"></i> <?= htmlspecialchars($sale['cashier'] ?? 'Admin') ?></td>
                        <td><i class="far fa-calendar-alt"></i> <?= date('M d, Y', strtotime($sale['sale_date'])) ?><br>
                            <small><i class="far fa-clock"></i> <?= date('h:i A', strtotime($sale['sale_date'])) ?></small>
                        </td>
                        <td>
                            <a href="<?= base_url('/sales/invoice/'.$sale['invoice_no']) ?>" class="btn btn-sm btn-info" target="_blank" title="View Invoice">
                                <i class="fas fa-receipt"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-receipt fa-2x text-muted mb-2 d-block"></i>
                            No sales recorded yet
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chart data from PHP
        const chartLabels = <?= json_encode(array_column($chart_data, 'date')) ?>;
        const chartValues = <?= json_encode(array_column($chart_data, 'total')) ?>;
        
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Sales Amount (₱)',
                    data: chartValues,
                    borderColor: '#ff6b35',
                    backgroundColor: 'rgba(255, 107, 53, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    </script>
</body>
</html>