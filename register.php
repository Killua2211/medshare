<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';
require_once __DIR__ . '/includes/schema_helper.php';
ensure_users_extended_schema($conn);

$success_message = '';
$error = '';
$form_data = [
    'username' => '',
    'email' => '',
    'confirm_email' => '',
    'role' => '',
    'gender' => '',
    'disease' => ''
];

$allowed_roles = ['patient', 'donor', 'pharmacy', 'ngo'];
$allowed_genders = ['male', 'female', 'other', 'prefer_not_to_say'];

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])){
    $form_data['username'] = trim($_POST['username'] ?? '');
    $form_data['email'] = trim($_POST['email'] ?? '');
    $form_data['confirm_email'] = trim($_POST['confirm_email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $form_data['role'] = $_POST['role'] ?? '';
    $form_data['gender'] = $_POST['gender'] ?? '';
    $form_data['disease'] = trim($_POST['disease'] ?? '');

    if (in_array('', [$form_data['username'], $form_data['email'], $form_data['confirm_email'], $password, $confirm_password, $form_data['role'], $form_data['gender']], true)) {
        $error = "Please complete all required fields.";
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strcasecmp($form_data['email'], $form_data['confirm_email']) !== 0) {
        $error = "Email and confirm email must match.";
    } elseif (!in_array($form_data['role'], $allowed_roles, true)) {
        $error = "Please select a valid role.";
    } elseif (!in_array($form_data['gender'], $allowed_genders, true)) {
        $error = "Please select a valid gender option.";
    } elseif (strlen($form_data['disease']) > 255) {
        $error = "Medical focus / disease description is too long.";
    } elseif(strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = "Password must be at least 8 characters and include a number and uppercase letter.";
    } elseif ($password !== $confirm_password) {
        $error = "Password and confirm password must match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $check->bind_param("s", $form_data['email']);
        $check->execute();
        $res = $check->get_result();

        if($res->num_rows > 0){
            $error = "Email already registered!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $status = ($form_data['role'] === 'patient' || $form_data['role'] === 'donor') ? 'approved' : 'pending';
            $gender_value = $form_data['gender'];
            $disease_value = $form_data['disease'] !== '' ? $form_data['disease'] : null;
            
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, gender, disease, email_verified, verification_token, google_id, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, NULL, NULL, ?, NOW())");
            $stmt->bind_param("sssssss", $form_data['username'], $form_data['email'], $hash, $form_data['role'], $gender_value, $disease_value, $status);
            
            if($stmt->execute()){
                $success_message = "Registration successful! " . (($form_data['role'] === 'patient' || $form_data['role'] === 'donor') ? "You can now login." : "Your account is pending approval.");
                $form_data = [
                    'username' => '',
                    'email' => '',
                    'confirm_email' => '',
                    'role' => '',
                    'gender' => '',
                    'disease' => ''
                ];
            } else {
                $error = "Registration failed. Please try again.";
            }
            $stmt->close();
        }
        $check->close();
    }
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card form-card p-5 p-md-6">
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-4" style="width: 80px; height: 80px; background: linear-gradient(135deg, #3c467b, #636ccb);">
                            <i class="fas fa-user-plus fa-2x text-white"></i>
                        </div>
                        <span class="hero-badge text-uppercase d-block mb-3">Join MedShare</span>
                        <h2 class="fw-bold mb-3" style="font-size: 2rem;">Create Your MedShare Account</h2>
                        <p class="text-secondary mb-0" style="font-size: 1.1rem;">Connect with donors, pharmacies, and NGOs in one trusted network.</p>
                    </div>

                    <?php if($success_message): ?>
                        <div class="alert alert-success d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo $success_message; ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if($error): ?>
                        <div class="alert alert-danger d-flex align-items-center" data-auto-dismiss="true">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="post" novalidate class="mt-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="username" class="form-label">Full name / Organization</label>
                                <input type="text" id="username" name="username" class="form-control" placeholder="Enter your name" value="<?php echo htmlspecialchars($form_data['username']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label">I am registering as</label>
                                <select id="role" name="role" class="form-select" required>
                                    <option value="">Select Role</option>
                                    <option value="patient" <?php echo $form_data['role'] === 'patient' ? 'selected' : ''; ?>>Patient</option>
                                    <option value="donor" <?php echo $form_data['role'] === 'donor' ? 'selected' : ''; ?>>Donor</option>
                                    <option value="pharmacy" <?php echo $form_data['role'] === 'pharmacy' ? 'selected' : ''; ?>>Pharmacy</option>
                                    <option value="ngo" <?php echo $form_data['role'] === 'ngo' ? 'selected' : ''; ?>>NGO / Organization</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="<?php echo htmlspecialchars($form_data['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_email" class="form-label">Confirm Email</label>
                                <input type="email" id="confirm_email" name="confirm_email" class="form-control" placeholder="Re-enter your email" value="<?php echo htmlspecialchars($form_data['confirm_email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Minimum 8 characters, 1 uppercase, 1 number" required>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter your password" required>
                            </div>
                            <div class="col-md-6">
                                <label for="gender" class="form-label">Gender</label>
                                <select id="gender" name="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" <?php echo $form_data['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="female" <?php echo $form_data['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="other" <?php echo $form_data['gender'] === 'other' ? 'selected' : ''; ?>>Other / Non-binary</option>
                                    <option value="prefer_not_to_say" <?php echo $form_data['gender'] === 'prefer_not_to_say' ? 'selected' : ''; ?>>Prefer not to say</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="disease" class="form-label">Medical focus / condition (optional)</label>
                                <input type="text" id="disease" name="disease" class="form-control" placeholder="e.g., Diabetes support" value="<?php echo htmlspecialchars($form_data['disease']); ?>">
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn btn-gradient w-100 py-3 mt-5 rounded-pill fw-semibold">
                            <i class="fas fa-user-plus me-2"></i> Create Account
                        </button>
                    </form>

                    <div class="text-center mt-5 pt-4 border-top">
                        <p class="mb-0">Already have an account? <a href="login.php" class="fw-semibold text-primary">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>