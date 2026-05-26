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

$user_id = $_SESSION['user_id'];
$donation_id = intval($_GET['id'] ?? 0);

if ($donation_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid donation ID.']);
    exit;
}

try {
    // Use backticks for 'condition' as it's a MySQL reserved word
    $stmt = $conn->prepare("SELECT id, medicine_name, type, quantity, expiry_date, `condition`, image_path FROM medicine_donations WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $donation_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Donation not found.']);
        $stmt->close();
        exit;
    }
    
    $donation = $result->fetch_assoc();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'donation' => $donation
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error fetching donation: ' . $e->getMessage()]);
}
?>

