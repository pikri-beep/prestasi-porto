
<?php

require_once "../functions/auth.php";
cekSiswa();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Prestasi - PRESPOR</title>
</head>
<body>

    <h1>Tambah Prestasi</h1>

    <form action="../proses/proses_prestasi.php" method="POST" enctype="multipart/form-data">

        <label>Nama Prestasi</label><br>
        <input type="text" name="prestasi" maxlength="200" required>
        <br><br>

        <label>Tanggal Prestasi</label><br>
        <input type="date" name="tanggal" required>
        <br><br>

        <label>Bukti Prestasi</label><br>
        <input type="file" name="bukti_prestasi"
               accept="image/jpeg,image/png,image/webp,application/pdf" required>
        <br><br>

        <button type="submit">Kirim Prestasi</button>

    </form>

    <br>
    <a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
