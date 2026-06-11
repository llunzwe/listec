<?php
// api/student_edit.php
require_once __DIR__ . '/../../config.php';  // __DIR__ = /var/www/html/admin/api
requireLogin();

if (!hasRole(['Admin', 'Registrar'])) {
    redirect('../dashboard.php', 'You do not have permission to edit students.', 'error');
}
if (!isset($_GET['id'])) {
    redirect('../dashboard.php', 'No student ID provided.', 'error');
}

$pdo = getDB();
$id  = intval($_GET['id']);
$stmt = $pdo->prepare(
    "SELECT s.*, p.program_name FROM students s LEFT JOIN programs p ON s.program_id = p.id WHERE s.id = ?"
);
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    redirect('../dashboard.php', 'Student not found.', 'error');
}

$programs = getPrograms($pdo);
$success  = '';
$error    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!validateCsrfToken()) throw new Exception('Invalid CSRF token.');

        $stmt = $pdo->prepare(
            "UPDATE students
             SET first_name=?, last_name=?, gender=?, marital_status=?, ethnic_group=?,
                 home_language=?, id_number=?, dob=?, email=?, phone=?,
                 guardian_name=?, guardian_phone=?, address=?, city=?, province=?,
                 postal_code=?, program_id=?, study_mode=?, citizenship=?,
                 accommodation=?, status=?, popi_agreement=?
             WHERE id=?"
        );
        $stmt->execute([
            sanitize($_POST['first_name']    ?? ''),
            sanitize($_POST['last_name']     ?? ''),
            $_POST['gender'],
            $_POST['marital_status'],
            sanitize($_POST['ethnic_group']  ?? ''),
            sanitize($_POST['home_language'] ?? ''),
            sanitize($_POST['id_number']     ?? ''),
            $_POST['dob'],
            sanitize($_POST['email']         ?? ''),
            sanitize($_POST['phone']         ?? ''),
            sanitize($_POST['guardian_name'] ?? ''),
            sanitize($_POST['guardian_phone']?? ''),
            sanitize($_POST['address']       ?? ''),
            sanitize($_POST['city']          ?? ''),
            sanitize($_POST['province']      ?? ''),
            sanitize($_POST['postal_code']   ?? ''),
            intval($_POST['program_id']),
            $_POST['study_mode'],
            $_POST['citizenship'],
            $_POST['accommodation'],
            $_POST['status'],
            isset($_POST['popi_agreement']) ? 1 : 0,
            $id,
        ]);
        $success = 'Student updated successfully.';

        // Refresh student data after save
        $stmt = $pdo->prepare(
            "SELECT s.*, p.program_name FROM students s LEFT JOIN programs p ON s.program_id = p.id WHERE s.id = ?"
        );
        $stmt->execute([$id]);
        $student = $stmt->fetch();

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<?php include '../header.php'; ?>   <?php // FIX: was 'header.php' ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">

            <div class="page-header d-flex justify-content-between align-items-center mb-4">
                <h1 class="app-page-title mb-0">
                    Edit Student: <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                </h1>
                <div class="d-flex gap-2">
                    <a href="student_detail.php?id=<?php echo $id; ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-eye me-1"></i> View
                    </a>
                    <a href="../dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="app-card shadow-sm">
                <div class="app-card-body p-4">
                    <?php if ($success): ?>
                        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

                        <h5 class="mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.08em;">Personal Details</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="first_name"
                                       value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="last_name"
                                       value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender" required>
                                    <?php foreach (['Male','Female','Other'] as $g): ?>
                                        <option value="<?php echo $g; ?>" <?php echo $student['gender']==$g?'selected':''; ?>><?php echo $g; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Marital Status</label>
                                <select class="form-select" name="marital_status" required>
                                    <?php foreach (['Single','Married','Divorced','Widowed'] as $ms): ?>
                                        <option value="<?php echo $ms; ?>" <?php echo $student['marital_status']==$ms?'selected':''; ?>><?php echo $ms; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ID Number</label>
                                <input type="text" class="form-control" name="id_number"
                                       value="<?php echo htmlspecialchars($student['id_number']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="dob"
                                       value="<?php echo htmlspecialchars($student['dob']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ethnic Group</label>
                                <input type="text" class="form-control" name="ethnic_group"
                                       value="<?php echo htmlspecialchars($student['ethnic_group'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Home Language</label>
                                <input type="text" class="form-control" name="home_language"
                                       value="<?php echo htmlspecialchars($student['home_language'] ?? ''); ?>">
                            </div>
                        </div>

                        <h5 class="mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.08em;">Contact Details</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email"
                                       value="<?php echo htmlspecialchars($student['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="phone"
                                       value="<?php echo htmlspecialchars($student['phone']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Guardian Name</label>
                                <input type="text" class="form-control" name="guardian_name"
                                       value="<?php echo htmlspecialchars($student['guardian_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Guardian Phone</label>
                                <input type="tel" class="form-control" name="guardian_phone"
                                       value="<?php echo htmlspecialchars($student['guardian_phone'] ?? ''); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Street Address</label>
                                <input type="text" class="form-control" name="address"
                                       value="<?php echo htmlspecialchars($student['address'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city"
                                       value="<?php echo htmlspecialchars($student['city'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Province</label>
                                <input type="text" class="form-control" name="province"
                                       value="<?php echo htmlspecialchars($student['province'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Postal Code</label>
                                <input type="text" class="form-control" name="postal_code"
                                       value="<?php echo htmlspecialchars($student['postal_code'] ?? ''); ?>">
                            </div>
                        </div>

                        <h5 class="mb-3 text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.08em;">Academic & Status</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Program <span class="text-danger">*</span></label>
                                <select class="form-select" name="program_id" required>
                                    <?php foreach ($programs as $p): ?>
                                        <option value="<?php echo $p['id']; ?>"
                                            <?php echo $student['program_id']==$p['id']?'selected':''; ?>>
                                            <?php echo htmlspecialchars($p['program_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Study Mode</label>
                                <select class="form-select" name="study_mode" required>
                                    <?php foreach (['Full Time','Part Time','Online'] as $sm): ?>
                                        <option value="<?php echo $sm; ?>" <?php echo $student['study_mode']==$sm?'selected':''; ?>><?php echo $sm; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Citizenship</label>
                                <select class="form-select" name="citizenship" required>
                                    <option value="South African" <?php echo $student['citizenship']=='South African'?'selected':''; ?>>South African</option>
                                    <option value="International" <?php echo $student['citizenship']=='International'?'selected':''; ?>>International</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Accommodation</label>
                                <select class="form-select" name="accommodation" required>
                                    <option value="Yes" <?php echo $student['accommodation']=='Yes'?'selected':''; ?>>Yes</option>
                                    <option value="No"  <?php echo $student['accommodation']=='No' ?'selected':''; ?>>No</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <?php foreach (['Pending','Active','Suspended','Graduated','Withdrawn'] as $st): ?>
                                        <option value="<?php echo $st; ?>" <?php echo $student['status']==$st?'selected':''; ?>><?php echo $st; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="popi_agreement" id="popi_agreement"
                                           <?php echo $student['popi_agreement'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="popi_agreement">
                                        POPI Act Agreement – student consents to data processing
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Save Changes
                            </button>
                            <a href="../dashboard.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php include '../footer.php'; ?>   <?php // FIX: was 'footer.php' ?>
