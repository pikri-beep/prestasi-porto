
<?php

require_once "../functions/auth.php";
cekSiswa();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Portofolio - PRESPOR</title>
</head>
<body>

    <h1>Tambah Portofolio</h1>

    
<form action="../proses/proses_portofolio.php"
      method="POST"
      enctype="multipart/form-data">

    <label>Nama Portofolio</label><br>
    <input type="text" name="portofolio" required>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi" required></textarea>
    <br><br>

    <label>Bukti Portofolio</label><br>
    <input type="file"
           name="bukti_portofolio"
           accept="image/jpeg,image/png,image/webp,application/pdf"
           required>
    <br><br>

    <button type="submit">Kirim Portofolio</button>

</form>

    <br>
    <a href="portofolio.php">← Kembali ke Portofolio Saya</a>

</body>
</html>
