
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
    <title>Edit Profil - PRESPOR</title>
</head>
<body>

    <h1>Edit Profil Saya</h1>

    <form action="../proses/proses_profil.php" method="POST" enctype="multipart/form-data">

        <label>NISN</label><br>
        <input type="text" value="<?= htmlspecialchars($user["nisn"]) ?>" disabled>
        <br><br>

        <label>Nama</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($user["nama"]) ?>" required>
        <br><br>

        <label>Kelas</label><br>
        <input type="text" name="kelas" value="<?= htmlspecialchars($user["kelas"]) ?>" required>
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" required><?= htmlspecialchars($user["alamat"]) ?></textarea>
        <br><br>

        <label>Gmail</label><br>
        <input type="email" name="gmail" value="<?= htmlspecialchars($user["gmail"]) ?>" required>
        <br><br>

        <label>Foto Profil</label><br>

        <?php if (!empty($user["pas_foto"])): ?>
            <img src="../<?= htmlspecialchars($user["pas_foto"]) ?>" width="120" alt="Foto Profil">
            <br>
        <?php endif; ?>

        <input type="file" name="pas_foto" accept="image/jpeg,image/png,image/webp">
        <br><br>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="profil.php">Kembali ke Profil</a>

</body>
</html>
