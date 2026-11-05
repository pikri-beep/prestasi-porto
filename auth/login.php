
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PRESPOR</title>
</head>
<body>

    <h2>Login PRESPOR</h2>

    <form action="../proses/proses_login.php" method="POST">

        <label>NISN atau Gmail</label><br>
        <input type="text" name="identifier" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>

    </form>

    <p>Belum punya akun? 
        <a href="register.php">Daftar sekarang</a>
    </p>

</body>
</html>
