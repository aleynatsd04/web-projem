<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
requireRole('student');

$userId = (int)$_SESSION['user_id'];
$departmentId = (int)($_SESSION['department_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    if ($message !== '') {
        $stmt = $pdo->prepare('INSERT INTO chat_messages (department_id, user_id, message) VALUES (?, ?, ?)');
        $stmt->execute([$departmentId, $userId, $message]);
    }
    header('Location: /alya-akademi/student/chat.php');
    exit;
}

$sql = 'SELECT cm.message, cm.created_at, u.full_name
        FROM chat_messages cm
        INNER JOIN users u ON u.id = cm.user_id
        WHERE cm.department_id = ?
        ORDER BY cm.id DESC
        LIMIT 50';

$stmt = $pdo->prepare($sql);
$stmt->execute([$departmentId]);
$messages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bolum Chat - ALYA AKADEMI</title>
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
            <h1>Bolum Chat</h1>
            <p>
                <a href="/alya-akademi/student/dashboard.php">Panele Don</a> |
                <a href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>

            <form method="post" class="card">
                <div class="form-row">
                    <label for="message">Mesajiniz</label>
                    <input id="message" type="text" name="message" placeholder="Mesajinizi yazin..." required>
                </div>
                <button type="submit" class="btn-primary">Gonder</button>
            </form>

            <h2 style="margin-top: 18px;">Mesajlar</h2>
            <?php if (!$messages): ?>
                <div class="alert alert-error">Henuz mesaj yok.</div>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="card" style="margin-bottom: 10px;">
                        <strong><?= htmlspecialchars($msg['full_name']) ?></strong>
                        <small style="margin-left:8px; color:#666;"><?= htmlspecialchars($msg['created_at']) ?></small>
                        <p style="margin-top:8px;"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>