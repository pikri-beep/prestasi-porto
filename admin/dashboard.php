<!-- IMPORTANT jangan dihapus! -->

<?php

require_once "../functions/auth.php";

cekAdmin();
?>
<!--  -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Selamat datang di Dashboard Admin</h1>
    <p>Ini adalah halaman dashboard untuk admin.</p>
    <a href="../auth/logout.php">Logout</a>
</body>
</html>