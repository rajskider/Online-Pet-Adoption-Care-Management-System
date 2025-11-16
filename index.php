<?php
require_once 'config/config.php';

$page_title = 'Home';

$db = new Database();
$conn = $db->getConnection();

// Get featured pets (latest 6 available pets)
$stmt = $conn->prepare("SELECT p.*, s.name as shelter_name FROM pets p 
                       LEFT JOIN shelters s ON p.shelter_id = s.id 
                       WHERE p.status = 'Available' 
                       ORDER BY p.created_at DESC LIMIT 6");
$stmt->execute();
$featured_pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$stmt = $conn->prepare("SELECT COUNT(*) FROM pets WHERE status = 'Available'");
$stmt->execute();
$available_pets = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM pets WHERE status = 'Adopted'");
$stmt->execute();
$adopted_pets = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM shelters");
$stmt->execute();
$total_shelters = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role = 'user'");
$stmt->execute();
$happy_families = $stmt->fetchColumn();

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <div class="container">
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4 text-white">
                        Find Your Perfect <span class="text-gradient">Companion</span>
                    </h1>
                    <p class="lead mb-4 text-white" style="opacity: 0.9;">
                        Connect with loving pets in need of forever homes. Every adoption saves a life and creates an unbreakable bond.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="<?php echo SITE_URL; ?>/pets.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-search me-2"></i>Browse Pets
                        </a>
                        <a href="<?php echo SITE_URL; ?>/donate.php" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-heart me-2"></i>Donate Now
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <!-- Cute Cartoon Illustration -->
                        <div class="hero-illustration">
                            <svg width="400" height="350" viewBox="0 0 400 350" xmlns="http://www.w3.org/2000/svg">
                                <!-- Background Circle -->
                                <circle cx="200" cy="175" r="160" fill="#ffffff" opacity="0.95" stroke="#e3f2fd" stroke-width="4"/>
                                <circle cx="200" cy="175" r="150" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>
                                 
                                <!-- Person -->
                                <g transform="translate(120, 80)">
                                    <!-- Head -->
                                    <circle cx="40" cy="35" r="25" fill="#ffdbcb"/>
                                    <!-- Hair -->
                                    <path d="M15 25 Q40 5 65 25 Q60 15 40 15 Q20 15 15 25" fill="#8d6e63"/>
                                    <!-- Eyes -->
                                    <circle cx="33" cy="32" r="2" fill="#333"/>
                                    <circle cx="47" cy="32" r="2" fill="#333"/>
                                    <!-- Smile -->
                                    <path d="M30 42 Q40 48 50 42" stroke="#333" stroke-width="2" fill="none" stroke-linecap="round"/>
                                    <!-- Body -->
                                    <rect x="25" y="60" width="30" height="40" rx="15" fill="#4fc3f7"/>
                                    <!-- Arms -->
                                    <circle cx="15" cy="75" r="8" fill="#ffdbcb"/>
                                    <circle cx="65" cy="75" r="8" fill="#ffdbcb"/>
                                    <rect x="10" y="67" width="16" height="20" rx="8" fill="#4fc3f7"/>
                                    <rect x="54" y="67" width="16" height="20" rx="8" fill="#4fc3f7"/>
                                    <!-- Legs -->
                                    <rect x="30" y="100" width="8" height="25" rx="4" fill="#333"/>
                                    <rect x="42" y="100" width="8" height="25" rx="4" fill="#333"/>
                                    <!-- Feet -->
                                    <ellipse cx="34" cy="130" rx="6" ry="4" fill="#333"/>
                                    <ellipse cx="46" cy="130" rx="6" ry="4" fill="#333"/>
                                </g>
                                 
                                <!-- Dog -->
                                <g transform="translate(220, 120)">
                                    <!-- Body -->
                                    <ellipse cx="30" cy="50" rx="25" ry="18" fill="#ffa726"/>
                                    <!-- Head -->
                                    <circle cx="15" cy="25" r="18" fill="#ffa726"/>
                                    <!-- Ears -->
                                    <ellipse cx="5" cy="15" rx="6" ry="12" fill="#ff8f00"/>
                                    <ellipse cx="25" cy="15" rx="6" ry="12" fill="#ff8f00"/>
                                    <!-- Eyes -->
                                    <circle cx="10" cy="22" r="3" fill="#333"/>
                                    <circle cx="20" cy="22" r="3" fill="#333"/>
                                    <circle cx="11" cy="21" r="1" fill="#fff"/>
                                    <circle cx="21" cy="21" r="1" fill="#fff"/>
                                    <!-- Nose -->
                                    <circle cx="15" cy="28" r="2" fill="#333"/>
                                    <!-- Mouth -->
                                    <path d="M15 30 Q10 35 8 32 M15 30 Q20 35 22 32" stroke="#333" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                                    <!-- Tail -->
                                    <path d="M55 45 Q65 35 70 45 Q65 55 55 50" fill="#ffa726"/>
                                    <!-- Legs -->
                                    <rect x="10" y="68" width="6" height="15" rx="3" fill="#ffa726"/>
                                    <rect x="20" y="68" width="6" height="15" rx="3" fill="#ffa726"/>
                                    <rect x="35" y="68" width="6" height="15" rx="3" fill="#ffa726"/>
                                    <rect x="45" y="68" width="6" height="15" rx="3" fill="#ffa726"/>
                                </g>
                                 
                                <!-- Cat -->
                                <g transform="translate(80, 180)">
                                    <!-- Body -->
                                    <ellipse cx="25" cy="35" rx="20" ry="15" fill="#9e9e9e"/>
                                    <!-- Head -->
                                    <circle cx="15" cy="15" r="12" fill="#9e9e9e"/>
                                    <!-- Ears -->
                                    <polygon points="5,8 10,2 15,8" fill="#9e9e9e"/>
                                    <polygon points="15,8 20,2 25,8" fill="#9e9e9e"/>
                                    <polygon points="7,7 10,4 13,7" fill="#ffb3ba"/>
                                    <polygon points="17,7 20,4 23,7" fill="#ffb3ba"/>
                                    <!-- Eyes -->
                                    <ellipse cx="10" cy="13" rx="2" ry="3" fill="#4caf50"/>
                                    <ellipse cx="20" cy="13" rx="2" ry="3" fill="#4caf50"/>
                                    <ellipse cx="10" cy="13" rx="0.5" ry="2" fill="#333"/>
                                    <ellipse cx="20" cy="13" rx="0.5" ry="2" fill="#333"/>
                                    <!-- Nose -->
                                    <polygon points="15,17 13,19 17,19" fill="#ffb3ba"/>
                                    <!-- Mouth -->
                                    <path d="M15 19 Q12 22 10 20 M15 19 Q18 22 20 20" stroke="#333" stroke-width="1" fill="none" stroke-linecap="round"/>
                                    <!-- Whiskers -->
                                    <line x1="2" y1="15" x2="8" y2="16" stroke="#333" stroke-width="1"/>
                                    <line x1="2" y1="18" x2="8" y2="18" stroke="#333" stroke-width="1"/>
                                    <line x1="22" y1="16" x2="28" y2="15" stroke="#333" stroke-width="1"/>
                                    <line x1="22" y1="18" x2="28" y2="18" stroke="#333" stroke-width="1"/>
                                    <!-- Tail -->
                                    <path d="M45 30 Q55 20 60 30 Q55 40 45 35" fill="#9e9e9e"/>
                                    <!-- Legs -->
                                    <rect x="8" y="50" width="4" height="12" rx="2" fill="#9e9e9e"/>
                                    <rect x="15" y="50" width="4" height="12" rx="2" fill="#9e9e9e"/>
                                    <rect x="30" y="50" width="4" height="12" rx="2" fill="#9e9e9e"/>
                                    <rect x="37" y="50" width="4" height="12" rx="2" fill="#9e9e9e"/>
                                </g>
                                 
                                <!-- Hearts floating around -->
                                <g fill="#e91e63" opacity="0.7">
                                    <path d="M100 80 C100 75, 110 75, 110 80 C110 75, 120 75, 120 80 C120 90, 110 100, 110 100 C110 100, 100 90, 100 80 Z"/>
                                    <path d="M280 60 C280 57, 286 57, 286 60 C286 57, 292 57, 292 60 C292 67, 286 73, 286 73 C286 73, 280 67, 280 60 Z"/>
                                    <path d="M320 200 C320 196, 328 196, 328 200 C328 196, 336 196, 336 200 C336 208, 328 216, 328 216 C328 216, 320 208, 320 200 Z"/>
                                    <path d="M60 120 C60 118, 65 118, 65 120 C65 118, 70 118, 70 120 C70 125, 65 130, 65 130 C65 130, 60 125, 60 120 Z"/>
                                </g>
                                 
                                <!-- Paw prints -->
                                <g fill="#bbb" opacity="0.5">
                                    <circle cx="150" cy="280" r="3"/>
                                    <circle cx="145" cy="275" r="2"/>
                                    <circle cx="155" cy="275" r="2"/>
                                    <circle cx="148" cy="270" r="1.5"/>
                                    <circle cx="152" cy="270" r="1.5"/>
                                    
                                    <circle cx="250" cy="300" r="3"/>
                                    <circle cx="245" cy="295" r="2"/>
                                    <circle cx="255" cy="295" r="2"/>
                                    <circle cx="248" cy="290" r="1.5"/>
                                    <circle cx="252" cy="290" r="1.5"/>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add some CSS for the illustration -->
<style>
.hero-illustration svg {
    max-width: 100%;
    height: auto;
    filter: drop-shadow(0 10px 30px rgba(0,0,0,0.1));
}

@media (max-width: 768px) {
    .hero-illustration svg {
        width: 300px;
        height: 260px;
    }
}

.hero-illustration {
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}
</style>

<!-- Quick Search Section -->
<section class="container">
    <div class="search-section">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h3 class="fw-bold mb-4">Find Your Perfect Match</h3>
                <form action="<?php echo SITE_URL; ?>/pets.php" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <select class="form-select" name="species">
                            <option value="">All Species</option>
                            <option value="Dog">Dogs</option>
                            <option value="Cat">Cats</option>
                            <option value="Bird">Birds</option>
                            <option value="Rabbit">Rabbits</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="age">
                            <option value="">Any Age</option>
                            <option value="young">Young (0-2 years)</option>
                            <option value="adult">Adult (3-7 years)</option>
                            <option value="senior">Senior (8+ years)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Search Pets
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="container my-5">
    <div class="row text-center">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card">
                <span class="stat-number"><?php echo $available_pets; ?></span>
                <span class="stat-label">Available Pets</span>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card">
                <span class="stat-number"><?php echo $adopted_pets; ?></span>
                <span class="stat-label">Successful Adoptions</span>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card">
                <span class="stat-number"><?php echo $total_shelters; ?></span>
                <span class="stat-label">Partner Shelters</span>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card">
                <span class="stat-number"><?php echo $happy_families; ?></span>
                <span class="stat-label">Happy Families</span>
            </div>
        </div>
    </div>
</section>

<!-- Featured Pets Section -->
<section class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Featured Pets</h2>
        <p class="text-muted">Meet some of our adorable pets looking for their forever homes</p>
    </div>
    
    <div class="row">
        <?php foreach ($featured_pets as $pet): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="pet-card card h-100">
                    <div class="position-relative bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                        <div class="text-center">
                            <i class="bi bi-heart-fill text-primary" style="font-size: 3rem;"></i>
                            <div class="mt-2">
                                <span class="pet-badge"><?php echo ucfirst($pet['status']); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title pet-name"><?php echo htmlspecialchars($pet['name']); ?></h5>
                        <p class="text-muted pet-breed mb-2">
                            <?php echo htmlspecialchars($pet['breed']); ?> • <?php echo $pet['age']; ?> years old
                        </p>
                        <p class="card-text pet-description">
                            <?php echo htmlspecialchars(substr($pet['description'], 0, 100)); ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($pet['shelter_name']); ?>
                            </small>
                            <div>
                                <?php if (isLoggedIn()): ?>
                                    <button class="btn btn-outline-primary btn-sm me-2" 
                                            onclick="toggleFavorite(<?php echo $pet['id']; ?>, this)">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                <?php endif; ?>
                                <a href="<?php echo SITE_URL; ?>/pet-detail.php?id=<?php echo $pet['id']; ?>" 
                                   class="btn btn-primary btn-sm">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-4">
        <a href="<?php echo SITE_URL; ?>/pets.php" class="btn btn-outline-primary btn-lg">
            View All Pets <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

<!-- How It Works Section -->
<section class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How Adoption Works</h2>
            <p class="text-muted">Simple steps to find your perfect companion</p>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4 text-center">
                <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <i class="bi bi-search text-white fs-2"></i>
                </div>
                <h5 class="fw-bold">1. Browse Pets</h5>
                <p class="text-muted">Search through our database of available pets using filters for species, age, and location.</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 text-center">
                <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <i class="bi bi-file-text text-white fs-2"></i>
                </div>
                <h5 class="fw-bold">2. Apply</h5>
                <p class="text-muted">Fill out an adoption application with your details and preferences for your new pet.</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 text-center">
                <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <i class="bi bi-house-check text-white fs-2"></i>
                </div>
                <h5 class="fw-bold">3. Home Check</h5>
                <p class="text-muted">Our team will conduct a home visit to ensure a safe environment for your new pet.</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 text-center">
                <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 80px; height: 80px;">
                    <i class="bi bi-heart-fill text-white fs-2"></i>
                </div>
                <h5 class="fw-bold">4. Adopt</h5>
                <p class="text-muted">Complete the adoption process and welcome your new family member home!</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Success Stories</h2>
        <p class="text-muted">Hear from families who found their perfect companions</p>
    </div>
    
    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="testimonial-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 60px; height: 60px;">
                        <i class="bi bi-person-fill text-white fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Sarah Johnson</h6>
                        <small class="text-muted">Adopted Luna</small>
                    </div>
                </div>
                <p class="text-muted">
                    "Luna has brought so much joy to our family. The adoption process was smooth and the staff was incredibly helpful throughout."
                </p>
                <div class="text-warning">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="testimonial-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 60px; height: 60px;">
                        <i class="bi bi-person-fill text-white fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Mike Chen</h6>
                        <small class="text-muted">Adopted Buddy</small>
                    </div>
                </div>
                <p class="text-muted">
                    "Buddy is the perfect running companion I was looking for. Thank you PetCare for helping us find each other!"
                </p>
                <div class="text-warning">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="testimonial-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 60px; height: 60px;">
                        <i class="bi bi-person-fill text-white fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0">Emily Davis</h6>
                        <small class="text-muted">Adopted Max</small>
                    </div>
                </div>
                <p class="text-muted">
                    "Max has been the best addition to our family. The support from PetCare even after adoption has been amazing."
                </p>
                <div class="text-warning">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section text-white py-5">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-3">Ready to Make a Difference?</h2>
                <p class="lead mb-4">
                    Whether you're looking to adopt, volunteer, or donate, every action helps save lives and create loving families.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="<?php echo SITE_URL; ?>/pets.php" class="btn btn-light btn-lg">
                        <i class="bi bi-search me-2"></i>Start Adopting
                    </a>
                    <a href="<?php echo SITE_URL; ?>/volunteer" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-people me-2"></i>Volunteer
                    </a>
                    <a href="<?php echo SITE_URL; ?>/donate.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-heart me-2"></i>Donate
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Add fade-in animation to elements when they come into view
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in');
        }
    });
}, observerOptions);

// Observe all pet cards and stat cards
document.querySelectorAll('.pet-card, .stat-card, .testimonial-card').forEach(card => {
    observer.observe(card);
});
</script>

<?php include 'includes/footer.php'; ?>
