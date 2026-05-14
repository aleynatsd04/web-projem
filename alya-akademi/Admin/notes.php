<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

$message = '';
$error = '';

$uploadDir = __DIR__ . '/../uploads/pdfs/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// PDF ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_note') {
    $courseId = (int)($_POST['course_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');

    if ($courseId <= 0 || $title === '') {
        $error = 'Ders ve not basligi zorunludur.';
    } elseif (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
        $error = 'PDF dosyasi yuklenemedi.';
    } else {
        $fileTmp = $_FILES['pdf_file']['tmp_name'];
        $fileName = $_FILES['pdf_file']['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExt !== 'pdf') {
            $error = 'Sadece PDF dosyasi yukleyebilirsiniz.';
        } else {
            $newFileName = uniqid('note_', true) . '.pdf';
            $targetPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmp, $targetPath)) {
                $dbPath = 'uploads/pdfs/' . $newFileName;
                $stmt = $pdo->prepare('INSERT INTO notes (course_id, title, file_path, uploaded_by) VALUES (?, ?, ?, ?)');
                $stmt->execute([$courseId, $title, $dbPath, (int)$_SESSION['user_id']]);
                $message = 'PDF basariyla eklendi.';
            } else {
                $error = 'Dosya sunucuya tasinamadi.';
            }
        }
    }
}

// PDF silme
if (isset($_GET['delete'])) {
    $noteId = (int)$_GET['delete'];
    if ($noteId > 0) {
        $stmt = $pdo->prepare('SELECT file_path FROM notes WHERE id = ?');
        $stmt->execute([$noteId]);
        $note = $stmt->fetch();

        if ($note) {
            $fullPath = __DIR__ . '/../' . $note['file_path'];
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
            $deleteStmt = $pdo->prepare('DELETE FROM notes WHERE id = ?');
            $deleteStmt->execute([$noteId]);
            $message = 'PDF notu silindi.';
        }
    }
}

// Dersler
$courses = $pdo->query(
    'SELECT c.id, c.title, d.name AS department_name
     FROM courses c
     INNER JOIN departments d ON d.id = c.department_id
     ORDER BY d.name, c.title'
)->fetchAll();

// Not listesi
$notes = $pdo->query(
    'SELECT n.id, n.title, n.file_path, n.download_count, c.title AS course_title
     FROM notes n
     INNER JOIN courses c ON c.id = n.course_id
     ORDER BY n.id DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Not Yonetimi - Admin</title>
    <link rel="stylesheet" href="/alya-akademi/assets-css/style.css">
</head>
<body>
    <div class="topbar">
        <div class="container">
            <div class="brand">ALYA AKADEMI - Admin</div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1>PDF Not Yonetimi</h1>
            <p>
                <a href="/alya-akademi/admin/dashboard.php">Panele Don</a> |
                <a href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>

            <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <h2>Yeni PDF Not Ekle</h2>
            <form method="post" enctype="multipart/form-data" class="card">
                <input type="hidden" name="action" value="add_note">

                <div class="form-row">
                    <label>Ders</label>
                    <select name="course_id" required>
                        <option value="">Ders secin</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= (int)$course['id'] ?>">
                                <?= htmlspecialchars($course['department_name'] . ' - ' . $course['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label>Not Basligi</label>
                    <input type="text" name="title" placeholder="Orn: Hafta 1 Ders Notlari" required>
                </div>

                <div class="form-row">
                    <label>PDF Dosyasi</label>
                    <input type="file" name="pdf_file" accept=".pdf,application/pdf" required>
                </div>

                <button type="submit" class="btn-primary">PDF Yukle</button>
            </form>

            <h2 style="margin-top:18px;">Yuklenen PDF Notlar</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Baslik</th>
                        <th>Ders</th>
                        <th>Dosya</th>
                        <th>Indirme</th>
                        <th>Islem</th>
                    </tr>
                    <?php foreach ($notes as $note): ?>
                        <tr>
                            <td><?= (int)$note['id'] ?></td>
                            <td><?= htmlspecialchars($note['title']) ?></td>
                            <td><?= htmlspecialchars($note['course_title']) ?></td>
                            <td><a class="btn btn-warning" href="/alya-akademi/<?= htmlspecialchars($note['file_path']) ?>" target="_blank">PDF Ac</a></td>
                            <td><?= (int)$note['download_count'] ?></td>
                            <td>
                                <a class="btn btn-danger"
                                   href="/alya-akademi/admin/notes.php?delete=<?= (int)$note['id'] ?>"
                                   onclick="return confirm('Bu PDF notunu silmek istediginize emin misiniz?')">
                                    Sil
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>