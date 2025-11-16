<?php
require_once 'config/config.php';

$page_title = 'Donate - Support Pet Care';

include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Support Our Mission</h1>
        <p class="lead text-muted">Your donation helps us save more lives and find loving homes for pets in need</p>
    </div>

    <div class="row">
        <!-- Donation Form -->
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">Make a Donation</h3>
                    
                    <!-- Donation Amounts -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold">Select Amount</label>
                            <div class="row g-2">
                                <div class="col-6 col-md-3">
                                    <button class="btn btn-outline-primary w-100 donation-amount" data-amount="25">$25</button>
                                </div>
                                <div class="col-6 col-md-3">
                                    <button class="btn btn-outline-primary w-100 donation-amount" data-amount="50">$50</button>
                                </div>
                                <div class="col-6 col-md-3">
                                    <button class="btn btn-outline-primary w-100 donation-amount" data-amount="100">$100</button>
                                </div>
                                <div class="col-6 col-md-3">
                                    <button class="btn btn-outline-primary w-100 donation-amount" data-amount="250">$250</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form id="donationForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Custom Amount ($)</label>
                                <input type="number" class="form-control" id="customAmount" min="1" step="0.01" placeholder="Enter amount">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Donation Type</label>
                                <select class="form-select" required>
                                    <option value="one-time">One-time Donation</option>
                                    <option value="monthly">Monthly Recurring</option>
                                    <option value="annual">Annual Recurring</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message (Optional)</label>
                            <textarea class="form-control" rows="3" placeholder="Leave a message of support..."></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="anonymous">
                                <label class="form-check-label" for="anonymous">
                                    Make this donation anonymous
                                </label>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-heart-fill me-2"></i>Donate Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Impact Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="text-center mb-4">Your Impact</h3>
            <div class="row">
                <div class="col-md-4 mb-4 text-center">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-heart-fill text-white fs-2"></i>
                    </div>
                    <h5>$25 Donation</h5>
                    <p class="text-muted">Provides food for a pet for one week</p>
                </div>
                <div class="col-md-4 mb-4 text-center">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-check text-white fs-2"></i>
                    </div>
                    <h5>$50 Donation</h5>
                    <p class="text-muted">Covers basic veterinary checkup and vaccinations</p>
                </div>
                <div class="col-md-4 mb-4 text-center">
                    <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-house-heart text-white fs-2"></i>
                    </div>
                    <h5>$100 Donation</h5>
                    <p class="text-muted">Helps with spay/neuter surgery for one pet</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Donation amount selection
document.querySelectorAll('.donation-amount').forEach(button => {
    button.addEventListener('click', function() {
        // Remove active class from all buttons
        document.querySelectorAll('.donation-amount').forEach(btn => {
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-outline-primary');
        });
        
        // Add active class to clicked button
        this.classList.remove('btn-outline-primary');
        this.classList.add('btn-primary');
        
        // Set custom amount
        document.getElementById('customAmount').value = this.dataset.amount;
    });
});

// Form submission
document.getElementById('donationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const amount = document.getElementById('customAmount').value;
    if (!amount || amount <= 0) {
        PetCare.showNotification('Please select or enter a donation amount', 'warning');
        return;
    }
    
    // In a real application, this would integrate with a payment processor
    PetCare.showNotification('Thank you for your donation! Redirecting to payment...', 'success');
    
    // Simulate redirect to payment processor
    setTimeout(() => {
        alert('This would redirect to a secure payment processor like Stripe or PayPal');
    }, 2000);
});
</script>

<?php include 'includes/footer.php'; ?>
