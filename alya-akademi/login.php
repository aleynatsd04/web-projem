<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, full_name, email, password, role, department_id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['department_id'] = $user['department_id'];

        if ($user['role'] === 'admin') {
            header('Location: /alya-akademi/admin/dashboard.php');
            exit;
        }

        header('Location: /alya-akademi/student/dashboard.php');
        exit;
    } else {
        $error = 'E-posta veya sifre hatali.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giris - ALYA AKADEMI</title>
    <link rel="stylesheet" href="/alya-akademi/assets-css/style.css">
</head>
<body>
    <div class="topbar">
        <div class="container">
            <div class="brand">ALYA AKADEMI</div>
        </div>
    </div>

    <div class="container">
        <div class="card" style="max-width: 460px; margin: 0 auto;">
            <h1>Giris Yap</h1>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-row">
                    <label for="email">E-posta</label>
                    <input id="email" type="email" name="email" placeholder="ornek@mail.com" required>
                </div>

                <div class="form-row">
                    <label for="password">Sifre</label>
                    <input id="password" type="password" name="password" placeholder="Sifreniz" required>
                </div>

                <button type="submit" class="btn-primary">Giris Yap</button>
            </form>

            <p style="margin-top: 14px;">
                Hesabin yok mu? <a href="/alya-akademi/register.php">Kayit ol</a>
            </p>
        </div>
    </div>
</body>
</html>