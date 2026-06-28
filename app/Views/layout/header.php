<?php
use App\Core\Session;
use App\Core\CSRF;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptName !== '/' && strpos($uri, $scriptName) === 0) {
    $uri = substr($uri, strlen($scriptName));
}
$isHome = ($uri === '/' || $uri === '' || $uri === '/index.php');
$homePrefix = $isHome ? '' : '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'Apex Gym & Fitness' ?></title>
    
    <!-- Meta SEO tags -->
    <meta name="description" content="Welcome to Apex Gym. Build your strength, increase endurance, and track workouts with our ultra-modern facilities, professional coaches, and custom health trackers.">
    <meta name="keywords" content="Gym, Fitness, Powerlifting, Bodybuilding, Yoga, Health, BMI Calculator, Nutrition Plans, Apex Gym">
    <meta name="author" content="Apex Fitness">
    
    <!-- Stylesheets CDNs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Custom Style Sheet -->
    <link href="/css/style.css" rel="stylesheet">
</head>
<body class="position-relative">

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-xl navbar-dark navbar-custom fixed-top">
        <div class="container">
            <?php
            $gymName = $settings['gym_name'] ?? 'APEX GYM';
            $nameParts = explode(' ', $gymName, 2);
            $brandFirst = $nameParts[0];
            $brandSecond = $nameParts[1] ?? '';
            ?>
            <a class="navbar-brand navbar-brand-custom" href="<?= $homePrefix ?>#home">
                <i class="fa-solid fa-dumbbell me-2"></i><?= htmlspecialchars($brandFirst) ?><span><?= htmlspecialchars($brandSecond) ?></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-xl-3 gap-lg-1 gap-md-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#programs">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#plans">Plans</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#trainers">Trainers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#blog">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= $homePrefix ?>#contact">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <?php if (Session::isLoggedIn()): ?>
                        <?php if (Session::getUserRole() === 'admin'): ?>
                            <a href="/admin/dashboard" class="btn btn-neon-blue btn-sm"><i class="fa-solid fa-lock me-2"></i>Admin Panel</a>
                        <?php else: ?>
                            <a href="/dashboard" class="btn btn-neon-blue btn-sm"><i class="fa-solid fa-user me-2"></i>My Dashboard</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="/register" class="btn btn-neon-orange btn-sm">Join Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
