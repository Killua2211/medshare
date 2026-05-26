<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once __DIR__ . '/includes/init_request_tables.php';
ensure_request_tables($conn);

// Only patients can request medicine
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'patient') {
    $projectFolder = basename(__DIR__);
    header("Location: /" . $projectFolder . "/login.php?login=required");
    exit();
}

$success_message = '';
$error_message = '';

$form_data = [
    'medicine_name' => '',
    'type'          => '',
    'quantity'      => '',
    'urgency'       => 'Medium',
    'notes'         => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $patient_id = (int) $_SESSION['user_id'];
    $form_data['medicine_name'] = trim($_POST['medicine_name'] ?? '');
    $form_data['type']          = $_POST['type'] ?? '';
    $form_data['quantity']      = (int) ($_POST['quantity'] ?? 0);
    $form_data['urgency']       = $_POST['urgency'] ?? 'Medium';
    $form_data['notes']         = trim($_POST['notes'] ?? '');

    $allowed_types   = ['Pills', 'Syrup', 'Injection', 'Drops', 'Ointment', 'Other'];
    $allowed_urgency = ['Low', 'Medium', 'High'];

    if ($form_data['medicine_name'] === '') {
        $error_message = 'Medicine name is required.';
    } elseif (!in_array($form_data['type'], $allowed_types, true)) {
        $error_message = 'Please select a valid medicine type.';
    } elseif ($form_data['quantity'] <= 0) {
        $error_message = 'Quantity must be greater than 0.';
    } elseif (!in_array($form_data['urgency'], $allowed_urgency, true)) {
        $error_message = 'Please select a valid urgency level.';
    } else {
        try {
            $stmt = $conn->prepare("
                INSERT INTO medicine_requests (patient_id, medicine_name, type, quantity, urgency, notes)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            if (!$stmt) {
                throw new Exception('Failed to prepare statement: ' . $conn->error);
            }

            $stmt->bind_param(
                'ississ',
                $patient_id,
                $form_data['medicine_name'],
                $form_data['type'],
                $form_data['quantity'],
                $form_data['urgency'],
                $form_data['notes']
            );

            if ($stmt->execute()) {
                $stmt->close();
                $success_message = 'Your medicine request has been submitted!';
                $form_data = [
                    'medicine_name' => '',
                    'type'          => '',
                    'quantity'      => '',
                    'urgency'       => 'Medium',
                    'notes'         => ''
                ];
            } else {
                $error = $stmt->error ?: $conn->error;
                $stmt->close();
                throw new Exception('Failed to submit request: ' . $error);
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
                        <span class="hero-badge text-uppercase">Request Medicine</span>
                        <h2 class="fw-bold mt-3">
                            <i class="fas fa-prescription-bottle-medical me-2"></i>
                            Medicine Request Form
                        </h2>
                        <p class="text-secondary mb-0">Tell us what medicine you need so NGOs and pharmacies can match your request.</p>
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
                    <?php endif; ?>

                    <form method="POST" action="" class="mt-4">
                        <div class="mb-3">
                            <label for="medicine_name" class="form-label">Medicine Name <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control"
                                id="medicine_name"
                                name="medicine_name"
                                placeholder="e.g., Metformin 500mg"
                                value="<?php echo htmlspecialchars($form_data['medicine_name']); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select id="type" name="type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="Pills" <?php echo $form_data['type'] === 'Pills' ? 'selected' : ''; ?>>Pills</option>
                                <option value="Syrup" <?php echo $form_data['type'] === 'Syrup' ? 'selected' : ''; ?>>Syrup</option>
                                <option value="Injection" <?php echo $form_data['type'] === 'Injection' ? 'selected' : ''; ?>>Injection</option>
                                <option value="Drops" <?php echo $form_data['type'] === 'Drops' ? 'selected' : ''; ?>>Drops</option>
                                <option value="Ointment" <?php echo $form_data['type'] === 'Ointment' ? 'selected' : ''; ?>>Ointment</option>
                                <option value="Other" <?php echo $form_data['type'] === 'Other' ? 'selected' : ''; ?>>Other / Not sure</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity Needed <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                class="form-control"
                                id="quantity"
                                name="quantity"
                                min="1"
                                placeholder="Enter quantity"
                                value="<?php echo htmlspecialchars($form_data['quantity']); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="urgency" class="form-label">Urgency <span class="text-danger">*</span></label>
                            <select id="urgency" name="urgency" class="form-select" required>
                                <option value="Low" <?php echo $form_data['urgency'] === 'Low' ? 'selected' : ''; ?>>Low</option>
                                <option value="Medium" <?php echo $form_data['urgency'] === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="High" <?php echo $form_data['urgency'] === 'High' ? 'selected' : ''; ?>>High</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label">Additional Details (optional)</label>
                            <textarea
                                id="notes"
                                name="notes"
                                class="form-control"
                                rows="4"
                                placeholder="Doctor prescription details, brand alternatives, or timing needs..."
                            ><?php echo htmlspecialchars($form_data['notes']); ?></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="dashboards/patient_dashboard.php" class="btn btn-outline-secondary btn-lg me-md-2">
                                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                            </a>
                            <button type="submit" name="submit_request" class="btn btn-gradient btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>


