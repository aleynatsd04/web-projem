<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

$userId = (int)$_SESSION['user_id'];

$sql = 'SELECT n.id, n.title, n.file_path, c.title AS course_title, d.name AS department_name
        FROM favorites f
        INNER JOIN notes n ON n.id = f.note_id
        INNER JOIN courses c ON c.id = n.course_id
        INNER JOIN departments d ON d.id = c.department_id
        WHERE f.user_id = ?
        ORDER BY f.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$favorites = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorilerim - ALYA AKADEMI</title>
    <link rel="stylesheet" href="/alya-akademi/assets-css/style.css">
</head>
<body>
    <div class="topbar">
        <div class="container">
            <div class="brand">ALYA AKADEMI - Ogrenci</div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1>Favorilerim</h1>
            <p>
                <a href="/alya-akademi/student/notes.php">Notlara Don</a> |
                <a href="/alya-akademi/student/dashboard.php">Panele Don</a> |
                <a href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>

            <?php if (!$favorites): ?>
                <div class="alert alert-error">Henuz favori notunuz yok.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Bolum</th>
                            <th>Ders</th>
                            <th>Not</th>
                            <th>PDF</th>
                        </tr>
                        <?php foreach ($favorites as $note): ?>
                            <tr>
                                <td><?= htmlspecialchars($note['department_name']) ?></td>
                                <td><?= htmlspecialchars($note['course_title']) ?></td>
                                <td><?= htmlspecialchars($note['title']) ?></td>
                                <td><a class="btn btn-warning" href="/alya-akademi/<?= htmlspecialchars($note['file_path']) ?>" target="_blank">PDF Ac</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>