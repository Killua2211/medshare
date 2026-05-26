<?php
// Ultra simple donation form - minimal code
session_start();
require_once 'db.php';
require_once __DIR__ . '/includes/init_donation_tables.php';
ensure_donation_tables($conn);

if (!isset($_SESSION['user_id'])) {
    die('Please <a href="login.php">login</a> first.');
}

// Initialize variables
$msg = '';
$user_id = $_SESSION['user_id'];
$image_path = '';
$is_edit = false;
$edit_id = 0;
$form_data = [
    'name' => '',
    'type' => '',
    'qty' => 1,
    'date' => date('Y-m-d'),
    'cond' => ''
];

// Check if this is an edit
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $is_edit = true;
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM medicine_donations WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $edit_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $form_data = [
            'name' => $row['medicine_name'],
            'type' => $row['type'],
            'qty' => $row['quantity'],
            'date' => $row['expiry_date'],
            'cond' => $row['condition']
        ];
        $image_path = $row['image_path'];
    } else {
        $is_edit = false;
    }
    $stmt->close();
}

if ($_POST) {
    $name = $_POST['name'] ?? '';
    $type = $_POST['type'] ?? '';
    $qty = intval($_POST['qty'] ?? 0);
    $date = $_POST['date'] ?? '';
    $cond = $_POST['cond'] ?? '';
    
    if ($name && $type && $qty > 0 && $date && $cond) {
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/uploads/donations/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $file_name = uniqid('donation_', true) . '.' . $file_extension;
                $target_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = 'uploads/donations/' . $file_name;
                } else {
                    $msg = '<p style="color:orange;">Warning: Image upload failed, but donation will be saved.</p>';
                }
            }
        }
        
        if ($is_edit && $edit_id > 0) {
            // Update existing donation
            if ($image_path === null) {
                // Keep existing image
                $old_stmt = $conn->prepare("SELECT image_path FROM medicine_donations WHERE id = ?");
                $old_stmt->bind_param("i", $edit_id);
                $old_stmt->execute();
                $old_result = $old_stmt->get_result();
                if ($old_row = $old_result->fetch_assoc()) {
                    $image_path = $old_row['image_path'];
                }
                $old_stmt->close();
            }
            
            $stmt = $conn->prepare("UPDATE medicine_donations SET medicine_name = ?, type = ?, quantity = ?, expiry_date = ?, `condition` = ?, image_path = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ssisssii", $name, $type, $qty, $date, $cond, $image_path, $edit_id, $user_id);
        } else {
            // Insert new donation
            $stmt = $conn->prepare("INSERT INTO medicine_donations (user_id, medicine_name, type, quantity, expiry_date, `condition`, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ississs", $user_id, $name, $type, $qty, $date, $cond, $image_path);
        }
        
        if ($stmt->execute()) {
            $msg = '<p style="color:green;font-weight:bold;">SUCCESS! Donation ' . ($is_edit ? 'updated' : 'saved') . '. <a href="donation_list.php">View donations</a></p>';
        } else {
            $msg = '<p style="color:red;">Error: ' . $stmt->error . '</p>';
        }
        $stmt->close();
    } else {
        $msg = '<p style="color:red;">Please fill all required fields.</p>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Donate Medicine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Use website's CSS variables */
        :root {
            --primary: var(--ms-primary);
            --primary-light: var(--ms-light);
            --primary-dark: var(--ms-primary-dark);
            --secondary: var(--ms-secondary);
            --accent: var(--ms-accent);
            --text-color: var(--ms-text);
            --text-light: var(--ms-text-light);
            --muted: var(--ms-muted);
            --card-bg: var(--ms-card);
            --bg-color: var(--ms-bg);
            --bg-secondary: var(--ms-bg-secondary);
            --border-color: var(--ms-border);
            --box-shadow: var(--ms-shadow);
            --box-shadow-hover: var(--ms-shadow-hover);
            
            /* Success and Error Colors */
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            
            /* Typography */
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            --font-display: 'Poppins', var(--font-sans);
            
            /* Spacing */
            --spacing-1: 0.25rem;
            --spacing-2: 0.5rem;
            --spacing-3: 0.75rem;
            --spacing-4: 1rem;
            --spacing-5: 1.25rem;
            --spacing-6: 1.5rem;
            --spacing-8: 2rem;
            
            /* Border Radius */
            --rounded: 0.5rem;
            --rounded-md: 0.75rem;
            --rounded-lg: 1rem;
            
            /* Transitions */
            --transition: all 0.2s ease-in-out;
        }
        
        /* Base Styles */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap');
        
        /* Base Styles */
        body {
            font-family: var(--font-sans);
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-display);
            font-weight: 600;
            line-height: 1.25;
            color: var(--text-color);
            margin-bottom: 1rem;
        }
        
        a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }
        
        a:hover {
            color: var(--primary-light);
            text-decoration: none;
        }
        
        /* Layout */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        /* Form Card */
        .form-card {
            background: var(--card-bg);
            border-radius: var(--rounded-lg);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
            margin: 2rem auto 0;
            border: 1px solid var(--border-color);
            position: relative;
        }
        
        .form-card:hover {
            box-shadow: var(--box-shadow-hover);
            transform: translateY(-2px);
        }
        
        .card-body {
            padding: 2.5rem;
        }
        
        .card-footer {
            background-color: var(--bg-secondary);
            border-top: 1px solid var(--border-color);
            padding: 1.5rem 2.5rem;
            text-align: right;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-color);
        }
        
        .form-control, .form-select {
            display: block;
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--text-color);
            background-color: var(--card-bg);
            background-clip: padding-box;
            border: 1px solid var(--border-color);
            border-radius: var(--rounded);
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(110, 140, 251, 0.25);
        }
        
        .form-control::placeholder {
            color: var(--muted);
            opacity: 1;
        }
        
        .input-group {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            width: 100%;
        }
        
        .input-group-text {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--muted);
            text-align: center;
            white-space: nowrap;
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-right: none;
            border-radius: var(--rounded) 0 0 var(--rounded);
        }
        
        .input-group .form-control {
            position: relative;
            flex: 1 1 auto;
            width: 1%;
            min-width: 0;
            margin-bottom: 0;
            border-radius: 0 var(--rounded) var(--rounded) 0;
            border-left: none;
        }
        
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            user-select: none;
            border: 1px solid transparent;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: var(--rounded);
            transition: var(--transition);
            cursor: pointer;
        }
        
        .btn:focus {
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(110, 140, 251, 0.25);
        }
        
        .btn-primary {
            color: white;
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
        }
        
        .btn-outline-secondary {
            color: var(--text-color);
            border-color: var(--border-color);
            background-color: transparent;
        }
        
        .btn-outline-secondary:hover {
            background-color: var(--bg-secondary);
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .btn-outline-danger {
            color: var(--danger);
            border-color: var(--danger);
        }
        
        .btn-outline-danger:hover {
            color: white;
            background-color: var(--danger);
            border-color: var(--danger);
        }
        
        /* Alerts */
        .alert {
            position: relative;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
            border-radius: var(--rounded);
        }
        
        .alert-success {
            color: #065f46;
            background-color: #d1fae5;
            border-color: #a7f3d0;
        }
        
        .alert-danger {
            color: #991b1b;
            background-color: #fee2e2;
            border-color: #fecaca;
        }
        
        /* Form Sections */
        .form-section {
            margin-bottom: 2rem;
            padding: 2rem;
            background: var(--card-bg);
            border-radius: var(--rounded);
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }
        
        .form-section:hover {
            box-shadow: var(--box-shadow);
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--text-color);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .section-title i {
            color: var(--primary);
            font-size: 1.5rem;
        }
        
        /* Image Upload */
        .image-upload {
            border: 2px dashed var(--border-color);
            border-radius: var(--rounded);
            padding: 2.5rem 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 1.5rem;
            background-color: var(--bg-secondary);
        }
        
        .image-upload:hover {
            border-color: var(--primary);
            background-color: rgba(110, 140, 251, 0.05);
        }
        
        .image-upload i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
            display: block;
            opacity: 0.8;
        }
        
        .image-preview-container {
            margin-top: 1.5rem;
            text-align: center;
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 200px;
            border-radius: var(--rounded);
            border: 1px solid var(--border-color);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }
        
        /* Hero Section */
        .hero-badge {
            display: inline-block;
            background: rgba(110, 140, 251, 0.1);
            color: var(--primary);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
            margin: 1rem auto 1.5rem;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(110, 140, 251, 0.2);
            backdrop-filter: blur(5px);
        }
        
        .hero-title {
            font-size: 2.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
            color: var(--text-color);
        }
        
        .text-muted {
            color: var(--muted) !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.25rem;
            }
            
            .hero-title {
                font-size: 1.75rem;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            .card-footer {
                text-align: center;
            }
            
            .card-footer .btn {
                margin-bottom: 0.5rem;
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'includes/header.php'; ?>
    
    <main class="py-5">
        <div class="container">
            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?php echo strpos($msg, 'Error') !== false ? 'danger' : 'success'; ?> mb-4 alert-dismissible fade show" role="alert">
                    <?php echo $msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="form-card">
                        <div class="card-body">
                            <div class="text-center mb-5">
                                <span class="hero-badge">
                                    <i class="fas fa-pills me-2"></i>Donate Medicine
                                </span>
                                <h1 class="hero-title mb-3"><?php echo $is_edit ? 'Update Donation' : 'Donate Medicine'; ?></h1>
                                <p class="text-muted"><?php echo $is_edit ? 'Update the details of your medicine donation' : 'Fill in the details below to donate your unused medicine'; ?></p>
                            </div>
                            
                            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <input type="hidden" name="donation_id" value="<?php echo $edit_id; ?>">
                            
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Medicine Information</span>
                                </h3>
                                
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="medicineName" class="form-label">Medicine Name <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-pills"></i>
                                                </span>
                                                <input type="text" 
                                                       id="medicineName"
                                                       name="name" 
                                                       class="form-control" 
                                                       value="<?php echo htmlspecialchars($form_data['name']); ?>" 
                                                       placeholder="e.g., Paracetamol 500mg" 
                                                       required>
                                            </div>
                                            <small class="form-text text-muted">Enter the full name of the medicine</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="medicineType" class="form-label">Type <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-tag"></i>
                                                </span>
                                                <select id="medicineType" name="type" class="form-select" required>
                                                    <option value="" disabled selected>Select medicine type</option>
                                                    <option value="Pills" <?php echo $form_data['type'] === 'Pills' ? 'selected' : ''; ?>>Pills/Tablets</option>
                                                    <option value="Syrup" <?php echo $form_data['type'] === 'Syrup' ? 'selected' : ''; ?>>Syrup</option>
                                                    <option value="Injection" <?php echo $form_data['type'] === 'Injection' ? 'selected' : ''; ?>>Injection</option>
                                                    <option value="Drops" <?php echo $form_data['type'] === 'Drops' ? 'selected' : ''; ?>>Drops</option>
                                                    <option value="Ointment" <?php echo $form_data['type'] === 'Ointment' ? 'selected' : ''; ?>>Ointment/Cream</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" 
                                                       id="quantity"
                                                       name="qty" 
                                                       min="1" 
                                                       class="form-control text-end" 
                                                       value="<?php echo htmlspecialchars($form_data['qty']); ?>" 
                                                       required>
                                                <span class="input-group-text">units</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="expiryDate" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="far fa-calendar-alt"></i>
                                                </span>
                                                <input type="date" 
                                                       id="expiryDate"
                                                       name="date" 
                                                       class="form-control" 
                                                       value="<?php echo htmlspecialchars($form_data['date']); ?>" 
                                                       min="<?php echo date('Y-m-d'); ?>" 
                                                       required>
                                            </div>
                                            <small class="form-text text-muted">Must be at least 3 months from now</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="condition" class="form-label">Condition <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-check-circle"></i>
                                                </span>
                                                <select id="condition" name="cond" class="form-select" required>
                                                    <option value="" disabled selected>Select condition</option>
                                                    <option value="New Sealed" <?php echo $form_data['cond'] === 'New Sealed' ? 'selected' : ''; ?>>New & Sealed</option>
                                                    <option value="Opened but good" <?php echo $form_data['cond'] === 'Opened but good' ? 'selected' : ''; ?>>Opened but Good</option>
                                                    <option value="Near Expiry" <?php echo $form_data['cond'] === 'Near Expiry' ? 'selected' : ''; ?>>Near Expiry (3+ months)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            
                            </div>
                            
                            <div class="form-section mt-4">
                                <h3 class="section-title">
                                    <i class="fas fa-camera"></i>
                                    <span>Medicine Photo</span>
                                </h3>
                                <p class="text-muted mb-4">Upload a clear photo of the medicine packaging for verification (optional but recommended)</p>
                                
                                <div id="imageUpload" class="image-upload" onclick="document.getElementById('imageInput').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <h4 class="mt-2 mb-1">Click to upload</h4>
                                    <p class="mb-0">or drag and drop</p>
                                    <p class="small text-muted mt-2 mb-0">JPG, PNG, GIF, or WEBP (Max 5MB)</p>
                                </div>
                                
                                <input type="file" 
                                       name="image" 
                                       id="imageInput" 
                                       accept="image/*" 
                                       class="d-none" 
                                       onchange="previewImage(this)">
                                
                                <div id="imagePreview" class="text-center mt-4">
                                    <?php if (!empty($image_path)): ?>
                                        <div class="d-flex flex-column align-items-center">
                                            <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                                 alt="Medicine Preview" 
                                                 class="image-preview mb-3" 
                                                 id="currentPreviewImg"
                                                 style="max-width: 100%; max-height: 300px;">
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm" 
                                                    onclick="removeImage()">
                                                <i class="fas fa-trash-alt me-1"></i> Remove Photo
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <img id="previewImg" 
                                             src="" 
                                             alt="Preview" 
                                             class="image-preview d-none" 
                                             style="max-width: 100%; max-height: 300px;">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm d-none mt-3" 
                                                id="removeBtn" 
                                                onclick="removeImage()">
                                            <i class="fas fa-trash-alt me-1"></i> Remove
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                                <a href="donation_list.php" class="btn btn-outline-secondary mb-3 mb-sm-0 me-sm-3 w-100 w-sm-auto">
                                    <i class="fas fa-arrow-left me-2"></i>Back to List
                                </a>
                                <div class="d-flex flex-column flex-sm-row w-100 w-sm-auto">
                                    <button type="reset" class="btn btn-outline-secondary me-sm-3 mb-3 mb-sm-0 w-100">
                                        <i class="fas fa-undo me-2"></i>Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-<?php echo $is_edit ? 'save' : 'heart'; ?> me-2"></i>
                                        <?php echo $is_edit ? 'Update Donation' : 'Donate Now' ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</section>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Form validation
        (function () {
            'use strict'
            
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')
            
            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        
                        form.classList.add('was-validated')
                    }, false)
                })
        })()
        
        // Image preview functionality
        function previewImage(input) {
            const preview = document.getElementById('previewImg');
            const removeBtn = document.getElementById('removeBtn');
            const currentPreview = document.getElementById('currentPreviewImg');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    if (currentPreview) currentPreview.classList.add('d-none');
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    removeBtn.classList.remove('d-none');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Remove image preview
        function removeImage() {
            const preview = document.getElementById('previewImg');
            const removeBtn = document.getElementById('removeBtn');
            const imageInput = document.getElementById('imageInput');
            const currentPreview = document.getElementById('currentPreviewImg');
            
            // If we're in edit mode, add a hidden field to indicate image removal
            if (currentPreview && !currentPreview.classList.contains('d-none')) {
                // Create a hidden input to indicate image removal
                const removeInput = document.createElement('input');
                removeInput.type = 'hidden';
                removeInput.name = 'remove_image';
                removeInput.value = '1';
                document.querySelector('form').appendChild(removeInput);
                
                // Hide the current preview
                currentPreview.classList.add('d-none');
            }
            
            // Clear the file input
            if (imageInput) imageInput.value = '';
            
            // Hide the preview and remove button
            if (preview) preview.classList.add('d-none');
            if (removeBtn) removeBtn.classList.add('d-none');
        }
        
        // Enable drag and drop for image upload
        document.addEventListener('DOMContentLoaded', function() {
            const dropArea = document.getElementById('imageUpload');
            const fileInput = document.getElementById('imageInput');
            
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                dropArea.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight() {
                dropArea.classList.add('border-primary', 'bg-light');
            }
            
            function unhighlight() {
                dropArea.classList.remove('border-primary', 'bg-light');
            }
            
            dropArea.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                
                if (files.length) {
                    fileInput.files = files;
                    
                    // Trigger the change event to show the preview
                    const event = new Event('change');
                    fileInput.dispatchEvent(event);
                }
            }
        });
    </script>
</body>
</html>
