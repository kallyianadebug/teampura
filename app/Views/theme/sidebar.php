<!-- app/Views/layouts/sidebar.php -->
<div class="sidebar">
    <div class="sidebar-header">
        <h3 class="store-name"> MixMixStore</h3>
        <small>Inventory System</small>
    </div>
    <div class="sidebar-menu">
        <a href="<?= base_url('/dashboard') ?>" class="menu-item <?= ($current_page ?? '') == 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>
        <a href="<?= base_url('/sales/pos') ?>" class="menu-item <?= ($current_page ?? '') == 'pos' ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i> <span>Point of Sale</span>
        </a>
        <a href="<?= base_url('/products') ?>" class="menu-item <?= ($current_page ?? '') == 'products' ? 'active' : '' ?>">
            <i class="fas fa-boxes"></i> <span>Products</span>
        </a>
        <a href="<?= base_url('/categories') ?>" class="menu-item <?= ($current_page ?? '') == 'categories' ? 'active' : '' ?>">
            <i class="fas fa-tags"></i> <span>Categories</span>
        </a>
        <a href="<?= base_url('/sales') ?>" class="menu-item <?= ($current_page ?? '') == 'sales' ? 'active' : '' ?>">
            <i class="fas fa-receipt"></i> <span>Sales</span>
        </a>
        <a href="<?= base_url('/reports') ?>" class="menu-item <?= ($current_page ?? '') == 'reports' ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i> <span>Reports</span>
        </a>
        <a href="<?= base_url('/profile') ?>" class="menu-item <?= ($current_page ?? '') == 'profile' ? 'active' : '' ?>">
            <i class="fas fa-user-circle"></i> <span>Profile</span>
        </a>
        <a href="<?= base_url('/logout') ?>" class="menu-item" onclick="return confirm('Logout?')">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
    </div>
</div>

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
    @media (max-width: 768px) {
        .sidebar { width: 70px; }
        .sidebar-menu .menu-item span { display: none; }
        .main-content { margin-left: 70px; }
    }
</style>