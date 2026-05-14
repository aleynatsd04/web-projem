<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $departmentId = (int)($_POST['department_id'] ?? 0);

    if ($fullName === '' || $email === '' || $password === '' || $departmentId <= 0) {
        $error = 'Lutfen tum alanlari doldurun.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'Bu e-posta zaten kayitli.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password, role, department_id)
                 VALUES (?, ?, ?, "student", ?)'
            );
            $stmt->execute([$fullName, $email, $hashedPassword, $departmentId]);
            $success = 'Kayit basarili. Simdi giris yapabilirsiniz.';
        }
    }
}

$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayit Ol - ALYA AKADEMI</title>
    <link rel="stylesheet" href="/alya-akademi/assets-css/style.css">
</head>
<body>
    <div class="topbar">
        <div class="container">
            <div class="brand">ALYA AKADEMI</div>
        </div>
    </div>

    <div class="container">
        <div class="card" style="max-width: 520px; margin: 0 auto;">
            <h1>Kayit Ol (Ogrenci)</h1>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-row">
                    <label for="full_name">Ad Soyad</label>
                    <input id="full_name" type="text" name="full_name" required>
                </div>

                <div class="form-row">
                    <label for="email">E-posta</label>
                    <input id="email" type="email" name="email" required>
                </div>

                <div class="form-row">
                    <label for="password">Sifre</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <div class="form-row">
                    <label for="department_id">Bolum</label>
                    <select id="department_id" name="department_id" required>
                        <option value="">Bolum secin</option>
                        <?php foreach ($departments as $dep): ?>
                            <option value="<?= (int)$dep['id'] ?>"><?= htmlspecialchars($dep['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-primary">Kayit Ol</button>
            </form>

            <p style="margin-top: 14px;">
                Hesabin var mi? <a href="/alya-akademi/login.php">Giris yap</a>
            </p>
        </div>
    </div>
</body>
</html>