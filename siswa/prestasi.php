
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$id_user = $_SESSION["id_user"];

$stmt = $pdo->prepare(
    "SELECT * FROM prestasi WHERE id_user = ? ORDER BY tanggal DESC"
);

$stmt->execute([$id_user]);

$data_prestasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestasi Saya - PRESPOR</title>
</head>
<body>

    <h1>Prestasi Saya</h1>

    <a href="tambah_prestasi.php">+ Tambah Prestasi</a>

    <br><br>

    <?php if (count($data_prestasi) > 0): ?>

        <?php foreach ($data_prestasi as $prestasi): ?>

            <hr>

            <h3><?= htmlspecialchars($prestasi["prestasi"]) ?></h3>

            <p>
                Tanggal:
                <?= htmlspecialchars($prestasi["tanggal"]) ?>
            </p>

            <p>
                Status:
                <?= htmlspecialchars($prestasi["status"]) ?>
            </p>

            <p>Bukti Prestasi:</p>

<?php
$ekstensi = strtolower(pathinfo($prestasi["bukti_prestasi"], PATHINFO_EXTENSION));
?>

<?php if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"])): ?>

    <img
        src="../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>"
        alt="Bukti Prestasi"
        width="250"
    >

<?php elseif ($ekstensi === "pdf"): ?>

    <a href="../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>" target="_blank">
        Lihat Dokumen PDF
    </a>

<?php endif; ?>

    <a href="edit_prestasi.php?id=<?= $prestasi["id_prestasi"] ?>">
    Edit Prestasi
</a>

<form action="../proses/proses_hapus_prestasi.php"
      method="POST"
      onsubmit="return confirm('Yakin ingin menghapus prestasi ini?')">

    <input type="hidden" name="id_prestasi"
           value="<?= htmlspecialchars($prestasi["id_prestasi"]) ?>">

    <button type="submit">Hapus Prestasi</button>

</form>
            <br><br>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Belum ada prestasi yang ditambahkan.</p>

    <?php endif; ?>

    <hr>
        <br>
        
<a href="prestasi.php">← Kembali ke Prestasi Saya</a>
    <a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
