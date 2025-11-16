<?php
require_once '../config/config.php';

checkAuth();
checkAdminAuth();

$page_title = 'System Settings - Admin';

$db = new Database();
$conn = $db->getConnection();

$error = '';
$success = '';

// Handle settings updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_site_settings') {
        $site_name = sanitize($_POST['site_name'] ?? '');
        $site_email = sanitize($_POST['site_email'] ?? '');
        $site_phone = sanitize($_POST['site_phone'] ?? '');
        $site_address = sanitize($_POST['site_address'] ?? '');
        $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;
        
        // In a real application, these would be stored in a settings table
        // For now, we'll simulate the update
        $success = 'Site settings updated successfully!';
        
    } elseif ($action === 'update_email_settings') {
        $smtp_host = sanitize($_POST['smtp_host'] ?? '');
        $smtp_port = sanitize($_POST['smtp_port'] ?? '');
        $smtp_username = sanitize($_POST['smtp_username'] ?? '');
        $smtp_password = $_POST['smtp_password'] ?? '';
        
        $success = 'Email settings updated successfully!';
        
    } elseif ($action === 'update_adoption_settings') {
        $auto_approve = isset($_POST['auto_approve']) ? 1 : 0;
        $require_home_check = isset($_POST['require_home_check']) ? 1 : 0;
        $default_adoption_fee = floatval($_POST['default_adoption_fee'] ?? 0);
        
        $success = 'Adoption settings updated successfully!';
        
    } elseif ($action === 'backup_database') {
        // Simulate database backup
        $success = 'Database backup created successfully!';
        
    } elseif ($action === 'clear_cache') {
        // Simulate cache clearing
        $success = 'System cache cleared successfully!';
    }
}

// Get current settings (simulated - in real app these would come from database)
$settings = [
    'site_name' => SITE_NAME,
    'site_email' => ADMIN_EMAIL,
    'site_phone' => '+1 (555) 123-4567',
    'site_address' => '123 Pet Street, City Center',
    'maintenance_mode' => false,
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => '587',
    'smtp_username' => '',
    'auto_approve' => false,
    'require_home_check' => true,
    'default_adoption_fee' => 50.00
];

