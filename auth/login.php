<?php
require_once '../config/config.php';

$page_title = 'Login';
$error = '';
$success = '';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        try {
            $db = new Database();
            $conn = $db->getConnection();
            
            $stmt = $conn->prepare("SELECT id, name, email, password, role, verified FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                if (!$user['verified']) {
                    $error = 'Please verify your email address before logging in';
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['login_time'] = time();
                    
                    $success = 'Login successful! Redirecting...';
                    
                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        header("refresh:2;url=" . SITE_URL . "/admin");
                    } else {
                        header("refresh:2;url=" . SITE_URL);
                    }
                }
            } else {
                $error = 'Invalid email or password';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again.';
        }
    }
}

include '../includes/header.php';
?>

<div class="container-fluid vh-100">
    <div class="row h-100">
        <!-- Left Side - Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center">
            <div class="w-100" style="max-width: 400px;">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">Welcome Back</h2>
                    <p class="text-muted">Sign in to your PetCare account</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" id="loginForm">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y" 
                                    onclick="togglePassword('password')">
                                <i class="bi bi-eye" id="password-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        <a href="forgot-password.php" class="text-decoration-none">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-muted">Don't have an account? 
                        <a href="signup.php" class="text-decoration-none fw-bold">Sign Up</a>
                    </p>
                </div>

                <!-- Social Login (Optional) -->
                <div class="text-center mt-4">
                    <p class="text-muted mb-3">Or continue with</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-google me-2"></i>Google
                        </button>
                        <button class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-facebook me-2"></i>Facebook
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Image/Info -->
        <div class="col-lg-6 d-none d-lg-block position-relative">
            <div class="h-100 d-flex align-items-center justify-content-center" 
                 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="text-center text-white p-5">
                    <i class="bi bi-heart-fill display-1 mb-4"></i>
                    <h3 class="fw-bold mb-3">Find Your Perfect Companion</h3>
                    <p class="lead mb-4">Join thousands of families who have found their furry friends through PetCare</p>
                    
                    <div class="row text-center mt-5">
                        <div class="col-4">
                            <div class="h4 fw-bold">500+</div>
                            <small>Pets Adopted</small>
                        </div>
                        <div class="col-4">
                            <div class="h4 fw-bold">50+</div>
                            <small>Partner Shelters</small>
                        </div>
                        <div class="col-4">
                            <div class="h4 fw-bold">1000+</div>
                            <small>Happy Families</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Form validation
document.getElementById('loginForm').addEventListener('submit', function(e) {
    if (!PetCare.validateForm('loginForm')) {
        e.preventDefault();
    }
});
</script>

<?php include '../includes/footer.php'; ?>
