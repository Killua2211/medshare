<?php
/**
 * Debug Donation Submission
 * Test if donation can be added directly
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once __DIR__ . '/includes/init_donation_tables.php';

// Initialize tables
ensure_donation_tables($conn);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Debug Donation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; margin: 5px 0; }
        .error { color: red; margin: 5px 0; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Debug Donation System</h1>
    
    <?php
    if (!isset($_SESSION['user_id'])) {
        echo "<p class='error'>You must be logged in to test donations.</p>";
        echo "<p><a href='login.php'>Login here</a></p>";
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    echo "<p><strong>Logged in as User ID:</strong> $user_id</p>";
    
    // Test table existence
    $table_check = $conn->query("SHOW TABLES LIKE 'medicine_donations'");
    if ($table_check->num_rows == 0) {
        echo "<p class='error'>medicine_donations table does not exist!</p>";
        echo "<p>Attempting to create...</p>";
        ensure_donation_tables($conn);
        $table_check = $conn->query("SHOW TABLES LIKE 'medicine_donations'");
        if ($table_check->num_rows == 0) {
            echo "<p class='error'>Failed to create table: " . $conn->error . "</p>";
        } else {
            echo "<p class='success'>Table created successfully!</p>";
        }
    } else {
        echo "<p class='success'>medicine_donations table exists</p>";
    }
    $table_check->free();
    
    // Test insert
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_insert'])) {
        $medicine_name = 'Test Medicine';
        $type = 'Pills';
        $quantity = 10;
        $expiry_date = date('Y-m-d', strtotime('+1 year'));
        $condition = 'New Sealed';
        
        echo "<h2>Testing Insert</h2>";
        echo "<pre>";
        echo "Medicine Name: $medicine_name\n";
        echo "Type: $type\n";
        echo "Quantity: $quantity\n";
        echo "Expiry Date: $expiry_date\n";
        echo "Condition: $condition\n";
        echo "User ID: $user_id\n";
        echo "</pre>";
        
        try {
            $stmt = $conn->prepare("INSERT INTO medicine_donations (user_id, medicine_name, type, quantity, expiry_date, `condition`) VALUES (?, ?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $conn->error);
            }
            
            $stmt->bind_param("ississ", $user_id, $medicine_name, $type, $quantity, $expiry_date, $condition);
            
            if ($stmt->execute()) {
                $donation_id = $conn->insert_id;
                echo "<p class='success'>✓ Test donation inserted successfully! ID: $donation_id</p>";
            } else {
                throw new Exception('Execute failed: ' . $stmt->error);
            }
            
            $stmt->close();
        } catch (Exception $e) {
            echo "<p class='error'>✗ Error: " . $e->getMessage() . "</p>";
        }
    }
    
    // Show existing donations
    $result = $conn->query("SELECT COUNT(*) as count FROM medicine_donations WHERE user_id = $user_id");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p><strong>Your donations count:</strong> " . $row['count'] . "</p>";
    }
    ?>
    
    <form method="POST">
        <button type="submit" name="test_insert" class="btn">Test Insert Donation</button>
    </form>
    
    <p><a href="donation_form.php">← Back to Donation Form</a></p>
</body>
</html>

