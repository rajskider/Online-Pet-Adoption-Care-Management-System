<?php
require_once '../config/config.php';

checkAuth();
checkAdminAuth();

$page_title = 'Admin Dashboard';

$db = new Database();
$conn = $db->getConnection();

// Get dashboard statistics
$stats = [];

// Total pets
$stmt = $conn->prepare("SELECT COUNT(*) FROM pets");
$stmt->execute();
$stats['total_pets'] = $stmt->fetchColumn();

// Available pets
$stmt = $conn->prepare("SELECT COUNT(*) FROM pets WHERE status = 'Available'");
$stmt->execute();
$stats['available_pets'] = $stmt->fetchColumn();

// Adopted pets
$stmt = $conn->prepare("SELECT COUNT(*) FROM pets WHERE status = 'Adopted'");
$stmt->execute();
$stats['adopted_pets'] = $stmt->fetchColumn();

// Total applications
$stmt = $conn->prepare("SELECT COUNT(*) FROM adoption_applications");
$stmt->execute();
$stats['total_applications'] = $stmt->fetchColumn();

// Pending applications
$stmt = $conn->prepare("SELECT COUNT(*) FROM adoption_applications WHERE status IN ('Submitted', 'Under Review')");
$stmt->execute();
$stats['pending_applications'] = $stmt->fetchColumn();

// Total users
$stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role = 'user'");
$stmt->execute();
$stats['total_users'] = $stmt->fetchColumn();

// Total shelters
$stmt = $conn->prepare("SELECT COUNT(*) FROM shelters");
$stmt->execute();
$stats['total_shelters'] = $stmt->fetchColumn();

