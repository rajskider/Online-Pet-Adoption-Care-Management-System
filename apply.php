<?php
require_once 'config/config.php';

checkAuth();

$pet_id = intval($_GET['pet_id'] ?? 0);

if (!$pet_id) {
    redirect('pets.php');
}

$db = new Database();
$conn = $db->getConnection();

// Get pet details
$stmt = $conn->prepare("SELECT p.*, s.name as shelter_name FROM pets p 
                       LEFT JOIN shelters s ON p.shelter_id = s.id 
                       WHERE p.id = ? AND p.status = 'Available'");
$stmt->execute([$pet_id]);
$pet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pet) {
    redirect('pets.php');
}

// Check if user has already applied
$stmt = $conn->prepare("SELECT id FROM adoption_applications WHERE user_id = ? AND pet_id = ?");
$stmt->execute([$_SESSION['user_id'], $pet_id]);
if ($stmt->fetch()) {
    redirect('applications.php');
}

$page_title = 'Adopt ' . $pet['name'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $application_data = [
        'housing_type' => sanitize($_POST['housing_type'] ?? ''),
        'housing_owned' => sanitize($_POST['housing_owned'] ?? ''),
        'yard_fenced' => sanitize($_POST['yard_fenced'] ?? ''),
        'household_members' => sanitize($_POST['household_members'] ?? ''),
        'children_ages' => sanitize($_POST['children_ages'] ?? ''),
        'other_pets' => sanitize($_POST['other_pets'] ?? ''),
        'pet_experience' => sanitize($_POST['pet_experience'] ?? ''),
        'daily_schedule' => sanitize($_POST['daily_schedule'] ?? ''),
        'exercise_plan' => sanitize($_POST['exercise_plan'] ?? ''),
        'veterinarian' => sanitize($_POST['veterinarian'] ?? ''),
        'emergency_contact' => sanitize($_POST['emergency_contact'] ?? ''),
        'why_adopt' => sanitize($_POST['why_adopt'] ?? ''),
        'additional_info' => sanitize($_POST['additional_info'] ?? '')
    ];
    
    // Validation
    $required_fields = ['housing_type', 'housing_owned', 'household_members', 'pet_experience', 'why_adopt'];
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (empty($application_data[$field])) {
            $missing_fields[] = str_replace('_', ' ', ucfirst($field));
        }
    }
    
    if (!empty($missing_fields)) {
        $error = 'Please fill in all required fields: ' . implode(', ', $missing_fields);
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO adoption_applications (user_id, pet_id, application_data, status) VALUES (?, ?, ?, 'Submitted')");
            $stmt->execute([$_SESSION['user_id'], $pet_id, json_encode($application_data)]);
            
            $success = 'Application submitted successfully! We will review your application and contact you soon.';
            
            // Redirect to applications page after 3 seconds
            header("refresh:3;url=" . SITE_URL . "/applications.php");
        } catch (PDOException $e) {
            $error = 'Error submitting application. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container my-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/pets">Browse Pets</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/pet-detail.php?id=<?php echo $pet_id; ?>"><?php echo htmlspecialchars($pet['name']); ?></a></li>
                    <li class="breadcrumb-item active">Adoption Application</li>
                </ol>
            </nav>
            
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                     style="width: 60px; height: 60px;">
                    <i class="bi bi-heart-fill text-white fs-5"></i>
                </div>
                <div>
                    <h1 class="h3 mb-0">Adoption Application for <?php echo htmlspecialchars($pet['name']); ?></h1>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($pet['breed']); ?> • <?php echo $pet['age']; ?> years old</p>
                </div>
            </div>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
            <div class="mt-2">
                <a href="<?php echo SITE_URL; ?>/applications.php" class="btn btn-success btn-sm">View My Applications</a>
            </div>
        </div>
    <?php else: ?>
        <form method="POST" id="adoptionForm">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Housing Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-house me-2"></i>Housing Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Type of Housing <span class="text-danger">*</span></label>
                                    <select class="form-select" name="housing_type" required>
                                        <option value="">Select housing type</option>
                                        <option value="House">House</option>
                                        <option value="Apartment">Apartment</option>
                                        <option value="Condo">Condo</option>
                                        <option value="Townhouse">Townhouse</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Do you own or rent? <span class="text-danger">*</span></label>
                                    <select class="form-select" name="housing_owned" required>
                                        <option value="">Select option</option>
                                        <option value="Own">Own</option>
                                        <option value="Rent">Rent</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Do you have a fenced yard?</label>
                                    <select class="form-select" name="yard_fenced">
                                        <option value="">Select option</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                        <option value="Partially">Partially</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Household Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-people me-2"></i>Household Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Number of people in household <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="household_members" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ages of children in household (if any)</label>
                                <input type="text" class="form-control" name="children_ages" 
                                       placeholder="e.g., 5, 8, 12 or 'None'">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Do you currently have other pets?</label>
                                <textarea class="form-control" name="other_pets" rows="3" 
                                          placeholder="Please describe any current pets, their ages, and how they get along with other animals"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Pet Experience -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-award me-2"></i>Pet Experience</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Describe your experience with pets <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="pet_experience" rows="4" required
                                          placeholder="Tell us about your previous experience with pets, including training, care, and any challenges you've faced"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Daily schedule and time available for pet care</label>
                                <textarea class="form-control" name="daily_schedule" rows="3"
                                          placeholder="Describe your typical daily schedule and how much time you can dedicate to pet care"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Exercise and activity plan for <?php echo htmlspecialchars($pet['name']); ?></label>
                                <textarea class="form-control" name="exercise_plan" rows="3"
                                          placeholder="How do you plan to provide exercise and mental stimulation?"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Veterinary Care -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-heart-pulse me-2"></i>Veterinary Care</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Current veterinarian (if any)</label>
                                <input type="text" class="form-control" name="veterinarian"
                                       placeholder="Veterinarian name and clinic">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Emergency contact</label>
                                <input type="text" class="form-control" name="emergency_contact"
                                       placeholder="Name and phone number of someone who can care for the pet in emergencies">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-chat-text me-2"></i>Additional Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Why do you want to adopt <?php echo htmlspecialchars($pet['name']); ?>? <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="why_adopt" rows="4" required
                                          placeholder="Tell us why you're interested in adopting this specific pet and what you hope to provide"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Additional information</label>
                                <textarea class="form-control" name="additional_info" rows="3"
                                          placeholder="Anything else you'd like us to know about you or your application"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Pet Summary -->
                    <div class="card shadow-sm mb-4 position-sticky" style="top: 20px;">
                        <div class="card-header">
                            <h6 class="mb-0">Application Summary</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto" 
                                     style="max-height: 200px; height: 150px; width: 200px;">
                                    <i class="bi bi-heart-fill text-primary" style="font-size: 3rem;"></i>
                                </div>
                            </div>
                            <h6 class="text-center"><?php echo htmlspecialchars($pet['name']); ?></h6>
                            <div class="small text-muted mb-3">
                                <div><strong>Species:</strong> <?php echo htmlspecialchars($pet['species']); ?></div>
                                <div><strong>Breed:</strong> <?php echo htmlspecialchars($pet['breed']); ?></div>
                                <div><strong>Age:</strong> <?php echo $pet['age']; ?> years</div>
                                <div><strong>Gender:</strong> <?php echo $pet['gender']; ?></div>
                                <div><strong>Size:</strong> <?php echo $pet['size']; ?></div>
                                <div><strong>Shelter:</strong> <?php echo htmlspecialchars($pet['shelter_name']); ?></div>
                            </div>
                            
                            <?php if ($pet['adoption_fee'] > 0): ?>
                                <div class="alert alert-info small">
                                    <strong>Adoption Fee:</strong> $<?php echo number_format($pet['adoption_fee'], 2); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Application Tips -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Application Tips</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled small">
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Be honest and detailed in your responses</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Explain your experience with pets</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Describe your living situation clearly</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Show your commitment to pet care</li>
                                <li class="mb-0"><i class="bi bi-check-circle text-success me-2"></i>Include emergency contact information</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send me-2"></i>Submit Application
                        </button>
                        <a href="<?php echo SITE_URL; ?>/pet-detail.php?id=<?php echo $pet_id; ?>" 
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to Pet Details
                        </a>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
// Form validation and enhancement
document.getElementById('adoptionForm')?.addEventListener('submit', function(e) {
    if (!PetCare.validateForm('adoptionForm')) {
        e.preventDefault();
        return;
    }
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    PetCare.showLoading(submitBtn);
});

// Auto-save form data to localStorage
const form = document.getElementById('adoptionForm');
if (form) {
    const formInputs = form.querySelectorAll('input, select, textarea');
    
    // Load saved data
    formInputs.forEach(input => {
        const savedValue = localStorage.getItem(`adoption_form_${input.name}`);
        if (savedValue && !input.value) {
            input.value = savedValue;
        }
    });
    
    // Save data on change
    formInputs.forEach(input => {
        input.addEventListener('change', function() {
            localStorage.setItem(`adoption_form_${this.name}`, this.value);
        });
    });
    
    // Clear saved data on successful submission
    form.addEventListener('submit', function() {
        setTimeout(() => {
            formInputs.forEach(input => {
                localStorage.removeItem(`adoption_form_${input.name}`);
            });
        }, 1000);
    });
}

// Character counters for textareas
document.querySelectorAll('textarea').forEach(textarea => {
    const maxLength = 1000; // Set a reasonable max length
    textarea.setAttribute('maxlength', maxLength);
    
    const counter = document.createElement('small');
    counter.className = 'text-muted';
    textarea.parentNode.appendChild(counter);
    
    function updateCounter() {
        const remaining = maxLength - textarea.value.length;
        counter.textContent = `${remaining} characters remaining`;
        counter.className = remaining < 50 ? 'text-danger' : 'text-muted';
    }
    
    textarea.addEventListener('input', updateCounter);
    updateCounter();
});
</script>

<?php include 'includes/footer.php'; ?>
