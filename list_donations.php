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

// Optional search & sorting inputs
$searchTerm = trim($_GET['q'] ?? '');
$sortBy = strtolower($_GET['sort_by'] ?? 'created_at');
$sortDir = strtolower($_GET['sort_dir'] ?? 'desc');

$sortableColumns = [
    'medicine_name' => 'medicine_name',
    'type' => 'type',
    'quantity' => 'quantity',
    'expiry_date' => 'expiry_date',
    'created_at' => 'created_at'
];

$orderBy = $sortableColumns[$sortBy] ?? 'created_at';
$orderDirection = $sortDir === 'asc' ? 'ASC' : 'DESC';

try {
    $query = "SELECT id, medicine_name, type, quantity, expiry_date, `condition`, image_path, created_at, updated_at 
              FROM medicine_donations 
              WHERE user_id = ?";

    $params = [$user_id];
    $paramTypes = "i";

    if ($searchTerm !== '') {
        $query .= " AND (medicine_name LIKE ? OR type LIKE ? OR `condition` LIKE ?)";
        $like = '%' . $searchTerm . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $paramTypes .= "sss";
    }

    $query .= " ORDER BY {$orderBy} {$orderDirection}";

    $stmt = $conn->prepare($query);

    if ($searchTerm !== '') {
        $stmt->bind_param($paramTypes, ...$params);
    } else {
        $stmt->bind_param($paramTypes, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    
    $donations = [];
    while ($row = $result->fetch_assoc()) {
        $donations[] = $row;
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'donations' => $donations
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error fetching donations: ' . $e->getMessage()]);
}
?>

