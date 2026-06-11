<?php
// api/students_datatable.php
require_once __DIR__ . '/../../config.php';  // __DIR__ = /var/www/html/admin/api

// Disable HTML error output – responses must be clean JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = getDB();

    // ── Stats endpoint ────────────────────────────────────────────────────────
    if (isset($_GET['stats']) && $_GET['stats'] == '1') {
        $total    = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
        $active   = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'Active'")->fetchColumn();
        $pending  = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'Pending'")->fetchColumn();
        $programs = $pdo->query("SELECT COUNT(*) FROM programs WHERE is_active = 1")->fetchColumn();
        echo json_encode([
            'total'    => (int)$total,
            'active'   => (int)$active,
            'pending'  => (int)$pending,
            'programs' => (int)$programs,
        ]);
        exit;
    }

    // ── DataTables server-side ───────────────────────────────────────────────
    $draw   = intval($_POST['draw']   ?? 1);
    $start  = intval($_POST['start']  ?? 0);
    $length = intval($_POST['length'] ?? 25);
    $search = trim($_POST['search']['value'] ?? '');

    // Handle column ordering
    $orderColIdx = intval($_POST['order'][0]['column'] ?? 0);
    $orderDir    = strtoupper($_POST['order'][0]['dir'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
    $orderColumns = [
        0 => 's.id',
        1 => 's.student_number',
        2 => 's.first_name',
        3 => 's.email',
        4 => 's.phone',
        5 => 'p.program_name',
        6 => 's.study_mode',
        7 => 's.status',
        8 => 's.created_at',
    ];
    $orderBy = $orderColumns[$orderColIdx] ?? 's.id';

    $where  = '';
    $params = [];
    if (!empty($search)) {
        $where = "WHERE (s.first_name LIKE :search
                       OR s.last_name  LIKE :search
                       OR s.email      LIKE :search
                       OR s.student_number LIKE :search
                       OR p.program_name   LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }

    $total = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

    $filteredStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM students s LEFT JOIN programs p ON s.program_id = p.id $where"
    );
    $filteredStmt->execute($params);
    $filtered = (int)$filteredStmt->fetchColumn();

    $dataStmt = $pdo->prepare(
        "SELECT s.id,
                s.student_number,
                CONCAT(s.first_name,' ',s.last_name) AS full_name,
                s.email,
                s.phone,
                p.program_name,
                s.study_mode,
                s.status,
                DATE_FORMAT(s.created_at,'%d %b %Y') AS registered_date
         FROM students s
         LEFT JOIN programs p ON s.program_id = p.id
         $where
         ORDER BY $orderBy $orderDir
         LIMIT :start, :length"
    );
    foreach ($params as $k => $v) {
        $dataStmt->bindValue($k, $v);
    }
    $dataStmt->bindValue(':start',  $start,  PDO::PARAM_INT);
    $dataStmt->bindValue(':length', $length, PDO::PARAM_INT);
    $dataStmt->execute();
    $rows = $dataStmt->fetchAll();

    $canEdit   = hasRole(['Admin', 'Registrar']);
    $canDelete = hasRole(['Admin', 'Registrar']);

    // Status badge colours
    $statusBadge = [
        'Active'    => 'success',
        'Pending'   => 'warning',
        'Suspended' => 'danger',
        'Graduated' => 'info',
        'Withdrawn' => 'secondary',
    ];

    $data = [];
    foreach ($rows as $r) {
        $sid    = (int)$r['id'];
        $badge  = $statusBadge[$r['status']] ?? 'secondary';

        // FIX: links are relative to dashboard.php (admin/), not api/
        // So they must include the api/ prefix
        $actions = '<a href="api/student_detail.php?id=' . $sid . '" class="btn btn-sm btn-outline-primary me-1" title="View"><i class="fas fa-eye"></i></a>';
        if ($canEdit) {
            $actions .= '<a href="api/student_edit.php?id=' . $sid . '" class="btn btn-sm btn-outline-secondary me-1" title="Edit"><i class="fas fa-edit"></i></a>';
        }
        if ($canDelete) {
            $actions .= '<a href="api/student_delete_confirm.php?id=' . $sid . '" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></a>';
        }

        $data[] = [
            'id'              => $sid,
            'student_number'  => $r['student_number'] ?? '<span class="text-muted fst-italic">Pending</span>',
            'full_name'       => htmlspecialchars($r['full_name']),
            'email'           => '<a href="mailto:' . htmlspecialchars($r['email']) . '">' . htmlspecialchars($r['email']) . '</a>',
            'phone'           => htmlspecialchars($r['phone']),
            'program_name'    => htmlspecialchars($r['program_name'] ?? '–'),
            'study_mode'      => htmlspecialchars($r['study_mode']),
            'status'          => '<span class="badge badge-' . $badge . '">' . htmlspecialchars($r['status']) . '</span>',
            'registered_date' => $r['registered_date'],
            'actions'         => $actions,
        ];
    }

    echo json_encode([
        'draw'            => $draw,
        'recordsTotal'    => $total,
        'recordsFiltered' => $filtered,
        'data'            => $data,
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
