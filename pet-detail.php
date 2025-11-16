<?php
require_once 'config/config.php';

$pet_id = intval($_GET['id'] ?? 0);

if (!$pet_id) {
    redirect('pets.php');
}

$db = new Database();
$conn = $db->getConnection();

// Get pet details
$stmt = $conn->prepare("SELECT p.*, s.name as shelter_name, s.location as shelter_location, 
                               s.phone as shelter_phone, s.email as shelter_email, s.address as shelter_address
                        FROM pets p 
                        LEFT JOIN shelters s ON p.shelter_id = s.id 
                        WHERE p.id = ?");
$stmt->execute([$pet_id]);
$pet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pet) {
    redirect('pets.php');
}

$page_title = $pet['name'] . ' - Pet Details';

// Get related pets (same species, different pet)
$stmt = $conn->prepare("SELECT p.*, s.name as shelter_name FROM pets p 
                       LEFT JOIN shelters s ON p.shelter_id = s.id 
                       WHERE p.species = ? AND p.id != ? AND p.status = 'Available' 
                       ORDER BY RAND() LIMIT 3");
$stmt->execute([$pet['species'], $pet_id]);
$related_pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if user has already applied for this pet
$has_applied = false;
if (isLoggedIn()) {
    $stmt = $conn->prepare("SELECT id FROM adoption_applications WHERE user_id = ? AND pet_id = ?");
    $stmt->execute([$_SESSION['user_id'], $pet_id]);
    $has_applied = $stmt->fetch() !== false;
}

// Get medical records
$stmt = $conn->prepare("SELECT * FROM medical_records WHERE pet_id = ? ORDER BY treatment_date DESC");
$stmt->execute([$pet_id]);
$medical_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="container my-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/pets">Browse Pets</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($pet['name']); ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Pet Images -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <?php 
                    $photos = json_decode($pet['photos'], true) ?: ['placeholder.jpg'];
                    ?>
                    
                    <!-- Main Display -->
                    <div class="position-relative bg-light d-flex align-items-center justify-content-center rounded-top" style="height: 400px;">
                        <div class="text-center">
                            <i class="bi bi-<?php 
                                echo match($pet['species']) {
                                    'Dog' => 'heart-fill',
                                    'Cat' => 'heart',
                                    'Bird' => 'feather',
                                    'Rabbit' => 'heart-pulse',
                                    default => 'heart-fill'
                                };
                            ?> text-primary" style="font-size: 6rem;"></i>
                            <h3 class="mt-3 text-primary"><?php echo htmlspecialchars($pet['name']); ?></h3>
                        </div>
                        
                        <!-- Status Badge -->
                        <span class="position-absolute top-0 end-0 m-3 badge bg-<?php echo $pet['status'] === 'Available' ? 'success' : 'secondary'; ?> fs-6">
                            <?php echo ucfirst($pet['status']); ?>
                        </span>
                        
                        <!-- Health Badges -->
                        <div class="position-absolute top-0 start-0 m-3">
                            <?php if ($pet['vaccinated']): ?>
                                <span class="badge bg-success me-1 mb-1" title="Vaccinated">
                                    <i class="bi bi-shield-check me-1"></i>Vaccinated
                                </span>
                            <?php endif; ?>
                            <?php if ($pet['neutered']): ?>
                                <span class="badge bg-info me-1 mb-1" title="Neutered/Spayed">
                                    <i class="bi bi-check-circle me-1"></i>Neutered
                                </span>
                            <?php endif; ?>
                            <?php if ($pet['microchipped']): ?>
                                <span class="badge bg-warning me-1 mb-1" title="Microchipped">
                                    <i class="bi bi-cpu me-1"></i>Microchipped
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Pet Info Summary -->
                    <div class="p-3 bg-light">
                        <div class="row text-center">
                            <div class="col-3">
                                <div class="small">
                                    <i class="bi bi-calendar text-primary"></i>
                                    <div class="fw-bold"><?php echo $pet['age']; ?></div>
                                    <div class="text-muted">Years</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="small">
                                    <i class="bi bi-gender-<?php echo strtolower($pet['gender']); ?> text-primary"></i>
                                    <div class="fw-bold"><?php echo $pet['gender']; ?></div>
                                    <div class="text-muted">Gender</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="small">
                                    <i class="bi bi-arrows-fullscreen text-primary"></i>
                                    <div class="fw-bold"><?php echo $pet['size']; ?></div>
                                    <div class="text-muted">Size</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="small">
                                    <i class="bi bi-house text-primary"></i>
                                    <div class="fw-bold"><?php echo htmlspecialchars($pet['breed']); ?></div>
                                    <div class="text-muted">Breed</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pet Information -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h1 class="card-title h2 mb-0"><?php echo htmlspecialchars($pet['name']); ?></h1>
                        <?php if (isLoggedIn()): ?>
                            <button class="btn btn-outline-primary" onclick="toggleFavorite(<?php echo $pet['id']; ?>, this)">
                                <i class="bi bi-heart"></i>
                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Basic Info -->
                    <div class="row mb-4">
                        <div class="col-6 mb-3">
                            <strong>Species:</strong><br>
                            <span class="text-muted"><?php echo htmlspecialchars($pet['species']); ?></span>
                        </div>
                        <div class="col-6 mb-3">
                            <strong>Breed:</strong><br>
                            <span class="text-muted"><?php echo htmlspecialchars($pet['breed']); ?></span>
                        </div>
                        <div class="col-6 mb-3">
                            <strong>Age:</strong><br>
                            <span class="text-muted"><?php echo $pet['age']; ?> years old</span>
                        </div>
                        <div class="col-6 mb-3">
                            <strong>Gender:</strong><br>
                            <span class="text-muted"><?php echo $pet['gender']; ?></span>
                        </div>
                        <div class="col-6 mb-3">
                            <strong>Size:</strong><br>
                            <span class="text-muted"><?php echo $pet['size']; ?></span>
                        </div>
                        <?php if ($pet['weight']): ?>
                            <div class="col-6 mb-3">
                                <strong>Weight:</strong><br>
                                <span class="text-muted"><?php echo $pet['weight']; ?> kg</span>
                            </div>
                        <?php endif; ?>
                        <?php if ($pet['color']): ?>
                            <div class="col-6 mb-3">
                                <strong>Color:</strong><br>
                                <span class="text-muted"><?php echo htmlspecialchars($pet['color']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Adoption Fee -->
                    <?php if ($pet['adoption_fee'] > 0): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Adoption Fee: $<?php echo number_format($pet['adoption_fee'], 2); ?></strong>
                        </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <?php if ($pet['status'] === 'Available'): ?>
                            <?php if (isLoggedIn()): ?>
                                <?php if ($has_applied): ?>
                                    <div class="alert alert-success">
                                        <i class="bi bi-check-circle me-2"></i>
                                        You have already applied for this pet. 
                                        <a href="<?php echo SITE_URL; ?>/applications.php" class="alert-link">View your applications</a>
                                    </div>
                                <?php else: ?>
                                    <a href="<?php echo SITE_URL; ?>/apply.php?pet_id=<?php echo $pet['id']; ?>" 
                                       class="btn btn-primary btn-lg">
                                        <i class="bi bi-heart-fill me-2"></i>Adopt <?php echo htmlspecialchars($pet['name']); ?>
                                    </a>
                                <?php endif; ?>
                                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#inquireModal">
                                    <i class="bi bi-chat-dots me-2"></i>Send Inquiry
                                </button>
                            <?php else: ?>
                                <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login to Adopt
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                This pet is no longer available for adoption.
                            </div>
                        <?php endif; ?>
                        
                        <button class="btn btn-outline-secondary" onclick="sharePet()">
                            <i class="bi bi-share me-2"></i>Share This Pet
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Information Tabs -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description">
                                <i class="bi bi-file-text me-2"></i>Description
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#health">
                                <i class="bi bi-heart-pulse me-2"></i>Health Info
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#behavior">
                                <i class="bi bi-emoji-smile me-2"></i>Behavior
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#shelter">
                                <i class="bi bi-house me-2"></i>Shelter Info
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Description Tab -->
                        <div class="tab-pane fade show active" id="description">
                            <h5>About <?php echo htmlspecialchars($pet['name']); ?></h5>
                            <p class="lead"><?php echo nl2br(htmlspecialchars($pet['description'])); ?></p>
                            
                            <?php if ($pet['special_needs']): ?>
                                <div class="alert alert-warning">
                                    <h6><i class="bi bi-exclamation-triangle me-2"></i>Special Needs</h6>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($pet['special_needs'])); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Health Tab -->
                        <div class="tab-pane fade" id="health">
                            <h5>Health Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Vaccinated</span>
                                            <span class="badge bg-<?php echo $pet['vaccinated'] ? 'success' : 'secondary'; ?>">
                                                <?php echo $pet['vaccinated'] ? 'Yes' : 'No'; ?>
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Neutered/Spayed</span>
                                            <span class="badge bg-<?php echo $pet['neutered'] ? 'success' : 'secondary'; ?>">
                                                <?php echo $pet['neutered'] ? 'Yes' : 'No'; ?>
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Microchipped</span>
                                            <span class="badge bg-<?php echo $pet['microchipped'] ? 'success' : 'secondary'; ?>">
                                                <?php echo $pet['microchipped'] ? 'Yes' : 'No'; ?>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <?php if ($pet['health_status']): ?>
                                        <h6>Health Status</h6>
                                        <p><?php echo nl2br(htmlspecialchars($pet['health_status'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Medical Records -->
                            <?php if (!empty($medical_records)): ?>
                                <h6 class="mt-4">Medical Records</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Treatment</th>
                                                <th>Vet</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($medical_records as $record): ?>
                                                <tr>
                                                    <td><?php echo date('M j, Y', strtotime($record['treatment_date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($record['title']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['vet_name']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Behavior Tab -->
                        <div class="tab-pane fade" id="behavior">
                            <h5>Behavior & Personality</h5>
                            <?php if ($pet['behavior_notes']): ?>
                                <p><?php echo nl2br(htmlspecialchars($pet['behavior_notes'])); ?></p>
                            <?php else: ?>
                                <p class="text-muted">No specific behavior notes available. Contact the shelter for more information.</p>
                            <?php endif; ?>
                        </div>

                        <!-- Shelter Tab -->
                        <div class="tab-pane fade" id="shelter">
                            <h5>Shelter Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><?php echo htmlspecialchars($pet['shelter_name']); ?></h6>
                                    <?php if ($pet['shelter_address']): ?>
                                        <p><i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($pet['shelter_address']); ?></p>
                                    <?php endif; ?>
                                    <?php if ($pet['shelter_phone']): ?>
                                        <p><i class="bi bi-telephone me-2"></i><?php echo htmlspecialchars($pet['shelter_phone']); ?></p>
                                    <?php endif; ?>
                                    <?php if ($pet['shelter_email']): ?>
                                        <p><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($pet['shelter_email']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-grid gap-2">
                                        <?php if ($pet['shelter_phone']): ?>
                                            <a href="tel:<?php echo $pet['shelter_phone']; ?>" class="btn btn-outline-primary">
                                                <i class="bi bi-telephone me-2"></i>Call Shelter
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($pet['shelter_email']): ?>
                                            <a href="mailto:<?php echo $pet['shelter_email']; ?>" class="btn btn-outline-primary">
                                                <i class="bi bi-envelope me-2"></i>Email Shelter
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Pets -->
    <?php if (!empty($related_pets)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Similar Pets</h3>
                <div class="row">
                    <?php foreach ($related_pets as $related_pet): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="pet-card card h-100">
                                <div class="position-relative bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <div class="text-center">
                                        <i class="bi bi-<?php 
                                            echo match($related_pet['species']) {
                                                'Dog' => 'heart-fill',
                                                'Cat' => 'heart',
                                                'Bird' => 'feather',
                                                'Rabbit' => 'heart-pulse',
                                                default => 'heart-fill'
                                            };
                                        ?> text-primary" style="font-size: 2.5rem;"></i>
                                    </div>
                                    <span class="pet-badge"><?php echo ucfirst($related_pet['status']); ?></span>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($related_pet['name']); ?></h5>
                                    <p class="text-muted mb-2">
                                        <?php echo htmlspecialchars($related_pet['breed']); ?> • <?php echo $related_pet['age']; ?> years old
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($related_pet['shelter_name']); ?>
                                        </small>
                                        <a href="<?php echo SITE_URL; ?>/pet-detail.php?id=<?php echo $related_pet['id']; ?>" 
                                           class="btn btn-primary btn-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Inquiry Modal -->
<?php if (isLoggedIn()): ?>
<div class="modal fade" id="inquireModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Inquiry about <?php echo htmlspecialchars($pet['name']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="inquiryForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Your Message</label>
                        <textarea class="form-control" rows="4" name="message" required 
                                  placeholder="Ask any questions about <?php echo htmlspecialchars($pet['name']); ?>..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Inquiry</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Image gallery functionality
function changeMainImage(src, thumbnail) {
    document.getElementById('mainImage').src = src;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail-img').forEach(img => img.classList.remove('active'));
    thumbnail.classList.add('active');
}

// Share functionality
function sharePet() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo htmlspecialchars($pet['name']); ?> - Available for Adoption',
            text: 'Check out this adorable <?php echo strtolower($pet['species']); ?> looking for a forever home!',
            url: window.location.href
        });
    } else {
        // Fallback - copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            PetCare.showNotification('Link copied to clipboard!', 'success');
        });
    }
}

// Inquiry form submission
<?php if (isLoggedIn()): ?>
document.getElementById('inquiryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('pet_id', <?php echo $pet_id; ?>);
    formData.append('action', 'send_inquiry');
    
    PetCare.showLoading(this.querySelector('button[type="submit"]'));
    
    fetch('<?php echo SITE_URL; ?>/api/messages.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            PetCare.showNotification('Inquiry sent successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('inquireModal')).hide();
            this.reset();
        } else {
            PetCare.showNotification(data.message || 'Error sending inquiry', 'danger');
        }
    })
    .catch(error => {
        PetCare.showNotification('Error sending inquiry', 'danger');
    })
    .finally(() => {
        PetCare.hideLoading(this.querySelector('button[type="submit"]'));
    });
});
<?php endif; ?>

// Add CSS for active thumbnail
document.head.insertAdjacentHTML('beforeend', `
    <style>
        .thumbnail-img {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .thumbnail-img:hover,
        .thumbnail-img.active {
            border-color: var(--bs-primary);
            transform: scale(1.05);
        }
    </style>
`);
</script>

<?php include 'includes/footer.php'; ?>
