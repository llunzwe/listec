<?php
// ==========================================
// LISTEC Database & System Configuration
// ==========================================

// Database credentials
const DB_HOST = 'localhost';
const DB_NAME = 'listec_db';
const DB_USER = 'root';
const DB_PASS = '016510';
const DB_CHARSET = 'utf8mb4';

// Session timeout (1 hour)
const SESSION_TIMEOUT = 3600;

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Africa/Johannesburg');

// --- NEW: Define Base URL for assets ---
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
define('BASE_URL', $protocol . '://' . $_SERVER['HTTP_HOST']);
// --------------------------------------

// PHPMailer autoload (Composer)
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Get PDO database connection
 */
function getDB()
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database Connection Failed: " . $e->getMessage());
        }
    }
    return $pdo;
}

/**
 * Generate unique student number
 */
function generateStudentNumber($pdo)
{
    $year = date('Y');
    $prefix = "LISTEC-{$year}-";
    $stmt = $pdo->prepare("SELECT MAX(CAST(SUBSTRING(student_number, -4) AS UNSIGNED)) as max_num FROM students WHERE student_number LIKE ?");
    $stmt->execute([$prefix . '%']);
    $result = $stmt->fetch();
    $nextNum = ($result['max_num'] ?? 0) + 1;
    return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
}

/**
 * Sanitize input
 */
