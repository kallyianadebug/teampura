<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - MixMixStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #ff6b35 0%, #ff8255 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-body { padding: 2rem; background: white; }
        .store-name { font-size: 2rem; font-weight: bold; }
        .btn-login { background: #ff6b35; color: white; width: 100%; padding: 0.75rem; border: none; font-weight: bold; border-radius: 8px; }
        .btn-login:hover { background: #e55a2b; }
        .demo-credentials { background: #f8f9fa; padding: 1rem; border-radius: 0.5rem; margin-top: 1rem; font-size: 0.85rem; }
        .form-control { border-radius: 8px; padding: 0.75rem; }
        .input-group-text { border-radius: 8px 0 0 8px; }
        .password-toggle {
            cursor: pointer;
            border-radius: 0 8px 8px 0;
        }
        .password-toggle:hover {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card login-card">
                    <div class="login-header">
                        <h1 class="store-name">MixMixStore</h1>
                        <p>Sales & Inventory Management System</p>
                    </div>
                    <div class="login-body">
                        <?php if(session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>
                        <?php if(session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>
                        
                        <form action="<?= base_url('/auth/authenticate') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="admin@mixmixstore.com" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" id="password" class="form-control" value="admin123" required>
                                    <span class="input-group-text password-toggle" onclick="togglePassword()">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </span>
                                </div>
                            </div>
                            <button type="submit" class="btn-login">Sign In</button>
                        </form>
                        
                        <div class="demo-credentials">
                            <i class="fas fa-store"></i> <strong>MixMixStore</strong><br>
                            <small>Email: admin@mixmixstore.com / Password: 1724</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>