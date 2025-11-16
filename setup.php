<?php
/**
 * PetCare Setup Script
 * Run this file once to set up the database and initial configuration
 */

// Check if already set up
if (file_exists('config/.setup_complete')) {
    die('Setup already completed. Delete config/.setup_complete to run setup again.');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = $_POST['db_host'] ?? 'localhost';
    $db_name = $_POST['db_name'] ?? 'petcare_db';
    $db_user = $_POST['db_user'] ?? 'root';
    $db_pass = $_POST['db_pass'] ?? '';
    
    try {
        // Create database connection
        $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
        $pdo->exec("USE `$db_name`");
        
        // Read and execute schema
        $schema = file_get_contents('database/schema.sql');
        $statements = explode(';', $schema);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        // Create uploads directory
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }
        if (!is_dir('uploads/pets')) {
            mkdir('uploads/pets', 0755, true);
        }
        
        // Create setup complete marker
        file_put_contents('config/.setup_complete', date('Y-m-d H:i:s'));
        
        $success = 'Setup completed successfully! You can now use the application.';
        
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    } catch (Exception $e) {
        $error = 'Setup error: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare Setup</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow mt-5">
                    <div class="card-header bg-primary text-white text-center">
                        <h3><i class="bi bi-heart-fill me-2"></i>PetCare Setup</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success); ?>
                                <div class="mt-3">
                                    <a href="index.php" class="btn btn-primary">Go to Application</a>
                                    <a href="admin" class="btn btn-outline-primary">Admin Panel</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Configure your database connection and set up the application.</p>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Database Host</label>
                                    <input type="text" class="form-control" name="db_host" value="localhost" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Database Name</label>
                                    <input type="text" class="form-control" name="db_name" value="petcare_db" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Database Username</label>
                                    <input type="text" class="form-control" name="db_user" value="root" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Database Password</label>
                                    <input type="password" class="form-control" name="db_pass" placeholder="Leave empty for XAMPP default">
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-gear me-2"></i>Setup Database
                                    </button>
                                </div>
                            </form>
                            
                            <div class="mt-4">
                                <h6>Default Admin Account:</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><strong>Email:</strong> admin@petcare.com</li>
                                    <li><strong>Password:</strong> password</li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        Make sure XAMPP Apache and MySQL services are running
                    </small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
