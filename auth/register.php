
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>

    <h2>Register Siswa PRESPOR</h2>

    <form action="../proses/proses_register.php"
          method="POST"
          enctype="multipart/form-data">

        <label>NISN</label><br>
        <input type="text" name="nisn" maxlength="10" required>
        <br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Kelas</label><br>
        <input type="text" name="kelas" required>
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" required></textarea>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="gmail" required>
        <br><br>

        <label>Foto Profil</label><br>
        <input type="file" name="pas_foto"
               accept="image/jpeg,image/png,image/webp" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Konfirmasi Password</label><br>
        <input type="password" name="konfirmasi_password" required>
        <br><br>

        <button type="submit">Daftar</button>

    </form>

</body>
</html>
