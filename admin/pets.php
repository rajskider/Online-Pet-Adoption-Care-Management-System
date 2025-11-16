<?php
require_once '../config/config.php';

checkAuth();
checkAdminAuth();

$page_title = 'Manage Pets - Admin';
$action = $_GET['action'] ?? 'list';
$pet_id = intval($_GET['id'] ?? 0);

$db = new Database();
$conn = $db->getConnection();

$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add' || $action === 'edit') {
        $name = sanitize($_POST['name'] ?? '');
        $species = sanitize($_POST['species'] ?? '');
        $breed = sanitize($_POST['breed'] ?? '');
        $age = intval($_POST['age'] ?? 0);
        $gender = sanitize($_POST['gender'] ?? '');
        $size = sanitize($_POST['size'] ?? '');
        $weight = floatval($_POST['weight'] ?? 0);
        $color = sanitize($_POST['color'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $health_status = sanitize($_POST['health_status'] ?? '');
        $behavior_notes = sanitize($_POST['behavior_notes'] ?? '');
        $special_needs = sanitize($_POST['special_needs'] ?? '');
        $adoption_fee = floatval($_POST['adoption_fee'] ?? 0);
        $shelter_id = intval($_POST['shelter_id'] ?? 0);
        $vaccinated = isset($_POST['vaccinated']) ? 1 : 0;
        $neutered = isset($_POST['neutered']) ? 1 : 0;
        $microchipped = isset($_POST['microchipped']) ? 1 : 0;
        $status = sanitize($_POST['status'] ?? 'Available');

        // Validation
        if (empty($name) || empty($species) || empty($breed) || $age <= 0 || empty($gender)) {
            $error = 'Please fill in all required fields';
        } else {
            try {
                if ($action === 'add') {
                    $stmt = $conn->prepare("INSERT INTO pets (name, species, breed, age, gender, size, weight, color, description, health_status, behavior_notes, special_needs, adoption_fee, shelter_id, vaccinated, neutered, microchipped, status, photos) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $species, $breed, $age, $gender, $size, $weight, $color, $description, $health_status, $behavior_notes, $special_needs, $adoption_fee, $shelter_id, $vaccinated, $neutered, $microchipped, $status, '["placeholder.jpg"]']);
                    $success = 'Pet added successfully!';
                } else {
                    $stmt = $conn->prepare("UPDATE pets SET name = ?, species = ?, breed = ?, age = ?, gender = ?, size = ?, weight = ?, color = ?, description = ?, health_status = ?, behavior_notes = ?, special_needs = ?, adoption_fee = ?, shelter_id = ?, vaccinated = ?, neutered = ?, microchipped = ?, status = ? WHERE id = ?");
                    $stmt->execute([$name, $species, $breed, $age, $gender, $size, $weight, $color, $description, $health_status, $behavior_notes, $special_needs, $adoption_fee, $shelter_id, $vaccinated, $neutered, $microchipped, $status, $pet_id]);
                    $success = 'Pet updated successfully!';
                }
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'delete' && $pet_id) {
        try {
            // First check if there are any adoption applications for this pet
            $stmt = $conn->prepare("SELECT COUNT(*) FROM adoption_applications WHERE pet_id = ?");
            $stmt->execute([$pet_id]);
            $application_count = $stmt->fetchColumn();
            
            if ($application_count > 0) {
                // Ask user what to do with applications
                $delete_applications = isset($_POST['delete_applications']) ? $_POST['delete_applications'] : '';
                
                if ($delete_applications === 'yes') {
                    // Delete applications first, then the pet
                    $conn->beginTransaction();
                    
                    $stmt = $conn->prepare("DELETE FROM adoption_applications WHERE pet_id = ?");
                    $stmt->execute([$pet_id]);
                    
                    $stmt = $conn->prepare("DELETE FROM pets WHERE id = ?");
                    $stmt->execute([$pet_id]);
                    
                    $conn->commit();
                    $success = 'Pet and related applications deleted successfully!';
                    $action = 'list';
                } else {
                    // Show confirmation form
                    $error = "This pet has {$application_count} adoption application(s). Please confirm if you want to delete the pet and all its applications.";
                    $show_delete_confirmation = true;
                }
            } else {
                // No applications, safe to delete
                $stmt = $conn->prepare("DELETE FROM pets WHERE id = ?");
                $stmt->execute([$pet_id]);
                $success = 'Pet deleted successfully!';
                $action = 'list';
            }
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollback();
            }
            $error = 'Error deleting pet: ' . $e->getMessage();
        }
    }
}

// Get pet data for editing
$pet = null;
if ($action === 'edit' && $pet_id) {
    $stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$pet) {
        $action = 'list';
        $error = 'Pet not found';
    }
}

// Get shelters for dropdown
$stmt = $conn->prepare("SELECT id, name FROM shelters ORDER BY name");
$stmt->execute();
$shelters = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get pets list
if ($action === 'list') {
    $search = $_GET['search'] ?? '';
    $status_filter = $_GET['status'] ?? '';
    $species_filter = $_GET['species'] ?? '';
    
    $where_conditions = [];
    $params = [];
    
    if ($search) {
        $where_conditions[] = "(p.name LIKE ? OR p.breed LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    if ($status_filter) {
        $where_conditions[] = "p.status = ?";
        $params[] = $status_filter;
    }
    
    if ($species_filter) {
        $where_conditions[] = "p.species = ?";
        $params[] = $species_filter;
    }
    
    $where_clause = empty($where_conditions) ? '' : 'WHERE ' . implode(' AND ', $where_conditions);
    
    $stmt = $conn->prepare("SELECT p.*, s.name as shelter_name FROM pets p 
                           LEFT JOIN shelters s ON p.shelter_id = s.id 
                           $where_clause 
                           ORDER BY p.created_at DESC");
    $stmt->execute($params);
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                <a class="nav-link active" href="<?php echo SITE_URL; ?>/admin/pets.php">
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

                <?php if (isset($show_delete_confirmation) && $show_delete_confirmation): ?>
                    <div class="alert alert-warning">
                        <h5><i class="bi bi-exclamation-triangle me-2"></i>Confirm Deletion</h5>
                        <p>This pet has adoption applications. Deleting the pet will also delete all related applications.</p>
                        <form method="POST" action="?action=delete&id=<?php echo $pet_id; ?>" class="d-inline">
                            <input type="hidden" name="delete_applications" value="yes">
                            <button type="submit" class="btn btn-danger me-2">
                                <i class="bi bi-trash me-1"></i>Yes, Delete Pet & Applications
                            </button>
                            <a href="?action=list" class="btn btn-secondary">
                                <i class="bi bi-x me-1"></i>Cancel
                            </a>
                        </form>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($action === 'list'): ?>
                    <!-- Pet List View -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-0">Manage Pets</h1>
                            <p class="text-muted">Add, edit, and manage pet listings</p>
                        </div>
                        <a href="?action=add" class="btn btn-primary">
                            <i class="bi bi-plus me-1"></i>Add New Pet
                        </a>
                    </div>

                    <!-- Filters -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <form method="GET" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="search" 
                                           value="<?php echo htmlspecialchars($search ?? ''); ?>" 
                                           placeholder="Search pets...">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="status">
                                        <option value="">All Status</option>
                                        <option value="Available" <?php echo ($status_filter ?? '') === 'Available' ? 'selected' : ''; ?>>Available</option>
                                        <option value="Adopted" <?php echo ($status_filter ?? '') === 'Adopted' ? 'selected' : ''; ?>>Adopted</option>
                                        <option value="Foster" <?php echo ($status_filter ?? '') === 'Foster' ? 'selected' : ''; ?>>Foster</option>
                                        <option value="Medical" <?php echo ($status_filter ?? '') === 'Medical' ? 'selected' : ''; ?>>Medical</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" name="species">
                                        <option value="">All Species</option>
                                        <option value="Dog" <?php echo ($species_filter ?? '') === 'Dog' ? 'selected' : ''; ?>>Dog</option>
                                        <option value="Cat" <?php echo ($species_filter ?? '') === 'Cat' ? 'selected' : ''; ?>>Cat</option>
                                        <option value="Bird" <?php echo ($species_filter ?? '') === 'Bird' ? 'selected' : ''; ?>>Bird</option>
                                        <option value="Rabbit" <?php echo ($species_filter ?? '') === 'Rabbit' ? 'selected' : ''; ?>>Rabbit</option>
                                        <option value="Other" <?php echo ($species_filter ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Pets Table -->
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <?php if (empty($pets)): ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-heart display-1 text-muted"></i>
                                    <h4>No pets found</h4>
                                    <p class="text-muted">Start by adding your first pet</p>
                                    <a href="?action=add" class="btn btn-primary">Add Pet</a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Photo</th>
                                                <th>Name</th>
                                                <th>Species/Breed</th>
                                                <th>Age</th>
                                                <th>Status</th>
                                                <th>Shelter</th>
                                                <th>Added</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pets as $pet_item): ?>
                                                <tr>
                                                    <td>
                                                        <div class="bg-primary rounded d-flex align-items-center justify-content-center" 
                                                             style="width: 50px; height: 50px;">
                                                            <i class="bi bi-<?php 
                                                                echo match($pet_item['species']) {
                                                                    'Dog' => 'heart-fill',
                                                                    'Cat' => 'heart',
                                                                    'Bird' => 'feather',
                                                                    'Rabbit' => 'heart-pulse',
                                                                    default => 'heart-fill'
                                                                };
                                                            ?> text-white"></i>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($pet_item['name']); ?></strong>
                                                        <br><small class="text-muted"><?php echo $pet_item['gender']; ?> • <?php echo $pet_item['size']; ?></small>
                                                    </td>
                                                    <td>
                                                        <?php echo htmlspecialchars($pet_item['species']); ?>
                                                        <br><small class="text-muted"><?php echo htmlspecialchars($pet_item['breed']); ?></small>
                                                    </td>
                                                    <td><?php echo $pet_item['age']; ?> years</td>
                                                    <td>
                                                        <span class="badge bg-<?php 
                                                            echo match($pet_item['status']) {
                                                                'Available' => 'success',
                                                                'Adopted' => 'info',
                                                                'Foster' => 'warning',
                                                                'Medical' => 'danger',
                                                                default => 'secondary'
                                                            };
                                                        ?>">
                                                            <?php echo $pet_item['status']; ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($pet_item['shelter_name'] ?? 'No Shelter'); ?></td>
                                                    <td><?php echo date('M j, Y', strtotime($pet_item['created_at'])); ?></td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="<?php echo SITE_URL; ?>/pet-detail.php?id=<?php echo $pet_item['id']; ?>" 
                                                               class="btn btn-outline-primary" target="_blank">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="?action=edit&id=<?php echo $pet_item['id']; ?>" 
                                                               class="btn btn-outline-secondary">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <button class="btn btn-outline-danger" 
                                                                    onclick="deletePet(<?php echo $pet_item['id']; ?>, '<?php echo htmlspecialchars($pet_item['name']); ?>')">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php elseif ($action === 'add' || $action === 'edit'): ?>
                    <!-- Add/Edit Pet Form -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-0"><?php echo $action === 'add' ? 'Add New Pet' : 'Edit Pet'; ?></h1>
                            <p class="text-muted">Fill in the pet information below</p>
                        </div>
                        <a href="?action=list" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to List
                        </a>
                    </div>

                    <form method="POST" class="row">
                        <div class="col-lg-8">
                            <!-- Basic Information -->
                            <div class="card shadow-sm mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Basic Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Pet Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" 
                                                   value="<?php echo htmlspecialchars($pet['name'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Species <span class="text-danger">*</span></label>
                                            <select class="form-select" name="species" required>
                                                <option value="">Select Species</option>
                                                <option value="Dog" <?php echo ($pet['species'] ?? '') === 'Dog' ? 'selected' : ''; ?>>Dog</option>
                                                <option value="Cat" <?php echo ($pet['species'] ?? '') === 'Cat' ? 'selected' : ''; ?>>Cat</option>
                                                <option value="Bird" <?php echo ($pet['species'] ?? '') === 'Bird' ? 'selected' : ''; ?>>Bird</option>
                                                <option value="Rabbit" <?php echo ($pet['species'] ?? '') === 'Rabbit' ? 'selected' : ''; ?>>Rabbit</option>
                                                <option value="Other" <?php echo ($pet['species'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Breed <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="breed" 
                                                   value="<?php echo htmlspecialchars($pet['breed'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Age (years) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="age" min="0" max="30"
                                                   value="<?php echo $pet['age'] ?? ''; ?>" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Gender <span class="text-danger">*</span></label>
                                            <select class="form-select" name="gender" required>
                                                <option value="">Select Gender</option>
                                                <option value="Male" <?php echo ($pet['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                                                <option value="Female" <?php echo ($pet['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Size</label>
                                            <select class="form-select" name="size">
                                                <option value="">Select Size</option>
                                                <option value="Small" <?php echo ($pet['size'] ?? '') === 'Small' ? 'selected' : ''; ?>>Small</option>
                                                <option value="Medium" <?php echo ($pet['size'] ?? '') === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                                <option value="Large" <?php echo ($pet['size'] ?? '') === 'Large' ? 'selected' : ''; ?>>Large</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Weight (kg)</label>
                                            <input type="number" class="form-control" name="weight" step="0.1" min="0"
                                                   value="<?php echo $pet['weight'] ?? ''; ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Color</label>
                                            <input type="text" class="form-control" name="color" 
                                                   value="<?php echo htmlspecialchars($pet['color'] ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Shelter</label>
                                            <select class="form-select" name="shelter_id">
                                                <option value="">Select Shelter</option>
                                                <?php foreach ($shelters as $shelter): ?>
                                                    <option value="<?php echo $shelter['id']; ?>" 
                                                            <?php echo ($pet['shelter_id'] ?? '') == $shelter['id'] ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($shelter['name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="card shadow-sm mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Description & Notes</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="4"
                                                  placeholder="Describe the pet's personality, likes, dislikes, etc."><?php echo htmlspecialchars($pet['description'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Health Status</label>
                                        <textarea class="form-control" name="health_status" rows="3"
                                                  placeholder="Current health condition, medical history, etc."><?php echo htmlspecialchars($pet['health_status'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Behavior Notes</label>
                                        <textarea class="form-control" name="behavior_notes" rows="3"
                                                  placeholder="Behavior with children, other pets, training level, etc."><?php echo htmlspecialchars($pet['behavior_notes'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Special Needs</label>
                                        <textarea class="form-control" name="special_needs" rows="2"
                                                  placeholder="Any special care requirements or medical needs"><?php echo htmlspecialchars($pet['special_needs'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Status & Health -->
                            <div class="card shadow-sm mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Status & Health</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="status">
                                            <option value="Available" <?php echo ($pet['status'] ?? 'Available') === 'Available' ? 'selected' : ''; ?>>Available</option>
                                            <option value="Adopted" <?php echo ($pet['status'] ?? '') === 'Adopted' ? 'selected' : ''; ?>>Adopted</option>
                                            <option value="Foster" <?php echo ($pet['status'] ?? '') === 'Foster' ? 'selected' : ''; ?>>Foster</option>
                                            <option value="Medical" <?php echo ($pet['status'] ?? '') === 'Medical' ? 'selected' : ''; ?>>Medical Care</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Health Checks</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="vaccinated" 
                                                   <?php echo ($pet['vaccinated'] ?? false) ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Vaccinated</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="neutered" 
                                                   <?php echo ($pet['neutered'] ?? false) ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Neutered/Spayed</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="microchipped" 
                                                   <?php echo ($pet['microchipped'] ?? false) ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Microchipped</label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Adoption Fee ($)</label>
                                        <input type="number" class="form-control" name="adoption_fee" step="0.01" min="0"
                                               value="<?php echo $pet['adoption_fee'] ?? '0'; ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save me-2"></i><?php echo $action === 'add' ? 'Add Pet' : 'Update Pet'; ?>
                                </button>
                                <a href="?action=list" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function deletePet(petId, petName) {
    if (confirm(`Are you sure you want to delete ${petName}? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `?action=delete&id=${petId}`;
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
