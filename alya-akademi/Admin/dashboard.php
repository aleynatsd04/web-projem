<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - ALYA AKADEMI</title>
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
            <h1>Admin Paneli</h1>
            <p>Hos geldiniz, <?= htmlspecialchars($_SESSION['full_name']) ?></p>

            <div class="grid-2">
                <div class="card">
                    <h3>Ders Yonetimi</h3>
                    <p>Bolumlere ders ekleyin, listeleyin ve silin.</p>
                    <a class="btn btn-primary" href="/alya-akademi/admin/courses.php">Dersleri Yonet</a>
                </div>

                <div class="card">
                    <h3>PDF Not Yonetimi</h3>
                    <p>Ders notlarini PDF olarak yukleyin, listeleyin ve silin.</p>
                    <a class="btn btn-warning" href="/alya-akademi/admin/notes.php">PDF Notlarini Yonet</a>
                </div>
            </div>

            <p style="margin-top: 18px;">
                <a class="btn btn-danger" href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>
        </div>
    </div>
</body>
</html>