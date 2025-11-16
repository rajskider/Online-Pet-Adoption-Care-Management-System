<?php
require_once 'config/config.php';

checkAuth();

$page_title = 'My Bookings';

$db = new Database();
$conn = $db->getConnection();

$error = '';
$success = '';

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = intval($_POST['booking_id']);
    
    try {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
        $stmt->execute([$booking_id, $_SESSION['user_id']]);
        $success = 'Booking cancelled successfully!';
    } catch (PDOException $e) {
        $error = 'Error cancelling booking. Please try again.';
    }
}

// Get user's bookings
$stmt = $conn->prepare("SELECT b.*, p.name as pet_name, p.species, p.breed 
                        FROM bookings b
                        LEFT JOIN pets p ON b.pet_id = p.id
                        WHERE b.user_id = ?
                        ORDER BY b.booking_date DESC, b.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="container my-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">My Bookings</h1>
            <p class="text-muted">Manage your service appointments and bookings</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
        <!-- No Bookings -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-muted mb-3"></i>
                    <h4>No Bookings Yet</h4>
                    <p class="text-muted mb-4">You haven't made any service bookings yet.</p>
                    <a href="<?php echo SITE_URL; ?>/services.php" class="btn btn-primary">
                        <i class="bi bi-calendar-plus me-2"></i>Book a Service
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Bookings List -->
        <div class="row">
            <?php foreach ($bookings as $booking): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <!-- Booking Header -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="bi bi-<?php 
                                            echo match($booking['type']) {
                                                'Vet Appointment' => 'heart-pulse',
                                                'Grooming' => 'scissors',
                                                'Training' => 'award',
                                                'Consultation' => 'chat-dots',
                                                default => 'calendar'
                                            };
                                        ?> me-2"></i>
                                        <?php echo htmlspecialchars($booking['type']); ?>
                                    </h5>
                                    <?php if ($booking['pet_name']): ?>
                                        <p class="text-muted small mb-0">
                                            For: <?php echo htmlspecialchars($booking['pet_name']); ?>
                                            (<?php echo htmlspecialchars($booking['breed']); ?>)
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-<?php 
                                    echo match($booking['status']) {
                                        'Scheduled' => 'primary',
                                        'Completed' => 'success',
                                        'Cancelled' => 'danger',
                                        default => 'secondary'
                                    };
                                ?>">
                                    <?php echo $booking['status']; ?>
                                </span>
                            </div>

                            <!-- Booking Details -->
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Date & Time</small>
                                        <div class="fw-bold">
                                            <?php echo date('M j, Y', strtotime($booking['booking_date'])); ?>
                                        </div>
                                        <div class="text-muted">
                                            <?php echo date('g:i A', strtotime($booking['booking_date'])); ?>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Booked On</small>
                                        <div class="fw-bold">
                                            <?php echo date('M j, Y', strtotime($booking['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cost -->
                            <?php if ($booking['cost'] > 0): ?>
                                <div class="mb-3">
                                    <small class="text-muted">Cost</small>
                                    <div class="fw-bold text-success">$<?php echo number_format($booking['cost'], 2); ?></div>
                                </div>
                            <?php endif; ?>

                            <!-- Notes -->
                            <?php if ($booking['notes']): ?>
                                <div class="mb-3">
                                    <small class="text-muted">Notes</small>
                                    <div class="small"><?php echo nl2br(htmlspecialchars($booking['notes'])); ?></div>
                                </div>
                            <?php endif; ?>

                            <!-- Status Information -->
                            <div class="mb-3">
                                <?php if ($booking['status'] === 'Scheduled'): ?>
                                    <?php 
                                    $booking_time = strtotime($booking['booking_date']);
                                    $current_time = time();
                                    $time_diff = $booking_time - $current_time;
                                    ?>
                                    
                                    <?php if ($time_diff > 0): ?>
                                        <div class="alert alert-info small">
                                            <i class="bi bi-clock me-2"></i>
                                            <strong>Upcoming:</strong> 
                                            <?php 
                                            $days = floor($time_diff / (24 * 60 * 60));
                                            $hours = floor(($time_diff % (24 * 60 * 60)) / (60 * 60));
                                            
                                            if ($days > 0) {
                                                echo "in $days day" . ($days > 1 ? 's' : '');
                                            } elseif ($hours > 0) {
                                                echo "in $hours hour" . ($hours > 1 ? 's' : '');
                                            } else {
                                                echo "today";
                                            }
                                            ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-warning small">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            <strong>Overdue:</strong> This appointment has passed
                                        </div>
                                    <?php endif; ?>
                                <?php elseif ($booking['status'] === 'Completed'): ?>
                                    <div class="alert alert-success small">
                                        <i class="bi bi-check-circle me-2"></i>
                                        <strong>Completed:</strong> Service was successfully provided
                                    </div>
                                <?php elseif ($booking['status'] === 'Cancelled'): ?>
                                    <div class="alert alert-danger small">
                                        <i class="bi bi-x-circle me-2"></i>
                                        <strong>Cancelled:</strong> This booking was cancelled
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <?php if ($booking['status'] === 'Scheduled' && strtotime($booking['booking_date']) > time()): ?>
                                    <button class="btn btn-outline-primary btn-sm flex-fill" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#rescheduleModal<?php echo $booking['id']; ?>">
                                        <i class="bi bi-calendar-event me-1"></i>Reschedule
                                    </button>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <button type="submit" name="cancel_booking" 
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to cancel this booking?')">
                                            <i class="bi bi-x-lg me-1"></i>Cancel
                                        </button>
                                    </form>
                                <?php elseif ($booking['status'] === 'Completed'): ?>
                                    <button class="btn btn-outline-primary btn-sm flex-fill" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#feedbackModal<?php echo $booking['id']; ?>">
                                        <i class="bi bi-star me-1"></i>Leave Feedback
                                    </button>
                                    <a href="<?php echo SITE_URL; ?>/services.php" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus me-1"></i>Book Again
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo SITE_URL; ?>/services.php" class="btn btn-primary btn-sm flex-fill">
                                        <i class="bi bi-calendar-plus me-1"></i>Book New Service
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reschedule Modal -->
                <?php if ($booking['status'] === 'Scheduled'): ?>
                <div class="modal fade" id="rescheduleModal<?php echo $booking['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Reschedule Booking</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Current Date & Time</label>
                                        <input type="text" class="form-control" 
                                               value="<?php echo date('M j, Y g:i A', strtotime($booking['booking_date'])); ?>" 
                                               readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">New Date</label>
                                        <input type="date" class="form-control" required 
                                               min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">New Time</label>
                                        <select class="form-select" required>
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
                                        <label class="form-label">Reason for Rescheduling</label>
                                        <textarea class="form-control" rows="3" 
                                                  placeholder="Optional: Let us know why you need to reschedule"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Reschedule Booking</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Feedback Modal -->
                <?php if ($booking['status'] === 'Completed'): ?>
                <div class="modal fade" id="feedbackModal<?php echo $booking['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Leave Feedback</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Rating</label>
                                        <div class="d-flex gap-1">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <button type="button" class="btn btn-outline-warning star-rating" data-rating="<?php echo $i; ?>">
                                                    <i class="bi bi-star"></i>
                                                </button>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Your Feedback</label>
                                        <textarea class="form-control" rows="4" 
                                                  placeholder="Tell us about your experience with this service"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox">
                                            <label class="form-check-label">
                                                I would recommend this service to others
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Submit Feedback</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Booking Statistics -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Booking Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <?php
                            $stats = [
                                'total' => count($bookings),
                                'scheduled' => 0,
                                'completed' => 0,
                                'cancelled' => 0
                            ];
                            
                            foreach ($bookings as $booking) {
                                $status = strtolower($booking['status']);
                                if (isset($stats[$status])) {
                                    $stats[$status]++;
                                }
                            }
                            ?>
                            <div class="col-md-3 mb-3">
                                <div class="h4 text-primary"><?php echo $stats['total']; ?></div>
                                <small class="text-muted">Total Bookings</small>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="h4 text-info"><?php echo $stats['scheduled']; ?></div>
                                <small class="text-muted">Scheduled</small>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="h4 text-success"><?php echo $stats['completed']; ?></div>
                                <small class="text-muted">Completed</small>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="h4 text-danger"><?php echo $stats['cancelled']; ?></div>
                                <small class="text-muted">Cancelled</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Star rating functionality
document.querySelectorAll('.star-rating').forEach(button => {
    button.addEventListener('click', function() {
        const rating = parseInt(this.dataset.rating);
        const container = this.parentNode;
        
        // Reset all stars
        container.querySelectorAll('.star-rating').forEach((star, index) => {
            const icon = star.querySelector('i');
            if (index < rating) {
                icon.className = 'bi bi-star-fill';
                star.classList.remove('btn-outline-warning');
                star.classList.add('btn-warning');
            } else {
                icon.className = 'bi bi-star';
                star.classList.remove('btn-warning');
                star.classList.add('btn-outline-warning');
            }
        });
    });
});

// Form submissions
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Simulate form submission
        PetCare.showNotification('Request submitted successfully!', 'success');
        
        // Close modal if it's in one
        const modal = this.closest('.modal');
        if (modal) {
            bootstrap.Modal.getInstance(modal).hide();
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
