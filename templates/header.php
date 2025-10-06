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
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Crete+Round:ital@0;1&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    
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
    
    <!-- Top Information Bar -->
    <div class="top-info-bar">
        <div class="top-info-content">
            <div class="helpline-info">
                <i class="fas fa-home me-2"></i>
                <i class="fas fa-phone me-2"></i>
                <span>HELPLINE: (042) 111-22-22-77 (Monday to Saturday 8:00 AM - 5:00 PM)</span>
            </div>
        </div>
    </div>
    
    <!-- Custom Green Header -->
    <header class="custom-green-header">
        <div class="header-content">
            <div class="header-left">
                <div class="logo-section">
                    <img src="/images/Logo-eStamp.png" alt="e-Stamping Logo" class="logo-image">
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
    
    <!-- Breadcrumb Bar -->
    <div class="breadcrumb-bar">
        <div class="breadcrumb-content">
            <?php if (!$isLoginPage): ?>
                <span class="breadcrumb-item">
                    <a href="/dashboard">
                        <i class="fas fa-home"></i> Home
                    </a>
                </span>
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
                } elseif (strpos($currentPath, '/profile') !== false) {
                    $breadcrumbs[] = ['name' => 'Profile', 'url' => '/profile'];
                } elseif (strpos($currentPath, '/dashboard') !== false || $currentPath === '/' || $currentPath === '') {
                    // Already on home, no additional breadcrumb needed
                }
                
                foreach ($breadcrumbs as $breadcrumb) {
                    echo '<span class="breadcrumb-separator"> > </span>';
                    echo '<span class="breadcrumb-item active">' . htmlspecialchars($breadcrumb['name']) . '</span>';
                }
                ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Content -->
    <?php if ($isLoginPage): ?>
        <!-- Full page for login -->
    <?php else: ?>
        <main class="container mt-4 flex-grow-1">
    <?php endif; ?>
