<?php
require_once 'config/config.php';

$page_title = 'Browse Pets';

$db = new Database();
$conn = $db->getConnection();

// Get filter parameters
$species = $_GET['species'] ?? '';
$breed = $_GET['breed'] ?? '';
$age_range = $_GET['age'] ?? '';
$size = $_GET['size'] ?? '';
$gender = $_GET['gender'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

// Build WHERE clause
$where_conditions = ["p.status = 'Available'"];
$params = [];

if ($species) {
    $where_conditions[] = "p.species = ?";
    $params[] = $species;
}

if ($breed) {
    $where_conditions[] = "p.breed LIKE ?";
    $params[] = "%$breed%";
}

if ($age_range) {
    switch ($age_range) {
        case 'young':
            $where_conditions[] = "p.age <= 2";
            break;
        case 'adult':
            $where_conditions[] = "p.age BETWEEN 3 AND 7";
            break;
        case 'senior':
            $where_conditions[] = "p.age >= 8";
            break;
    }
}

if ($size) {
    $where_conditions[] = "p.size = ?";
    $params[] = $size;
}

if ($gender) {
    $where_conditions[] = "p.gender = ?";
    $params[] = $gender;
}

if ($search) {
    $where_conditions[] = "(p.name LIKE ? OR p.breed LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = implode(' AND ', $where_conditions);

// Build ORDER BY clause
$order_by = "p.created_at DESC";
switch ($sort) {
    case 'name':
        $order_by = "p.name ASC";
        break;
    case 'age_young':
        $order_by = "p.age ASC";
        break;
    case 'age_old':
        $order_by = "p.age DESC";
        break;
}

// Get pets with pagination
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 12;
$offset = ($page - 1) * $per_page;

$sql = "SELECT p.*, s.name as shelter_name, s.location as shelter_location 
        FROM pets p 
        LEFT JOIN shelters s ON p.shelter_id = s.id 
        WHERE $where_clause 
        ORDER BY $order_by 
        LIMIT $per_page OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total count for pagination
$count_sql = "SELECT COUNT(*) FROM pets p WHERE $where_clause";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->execute($params);
$total_pets = $count_stmt->fetchColumn();
$total_pages = ceil($total_pets / $per_page);

// Get unique breeds for filter
$breed_stmt = $conn->prepare("SELECT DISTINCT breed FROM pets WHERE breed IS NOT NULL AND breed != '' ORDER BY breed");
$breed_stmt->execute();
$breeds = $breed_stmt->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<div class="container my-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">Browse Pets</h1>
            <p class="text-muted">Find your perfect companion from our available pets</p>
        </div>
    </div>

    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-funnel me-2"></i>Filters
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" id="filterForm">
                        <!-- Search -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Search</label>
                            <input type="text" class="form-control" name="search" 
                                   value="<?php echo htmlspecialchars($search); ?>" 
                                   placeholder="Search by name, breed...">
                        </div>

                        <!-- Species -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Species</label>
                            <select class="form-select" name="species">
                                <option value="">All Species</option>
                                <option value="Dog" <?php echo $species === 'Dog' ? 'selected' : ''; ?>>Dogs</option>
                                <option value="Cat" <?php echo $species === 'Cat' ? 'selected' : ''; ?>>Cats</option>
                                <option value="Bird" <?php echo $species === 'Bird' ? 'selected' : ''; ?>>Birds</option>
                                <option value="Rabbit" <?php echo $species === 'Rabbit' ? 'selected' : ''; ?>>Rabbits</option>
                                <option value="Other" <?php echo $species === 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <!-- Breed -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Breed</label>
                            <select class="form-select" name="breed">
                                <option value="">All Breeds</option>
                                <?php foreach ($breeds as $breed_option): ?>
                                    <option value="<?php echo htmlspecialchars($breed_option); ?>" 
                                            <?php echo $breed === $breed_option ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($breed_option); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Age -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Age</label>
                            <select class="form-select" name="age">
                                <option value="">Any Age</option>
                                <option value="young" <?php echo $age_range === 'young' ? 'selected' : ''; ?>>Young (0-2 years)</option>
                                <option value="adult" <?php echo $age_range === 'adult' ? 'selected' : ''; ?>>Adult (3-7 years)</option>
                                <option value="senior" <?php echo $age_range === 'senior' ? 'selected' : ''; ?>>Senior (8+ years)</option>
                            </select>
                        </div>

                        <!-- Size -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Size</label>
                            <select class="form-select" name="size">
                                <option value="">Any Size</option>
                                <option value="Small" <?php echo $size === 'Small' ? 'selected' : ''; ?>>Small</option>
                                <option value="Medium" <?php echo $size === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="Large" <?php echo $size === 'Large' ? 'selected' : ''; ?>>Large</option>
                            </select>
                        </div>

                        <!-- Gender -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <select class="form-select" name="gender">
                                <option value="">Any Gender</option>
                                <option value="Male" <?php echo $gender === 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo $gender === 'Female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>

                        <!-- Sort -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sort By</label>
                            <select class="form-select" name="sort">
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                                <option value="age_young" <?php echo $sort === 'age_young' ? 'selected' : ''; ?>>Youngest First</option>
                                <option value="age_old" <?php echo $sort === 'age_old' ? 'selected' : ''; ?>>Oldest First</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-search me-2"></i>Apply Filters
                        </button>
                        <a href="pets.php" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-clockwise me-2"></i>Clear All
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Pet Results -->
        <div class="col-lg-9">
            <!-- Results Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0" id="results-count">
                        <?php echo $total_pets; ?> pets found
                    </h5>
                    <?php if ($search || $species || $breed || $age_range || $size || $gender): ?>
                        <small class="text-muted">Showing filtered results</small>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                    <!-- View Toggle (Grid/List) -->
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary active" id="gridView">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="listView">
                            <i class="bi bi-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Pet Grid -->
            <div id="petGrid" class="row">
                <?php if (empty($pets)): ?>
                    <div class="col-12" id="no-results">
                        <div class="text-center py-5">
                            <i class="bi bi-search display-1 text-muted mb-3"></i>
                            <h4>No pets found</h4>
                            <p class="text-muted">Try adjusting your filters or search terms</p>
                            <a href="pets.php" class="btn btn-primary">View All Pets</a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($pets as $pet): ?>
                        <div class="col-lg-4 col-md-6 mb-4 pet-card-container">
                            <div class="pet-card card h-100" 
                                 data-species="<?php echo $pet['species']; ?>"
                                 data-age="<?php echo $pet['age'] <= 2 ? 'young' : ($pet['age'] <= 7 ? 'adult' : 'senior'); ?>"
                                 data-size="<?php echo $pet['size']; ?>"
                                 data-status="<?php echo $pet['status']; ?>">
                                <div class="position-relative bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <div class="text-center">
                                        <i class="bi bi-<?php 
                                            echo match($pet['species']) {
                                                'Dog' => 'heart-fill',
                                                'Cat' => 'heart',
                                                'Bird' => 'feather',
                                                'Rabbit' => 'heart-pulse',
                                                default => 'heart-fill'
                                            };
                                        ?> text-primary" style="font-size: 3rem;"></i>
                                        <div class="mt-2">
                                            <span class="pet-badge pet-status <?php echo strtolower($pet['status']); ?>">
                                                <?php echo ucfirst($pet['status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Health badges -->
                                    <div class="position-absolute top-0 start-0 p-2">
                                        <?php if ($pet['vaccinated']): ?>
                                            <span class="badge bg-success me-1 mb-1" title="Vaccinated">
                                                <i class="bi bi-shield-check"></i>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($pet['neutered']): ?>
                                            <span class="badge bg-info me-1 mb-1" title="Neutered/Spayed">
                                                <i class="bi bi-check-circle"></i>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($pet['microchipped']): ?>
                                            <span class="badge bg-warning me-1 mb-1" title="Microchipped">
                                                <i class="bi bi-cpu"></i>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title pet-name"><?php echo htmlspecialchars($pet['name']); ?></h5>
                                    <p class="text-muted pet-breed mb-2">
                                        <?php echo htmlspecialchars($pet['breed']); ?> • 
                                        <?php echo $pet['age']; ?> years • 
                                        <?php echo $pet['gender']; ?> • 
                                        <?php echo $pet['size']; ?>
                                    </p>
                                    <p class="card-text pet-description">
                                        <?php echo htmlspecialchars(substr($pet['description'], 0, 100)); ?>
                                        <?php if (strlen($pet['description']) > 100): ?>...<?php endif; ?>
                                    </p>
                                    
                                    <?php if ($pet['adoption_fee'] > 0): ?>
                                        <div class="mb-2">
                                            <span class="badge bg-primary">Adoption Fee: $<?php echo number_format($pet['adoption_fee'], 2); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($pet['shelter_name']); ?>
                                        </small>
                                        <div>
                                            <?php if (isLoggedIn()): ?>
                                                <button class="btn btn-outline-primary btn-sm me-2" 
                                                        onclick="toggleFavorite(<?php echo $pet['id']; ?>, this)"
                                                        title="Add to Favorites">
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
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Pet pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php
                        $start = max(1, $page - 2);
                        $end = min($total_pages, $page + 2);
                        
                        for ($i = $start; $i <= $end; $i++):
                        ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// View toggle functionality
document.getElementById('gridView').addEventListener('click', function() {
    document.getElementById('petGrid').className = 'row';
    this.classList.add('active');
    document.getElementById('listView').classList.remove('active');
});

document.getElementById('listView').addEventListener('click', function() {
    document.getElementById('petGrid').className = 'row';
    // Add list view styling
    document.querySelectorAll('.pet-card-container').forEach(container => {
        container.className = 'col-12 mb-3 pet-card-container';
        const card = container.querySelector('.pet-card');
        card.classList.add('d-md-flex');
        const img = card.querySelector('.card-img-top');
        if (img) {
            img.style.width = '200px';
            img.style.height = '200px';
            img.style.objectFit = 'cover';
        }
    });
    
    this.classList.add('active');
    document.getElementById('gridView').classList.remove('active');
});

// Auto-submit form on filter change
document.querySelectorAll('#filterForm select').forEach(select => {
    select.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});

// Search with delay
let searchTimeout;
document.querySelector('input[name="search"]').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 500);
});
</script>

<?php include 'includes/footer.php'; ?>
