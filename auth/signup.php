<?php
require_once '../config/config.php';

$page_title = 'Sign Up';
$error = '';
$success = '';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!$terms) {
        $error = 'Please accept the terms and conditions';
    } else {
        try {
            $db = new Database();
            $conn = $db->getConnection();
            
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = 'Email address is already registered';
            } else {
                // Create new user
                $hashed_password = password_hash($password, HASH_ALGO);
                
                $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, verified) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $hashed_password, true]); // Auto-verify for demo
                
                $success = 'Account created successfully! You can now log in.';
                
                // Auto-login the user
                $user_id = $conn->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'user';
                $_SESSION['login_time'] = time();
                
                header("refresh:2;url=" . SITE_URL);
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
        <!-- Left Side - Image/Info -->
        <div class="col-lg-6 d-none d-lg-block position-relative">
            <div class="h-100 d-flex align-items-center justify-content-center" 
                 style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                <div class="text-center text-white p-5">
                    <i class="bi bi-people-fill display-1 mb-4"></i>
                    <h3 class="fw-bold mb-3">Join Our Community</h3>
                    <p class="lead mb-4">Start your journey to find the perfect pet companion today</p>
                    
                    <div class="row text-center mt-5">
                        <div class="col-6">
                            <div class="h4 fw-bold">Free</div>
                            <small>Registration</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 fw-bold">24/7</div>
                            <small>Support</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center">
            <div class="w-100" style="max-width: 400px;">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">Create Account</h2>
                    <p class="text-muted">Join PetCare and find your perfect companion</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" id="signupForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number (Optional)</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($phone ?? ''); ?>">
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
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y" 
                                    onclick="togglePassword('confirm_password')">
                                <i class="bi bi-eye" id="confirm_password-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> 
                                and <a href="#" class="text-decoration-none">Privacy Policy</a>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-person-plus me-2"></i>Create Account
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-muted">Already have an account? 
                        <a href="login.php" class="text-decoration-none fw-bold">Sign In</a>
                    </p>
                </div>

                <!-- Social Login (Optional) -->
                <div class="text-center mt-4">
                    <p class="text-muted mb-3">Or sign up with</p>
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

// Password confirmation validation
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (confirmPassword && password !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
        this.classList.add('is-invalid');
    } else {
        this.setCustomValidity('');
        this.classList.remove('is-invalid');
    }
});

// Form validation
document.getElementById('signupForm').addEventListener('submit', function(e) {
    if (!PetCare.validateForm('signupForm')) {
        e.preventDefault();
    }
});
</script>

<?php include '../includes/footer.php'; ?>
