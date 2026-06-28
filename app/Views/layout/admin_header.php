<?php
use App\Core\Session;
use App\Core\CSRF;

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
    <title><?= isset($page_title) ? $page_title : 'Admin Panel - Apex Gym' ?></title>
    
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

    <!-- Side Menu + Content Wrapper -->
    <div class="dashboard-container admin-container">
        
        <!-- Sidebar Navigation -->
        <div class="dashboard-sidebar d-flex flex-column justify-content-between">
            <div>
                <!-- Brand logo area in sidebar -->
                <div class="p-4 border-bottom border-secondary border-opacity-25 text-center">
                    <a class="navbar-brand navbar-brand-custom fs-4 text-decoration-none animate-brand" href="/admin/dashboard">
                        <i class="fa-solid fa-lock text-warning me-2"></i>APEX<span>ADMIN</span>
                    </a>
                </div>
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="/admin/dashboard" class="sidebar-link <?= ($uri === '/admin/dashboard') ? 'active' : '' ?>">
                            <i class="fa-solid fa-chart-pie"></i> Analytics
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/members" class="sidebar-link <?= ($uri === '/admin/members') ? 'active' : '' ?>">
                            <i class="fa-solid fa-users"></i> Member Manager
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/trainers" class="sidebar-link <?= ($uri === '/admin/trainers') ? 'active' : '' ?>">
                            <i class="fa-solid fa-user-tie"></i> Trainers Manager
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/programs" class="sidebar-link <?= ($uri === '/admin/programs') ? 'active' : '' ?>">
                            <i class="fa-solid fa-calendar-days"></i> Programs & Timetable
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/plans" class="sidebar-link <?= ($uri === '/admin/plans') ? 'active' : '' ?>">
                            <i class="fa-solid fa-tags"></i> Membership Plans
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/attendance" class="sidebar-link <?= ($uri === '/admin/attendance') ? 'active' : '' ?>">
                            <i class="fa-solid fa-clipboard-user"></i> Attendance Tracking
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/payments" class="sidebar-link <?= ($uri === '/admin/payments') ? 'active' : '' ?>">
                            <i class="fa-solid fa-file-invoice-dollar"></i> Payments Billing
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/blog" class="sidebar-link <?= ($uri === '/admin/blog') ? 'active' : '' ?>">
                            <i class="fa-solid fa-newspaper"></i> Blog Articles
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/gallery" class="sidebar-link <?= ($uri === '/admin/gallery') ? 'active' : '' ?>">
                            <i class="fa-solid fa-images"></i> Gallery Manager
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/testimonials" class="sidebar-link <?= ($uri === '/admin/testimonials') ? 'active' : '' ?>">
                            <i class="fa-solid fa-comment-dots"></i> Testimonials Mod
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/messages" class="sidebar-link <?= ($uri === '/admin/messages') ? 'active' : '' ?>">
                            <i class="fa-solid fa-envelope-open"></i> Messages Inbox
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/reports" class="sidebar-link <?= ($uri === '/admin/reports') ? 'active' : '' ?>">
                            <i class="fa-solid fa-file-contract"></i> Reports & Logs
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/notifications" class="sidebar-link <?= ($uri === '/admin/notifications') ? 'active' : '' ?>">
                            <i class="fa-solid fa-bullhorn"></i> Broadcasts
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/admin/settings" class="sidebar-link <?= ($uri === '/admin/settings') ? 'active' : '' ?>">
                            <i class="fa-solid fa-gears"></i> System Settings
                        </a>
                    </li>
                    
                    <!-- Mobile view sidebar links -->
                    <li class="sidebar-item d-lg-none">
                        <a href="/" class="sidebar-link">
                            <i class="fa-solid fa-house"></i> Public Site
                        </a>
                    </li>
                    <li class="sidebar-item d-lg-none">
                        <a href="/logout" class="sidebar-link text-warning">
                            <i class="fa-solid fa-sign-out"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Sidebar Footer controls (Desktop Only) -->
            <div class="p-3 border-top border-secondary border-opacity-25 bg-black bg-opacity-20 d-none d-lg-block">
                <a href="/" class="btn btn-outline-secondary btn-sm w-100 mb-2 py-2"><i class="fa-solid fa-house me-2"></i>Public Site</a>
                <a href="/logout" class="btn btn-neon-orange btn-sm w-100 py-2"><i class="fa-solid fa-sign-out me-2"></i>Logout</a>
            </div>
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
