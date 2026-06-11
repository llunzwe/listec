<?php
// includes/navbar.php

// Ensure BASE_URL is defined
if (!defined('BASE_URL') && file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
}

// Get database connection and fetch faculties
if (!isset($pdo)) {
    $pdo = getDB();
}

$navbar_faculties = [];
try {
    $stmt = $pdo->prepare("SELECT id, name, slug FROM faculties WHERE is_active = 1 ORDER BY name");
    $stmt->execute();
    $navbar_faculties = $stmt->fetchAll();
} catch (Exception $e) {
    $navbar_faculties = [];
}
?>
<header class="navbar-header">

    <div class="navbar-wrapper">

        <div id="navbar" class="navbar">

            <!-- LEFT -->
            <div class="navbar-left">

                <a href="<?php echo BASE_URL; ?>/index.php">
                    <img
                            src="<?php echo BASE_URL; ?>/assets/logo/logo-2.png"
                            alt="Logo"
                            class="logo">
                </a>

                <div class="logo-text">
                    <h1>LIMPOPO</h1>
                    <p>Institute of Science & Technology</p>
                </div>

            </div>

            <!-- DESKTOP MENU -->
            <nav class="desktop-nav">

                <ul>

                    <li class="navlinks">
                        <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
                    </li>

                    <li class="navlinks">
                        <a href="<?php echo BASE_URL; ?>/public/about.php">About Us</a>
                    </li>

                    <!-- Faculties -->
                    <li class="dropdown">

                        <button class="dropdown-btn">
                            Faculties
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>

                        <div class="dropdown-menu">
                            <a href="<?php echo BASE_URL; ?>/public/faculties.php">All Faculties</a>
                            <?php foreach ($navbar_faculties as $faculty): ?>
                                <a href="<?php echo BASE_URL; ?>/public/faculties.php?slug=<?php echo htmlspecialchars($faculty['slug']); ?>">
                                    <?php echo htmlspecialchars($faculty['name']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>

                    </li>

                    <!-- Academics -->
                    <li class="dropdown">

                        <button class="dropdown-btn">
                            Academics
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="size-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>

                        <div class="dropdown-menu">

                            <a href="https://listecaccesscard.netlify.app/support-form">
                                Student Enquiries
                            </a>

                            <a href="https://listec.moodlecloud.com">
                                E-Learning Portal
                            </a>

                            <a href="<?php echo BASE_URL; ?>/public/media.php">
                                News & Media
                            </a>

                            <a href="<?php echo BASE_URL; ?>/public/campus-addresses.php">
                                Campus Addresses
                            </a>

                            <a href="<?php echo BASE_URL; ?>/public/payment-banking-details.php">
                                Payment / Banking Details
                            </a>

                        </div>

                    </li>

                </ul>

            </nav>

            <!-- RIGHT -->
            <div class="navbar-actions">

                <button class="search-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                    </svg>
                </button>

                <a href="<?php echo BASE_URL; ?>/public/enquire.php" class="enquire-btn">
                    Enquire
                </a>

                <a href="<?php echo BASE_URL; ?>/public/register.php" class="apply-btn">
                    Apply Now
                </a>

            </div>

            <!-- MOBILE BUTTON -->
            <button id="mobileToggle" class="mobile-toggle">
                ☰
            </button>

        </div>

        <!-- MOBILE MENU -->
        <div id="mobileMenu" class="mobile-menu">

            <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
            <a href="<?php echo BASE_URL; ?>/public/about.php">About Us</a>

            <div class="mobile-dropdown">

                <button class="mobile-dropdown-btn">
                    Faculties
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>

                <div class="mobile-dropdown-content">
                    <a href="<?php echo BASE_URL; ?>/public/faculties.php">All Faculties</a>
                    <?php foreach ($navbar_faculties as $faculty): ?>
                        <a href="<?php echo BASE_URL; ?>/public/faculties.php?slug=<?php echo htmlspecialchars($faculty['slug']); ?>">
                            <?php echo htmlspecialchars($faculty['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

            </div>

            <div class="mobile-dropdown">

                <button class="mobile-dropdown-btn">
                    Academics
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>

                <div class="mobile-dropdown-content">

                    <a href="https://listecaccesscard.netlify.app/support-form">
                        Student Enquiries
                    </a>
                    <a href="https://listec.moodlecloud.com">E-Learning Portal</a>
                    <a href="<?php echo BASE_URL; ?>/public/media.php">News & Media</a>
                    <a href="<?php echo BASE_URL; ?>/public/campus-addresses.php">Campus Addresses</a>
                    <a href="<?php echo BASE_URL; ?>/public/payment-banking-details.php">
                        Payment Details
                    </a>

                </div>

            </div>

            <a href="<?php echo BASE_URL; ?>/public/register.php" class="mobile-apply">
                Apply Now
            </a>

            <a href="<?php echo BASE_URL; ?>/public/enquire.php" class="mobile-enquire">
                Enquire
            </a>

        </div>

    </div>

</header>

<!-- Load CSS and JS using BASE_URL -->
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/navbar.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/footer.css">
<script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>