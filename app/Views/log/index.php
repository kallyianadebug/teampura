<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Logs</title>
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
        .store-name { font-size: 1.5rem; font-weight: bold; color: #ff6b35; margin: 0; }
        .sidebar-menu { padding: 1rem 0; }
        .menu-item { padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 0.75rem; color: #ccc; text-decoration: none; }
        .menu-item:hover, .menu-item.active { background: rgba(255,107,53,0.2); color: #ff6b35; border-left: 3px solid #ff6b35; }
        .menu-item i { width: 24px; }
        .main-content { margin-left: 260px; padding: 1rem; }
        .top-bar { background: white; padding: 1rem 2rem; border-radius: 10px; margin-bottom: 2rem; display: flex; justify-content: space-between; }
        .table-container { background: white; border-radius: 10px; padding: 1rem; }
        .user-avatar { width: 40px; height: 40px; background: #ff6b35; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h3 class="store-name"> MixMixStore</h3>
            <small>Inventory System</small>
        </div>
        <div class="sidebar-menu">
            <a href="<?= base_url('/dashboard') ?>" class="menu-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= base_url('/sales/pos') ?>" class="menu-item"><i class="fas fa-shopping-cart"></i> POS</a>
            <a href="<?= base_url('/products') ?>" class="menu-item"><i class="fas fa-boxes"></i> Products</a>
            <a href="<?= base_url('/categories') ?>" class="menu-item"><i class="fas fa-tags"></i> Categories</a>
            <a href="<?= base_url('/sales') ?>" class="menu-item"><i class="fas fa-receipt"></i> Sales</a>
            <a href="<?= base_url('/reports') ?>" class="menu-item"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="<?= base_url('/profile') ?>" class="menu-item"><i class="fas fa-user-circle"></i> Profile</a>
            <a href="<?= base_url('/logs') ?>" class="menu-item active"><i class="fas fa-history"></i> Activity Logs</a>
            <a href="<?= base_url('/logout') ?>" class="menu-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h2>Activity Logs</h2>
            <div><div class="user-avatar"><?= substr(session()->get('user_name'), 0, 1) ?></div></div>
        </div>
        
        <div class="table-container">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Time</th><th>User</th><th>Action</th><th>Description</th><th>IP Address</th></tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <tr>
                        <td><?= date('M d, Y h:i A', strtotime($log['created_at'])) ?></td>
                        <td><?= $log['user_name'] ?? 'System' ?></td>
                        <td><?= $log['action'] ?></td>
                        <td><?= $log['description'] ?? '-' ?></td>
                        <td><?= $log['ip_address'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>