<?php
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
$form_data = [
    'medicine_name' => '',
    'type' => '',
    'quantity' => '',
    'expiry_date' => '',
    'condition' => ''
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_donation'])) {
    $user_id = $_SESSION['user_id'];
    $form_data['medicine_name'] = trim($_POST['medicine_name'] ?? '');
    $form_data['type'] = $_POST['type'] ?? '';
    $form_data['quantity'] = intval($_POST['quantity'] ?? 0);
    $form_data['expiry_date'] = $_POST['expiry_date'] ?? '';
    $form_data['condition'] = $_POST['condition'] ?? '';
    
    // Validation
    if (empty($form_data['medicine_name'])) {
        $error_message = 'Medicine name is required.';
    } elseif (empty($form_data['type']) || !in_array($form_data['type'], ['Pills', 'Syrup', 'Injection', 'Drops', 'Ointment'])) {
        $error_message = 'Please select a valid medicine type.';
    } elseif ($form_data['quantity'] <= 0) {
        $error_message = 'Quantity must be greater than 0.';
    } elseif (empty($form_data['expiry_date'])) {
        $error_message = 'Expiry date is required.';
    } elseif (empty($form_data['condition']) || !in_array($form_data['condition'], ['New Sealed', 'Opened but good', 'Near Expiry'])) {
        $error_message = 'Please select a valid condition.';
    } else {
        try {
            // Verify table exists
            $table_check = $conn->query("SHOW TABLES LIKE 'medicine_donations'");
            if ($table_check->num_rows == 0) {
                $table_check->free();
                throw new Exception('Donation table not found. Please refresh the page.');
            }
            $table_check->free();
            
            // Insert donation
            $stmt = $conn->prepare("INSERT INTO medicine_donations (user_id, medicine_name, type, quantity, expiry_date, `condition`) VALUES (?, ?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                throw new Exception('Failed to prepare statement: ' . $conn->error);
            }
            
            $stmt->bind_param("ississ", $user_id, $form_data['medicine_name'], $form_data['type'], $form_data['quantity'], $form_data['expiry_date'], $form_data['condition']);
            
            if ($stmt->execute()) {
                $donation_id = $conn->insert_id;
                $stmt->close();
                $success_message = 'Donation added successfully!';
                // Clear form data
                $form_data = [
                    'medicine_name' => '',
                    'type' => '',
                    'quantity' => '',
                    'expiry_date' => '',
                    'condition' => ''
                ];
                // Redirect after 2 seconds
                header("refresh:2;url=donation_list.php");
            } else {
                $error_msg = $stmt->error ?: $conn->error;
                $stmt->close();
                throw new Exception('Failed to add donation: ' . $error_msg);
            }
        } catch (Exception $e) {
            $error_message = 'Error: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="card form-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="hero-badge text-uppercase">New Donation</span>
                        <h2 class="fw-bold mt-3">
                            <i class="fas fa-heart-pulse me-2"></i>
                            Medicine Donation Form
                        </h2>
                        <p class="text-secondary mb-0">Share your unused medicines to help others in need.</p>
                    </div>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <span><?php echo htmlspecialchars($error_message); ?></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-check-circle me-2"></i>
                            <span><?php echo htmlspecialchars($success_message); ?></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <p class="text-center">Redirecting to donation list...</p>
                    <?php else: ?>
                    
                    <form method="POST" action="" class="mt-4">
                        <div class="mb-3">
                            <label for="medicine_name" class="form-label">Medicine Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="medicine_name" name="medicine_name" 
                                   placeholder="Enter medicine name" value="<?php echo htmlspecialchars($form_data['medicine_name']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Pills" <?php echo $form_data['type'] === 'Pills' ? 'selected' : ''; ?>>Pills</option>
                                <option value="Syrup" <?php echo $form_data['type'] === 'Syrup' ? 'selected' : ''; ?>>Syrup</option>
                                <option value="Injection" <?php echo $form_data['type'] === 'Injection' ? 'selected' : ''; ?>>Injection</option>
                                <option value="Drops" <?php echo $form_data['type'] === 'Drops' ? 'selected' : ''; ?>>Drops</option>
                                <option value="Ointment" <?php echo $form_data['type'] === 'Ointment' ? 'selected' : ''; ?>>Ointment</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" 
                                   placeholder="Enter quantity" value="<?php echo htmlspecialchars($form_data['quantity']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="expiry_date" class="form-label">Expiration Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date" 
                                   value="<?php echo htmlspecialchars($form_data['expiry_date']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="condition" class="form-label">Condition <span class="text-danger">*</span></label>
                            <select class="form-select" id="condition" name="condition" required>
                                <option value="">Select Condition</option>
                                <option value="New Sealed" <?php echo $form_data['condition'] === 'New Sealed' ? 'selected' : ''; ?>>New Sealed</option>
                                <option value="Opened but good" <?php echo $form_data['condition'] === 'Opened but good' ? 'selected' : ''; ?>>Opened but good</option>
                                <option value="Near Expiry" <?php echo $form_data['condition'] === 'Near Expiry' ? 'selected' : ''; ?>>Near Expiry</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="donation_list.php" class="btn btn-outline-secondary btn-lg me-md-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" name="submit_donation" class="btn btn-gradient btn-lg">
                                <i class="fas fa-save me-2"></i>Save Donation
                            </button>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

