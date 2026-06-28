<?php
use App\Core\Session;
use App\Core\CSRF;

// Get page uri helper to mark sidebar links active
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptName !== '/' && strpos($uri, $scriptName) === 0) {
    $uri = substr($uri, strlen($scriptName));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'Member Panel - Apex Gym' ?></title>
    
    <!-- CDNs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Custom Style -->
    <link href="/css/style.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

    <!-- Top Dashboard Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top px-3">
        <div class="container-fluid">
            <a class="navbar-brand navbar-brand-custom" href="/dashboard">
                <i class="fa-solid fa-dumbbell me-2 text-info"></i>APEX<span>MEMBER</span>
            </a>
            
            <div class="d-flex align-items-center ms-auto">
                <a href="/" class="btn btn-outline-secondary btn-sm me-3"><i class="fa-solid fa-house me-1"></i> Public Site</a>
                <span class="text-secondary me-3 d-none d-md-inline">Welcome, <strong><?= Session::getUserName() ?></strong></span>
                <a href="/logout" class="btn btn-neon-orange btn-sm"><i class="fa-solid fa-sign-out me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- Side Menu + Content Wrapper -->
    <div class="dashboard-container">
        
        <!-- Sidebar Navigation -->
        <div class="dashboard-sidebar">
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="/dashboard" class="sidebar-link <?= ($uri === '/dashboard') ? 'active' : '' ?>">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/profile" class="sidebar-link <?= ($uri === '/dashboard/profile') ? 'active' : '' ?>">
                        <i class="fa-solid fa-user-gear"></i> Profile Settings
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/membership" class="sidebar-link <?= ($uri === '/dashboard/membership') ? 'active' : '' ?>">
                        <i class="fa-solid fa-id-card"></i> Membership Plan
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/workouts" class="sidebar-link <?= ($uri === '/dashboard/workouts') ? 'active' : '' ?>">
                        <i class="fa-solid fa-dumbbell"></i> Workout Plans
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/diets" class="sidebar-link <?= ($uri === '/dashboard/diets') ? 'active' : '' ?>">
                        <i class="fa-solid fa-plate-wheat"></i> Diet Plans
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/attendance" class="sidebar-link <?= ($uri === '/dashboard/attendance') ? 'active' : '' ?>">
                        <i class="fa-solid fa-calendar-check"></i> Attendance Tracking
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/bmi" class="sidebar-link <?= ($uri === '/dashboard/bmi') ? 'active' : '' ?>">
                        <i class="fa-solid fa-calculator"></i> BMI Tracking
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/progress" class="sidebar-link <?= ($uri === '/dashboard/progress') ? 'active' : '' ?>">
                        <i class="fa-solid fa-weight-scale"></i> Progress Tracking
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/notifications" class="sidebar-link <?= ($uri === '/dashboard/notifications') ? 'active' : '' ?>">
                        <i class="fa-solid fa-bell"></i> Notifications
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/dashboard/payments" class="sidebar-link <?= ($uri === '/dashboard/payments') ? 'active' : '' ?>">
                        <i class="fa-solid fa-receipt"></i> Payment History
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Workspace Area -->
        <main class="dashboard-main py-4">
            <div class="container-fluid">
                
                <!-- System Flash Alerts -->
                <?php if ($flash = get_flash('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 bg-success bg-opacity-10 text-success mb-4" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i><?= $flash['message'] ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if ($flash = get_flash('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 bg-danger bg-opacity-10 text-danger mb-4" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i><?= $flash['message'] ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
