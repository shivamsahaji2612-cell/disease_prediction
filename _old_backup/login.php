<?php
/**
 * User Login Page
 */
$pageTitle = 'Login';
$pageDescription = 'Login to the Disease Prediction System to access predictions and reports.';
$currentPage = 'login';

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}

$errors = [];
$oldEmail = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $oldEmail = $email;
    
    if (empty($email)) $errors[] = 'Email is required.';
    if (empty($password)) $errors[] = 'Password is required.';
    
    if (empty($errors)) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Login success
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                setFlash('success', 'Welcome back, ' . $user['name'] . '!');
                header('Location: ' . APP_URL . '/dashboard.php');
                exit;
            } else {
                $errors[] = 'Invalid email or password.';
            }
        } else {
            $errors[] = 'Invalid email or password.';
        }
        
        $stmt->close();
        $conn->close();
    }
}

require_once __DIR__ . '/includes/header.php';
?>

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
                        <div><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Email Address" value="<?= htmlspecialchars($oldEmail) ?>" required>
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
                    <a href="register.php" class="fw-semibold">Register here</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
