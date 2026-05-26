<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once __DIR__ . '/includes/init_donation_tables.php';
ensure_donation_tables($conn);

if (!isset($_SESSION['user_id'])) {
    $projectFolder = basename(__DIR__);
    header("Location: /" . $projectFolder . "/login.php?login=required");
    exit();
}

header('Content-Type: application/json');

$search = trim($_GET['q'] ?? '');
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 6;
$limit = max(1, min($limit, 50));

try {
    $sql = "
        SELECT md.id, md.medicine_name, md.type, md.quantity, md.expiry_date, md.`condition`, md.image_path,
               u.username AS donor_name
        FROM medicine_donations md
        LEFT JOIN users u ON md.user_id = u.id
    ";

    $params = [];
    $types = '';

    if ($search !== '') {
        $sql .= " WHERE md.medicine_name LIKE ? OR md.type LIKE ? OR md.`condition` LIKE ? OR u.username LIKE ?";
        $like = '%' . $search . '%';
        $params = [$like, $like, $like, $like];
        $types = 'ssss';
    }

    $sql .= " ORDER BY md.created_at DESC LIMIT ?";
    $params[] = $limit;
    $types .= 'i';

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }

    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    $medicines = [];
    while ($row = $result->fetch_assoc()) {
        $medicines[] = $row;
    }

    $stmt->close();

    echo json_encode([
        'success' => true,
        'medicines' => $medicines
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

