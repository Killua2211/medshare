<?php
/**
 * Auto-initialize medicine request tables.
 * This is used for patient-side "request medicine" flows.
 */

if (!function_exists('ensure_request_tables')) {
    function ensure_request_tables(mysqli $conn): void
    {
        // Create medicine_requests table if it doesn't exist
        $table_check = $conn->query("SHOW TABLES LIKE 'medicine_requests'");
        if ($table_check && $table_check->num_rows === 0) {
            $create = "
                CREATE TABLE medicine_requests (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    patient_id INT NOT NULL,
                    medicine_name VARCHAR(255) NOT NULL,
                    type ENUM('Pills', 'Syrup', 'Injection', 'Drops', 'Ointment', 'Other') DEFAULT 'Other',
                    quantity INT NOT NULL DEFAULT 1,
                    urgency ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
                    notes TEXT NULL,
                    status ENUM('pending', 'matched', 'fulfilled', 'cancelled') NOT NULL DEFAULT 'pending',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_patient_id (patient_id),
                    INDEX idx_status (status),
                    INDEX idx_urgency (urgency),
                    CONSTRAINT fk_medicine_requests_patient
                        FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ";

            if (!$conn->query($create)) {
                error_log('Failed to create medicine_requests table: ' . $conn->error);
            }
        }

        if ($table_check) {
            $table_check->free();
        }
    }
}


