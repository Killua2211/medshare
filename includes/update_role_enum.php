<?php
/**
 * Update users table role ENUM to include 'donor'
 */

if (!function_exists('ensure_role_enum_includes_donor')) {
    function ensure_role_enum_includes_donor(mysqli $conn): void {
        try {
            // Check current role enum values
            $result = $conn->query("SHOW COLUMNS FROM users WHERE Field = 'role'");
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $type = $row['Type'];
                
                // Check if 'donor' is already in the enum
                if (strpos($type, "'donor'") === false) {
                    // Get current enum values
                    preg_match("/ENUM\((.*)\)/", $type, $matches);
                    if (isset($matches[1])) {
                        $current_values = $matches[1];
                        // Add 'donor' after 'patient'
                        $new_values = str_replace("'patient'", "'patient','donor'", $current_values);
                        
                        // Update the column
                        $sql = "ALTER TABLE users MODIFY COLUMN role ENUM({$new_values}) NOT NULL DEFAULT 'patient'";
                        if (!$conn->query($sql)) {
                            error_log("Failed to update role enum: " . $conn->error);
                        }
                    }
                }
                $result->free();
            }
        } catch (Exception $e) {
            error_log("Error updating role enum: " . $e->getMessage());
        }
    }
}
?>

