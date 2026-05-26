<?php
/**
 * Initialize Donation System
 * Run this file once to create necessary database tables and columns
 * This can be accessed via browser or command line
 */

require_once 'db.php';
require_once __DIR__ . '/includes/update_role_enum.php';

$errors = [];
$success = [];

// Update role enum to include 'donor'
try {
    ensure_role_enum_includes_donor($conn);
    $success[] = "Updated role ENUM to include 'donor'";
} catch (Exception $e) {
    $errors[] = "Failed to update role ENUM: " . $e->getMessage();
}

// Check and add full_name column
$columns_check = $conn->query("SHOW COLUMNS FROM users LIKE 'full_name'");
if ($columns_check->num_rows == 0) {
    if ($conn->query("ALTER TABLE users ADD COLUMN full_name VARCHAR(255) DEFAULT NULL AFTER username")) {
        $success[] = "Added 'full_name' column to users table";
    } else {
        $errors[] = "Failed to add 'full_name' column: " . $conn->error;
    }
} else {
    $success[] = "'full_name' column already exists";
}
$columns_check->free();

// Check and add phone column
$columns_check = $conn->query("SHOW COLUMNS FROM users LIKE 'phone'");
if ($columns_check->num_rows == 0) {
    if ($conn->query("ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER email")) {
        $success[] = "Added 'phone' column to users table";
    } else {
        $errors[] = "Failed to add 'phone' column: " . $conn->error;
    }
} else {
    $success[] = "'phone' column already exists";
}
$columns_check->free();

// Update full_name from username if full_name is NULL
$conn->query("UPDATE users SET full_name = username WHERE (full_name IS NULL OR full_name = '') AND username IS NOT NULL");

// Check and create medicine_donations table
$table_check = $conn->query("SHOW TABLES LIKE 'medicine_donations'");
if ($table_check->num_rows == 0) {
    $create_table = "CREATE TABLE medicine_donations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        medicine_name VARCHAR(255) NOT NULL,
        type ENUM('Pills', 'Syrup', 'Injection', 'Drops', 'Ointment') NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        expiry_date DATE NOT NULL,
        `condition` ENUM('New Sealed', 'Opened but good', 'Near Expiry') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_expiry_date (expiry_date),
        INDEX idx_condition (`condition`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($create_table)) {
        $success[] = "Created 'medicine_donations' table";
    } else {
        $errors[] = "Failed to create 'medicine_donations' table: " . $conn->error;
    }
} else {
    $success[] = "'medicine_donations' table already exists";
}
$table_check->free();

// Output results
if (php_sapi_name() === 'cli') {
    // Command line output
    echo "=== Donation System Initialization ===\n\n";
    if (!empty($success)) {
        echo "SUCCESS:\n";
        foreach ($success as $msg) {
            echo "  ✓ $msg\n";
        }
        echo "\n";
    }
    if (!empty($errors)) {
        echo "ERRORS:\n";
        foreach ($errors as $msg) {
            echo "  ✗ $msg\n";
        }
        echo "\n";
    }
    echo "Initialization complete!\n";
} else {
    // Web output
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Initialize Donation System</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
            .success { color: green; margin: 5px 0; }
            .error { color: red; margin: 5px 0; }
            h1 { color: #333; }
        </style>
    </head>
    <body>
        <h1>Donation System Initialization</h1>
        <?php if (!empty($success)): ?>
            <h2>Success:</h2>
            <ul>
                <?php foreach ($success as $msg): ?>
                    <li class="success">✓ <?php echo htmlspecialchars($msg); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <h2>Errors:</h2>
            <ul>
                <?php foreach ($errors as $msg): ?>
                    <li class="error">✗ <?php echo htmlspecialchars($msg); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p><a href="index.php">← Back to Home</a></p>
    </body>
    </html>
    <?php
}
?>

