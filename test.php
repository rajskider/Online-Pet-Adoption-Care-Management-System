<?php
echo "<h1>PetCare Test Page</h1>";
echo "<p>If you can see this, PHP is working!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";

// Test database connection
try {
    require_once 'config/database.php';
    $db = new Database();
    $conn = $db->getConnection();
    echo "<p style='color: green;'>✅ Database connection: SUCCESS</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database connection: FAILED - " . $e->getMessage() . "</p>";
}

echo "<h3>Available Pages:</h3>";
echo "<ul>";
echo "<li><a href='index.php'>Home Page</a></li>";
echo "<li><a href='pets.php'>Browse Pets</a></li>";
echo "<li><a href='services.php'>Services</a></li>";
echo "<li><a href='donate.php'>Donate</a></li>";
echo "<li><a href='applications.php'>My Applications</a> (requires login)</li>";
echo "<li><a href='bookings.php'>My Bookings</a> (requires login)</li>";
echo "<li><a href='auth/login.php'>Login</a></li>";
echo "<li><a href='auth/signup.php'>Sign Up</a></li>";
echo "<li><a href='admin/'>Admin Panel</a> (requires admin login)</li>";
echo "<li><a href='setup.php'>Setup Database</a></li>";
echo "</ul>";

echo "<h3>Troubleshooting:</h3>";
echo "<ol>";
echo "<li>Make sure XAMPP Apache and MySQL are running</li>";
echo "<li>Access via: <code>http://localhost/PET/</code></li>";
echo "<li>Run setup first: <code>http://localhost/PET/setup.php</code></li>";
echo "<li>Check XAMPP control panel for any errors</li>";
echo "</ol>";
?>
