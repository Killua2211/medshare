<?php
/**
 * Direct donation form handler (non-AJAX fallback)
 * This processes the form submission directly
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once __DIR__ . '/includes/init_donation_tables.php';
ensure_donation_tables($conn);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $projectFolder = basename(__DIR__);
    header("Location: /" . $projectFolder . "/login.php?login=required");
    exit();
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $medicine_name = trim($_POST['medicine_name'] ?? '');
    $type = $_POST['type'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 0);
    $expiry_date = $_POST['expiry_date'] ?? '';
    $condition = $_POST['condition'] ?? '';
    
    // Validation
    if (empty($medicine_name)) {
        $error_message = 'Medicine name is required.';
    } elseif (empty($type) || !in_array($type, ['Pills', 'Syrup', 'Injection', 'Drops', 'Ointment'])) {
        $error_message = 'Invalid medicine type.';
    } elseif ($quantity <= 0) {
        $error_message = 'Quantity must be greater than 0.';
    } elseif (empty($expiry_date)) {
        $error_message = 'Expiry date is required.';
    } elseif (empty($condition) || !in_array($condition, ['New Sealed', 'Opened but good', 'Near Expiry'])) {
        $error_message = 'Invalid condition.';
    } else {
        try {
            // Verify table exists
            $table_check = $conn->query("SHOW TABLES LIKE 'medicine_donations'");
            if ($table_check->num_rows == 0) {
                $table_check->free();
                throw new Exception('Donation table not found. Please refresh the page to initialize the database.');
            }
            $table_check->free();
            
            // Insert donation
            $stmt = $conn->prepare("INSERT INTO medicine_donations (user_id, medicine_name, type, quantity, expiry_date, `condition`) VALUES (?, ?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                throw new Exception('Failed to prepare statement: ' . $conn->error);
            }
            
            $stmt->bind_param("ississ", $user_id, $medicine_name, $type, $quantity, $expiry_date, $condition);
            
            if ($stmt->execute()) {
                $donation_id = $conn->insert_id;
                $stmt->close();
                $success_message = 'Donation added successfully!';
                // Redirect after 2 seconds
                header("refresh:2;url=donation_list.php");
            } else {
                $error_msg = $stmt->error ?: $conn->error;
                $stmt->close();
                throw new Exception('Failed to add donation: ' . $error_msg);
            }
        } catch (Exception $e) {
            $error_message = 'Error adding donation: ' . $e->getMessage();
        }
    }
}

// If there's an error or we need to show the form again, redirect back
if ($error_message) {
    $_SESSION['donation_error'] = $error_message;
    $_SESSION['donation_form_data'] = $_POST;
    header("Location: donation_form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Processing Donation...</title>
    <meta http-equiv="refresh" content="2;url=donation_list.php">
</head>
<body>
    <?php if ($success_message): ?>
        <div style="text-align: center; padding: 50px;">
            <h2 style="color: green;">✓ <?php echo htmlspecialchars($success_message); ?></h2>
            <p>Redirecting to donation list...</p>
        </div>
    <?php endif; ?>
</body>
</html>

