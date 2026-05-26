<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';
require_once __DIR__ . '/includes/schema_helper.php';
ensure_users_extended_schema($conn);

// Redirect if already logged in
if (isset($_SESSION['user_id']) || isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                if ($user['status'] == 'approved') {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];

                    $role = strtolower(trim($user['role'] ?? ''));
                    $allowedRoles = ['patient', 'donor', 'pharmacy', 'ngo'];
                    if (!in_array($role, $allowedRoles, true)) {
                        $role = 'patient';
                    }

                    $_SESSION['role'] = $role;
                    $_SESSION['email'] = $user['email'];
                    
                    // Build a project-aware absolute path so redirects work even if app is in a subfolder (e.g. /medshare)
                    $projectFolder = basename(__DIR__); // e.g. "medshare"
                    $redirectPath = '/' . $projectFolder . '/dashboards/' . $role . '_dashboard.php?login=success';
                    header("Location: " . $redirectPath);
                    exit();
                } else {
                    $error = "Your account is pending approval. Please wait for admin approval.";
                }
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "User not found!";
        }
        $stmt->close();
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
                            <i class="fas fa-sign-in-alt fa-2x text-white"></i>
                        </div>
                        <span class="hero-badge text-uppercase d-block mb-3">Welcome back</span>
                        <h2 class="fw-bold mb-3" style="font-size: 2rem;">Sign in to MedShare</h2>
                        <p class="text-secondary mb-0" style="font-size: 1.1rem;">Access donations, requests, and updates in seconds.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo $error; ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="mt-3">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control"
                                   placeholder="Enter your password" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-gradient w-100 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-sign-in-alt me-2"></i> Sign In
                        </button>
                    </form>

                    <div class="text-center mt-5 pt-4 border-top">
                        <p class="mb-3">New here? <a href="register.php" class="fw-semibold text-primary">Create an account</a></p>
                        <p class="mb-0"><a href="admin_login.php" class="fw-semibold text-muted small">Switch to admin login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>