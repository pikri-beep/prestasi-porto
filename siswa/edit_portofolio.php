
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$id_portofolio = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id_portofolio || $id_portofolio < 1) {
    die("ID portofolio tidak valid.");
}
$stmt = $pdo->prepare(
    "SELECT * FROM portofolio WHERE id_portofolio = ? AND id_user = ?"
);

$stmt->execute([$id_portofolio, $_SESSION["id_user"]]);

$portofolio = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$portofolio) {
    die("Data portofolio tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portofolio - PRESPOR</title>
</head>
<body>

    <h1>Edit Portofolio</h1>

    <form action="../proses/proses_edit_portofolio.php"
          method="POST"
          enctype="multipart/form-data">

        <input type="hidden" name="id_portofolio"
               value="<?= htmlspecialchars($portofolio["id_portofolio"]) ?>">

        <label>Deskripsi Portofolio</label><br>
        <textarea name="portofolio" required><?= htmlspecialchars($portofolio["portofolio"]) ?></textarea>
        <br><br>

        <label>Deskripsi</label><br>
<textarea name="deskripsi" required><?= htmlspecialchars($portofolio["deskripsi"]) ?></textarea>
<br><br>

        <label>Bukti Portofolio Saat Ini</label><br>

        <?php
        $ekstensi = strtolower(
            pathinfo($portofolio["bukti_portofolio"], PATHINFO_EXTENSION)
        );
        ?>

        <?php if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"])): ?>

            <img src="../<?= htmlspecialchars($portofolio["bukti_portofolio"]) ?>"
                 width="200" alt="Bukti Portofolio">

        <?php else: ?>

            <a href="../<?= htmlspecialchars($portofolio["bukti_portofolio"]) ?>"
               target="_blank">Lihat Bukti PDF</a>

        <?php endif; ?>

        <br><br>

        <label>Ganti Bukti Portofolio (Opsional)</label><br>
        <input type="file" name="bukti_portofolio"
               accept="image/jpeg,image/png,image/webp,application/pdf">
        <br><br>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="portofolio.php">← Kembali ke Portofolio Saya</a>

</body>
</html>
