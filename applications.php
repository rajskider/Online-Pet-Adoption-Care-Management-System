<?php
require_once 'config/config.php';

checkAuth();

$page_title = 'My Applications';

$db = new Database();
$conn = $db->getConnection();

// Get user's applications
$stmt = $conn->prepare("SELECT aa.*, p.name as pet_name, p.species, p.breed, p.age, p.photos, 
                               s.name as shelter_name, s.phone as shelter_phone, s.email as shelter_email
                        FROM adoption_applications aa
                        JOIN pets p ON aa.pet_id = p.id
                        LEFT JOIN shelters s ON p.shelter_id = s.id
                        WHERE aa.user_id = ?
                        ORDER BY aa.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="container my-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">My Applications</h1>
            <p class="text-muted">Track the status of your pet adoption applications</p>
        </div>
    </div>

    <?php if (empty($applications)): ?>
        <!-- No Applications -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-file-text display-1 text-muted mb-3"></i>
                    <h4>No Applications Yet</h4>
                    <p class="text-muted mb-4">You haven't submitted any adoption applications yet.</p>
                    <a href="<?php echo SITE_URL; ?>/pets" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Browse Available Pets
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Applications List -->
        <div class="row">
            <?php foreach ($applications as $application): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <!-- Application Header -->
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-primary rounded d-flex align-items-center justify-content-center me-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-heart-fill text-white fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($application['pet_name']); ?></h5>
                                    <p class="text-muted small mb-2">
                                        <?php echo htmlspecialchars($application['breed']); ?> • 
                                        <?php echo $application['age']; ?> years old
                                    </p>
                                    <span class="badge bg-<?php 
                                        echo match($application['status']) {
                                            'Submitted' => 'primary',
                                            'Under Review' => 'warning',
                                            'Approved' => 'success',
                                            'Rejected' => 'danger',
                                            'Completed' => 'info',
                                            default => 'secondary'
                                        };
                                    ?>">
                                        <?php echo $application['status']; ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Application Details -->
                            <div class="mb-3">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <small class="text-muted">Applied On</small>
                                        <div class="fw-bold"><?php echo date('M j, Y', strtotime($application['created_at'])); ?></div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Shelter</small>
                                        <div class="fw-bold"><?php echo htmlspecialchars($application['shelter_name']); ?></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Progress -->
                            <div class="mb-3">
                                <div class="progress" style="height: 8px;">
                                    <?php
                                    $progress = match($application['status']) {
                                        'Submitted' => 25,
                                        'Under Review' => 50,
                                        'Approved' => 75,
                                        'Completed' => 100,
                                        'Rejected' => 0,
                                        default => 0
                                    };
                                    $progressColor = $application['status'] === 'Rejected' ? 'bg-danger' : 'bg-primary';
                                    ?>
                                    <div class="progress-bar <?php echo $progressColor; ?>" 
                                         style="width: <?php echo $progress; ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1">
                                    <small class="text-muted">Submitted</small>
                                    <small class="text-muted">Review</small>
                                    <small class="text-muted">Approved</small>
                                    <small class="text-muted">Completed</small>
                                </div>
                            </div>

                            <!-- Home Check Status -->
                            <?php if ($application['home_check_date']): ?>
                                <div class="alert alert-info small mb-3">
                                    <i class="bi bi-house-check me-2"></i>
                                    <strong>Home Check:</strong> 
                                    <?php echo date('M j, Y', strtotime($application['home_check_date'])); ?>
                                    <?php if ($application['home_check_status']): ?>
                                        - <?php echo $application['home_check_status']; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Notes -->
                            <?php if ($application['notes']): ?>
                                <div class="alert alert-light small mb-3">
                                    <strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($application['notes'])); ?>
                                </div>
                            <?php endif; ?>

                            <!-- Fee Information -->
                            <?php if ($application['fee_paid'] > 0): ?>
                                <div class="alert alert-success small mb-3">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <strong>Fee Paid:</strong> $<?php echo number_format($application['fee_paid'], 2); ?>
                                </div>
                            <?php endif; ?>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary btn-sm flex-fill" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#applicationModal<?php echo $application['id']; ?>">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </button>
                                
                                <?php if ($application['status'] === 'Approved'): ?>
                                    <a href="<?php echo SITE_URL; ?>/pet-detail.php?id=<?php echo $application['pet_id']; ?>" 
                                       class="btn btn-success btn-sm">
                                        <i class="bi bi-heart-fill me-1"></i>Complete Adoption
                                    </a>
                                <?php endif; ?>
                                
                                <?php if (in_array($application['status'], ['Submitted', 'Under Review'])): ?>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <?php if ($application['shelter_phone']): ?>
                                                <li><a class="dropdown-item" href="tel:<?php echo $application['shelter_phone']; ?>">
                                                    <i class="bi bi-telephone me-2"></i>Call Shelter
                                                </a></li>
                                            <?php endif; ?>
                                            <?php if ($application['shelter_email']): ?>
                                                <li><a class="dropdown-item" href="mailto:<?php echo $application['shelter_email']; ?>">
                                                    <i class="bi bi-envelope me-2"></i>Email Shelter
                                                </a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Details Modal -->
                <div class="modal fade" id="applicationModal<?php echo $application['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    Application for <?php echo htmlspecialchars($application['pet_name']); ?>
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <?php 
                                $app_data = json_decode($application['application_data'], true);
                                ?>
                                
                                <!-- Pet Information -->
                                <div class="row mb-4">
                                    <div class="col-md-3">
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 120px;">
                                            <i class="bi bi-heart-fill text-primary" style="font-size: 2rem;"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <h6><?php echo htmlspecialchars($application['pet_name']); ?></h6>
                                        <p class="text-muted mb-1">
                                            <?php echo htmlspecialchars($application['breed']); ?> • 
                                            <?php echo $application['age']; ?> years old
                                        </p>
                                        <p class="mb-1"><strong>Shelter:</strong> <?php echo htmlspecialchars($application['shelter_name']); ?></p>
                                        <p class="mb-1"><strong>Applied:</strong> <?php echo date('F j, Y \a\t g:i A', strtotime($application['created_at'])); ?></p>
                                        <span class="badge bg-<?php 
                                            echo match($application['status']) {
                                                'Submitted' => 'primary',
                                                'Under Review' => 'warning',
                                                'Approved' => 'success',
                                                'Rejected' => 'danger',
                                                'Completed' => 'info',
                                                default => 'secondary'
                                            };
                                        ?>">
                                            <?php echo $application['status']; ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Application Data -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Housing Information</h6>
                                        <ul class="list-unstyled small">
                                            <li><strong>Type:</strong> <?php echo htmlspecialchars($app_data['housing_type'] ?? 'N/A'); ?></li>
                                            <li><strong>Own/Rent:</strong> <?php echo htmlspecialchars($app_data['housing_owned'] ?? 'N/A'); ?></li>
                                            <li><strong>Fenced Yard:</strong> <?php echo htmlspecialchars($app_data['yard_fenced'] ?? 'N/A'); ?></li>
                                        </ul>

                                        <h6 class="mt-3">Household</h6>
                                        <ul class="list-unstyled small">
                                            <li><strong>Members:</strong> <?php echo htmlspecialchars($app_data['household_members'] ?? 'N/A'); ?></li>
                                            <li><strong>Children Ages:</strong> <?php echo htmlspecialchars($app_data['children_ages'] ?? 'N/A'); ?></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Pet Experience</h6>
                                        <p class="small"><?php echo nl2br(htmlspecialchars($app_data['pet_experience'] ?? 'N/A')); ?></p>

                                        <h6 class="mt-3">Why Adopt?</h6>
                                        <p class="small"><?php echo nl2br(htmlspecialchars($app_data['why_adopt'] ?? 'N/A')); ?></p>
                                    </div>
                                </div>

                                <?php if ($app_data['other_pets'] ?? ''): ?>
                                    <h6>Other Pets</h6>
                                    <p class="small"><?php echo nl2br(htmlspecialchars($app_data['other_pets'])); ?></p>
                                <?php endif; ?>

                                <?php if ($app_data['additional_info'] ?? ''): ?>
                                    <h6>Additional Information</h6>
                                    <p class="small"><?php echo nl2br(htmlspecialchars($app_data['additional_info'])); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <a href="<?php echo SITE_URL; ?>/pet-detail.php?id=<?php echo $application['pet_id']; ?>" 
                                   class="btn btn-primary">View Pet</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Application Statistics -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Application Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <?php
                            $stats = [
                                'total' => count($applications),
                                'submitted' => 0,
                                'under_review' => 0,
                                'approved' => 0,
                                'completed' => 0,
                                'rejected' => 0
                            ];
                            
                            foreach ($applications as $app) {
                                $status = strtolower(str_replace(' ', '_', $app['status']));
                                if (isset($stats[$status])) {
                                    $stats[$status]++;
                                }
                            }
                            ?>
                            <div class="col-md-2 mb-3">
                                <div class="h4 text-primary"><?php echo $stats['total']; ?></div>
                                <small class="text-muted">Total Applications</small>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="h4 text-info"><?php echo $stats['submitted']; ?></div>
                                <small class="text-muted">Submitted</small>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="h4 text-warning"><?php echo $stats['under_review']; ?></div>
                                <small class="text-muted">Under Review</small>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="h4 text-success"><?php echo $stats['approved']; ?></div>
                                <small class="text-muted">Approved</small>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="h4 text-primary"><?php echo $stats['completed']; ?></div>
                                <small class="text-muted">Completed</small>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="h4 text-danger"><?php echo $stats['rejected']; ?></div>
                                <small class="text-muted">Rejected</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
