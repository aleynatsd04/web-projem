<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

$userId = (int)$_SESSION['user_id'];
$studentDepartmentId = (int)($_SESSION['department_id'] ?? 0);

$message = '';
$error = '';

// Favori ekle
if (isset($_GET['favorite'])) {
    $noteId = (int)$_GET['favorite'];
    if ($noteId > 0) {
        $stmt = $pdo->prepare('INSERT IGNORE INTO favorites (user_id, note_id) VALUES (?, ?)');
        $stmt->execute([$userId, $noteId]);
        $message = 'Not favorilere eklendi.';
    }
}

// Puan verme (1-5)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'rate_note') {
    $noteId = (int)($_POST['note_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);

    if ($noteId <= 0 || $rating < 1 || $rating > 5) {
        $error = 'Gecersiz puan.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO ratings (user_id, item_type, item_id, rating)
             VALUES (?, "note", ?, ?)
             ON DUPLICATE KEY UPDATE rating = VALUES(rating)'
        );
        $stmt->execute([$userId, $noteId, $rating]);
        $message = 'Puaniniz kaydedildi.';
    }
}

$selectedDepartmentId = (int)($_GET['department_id'] ?? ($studentDepartmentId > 0 ? $studentDepartmentId : 0));
$selectedCourseId = (int)($_GET['course_id'] ?? 0);
$search = trim($_GET['q'] ?? '');

// Bölümler
$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();

// Seçili bölüme göre dersler
$courses = [];
if ($selectedDepartmentId > 0) {
    $stmt = $pdo->prepare('SELECT id, title FROM courses WHERE department_id = ? ORDER BY title');
    $stmt->execute([$selectedDepartmentId]);
    $courses = $stmt->fetchAll();
}

// Notlar (ortalama puana göre sıralı)
$sql = 'SELECT 
            n.id, n.title, n.file_path, n.download_count,
            c.title AS course_title,
            d.name AS department_name,
            COALESCE(AVG(r.rating), 0) AS avg_rating,
            COUNT(r.id) AS total_votes
        FROM notes n
        INNER JOIN courses c ON c.id = n.course_id
        INNER JOIN departments d ON d.id = c.department_id
        LEFT JOIN ratings r ON r.item_type = "note" AND r.item_id = n.id
        WHERE 1=1';
$params = [];

if ($selectedDepartmentId > 0) {
    $sql .= ' AND d.id = ?';
    $params[] = $selectedDepartmentId;
}
if ($selectedCourseId > 0) {
    $sql .= ' AND c.id = ?';
    $params[] = $selectedCourseId;
}
if ($search !== '') {
    $sql .= ' AND (n.title LIKE ? OR c.title LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$sql .= ' GROUP BY n.id, n.title, n.file_path, n.download_count, c.title, d.name
          ORDER BY avg_rating DESC, total_votes DESC, n.id DESC';

$stmtNotes = $pdo->prepare($sql);
$stmtNotes->execute($params);
$notes = $stmtNotes->fetchAll();

// Kullanıcının favorileri
$favStmt = $pdo->prepare('SELECT note_id FROM favorites WHERE user_id = ?');
$favStmt->execute([$userId]);
$favoritesRaw = $favStmt->fetchAll();
$favorites = array_map(fn($row) => (int)$row['note_id'], $favoritesRaw);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notlar - ALYA AKADEMI</title>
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
            <h1>Notlar</h1>
            <p>
                <a href="/alya-akademi/student/dashboard.php">Panele Don</a> |
                <a href="/alya-akademi/student/favorites.php">Favorilerim</a> |
                <a href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>

            <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <div class="card">
                <h2>Filtrele / Ara</h2>
                <form method="get" class="grid-2">
                    <div class="form-row">
                        <label>Bolum</label>
                        <select name="department_id" onchange="this.form.submit()">
                            <option value="0">Tum Bolumler</option>
                            <?php foreach ($departments as $dep): ?>
                                <option value="<?= (int)$dep['id'] ?>" <?= $selectedDepartmentId === (int)$dep['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dep['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <label>Ders</label>
                        <select name="course_id" onchange="this.form.submit()">
                            <option value="0">Tum Dersler</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= (int)$course['id'] ?>" <?= $selectedCourseId === (int)$course['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($course['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row" style="grid-column: 1 / -1;">
                        <label>Arama</label>
                        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Not veya ders ara">
                    </div>

                    <div>
                        <button type="submit" class="btn-primary">Ara</button>
                    </div>
                </form>
            </div>

            <h2 style="margin-top:18px;">Notlar (En yuksek puan ustte)</h2>
            <?php if (!$notes): ?>
                <div class="alert alert-error">Eslesen not bulunamadi.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Bolum</th>
                            <th>Ders</th>
                            <th>Not Basligi</th>
                            <th>PDF</th>
                            <th>Puan Ort.</th>
                            <th>Oy</th>
                            <th>Puan Ver</th>
                            <th>Favori</th>
                        </tr>
                        <?php foreach ($notes as $note): ?>
                            <tr>
                                <td><?= htmlspecialchars($note['department_name']) ?></td>
                                <td><?= htmlspecialchars($note['course_title']) ?></td>
                                <td><?= htmlspecialchars($note['title']) ?></td>
                                <td>
                                    <a class="btn btn-warning"
                                       href="/alya-akademi/student/download_note.php?id=<?= (int)$note['id'] ?>"
                                       target="_blank">
                                        PDF Ac
                                    </a>
                                </td>
                                <td><?= number_format((float)$note['avg_rating'], 2) ?></td>
                                <td><?= (int)$note['total_votes'] ?></td>
                                <td>
                                    <form method="post" style="display:flex; gap:8px; align-items:center;">
                                        <input type="hidden" name="action" value="rate_note">
                                        <input type="hidden" name="note_id" value="<?= (int)$note['id'] ?>">
                                        <select name="rating">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                        </select>
                                        <button type="submit" class="btn-primary">Kaydet</button>
                                    </form>
                                </td>
                                <td>
                                    <?php if (in_array((int)$note['id'], $favorites, true)): ?>
                                        <span style="color:#2e7d32; font-weight:600;">Favorilerde</span>
                                    <?php else: ?>
                                        <a class="btn btn-primary" href="/alya-akademi/student/notes.php?favorite=<?= (int)$note['id'] ?>">Favoriye Ekle</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>