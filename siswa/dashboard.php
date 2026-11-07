
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$_SESSION["id_user"]]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - PRESPOR</title>
</head>
<body>

    <h1>Dashboard Siswa PRESPOR</h1>

    <h2>Selamat datang, <?= htmlspecialchars($user["nama"]) ?>!</h2>

    <?php if (!empty($user["pas_foto"])): ?>
        <img
            src="../<?= htmlspecialchars($user["pas_foto"]) ?>"
            alt="Foto Profil"
            width="120"
        >
    <?php else: ?>
        <p>Belum ada foto profil.</p>
    <?php endif; ?>

    <p>NISN: <?= htmlspecialchars($user["nisn"]) ?></p>
    <p>Nama: <?= htmlspecialchars($user["nama"]) ?></p>
    <p>Kelas: <?= htmlspecialchars($user["kelas"]) ?></p>
    <p>Alamat: <?= htmlspecialchars($user["alamat"]) ?></p>
    <p>Email: <?= htmlspecialchars($user["gmail"]) ?></p>

    <hr>

    <h3>Menu Siswa</h3>

    <a href="profil.php">Profil Saya</a><br>
    <a href="prestasi.php">Prestasi Saya</a><br>
    <a href="portofolio.php">Portofolio Saya</a><br><br>
    

    <a href="../auth/logout.php">Logout</a>

</body>
</html>
