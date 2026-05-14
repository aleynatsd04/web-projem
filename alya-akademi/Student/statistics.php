<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

$departmentId = (int)($_SESSION['department_id'] ?? 0);

$sql = 'SELECT n.title, n.download_count, c.title AS course_title
        FROM notes n
        INNER JOIN courses c ON c.id = n.course_id
        WHERE c.department_id = ?
        ORDER BY n.download_count DESC, n.id DESC
        LIMIT 5';

$stmt = $pdo->prepare($sql);
$stmt->execute([$departmentId]);
$topNotes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Istatistik - ALYA AKADEMI</title>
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
            <h1>Bolum Istatistikleri</h1>
            <p>
                <a href="/alya-akademi/student/dashboard.php">Panele Don</a> |
                <a href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>

            <h2>En Cok Indirilen 5 Not</h2>
            <?php if (!$topNotes): ?>
                <div class="alert alert-error">Henuz indirme verisi yok.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Ders</th>
                            <th>Not</th>
                            <th>Indirme</th>
                        </tr>
                        <?php foreach ($topNotes as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['course_title']) ?></td>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= (int)$row['download_count'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>