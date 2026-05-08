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
        .sidebar-header { padding: 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .store-name { font-size: 1.5rem; font-weight: bold; color: #ff6b35; margin: 0; }
        .sidebar-menu { padding: 1rem 0; }
        .menu-item { padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 0.75rem; color: #ccc; text-decoration: none; transition: all 0.3s; }
        .menu-item:hover, .menu-item.active { background: rgba(255,107,53,0.2); color: #ff6b35; border-left: 3px solid #ff6b35; }
        .menu-item i { width: 24px; font-size: 1.1rem; }
        .main-content { margin-left: 260px; padding: 1rem; min-height: 100vh; }
        .top-bar { background: white; padding: 1rem 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .user-avatar { width: 40px; height: 40px; background: #ff6b35; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        
        .stat-card { background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.3s; height: 100%; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 2rem; }
        .stat-value { font-size: 1.8rem; font-weight: bold; color: #333; }
        .stat-label { color: #666; font-size: 0.9rem; }
        
        .recent-table { background: white; border-radius: 10px; padding: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-top: 1rem; }
        .alert-box { background: white; border-radius: 10px; padding: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); height: 100%; }
        .low-stock-item { background: #fff3cd; border-left: 4px solid #ffc107; padding: 0.5rem; margin-bottom: 0.5rem; border-radius: 5px; }
        
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar-menu .menu-item span { display: none; }
            .main-content { margin-left: 70px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h3 class="store-name">MixMixStore</h3>
            <small>Inventory System</small>
        </div>
        <div class="sidebar-menu">
            <a href="<?= base_url('/dashboard') ?>" class="menu-item active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('/sales/pos') ?>" class="menu-item"><i class="fas fa-shopping-cart"></i> <span>Point of Sale</span></a>
            <a href="<?= base_url('/products') ?>" class="menu-item"><i class="fas fa-boxes"></i> <span>Products</span></a>
            <a href="<?= base_url('/categories') ?>" class="menu-item"><i class="fas fa-tags"></i> <span>Categories</span></a>
            <a href="<?= base_url('/sales') ?>" class="menu-item"><i class="fas fa-receipt"></i> <span>Sales</span></a>
            <a href="<?= base_url('/reports') ?>" class="menu-item"><i class="fas fa-chart-line"></i> <span>Reports</span></a>
            <a href="<?= base_url('/profile') ?>" class="menu-item"><i class="fas fa-user-circle"></i> <span>Profile</span></a>
            <a href="<?= base_url('/logout') ?>" class="menu-item"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h2>Dashboard</h2>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span>Welcome, <?= session()->get('user_name') ?></span>
                <div class="user-avatar"><?= substr(session()->get('user_name'), 0, 1) ?></div>
            </div>
        </div>
        
        <!-- Search Bar -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('/dashboard') ?>" class="row g-3">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search products or categories..." 
                                   value="<?= $search ?? '' ?>">
                            <?php if(!empty($search)): ?>
                                <a href="<?= base_url('/dashboard') ?>" class="btn btn-outline-secondary">Clear</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Search Results -->
        <?php if(!empty($search)): ?>
            <?php if(!empty($search_results)): ?>
                <div class="alert alert-info">Found <?= count($search_results) ?> result(s) for: "<?= esc($search) ?>"</div>
                
                <div class="recent-table mb-4">
                    <h5>Search Results</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Details</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($search_results as $result): ?>
                                <tr>
                                    <td>
                                        <?php if($result['type'] == 'product'): ?>
                                            <span class="badge bg-primary">Product</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Category</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= $result['name'] ?></strong></td>
                                    <td>
                                        <?php if($result['type'] == 'product'): ?>
                                            Code: <?= $result['product_code'] ?? 'N/A' ?> | 
                                            Price: ₱<?= number_format($result['price'], 2) ?> | 
                                            Stock: <?= $result['quantity'] ?> <?= $result['unit'] ?? '' ?>
                                        <?php else: ?>
                                            <?= $result['description'] ?? 'No description' ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($result['type'] == 'product'): ?>
                                            <a href="<?= base_url('/products') ?>" class="btn btn-sm btn-primary">Go to Products</a>
                                        <?php else: ?>
                                            <a href="<?= base_url('/categories') ?>" class="btn btn-sm btn-success">Go to Categories</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">No results found for "<?= esc($search) ?>"</div>
            <?php endif; ?>
        <?php endif; ?>
        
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
            <h5><i class="fas fa-history"></i> Recent Transactions</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Cashier</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recent_sales)): ?>
                            <?php foreach($recent_sales as $sale): ?>
                            <tr>
                                <td><?= $sale['invoice_no'] ?></td>
                                <td><?= $sale['customer_name'] ?></td>
                                <td>₱<?= number_format($sale['grand_total'], 2) ?></td>
                                <td><?= $sale['cashier'] ?? 'Admin' ?></td>
                                <td><?= date('M d, Y h:i A', strtotime($sale['sale_date'])) ?></td>
                                <td>
                                    <a href="<?= base_url('/sales/invoice/'.$sale['invoice_no']) ?>" class="btn btn-sm btn-info" target="_blank">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No sales recorded yet</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const chartLabels = <?= json_encode(array_column($chart_data, 'date')) ?>;
        const chartValues = <?= json_encode(array_column($chart_data, 'total')) ?>;
        
        new Chart(document.getElementById('salesChart'), {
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
                scales: { y: { beginAtZero: true, ticks: { callback: function(v) { return '₱' + v.toLocaleString(); } } } }
            }
        });
    </script>
</body>
</html>