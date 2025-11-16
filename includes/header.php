<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">
    
    <meta name="description" content="Find your perfect companion through our pet adoption platform">
    <meta name="keywords" content="pet adoption, dogs, cats, animal shelter, pet care">
</head>
<body class="<?php echo isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark-theme' : 'light-theme'; ?>">

<!-- Desktop Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm d-none d-lg-block">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="<?php echo SITE_URL; ?>">
            <i class="bi bi-heart-fill me-2"></i>PetCare
        </a>
        
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="<?php echo SITE_URL; ?>">Home</a>
            <a class="nav-link" href="<?php echo SITE_URL; ?>/pets.php">Browse Pets</a>
            <a class="nav-link" href="<?php echo SITE_URL; ?>/services.php">Services</a>
            <a class="nav-link" href="<?php echo SITE_URL; ?>/donate.php">Donate</a>
            
            <?php if (isLoggedIn()): ?>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_name']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/profile.php">Profile</a></li>
                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/applications.php">My Applications</a></li>
                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/bookings.php">Bookings</a></li>
                        <?php if (isAdmin()): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin">Admin Dashboard</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/auth/logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/auth/login.php">Login</a>
                <a class="btn btn-primary ms-2" href="<?php echo SITE_URL; ?>/auth/signup.php">Sign Up</a>
            <?php endif; ?>
            
            <!-- Theme Toggle -->
            <button class="btn btn-outline-secondary ms-2" onclick="toggleTheme()">
                <i class="bi bi-moon-fill" id="theme-icon"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Header -->
<div class="mobile-header d-lg-none bg-white shadow-sm">
    <div class="container-fluid p-3">
        <div class="d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold text-primary" href="<?php echo SITE_URL; ?>">
                <i class="bi bi-heart-fill me-2"></i>PetCare
            </a>
            
            <div class="d-flex align-items-center">
                <!-- Theme Toggle -->
                <button class="btn btn-outline-secondary btn-sm me-2" onclick="toggleTheme()">
                    <i class="bi bi-moon-fill" id="theme-icon-mobile"></i>
                </button>
                
                <!-- Profile/Login -->
                <?php if (isLoggedIn()): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/auth/logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-primary btn-sm" href="<?php echo SITE_URL; ?>/auth/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Bottom Navigation -->
<?php if (isLoggedIn()): ?>
<div class="mobile-bottom-nav d-lg-none">
    <div class="container-fluid">
        <div class="row text-center">
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="bi bi-house-fill"></i>
                    <span>Home</span>
                </a>
            </div>
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>/pets.php" class="nav-item <?php echo strpos($_SERVER['PHP_SELF'], 'pets') !== false ? 'active' : ''; ?>">
                    <i class="bi bi-search"></i>
                    <span>Pets</span>
                </a>
            </div>
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>/applications.php" class="nav-item <?php echo strpos($_SERVER['PHP_SELF'], 'applications') !== false ? 'active' : ''; ?>">
                    <i class="bi bi-file-text-fill"></i>
                    <span>Applications</span>
                </a>
            </div>
            <div class="col-3">
                <a href="<?php echo SITE_URL; ?>/profile.php" class="nav-item <?php echo strpos($_SERVER['PHP_SELF'], 'profile') !== false ? 'active' : ''; ?>">
                    <i class="bi bi-person-fill"></i>
                    <span>Profile</span>
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function toggleTheme() {
    const body = document.body;
    const isDark = body.classList.contains('dark-theme');
    
    if (isDark) {
        body.classList.remove('dark-theme');
        body.classList.add('light-theme');
        document.cookie = 'theme=light; path=/; max-age=31536000';
        document.getElementById('theme-icon').className = 'bi bi-moon-fill';
        if (document.getElementById('theme-icon-mobile')) {
            document.getElementById('theme-icon-mobile').className = 'bi bi-moon-fill';
        }
    } else {
        body.classList.remove('light-theme');
        body.classList.add('dark-theme');
        document.cookie = 'theme=dark; path=/; max-age=31536000';
        document.getElementById('theme-icon').className = 'bi bi-sun-fill';
        if (document.getElementById('theme-icon-mobile')) {
            document.getElementById('theme-icon-mobile').className = 'bi bi-sun-fill';
        }
    }
}

// Set initial theme icon
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.body.classList.contains('dark-theme');
    const iconClass = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    
    if (document.getElementById('theme-icon')) {
        document.getElementById('theme-icon').className = iconClass;
    }
    if (document.getElementById('theme-icon-mobile')) {
        document.getElementById('theme-icon-mobile').className = iconClass;
    }
});
</script>
