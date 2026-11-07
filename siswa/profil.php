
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
    <title>Profil Saya - PRESPOR</title>
</head>
<body>

    <h1>Profil Saya</h1>

    <?php if (!empty($user["pas_foto"])): ?>
        <img src="../<?= htmlspecialchars($user["pas_foto"]) ?>"
             alt="Foto Profil" width="120">
    <?php else: ?>
        <p>Belum ada foto profil.</p>
    <?php endif; ?>

    <p>NISN: <?= htmlspecialchars($user["nisn"]) ?></p>
    <p>Nama: <?= htmlspecialchars($user["nama"]) ?></p>
    <p>Kelas: <?= htmlspecialchars($user["kelas"]) ?></p>
    <p>Alamat: <?= htmlspecialchars($user["alamat"]) ?></p>
    <p>Email: <?= htmlspecialchars($user["gmail"]) ?></p>

    <br>
    <a href="edit_profil.php">Edit Profil</a>
    <a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
