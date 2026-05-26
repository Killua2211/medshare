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
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="card form-card p-5 p-md-6">
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-4" style="width: 80px; height: 80px; background: linear-gradient(135deg, #3c467b, #636ccb);">
                            <i class="fas fa-user-cog fa-2x text-white"></i>
                        </div>
                        <span class="hero-badge text-uppercase d-block mb-3">Account Management</span>
                        <h2 class="fw-bold mb-3" style="font-size: 2rem;">Account Settings</h2>
                        <p class="text-secondary mb-0" style="font-size: 1.1rem;">Update your personal information and password.</p>
                    </div>

                    <div id="alertContainer"></div>
                    
                    <form id="accountForm" class="mt-4">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">Account Role <span class="text-danger">*</span></label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="patient">Patient (request medicines)</option>
                                <option value="donor">Donor (offer medicines)</option>
                            </select>
                            <small class="text-muted">Switch to donor to list medicines, or patient to request them.</small>
                        </div>

                        <div class="mb-3">
                            <label for="disease" class="form-label">Medical Focus / Condition</label>
                            <select class="form-select mb-2" id="disease" name="disease">
                                <option value="">No specific focus</option>
                                <option value="Chronic pain">Chronic pain & mobility</option>
                                <option value="Diabetes">Diabetes</option>
                                <option value="Hypertension">Hypertension / Cardiac</option>
                                <option value="Respiratory">Respiratory / Asthma / COPD</option>
                                <option value="Oncology">Oncology</option>
                                <option value="Mental health">Mental health support</option>
                                <option value="custom">Other (specify)</option>
                            </select>
                            <input type="text" class="form-control d-none" id="custom_disease" name="custom_disease" placeholder="Describe your medical focus">
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">Update Password <span class="text-muted">(Optional)</span></label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Leave blank to keep current password">
                            <small class="form-text text-muted">Password must be at least 8 characters and include a number and uppercase letter</small>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                            <a href="<?php echo isset($_SESSION['role']) ? 'dashboards/' . $_SESSION['role'] . '_dashboard.php' : 'index.php'; ?>" class="btn btn-outline-secondary btn-lg me-md-2 rounded-pill fw-semibold">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-gradient btn-lg rounded-pill fw-semibold">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Load user data on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadUserData();
    });

    function loadUserData() {
        fetch('get_user.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('full_name').value = data.user.full_name || '';
                    document.getElementById('email').value = data.user.email || '';
                    document.getElementById('role').value = data.user.role || 'patient';
                    setDiseaseField(data.user.disease || '');
                } else {
                    showAlert('danger', data.message || 'Failed to load user data.');
                }
            })
            .catch(error => {
                showAlert('danger', 'Error loading user data: ' + error.message);
            });
    }

    // Handle form submission
    document.getElementById('accountForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const selectedDisease = document.getElementById('disease').value;
        if (selectedDisease === 'custom') {
            formData.set('disease', document.getElementById('custom_disease').value.trim());
        }

        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
        
        fetch('update_account.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message || 'Account updated successfully!');
                // Clear password field after successful update
                document.getElementById('password').value = '';
            } else {
                showAlert('danger', data.message || 'Failed to update account.');
            }
        })
        .catch(error => {
            showAlert('danger', 'Error updating account: ' + error.message);
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });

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

    document.getElementById('disease').addEventListener('change', function() {
        toggleCustomDisease(this.value);
    });

    function setDiseaseField(value) {
        const diseaseSelect = document.getElementById('disease');
        const customInput = document.getElementById('custom_disease');

        const options = Array.from(diseaseSelect.options).map(opt => opt.value);
        if (value && !options.includes(value)) {
            diseaseSelect.value = 'custom';
            customInput.classList.remove('d-none');
            customInput.value = value;
        } else {
            diseaseSelect.value = value || '';
            toggleCustomDisease(diseaseSelect.value);
        }
    }

    function toggleCustomDisease(selectedValue) {
        const customInput = document.getElementById('custom_disease');
        if (selectedValue === 'custom') {
            customInput.classList.remove('d-none');
            customInput.focus();
        } else {
            customInput.classList.add('d-none');
            customInput.value = '';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
