<?php
/**
 * User Registration Page
 */
$pageTitle = 'Register';
$pageDescription = 'Create your account to start predicting diseases.';
$currentPage = 'register';

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}

$errors = [];
$old = ['name' => '', 'email' => ''];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    $old = ['name' => $name, 'email' => $email];
    
    // Validation
    if (empty($name)) $errors[] = 'Name is required.';
    if (strlen($name) < 2) $errors[] = 'Name must be at least 2 characters.';
    if (empty($email)) $errors[] = 'Email is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';
    
    if (empty($errors)) {
        $conn = getDBConnection();
        
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'This email is already registered. Please login instead.';
        }
        $stmt->close();
        
        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashedPassword);
            
            if ($stmt->execute()) {
                // Auto login after registration
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                
                setFlash('success', 'Account created successfully! Welcome, ' . $name . '!');
                header('Location: ' . APP_URL . '/dashboard.php');
                exit;
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
            $stmt->close();
        }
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
                        <div><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="name" name="name" 
                           placeholder="Full Name" value="<?= htmlspecialchars($old['name']) ?>" required>
                    <label for="name"><i class="fas fa-user me-2"></i>Full Name</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Email Address" value="<?= htmlspecialchars($old['email']) ?>" required>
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
                    <a href="login.php" class="fw-semibold">Login here</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
