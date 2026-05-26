<?php
/**
 * Auto-initialize donation system tables
 * This file is included by donation-related pages to ensure tables exist
 */

require_once __DIR__ . '/update_role_enum.php';

if (!function_exists('ensure_donation_tables')) {
    function ensure_donation_tables($conn) {
        // Ensure role enum includes 'donor'
        ensure_role_enum_includes_donor($conn);
        // Check and add full_name column
        $columns_check = $conn->query("SHOW COLUMNS FROM users LIKE 'full_name'");
        if ($columns_check->num_rows == 0) {
            $conn->query("ALTER TABLE users ADD COLUMN full_name VARCHAR(255) DEFAULT NULL AFTER username");
            // Update existing records
            $conn->query("UPDATE users SET full_name = username WHERE (full_name IS NULL OR full_name = '') AND username IS NOT NULL");
        }
        $columns_check->free();

        // Check and add phone column
        $columns_check = $conn->query("SHOW COLUMNS FROM users LIKE 'phone'");
        if ($columns_check->num_rows == 0) {
            $conn->query("ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER email");
        }
        $columns_check->free();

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
                image_path VARCHAR(500) DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_user_id (user_id),
                INDEX idx_expiry_date (expiry_date),
                INDEX idx_condition (`condition`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            if (!$conn->query($create_table)) {
                // If foreign key fails, try without it first, then add it
                $create_table_no_fk = "CREATE TABLE medicine_donations (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    medicine_name VARCHAR(255) NOT NULL,
                    type ENUM('Pills', 'Syrup', 'Injection', 'Drops', 'Ointment') NOT NULL,
                    quantity INT NOT NULL DEFAULT 1,
                    expiry_date DATE NOT NULL,
                    `condition` ENUM('New Sealed', 'Opened but good', 'Near Expiry') NOT NULL,
                    image_path VARCHAR(500) DEFAULT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_user_id (user_id),
                    INDEX idx_expiry_date (expiry_date),
                    INDEX idx_condition (`condition`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
                
                if (!$conn->query($create_table_no_fk)) {
                    error_log("Failed to create medicine_donations table: " . $conn->error);
                } else {
                    // Try to add foreign key after table creation
                    $conn->query("ALTER TABLE medicine_donations ADD CONSTRAINT fk_medicine_donations_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
                }
            }
        } else {
            // Table exists - check if image_path column exists
            $columns_check = $conn->query("SHOW COLUMNS FROM medicine_donations LIKE 'image_path'");
            if ($columns_check->num_rows == 0) {
                $conn->query("ALTER TABLE medicine_donations ADD COLUMN image_path VARCHAR(500) DEFAULT NULL AFTER `condition`");
            }
            $columns_check->free();
        }
        $table_check->free();
        
        // Create uploads directory if it doesn't exist
        $upload_dir = __DIR__ . '/../uploads/donations/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
    }
}
?>

