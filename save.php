<?php
global $pdo;
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$content = isset($_POST['content']) ? $_POST['content'] : '';

if ($id === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Empty id']);
    exit;
}

try {
    if ($content === '') {
        $stmt = $pdo->prepare("DELETE FROM editable_content WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO editable_content (id, content)
            VALUES (:id, :content)
            ON DUPLICATE KEY UPDATE content = :content
        ");
        $stmt->execute([':id' => $id, ':content' => $content]);
    }

    echo json_encode(['status' => 'ok']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

