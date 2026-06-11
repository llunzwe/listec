<?php
// api/student_delete.php  (JSON endpoint – no HTML output)
require_once __DIR__ . '/../../config.php';  // __DIR__ = /var/www/html/admin/api

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

if (!hasRole(['Admin', 'Registrar'])) {
    echo json_encode(['success' => false, 'message' => 'Permission denied.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

if (!validateCsrfToken()) {
    echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
    exit;
}

try {
    $pdo = getDB();
    $id  = intval($_POST['id']);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid student ID.']);
        exit;
    }

    $pdo->prepare("DELETE FROM student_documents WHERE student_id = ?")->execute([$id]);
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Student deleted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Student not found.']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()]);
}
