<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ogrenci Panel - ALYA AKADEMI</title>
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
            <h1>Ogrenci Paneli</h1>
            <p>Hos geldiniz, <?= htmlspecialchars($_SESSION['full_name']) ?></p>

            <div class="grid-2">
                <div class="card">
                    <h3>Notlar</h3>
                    <p>Notlari goruntule, filtrele, ara, puanla ve favorilere ekle.</p>
                    <a class="btn btn-primary" href="/alya-akademi/student/notes.php">Notlari Goruntule</a>
                </div>

                <div class="card">
                    <h3>Favorilerim</h3>
                    <p>Begenilen notlara hizli erisim sagla.</p>
                    <a class="btn btn-warning" href="/alya-akademi/student/favorites.php">Favorilerime Git</a>
                </div>

                <div class="card">
                    <h3>Bolum Istatistikleri</h3>
                    <p>Bolumde en cok indirilen 5 notu gor.</p>
                    <a class="btn btn-primary" href="/alya-akademi/student/statistics.php">Istatistikleri Gor</a>
                </div>

                <div class="card">
                    <h3>Bolum Chat</h3>
                    <p>Bolum ogrencileriyle sohbet et, not ve soru paylas.</p>
                    <a class="btn btn-warning" href="/alya-akademi/student/chat.php">Chat'e Git</a>
                </div>
            </div>

            <p style="margin-top: 18px;">
                <a class="btn btn-danger" href="/alya-akademi/logout.php">Cikis Yap</a>
            </p>
        </div>
    </div>
</body>
</html>