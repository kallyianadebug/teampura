<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS - MixMixStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        
        .pos-container { display: flex; gap: 1rem; flex-wrap: wrap; }
        .products-grid { flex: 2; background: white; border-radius: 10px; padding: 1rem; max-height: 80vh; overflow-y: auto; }
        .cart-container { flex: 1; background: white; border-radius: 10px; display: flex; flex-direction: column; max-height: 80vh; }
        .cart-header { background: #ff6b35; color: white; padding: 1rem; border-radius: 10px 10px 0 0; font-weight: bold; }
        .cart-items { flex: 1; overflow-y: auto; padding: 0.5rem; max-height: 400px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; border-bottom: 1px solid #eee; margin-bottom: 0.5rem; }
        .cart-footer { padding: 1rem; border-top: 1px solid #eee; }
        .product-card { border: 1px solid #ddd; border-radius: 8px; padding: 0.75rem; text-align: center; cursor: pointer; margin-bottom: 0.5rem; transition: all 0.3s; }
        .product-card:hover { background: #fff8f5; border-color: #ff6b35; transform: translateY(-2px); }
        .product-price { color: #ff6b35; font-weight: bold; font-size: 1.1rem; }
        .btn-checkout { background: #ff6b35; color: white; width: 100%; padding: 0.75rem; border: none; border-radius: 5px; margin-top: 0.5rem; font-weight: bold; }
        .btn-clear { background: #dc3545; color: white; width: 100%; padding: 0.5rem; border: none; border-radius: 5px; margin-top: 0.5rem; }
        .grand-total { font-size: 1.2rem; font-weight: bold; color: #ff6b35; }
        .search-box { margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h3 class="store-name"> MixMixStore</h3>
            <small>Inventory System</small>
        </div>
        <div class="sidebar-menu">
            <a href="<?= base_url('/dashboard') ?>" class="menu-item"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('/sales/pos') ?>" class="menu-item active"><i class="fas fa-shopping-cart"></i> <span>Point of Sale</span></a>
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
            <h2>Point of Sale</h2>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span>Welcome, <?= session()->get('user_name') ?></span>
                <div class="user-avatar"><?= substr(session()->get('user_name'), 0, 1) ?></div>
            </div>
        </div>
        
        <div class="pos-container">
            <div class="products-grid">
                <div class="search-box">
                    <input type="text" id="searchProduct" class="form-control" placeholder="Search products...">
                </div>
                <div class="row g-2" id="productsList">
                    <?php foreach($products as $product): ?>
                    <div class="col-md-4 col-sm-6 product-item" data-name="<?= strtolower($product['name']) ?>">
                        <div class="product-card" onclick="addToCart(<?= htmlspecialchars(json_encode(['id'=>$product['id'], 'name'=>$product['name'], 'price'=>floatval($product['price']), 'stock'=>$product['quantity']]), ENT_QUOTES, 'UTF-8') ?>)">
                            <strong><?= $product['name'] ?></strong><br>
                            <span class="product-price">₱<?= number_format($product['price'], 2) ?></span><br>
                            <small class="text-muted">Stock: <?= $product['quantity'] ?> <?= $product['unit'] ?? '' ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="cart-container">
                <div class="cart-header">
                    <i class="fas fa-shopping-cart"></i> Current Order
                </div>
                <div class="cart-items" id="cartItems">
                    <div class="text-center text-muted p-3">No items in cart</div>
                </div>
                <div class="cart-footer">
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Subtotal:</strong> <span id="subtotal">₱0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 grand-total">
                        <strong>Total:</strong> <span id="grandTotal">₱0.00</span>
                    </div>
                    <div class="mb-2">
                        <strong>Customer:</strong>
                        <input type="text" id="customerName" class="form-control form-control-sm" placeholder="Walk-in Customer">
                    </div>
                    <div class="mb-2">
                        <strong>Payment Method:</strong>
                        <select id="paymentMethod" class="form-select form-select-sm">
                            <option value="cash">Cash</option>
                            <option value="gcash">GCash</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <strong>Amount Paid:</strong>
                        <input type="number" id="amountPaid" class="form-control form-control-sm" value="0">
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Change:</strong> <span id="changeAmount">₱0.00</span>
                    </div>
                    <button class="btn-checkout" onclick="processSale()">Complete Sale</button>
                    <button class="btn-clear" onclick="clearCart()">Clear Cart</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    let cart = [];
    
    function addToCart(product) {
        let existing = cart.find(item => item.id === product.id);
        if (existing) {
            if (existing.quantity < product.stock) {
                existing.quantity++;
                existing.subtotal = existing.quantity * existing.price;
            } else {
                Swal.fire('Out of Stock!', 'Not enough stock', 'warning');
                return;
            }
        } else {
            if (product.stock > 0) {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    quantity: 1,
                    subtotal: product.price
                });
            } else {
                Swal.fire('Out of Stock!', 'Product out of stock', 'warning');
                return;
            }
        }
        updateCart();
    }
    
    function updateCart() {
        if (cart.length === 0) {
            document.getElementById('cartItems').innerHTML = '<div class="text-center text-muted p-3">No items in cart</div>';
            updateTotals();
            return;
        }
        
        let html = '';
        for (let i = 0; i < cart.length; i++) {
            html += `
                <div class="cart-item">
                    <div style="flex:2">
                        <strong>${cart[i].name}</strong><br>
                        <small>₱${cart[i].price.toFixed(2)}</small>
                    </div>
                    <div style="flex:1; text-align: center;">
                        <button class="btn btn-sm btn-secondary" onclick="changeQty(${i}, -1)">-</button>
                        <span style="margin: 0 8px;">${cart[i].quantity}</span>
                        <button class="btn btn-sm btn-secondary" onclick="changeQty(${i}, 1)">+</button>
                    </div>
                    <div style="flex:1; text-align: right;">
                        ₱${cart[i].subtotal.toFixed(2)}
                    </div>
                    <div>
                        <button class="btn btn-sm btn-danger ms-2" onclick="removeItem(${i})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }
        document.getElementById('cartItems').innerHTML = html;
        updateTotals();
    }
    
    function changeQty(index, delta) {
        let newQty = cart[index].quantity + delta;
        if (newQty < 1) {
            cart.splice(index, 1);
            updateCart();
            return;
        }
        cart[index].quantity = newQty;
        cart[index].subtotal = cart[index].quantity * cart[index].price;
        updateCart();
    }
    
    function removeItem(index) {
        cart.splice(index, 1);
        updateCart();
    }
    
    function clearCart() {
        if (cart.length > 0) {
            Swal.fire({
                title: 'Clear Cart?',
                text: 'Remove all items?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545'
            }).then(result => {
                if (result.isConfirmed) {
                    cart = [];
                    updateCart();
                }
            });
        }
    }
    
    function updateTotals() {
        let subtotal = cart.reduce((sum, item) => sum + item.subtotal, 0);
        document.getElementById('subtotal').innerHTML = '₱' + subtotal.toFixed(2);
        document.getElementById('grandTotal').innerHTML = '₱' + subtotal.toFixed(2);
        
        let amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
        let change = amountPaid - subtotal;
        document.getElementById('changeAmount').innerHTML = '₱' + (change > 0 ? change.toFixed(2) : '0.00');
    }
    
    document.getElementById('amountPaid').addEventListener('input', updateTotals);
    
    document.getElementById('searchProduct').addEventListener('keyup', function() {
        let term = this.value.toLowerCase();
        let items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            let name = item.getAttribute('data-name');
            if (name.includes(term)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
    
    function processSale() {
        if (cart.length === 0) {
            Swal.fire('Error!', 'Cart is empty!', 'error');
            return;
        }
        
        let total = parseFloat(document.getElementById('grandTotal').innerHTML.replace('₱', ''));
        let amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
        
        if (amountPaid < total) {
            Swal.fire('Insufficient Payment!', `Need ₱${(total - amountPaid).toFixed(2)} more`, 'error');
            return;
        }
        
        let saleData = {
            cart: JSON.stringify(cart),
            grand_total: total,
            amount_paid: amountPaid,
            change_amount: amountPaid - total,
            customer_name: document.getElementById('customerName').value,
            payment_method: document.getElementById('paymentMethod').value
        };
        
        Swal.fire({
            title: 'Confirm Sale?',
            text: `Total: ₱${total.toFixed(2)}`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ff6b35'
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Processing...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                
                fetch('<?= base_url("/sales/store") ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(saleData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Success!', `Invoice: ${data.invoice_no}`, 'success').then(() => {
                            cart = [];
                            updateCart();
                            document.getElementById('customerName').value = '';
                            document.getElementById('amountPaid').value = 0;
                        });
                    } else {
                        Swal.fire('Error!', data.message || 'Sale failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error!', 'Server error: ' + error, 'error');
                });
            }
        });
    }
    </script>
</body>
</html>