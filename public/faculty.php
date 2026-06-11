<?php
// faculty.php – Displays all faculties with their programs in a modern UI

require_once '../config.php';
include '../includes/navbar.php';

$pdo = getDB();

// Fetch all active faculties with their programs
$faculties = [];

$facultyStmt = $pdo->prepare("
    SELECT id, name, slug, description, image, reverse_order AS reverse
    FROM faculties
    WHERE is_active = 1
    ORDER BY name
");
$facultyStmt->execute();
$facultyRows = $facultyStmt->fetchAll();

foreach ($facultyRows as $faculty) {
    $progStmt = $pdo->prepare("
        SELECT id, program_name AS title, description AS content, 
               duration_months, program_code, department
        FROM programs
        WHERE faculty_id = ? AND is_active = 1
        ORDER BY program_name
    ");
    $progStmt->execute([$faculty['id']]);
    $programs = $progStmt->fetchAll();

    $faculties[] = [
        'id' => $faculty['id'],
        'slug' => $faculty['slug'],
        'title' => $faculty['name'],
        'image' => $faculty['image'],
        'description' => $faculty['description'],
        'reverse' => (bool)$faculty['reverse'],
        'programs' => $programs
    ];
}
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
    <title>LISTEC | Explore Our Faculties & Programs</title>
    <style>
        /* ===== RESET & BASE ===== */
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Lato', sans-serif; background: #f8fafc; color: #334155; line-height: 1.6; }

        /* ===== HERO ===== */
        .faculty-hero {
            position: relative;
            padding: 100px 20px 80px;
            background: linear-gradient(135deg, #062958 0%, #0b3d87 100%);
            text-align: center;
            overflow: hidden;
        }
        .faculty-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(240, 30, 0, 0.08);
            border-radius: 50%;
            pointer-events: none;
        }
        .faculty-hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            pointer-events: none;
        }
        .faculty-hero .container {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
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
            margin-bottom: 20px;
        }
        .faculty-hero h1 {
            font-size: 48px;
            font-weight: 900;
            color: #fff;
            margin-bottom: 16px;
            line-height: 1.1;
        }
        .faculty-hero p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.85);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* ===== FACULTY SECTION ===== */
        .faculty-section {
            padding: 80px 20px;
        }
        .faculty-section:nth-child(even) {
            background: #fff;
        }
        .faculty-section:nth-child(odd) {
            background: #f8fafc;
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
        }

        /* Faculty Header */
        .faculty-header {
            display: flex;
            align-items: center;
            gap: 40px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .faculty-header .faculty-image {
            flex: 0 0 200px;
            height: 200px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .faculty-header .faculty-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .faculty-header .faculty-image:hover img {
            transform: scale(1.05);
        }
        .faculty-header .faculty-info {
            flex: 1;
        }
        .faculty-header .faculty-info h2 {
            font-size: 32px;
            font-weight: 800;
            color: #062958;
            margin-bottom: 8px;
        }
        .faculty-header .faculty-info .faculty-desc {
            color: #475569;
            font-size: 16px;
            line-height: 1.8;
        }
        .faculty-header .faculty-stats {
            display: flex;
            gap: 30px;
            margin-top: 16px;
            flex-wrap: wrap;
        }
        .faculty-header .faculty-stats span {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #64748b;
            font-weight: 600;
        }
        .faculty-header .faculty-stats span i {
            color: #F01E00;
            font-size: 18px;
        }

        /* Program Grid */
        .program-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 10px;
        }

        /* Program Card */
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .faculty-hero h1 { font-size: 36px; }
            .faculty-header .faculty-image { flex: 0 0 150px; height: 150px; }
            .faculty-header .faculty-info h2 { font-size: 28px; }
            .program-grid { grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }
        }
        @media (max-width: 768px) {
            .faculty-hero { padding: 70px 16px 50px; }
            .faculty-hero h1 { font-size: 28px; }
            .faculty-hero p { font-size: 16px; }
            .faculty-section { padding: 50px 16px; }
            .faculty-header { flex-direction: column; align-items: flex-start; gap: 20px; }
            .faculty-header .faculty-image { flex: 0 0 120px; height: 120px; width: 120px; }
            .faculty-header .faculty-info h2 { font-size: 24px; }
            .program-grid { grid-template-columns: 1fr; }
            .program-card { padding: 20px; }
        }
        @media (max-width: 480px) {
            .faculty-hero h1 { font-size: 24px; }
            .faculty-header .faculty-stats { flex-direction: column; gap: 8px; }
        }
    </style>
</head>
<body>

<!-- ===== HERO ===== -->
<section class="faculty-hero">
    <div class="container">
        <span class="badge">Explore Our Faculties</span>
        <h1>Discover Your Path to Success</h1>
        <p>
            Browse our comprehensive range of accredited programs across multiple faculties.
            Each program is designed to equip you with the skills, knowledge, and practical
            experience needed to thrive in your chosen career.
        </p>
    </div>
</section>

<!-- ===== FACULTIES ===== -->
<?php foreach ($faculties as $faculty): ?>
    <section class="faculty-section">
        <div class="container">
            <!-- Faculty Header -->
            <div class="faculty-header">
                <div class="faculty-image">
                    <img src="<?php echo htmlspecialchars($faculty['image']); ?>"
                         alt="<?php echo htmlspecialchars($faculty['title']); ?>">
                </div>
                <div class="faculty-info">
                    <h2><?php echo htmlspecialchars($faculty['title']); ?></h2>
                    <p class="faculty-desc"><?php echo htmlspecialchars($faculty['description']); ?></p>
                    <div class="faculty-stats">
                    <span>
                        <i class="fas fa-book-open"></i>
                        <?php echo count($faculty['programs']); ?> Program(s)
                    </span>
                        <span>
                        <i class="fas fa-clock"></i>
                        Various Durations
                    </span>
                        <span>
                        <i class="fas fa-graduation-cap"></i>
                        Career-Focused
                    </span>
                    </div>
                </div>
            </div>

            <!-- Program Grid -->
            <?php if (count($faculty['programs']) > 0): ?>
                <div class="program-grid">
                    <?php foreach ($faculty['programs'] as $program): ?>
                        <div class="program-card">
                            <?php if (!empty($program['program_code'])): ?>
                                <span class="program-code"><?php echo htmlspecialchars($program['program_code']); ?></span>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($program['title']); ?></h3>
                            <p class="program-desc"><?php echo htmlspecialchars($program['content']); ?></p>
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
<?php endforeach; ?>

<!-- ===== CTA ===== -->
<section style="background: #062958; padding: 70px 20px; text-align: center;">
    <div style="max-width: 700px; margin: 0 auto;">
        <h2 style="color: #fff; font-size: 36px; font-weight: 800; margin-bottom: 16px;">
            Ready to Start Your Journey?
        </h2>
        <p style="color: rgba(255,255,255,0.85); font-size: 18px; line-height: 1.8; margin-bottom: 30px;">
            Apply now to one of our accredited programs and take the first step toward
            a successful career in science, technology, business, or health sciences.
        </p>
        <a href="<?php echo BASE_URL; ?>/public/register.php"
           style="display: inline-block; background: #F01E00; color: #fff; padding: 16px 40px;
                  border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 16px;
                  transition: all 0.3s; box-shadow: 0 8px 25px rgba(240, 30, 0, 0.35);">
            <i class="fas fa-arrow-right"></i> Apply Now
        </a>
    </div>
</section>

<?php include '../includes/chatbot.php'; ?>
<?php include '../includes/footer.php'; ?>

</body>
</html>