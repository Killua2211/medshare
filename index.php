<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$logout_message = '';
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $logout_message = "You have been successfully logged out.";
}

$login_message = '';
$login_success = '';
if (isset($_GET['login']) && $_GET['login'] == 'required') {
    $login_message = "Please login to access that page.";
}
if (isset($_GET['login']) && $_GET['login'] == 'success') {
    $login_success = "You have been successfully logged in.";
}
?>

<?php include 'includes/header.php'; ?>

<section class="py-5">
    <div class="container py-lg-5">
        <div class="row justify-content-center mb-4">
            <?php if ($logout_message): ?>
                <div class="col-lg-8">
                    <div class="alert alert-danger d-flex align-items-center" data-auto-dismiss="true">
                        <i class="fas fa-sign-out-alt"></i>
                        <span><?php echo $logout_message; ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($login_message): ?>
                <div class="col-lg-8">
                    <div class="alert alert-warning d-flex align-items-center" data-auto-dismiss="true">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span><?php echo $login_message; ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($login_success): ?>
                <div class="col-lg-8">
                    <div class="alert alert-success d-flex align-items-center" data-auto-dismiss="true">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $login_success; ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-card p-5 p-md-6">
                    <span class="hero-badge mb-4">
                        <i class="fas fa-heartbeat"></i> Community Powered Care
                    </span>
                    <h1 class="display-4 fw-bold mt-4 mb-4" style="line-height: 1.2; letter-spacing: -0.02em;">Share unused medicines. Strengthen healthier communities.</h1>
                    <p class="lead text-secondary mb-5" style="font-size: 1.3rem; line-height: 1.7;">MedShare connects donors, pharmacies, NGOs, and patients so every safe, unused dose finds a new home. Reduce waste, respond to shortages, and provide hope with a few clicks.</p>
                    <div class="d-flex flex-wrap gap-3 hero-actions mb-5">
                        <?php if(!isset($_SESSION['user_id']) && !isset($_SESSION['admin'])): ?>
                            <a href="register.php" class="btn btn-gradient btn-lg px-5 py-3 rounded-pill fw-semibold">
                                <i class="fas fa-user-plus me-2"></i> Get Started
                            </a>
                            <a href="login.php" class="btn btn-outline-secondary btn-lg px-5 py-3 rounded-pill fw-semibold">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </a>
                        <?php else: ?>
                            <a href="<?php echo isset($_SESSION['admin']) ? 'dashboards/admin_dashboard.php' : 'dashboards/' . $_SESSION['role'] . '_dashboard.php'; ?>" class="btn btn-gradient btn-lg px-5 py-3 rounded-pill fw-semibold">
                                <i class="fas fa-tachometer-alt me-2"></i> Go to Dashboard
                            </a>
                            <a href="logout.php" class="btn btn-outline-secondary btn-lg px-5 py-3 rounded-pill fw-semibold">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex flex-wrap gap-4 mt-4">
                        <div class="d-flex align-items-center">
                            <div class="feature-badge me-2">
                                <i class="fas fa-shield-alt text-success"></i>
                            </div>
                            <span class="text-secondary fw-medium">Secure donations</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="feature-badge me-2">
                                <i class="fas fa-seedling text-primary"></i>
                            </div>
                            <span class="text-secondary fw-medium">Reduce medical waste</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="feature-badge me-2">
                                <i class="fas fa-people-carry text-primary"></i>
                            </div>
                            <span class="text-secondary fw-medium">Support local drives</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 impact-card">
                    <div class="d-flex align-items-center mb-4">
                        <div class="stat-icon me-3">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <div>
                            <p class="text-uppercase text-muted mb-1 small fw-semibold">Impact Snapshot</p>
                            <h4 class="mb-0 fw-bold">Why MedShare</h4>
                        </div>
                    </div>
                    <ul class="list-unstyled d-grid gap-4 mb-0">
                        <li class="d-flex gap-3 align-items-start">
                            <div class="flex-shrink-0">
                                <div class="check-icon-wrapper">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-2 fw-semibold">Track donations in real time</h6>
                                <p class="mb-0 text-secondary small">See when medicines are received, claimed, or awaiting pickup.</p>
                            </div>
                        </li>
                        <li class="d-flex gap-3 align-items-start">
                            <div class="flex-shrink-0">
                                <div class="check-icon-wrapper">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-2 fw-semibold">Automated safety checks</h6>
                                <p class="mb-0 text-secondary small">Admin workflows ensure every donation meets policy and expiry requirements.</p>
                            </div>
                        </li>
                        <li class="d-flex gap-3 align-items-start">
                            <div class="flex-shrink-0">
                                <div class="check-icon-wrapper">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-2 fw-semibold">Roles for every partner</h6>
                                <p class="mb-0 text-secondary small">Patients, pharmacies, NGOs, and admins collaborate in purpose-built dashboards.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <span class="stat-number">Save Medicines</span>
                    <p class="mb-0 text-secondary">Prevent waste by donating unused medicines.</p>
                </div>
            </div>
            <div class="col">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <span class="stat-number">Help Others</span>
                    <p class="mb-0 text-secondary">Provide medicines to those who need them most.</p>
                </div>
            </div>
            <div class="col">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <span class="stat-number">Build Community</span>
                    <p class="mb-0 text-secondary">Connect donors with recipients securely.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