// Recent applications
$stmt = $conn->prepare("SELECT aa.*, p.name as pet_name, u.name as user_name, u.email as user_email
                        FROM adoption_applications aa
                        JOIN pets p ON aa.pet_id = p.id
                        JOIN users u ON aa.user_id = u.id
                        ORDER BY aa.created_at DESC
                        LIMIT 5");
$stmt->execute();
$recent_applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent pets
$stmt = $conn->prepare("SELECT p.*, s.name as shelter_name FROM pets p 
                       LEFT JOIN shelters s ON p.shelter_id = s.id 
                       ORDER BY p.created_at DESC LIMIT 5");
$stmt->execute();
$recent_pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                <a class="nav-link active" href="<?php echo SITE_URL; ?>/admin">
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
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/reports.php">
                    <i class="bi bi-graph-up me-2"></i>Reports
                </a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/settings.php">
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
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0">Dashboard</h1>
                        <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                        </button>
                        <a href="<?php echo SITE_URL; ?>/admin/pets.php?action=add" class="btn btn-primary">
                            <i class="bi bi-plus me-1"></i>Add Pet
                        </a>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle p-3 me-3">
                                        <i class="bi bi-heart-fill text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="mb-0"><?php echo $stats['total_pets']; ?></h3>
                                        <p class="text-muted mb-0">Total Pets</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success rounded-circle p-3 me-3">
                                        <i class="bi bi-check-circle-fill text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="mb-0"><?php echo $stats['available_pets']; ?></h3>
                                        <p class="text-muted mb-0">Available</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info rounded-circle p-3 me-3">
                                        <i class="bi bi-house-heart-fill text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="mb-0"><?php echo $stats['adopted_pets']; ?></h3>
                                        <p class="text-muted mb-0">Adopted</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning rounded-circle p-3 me-3">
                                        <i class="bi bi-file-text-fill text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="mb-0"><?php echo $stats['pending_applications']; ?></h3>
                                        <p class="text-muted mb-0">Pending Apps</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats Row -->
                <div class="row mb-4">
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body text-center">
                                <h4 class="text-primary"><?php echo $stats['total_applications']; ?></h4>
                                <p class="text-muted mb-0">Total Applications</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body text-center">
                                <h4 class="text-primary"><?php echo $stats['total_users']; ?></h4>
                                <p class="text-muted mb-0">Registered Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body text-center">
                                <h4 class="text-primary"><?php echo $stats['total_shelters']; ?></h4>
                                <p class="text-muted mb-0">Partner Shelters</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Recent Applications -->
                    <div class="col-lg-6 mb-4">
                        <div class="admin-card card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Recent Applications</h5>
                                <a href="<?php echo SITE_URL; ?>/admin/applications.php" class="btn btn-sm btn-outline-primary">
                                    View All
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_applications)): ?>
                                    <p class="text-muted text-center py-3">No applications yet</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_applications as $app): ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($app['user_name']); ?></h6>
                                                    <p class="mb-1 small text-muted">
                                                        Applied for <?php echo htmlspecialchars($app['pet_name']); ?>
                                                    </p>
                                                    <small class="text-muted">
                                                        <?php echo date('M j, Y', strtotime($app['created_at'])); ?>
                                                    </small>
                                                </div>
                                                <span class="badge bg-<?php 
                                                    echo match($app['status']) {
                                                        'Submitted' => 'primary',
                                                        'Under Review' => 'warning',
                                                        'Approved' => 'success',
                                                        'Rejected' => 'danger',
                                                        default => 'secondary'
                                                    };
                                                ?>">
                                                    <?php echo $app['status']; ?>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Pets -->
                    <div class="col-lg-6 mb-4">
                        <div class="admin-card card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Recently Added Pets</h5>
                                <a href="<?php echo SITE_URL; ?>/admin/pets.php" class="btn btn-sm btn-outline-primary">
                                    View All
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_pets)): ?>
                                    <p class="text-muted text-center py-3">No pets added yet</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_pets as $pet): ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                                <div class="d-flex">
                                                    <div class="bg-primary rounded d-flex align-items-center justify-content-center me-3" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="bi bi-heart-fill text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1"><?php echo htmlspecialchars($pet['name']); ?></h6>
                                                        <p class="mb-1 small text-muted">
                                                            <?php echo htmlspecialchars($pet['breed']); ?> • 
                                                            <?php echo $pet['age']; ?> years
                                                        </p>
                                                        <small class="text-muted">
                                                            <?php echo htmlspecialchars($pet['shelter_name']); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                                <span class="badge bg-<?php echo $pet['status'] === 'Available' ? 'success' : 'secondary'; ?>">
                                                    <?php echo $pet['status']; ?>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="admin-card card">
                            <div class="card-header">
                                <h5 class="mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="<?php echo SITE_URL; ?>/admin/pets.php?action=add" class="btn btn-outline-primary w-100">
                                            <i class="bi bi-plus-circle me-2"></i>Add New Pet
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="<?php echo SITE_URL; ?>/admin/applications.php?status=Submitted" class="btn btn-outline-warning w-100">
                                            <i class="bi bi-file-text me-2"></i>Review Applications
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="<?php echo SITE_URL; ?>/admin/shelters.php?action=add" class="btn btn-outline-info w-100">
                                            <i class="bi bi-house-add me-2"></i>Add Shelter
                                        </a>
                                    </div>
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <a href="<?php echo SITE_URL; ?>/admin/reports.php" class="btn btn-outline-success w-100">
                                            <i class="bi bi-graph-up me-2"></i>View Reports
                                        </a>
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

<!-- Mobile Admin Menu -->
<div class="d-lg-none">
    <div class="fixed-bottom bg-white border-top p-2">
        <div class="row text-center">
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>/admin" class="btn btn-link text-primary">
                    <i class="bi bi-speedometer2 d-block"></i>
                    <small>Dashboard</small>
                </a>
            </div>
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>/admin/pets.php" class="btn btn-link">
                    <i class="bi bi-heart d-block"></i>
                    <small>Pets</small>
                </a>
            </div>
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>/admin/applications.php" class="btn btn-link">
                    <i class="bi bi-file-text d-block"></i>
                    <small>Apps</small>
                </a>
            </div>
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>/admin/users.php" class="btn btn-link">
                    <i class="bi bi-people d-block"></i>
                    <small>Users</small>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh dashboard every 5 minutes
setInterval(function() {
    location.reload();
}, 300000);

// Add some interactivity to the dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Animate counters
    const counters = document.querySelectorAll('h3, h4');
    counters.forEach(counter => {
        const target = parseInt(counter.textContent);
        if (target && target > 0) {
            let current = 0;
            const increment = target / 20;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.textContent = target;
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.floor(current);
                }
            }, 50);
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
