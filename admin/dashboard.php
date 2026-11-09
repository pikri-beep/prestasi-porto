
<?php

require_once "../functions/auth.php";
cekAdmin();

require_once "../config/database.php";

// Menghitung total siswa
$querySiswa = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role = 'user'
");
$totalSiswa = $querySiswa->fetchColumn();

// Menghitung total prestasi
$queryPrestasi = $pdo->query("
    SELECT COUNT(*) FROM prestasi
");
$totalPrestasi = $queryPrestasi->fetchColumn();

// Menghitung total portofolio
$queryPortofolio = $pdo->query("
    SELECT COUNT(*) FROM portofolio
");
$totalPortofolio = $queryPortofolio->fetchColumn();

// Menghitung prestasi yang menunggu validasi
$queryPendingPrestasi = $pdo->query("
    SELECT COUNT(*) FROM prestasi
    WHERE status = 'pending'
");
$pendingPrestasi = $queryPendingPrestasi->fetchColumn();

// Menghitung portofolio yang menunggu validasi
$queryPendingPortofolio = $pdo->query("
    SELECT COUNT(*) FROM portofolio
    WHERE status = 'pending'
");
$pendingPortofolio = $queryPendingPortofolio->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin PRESPOR</title>
</head>
<body>

    <h1>Dashboard Admin PRESPOR</h1>
    <p>Selamat datang di halaman administrator PRESPOR.</p>

    <hr>

    <h2>Ringkasan Data</h2>

    <div>
        <h3>Total Siswa</h3>
        <p><?= number_format($totalSiswa) ?></p>
    </div>

    <div>
        <h3>Total Prestasi</h3>
        <p><?= number_format($totalPrestasi) ?></p>
    </div>

    <div>
        <h3>Total Portofolio</h3>
        <p><?= number_format($totalPortofolio) ?></p>
    </div>

    <hr>

    <h2>Pengajuan Menunggu Validasi</h2>

    <div>
        <h3>Prestasi Pending</h3>
        <p><?= number_format($pendingPrestasi) ?></p>
    </div>

    <div>
        <h3>Portofolio Pending</h3>
        <p><?= number_format($pendingPortofolio) ?></p>
    </div>

    <hr>
    <a href="data_siswa.php">Data Siswa</a>
    <a href="kelola_prestasi.php">Kelola Prestasi</a>
    <a href="kelola_portofolio.php">Kelola Portofolio</a>
    <a href="../auth/logout.php">Logout</a>

</body>
</html>
