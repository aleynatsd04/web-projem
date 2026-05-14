<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

$message = '';
$error = '';

// Ders ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_course') {
    $departmentId = (int)($_POST['department_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($departmentId <= 0 || $title === '') {
        $error = 'Bolum ve ders adi zorunludur.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO courses (department_id, title, description) VALUES (?, ?, ?)');
        $stmt->execute([$departmentId, $title, $description !== '' ? $description : null]);
        $message = 'Ders basariyla eklendi.';
    }
}

// Ders silme
if (isset($_GET['delete'])) {
    $courseId = (int)$_GET['delete'];
    if ($courseId > 0) {
        $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
        $stmt->execute([$courseId]);
        $message = 'Ders silindi.';
    }
}

// Bölümler
$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name ASC')->fetchAll();

// Ders listesi
$courses = $pdo->query(
    'SELECT c.id, c.title, c.description, d.name AS department_name
     FROM courses c
     INNER JOIN departments d ON d.id = c.department_id
     ORDER BY d.name ASC, c.title ASC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ders Yonetimi - Admin</title>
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
            <h1>Ders Yonetimi</h1>
            <p>
                <a href="/alya-akademi/admin/dashboard.php">Panele Don</a> |
                <a href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>

            <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <h2>Yeni Ders Ekle</h2>
            <form method="post" class="card">
                <input type="hidden" name="action" value="add_course">

                <div class="form-row">
                    <label>Bolum</label>
                    <select name="department_id" required>
                        <option value="">Bolum secin</option>
                        <?php foreach ($departments as $dep): ?>
                            <option value="<?= (int)$dep['id'] ?>"><?= htmlspecialchars($dep['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label>Ders Adi</label>
                    <input type="text" name="title" placeholder="Orn: Web Programlama" required>
                </div>

                <div class="form-row">
                    <label>Aciklama</label>
                    <textarea name="description" placeholder="Ders aciklamasi"></textarea>
                </div>

                <button type="submit" class="btn-primary">Ders Ekle</button>
            </form>

            <h2 style="margin-top:18px;">Dersler</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Bolum</th>
                        <th>Ders Adi</th>
                        <th>Aciklama</th>
                        <th>Islem</th>
                    </tr>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?= (int)$course['id'] ?></td>
                            <td><?= htmlspecialchars($course['department_name']) ?></td>
                            <td><?= htmlspecialchars($course['title']) ?></td>
                            <td><?= htmlspecialchars((string)$course['description']) ?></td>
                            <td>
                                <a class="btn btn-danger"
                                   href="/alya-akademi/admin/courses.php?delete=<?= (int)$course['id'] ?>"
                                   onclick="return confirm('Bu dersi silmek istediginize emin misiniz?')">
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