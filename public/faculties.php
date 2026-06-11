<?php
// public/faculties.php

require_once '../config.php';

$pdo = getDB();

// --- HANDLE REDIRECT ---
$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: ' . BASE_URL . '/public/faculty.php');
    exit;
}
// -------------------------

include '../includes/navbar.php';

// Fetch single faculty data with fallback values
$stmt = $pdo->prepare("
    SELECT id, name, slug, description, image, reverse_order AS reverse 
    FROM faculties 
    WHERE slug = ? AND is_active = 1
");
$stmt->execute([$slug]);
$faculty = $stmt->fetch();

if (!$faculty) {
    echo '<div style="text-align:center;padding:80px 20px;font-size:1.2rem;color:#64748b;">';
    echo '<h2 style="color:#062958;">Faculty Not Found</h2>';
    echo '<p>The faculty you are looking for does not exist or is currently inactive.</p>';
    echo '<a href="' . BASE_URL . '/public/faculty.php" style="display:inline-block;margin-top:20px;background:#062958;color:white;padding:12px 30px;border-radius:8px;text-decoration:none;">Back to All Faculties</a>';
    echo '</div>';
    include '../includes/footer.php';
    exit;
}

// Fetch programs for this faculty
$progStmt = $pdo->prepare("
    SELECT id, program_name AS title, description AS content, 
           duration_months, program_code, department
    FROM programs 
    WHERE faculty_id = ? AND is_active = 1 
    ORDER BY program_name
");
$progStmt->execute([$faculty['id']]);
$programs = $progStmt->fetchAll();

// Safe fallback values
$facultyName = htmlspecialchars($faculty['name'] ?? 'Unknown Faculty');
$facultyDesc = htmlspecialchars($faculty['description'] ?? 'No description available.');
$facultyImage = !empty($faculty['image']) ? htmlspecialchars($faculty['image']) : '/assets/images/default-faculty.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $facultyName; ?> | LISTEC</title>
    <link rel="icon" type="image/svg+xml" href="/assets/logo/icon.png"/>
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/navbar.css">
    <link rel="stylesheet" href="/assets/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* ===== RESET & BASE ===== */
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Lato', sans-serif; background: #f8fafc; color: #334155; line-height: 1.6; }

        /* ===== HERO ===== */
        .faculty-hero {
            position: relative;
            min-height: 500px;
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        .faculty-hero .bg-image {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.4);
        }
        .faculty-hero .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(6,41,88,0.85) 0%, rgba(11,61,135,0.7) 100%);
        }
        .faculty-hero .container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 20px;
            color: white;
        }
        .faculty-hero .badge {
            display: inline-block;
            background: #F01E00;
            color: #fff;
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }
        .faculty-hero h1 {
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 12px;
            line-height: 1.1;
        }
        .faculty-hero p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            line-height: 1.8;
        }

        /* ===== BREADCRUMB ===== */
        .breadcrumb {
            max-width: 1200px;
            margin: 20px auto 0;
            padding: 0 20px;
            font-size: 14px;
            color: #64748b;
        }
        .breadcrumb a {
            color: #062958;
            text-decoration: none;
            font-weight: 600;
        }
        .breadcrumb a:hover {
            text-decoration: underline;
        }

        /* ===== PROGRAM GRID SECTION ===== */
        .program-section {
            padding: 60px 20px 80px;
        }
        .program-section .container {
            max-width: 1280px;
            margin: 0 auto;
        }
        .program-section .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .program-section .section-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: #062958;
        }
        .program-section .section-header .count {
            background: #eef2ff;
            color: #1d4ed8;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
        }

        /* ===== PROGRAM GRID ===== */
        .program-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        /* ===== PROGRAM CARD ===== */
        .program-card {
            background: #fff;
            border-radius: 16px;
            padding: 28px 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #eef2f6;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .program-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #062958;
            transition: background 0.3s;
        }
        .program-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.1);
            border-color: #cbd5e1;
        }
        .program-card:hover::before {
            background: #F01E00;
        }

        .program-card .program-code {
            display: inline-block;
            background: #eef2ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }
        .program-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .program-card .program-desc {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 16px;
        }
        .program-card .program-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }
        .program-card .program-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #475569;
            font-weight: 500;
        }
        .program-card .program-meta span i {
            color: #F01E00;
            font-size: 14px;
        }
        .program-card .program-meta .department-tag {
            background: #f1f5f9;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 12px;
            color: #475569;
        }

        /* ===== EMPTY STATE ===== */
        .no-programs {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }
        .no-programs i {
            font-size: 48px;
            margin-bottom: 16px;
            display: block;
        }

        /* ===== CTA ===== */
        .cta-section {
            background: #062958;
            padding: 60px 20px;
            text-align: center;
        }
        .cta-section .container {
            max-width: 700px;
            margin: 0 auto;
        }
        .cta-section h2 {
            color: #fff;
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
        }
        .cta-section p {
            color: rgba(255,255,255,0.85);
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 24px;
        }
        .cta-section .btn-apply {
            display: inline-block;
            background: #F01E00;
            color: #fff;
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(240, 30, 0, 0.35);
        }
        .cta-section .btn-apply:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(240, 30, 0, 0.45);
        }
        .cta-section .btn-back {
            display: inline-block;
            margin-top: 16px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-weight: 600;
        }
        .cta-section .btn-back:hover {
            color: #fff;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .faculty-hero h1 { font-size: 36px; }
            .program-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
        }
        @media (max-width: 768px) {
            .faculty-hero { min-height: 400px; }
            .faculty-hero h1 { font-size: 28px; }
            .faculty-hero p { font-size: 16px; }
            .program-section { padding: 40px 16px 60px; }
            .program-section .section-header h2 { font-size: 24px; }
            .program-grid { grid-template-columns: 1fr; }
            .program-card { padding: 20px; }
            .cta-section h2 { font-size: 26px; }
        }
        @media (max-width: 480px) {
            .faculty-hero h1 { font-size: 24px; }
            .program-card h3 { font-size: 18px; }
        }
    </style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- ===== HERO ===== -->
