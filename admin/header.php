<?php
require_once __DIR__ . '/../config.php';  // __DIR__ = /var/www/html/admin — always correct

// Absolute admin base URL (e.g. "/admin") — works from any subdirectory like api/
$_adminBase = str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__);
if (!isLoggedIn()) {
    redirect('login.php');
}
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTEC – Admin</title>
    <link rel="shortcut icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">

    <!-- FontAwesome JS -->
    <script defer src="<?php echo $_adminBase; ?>/assets/plugins/fontawesome/js/all.min.js"></script>

    <!-- Portal App CSS -->
    <link id="theme-style" rel="stylesheet" href="<?php echo $_adminBase; ?>/assets/css/portal.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <style>
        /* Flash message styling */
        .flash-message { position: fixed; top: 70px; right: 20px; z-index: 9999; min-width: 300px; animation: fadeInOut 4s forwards; }
        @keyframes fadeInOut { 0%{opacity:0;transform:translateY(-10px)} 10%{opacity:1;transform:translateY(0)} 80%{opacity:1} 100%{opacity:0;transform:translateY(-10px)} }
    </style>
</head>
<body class="app">

<!-- Header -->
<header class="app-header fixed-top">
    <div class="app-header-inner">
        <div class="container-fluid py-2">
            <div class="app-header-content">
                <div class="row justify-content-between align-items-center">

                    <div class="col-auto">
                        <a id="sidepanel-toggler" class="sidepanel-toggler d-inline-block d-xl-none" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" role="img"><title>Menu</title><path stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="2" d="M4 7h22M4 15h22M4 23h22"></path></svg>
                        </a>
                    </div>

                    <!-- Required by app.js — mobile search trigger -->
                    <div class="search-mobile-trigger d-sm-none col">
                        <i class="search-mobile-trigger-icon fas fa-search"></i>
                    </div>

                    <!-- Search box (hidden on mobile until triggered) -->
                    <div class="app-search-box col">
                        <form class="app-search-form" onsubmit="return false;">
                            <input type="text" placeholder="Search students..." name="search" class="form-control search-input">
                            <button type="submit" class="btn search-btn btn-primary" value="Search">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                    <div class="app-utilities col-auto">
                        <div class="app-utility-item app-user-dropdown dropdown">
                            <a class="dropdown-toggle d-flex align-items-center gap-2 text-decoration-none"
                               id="user-dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                                <i class="fas fa-user-circle fa-lg"></i>
                                <span class="d-none d-md-inline"><?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="user-dropdown-toggle">
                                <li><span class="dropdown-item-text text-muted small"><?php echo htmlspecialchars($user['role'] ?? ''); ?></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Log Out</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</header>

<!-- Sidepanel -->
<div id="app-sidepanel" class="app-sidepanel">
    <div id="sidepanel-drop" class="sidepanel-drop"></div>
    <div class="sidepanel-inner d-flex flex-column">
        <a href="#" id="sidepanel-close" class="sidepanel-close d-xl-none">&times;</a>
        <div class="app-branding">
            <a class="app-logo" href="dashboard.php">
                <img class="logo-icon me-2" src="<?php echo $_adminBase; ?>/assets/images/app-logo.svg" alt="logo">
                <span class="logo-text">LIMPOPO</span>
            </a>
        </div>
        <nav id="app-nav-main" class="app-nav app-nav-main flex-grow-1">
            <ul class="app-menu list-unstyled accordion" id="menu-accordion">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                        <span class="nav-icon"><i class="fas fa-users"></i></span>
                        <span class="nav-link-text">Students</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'programs.php' ? 'active' : ''; ?>" href="programs.php">
                        <span class="nav-icon"><i class="fas fa-folder"></i></span>
                        <span class="nav-link-text">Programs</span>
                    </a>
                </li>
                <?php if (hasRole('Admin')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'email_settings.php' ? 'active' : ''; ?>" href="email_settings.php">
                            <span class="nav-icon"><i class="fas fa-envelope"></i></span>
                            <span class="nav-link-text">Email Settings</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="../public/register.php" target="_blank">
                        <span class="nav-icon"><i class="fas fa-user-plus"></i></span>
                        <span class="nav-link-text">New Registration</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../index.php" target="_blank">
                        <span class="nav-icon"><i class="fas fa-globe"></i></span>
                        <span class="nav-link-text">Website</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span>
                        <span class="nav-link-text">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<div class="app-wrapper">

<?php
// Flash message display
if (!empty($_SESSION['flash_message'])): ?>
    <div class="flash-message alert alert-<?php echo htmlspecialchars($_SESSION['flash_type'] ?? 'info'); ?> shadow">
        <?php echo htmlspecialchars($_SESSION['flash_message']); ?>
    </div>
<?php
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
endif;
?>
