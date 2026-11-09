
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$id_prestasi = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id_prestasi || $id_prestasi < 1) {
    die("ID prestasi tidak valid.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM prestasi WHERE id_prestasi = ? AND id_user = ?"
);

$stmt->execute([$id_prestasi, $_SESSION["id_user"]]);

$prestasi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prestasi) {
    die("Data prestasi tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Prestasi - PRESPOR</title>
</head>
<body>

    <h1>Edit Prestasi</h1>

    <form action="../proses/proses_edit_prestasi.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id_prestasi"
               value="<?= htmlspecialchars($prestasi["id_prestasi"]) ?>">

        <label>Nama Prestasi</label><br>
        <input type="text" name="prestasi"
               value="<?= htmlspecialchars($prestasi["prestasi"]) ?>"
               maxlength="200" required>
        <br><br>

        <label>Tanggal Prestasi</label><br>
        <input type="date" name="tanggal"
               value="<?= htmlspecialchars($prestasi["tanggal"]) ?>" required>
        <br><br>

        <label>Bukti Prestasi Saat Ini</label><br>

        <?php
        $ekstensi = strtolower(pathinfo($prestasi["bukti_prestasi"], PATHINFO_EXTENSION));
        ?>

        <?php if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"])): ?>
            <img src="../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>"
                 width="200" alt="Bukti Prestasi">
        <?php else: ?>
            <a href="../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>"
               target="_blank">Lihat Bukti PDF</a>
        <?php endif; ?>

        <br><br>

        <label>Ganti Bukti Prestasi (Opsional)</label><br>
        <input type="file" name="bukti_prestasi"
               accept="image/jpeg,image/png,image/webp,application/pdf">
        <br><br>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="prestasi.php">← Kembali ke Prestasi Saya</a>

</body>
</html>
