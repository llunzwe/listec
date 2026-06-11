<?php
// includes/facultiesdata.php
// Returns array of faculties with their programs from database

if (!function_exists('getDB')) {
    require_once __DIR__ . '/../config.php';
}

$pdo = getDB();

function getFaculties($pdo) {
    $faculties = [];

    // Fetch all active faculties
    $stmt = $pdo->prepare("
        SELECT id, name, slug, description, image, reverse_order AS reverse
        FROM faculties
        WHERE is_active = 1
        ORDER BY name
    ");
    $stmt->execute();
    $facultyRows = $stmt->fetchAll();

    foreach ($facultyRows as $faculty) {
        // Fetch programs for this faculty
        $progStmt = $pdo->prepare("
            SELECT id, program_name AS title, description AS content,
                   CONCAT(duration_months, ' Months') AS duration,
                   'Level 6' AS nqf,  -- Placeholder; adjust if you add NQF column
                   'Grade 12' AS requirements, -- Placeholder
                   'Various' AS careers
            FROM programs
            WHERE faculty_id = ? AND is_active = 1
            ORDER BY program_name
        ");
        $faculties = getArr($progStmt, $faculty, $faculties);
    }

    return $faculties;
}

// For backward compatibility, assign to $faculties variable
$faculties = getFaculties($pdo);