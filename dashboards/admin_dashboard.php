<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db.php';

if(!isset($_SESSION['admin'])){
    $projectFolder = basename(dirname(__DIR__));
    header("Location: /" . $projectFolder . "/admin_login.php");
    exit();
}

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$pending_users = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetch_row()[0];
$total_medicines = $conn->query("SELECT COUNT(*) FROM medicines")->fetch_row()[0];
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
                <p class="text-uppercase text-muted small fw-semibold mb-1">Admin Dashboard</p>
                <h1 class="h3 fw-bold mb-1"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Platform overview</h1>
                <p class="text-secondary mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</p>
            </div>
            <span class="badge rounded-pill admin-badge fw-semibold px-3 py-2">MedShare Admin</span>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="stat-number"><?php echo $total_users; ?></span>
                    <p class="mb-0 text-secondary">Total Users</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-clock"></i>
                    </div>
                    <span class="stat-number"><?php echo $pending_users; ?></span>
                    <p class="mb-0 text-secondary">Pending Approvals</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-pills"></i>
                    </div>
                    <span class="stat-number"><?php echo $total_medicines; ?></span>
                    <p class="mb-0 text-secondary">Total Medicines</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h3 class="h5 fw-bold">Manage Users</h3>
                    <p class="text-secondary">Approve, reject, or manage user accounts.</p>
                    <a href="#" class="btn btn-gradient w-100">Manage Users</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="h5 fw-bold">View Reports</h3>
                    <p class="text-secondary">Monitor platform statistics and KPIs.</p>
                    <a href="#" class="btn btn-outline-secondary w-100">View Reports</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3 class="h5 fw-bold">System Settings</h3>
                    <p class="text-secondary">Configure platform preferences securely.</p>
                    <a href="#" class="btn btn-outline-secondary w-100">Settings</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>