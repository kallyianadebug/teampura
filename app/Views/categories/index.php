<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories - MixMixStore</title>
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
        .btn-orange { background: #ff6b35; color: white; border: none; padding: 0.5rem 1rem; border-radius: 5px; }
        .table-container { background: white; border-radius: 10px; padding: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .user-avatar { width: 40px; height: 40px; background: #ff6b35; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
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
            <a href="<?= base_url('/sales/pos') ?>" class="menu-item"><i class="fas fa-shopping-cart"></i> <span>Point of Sale</span></a>
            <a href="<?= base_url('/products') ?>" class="menu-item"><i class="fas fa-boxes"></i> <span>Products</span></a>
            <a href="<?= base_url('/categories') ?>" class="menu-item active"><i class="fas fa-tags"></i> <span>Categories</span></a>
            <a href="<?= base_url('/sales') ?>" class="menu-item"><i class="fas fa-receipt"></i> <span>Sales</span></a>
            <a href="<?= base_url('/reports') ?>" class="menu-item"><i class="fas fa-chart-line"></i> <span>Reports</span></a>
            <a href="<?= base_url('/profile') ?>" class="menu-item"><i class="fas fa-user-circle"></i> <span>Profile</span></a>
            <a href="<?= base_url('/logout') ?>" class="menu-item" onclick="return confirm('Logout?')"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h2>Categories</h2>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span>Welcome, <?= session()->get('user_name') ?></span>
                <div class="user-avatar"><?= substr(session()->get('user_name'), 0, 1) ?></div>
            </div>
        </div>
        
        <div class="d-flex justify-content-end mb-3">
            <button class="btn-orange" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Category</button>
        </div>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="table-container">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th><th>Category Name</th><th>Description</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($categories)): ?>
                        <tr><td colspan="4" class="text-center">No categories found</td></tr>
                    <?php else: ?>
                        <?php foreach($categories as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= $c['name'] ?></td>
                            <td><?= $c['description'] ?? '-' ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick='editCategory(<?= json_encode($c) ?>)'>Edit</button>
                                <button class="btn btn-sm btn-danger" onclick='deleteCategory(<?= $c['id'] ?>, "<?= $c['name'] ?>")'>Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" action="<?= base_url('/categories/store') ?>">
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="mb-2"><label>Category Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="mb-2"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_id">
                    <div class="mb-2"><label>Category Name</label><input type="text" id="edit_name" class="form-control"></div>
                    <div class="mb-2"><label>Description</label><textarea id="edit_desc" class="form-control"></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" onclick="updateCategory()">Update Category</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        var csrfName = '<?= csrf_token() ?>';
        var csrfHash = '<?= csrf_hash() ?>';
        
        function editCategory(c) {
            document.getElementById('edit_id').value = c.id;
            document.getElementById('edit_name').value = c.name;
            document.getElementById('edit_desc').value = c.description || '';
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
        
        function updateCategory() {
            let id = document.getElementById('edit_id').value;
            let formData = {
                name: document.getElementById('edit_name').value,
                description: document.getElementById('edit_desc').value
            };
            formData[csrfName] = csrfHash;
            
            $.ajax({
                url: '<?= base_url("/categories/update/") ?>' + id,
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Success!', 'Category updated', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error!', 'Update failed', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Server error', 'error');
                }
            });
        }
        
        function deleteCategory(id, name) {
            Swal.fire({
                title: 'Delete Category?',
                text: `Delete "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545'
            }).then(result => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url("/categories/delete/") ?>' + id,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfHash
                        },
                        success: function(res) {
                            if (res.success) {
                                Swal.fire('Deleted!', '', 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Error!', 'Delete failed', 'error');
                            }
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>