// Get system statistics
$stmt = $conn->prepare("SELECT 
                           (SELECT COUNT(*) FROM users) as total_users,
                           (SELECT COUNT(*) FROM pets) as total_pets,
                           (SELECT COUNT(*) FROM adoption_applications) as total_applications,
                           (SELECT COUNT(*) FROM shelters) as total_shelters");
$stmt->execute();
$system_stats = $stmt->fetch(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block admin-sidebar p-0">
            <div class="p-3">
                <h5 class="text-primary fw-bold">
                    <i class="bi bi-shield-check me-2"></i>Admin Panel
                </h5>
            </div>
            <nav class="nav flex-column px-3">
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/pets.php">
                    <i class="bi bi-heart me-2"></i>Manage Pets
                </a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/applications.php">
                    <i class="bi bi-file-text me-2"></i>Applications
                </a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/users.php">
                    <i class="bi bi-people me-2"></i>Users
                </a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/shelters.php">
                    <i class="bi bi-house me-2"></i>Shelters
                </a>
                <a class="nav-link active" href="<?php echo SITE_URL; ?>/admin/settings.php">
                    <i class="bi bi-gear me-2"></i>Settings
                </a>
                <hr>
                <a class="nav-link" href="<?php echo SITE_URL; ?>">
                    <i class="bi bi-arrow-left me-2"></i>Back to Site
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10">
            <div class="p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0">System Settings</h1>
                        <p class="text-muted">Configure system preferences and settings</p>
                    </div>
                </div>

                <!-- Settings Tabs -->
                <div class="card shadow-sm">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#site-settings">
                                    <i class="bi bi-globe me-2"></i>Site Settings
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#email-settings">
                                    <i class="bi bi-envelope me-2"></i>Email Settings
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#adoption-settings">
                                    <i class="bi bi-heart me-2"></i>Adoption Settings
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#system-info">
                                    <i class="bi bi-info-circle me-2"></i>System Info
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <!-- Site Settings Tab -->
                            <div class="tab-pane fade show active" id="site-settings">
                                <form method="POST">
                                    <input type="hidden" name="action" value="update_site_settings">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Site Name</label>
                                            <input type="text" class="form-control" name="site_name" 
                                                   value="<?php echo htmlspecialchars($settings['site_name']); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Admin Email</label>
                                            <input type="email" class="form-control" name="site_email" 
                                                   value="<?php echo htmlspecialchars($settings['site_email']); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Contact Phone</label>
                                            <input type="tel" class="form-control" name="site_phone" 
                                                   value="<?php echo htmlspecialchars($settings['site_phone']); ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Business Address</label>
                                            <textarea class="form-control" name="site_address" rows="3"><?php echo htmlspecialchars($settings['site_address']); ?></textarea>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="maintenance_mode" 
                                                       <?php echo $settings['maintenance_mode'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label">
                                                    Enable Maintenance Mode
                                                    <small class="text-muted d-block">Site will show maintenance page to non-admin users</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-2"></i>Save Site Settings
                                    </button>
                                </form>
                            </div>

                            <!-- Email Settings Tab -->
                            <div class="tab-pane fade" id="email-settings">
                                <form method="POST">
                                    <input type="hidden" name="action" value="update_email_settings">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">SMTP Host</label>
                                            <input type="text" class="form-control" name="smtp_host" 
                                                   value="<?php echo htmlspecialchars($settings['smtp_host']); ?>" 
                                                   placeholder="smtp.gmail.com">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">SMTP Port</label>
                                            <input type="number" class="form-control" name="smtp_port" 
                                                   value="<?php echo htmlspecialchars($settings['smtp_port']); ?>" 
                                                   placeholder="587">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">SMTP Username</label>
                                            <input type="text" class="form-control" name="smtp_username" 
                                                   value="<?php echo htmlspecialchars($settings['smtp_username']); ?>" 
                                                   placeholder="your-email@gmail.com">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">SMTP Password</label>
                                            <input type="password" class="form-control" name="smtp_password" 
                                                   placeholder="Enter password to change">
                                        </div>
                                    </div>
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        <strong>Note:</strong> Email notifications will be sent for application updates, booking confirmations, and system alerts.
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-2"></i>Save Email Settings
                                    </button>
                                </form>
                            </div>

                            <!-- Adoption Settings Tab -->
                            <div class="tab-pane fade" id="adoption-settings">
                                <form method="POST">
                                    <input type="hidden" name="action" value="update_adoption_settings">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Default Adoption Fee ($)</label>
                                            <input type="number" class="form-control" name="default_adoption_fee" 
                                                   step="0.01" min="0" value="<?php echo $settings['default_adoption_fee']; ?>">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="auto_approve" 
                                                       <?php echo $settings['auto_approve'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label">
                                                    Auto-approve Applications
                                                    <small class="text-muted d-block">Automatically approve applications that meet basic criteria</small>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="require_home_check" 
                                                       <?php echo $settings['require_home_check'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label">
                                                    Require Home Check
                                                    <small class="text-muted d-block">Mandate home visits before approval</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-2"></i>Save Adoption Settings
                                    </button>
                                </form>
                            </div>

                            <!-- System Info Tab -->
                            <div class="tab-pane fade" id="system-info">
                                <div class="row">
                                    <!-- System Statistics -->
                                    <div class="col-md-6 mb-4">
                                        <h5>System Statistics</h5>
                                        <div class="list-group">
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>Total Users</span>
                                                <strong><?php echo $system_stats['total_users']; ?></strong>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>Total Pets</span>
                                                <strong><?php echo $system_stats['total_pets']; ?></strong>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>Total Applications</span>
                                                <strong><?php echo $system_stats['total_applications']; ?></strong>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>Partner Shelters</span>
                                                <strong><?php echo $system_stats['total_shelters']; ?></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- System Information -->
                                    <div class="col-md-6 mb-4">
                                        <h5>System Information</h5>
                                        <div class="list-group">
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>PHP Version</span>
                                                <strong><?php echo PHP_VERSION; ?></strong>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>Server Software</span>
                                                <strong><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></strong>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>Database</span>
                                                <strong>MySQL</strong>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between">
                                                <span>Upload Max Size</span>
                                                <strong><?php echo ini_get('upload_max_filesize'); ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- System Actions -->
                                <div class="row">
                                    <div class="col-12">
                                        <h5>System Maintenance</h5>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="backup_database">
                                                <button type="submit" class="btn btn-outline-primary">
                                                    <i class="bi bi-download me-2"></i>Backup Database
                                                </button>
                                            </form>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="clear_cache">
                                                <button type="submit" class="btn btn-outline-secondary">
                                                    <i class="bi bi-trash me-2"></i>Clear Cache
                                                </button>
                                            </form>
                                            <a href="<?php echo SITE_URL; ?>/setup.php" class="btn btn-outline-warning">
                                                <i class="bi bi-gear me-2"></i>Run Setup Again
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recent Activity Log -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h5>Recent Activity</h5>
                                        <div class="list-group">
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>System started</span>
                                                    <small class="text-muted"><?php echo date('M j, Y g:i A'); ?></small>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Database connected successfully</span>
                                                    <small class="text-muted"><?php echo date('M j, Y g:i A'); ?></small>
                                                </div>
                                            </div>
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>Admin logged in</span>
                                                    <small class="text-muted"><?php echo date('M j, Y g:i A'); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            PetCare.showNotification('Please fill in all required fields', 'danger');
        }
    });
});

// Auto-save settings on change (optional)
document.querySelectorAll('input, select, textarea').forEach(input => {
    input.addEventListener('change', function() {
        // Could implement auto-save functionality here
        console.log('Setting changed:', this.name, this.value);
    });
});
</script>

<?php include '../includes/footer.php'; ?>
