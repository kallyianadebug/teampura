<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sales Report' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            overflow-y: auto;
        }
        .sidebar-header { padding: 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .store-name-sidebar { font-size: 1.5rem; font-weight: bold; color: #ff6b35; }
        .sidebar-menu { padding: 1rem 0; }
        .sidebar-menu .menu-item { padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 0.75rem; color: #ccc; text-decoration: none; }
        .sidebar-menu .menu-item:hover, .sidebar-menu .menu-item.active { background: rgba(255,107,53,0.2); color: #ff6b35; border-left: 3px solid #ff6b35; }
        .sidebar-menu .menu-item i { width: 24px; }
        .main-content { margin-left: 260px; padding: 1rem; }
        .top-bar { background: white; padding: 1rem 2rem; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .summary-card { background: white; border-radius: 10px; padding: 1rem; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .table-container { background: white; border-radius: 10px; padding: 1rem; margin-top: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .total-sales { font-size: 2rem; color: #28a745; font-weight: bold; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h3 class="store-name-sidebar"> MixMixStore</h3>
            <small>Inventory System</small>
        </div>
        <div class="sidebar-menu">
            <a href="<?= base_url('/dashboard') ?>" class="menu-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?= base_url('/sales/pos') ?>" class="menu-item"><i class="fas fa-shopping-cart"></i><span>Point of Sale</span></a>
            <a href="<?= base_url('/products') ?>" class="menu-item"><i class="fas fa-boxes"></i><span>Products</span></a>
            <a href="<?= base_url('/categories') ?>" class="menu-item"><i class="fas fa-tags"></i><span>Categories</span></a>
            <a href="<?= base_url('/sales') ?>" class="menu-item"><i class="fas fa-receipt"></i><span>Sales</span></a>
            <a href="<?= base_url('/reports') ?>" class="menu-item active"><i class="fas fa-chart-line"></i><span>Reports</span></a>
            <a href="<?= base_url('/profile') ?>" class="menu-item"><i class="fas fa-user-circle"></i><span>Profile</span></a>
            <a href="<?= base_url('/logout') ?>" class="menu-item"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Sales Report</h1>
            <div>Welcome, <?= session()->get('user_name') ?></div>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="summary-card">
                    <h3>Total Sales</h3>
                    <div class="total-sales">₱<?= number_format($total_sales ?? 0, 2) ?></div>
                </div>
            </div>
        </div>
        
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($sales)): ?>
                    <tr>
                        <td colspan="6" class="text-center">No sales recorded yet</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($sales as $sale): ?>
                        <tr>
                            <td><?= $sale['invoice_no'] ?></td>
                            <td><?= $sale['customer_name'] ?></td>
                            <td>₱<?= number_format($sale['grand_total'], 2) ?></td>
                            <td><?= ucfirst($sale['payment_method'] ?? 'cash') ?></td>
                            <td><?= date('M d, Y', strtotime($sale['sale_date'])) ?></td>
                            <td><span class="badge bg-success"><?= $sale['status'] ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>