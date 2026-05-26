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
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = strtolower(trim($_POST['role'] ?? 'patient'));
$allowed_roles = ['patient', 'donor'];
if (!in_array($role, $allowed_roles, true)) {
    $role = 'patient';
}

$disease = trim($_POST['disease'] ?? '');
if ($disease === '') {
    $disease = null;
}
$password = $_POST['password'] ?? '';

// Validation
if (empty($full_name) || empty($email)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Full name and email are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
    exit;
}

// Password validation if provided
if (!empty($password) && (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password))) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters and include a number and uppercase letter.']);
    exit;
}

try {
    // Check if email is already taken by another user
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $check_stmt->bind_param("si", $email, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email already exists.']);
        $check_stmt->close();
        exit;
    }
    $check_stmt->close();
    
    // Update account with or without password
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, role = ?, disease = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $full_name, $email, $role, $disease, $hashed_password, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, role = ?, disease = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $full_name, $email, $role, $disease, $user_id);
    }
    
    if ($stmt->execute()) {
        // Update session data
        $_SESSION['username'] = $full_name;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;
        
        echo json_encode([
            'success' => true,
            'message' => 'Account updated successfully.'
        ]);
    } else {
        throw new Exception('Failed to update account.');
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error updating account: ' . $e->getMessage()]);
}
?>

