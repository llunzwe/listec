<?php
// ==============================================
// ERROR HANDLING FOR DEVELOPMENT & DEBUGGING
// ==============================================

// Define debug mode (set to false in production)
const DEBUG_MODE = true;

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', DEBUG_MODE ? 1 : 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// Create logs directory if it doesn't exist
$logDir = __DIR__ . '/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

// Custom error handler
function customErrorHandler($errno, $errstr, $errfile, $errline): bool
{
    $logMessage = sprintf(
        "[%s] Error [%d]: %s in %s on line %d\n",
        date('Y-m-d H:i:s'),
        $errno,
        $errstr,
        $errfile,
        $errline
    );
    error_log($logMessage, 3, __DIR__ . '/logs/error.log');

    if (DEBUG_MODE) {
        // Display detailed error for debugging
        echo "<div style='background:#fee2e2; border:1px solid #dc2626; padding:15px; margin:10px; border-radius:8px; font-family:monospace;'>";
        echo "<strong>Error:</strong> $errstr<br>";
        echo "<strong>File:</strong> $errfile (line $errline)<br>";
        echo "<strong>Code:</strong> $errno</div>";
    }
    return true;
}

// Custom exception handler
function customExceptionHandler($exception)
{
    $logMessage = sprintf(
        "[%s] Uncaught Exception: %s in %s on line %d\nTrace:\n%s\n",
        date('Y-m-d H:i:s'),
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine(),
        $exception->getTraceAsString()
    );
    error_log($logMessage, 3, __DIR__ . '/logs/error.log');

    if (DEBUG_MODE) {
        echo "<div style='background:#fee2e2; border:1px solid #dc2626; padding:15px; margin:10px; border-radius:8px; font-family:monospace;'>";
        echo "<strong>Exception:</strong> " . htmlspecialchars($exception->getMessage()) . "<br>";
        echo "<strong>File:</strong> " . $exception->getFile() . " (line " . $exception->getLine() . ")<br>";
        echo "<strong>Trace:</strong><pre>" . htmlspecialchars($exception->getTraceAsString()) . "</pre></div>";
    } else {
        // Show generic error in production
        echo "<div style='background:#fee2e2; border:1px solid #dc2626; padding:15px; margin:10px; border-radius:8px;'>";
        echo "<strong>Oops!</strong> Something went wrong. Please try again later or contact support.</div>";
    }
}

// Shutdown function to catch fatal errors
function shutdownHandler()
{
    $lastError = error_get_last();
    if ($lastError && in_array($lastError['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        $logMessage = sprintf(
            "[%s] Fatal Error [%d]: %s in %s on line %d\n",
            date('Y-m-d H:i:s'),
            $lastError['type'],
            $lastError['message'],
            $lastError['file'],
            $lastError['line']
        );
        error_log($logMessage, 3, __DIR__ . '/logs/error.log');

        if (DEBUG_MODE) {
            echo "<div style='background:#fee2e2; border:1px solid #dc2626; padding:15px; margin:10px; border-radius:8px; font-family:monospace;'>";
            echo "<strong>Fatal Error:</strong> " . htmlspecialchars($lastError['message']) . "<br>";
            echo "<strong>File:</strong> " . $lastError['file'] . " (line " . $lastError['line'] . ")<br>";
            echo "<strong>Type:</strong> " . $lastError['type'] . "</div>";
        }
    }
}

// Register error handlers
set_error_handler('customErrorHandler');
set_exception_handler('customExceptionHandler');
register_shutdown_function('shutdownHandler');

// ==============================================
// END ERROR HANDLING
// ==============================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/assets/logo/icon.png"/>
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/navbar.css">
    <link rel="stylesheet" href="/assets/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>LISTEC | Welcome</title>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="hero">

    <!-- Background Video -->
    <video autoplay muted loop playsinline class="hero-video">
        <source src="/assets/video/hero_video.mp4" type="video/mp4">
    </video>

    <!-- Overlay -->
    <div class="overlay"></div>

    <!-- Content -->
    <div class="hero-content">
        <div class="container">
            <div class="hero-text">

                <h1>
                    Shape Your Future With Innovation & Excellence
                </h1>

                <p>
                    Discover world-class education, hybrid learning,
                    modern facilities, and career-focused programmes
                    designed to prepare you for the future of technology,
                    business, engineering, and health sciences.
                </p>

                <div class="hero-buttons">
                    <a href="/public/register.php" class="btn btn-primary">
                        Apply Now
                    </a>

                    <a href="/public/about.php" class="btn btn-secondary">
                        Learn More
                    </a>
                </div>

            </div>
        </div>
    </div>

    <div class="bottom-fade"></div>

</section>

<?php include 'includes/logocloud.php'; ?>
<?php include 'includes/cta-section.php'; ?>
<?php include 'includes/programs.php'; ?>
<?php include 'includes/podcast.php'; ?>
<?php include 'includes/student-benefit.php'; ?>
<?php include 'includes/staff-section.php'; ?>
<?php include 'includes/testimonals.php'; ?>
<?php include 'includes/map-section.php'; ?>
<?php include 'includes/footer.php'; ?>

<?php include 'includes/chatbot.php'; ?>

</body>
</html>