<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';
require_once __DIR__ . '/includes/schema_helper.php';
ensure_admin_extended_schema($conn);

// Redirect if already logged in
if(isset($_SESSION['admin'])) {
    $projectFolder = basename(__DIR__);
    header("Location: /" . $projectFolder . "/dashboards/admin_dashboard.php");
    exit();
}

$error = '';
$success = '';

if(isset($_SESSION['oauth_error'])) {
    $error = $_SESSION['oauth_error'];
    unset($_SESSION['oauth_error']);
}

if(isset($_SESSION['oauth_success'])) {
    $success = $_SESSION['oauth_success'];
    unset($_SESSION['oauth_success']);
}

if(isset($_SESSION['verified_success'])) {
    $success = $_SESSION['verified_success'];
    unset($_SESSION['verified_success']);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if(empty($username) || empty($password)) {
        $error = "Please fill in all fields!";
    } else {
        // Check if admin_users table exists
        $table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
        if($table_check->num_rows == 0) {
            $error = "Admin table not found. Please run database_schema.sql first!";
        } else {
            $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
            if($stmt) {
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if($result->num_rows == 1){
                    $admin = $result->fetch_assoc();
                    $default_password = 'admin123';
                    $needs_reset = false;
                    
                    // Check if password hash exists or is invalid
                    if(empty($admin['password'])) {
                        $needs_reset = true;
                    } else {
                        // Try to verify password
                        if(!password_verify($password, $admin['password'])) {
                            // If password doesn't match and user is trying default password, reset it
                            if($password === $default_password && $username === 'admin') {
                                $needs_reset = true;
                            }
                        }
                    }
                    
                    // Reset password if needed
                    if($needs_reset) {
                        $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
                        $update_stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                        $update_stmt->bind_param("si", $hashed_password, $admin['id']);
                        $update_stmt->execute();
                        $update_stmt->close();
                        $admin['password'] = $hashed_password;
                    }
                    
                    // Bypass email verification for admin
                    if (password_verify($password, $admin['password'])) {
                        $_SESSION['admin'] = $admin['username'];
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id'] = $admin['id'];
                        
                        $projectFolder = basename(__DIR__);
                        header("Location: /" . $projectFolder . "/dashboards/admin_dashboard.php?login=success");
                        exit();
                    } else {
                        $error = "Incorrect password! Default password is: admin123";
                    }
                } else {
                    // Auto-create admin account if it doesn't exist (only if using default credentials)
                    $default_username = 'admin';
                    $default_password = 'admin123';
                    
                    // Only auto-create if user is trying to login with default credentials
                    if($username === $default_username) {
                        $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
                        $default_email = 'admin@medshare.local';
                        $default_gender = 'not_specified';
                        $default_disease = null;
                        
                        $insert_stmt = $conn->prepare("INSERT INTO admin_users (username, email, password, gender, disease, email_verified) VALUES (?, ?, ?, ?, ?, 1)");
                        if($insert_stmt) {
                            $insert_stmt->bind_param("sssss", $default_username, $default_email, $hashed_password, $default_gender, $default_disease);
                            if($insert_stmt->execute()) {
                                // Verify password and login
                                if(password_verify($password, $hashed_password)) {
                                    $_SESSION['admin'] = $default_username;
                                    $_SESSION['admin_logged_in'] = true;
                                    $_SESSION['admin_id'] = $conn->insert_id;
                                    
                                    $projectFolder = basename(__DIR__);
                                    header("Location: /" . $projectFolder . "/dashboards/admin_dashboard.php?login=success");
                                    exit();
                                } else {
                                    $error = "Incorrect password! Default password is: admin123";
                                }
                            } else {
                                $error = "Failed to create admin account. Please check database.";
                            }
                            $insert_stmt->close();
                        } else {
                            $error = "Database error: " . $conn->error;
                        }
                    } else {
                        $error = "Admin not found! Default username is: admin";
                    }
                }
                $stmt->close();
            } else {
                $error = "Database error: " . $conn->error;
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-xl-5">
                <div class="card form-card p-5 p-md-6">
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-4" style="width: 80px; height: 80px; background: linear-gradient(135deg, #3c467b, #636ccb);">
                            <i class="fas fa-lock fa-2x text-white"></i>
                        </div>
                        <span class="hero-badge text-uppercase d-block mb-3">Admin Portal</span>
                        <h2 class="fw-bold mb-3" style="font-size: 2rem;">Admin Login</h2>
                        <p class="text-secondary mb-0" style="font-size: 1.1rem;">Monitor approvals, safety checks, and platform health.</p>
                    </div>

                    <?php if($success): ?>
                        <div class="alert alert-success d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo htmlspecialchars($success); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if($error): ?>
                        <div class="alert alert-danger d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="mt-3">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                                    placeholder="Enter admin username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control"
                                    placeholder="Enter admin password" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-gradient w-100 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-sign-in-alt me-2"></i> Admin Login
                        </button>
                    </form>

                    <div class="text-center mt-5 pt-4 border-top">
                        <p class="mb-3"><a href="login.php" class="fw-semibold text-primary">← Back to user login</a></p>
                        <p class="mb-0"><a href="admin_register.php" class="fw-semibold text-muted small">Create an admin account</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>



