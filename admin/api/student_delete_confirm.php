<?php
// api/student_delete_confirm.php
require_once __DIR__ . '/../../config.php';  // __DIR__ = /var/www/html/admin/api
requireLogin();

if (!hasRole(['Admin', 'Registrar'])) {
    redirect('../dashboard.php', 'Permission denied.', 'error');
}
if (!isset($_GET['id'])) {
    redirect('../dashboard.php', 'No student ID provided.', 'error');
}

$id  = intval($_GET['id']);
$pdo = getDB();
$stmt = $pdo->prepare("SELECT id, first_name, last_name FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    redirect('../dashboard.php', 'Student not found.', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!validateCsrfToken()) throw new Exception('Invalid CSRF token.');

        $pdo->prepare("DELETE FROM student_documents WHERE student_id = ?")->execute([$id]);
        $del = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $del->execute([$id]);

        if ($del->rowCount() > 0) {
            redirect('../dashboard.php', 'Student deleted successfully.', 'success');
        } else {
            redirect('../dashboard.php', 'Student not found.', 'error');
        }
    } catch (Exception $e) {
        redirect('../dashboard.php', 'Delete failed: ' . $e->getMessage(), 'error');
    }
}
?>
<?php include '../header.php'; ?>   <?php // FIX: was 'header.php' ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="app-card shadow-sm">
                <div class="app-card-body p-4 text-center">
                    <div class="mb-3"><i class="fas fa-exclamation-triangle text-danger" style="font-size:3rem;"></i></div>
                    <h3 class="mb-3">Delete Student</h3>
                    <p class="lead">Are you sure you want to delete
                        <strong><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></strong>?
                    </p>
                    <p class="text-danger">This action cannot be undone. All related documents will also be removed.</p>
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i> Yes, Delete
                            </button>
                        </form>
                        <a href="../dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include '../footer.php'; ?>   <?php // FIX: was 'footer.php' ?>
