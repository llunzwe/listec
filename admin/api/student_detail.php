<?php
// api/student_detail.php
require_once __DIR__ . '/../../config.php';  // __DIR__ = /var/www/html/admin/api

if (!isLoggedIn()) {
    redirect('../login.php');
}
if (!isset($_GET['id'])) {
    redirect('../dashboard.php', 'No student ID provided.', 'error');
}

try {
    $pdo  = getDB();
    $id   = intval($_GET['id']);
    $stmt = $pdo->prepare(
        "SELECT s.*, p.program_name
         FROM students s
         LEFT JOIN programs p ON s.program_id = p.id
         WHERE s.id = ?"
    );
    $stmt->execute([$id]);
    $s = $stmt->fetch();

    if (!$s) {
        redirect('../dashboard.php', 'Student not found.', 'error');
    }

    $statusClass = match ($s['status']) {
        'Active'    => 'badge-success',
        'Pending'   => 'badge-warning',
        'Suspended' => 'badge-danger',
        'Graduated' => 'badge-info',
        default     => 'badge-secondary'
    };
} catch (Exception $e) {
    die('<div class="alert alert-danger p-4">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>');
}
?>
<?php include '../header.php'; ?>   <?php // FIX: was 'header.php' ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">

            <div class="page-header d-flex justify-content-between align-items-center mb-4">
                <h1 class="app-page-title mb-0">Student Details</h1>
                <a href="../dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>

            <div class="app-card shadow-sm">
                <div class="app-card-body p-4">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <h5 class="mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.08em;">Personal Information</h5>
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Student #</dt>
                                <dd class="col-sm-7"><?php echo $s['student_number'] ? htmlspecialchars($s['student_number']) : '<span class="text-muted fst-italic">Pending</span>'; ?></dd>

                                <dt class="col-sm-5">Full Name</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?></dd>

                                <dt class="col-sm-5">ID Number</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['id_number']); ?></dd>

                                <dt class="col-sm-5">Date of Birth</dt>
                                <dd class="col-sm-7"><?php echo $s['dob'] ? date('d F Y', strtotime($s['dob'])) : '–'; ?></dd>

                                <dt class="col-sm-5">Gender</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['gender']); ?></dd>

                                <dt class="col-sm-5">Marital Status</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['marital_status']); ?></dd>

                                <dt class="col-sm-5">Email</dt>
                                <dd class="col-sm-7"><a href="mailto:<?php echo htmlspecialchars($s['email']); ?>"><?php echo htmlspecialchars($s['email']); ?></a></dd>

                                <dt class="col-sm-5">Phone</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['phone']); ?></dd>

                                <dt class="col-sm-5">Address</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars(
                                    implode(', ', array_filter([
                                        $s['address'] ?? '',
                                        $s['city'] ?? '',
                                        $s['province'] ?? '',
                                        $s['postal_code'] ?? '',
                                    ]))
                                ); ?></dd>

                                <?php if (!empty($s['guardian_name'])): ?>
                                <dt class="col-sm-5">Guardian</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['guardian_name']); ?>
                                    <?php if (!empty($s['guardian_phone'])): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($s['guardian_phone']); ?></small>
                                    <?php endif; ?></dd>
                                <?php endif; ?>
                            </dl>
                        </div>

                        <div class="col-md-6">
                            <h5 class="mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.08em;">Academic Information</h5>
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Program</dt>
                                <dd class="col-sm-7"><strong style="color:#062958;"><?php echo htmlspecialchars($s['program_name'] ?? 'Unknown'); ?></strong></dd>

                                <dt class="col-sm-5">Study Mode</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['study_mode']); ?></dd>

                                <dt class="col-sm-5">Status</dt>
                                <dd class="col-sm-7"><span class="badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($s['status']); ?></span></dd>

                                <dt class="col-sm-5">Citizenship</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['citizenship'] ?? '–'); ?></dd>

                                <dt class="col-sm-5">Accommodation</dt>
                                <dd class="col-sm-7"><?php echo htmlspecialchars($s['accommodation'] ?? '–'); ?></dd>

                                <dt class="col-sm-5">Enrollment Date</dt>
                                <dd class="col-sm-7"><?php echo !empty($s['enrollment_date']) ? date('d F Y', strtotime($s['enrollment_date'])) : '<span class="text-muted">Not enrolled</span>'; ?></dd>

                                <dt class="col-sm-5">Registered</dt>
                                <dd class="col-sm-7"><?php echo date('d F Y', strtotime($s['created_at'])); ?></dd>

                                <dt class="col-sm-5">POPI Agreement</dt>
                                <dd class="col-sm-7">
                                    <?php if ($s['popi_agreement']): ?>
                                        <span class="badge badge-success"><i class="fas fa-check me-1"></i>Agreed</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Not agreed</span>
                                    <?php endif; ?>
                                </dd>
                            </dl>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <!-- FIX: links use relative paths within api/ folder -->
                        <a href="student_edit.php?id=<?php echo $s['id']; ?>" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i> Edit Student
                        </a>
                        <a href="student_delete_confirm.php?id=<?php echo $s['id']; ?>" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i> Delete
                        </a>
                        <a href="../dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include '../footer.php'; ?>   <?php // FIX: was 'footer.php' ?>
