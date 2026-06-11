<?php
require_once '../config.php';
requireLogin();
if (!hasRole(['Admin','Registrar'])) {
    redirect('dashboard.php', 'You do not have permission to manage programs.', 'error');
}

$pdo = getDB();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!validateCsrfToken()) throw new Exception('Invalid CSRF token.');
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $programName = sanitize($_POST['program_name'] ?? '');
        $programCode = sanitize($_POST['program_code'] ?? '');
        $department = sanitize($_POST['department'] ?? '');
        $duration = intval($_POST['duration_months'] ?? 12);
        $description = sanitize($_POST['description'] ?? '');
        $facultyId = !empty($_POST['faculty_id']) ? intval($_POST['faculty_id']) : NULL;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($programName)) throw new Exception("Program name is required.");

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE programs SET program_name=?, program_code=?, department=?, duration_months=?, description=?, faculty_id=?, is_active=? WHERE id=?");
            $stmt->execute([$programName, $programCode, $department, $duration, $description, $facultyId, $isActive, $id]);
            $success = 'Program updated successfully!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO programs (program_name, program_code, department, duration_months, description, faculty_id, is_active) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$programName, $programCode, $department, $duration, $description, $facultyId, $isActive]);
            $success = 'Program created successfully!';
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if (isset($_POST['delete_program_id']) && is_numeric($_POST['delete_program_id'])) {
    try {
        if (!validateCsrfToken()) throw new Exception('Invalid CSRF token.');
        $deleteId = intval($_POST['delete_program_id']);
        $check = $pdo->prepare("SELECT COUNT(*) FROM students WHERE program_id = ?");
        $check->execute([$deleteId]);
        $studentCount = $check->fetchColumn();
        if ($studentCount > 0) {
            $error = "Cannot delete program: $studentCount student(s) are enrolled.";
        } else {
            $pdo->prepare("DELETE FROM programs WHERE id = ?")->execute([$deleteId]);
            $success = 'Program deleted successfully!';
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$programs = $pdo->query("SELECT * FROM programs ORDER BY program_name")->fetchAll();

$editProgram = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editStmt = $pdo->prepare("SELECT * FROM programs WHERE id = ?");
    $editStmt->execute([intval($_GET['edit'])]);
    $editProgram = $editStmt->fetch();
}

// Fetch faculties for dropdown
$faculties = $pdo->query("SELECT id, name FROM faculties ORDER BY name")->fetchAll();
?>
<?php include 'header.php'; ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <h1 class="app-page-title">Program Management</h1>
            <div class="row g-4 mb-4">
                <div class="col-12 col-md-4">
                    <div class="app-card app-card-stat shadow-sm">
                        <div class="app-card-body p-3"><h4 class="stats-type">Total Programs</h4><div class="stats-figure"><?php echo count($programs); ?></div></div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="app-card app-card-stat shadow-sm">
                        <div class="app-card-body p-3"><h4 class="stats-type">Active</h4><div class="stats-figure"><?php echo count(array_filter($programs, fn($p) => $p['is_active'])); ?></div></div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="app-card app-card-stat shadow-sm">
                        <div class="app-card-body p-3"><h4 class="stats-type">Inactive</h4><div class="stats-figure"><?php echo count(array_filter($programs, fn($p) => !$p['is_active'])); ?></div></div>
                    </div>
                </div>
            </div>

            <div class="app-card shadow-sm mb-4">
                <div class="app-card-header p-3">
                    <h4 class="app-card-title"><?php echo $editProgram ? 'Edit Program' : 'Add New Program'; ?></h4>
                </div>
                <div class="app-card-body p-4">
                    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <?php if ($editProgram): ?><input type="hidden" name="id" value="<?php echo $editProgram['id']; ?>"><?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Program Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="program_name" required value="<?php echo $editProgram ? htmlspecialchars($editProgram['program_name'] ?? '') : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Program Code</label>
                                <input type="text" class="form-control" name="program_code" value="<?php echo $editProgram ? htmlspecialchars($editProgram['program_code'] ?? '') : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" class="form-control" name="department" value="<?php echo $editProgram ? htmlspecialchars($editProgram['department'] ?? '') : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Duration (Months)</label>
                                <input type="number" class="form-control" name="duration_months" min="1" max="60" value="<?php echo $editProgram ? $editProgram['duration_months'] : '12'; ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description"><?php echo $editProgram ? htmlspecialchars($editProgram['description'] ?? '') : ''; ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Faculty</label>
                                <select class="form-select" name="faculty_id">
                                    <option value="">None</option>
                                    <?php foreach ($faculties as $faculty): ?>
                                        <option value="<?php echo $faculty['id']; ?>" <?php echo ($editProgram && $editProgram['faculty_id'] == $faculty['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($faculty['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check pt-4">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?php echo (!$editProgram || ($editProgram['is_active'] ?? 1)) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_active">Active Program</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-<?php echo $editProgram ? 'save' : 'plus'; ?>"></i> <?php echo $editProgram ? 'Update Program' : 'Create Program'; ?></button>
                            <?php if ($editProgram): ?><a href="programs.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Cancel</a><?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="app-card shadow-sm">
                <div class="app-card-header p-3"><h4 class="app-card-title">All Programs</h4></div>
                <div class="app-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Program Name</th>
                                <th>Code</th>
                                <th>Department</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($programs as $program): ?>
                                <tr>
                                    <td><?php echo $program['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($program['program_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($program['program_code'] ?: '-'); ?></td>
                                    <td><?php echo htmlspecialchars($program['department'] ?: '-'); ?></td>
                                    <td><?php echo $program['duration_months']; ?> months</td>
                                    <td><span class="badge <?php echo ($program['is_active'] ?? 0) ? 'badge-success' : 'badge-secondary'; ?>"><?php echo ($program['is_active'] ?? 0) ? 'Active' : 'Inactive'; ?></span></td>
                                    <td><?php echo isset($program['created_at']) ? date('d M Y', strtotime($program['created_at'])) : '-'; ?></td>
                                    <td>
                                        <a href="programs.php?edit=<?php echo $program['id']; ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="openDeleteModal(<?php echo $program['id']; ?>)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($programs)): ?><tr><td colspan="8" class="text-center py-3">No programs found.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Delete Program</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3"><i class="fas fa-exclamation-triangle text-danger" style="font-size: 3rem;"></i></div>
                    <p class="lead">Are you sure you want to delete this program?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" id="deleteForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="delete_program_id" id="delete_program_id" value="">
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(programId) {
            document.getElementById('delete_program_id').value = programId;
            var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }
    </script>
<?php include 'footer.php'; ?>