function sanitize($data): string
{
    // Handle null values and non-string inputs
    if ($data === null) return '';
    if (!is_string($data)) {
        // Convert non-string to string or return empty
        return is_scalar($data) ? trim((string)$data) : '';
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * JSON response helper
 */
function jsonResponse($data)
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

/**
 * Get upload directory (creates with 0755 permissions)
 */
function getUploadDir($studentId)
{
    $uploadDir = __DIR__ . '/uploads/students/' . intval($studentId) . '/';
    if (!file_exists($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }
    return $uploadDir;
}

/**
 * Get email settings from database
 */
function getEmailSettings($pdo)
{
    try {
        $stmt = $pdo->query("SELECT * FROM email_settings LIMIT 1");
        $settings = $stmt->fetch();
        if ($settings) return $settings;
    } catch (Exception $e) {
    }
    return [
        'smtp_host' => 'localhost',
        'smtp_port' => 587,
        'smtp_username' => null,
        'smtp_password' => null,
        'smtp_encryption' => 'tls',
        'from_email' => 'noreply@listec.co.za',
        'from_name' => 'LISTEC Admissions',
        'reply_to_email' => 'info@listec.co.za',
        'reply_to_name' => 'LISTEC Support',
        'use_smtp' => 0
    ];
}

/**
 * Send email using PHPMailer (SMTP or fallback)
 */
function sendEmail($toEmail, $toName, $subject, $htmlBody, $plainBody = '')
{
    $pdo = getDB();
    $settings = getEmailSettings($pdo);
    $mail = new PHPMailer(true);
    $sent = false;
    $errorMsg = '';

    try {
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'error_log';

        if ($settings['use_smtp']) {
            $mail->isSMTP();
            $mail->Host = $settings['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $settings['smtp_username'];
            $mail->Password = $settings['smtp_password'];
            $mail->SMTPSecure = $settings['smtp_encryption'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $settings['smtp_port'];
        }

        $mail->setFrom($settings['from_email'], $settings['from_name']);
        $mail->addReplyTo($settings['reply_to_email'], $settings['reply_to_name']);
        $mail->addAddress($toEmail, $toName);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = buildEmailTemplate($subject, $htmlBody, $settings['from_name']);
        $mail->AltBody = $plainBody ?: strip_tags($htmlBody);

        $sent = $mail->send();
    } catch (Exception $e) {
        $sent = false;
        $errorMsg = $mail->ErrorInfo;
        // Log detailed error
        error_log("PHPMailer Error: " . $errorMsg, 3, __DIR__ . '/logs/phpmailer_error.log');
    }

    // Log email attempt
    try {
        $logStmt = $pdo->prepare("INSERT INTO email_log (recipient_email, recipient_name, subject, template, status, error_message) VALUES (?, ?, ?, ?, ?, ?)");
        $logStmt->execute([$toEmail, $toName, $subject, 'general', $sent ? 'Sent' : 'Failed', $errorMsg ?: null]);
    } catch (Exception $e) {
    }

    return ['success' => $sent, 'message' => $sent ? 'Email sent' : ($errorMsg ?: 'Failed to send email')];
}

/**
 * Build HTML email template
 */
function buildEmailTemplate($subject, $content, $fromName = 'LISTEC Admissions'): string
{
    return '<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>' . htmlspecialchars($subject) . '</title>
<style>
    body { font-family: Lato, Arial, sans-serif; background: #f1f5f9; margin:0; padding:0; }
    .email-wrapper { max-width:600px; margin:0 auto; background:#fff; }
    .email-header { background:linear-gradient(135deg,#062958,#0b3d87); padding:30px; text-align:center; color:white; }
    .email-header h1 { margin:0; font-size:22px; font-weight:800; }
    .email-body { padding:30px; color:#334155; line-height:1.6; }
    .email-footer { background:#f8fafc; padding:20px; text-align:center; border-top:1px solid #e2e8f0; color:#64748b; font-size:12px; }
</style>
</head>
<body>
<div class="email-wrapper">
    <div class="email-header"><h1>LIMPOPO INSTITUTE</h1><p>Science & Technology</p></div>
    <div class="email-body">' . $content . '</div>
    <div class="email-footer">© 2026 LISTEC</div>
</div>
</body></html>';
}

/**
 * Send registration confirmation email
 */
function sendRegistrationEmail($email, $firstName, $studentNumber, $programName)
{
    $subject = 'Welcome to LISTEC – Registration Successful';
    $html = '<h2 style="color:#062958;">Dear ' . htmlspecialchars($firstName) . ',</h2>
        <p>Thank you for registering with LISTEC. Your application has been received.</p>
        <div style="background:#dbeafe; padding:15px; border-left:4px solid #062958; margin:15px 0;">
            <p style="font-weight:700;">Your Student Number:</p>
            <p style="font-size:24px; font-weight:800; color:#062958;">' . htmlspecialchars($studentNumber) . '</p>
        </div>
        <p><strong>Program:</strong> ' . htmlspecialchars($programName) . '</p>
        <p>Status: <span style="color:#d97706;">Pending Review</span></p>
        <p>You will receive further communication within 3-5 business days.</p>';
    return sendEmail($email, $firstName, $subject, $html);
}

/**
 * Send status update email
 */
function sendStatusUpdateEmail($email, $firstName, $studentNumber, $newStatus)
{
    $colors = ['Active' => '#059669', 'Pending' => '#d97706', 'Suspended' => '#dc2626', 'Graduated' => '#1d4ed8', 'Withdrawn' => '#64748b'];
    $color = $colors[$newStatus] ?? '#64748b';
    $subject = 'LISTEC – Application Status Update';
    $html = '<h2 style="color:#062958;">Dear ' . htmlspecialchars($firstName) . ',</h2>
        <p>Your application status has been updated.</p>
        <div style="background:#dbeafe; padding:15px; border-left:4px solid #062958;">
            <p><strong>Student Number:</strong> ' . htmlspecialchars($studentNumber) . '</p>
            <p><strong>New Status:</strong> <span style="font-size:20px; font-weight:800; color:' . $color . ';">' . htmlspecialchars($newStatus) . '</span></p>
        </div>';
    return sendEmail($email, $firstName, $subject, $html);
}

// ==========================================
// Authentication & Session Management
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn()
{
    if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) return false;
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        logout();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect('login.php', 'Please login to access the admin dashboard.', 'warning');
    }
}

function getCurrentUser()
{
    return isLoggedIn() ? $_SESSION['user'] : null;
}

function hasRole($roles)
{
    $user = getCurrentUser();
    if (!$user) return false;
    $roles = is_string($roles) ? [$roles] : $roles;
    return in_array($user['role'], $roles);
}

function logout()
{
    $_SESSION = [];
    if (isset($_COOKIE[session_name()])) setcookie(session_name(), '', time() - 3600, '/');
    session_destroy();
}

function generateCsrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return true;
    $token = $_POST['csrf_token'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function redirect($url, $message = '', $type = 'success')
{
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit;
}

function flashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'info';
        $msg = $_SESSION['flash_message'];
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return "<div class='alert alert-{$type}'><i class='fas fa-info-circle'></i> " . htmlspecialchars($msg) . "</div>";
    }
    return '';
}

function getPrograms($pdo)
{
    $stmt = $pdo->query("SELECT * FROM programs WHERE is_active = 1 ORDER BY program_name");
    return $stmt->fetchAll();
}