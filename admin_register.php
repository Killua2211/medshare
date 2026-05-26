<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';
require_once __DIR__ . '/includes/schema_helper.php';
ensure_admin_extended_schema($conn);

$success_message = '';
$error = '';
$form_data = [
    'username' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $form_data['username'] = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($form_data['username']) || empty($password)) {
        $error = 'Username and password are required.';
    } elseif (strlen($form_data['username']) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        $table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
        if ($table_check->num_rows === 0) {
            $error = 'Admin table not found. Please run database_schema.sql first.';
        } else {
            $check_stmt = $conn->prepare("SELECT id FROM admin_users WHERE username = ? LIMIT 1");
            if ($check_stmt) {
                $check_stmt->bind_param("s", $form_data['username']);
                $check_stmt->execute();
                $check_stmt->store_result();

                if ($check_stmt->num_rows > 0) {
                    $error = 'An admin with this username already exists.';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    // Generate a placeholder email since email field is required in database
                    $placeholder_email = $form_data['username'] . '@medshare.local';
                    
                    // Check if placeholder email already exists, if so, add a number
                    $email_check = $conn->prepare("SELECT id FROM admin_users WHERE email = ? LIMIT 1");
                    $counter = 1;
                    $final_email = $placeholder_email;
                    if ($email_check) {
                        do {
                            $email_check->bind_param("s", $final_email);
                            $email_check->execute();
                            $email_result = $email_check->get_result();
                            if ($email_result->num_rows > 0) {
                                $final_email = $form_data['username'] . $counter . '@medshare.local';
                                $counter++;
                            } else {
                                break;
                            }
                        } while (true);
                        $email_check->close();
                    }

                    $insert_stmt = $conn->prepare("INSERT INTO admin_users (username, email, password, gender, email_verified) VALUES (?, ?, ?, 'not_specified', 1)");
                    if ($insert_stmt) {
                        $insert_stmt->bind_param("sss", $form_data['username'], $final_email, $hash);
                        if ($insert_stmt->execute()) {
                            $success_message = 'Registration successful! You can now login with your username and password.';
                            $form_data = ['username' => ''];
                        } else {
                            $error = 'Failed to create admin account. Please try again.';
                        }
                        $insert_stmt->close();
                    } else {
                        $error = 'Database error: ' . $conn->error;
                    }
                }
                $check_stmt->close();
            } else {
                $error = 'Database error: ' . $conn->error;
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="card form-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="hero-badge text-uppercase">Admin Sign Up</span>
                        <h2 class="fw-bold mt-3"><i class="fas fa-user-shield me-2"></i>Create a MedShare admin account</h2>
                        <p class="text-secondary mb-0">Enter your username and password to create an admin account.</p>
                    </div>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $success_message; ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="post" novalidate class="mt-4">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control" placeholder="Choose a username"
                                value="<?php echo htmlspecialchars($form_data['username']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Enter your password (min 6 characters)" required>
                        </div>

                        <button type="submit" name="register" class="btn btn-gradient w-100 py-3 mt-4">
                            <i class="fas fa-user-plus me-2"></i> Register Admin
                        </button>
                    </form>

                    <div class="text-center mt-4 text-secondary">
                        <p class="mb-0">Already an admin? <a href="admin_login.php" class="fw-semibold">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>