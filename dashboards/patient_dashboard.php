<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient'){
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
                <p class="text-uppercase text-muted small fw-semibold mb-1">Patient Dashboard</p>
                <h1 class="h3 fw-bold mb-1"><i class="fas fa-heartbeat me-2 text-primary"></i>Welcome back, <?php echo htmlspecialchars($username); ?>!</h1>
                <p class="text-secondary mb-0">Track your donations, browse available medicines, and support the community.</p>
            </div>
            <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold px-3 py-2">Patient</span>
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
                        <i class="fas fa-prescription-bottle-medical"></i>
                    </div>
                    <h3 class="h5 fw-bold">Request Medicine</h3>
                    <p class="text-secondary">Let NGOs and pharmacies know which medicines you need.</p>
                    <a href="../request_medicine.php" class="btn btn-gradient w-100" style="position: relative; z-index: 10; pointer-events: auto !important;">Request Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h3 class="h5 fw-bold">Donate Medicine</h3>
                    <p class="text-secondary">Donate unused medicines to help others in need.</p>
                    <a href="../donation_form_ultra_simple.php" class="btn btn-gradient w-100" style="position: relative; z-index: 10; pointer-events: auto !important;">Donate Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-list-ul"></i>
                    </div>
                    <h3 class="h5 fw-bold">My Donations</h3>
                    <p class="text-secondary">View and manage your donation history and status.</p>
                    <a href="../donation_list.php" class="btn btn-outline-secondary w-100" style="position: relative; z-index: 10; pointer-events: auto !important;">View Donations</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h3 class="h5 fw-bold">Account Settings</h3>
                    <p class="text-secondary">Update your personal information and password.</p>
                    <a href="../account_settings.php" class="btn btn-outline-secondary w-100" style="position: relative; z-index: 10; pointer-events: auto !important;">Settings</a>
                </div>
            </div>
        </div>

        <section class="mt-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                        <div>
                            <p class="text-uppercase text-muted small fw-semibold mb-1">Find Medicine</p>
                            <h2 class="h5 fw-bold mb-0">Search Available Donations</h2>
                            <p class="text-secondary mb-0">Browse recent donations shared by verified donors and pharmacies.</p>
                        </div>
                        <div class="w-100 w-md-auto">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-secondary"></i>
                                </span>
                                <input type="text" id="medicineSearchInput" class="form-control border-start-0" placeholder="Search by name, type, or donor">
                            </div>
                        </div>
                    </div>

                    <div id="medicineSearchResults" class="row g-4"></div>
                    <div id="medicineSearchEmpty" class="text-center py-5 d-none">
                        <i class="fas fa-prescription-bottle-medical text-muted display-5 mb-3"></i>
                        <h5 class="fw-bold mb-2">No medicines found</h5>
                        <p class="text-secondary mb-0">Try adjusting your search or check back later.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('medicineSearchInput');
        const resultsContainer = document.getElementById('medicineSearchResults');
        const emptyState = document.getElementById('medicineSearchEmpty');
        const apiBase = '<?php echo '/' . basename(dirname(__DIR__)) . '/'; ?>';

        let searchTimeout = null;

        function fetchMedicines(query = '') {
            const url = new URL(apiBase + 'search_available_medicines.php', window.location.origin);
            if (query.trim() !== '') {
                url.searchParams.set('q', query.trim());
            }
            url.searchParams.set('limit', 6);

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderMedicines(data.medicines);
                    } else {
                        showEmpty();
                    }
                })
                .catch(() => showEmpty());
        }

        function renderMedicines(medicines) {
            if (!medicines || medicines.length === 0) {
                showEmpty();
                return;
            }

            emptyState.classList.add('d-none');
            resultsContainer.innerHTML = medicines.map(med => {
                const expiry = new Date(med.expiry_date);
                const formattedExpiry = expiry.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                const imgSrc = med.image_path ? med.image_path : 'images/1.gif';
                return `
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="../${imgSrc}" class="card-img-top" alt="${med.medicine_name}" onerror="this.style.display='none'">
                            <div class="card-body">
                                <h5 class="card-title fw-bold mb-1">${med.medicine_name}</h5>
                                <p class="mb-1 text-secondary"><i class="fas fa-pills me-2 text-primary"></i>${med.type}</p>
                                <p class="mb-1 text-secondary"><i class="fas fa-box-open me-2 text-primary"></i>Quantity: ${med.quantity}</p>
                                <p class="mb-1 text-secondary"><i class="fas fa-calendar-alt me-2 text-primary"></i>Expiry: ${formattedExpiry}</p>
                                <span class="badge bg-info-subtle text-info">${med.condition}</span>
                            </div>
                            <div class="card-footer bg-light border-0">
                                <small class="text-muted">Donor: ${med.donor_name || 'Anonymous'}</small>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function showEmpty() {
            resultsContainer.innerHTML = '';
            emptyState.classList.remove('d-none');
        }

        searchInput.addEventListener('input', function (event) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                fetchMedicines(event.target.value);
            }, 300);
        });

        fetchMedicines();
    });
</script>
