<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once __DIR__ . '/includes/init_donation_tables.php';
ensure_donation_tables($conn);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $projectFolder = basename(__DIR__);
    header("Location: /" . $projectFolder . "/login.php?login=required");
    exit();
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <p class="text-uppercase text-muted small fw-semibold mb-1">My Donations</p>
                <h1 class="h3 fw-bold mb-1"><i class="fas fa-list-ul me-2 text-primary"></i>Medicine Donations</h1>
                <p class="text-secondary mb-0">Manage your medicine donations and track their status.</p>
            </div>
            <a href="donation_form_simple.php" class="btn btn-gradient">
                <i class="fas fa-plus-circle me-2"></i>Add New Donation
            </a>
        </div>
        
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-7">
                        <label for="donationSearch" class="form-label text-muted small text-uppercase fw-semibold mb-2">Search Medicines</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-secondary"></i>
                            </span>
                            <input type="text" id="donationSearch" class="form-control border-start-0" placeholder="Search by medicine name, type, or condition">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <label for="donationSort" class="form-label text-muted small text-uppercase fw-semibold mb-2">Sort By</label>
                        <select id="donationSort" class="form-select">
                            <option value="created_at|desc" selected>Newest first</option>
                            <option value="created_at|asc">Oldest first</option>
                            <option value="medicine_name|asc">Name A-Z</option>
                            <option value="medicine_name|desc">Name Z-A</option>
                            <option value="expiry_date|asc">Expiry soonest</option>
                            <option value="expiry_date|desc">Expiry latest</option>
                            <option value="quantity|desc">Quantity high-low</option>
                            <option value="quantity|asc">Quantity low-high</option>
                        </select>
                    </div>
                    <div class="col-lg-2 text-lg-end">
                        <button id="donationReset" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-undo me-1"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="alertContainer"></div>
        
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Medicine Name</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Expiry Date</th>
                                <th>Condition</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="donationsTableBody">
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div id="emptyState" class="text-center py-5" style="display: none;">
            <div class="card form-card p-5">
                <i class="fas fa-inbox display-1 text-muted mb-3"></i>
                <h4 class="fw-bold mb-2">No donations found</h4>
                <p class="text-secondary mb-4">Start by adding your first medicine donation to help others in need!</p>
                <a href="donation_form_simple.php" class="btn btn-gradient">
                    <i class="fas fa-plus-circle me-2"></i>Add Donation
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    // Load donations on page load
    document.addEventListener('DOMContentLoaded', function() {
        initializeFilters();
        loadDonations();
    });

    const donationFilters = {
        search: '',
        sortBy: 'created_at',
        sortDir: 'desc'
    };

    let searchTimeout = null;

    function initializeFilters() {
        const searchInput = document.getElementById('donationSearch');
        const sortSelect = document.getElementById('donationSort');
        const resetButton = document.getElementById('donationReset');

        searchInput.addEventListener('input', function(event) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                donationFilters.search = event.target.value.trim();
                loadDonations();
            }, 250);
        });

        sortSelect.addEventListener('change', function(event) {
            const [sortBy, sortDir] = event.target.value.split('|');
            donationFilters.sortBy = sortBy || 'created_at';
            donationFilters.sortDir = sortDir || 'desc';
            loadDonations();
        });

        resetButton.addEventListener('click', function() {
            document.getElementById('donationSearch').value = '';
            document.getElementById('donationSort').value = 'created_at|desc';
            donationFilters.search = '';
            donationFilters.sortBy = 'created_at';
            donationFilters.sortDir = 'desc';
            loadDonations();
        });
    }

    function loadDonations() {
        const params = new URLSearchParams();
        if (donationFilters.search) {
            params.append('q', donationFilters.search);
        }
        params.append('sort_by', donationFilters.sortBy);
        params.append('sort_dir', donationFilters.sortDir);

        const url = params.toString() ? `list_donations.php?${params.toString()}` : 'list_donations.php';

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayDonations(data.donations);
                } else {
                    showAlert('danger', data.message || 'Failed to load donations.');
                }
            })
            .catch(error => {
                showAlert('danger', 'Error loading donations: ' + error.message);
            });
    }

    function displayDonations(donations) {
        const tbody = document.getElementById('donationsTableBody');
        const emptyState = document.getElementById('emptyState');
        
        if (donations.length === 0) {
            tbody.innerHTML = '';
            emptyState.style.display = 'block';
            return;
        }
        
        emptyState.style.display = 'none';
        
        tbody.innerHTML = donations.map(donation => {
            const conditionBadge = getConditionBadge(donation.condition);
            const expiryDate = new Date(donation.expiry_date);
            const formattedDate = expiryDate.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
            
            // Check if expired
            const isExpired = expiryDate < new Date();
            const dateClass = isExpired ? 'text-danger fw-bold' : '';
            
            const imageHtml = donation.image_path 
                ? `<img src="${escapeHtml(donation.image_path)}" alt="${escapeHtml(donation.medicine_name)}" style="max-width: 60px; max-height: 60px; border-radius: 4px; object-fit: cover;" onerror="this.style.display='none'">`
                : '<i class="fas fa-image text-muted" style="font-size: 24px;"></i>';
            
            return `
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div>${imageHtml}</div>
                            <div><strong>${escapeHtml(donation.medicine_name)}</strong></div>
                        </div>
                    </td>
                    <td><span class="badge bg-info-subtle text-info">${escapeHtml(donation.type)}</span></td>
                    <td>${donation.quantity}</td>
                    <td class="${dateClass}">${formattedDate}${isExpired ? ' <span class="badge bg-danger">Expired</span>' : ''}</td>
                    <td>${conditionBadge}</td>
                    <td class="text-end">
                        <a href="donation_form_ultra_simple.php?edit=${donation.id}" class="btn btn-sm btn-warning me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="deleteDonation(${donation.id}, '${escapeHtml(donation.medicine_name)}')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function getConditionBadge(condition) {
        const badges = {
            'New Sealed': '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>New Sealed</span>',
            'Opened but good': '<span class="badge bg-warning text-dark"><i class="fas fa-exclamation-circle me-1"></i>Opened but good</span>',
            'Near Expiry': '<span class="badge bg-danger"><i class="fas fa-clock me-1"></i>Near Expiry</span>'
        };
        return badges[condition] || condition;
    }

    function deleteDonation(donationId, medicineName) {
        if (!confirm(`Are you sure you want to delete the donation for "${medicineName}"?`)) {
            return;
        }
        
        const formData = new FormData();
        formData.append('donation_id', donationId);
        
        fetch('delete_donation.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message || 'Donation deleted successfully!');
                loadDonations();
            } else {
                showAlert('danger', data.message || 'Failed to delete donation.');
            }
        })
        .catch(error => {
            showAlert('danger', 'Error deleting donation: ' + error.message);
        });
    }

    function showAlert(type, message) {
        const alertContainer = document.getElementById('alertContainer');
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show d-flex align-items-center`;
        alert.setAttribute('data-auto-dismiss', 'true');
        alert.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            <span>${message}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        alertContainer.innerHTML = '';
        alertContainer.appendChild(alert);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>

<?php include 'includes/footer.php'; ?>
