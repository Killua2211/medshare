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

$is_edit = isset($_GET['edit']) && !empty($_GET['edit']);
$edit_id = $is_edit ? intval($_GET['edit']) : 0;

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="card form-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="hero-badge text-uppercase"><?php echo $is_edit ? 'Edit Donation' : 'New Donation'; ?></span>
                        <h2 class="fw-bold mt-3">
                            <i class="fas fa-<?php echo $is_edit ? 'edit' : 'heart-pulse'; ?> me-2"></i>
                            <?php echo $is_edit ? 'Edit Medicine Donation' : 'Medicine Donation Form'; ?>
                        </h2>
                        <p class="text-secondary mb-0"><?php echo $is_edit ? 'Update your donation information.' : 'Share your unused medicines to help others in need.'; ?></p>
                    </div>

                    <div id="alertContainer">
                        <?php 
                        if (isset($_SESSION['donation_error'])) {
                            echo '<div class="alert alert-danger d-flex align-items-center" data-auto-dismiss="true">';
                            echo '<i class="fas fa-exclamation-circle me-2"></i>';
                            echo '<span>' . htmlspecialchars($_SESSION['donation_error']) . '</span>';
                            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                            echo '</div>';
                            unset($_SESSION['donation_error']);
                        }
                        ?>
                    </div>
                    
                    <div id="debugInfo" style="display: none; background: #f0f0f0; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 12px;">
                        <strong>Debug Info:</strong> <span id="debugText">Loading...</span>
                    </div>
                    
                    <form id="donationForm" method="POST" action="add_donation_direct.php" class="mt-4">
                        <input type="hidden" id="donation_id" name="donation_id">
                        
                        <div class="mb-3">
                            <label for="medicine_name" class="form-label">Medicine Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="medicine_name" name="medicine_name" placeholder="Enter medicine name" value="<?php echo htmlspecialchars($_SESSION['donation_form_data']['medicine_name'] ?? ''); ?>" required>
                        </div>
                        <?php if (isset($_SESSION['donation_form_data'])) unset($_SESSION['donation_form_data']); ?>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Pills">Pills</option>
                                <option value="Syrup">Syrup</option>
                                <option value="Injection">Injection</option>
                                <option value="Drops">Drops</option>
                                <option value="Ointment">Ointment</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" placeholder="Enter quantity" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="expiry_date" class="form-label">Expiration Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="condition" class="form-label">Condition <span class="text-danger">*</span></label>
                            <select class="form-select" id="condition" name="condition" required>
                                <option value="">Select Condition</option>
                                <option value="New Sealed">New Sealed</option>
                                <option value="Opened but good">Opened but good</option>
                                <option value="Near Expiry">Near Expiry</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="donation_list.php" class="btn btn-outline-secondary btn-lg me-md-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-gradient btn-lg">
                                <i class="fas fa-save me-2"></i><span id="submitBtnText"><?php echo $is_edit ? 'Update Donation' : 'Save Donation'; ?></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    console.log('Donation form page loaded');
    
    function loadDonationForEdit(donationId) {
        fetch(`edit_donation.php?id=${donationId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const donation = data.donation;
                    document.getElementById('donation_id').value = donation.id;
                    document.getElementById('medicine_name').value = donation.medicine_name || '';
                    document.getElementById('type').value = donation.type || '';
                    document.getElementById('quantity').value = donation.quantity || '';
                    document.getElementById('expiry_date').value = donation.expiry_date || '';
                    document.getElementById('condition').value = donation.condition || '';
                } else {
                    showAlert('danger', data.message || 'Failed to load donation data.');
                }
            })
            .catch(error => {
                showAlert('danger', 'Error loading donation data: ' + error.message);
            });
    }

    // Show debug info
    function updateDebugInfo(message) {
        const debugDiv = document.getElementById('debugInfo');
        const debugText = document.getElementById('debugText');
        if (debugDiv && debugText) {
            debugDiv.style.display = 'block';
            debugText.textContent = message;
        }
        console.log('DEBUG:', message);
    }
    
    // Handle form submission and page initialization
    document.addEventListener('DOMContentLoaded', function() {
        updateDebugInfo('Page loaded, initializing...');
        
        // Check if editing from URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const editId = urlParams.get('edit');
        
        if (editId) {
            console.log('Loading donation for edit:', editId);
            loadDonationForEdit(editId);
        }
        
        updateDebugInfo('Looking for form...');
        const donationForm = document.getElementById('donationForm');
        
        if (!donationForm) {
            console.error('Donation form not found!');
            updateDebugInfo('ERROR: Donation form not found!');
            return;
        }
        
        updateDebugInfo('Form found, attaching submit handler...');
        console.log('Donation form found, attaching submit handler...');
        
        // Try AJAX first, fallback to regular form submission
        donationForm.addEventListener('submit', function(e) {
            // Check if JavaScript is working and fetch is available
            if (typeof fetch === 'undefined') {
                // No fetch, use regular form submission
                updateDebugInfo('Using regular form submission (no AJAX)');
                return true; // Allow default form submission
            }
            
            e.preventDefault();
            updateDebugInfo('Form submitted via AJAX!');
            console.log('Form submitted!');
            
            // Validate form
            if (!this.checkValidity()) {
                updateDebugInfo('Form validation failed - please fill all required fields');
                console.log('Form validation failed');
                this.reportValidity();
                return false;
            }
            
            updateDebugInfo('Form valid, preparing to submit...');
            
            const formData = new FormData(this);
            const donationId = document.getElementById('donation_id').value;
            const url = donationId ? 'update_donation.php' : 'add_donation.php';
            
            console.log('Submitting to:', url);
            console.log('Form data:', {
                medicine_name: formData.get('medicine_name'),
                type: formData.get('type'),
                quantity: formData.get('quantity'),
                expiry_date: formData.get('expiry_date'),
                condition: formData.get('condition')
            });
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
            
            updateDebugInfo('Sending request to: ' + url);
            
            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                updateDebugInfo('Response received: ' + response.status);
                console.log('Response status:', response.status);
                if (!response.ok) {
                    return response.text().then(text => {
                        console.error('Response error:', text);
                        updateDebugInfo('ERROR: ' + response.status + ' - ' + text.substring(0, 100));
                        throw new Error('Network response was not ok: ' + response.status);
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    updateDebugInfo('SUCCESS: ' + data.message);
                    showAlert('success', data.message || (donationId ? 'Donation updated successfully!' : 'Donation added successfully!'));
                    setTimeout(() => {
                        window.location.href = 'donation_list.php';
                    }, 1500);
                } else {
                    updateDebugInfo('FAILED: ' + (data.message || 'Unknown error'));
                    showAlert('danger', data.message || 'Failed to save donation.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Donation error:', error);
                updateDebugInfo('ERROR: ' + error.message + ' - Falling back to regular form submission');
                showAlert('warning', 'AJAX failed. Trying regular form submission...');
                // Fallback to regular form submission
                setTimeout(() => {
                    this.action = 'add_donation_direct.php';
                    this.submit();
                }, 1000);
            });
        });
        
        // Test button click
        const submitBtn = donationForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.addEventListener('click', function(e) {
                console.log('Submit button clicked!');
            });
        }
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
</script>

<?php include 'includes/footer.php'; ?>
