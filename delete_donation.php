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

if ($donation_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid donation ID.']);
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
    
    // Delete donation
    $stmt = $conn->prepare("DELETE FROM medicine_donations WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $donation_id, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Donation deleted successfully.'
        ]);
    } else {
        throw new Exception('Failed to delete donation.');
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error deleting donation: ' . $e->getMessage()]);
}

$conn->close();
?>