<section class="faculty-hero">
    <img class="bg-image" src="<?php echo $facultyImage; ?>" alt="<?php echo $facultyName; ?>">
    <div class="overlay"></div>
    <div class="container">
        <span class="badge"><?php echo strtoupper($facultyName); ?></span>
        <h1><?php echo $facultyName; ?></h1>
        <p><?php echo $facultyDesc; ?></p>
    </div>
</section>

<!-- ===== BREADCRUMB ===== -->
<div class="breadcrumb">
    <a href="<?php echo BASE_URL; ?>/index.php">Home</a> /
    <a href="<?php echo BASE_URL; ?>/public/faculty.php">Faculties</a> /
    <span><?php echo $facultyName; ?></span>
</div>

<!-- ===== PROGRAMS ===== -->
<section class="program-section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-book-open" style="color:#F01E00;margin-right:10px;"></i> Programs Offered</h2>
            <span class="count"><?php echo count($programs); ?> Program(s)</span>
        </div>

        <?php if (count($programs) > 0): ?>
            <div class="program-grid">
                <?php foreach ($programs as $program): ?>
                    <div class="program-card">
                        <?php if (!empty($program['program_code'])): ?>
                            <span class="program-code"><?php echo htmlspecialchars($program['program_code']); ?></span>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($program['title'] ?? 'Untitled Program'); ?></h3>
                        <p class="program-desc"><?php echo htmlspecialchars($program['content'] ?? 'No description available.'); ?></p>
                        <div class="program-meta">
                            <?php if (!empty($program['duration_months'])): ?>
                                <span>
                        <i class="fas fa-calendar-alt"></i>
                        <?php echo $program['duration_months']; ?> Months
                    </span>
                            <?php endif; ?>
                            <?php if (!empty($program['department'])): ?>
                                <span class="department-tag">
                        <i class="fas fa-building"></i>
                        <?php echo htmlspecialchars($program['department']); ?>
                    </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-programs">
                <i class="fas fa-info-circle"></i>
                No programs available for this faculty at the moment.
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Join <?php echo $facultyName; ?>?</h2>
        <p>
            Take the next step toward your career by applying to one of our
            accredited programs today. Our admissions team is here to guide you.
        </p>
        <a href="<?php echo BASE_URL; ?>/public/register.php" class="btn-apply">
            <i class="fas fa-arrow-right"></i> Apply Now
        </a>
        <br>
        <a href="<?php echo BASE_URL; ?>/public/faculty.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to All Faculties
        </a>
    </div>
</section>

<?php include '../includes/chatbot.php'; ?>
<?php include '../includes/footer.php'; ?>

</body>
</html>