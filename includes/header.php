<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$in_dashboard = strpos($_SERVER['PHP_SELF'], '/dashboards/') !== false;
$base_path = $in_dashboard ? '../' : '';
$current_page = basename($_SERVER['PHP_SELF']);
$css_version = @filemtime(__DIR__ . '/../css/style.css') ?: time();

// URL base for links when the app is installed in a subfolder (e.g. /medshare)
$project_folder = basename(dirname(__DIR__)); // e.g. "medshare"
$url_base = '/' . $project_folder . '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedShare - Medicine Donation Platform</title>
    <link rel="icon" type="image/png" href="<?php echo $base_path; ?>icons/heart.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root, [data-bs-theme=light] {
            --bs-primary: #636ccb;
            --bs-primary-rgb: 99, 108, 203;
            --bs-primary-dark: #3c467b;
            --bs-info: #6e8cfb;
            --bs-info-rgb: 110, 140, 251;
            --bs-body-bg: #f8f9fa;
            --bs-body-color: #212529;
            --bs-border-color: #dee2e6;
        }
        
        [data-bs-theme=dark],
        [data-theme=dark] {
            --bs-body-bg: #0f172a;
            --bs-body-color: #e8eaf6;
            --bs-secondary-color: #9aa5d1;
            --bs-border-color: rgba(99, 108, 203, 0.2);
            --bs-light: #1a1f3a;
            --bs-dark: #e8eaf6;
            --bs-white-rgb: 30, 33, 57;
            --bs-black-rgb: 232, 234, 246;
            --bs-dark-rgb: 232, 234, 246;
        }
        
        /* Theme-aware components */
        .bg-light {
            background-color: var(--bs-body-bg) !important;
        }
        
        .text-muted {
            color: var(--bs-secondary-color) !important;
        }
        
        .border-bottom {
            border-bottom-color: var(--bs-border-color) !important;
        }
        
        .navbar {
            --bs-navbar-color: var(--bs-body-color);
            --bs-navbar-hover-color: var(--bs-primary);
            --bs-navbar-active-color: var(--bs-primary);
        }
        
        .card, .modal-content {
            background-color: var(--bs-body-bg);
            border-color: var(--bs-border-color);
        }
        
        .btn-primary, .btn-gradient {
            background: linear-gradient(135deg, #3c467b, #50589c, #636ccb, #6e8cfb) !important;
            background-size: 200% 200% !important;
            border: none !important;
            color: #fff !important;
            animation: gradient-shift 4s ease infinite !important;
            will-change: background-position !important;
        }
        
        .btn-outline-primary {
            --bs-btn-color: var(--bs-primary);
            --bs-btn-border-color: var(--bs-primary);
            --bs-btn-hover-bg: var(--bs-primary);
            --bs-btn-hover-border-color: var(--bs-primary);
            --bs-btn-active-bg: var(--bs-primary);
            --bs-btn-active-border-color: var(--bs-primary);
        }
    </style>
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/style.css?v=<?php echo $css_version; ?>">
</head>
<body data-bs-theme="light" data-theme="light">
    <div class="d-flex flex-column min-vh-100">
        <header class="sticky-top">
            <nav class="navbar navbar-expand-lg navbar-light bg-body shadow-sm border-bottom py-3">
                <div class="container">
                    <a href="<?php echo $url_base; ?>index.php" class="navbar-brand d-flex align-items-center gap-2">
                        <div class="brand-icon rounded-3 d-flex align-items-center justify-content-center">
                            <i class="fas fa-hand-holding-medical"></i>
                        </div>
                        <span class="fw-bold fs-4">MedShare</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="mainNav">
                        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                            <li class="nav-item">
                                <button class="btn btn-link nav-link theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Toggle dark mode">
                                    <i class="fas fa-moon" id="themeIcon"></i>
                                </button>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo $url_base; ?>index.php" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-home me-1"></i> Home
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo $url_base; ?>about.php" class="nav-link <?php echo $current_page === 'about.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-info-circle me-1"></i> About
                                </a>
                            </li>

                            <?php if(isset($_SESSION['user_id'])): ?>
                                <li class="nav-item">
                                    <span class="badge rounded-pill text-bg-primary-subtle text-primary fw-semibold">
                                        <?php echo ucfirst($_SESSION['role']); ?>
                                    </span>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo $url_base; ?>dashboards/<?php echo $_SESSION['role']; ?>_dashboard.php" class="nav-link">
                                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo $url_base; ?>account_settings.php" class="nav-link">
                                        <i class="fas fa-user-cog me-1"></i> Settings
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo $url_base; ?>logout.php" class="nav-link">
                                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                                    </a>
                                </li>
                            <?php elseif(isset($_SESSION['admin'])): ?>
                                <li class="nav-item">
                                    <span class="badge rounded-pill admin-badge fw-semibold">Admin</span>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo $url_base; ?>dashboards/admin_dashboard.php" class="nav-link">
                                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo $url_base; ?>logout.php" class="nav-link">
                                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a href="<?php echo $url_base; ?>login.php" class="nav-link <?php echo $current_page === 'login.php' ? 'active' : ''; ?>">
                                        <i class="fas fa-sign-in-alt me-1"></i> Sign In
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo $url_base; ?>admin_login.php" class="nav-link <?php echo $current_page === 'admin_login.php' ? 'active' : ''; ?>">
                                        <i class="fas fa-lock me-1"></i> Admin
                                    </a>
                                </li>
                                <li class="nav-item ms-lg-2">
                                    <a href="<?php echo $url_base; ?>register.php" class="btn btn-primary rounded-pill px-4">
                                        <i class="fas fa-user-plus me-1"></i> Create Account
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main class="flex-grow-1">