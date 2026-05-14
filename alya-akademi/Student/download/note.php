<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

$noteId = (int)($_GET['id'] ?? 0);

if ($noteId <= 0) {
    header('Location: /alya-akademi/student/notes.php');
    exit;
}

$stmt = $pdo->prepare('SELECT file_path FROM notes WHERE id = ? LIMIT 1');
$stmt->execute([$noteId]);
$note = $stmt->fetch();

if (!$note) {
    header('Location: /alya-akademi/student/notes.php');
    exit;
}

$pdo->prepare('UPDATE notes SET download_count = download_count + 1 WHERE id = ?')->execute([$noteId]);

header('Location: /alya-akademi/' . $note['file_path']);
exit;