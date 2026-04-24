<div class="container">
    <div class="auth-container">
        <div class="auth-card animate-in">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Create Account</h2>
                <p>Join Disease Prediction System</p>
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
            
            <form method="POST" action="<?= base_url('register') ?>" id="registerForm">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="name" name="name" 
                           placeholder="Full Name" value="<?= esc($old['name'] ?? '') ?>" required>
                    <label for="name"><i class="fas fa-user me-2"></i>Full Name</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Email Address" value="<?= esc($old['email'] ?? '') ?>" required>
                    <label for="email"><i class="fas fa-envelope me-2"></i>Email Address</label>
                </div>
                
                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Password" minlength="6" required>
                    <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                    <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3" 
                            onclick="togglePassword('password')" style="z-index: 5; color: var(--text-muted);">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                
                <div class="form-floating mb-4 position-relative">
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                           placeholder="Confirm Password" minlength="6" required>
                    <label for="confirm_password"><i class="fas fa-lock me-2"></i>Confirm Password</label>
                </div>
                
                <button type="submit" class="btn btn-gradient w-100 py-3 mb-3">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
                
                <p class="text-center text-secondary mb-0">
                    Already have an account? 
                    <a href="<?= base_url('login') ?>" class="fw-semibold">Login here</a>
                </p>
            </form>
        </div>
    </div>
</div>
