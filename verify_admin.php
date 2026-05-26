<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

$status_message = '';
$error = '';

$token = $_GET['token'] ?? '';

if ($token === '') {
    $error = 'Verification token is missing.';
} else {
    $token = trim($token);

    $table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
    if ($table_check->num_rows === 0) {
        $error = 'Admin table not found. Please run database_schema.sql first.';
    } else {
        $select_stmt = $conn->prepare("SELECT id, email_verified FROM admin_users WHERE verification_token = ? LIMIT 1");
        if ($select_stmt) {
            $select_stmt->bind_param("s", $token);
            $select_stmt->execute();
            $result = $select_stmt->get_result();

            if ($result->num_rows === 1) {
                $admin = $result->fetch_assoc();
                if ((int)$admin['email_verified'] === 1) {
                    $status_message = 'Your admin email is already verified. You can log in now.';
                } else {
                    $update_stmt = $conn->prepare("UPDATE admin_users SET email_verified = 1, verification_token = NULL WHERE id = ?");
                    if ($update_stmt) {
                        $update_stmt->bind_param("i", $admin['id']);
                        $update_stmt->execute();

                        if ($update_stmt->affected_rows === 1) {
                            $status_message = 'Email verified successfully! You can now log into the admin dashboard.';
                        } else {
                            $error = 'Unable to verify your account. Please try again.';
                        }
                        $update_stmt->close();
                    } else {
                        $error = 'Database error: ' . $conn->error;
                    }
                }
            } else {
                $error = 'Invalid or expired verification token.';
            }
            $select_stmt->close();
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    }
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-xl-6">
                <div class="card form-card p-4 p-md-5 text-center">
                    <span class="hero-badge text-uppercase">Verify Access</span>
                    <h2 class="fw-bold mt-3"><i class="fas fa-envelope-open-text me-2"></i>Verify Admin Email</h2>
                    <p class="text-secondary mb-4">Activate your MedShare administrator access to continue managing donations.</p>

                    <?php if ($status_message): ?>
                        <div class="alert alert-success d-flex align-items-center justify-content-center" data-auto-dismiss="true">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo htmlspecialchars($status_message); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger d-flex align-items-center justify-content-center" data-auto-dismiss="true">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                        <a href="admin_login.php" class="btn btn-gradient px-4">
                            <i class="fas fa-sign-in-alt me-2"></i> Go to Admin Login
                        </a>
                        <a href="admin_register.php" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-user-plus me-2"></i> Back to Signup
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>


