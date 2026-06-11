<?php
require_once '../config.php';

ini_set('pcre.jit', 0);

$success = '';
$error = '';
$emailSent = false;
$uploadErrors = [];

$pdo = getDB();
$programs = getPrograms($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // CSRF validation
        if (!validateCsrfToken()) {
            throw new Exception('Invalid security token. Please try again.');
        }

        $required = ['first_name','last_name','gender','marital_status','id_number','dob','email','phone','program_id','study_mode','citizenship','accommodation'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) throw new Exception("Please fill in all required fields.");
        }

        $check = $pdo->prepare("SELECT id FROM students WHERE id_number = ? OR email = ?");
        $check->execute([$_POST['id_number'], $_POST['email']]);
        if ($check->rowCount() > 0) throw new Exception("A student with this ID or email already exists.");

        $studentNumber = generateStudentNumber($pdo);

        $stmt = $pdo->prepare("
            INSERT INTO students (first_name, last_name, gender, marital_status, ethnic_group, home_language,
                id_number, dob, email, phone, guardian_name, guardian_phone, address, city, province, postal_code,
                program_id, study_mode, citizenship, accommodation, popi_agreement, student_number, status, enrollment_date)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            sanitize($_POST['first_name']), sanitize($_POST['last_name']), $_POST['gender'], $_POST['marital_status'],
            sanitize($_POST['ethnic_group'] ?? ''), sanitize($_POST['home_language'] ?? ''), sanitize($_POST['id_number']),
            $_POST['dob'], sanitize($_POST['email']), sanitize($_POST['phone']), sanitize($_POST['guardian_name'] ?? ''),
            sanitize($_POST['guardian_phone'] ?? ''), sanitize($_POST['address'] ?? ''), sanitize($_POST['city'] ?? ''),
            sanitize($_POST['province'] ?? ''), sanitize($_POST['postal_code'] ?? ''), intval($_POST['program_id']),
            $_POST['study_mode'], $_POST['citizenship'], $_POST['accommodation'], isset($_POST['popi_agreement']) ? 1 : 0,
            $studentNumber, 'Pending', date('Y-m-d')
        ]);

        $studentId = $pdo->lastInsertId();

        // Get program name
        $progStmt = $pdo->prepare("SELECT program_name FROM programs WHERE id = ?");
        $progStmt->execute([intval($_POST['program_id'])]);
        $program = $progStmt->fetch();

        // Safely get program name
        $programName = 'Unknown Program';
        if (is_array($program) && isset($program['program_name'])) {
            $programName = $program['program_name'];
        }

        // File uploads
        if (isset($_FILES['documents']) && !empty($_FILES['documents']['name'][0])) {
            $uploadDir = getUploadDir($studentId);
            if ($uploadDir) {
                $allowed = ['pdf','jpg','jpeg','png','doc','docx'];
                foreach ($_FILES['documents']['tmp_name'] as $key => $tmpName) {
                    if (empty($tmpName)) continue;
                    $originalName = basename($_FILES['documents']['name'][$key]);
                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed)) continue;
                    $newName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    if (@move_uploaded_file($tmpName, $uploadDir . $newName)) {
                        $pdo->prepare("INSERT INTO student_documents (student_id, file_name, file_path, file_size, file_type) VALUES (?,?,?,?,?)")
                            ->execute([$studentId, $newName, $uploadDir . $newName, $_FILES['documents']['size'][$key], $ext]);
                    }
                }
            }
        }

        $emailResult = sendRegistrationEmail($_POST['email'], $_POST['first_name'], $studentNumber, $programName);
        $emailSent = $emailResult['success'];

        $success = "Registration successful! Student number: <strong>$studentNumber</strong>.";
        if ($emailSent) $success .= " Confirmation email sent.";
        else $success .= " (Email could not be sent – please save your student number.)";

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | Limpopo Institute of Science & Technology</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            padding: 60px 24px;
            color: #1e293b;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #062958;
            letter-spacing: -0.5px;
        }
        .header p {
            color: #64748b;
            font-size: 16px;
            margin-top: 6px;
            font-weight: 400;
        }
        .header .subtitle {
            display: inline-block;
            background: #eef2ff;
            color: #1d4ed8;
            padding: 4px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-bottom: 12px;
        }

        /* Card */
        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.04);
            border: 1px solid #eef2f6;
            overflow: hidden;
        }
        .card-body {
            padding: 48px;
        }

        /* Alerts */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 32px;
            font-weight: 500;
            font-size: 15px;
            line-height: 1.5;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Form */
        .form-section {
            margin-bottom: 32px;
            padding-bottom: 32px;
            border-bottom: 1px solid #f1f5f9;
        }
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .form-section-title {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 20px;
            letter-spacing: -0.3px;
        }
        .form-section-title .required {
            color: #ef4444;
            font-size: 14px;
            font-weight: 400;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-group label .required {
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.2s ease;
            background: #fafbfc;
            color: #1e293b;
        }
        .form-control:focus {
            outline: none;
            border-color: #062958;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(6, 41, 88, 0.08);
        }
        .form-control::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }

        /* File Upload */
        .file-upload-wrapper {
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            padding: 28px 20px;
            text-align: center;
            background: #fafbfc;
            transition: all 0.2s;
            cursor: pointer;
        }
        .file-upload-wrapper:hover {
            border-color: #062958;
            background: #f8fafc;
        }
        .file-upload-wrapper .label {
            font-size: 14px;
            color: #475569;
            font-weight: 500;
        }
        .file-upload-wrapper .hint {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 4px;
        }
        .file-upload-wrapper input[type="file"] {
            display: none;
        }
        #filePreview {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }
        #filePreview .file-item {
            background: #f1f5f9;
            color: #475569;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Checkbox */
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 8px;
            padding: 18px 20px;
            background: #fafbfc;
            border-radius: 12px;
            border: 1px solid #eef2f6;
        }
        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #062958;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .checkbox-group label {
            font-size: 14px;
            color: #475569;
            line-height: 1.5;
            font-weight: 400;
        }
        .checkbox-group label a {
            color: #062958;
            font-weight: 600;
            text-decoration: none;
        }
        .checkbox-group label a:hover {
            text-decoration: underline;
        }

        /* Submit */
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #062958;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 24px;
        }
        .submit-btn:hover {
            background: #0a3d7a;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(6, 41, 88, 0.15);
        }
        .submit-btn:active {
            transform: translateY(0);
        }

        /* Back link */
        .back-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #64748b;
        }
        .back-link a {
            color: #062958;
            font-weight: 500;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }

        /* Success page */
        .success-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 24px;
            flex-wrap: wrap;
        }
        .success-actions .btn {
            padding: 12px 32px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .success-actions .btn-primary {
            background: #062958;
            color: white;
        }
        .success-actions .btn-primary:hover {
            background: #0a3d7a;
        }
        .success-actions .btn-outline {
            background: transparent;
            color: #062958;
            border: 1.5px solid #062958;
        }
        .success-actions .btn-outline:hover {
            background: #f0f4ff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 30px 16px; }
            .card-body { padding: 28px 20px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: 1; }
            .header h1 { font-size: 26px; }
            .form-section-title { font-size: 16px; }
            .checkbox-group { flex-direction: column; gap: 8px; }
        }
        @media (max-width: 480px) {
            .header h1 { font-size: 22px; }
            .card-body { padding: 20px 16px; }
            .form-control { padding: 10px 14px; font-size: 14px; }
            .submit-btn { padding: 14px; font-size: 15px; }
        }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="header">
        <span class="subtitle">Admissions</span>
        <h1>Student Registration</h1>
        <p>Limpopo Institute of Science & Technology</p>
    </div>

    <div class="card">
        <div class="card-body">

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
                <div class="success-actions">
                    <a href="../index.php" class="btn btn-primary">Return to Home</a>
                    <a href="register.php" class="btn btn-outline">Register Another Student</a>
                </div>
            <?php elseif ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (!$success): ?>
                <form method="POST" enctype="multipart/form-data" id="registerForm">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

                    <!-- Section 1: Personal Information -->
                    <div class="form-section">
                        <div class="form-section-title">
                            Personal Information <span class="required">(Required)</span>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>First Name <span class="required">*</span></label>
                                <input type="text" name="first_name" class="form-control" placeholder="Enter first name" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name <span class="required">*</span></label>
                                <input type="text" name="last_name" class="form-control" placeholder="Enter last name" required>
                            </div>
                            <div class="form-group">
                                <label>Gender <span class="required">*</span></label>
                                <select name="gender" class="form-control" required>
                                    <option value="">Select gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Marital Status <span class="required">*</span></label>
                                <select name="marital_status" class="form-control" required>
                                    <option value="">Select marital status</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Divorced">Divorced</option>
                                    <option value="Widowed">Widowed</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>ID / Passport Number <span class="required">*</span></label>
                                <input type="text" name="id_number" class="form-control" placeholder="e.g. 9901015800081" required>
                            </div>
                            <div class="form-group">
                                <label>Date of Birth <span class="required">*</span></label>
                                <input type="date" name="dob" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Contact Information -->
                    <div class="form-section">
                        <div class="form-section-title">
                            Contact Information <span class="required">(Required)</span>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Email Address <span class="required">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                            </div>
                            <div class="form-group">
                                <label>Phone Number <span class="required">*</span></label>
                                <input type="tel" name="phone" class="form-control" placeholder="e.g. 071 234 5678" required>
                            </div>
                            <div class="form-group">
                                <label>Guardian / Next of Kin</label>
                                <input type="text" name="guardian_name" class="form-control" placeholder="Full name">
                            </div>
                            <div class="form-group">
                                <label>Guardian Phone</label>
                                <input type="tel" name="guardian_phone" class="form-control" placeholder="e.g. 072 345 6789">
                            </div>
                            <div class="form-group full-width">
                                <label>Physical Address</label>
                                <input type="text" name="address" class="form-control" placeholder="Street address, town">
                            </div>
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" placeholder="e.g. Polokwane">
                            </div>
                            <div class="form-group">
                                <label>Province</label>
                                <input type="text" name="province" class="form-control" placeholder="e.g. Limpopo">
                            </div>
                            <div class="form-group">
                                <label>Postal Code</label>
                                <input type="text" name="postal_code" class="form-control" placeholder="e.g. 0699">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Academic Information -->
                    <div class="form-section">
                        <div class="form-section-title">
                            Academic Information <span class="required">(Required)</span>
                        </div>
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label>Program <span class="required">*</span></label>
                                <select name="program_id" class="form-control" required>
                                    <option value="">Select program</option>
                                    <?php foreach ($programs as $p): ?>
                                        <option value="<?php echo $p['id']; ?>">
                                            <?php echo htmlspecialchars($p['program_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Study Mode <span class="required">*</span></label>
                                <select name="study_mode" class="form-control" required>
                                    <option value="">Select mode</option>
                                    <option value="Full Time">Full Time</option>
                                    <option value="Part Time">Part Time</option>
                                    <option value="Online">Online</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Citizenship <span class="required">*</span></label>
                                <select name="citizenship" class="form-control" required>
                                    <option value="">Select citizenship</option>
                                    <option value="South African">South African</option>
                                    <option value="International">International</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Accommodation Required <span class="required">*</span></label>
                                <select name="accommodation" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Supporting Documents -->
                    <div class="form-section">
                        <div class="form-section-title">
                            Supporting Documents <span class="required">(Optional)</span>
                        </div>
                        <div class="file-upload-wrapper" onclick="document.getElementById('fileInput').click()">
                            <div class="label">Upload documents</div>
                            <div class="hint">PDF, JPG, PNG, DOC — Max 10MB each</div>
                            <input type="file" id="fileInput" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        </div>
                        <div id="filePreview"></div>
                    </div>

                    <!-- Privacy Consent -->
                    <div class="checkbox-group">
                        <input type="checkbox" name="popi_agreement" required id="popiCheck">
                        <label for="popiCheck">
                            I confirm that the information provided is accurate and I consent to the processing of my personal information in accordance with the <a href="privacy.php" target="_blank">Privacy Policy</a>.
                        </label>
                    </div>

                    <button type="submit" class="submit-btn">Submit Registration</button>
                </form>

                <div class="back-link">
                    <a href="../index.php">← Return to home</a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('filePreview');

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                preview.innerHTML = '';
                if (this.files.length === 0) return;

                Array.from(this.files).forEach(file => {
                    const item = document.createElement('span');
                    item.className = 'file-item';
                    item.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(1) + ' MB)';
                    preview.appendChild(item);
                });
            });
        }
    });
</script>

</body>
</html>