<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'donor'){
    $projectFolder = basename(dirname(__DIR__));
    header("Location: /" . $projectFolder . "/login.php?login=required");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Check if medicine_donations table exists, otherwise use medicines table
$table_check = $conn->query("SHOW TABLES LIKE 'medicine_donations'");
$has_donations_table = $table_check->num_rows > 0;
$table_check->free();

// Get statistics using prepared statements to prevent SQL injection
if ($has_donations_table) {
    // Use medicine_donations table
    $stmt = $conn->prepare("SELECT COUNT(*) FROM medicine_donations WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $total_donations = $stmt->get_result()->fetch_row()[0];
    $stmt->close();
    
    $available_meds = $conn->query("SELECT COUNT(*) FROM medicine_donations")->fetch_row()[0];
    
    $stmt = $conn->prepare("SELECT COUNT(*) FROM medicine_donations WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $claimed_meds = $stmt->get_result()->fetch_row()[0];
    $stmt->close();
} else {
    // Fallback to medicines table
    $stmt = $conn->prepare("SELECT COUNT(*) FROM medicines WHERE donor_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $total_donations = $stmt->get_result()->fetch_row()[0];
    $stmt->close();
    
    $available_meds = $conn->query("SELECT COUNT(*) FROM medicines WHERE status = 'available'")->fetch_row()[0];
    
    $stmt = $conn->prepare("SELECT COUNT(*) FROM medicines WHERE status = 'claimed' AND donor_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $claimed_meds = $stmt->get_result()->fetch_row()[0];
    $stmt->close();
}
?>

<?php include '../includes/header.php'; ?>

<section class="py-4">
    <div class="container">
        <?php if (isset($_GET['login']) && $_GET['login'] == 'success'): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-success d-flex align-items-center" data-auto-dismiss="true">
                        <i class="fas fa-check-circle"></i>
                        <span>You have been successfully logged in.</span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <p class="text-uppercase text-muted small fw-semibold mb-1">Donor Dashboard</p>
                <h1 class="h3 fw-bold mb-1"><i class="fas fa-heartbeat me-2 text-primary"></i>Welcome back, <?php echo htmlspecialchars($username); ?>!</h1>
                <p class="text-secondary mb-0">Track your donations, browse available medicines, and support the community.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success fw-semibold px-3 py-2">Donor</span>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-pills"></i>
                    </div>
                    <span class="stat-number"><?php echo $total_donations; ?></span>
                    <p class="mb-0 text-secondary">Total Donations</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <span class="stat-number"><?php echo $available_meds; ?></span>
                    <p class="mb-0 text-secondary">Available Medicines</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <span class="stat-number"><?php echo $claimed_meds; ?></span>
                    <p class="mb-0 text-secondary">Claimed Donations</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h3 class="h5 fw-bold">Donate Medicine</h3>
                    <p class="text-secondary">Donate unused medicines to help others in need.</p>
                    <a href="../donation_form_ultra_simple.php" class="btn btn-gradient w-100">Donate Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-list-ul"></i>
                    </div>
                    <h3 class="h5 fw-bold">My Donations</h3>
                    <p class="text-secondary">View and manage your donation history and status.</p>
                    <a href="../donation_list.php" class="btn btn-outline-secondary w-100">View Donations</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h3 class="h5 fw-bold">Account Settings</h3>
                    <p class="text-secondary">Update your personal information and password.</p>
                    <a href="../account_settings.php" class="btn btn-outline-secondary w-100">Settings</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

