<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ngo'){
    $projectFolder = basename(dirname(__DIR__));
    header("Location: /" . $projectFolder . "/login.php?login=required");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get statistics
$available_meds = $conn->query("SELECT COUNT(*) FROM medicines WHERE status = 'available'")->fetch_row()[0];
$claimed_meds = $conn->query("SELECT COUNT(*) FROM medicines WHERE status = 'claimed'")->fetch_row()[0];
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
                <p class="text-uppercase text-muted small fw-semibold mb-1">NGO Dashboard</p>
                <h1 class="h3 fw-bold mb-1"><i class="fas fa-hand-holding-heart me-2 text-primary"></i>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
                <p class="text-secondary mb-0">Coordinate requests, build partnerships, and distribute medicines faster.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success fw-semibold px-3 py-2">NGO partner</span>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-pills"></i>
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
                    <p class="mb-0 text-secondary">Medicines Claimed</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="stat-number">0</span>
                    <p class="mb-0 text-secondary">Partner Pharmacies</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="h5 fw-bold">Browse Medicines</h3>
                    <p class="text-secondary">Find available medicines for your organization.</p>
                    <a href="#" class="btn btn-gradient w-100">Browse Medicines</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="h5 fw-bold">Partner with Pharmacies</h3>
                    <p class="text-secondary">Connect with pharmacies for regular donations.</p>
                    <a href="#" class="btn btn-outline-secondary w-100">Find Partners</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="h5 fw-bold">Distribution Stats</h3>
                    <p class="text-secondary">View your medicine distribution statistics.</p>
                    <a href="#" class="btn btn-outline-secondary w-100">View Stats</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
