<?php
require_once '../config.php';
requireLogin();
if (!hasRole('Admin')) {
    redirect('dashboard.php', 'Only administrators can manage email settings.', 'error');
}

$pdo = getDB();
$success = '';
$error = '';

$settings = getEmailSettings($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!validateCsrfToken()) throw new Exception('Invalid CSRF token.');
        $stmt = $pdo->prepare("UPDATE email_settings SET smtp_host=?, smtp_port=?, smtp_username=?, smtp_password=?, smtp_encryption=?, from_email=?, from_name=?, reply_to_email=?, reply_to_name=?, use_smtp=? WHERE id=1");
        $stmt->execute([
            sanitize($_POST['smtp_host'] ?? 'localhost'),
            intval($_POST['smtp_port'] ?? 587),
            sanitize($_POST['smtp_username'] ?? ''),
            sanitize($_POST['smtp_password'] ?? ''),
            $_POST['smtp_encryption'] ?? 'tls',
            sanitize($_POST['from_email'] ?? 'noreply@listec.co.za'),
            sanitize($_POST['from_name'] ?? 'LISTEC Admissions'),
            sanitize($_POST['reply_to_email'] ?? 'info@listec.co.za'),
            sanitize($_POST['reply_to_name'] ?? 'LISTEC Support'),
            isset($_POST['use_smtp']) ? 1 : 0
        ]);
        $success = 'Email settings updated successfully!';
        $settings = getEmailSettings($pdo);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Test email
if (isset($_POST['test_email'])) {
    $testTo = sanitize($_POST['test_email_address'] ?? '');
    if (!empty($testTo)) {
        $result = sendEmail($testTo, 'Test User', 'LISTEC – Test Email', '<h2>Test Email</h2><p>This is a test email from LISTEC.</p>');
        if ($result['success']) $success = 'Test email sent successfully to ' . htmlspecialchars($testTo);
        else $error = 'Test email failed: ' . $result['message'];
    } else {
        $error = 'Please enter a valid email address for testing.';
    }
}

$emailLog = $pdo->query("SELECT * FROM email_log ORDER BY sent_at DESC LIMIT 50")->fetchAll();
?>
<?php include 'header.php'; ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="page-header">
                <div>
                    <h1 class="app-page-title">Email Settings</h1>
                    <p>Configure email notifications and SMTP</p>
                </div>
                <div class="actions">
                    <a href="dashboard.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                </div>
            </div>

            <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <div class="app-card shadow-sm mb-4 border-left-decoration">
                <div class="app-card-body p-4">
                    <strong>Current Mode:</strong>
                    <span class="badge <?php echo $settings['use_smtp'] ? 'badge-success' : 'badge-secondary'; ?>">
                    <?php echo $settings['use_smtp'] ? 'SMTP (External Server)' : 'PHP mail() (Server Default)'; ?>
                </span>
                </div>
            </div>

            <div class="app-card shadow-sm mb-4">
                <div class="app-card-header p-3"><h4 class="app-card-title"><i class="fas fa-cog"></i> SMTP Configuration</h4></div>
                <div class="app-card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">SMTP Host</label>
                                <input type="text" class="form-control" name="smtp_host" value="<?php echo htmlspecialchars($settings['smtp_host']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SMTP Port</label>
                                <input type="number" class="form-control" name="smtp_port" value="<?php echo $settings['smtp_port']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SMTP Username</label>
                                <input type="text" class="form-control" name="smtp_username" value="<?php echo htmlspecialchars($settings['smtp_username'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SMTP Password</label>
                                <input type="password" class="form-control" name="smtp_password" value="<?php echo htmlspecialchars($settings['smtp_password'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Encryption</label>
                                <select class="form-select" name="smtp_encryption">
                                    <option value="tls" <?php echo ($settings['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                                    <option value="ssl" <?php echo ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                    <option value="none" <?php echo ($settings['smtp_encryption'] ?? '') === 'none' ? 'selected' : ''; ?>>None</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">From Email</label>
                                <input type="email" class="form-control" name="from_email" value="<?php echo htmlspecialchars($settings['from_email']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">From Name</label>
                                <input type="text" class="form-control" name="from_name" value="<?php echo htmlspecialchars($settings['from_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Reply-To Email</label>
                                <input type="email" class="form-control" name="reply_to_email" value="<?php echo htmlspecialchars($settings['reply_to_email']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Reply-To Name</label>
                                <input type="text" class="form-control" name="reply_to_name" value="<?php echo htmlspecialchars($settings['reply_to_name']); ?>">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="use_smtp" id="use_smtp" <?php echo $settings['use_smtp'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="use_smtp">Use SMTP (instead of PHP mail())</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Settings</button>
                            <button type="submit" name="test_email" value="1" class="btn btn-success"><i class="fas fa-vial"></i> Send Test Email</button>
                        </div>
                        <div class="mt-3">
                            <label for="test_email_address" class="form-label">Test Email Address</label>
                            <input type="email" name="test_email_address" id="test_email_address" class="form-control" placeholder="test@example.com" style="max-width:400px;">
                        </div>
                    </form>
                </div>
            </div>

            <div class="app-card shadow-sm">
                <div class="app-card-header p-3"><h4 class="app-card-title"><i class="fas fa-history"></i> Email Log</h4></div>
                <div class="app-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                            <tr>
                                <th>Date</th>
                                <th>Recipient</th>
                                <th>Subject</th>
                                <th>Template</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($emailLog as $log): ?>
                                <tr>
                                    <td><?php echo date('d M Y H:i', strtotime($log['sent_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($log['recipient_email']); ?></td>
                                    <td><?php echo htmlspecialchars($log['subject']); ?></td>
                                    <td><?php echo htmlspecialchars($log['template']); ?></td>
                                    <td><span class="badge <?php echo $log['status'] === 'sent' ? 'badge-success' : 'badge-danger'; ?>"><?php echo $log['status']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($emailLog)): ?><tr><td colspan="5" class="text-center py-4 text-muted">No emails sent yet.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include 'footer.php'; ?>