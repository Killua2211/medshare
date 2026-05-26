<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pharmacy'){
    $projectFolder = basename(dirname(__DIR__));
    header("Location: /" . $projectFolder . "/login.php?login=required");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get statistics using prepared statements to prevent SQL injection
$stmt = $conn->prepare("SELECT COUNT(*) FROM medicines WHERE donor_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_donations = $stmt->get_result()->fetch_row()[0];
$stmt->close();

$available_meds = $conn->query("SELECT COUNT(*) FROM medicines WHERE status = 'available'")->fetch_row()[0];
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
                <p class="text-uppercase text-muted small fw-semibold mb-1">Pharmacy Dashboard</p>
                <h1 class="h3 fw-bold mb-1"><i class="fas fa-prescription-bottle-medical me-2 text-primary"></i>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
                <p class="text-secondary mb-0">Share surplus inventory, manage stock, and collaborate with NGOs.</p>
            </div>
            <span class="badge rounded-pill bg-info-subtle text-info fw-semibold px-3 py-2">Pharmacy partner</span>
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
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="stat-number">0</span>
                    <p class="mb-0 text-secondary">Partner NGOs</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h3 class="h5 fw-bold">Add Medicine Stock</h3>
                    <p class="text-secondary">Add medicines available for donation.</p>
                    <a href="#" class="btn btn-gradient w-100">Add Medicine</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <h3 class="h5 fw-bold">Manage Inventory</h3>
                    <p class="text-secondary">View and manage your donation inventory.</p>
                    <a href="#" class="btn btn-outline-secondary w-100">Manage</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="h5 fw-bold">Partner with NGOs</h3>
                    <p class="text-secondary">Connect with NGOs for medicine distribution.</p>
                    <a href="#" class="btn btn-outline-secondary w-100">Connect</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
