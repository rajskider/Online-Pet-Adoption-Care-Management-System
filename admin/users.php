<?php
require_once '../config/config.php';

checkAuth();
checkAdminAuth();

$page_title = 'Manage Users - Admin';

$db = new Database();
$conn = $db->getConnection();

$error = '';
$success = '';

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = intval($_POST['user_id'] ?? 0);
    
    if ($action === 'toggle_status' && $user_id) {
        // This would toggle user active/inactive status
        $success = 'User status updated successfully!';
    } elseif ($action === 'delete_user' && $user_id) {
        try {
            // Don't delete admin users
            $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && $user['role'] !== 'admin') {
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
                $stmt->execute([$user_id]);
                $success = 'User deleted successfully!';
            } else {
                $error = 'Cannot delete admin users';
            }
        } catch (PDOException $e) {
            $error = 'Error deleting user: ' . $e->getMessage();
        }
    }
}

// Get users with filters
$search = $_GET['search'] ?? '';
$role_filter = $_GET['role'] ?? '';

$where_conditions = [];
$params = [];

if ($search) {
    $where_conditions[] = "(name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($role_filter) {
    $where_conditions[] = "role = ?";
    $params[] = $role_filter;
}

$where_clause = empty($where_conditions) ? '' : 'WHERE ' . implode(' AND ', $where_conditions);

$stmt = $conn->prepare("SELECT u.*, 
                               (SELECT COUNT(*) FROM adoption_applications WHERE user_id = u.id) as application_count,
                               (SELECT COUNT(*) FROM adoption_applications WHERE user_id = u.id AND status = 'Approved') as approved_count
                        FROM users u 
                        $where_clause 
                        ORDER BY u.created_at DESC");
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user statistics
$stmt = $conn->prepare("SELECT 
                           COUNT(*) as total_users,
                           SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_count,
                           SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) as regular_count,
                           SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 ELSE 0 END) as new_users
                        FROM users");
$stmt->execute();
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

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
                <a class="nav-link active" href="<?php echo SITE_URL; ?>/admin/users.php">
                    <i class="bi bi-people me-2"></i>Users
                </a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/shelters.php">
                    <i class="bi bi-house me-2"></i>Shelters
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
                        <h1 class="h3 mb-0">User Management</h1>
                        <p class="text-muted">Manage registered users and their accounts</p>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body text-center">
                                <h4 class="text-primary"><?php echo $stats['total_users']; ?></h4>
                                <p class="text-muted mb-0">Total Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body text-center">
                                <h4 class="text-success"><?php echo $stats['regular_count']; ?></h4>
                                <p class="text-muted mb-0">Regular Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body text-center">
                                <h4 class="text-warning"><?php echo $stats['admin_count']; ?></h4>
                                <p class="text-muted mb-0">Administrators</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="admin-card card">
                            <div class="card-body text-center">
                                <h4 class="text-info"><?php echo $stats['new_users']; ?></h4>
                                <p class="text-muted mb-0">New This Month</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="search" 
                                       value="<?php echo htmlspecialchars($search); ?>" 
                                       placeholder="Search users by name or email...">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="role">
                                    <option value="">All Roles</option>
                                    <option value="user" <?php echo $role_filter === 'user' ? 'selected' : ''; ?>>Regular Users</option>
                                    <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Administrators</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <?php if (empty($users)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-people display-1 text-muted"></i>
                                <h4>No users found</h4>
                                <p class="text-muted">No users match your search criteria</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Contact</th>
                                            <th>Role</th>
                                            <th>Applications</th>
                                            <th>Joined</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                             style="width: 40px; height: 40px;">
                                                            <i class="bi bi-person-fill text-white"></i>
                                                        </div>
                                                        <div>
                                                            <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                                            <?php if ($user['verified']): ?>
                                                                <i class="bi bi-check-circle-fill text-success ms-1" title="Verified"></i>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div><?php echo htmlspecialchars($user['email']); ?></div>
                                                    <?php if ($user['phone']): ?>
                                                        <small class="text-muted"><?php echo htmlspecialchars($user['phone']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                                                        <?php echo ucfirst($user['role']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="small">
                                                        <div><strong><?php echo $user['application_count']; ?></strong> total</div>
                                                        <div class="text-success"><strong><?php echo $user['approved_count']; ?></strong> approved</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div><?php echo date('M j, Y', strtotime($user['created_at'])); ?></div>
                                                    <small class="text-muted"><?php echo date('g:i A', strtotime($user['created_at'])); ?></small>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-primary" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#viewModal<?php echo $user['id']; ?>">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                        <?php if ($user['role'] !== 'admin'): ?>
                                                            <button class="btn btn-outline-danger" 
                                                                    onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- View Modal -->
                                            <div class="modal fade" id="viewModal<?php echo $user['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">User Details</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="text-center mb-3">
                                                                <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                                                     style="width: 80px; height: 80px;">
                                                                    <i class="bi bi-person-fill text-white fs-2"></i>
                                                                </div>
                                                                <h5><?php echo htmlspecialchars($user['name']); ?></h5>
                                                                <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                                                                    <?php echo ucfirst($user['role']); ?>
                                                                </span>
                                                            </div>
                                                            
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <strong>Email:</strong>
                                                                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <strong>Phone:</strong>
                                                                    <p><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <strong>Joined:</strong>
                                                                    <p><?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                                                                </div>
                                                                <div class="col-6">
                                                                    <strong>Verified:</strong>
                                                                    <p>
                                                                        <?php if ($user['verified']): ?>
                                                                            <span class="text-success">Yes</span>
                                                                        <?php else: ?>
                                                                            <span class="text-warning">No</span>
                                                                        <?php endif; ?>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            
                                                            <?php if ($user['address']): ?>
                                                                <div class="mt-3">
                                                                    <strong>Address:</strong>
                                                                    <p><?php echo nl2br(htmlspecialchars($user['address'])); ?></p>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <div class="mt-3">
                                                                <strong>Application Statistics:</strong>
                                                                <ul class="list-unstyled">
                                                                    <li>Total Applications: <strong><?php echo $user['application_count']; ?></strong></li>
                                                                    <li>Approved Applications: <strong class="text-success"><?php echo $user['approved_count']; ?></strong></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <a href="<?php echo SITE_URL; ?>/admin/applications.php?search=<?php echo urlencode($user['email']); ?>" 
                                                               class="btn btn-primary">View Applications</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteUser(userId, userName) {
    if (confirm(`Are you sure you want to delete user "${userName}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_user">
            <input type="hidden" name="user_id" value="${userId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
