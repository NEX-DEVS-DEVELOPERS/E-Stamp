<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'E-Stamp Online'); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
    <?php if (isset($page_title) && (strpos($page_title, 'Stamp') !== false || strpos($page_title, 'Reports') !== false)): ?>
    <link href="/assets/css/stamp-form.css" rel="stylesheet">
    <?php endif; ?>
    <?php if (isset($page_title) && strpos($page_title, 'Settings') !== false): ?>
    <link href="/assets/css/settings.css" rel="stylesheet">
    <?php endif; ?>
    
    <meta name="description" content="<?php echo htmlspecialchars($description ?? 'Digital Stamp Issuing System'); ?>">
</head>
<body>
    <?php 
    // Hide navigation on login page
    $currentPage = $_SERVER['REQUEST_URI'] ?? '';
    $isLoginPage = strpos($currentPage, '/login') !== false;
    ?>
    
    <?php if (!$isLoginPage): ?>
    <!-- Custom Green Header -->
    <header class="custom-green-header">
        <div class="header-content">
            <div class="header-left">
                <div class="logo-section">
                    <div class="logo-text">
                        <span class="logo-main">e-Stamping</span>
                        <div class="logo-subtitle">AUTOMATION OF STAMP PAPER</div>
                        <div class="logo-description">A PROJECT OF BOARD OF REVENUE & PUNJAB LAND RECORDS AUTHORITY</div>
                    </div>
                </div>
            </div>
            
            <div class="header-right">
                <?php if (isLoggedIn()): ?>
                    <div class="user-info">
                        <div class="user-menu">
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-1"></i>
                                    <?php echo htmlspecialchars($user['username'] ?? 'User'); ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/profile">Profile</a></li>
                                    <li><a class="dropdown-item" href="/settings">Settings</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="/logout">Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="auth-links">
                        <a href="/login" class="auth-link">Login</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <?php if (!$isLoginPage): ?>
    <!-- Breadcrumb Navigation -->
    <nav class="breadcrumb-nav">
        <div class="breadcrumb-container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/dashboard">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <?php
                // Generate breadcrumb based on current page
                $currentPath = $_SERVER['REQUEST_URI'] ?? '';
                $breadcrumbs = [];
                
                if (strpos($currentPath, '/stamp/issuance') !== false) {
                    $breadcrumbs[] = ['name' => 'Stamp Issuance', 'url' => '/stamp/issuance'];
                } elseif (strpos($currentPath, '/stamp/verify') !== false) {
                    $breadcrumbs[] = ['name' => 'Verify Stamp', 'url' => '/stamp/verify'];
                } elseif (strpos($currentPath, '/stamp/reports') !== false || strpos($currentPath, '/reports') !== false) {
                    $breadcrumbs[] = ['name' => 'View Reports', 'url' => '/stamp/reports'];
                } elseif (strpos($currentPath, '/settings') !== false) {
                    $breadcrumbs[] = ['name' => 'Settings', 'url' => '/settings'];
                } elseif (strpos($currentPath, '/dashboard') !== false || $currentPath === '/' || $currentPath === '') {
                    // Already on home, no additional breadcrumb needed
                }
                
                foreach ($breadcrumbs as $breadcrumb) {
                    echo '<li class="breadcrumb-item active">' . htmlspecialchars($breadcrumb['name']) . '</li>';
                }
                ?>
            </ol>
        </div>
    </nav>
    <?php endif; ?>

    <!-- Main Content -->
    <?php if ($isLoginPage): ?>
        <!-- Full page for login -->
    <?php else: ?>
        <main class="container mt-4 flex-grow-1">
    <?php endif; ?>
    <?php endif; ?>
