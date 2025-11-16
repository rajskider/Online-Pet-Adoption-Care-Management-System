<?php
require_once '../config/config.php';

checkAuth();
checkAdminAuth();

$page_title = 'Manage Shelters - Admin';
$action = $_GET['action'] ?? 'list';
$shelter_id = intval($_GET['id'] ?? 0);

$db = new Database();
$conn = $db->getConnection();

$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add' || $action === 'edit') {
        $name = sanitize($_POST['name'] ?? '');
        $location = sanitize($_POST['location'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $capacity = intval($_POST['capacity'] ?? 0);
        $contact_person = sanitize($_POST['contact_person'] ?? '');

        // Validation
        if (empty($name) || empty($location) || empty($address)) {
            $error = 'Please fill in all required fields';
        } else {
            try {
                if ($action === 'add') {
                    $stmt = $conn->prepare("INSERT INTO shelters (name, location, address, phone, email, capacity, contact_person) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $location, $address, $phone, $email, $capacity, $contact_person]);
                    $success = 'Shelter added successfully!';
                } else {
                    $stmt = $conn->prepare("UPDATE shelters SET name = ?, location = ?, address = ?, phone = ?, email = ?, capacity = ?, contact_person = ? WHERE id = ?");
                    $stmt->execute([$name, $location, $address, $phone, $email, $capacity, $contact_person, $shelter_id]);
                    $success = 'Shelter updated successfully!';
                }
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'delete' && $shelter_id) {
        try {
            // Check if shelter has pets
            $stmt = $conn->prepare("SELECT COUNT(*) FROM pets WHERE shelter_id = ?");
            $stmt->execute([$shelter_id]);
            $pet_count = $stmt->fetchColumn();
            
            if ($pet_count > 0) {
                $error = 'Cannot delete shelter with existing pets. Please reassign pets first.';
            } else {
                $stmt = $conn->prepare("DELETE FROM shelters WHERE id = ?");
                $stmt->execute([$shelter_id]);
                $success = 'Shelter deleted successfully!';
                $action = 'list';
            }
        } catch (PDOException $e) {
            $error = 'Error deleting shelter: ' . $e->getMessage();
        }
    }
}

// Get shelter data for editing
$shelter = null;
if ($action === 'edit' && $shelter_id) {
    $stmt = $conn->prepare("SELECT * FROM shelters WHERE id = ?");
    $stmt->execute([$shelter_id]);
    $shelter = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$shelter) {
        $action = 'list';
        $error = 'Shelter not found';
    }
}

// Get shelters list with statistics
if ($action === 'list') {
    $search = $_GET['search'] ?? '';
    
    $where_conditions = [];
    $params = [];
    
    if ($search) {
        $where_conditions[] = "(s.name LIKE ? OR s.location LIKE ? OR s.contact_person LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $where_clause = empty($where_conditions) ? '' : 'WHERE ' . implode(' AND ', $where_conditions);
    
    $stmt = $conn->prepare("SELECT s.*, 
                                   COUNT(p.id) as pet_count,
                                   SUM(CASE WHEN p.status = 'Available' THEN 1 ELSE 0 END) as available_pets,
                                   SUM(CASE WHEN p.status = 'Adopted' THEN 1 ELSE 0 END) as adopted_pets
                            FROM shelters s 
                            LEFT JOIN pets p ON s.id = p.shelter_id 
                            $where_clause 
                            GROUP BY s.id 
                            ORDER BY s.created_at DESC");
    $stmt->execute($params);
    $shelters = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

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
                <a class="nav-link active" href="<?php echo SITE_URL; ?>/admin/shelters.php">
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

                <?php if ($action === 'list'): ?>
                    <!-- Shelter List View -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-0">Manage Shelters</h1>
                            <p class="text-muted">Add and manage partner shelters</p>
                        </div>
                        <a href="?action=add" class="btn btn-primary">
                            <i class="bi bi-plus me-1"></i>Add New Shelter
                        </a>
                    </div>

                    <!-- Search -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <form method="GET" class="row g-3">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="search" 
                                           value="<?php echo htmlspecialchars($search ?? ''); ?>" 
                                           placeholder="Search shelters by name, location, or contact person...">
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-outline-primary w-100">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Shelters Grid -->
                    <?php if (empty($shelters)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-house display-1 text-muted"></i>
                            <h4>No shelters found</h4>
                            <p class="text-muted">Start by adding your first partner shelter</p>
                            <a href="?action=add" class="btn btn-primary">Add Shelter</a>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($shelters as $shelter_item): ?>
                                <div class="col-lg-6 col-xl-4 mb-4">
                                    <div class="card shadow-sm h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-house-fill text-white fs-4"></i>
                                                </div>
                                                <div class="dropdown">
                                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                            data-bs-toggle="dropdown">
                                                        <i class="bi bi-three-dots"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="?action=edit&id=<?php echo $shelter_item['id']; ?>">
                                                            <i class="bi bi-pencil me-2"></i>Edit
                                                        </a></li>
                                                        <li><a class="dropdown-item text-danger" href="#" 
                                                               onclick="deleteShelter(<?php echo $shelter_item['id']; ?>, '<?php echo htmlspecialchars($shelter_item['name']); ?>')">
                                                            <i class="bi bi-trash me-2"></i>Delete
                                                        </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            
                                            <h5 class="card-title"><?php echo htmlspecialchars($shelter_item['name']); ?></h5>
                                            <p class="text-muted mb-2">
                                                <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($shelter_item['location']); ?>
                                            </p>
                                            <p class="card-text small"><?php echo htmlspecialchars($shelter_item['address']); ?></p>
                                            
                                            <!-- Contact Info -->
                                            <div class="mb-3">
                                                <?php if ($shelter_item['phone']): ?>
                                                    <div class="small text-muted">
                                                        <i class="bi bi-telephone me-1"></i><?php echo htmlspecialchars($shelter_item['phone']); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($shelter_item['email']): ?>
                                                    <div class="small text-muted">
                                                        <i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($shelter_item['email']); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($shelter_item['contact_person']): ?>
                                                    <div class="small text-muted">
                                                        <i class="bi bi-person me-1"></i><?php echo htmlspecialchars($shelter_item['contact_person']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <!-- Statistics -->
                                            <div class="row text-center">
                                                <div class="col-4">
                                                    <div class="small">
                                                        <div class="fw-bold text-primary"><?php echo $shelter_item['pet_count']; ?></div>
                                                        <div class="text-muted">Total Pets</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="small">
                                                        <div class="fw-bold text-success"><?php echo $shelter_item['available_pets']; ?></div>
                                                        <div class="text-muted">Available</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="small">
                                                        <div class="fw-bold text-info"><?php echo $shelter_item['adopted_pets']; ?></div>
                                                        <div class="text-muted">Adopted</div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <?php if ($shelter_item['capacity'] > 0): ?>
                                                <div class="mt-3">
                                                    <small class="text-muted">Capacity: <?php echo $shelter_item['capacity']; ?> pets</small>
                                                    <div class="progress mt-1" style="height: 4px;">
                                                        <?php 
                                                        $occupancy = $shelter_item['capacity'] > 0 ? ($shelter_item['available_pets'] / $shelter_item['capacity']) * 100 : 0;
                                                        $occupancy = min(100, $occupancy);
                                                        ?>
                                                        <div class="progress-bar" style="width: <?php echo $occupancy; ?>%"></div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <div class="d-flex gap-2">
                                                <a href="<?php echo SITE_URL; ?>/admin/pets.php?shelter_id=<?php echo $shelter_item['id']; ?>" 
                                                   class="btn btn-outline-primary btn-sm flex-fill">
                                                    <i class="bi bi-heart me-1"></i>View Pets
                                                </a>
                                                <a href="?action=edit&id=<?php echo $shelter_item['id']; ?>" 
                                                   class="btn btn-outline-secondary btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php elseif ($action === 'add' || $action === 'edit'): ?>
                    <!-- Add/Edit Shelter Form -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-0"><?php echo $action === 'add' ? 'Add New Shelter' : 'Edit Shelter'; ?></h1>
                            <p class="text-muted">Fill in the shelter information below</p>
                        </div>
                        <a href="?action=list" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to List
                        </a>
                    </div>

                    <div class="row">
                        <div class="col-lg-8">
                            <form method="POST">
                                <div class="card shadow-sm">
                                    <div class="card-header">
                                        <h5 class="mb-0">Shelter Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Shelter Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="name" 
                                                       value="<?php echo htmlspecialchars($shelter['name'] ?? ''); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Location <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="location" 
                                                       value="<?php echo htmlspecialchars($shelter['location'] ?? ''); ?>" 
                                                       placeholder="City, State" required>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Full Address <span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="address" rows="3" required
                                                          placeholder="Complete address including street, city, state, zip"><?php echo htmlspecialchars($shelter['address'] ?? ''); ?></textarea>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input type="tel" class="form-control" name="phone" 
                                                       value="<?php echo htmlspecialchars($shelter['phone'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" class="form-control" name="email" 
                                                       value="<?php echo htmlspecialchars($shelter['email'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Capacity (Number of Pets)</label>
                                                <input type="number" class="form-control" name="capacity" min="0"
                                                       value="<?php echo $shelter['capacity'] ?? ''; ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Contact Person</label>
                                                <input type="text" class="form-control" name="contact_person" 
                                                       value="<?php echo htmlspecialchars($shelter['contact_person'] ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-save me-2"></i><?php echo $action === 'add' ? 'Add Shelter' : 'Update Shelter'; ?>
                                            </button>
                                            <a href="?action=list" class="btn btn-outline-secondary">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="card shadow-sm">
                                <div class="card-header">
                                    <h6 class="mb-0">Tips</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled small">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Provide complete contact information</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Include accurate capacity numbers</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Use clear, descriptive shelter names</li>
                                        <li class="mb-0"><i class="bi bi-check-circle text-success me-2"></i>Verify all contact details</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function deleteShelter(shelterId, shelterName) {
    if (confirm(`Are you sure you want to delete "${shelterName}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `?action=delete&id=${shelterId}`;
        document.body.appendChild(form);
        form.submit();
    }
}

// Form validation
document.querySelector('form')?.addEventListener('submit', function(e) {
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
</script>

<?php include '../includes/footer.php'; ?>
