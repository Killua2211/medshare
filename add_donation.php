<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once __DIR__ . '/includes/init_donation_tables.php';
ensure_donation_tables($conn);

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display, but log
ini_set('log_errors', 1);

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$medicine_name = trim($_POST['medicine_name'] ?? '');
$type = $_POST['type'] ?? '';
$quantity = intval($_POST['quantity'] ?? 0);
$expiry_date = $_POST['expiry_date'] ?? '';
$condition = $_POST['condition'] ?? '';
$image_path = null;

// Handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/uploads/donations/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (in_array($file_extension, $allowed_extensions)) {
        $file_name = uniqid('donation_', true) . '.' . $file_extension;
        $target_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $image_path = 'uploads/donations/' . $file_name;
        }
    }
}

// Validation
if (empty($medicine_name)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Medicine name is required.']);
    exit;
}

$allowed_types = ['Pills', 'Syrup', 'Injection', 'Drops', 'Ointment'];
if (!in_array($type, $allowed_types)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid medicine type.']);
    exit;
}

if ($quantity <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Quantity must be greater than 0.']);
    exit;
}

if (empty($expiry_date)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Expiry date is required.']);
    exit;
}

$allowed_conditions = ['New Sealed', 'Opened but good', 'Near Expiry'];
if (!in_array($condition, $allowed_conditions)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid condition.']);
    exit;
}

try {
    // Verify table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'medicine_donations'");
    if ($table_check->num_rows == 0) {
        $table_check->free();
        throw new Exception('Donation table not found. Please refresh the page to initialize the database.');
    }
    $table_check->free();
    
    // Use backticks for 'condition' as it's a MySQL reserved word
    $stmt = $conn->prepare("INSERT INTO medicine_donations (user_id, medicine_name, type, quantity, expiry_date, `condition`, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->bind_param("ississs", $user_id, $medicine_name, $type, $quantity, $expiry_date, $condition, $image_path);
    
    if ($stmt->execute()) {
        $donation_id = $conn->insert_id;
        $stmt->close();
        echo json_encode([
            'success' => true,
            'message' => 'Donation added successfully.',
            'donation_id' => $donation_id
        ]);
    } else {
        $error_msg = $stmt->error ?: $conn->error;
        $stmt->close();
        throw new Exception('Failed to add donation: ' . $error_msg);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error adding donation: ' . $e->getMessage()]);
}
?>

