<?php
require_once '../config/config.php';

checkAuth();
checkAdminAuth();

$page_title = 'Manage Applications - Admin';

$db = new Database();
$conn = $db->getConnection();

$error = '';
$success = '';

// Handle application status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $application_id = intval($_POST['application_id'] ?? 0);
    
    if ($action === 'update_status' && $application_id) {
        $status = sanitize($_POST['status'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');
        $home_check_date = $_POST['home_check_date'] ?? null;
        $home_check_status = $_POST['home_check_status'] ?? null;
        
        try {
            $stmt = $conn->prepare("UPDATE adoption_applications SET status = ?, notes = ?, home_check_date = ?, home_check_status = ? WHERE id = ?");
            $stmt->execute([$status, $notes, $home_check_date, $home_check_status, $application_id]);
            $success = 'Application updated successfully!';
        } catch (PDOException $e) {
            $error = 'Error updating application: ' . $e->getMessage();
        }
    }
}

// Get applications with filters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "aa.status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $where_conditions[] = "(u.name LIKE ? OR u.email LIKE ? OR p.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = empty($where_conditions) ? '' : 'WHERE ' . implode(' AND ', $where_conditions);

$stmt = $conn->prepare("SELECT aa.*, p.name as pet_name, p.species, p.breed, u.name as user_name, u.email as user_email, u.phone as user_phone, s.name as shelter_name
                        FROM adoption_applications aa
                        JOIN pets p ON aa.pet_id = p.id
                        JOIN users u ON aa.user_id = u.id
                        LEFT JOIN shelters s ON p.shelter_id = s.id
                        $where_clause
                        ORDER BY aa.created_at DESC");
$stmt->execute($params);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                <a class="nav-link active" href="<?php echo SITE_URL; ?>/admin/applications.php">
                    <i class="bi bi-file-text me-2"></i>Applications
                </a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/users.php">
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
                        <h1 class="h3 mb-0">Adoption Applications</h1>
                        <p class="text-muted">Review and manage adoption applications</p>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="search" 
                                       value="<?php echo htmlspecialchars($search); ?>" 
                                       placeholder="Search applications...">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="status">
                                    <option value="">All Status</option>
                                    <option value="Submitted" <?php echo $status_filter === 'Submitted' ? 'selected' : ''; ?>>Submitted</option>
                                    <option value="Under Review" <?php echo $status_filter === 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                    <option value="Approved" <?php echo $status_filter === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="Rejected" <?php echo $status_filter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    <option value="Completed" <?php echo $status_filter === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Applications Table -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <?php if (empty($applications)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-file-text display-1 text-muted"></i>
                                <h4>No applications found</h4>
                                <p class="text-muted">No adoption applications match your criteria</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Applicant</th>
                                            <th>Pet</th>
                                            <th>Applied Date</th>
                                            <th>Status</th>
                                            <th>Home Check</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($applications as $app): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($app['user_name']); ?></strong>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($app['user_email']); ?></small>
                                                    <?php if ($app['user_phone']): ?>
                                                        <br><small class="text-muted"><?php echo htmlspecialchars($app['user_phone']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($app['pet_name']); ?></strong>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($app['breed']); ?></small>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($app['shelter_name']); ?></small>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($app['created_at'])); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo match($app['status']) {
                                                            'Submitted' => 'primary',
                                                            'Under Review' => 'warning',
                                                            'Approved' => 'success',
                                                            'Rejected' => 'danger',
                                                            'Completed' => 'info',
                                                            default => 'secondary'
                                                        };
                                                    ?>">
                                                        <?php echo $app['status']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($app['home_check_date']): ?>
                                                        <small><?php echo date('M j, Y', strtotime($app['home_check_date'])); ?></small>
                                                        <br><span class="badge bg-<?php 
                                                            echo match($app['home_check_status']) {
                                                                'Passed' => 'success',
                                                                'Failed' => 'danger',
                                                                default => 'secondary'
                                                            };
                                                        ?>">
                                                            <?php echo $app['home_check_status'] ?? 'Pending'; ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <small class="text-muted">Not scheduled</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-primary" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#viewModal<?php echo $app['id']; ?>">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                        <button class="btn btn-outline-secondary" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#updateModal<?php echo $app['id']; ?>">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- View Modal -->
                                            <div class="modal fade" id="viewModal<?php echo $app['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Application Details</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <?php 
                                                            $app_data = json_decode($app['application_data'], true);
                                                            ?>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <h6>Applicant Information</h6>
                                                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($app['user_name']); ?></p>
                                                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($app['user_email']); ?></p>
                                                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($app['user_phone'] ?? 'Not provided'); ?></p>
                                                                    
                                                                    <h6 class="mt-3">Pet Information</h6>
                                                                    <p><strong>Pet:</strong> <?php echo htmlspecialchars($app['pet_name']); ?></p>
                                                                    <p><strong>Breed:</strong> <?php echo htmlspecialchars($app['breed']); ?></p>
                                                                    <p><strong>Shelter:</strong> <?php echo htmlspecialchars($app['shelter_name']); ?></p>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <h6>Housing Information</h6>
                                                                    <p><strong>Type:</strong> <?php echo htmlspecialchars($app_data['housing_type'] ?? 'N/A'); ?></p>
                                                                    <p><strong>Own/Rent:</strong> <?php echo htmlspecialchars($app_data['housing_owned'] ?? 'N/A'); ?></p>
                                                                    <p><strong>Fenced Yard:</strong> <?php echo htmlspecialchars($app_data['yard_fenced'] ?? 'N/A'); ?></p>
                                                                    <p><strong>Household Members:</strong> <?php echo htmlspecialchars($app_data['household_members'] ?? 'N/A'); ?></p>
                                                                </div>
                                                            </div>
                                                            
                                                            <h6>Why Adopt This Pet?</h6>
                                                            <p><?php echo nl2br(htmlspecialchars($app_data['why_adopt'] ?? 'N/A')); ?></p>
                                                            
                                                            <h6>Pet Experience</h6>
                                                            <p><?php echo nl2br(htmlspecialchars($app_data['pet_experience'] ?? 'N/A')); ?></p>
                                                            
                                                            <?php if ($app['notes']): ?>
                                                                <h6>Admin Notes</h6>
                                                                <p><?php echo nl2br(htmlspecialchars($app['notes'])); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Update Modal -->
                                            <div class="modal fade" id="updateModal<?php echo $app['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Update Application</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form method="POST">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Status</label>
                                                                    <select class="form-select" name="status" required>
                                                                        <option value="Submitted" <?php echo $app['status'] === 'Submitted' ? 'selected' : ''; ?>>Submitted</option>
                                                                        <option value="Under Review" <?php echo $app['status'] === 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                                                        <option value="Approved" <?php echo $app['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                                                        <option value="Rejected" <?php echo $app['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                                        <option value="Completed" <?php echo $app['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Home Check Date</label>
                                                                    <input type="date" class="form-control" name="home_check_date" 
                                                                           value="<?php echo $app['home_check_date']; ?>">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Home Check Status</label>
                                                                    <select class="form-select" name="home_check_status">
                                                                        <option value="">Pending</option>
                                                                        <option value="Passed" <?php echo $app['home_check_status'] === 'Passed' ? 'selected' : ''; ?>>Passed</option>
                                                                        <option value="Failed" <?php echo $app['home_check_status'] === 'Failed' ? 'selected' : ''; ?>>Failed</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Notes</label>
                                                                    <textarea class="form-control" name="notes" rows="3"><?php echo htmlspecialchars($app['notes']); ?></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Update Application</button>
                                                            </div>
                                                        </form>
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

<?php include '../includes/footer.php'; ?>
