<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once __DIR__ . '/includes/init_donation_tables.php';
ensure_donation_tables($conn);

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
$donation_id = intval($_POST['donation_id'] ?? 0);
$medicine_name = trim($_POST['medicine_name'] ?? '');
$type = $_POST['type'] ?? '';
$quantity = intval($_POST['quantity'] ?? 0);
$expiry_date = $_POST['expiry_date'] ?? '';
$condition = $_POST['condition'] ?? '';
$image_path = null;

// Handle image upload if new image is provided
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
            // Delete old image if exists
            $old_stmt = $conn->prepare("SELECT image_path FROM medicine_donations WHERE id = ?");
            $old_stmt->bind_param("i", $donation_id);
            $old_stmt->execute();
            $old_result = $old_stmt->get_result();
            if ($old_row = $old_result->fetch_assoc() && $old_row['image_path']) {
                $old_image = __DIR__ . '/' . $old_row['image_path'];
                if (file_exists($old_image)) {
                    unlink($old_image);
                }
            }
            $old_stmt->close();
            
            $image_path = 'uploads/donations/' . $file_name;
        }
    }
} else {
    // Keep existing image
    $old_stmt = $conn->prepare("SELECT image_path FROM medicine_donations WHERE id = ?");
    $old_stmt->bind_param("i", $donation_id);
    $old_stmt->execute();
    $old_result = $old_stmt->get_result();
    if ($old_row = $old_result->fetch_assoc()) {
        $image_path = $old_row['image_path'];
    }
    $old_stmt->close();
}

// Validation
if ($donation_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid donation ID.']);
    exit;
}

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
    // Check if donation belongs to user
    $check_stmt = $conn->prepare("SELECT id FROM medicine_donations WHERE id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $donation_id, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Donation not found or access denied.']);
        $check_stmt->close();
        exit;
    }
    $check_stmt->close();
    
    // Update donation (use backticks for 'condition' as it's a MySQL reserved word)
    $stmt = $conn->prepare("UPDATE medicine_donations SET medicine_name = ?, type = ?, quantity = ?, expiry_date = ?, `condition` = ?, image_path = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssisssii", $medicine_name, $type, $quantity, $expiry_date, $condition, $image_path, $donation_id, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Donation updated successfully.'
        ]);
    } else {
        throw new Exception('Failed to update donation.');
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error updating donation: ' . $e->getMessage()]);
}

$conn->close();
?>

