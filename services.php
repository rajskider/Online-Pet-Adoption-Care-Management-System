<?php
require_once 'config/config.php';

$page_title = 'Pet Care Services';

include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Pet Care Services</h1>
        <p class="lead text-muted">Comprehensive care for your beloved companions</p>
    </div>

    <!-- Services Grid -->
    <div class="row">
        <!-- Veterinary Care -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-heart-pulse text-white fs-2"></i>
                    </div>
                    <h4 class="card-title">Veterinary Care</h4>
                    <p class="card-text">Professional medical care including checkups, vaccinations, and emergency treatment.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Regular checkups</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Vaccinations</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Emergency care</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Surgery services</li>
                    </ul>
                    <?php if (isLoggedIn()): ?>
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="Veterinary Care">
                            Book Appointment
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-primary">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Grooming -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-scissors text-white fs-2"></i>
                    </div>
                    <h4 class="card-title">Pet Grooming</h4>
                    <p class="card-text">Professional grooming services to keep your pet looking and feeling their best.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Bath & brush</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Nail trimming</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Hair cutting</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Ear cleaning</li>
                    </ul>
                    <?php if (isLoggedIn()): ?>
                        <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="Pet Grooming">
                            Book Grooming
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-success">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Training -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-award text-white fs-2"></i>
                    </div>
                    <h4 class="card-title">Pet Training</h4>
                    <p class="card-text">Professional training programs to help your pet become a well-behaved family member.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Basic obedience</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>House training</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Behavioral issues</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Advanced tricks</li>
                    </ul>
                    <?php if (isLoggedIn()): ?>
                        <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="Pet Training">
                            Book Training
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-warning">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Boarding -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-house text-white fs-2"></i>
                    </div>
                    <h4 class="card-title">Pet Boarding</h4>
                    <p class="card-text">Safe and comfortable boarding services when you're away from home.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="bi bi-check-circle text-success me-2"></i>24/7 supervision</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Daily exercise</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Comfortable accommodations</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Special dietary needs</li>
                    </ul>
                    <?php if (isLoggedIn()): ?>
                        <a href="#" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="Pet Boarding">
                            Book Boarding
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-info">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Microchipping -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-cpu text-white fs-2"></i>
                    </div>
                    <h4 class="card-title">Microchipping</h4>
                    <p class="card-text">Permanent identification to help reunite you with your pet if they get lost.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Quick procedure</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Permanent ID</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Registration included</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Peace of mind</li>
                    </ul>
                    <?php if (isLoggedIn()): ?>
                        <a href="#" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="Microchipping">
                            Book Service
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-secondary">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Consultation -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-chat-dots text-white fs-2"></i>
                    </div>
                    <h4 class="card-title">Pet Consultation</h4>
                    <p class="card-text">Expert advice on pet care, behavior, nutrition, and health concerns.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Nutrition advice</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Behavior consultation</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Health concerns</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Care guidance</li>
                    </ul>
                    <?php if (isLoggedIn()): ?>
                        <a href="#" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="Pet Consultation">
                            Book Consultation
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-dark">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Emergency Contact -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="alert alert-danger">
                <h5><i class="bi bi-exclamation-triangle me-2"></i>Emergency Services</h5>
                <p class="mb-0">For pet emergencies outside business hours, please contact our 24/7 emergency hotline: <strong>(555) 911-PETS</strong></p>
            </div>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<?php if (isLoggedIn()): ?>
<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Book Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bookingForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Service Type</label>
                        <input type="text" class="form-control" id="serviceType" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pet Name</label>
                        <input type="text" class="form-control" name="pet_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preferred Date</label>
                        <input type="date" class="form-control" name="booking_date" required 
                               min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preferred Time</label>
                        <select class="form-select" name="booking_time" required>
                            <option value="">Select time</option>
                            <option value="09:00">9:00 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="14:00">2:00 PM</option>
                            <option value="15:00">3:00 PM</option>
                            <option value="16:00">4:00 PM</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Special Notes</label>
                        <textarea class="form-control" name="notes" rows="3" 
                                  placeholder="Any special requirements or notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Book Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Set service type in modal
document.querySelectorAll('[data-bs-target="#bookingModal"]').forEach(button => {
    button.addEventListener('click', function() {
        const serviceType = this.getAttribute('data-service');
        document.getElementById('serviceType').value = serviceType;
    });
});

// Handle booking form submission
<?php if (isLoggedIn()): ?>
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('service_type', document.getElementById('serviceType').value);
    formData.append('action', 'book_service');
    
    PetCare.showLoading(this.querySelector('button[type="submit"]'));
    
    // Simulate booking submission
    setTimeout(() => {
        PetCare.showNotification('Booking request submitted successfully! We will contact you to confirm.', 'success');
        bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
        this.reset();
        PetCare.hideLoading(this.querySelector('button[type="submit"]'));
    }, 2000);
});
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
