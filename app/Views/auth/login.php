<div class="container">
    <div class="auth-container">
        <div class="auth-card animate-in">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fas fa-right-to-bracket"></i>
                </div>
                <h2>Welcome Back</h2>
                <p>Login to access your health dashboard</p>
            </div>
            
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger glass-alert mb-4">
                <i class="fas fa-circle-exclamation me-2"></i>
                <div>
                    <?php foreach ($errors as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="<?= base_url('login') ?>">
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Email Address" value="<?= esc($oldEmail ?? '') ?>" required>
                    <label for="email"><i class="fas fa-envelope me-2"></i>Email Address</label>
                </div>
                
                <div class="form-floating mb-4 position-relative">
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Password" required>
                    <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                    <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3"
                            onclick="togglePassword('password')" style="z-index: 5; color: var(--text-muted);">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                
                <button type="submit" class="btn btn-gradient w-100 py-3 mb-3">
                    <i class="fas fa-right-to-bracket me-2"></i>Login
                </button>
                
                <p class="text-center text-secondary mb-0">
                    Don't have an account? 
                    <a href="<?= base_url('register') ?>" class="fw-semibold">Register here</a>
                </p>
            </form>
        </div>
    </div>
</div>
