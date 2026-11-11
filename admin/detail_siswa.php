
<?php

require_once "../functions/auth.php";
cekAdmin();

require_once "../config/database.php";

// Mengambil ID siswa dari URL
$id_user = $_GET["id"] ?? "";

if (!ctype_digit((string) $id_user) || (int) $id_user <= 0) {
    header("Location: data_siswa.php");
    exit;
}

// Mengambil data siswa
$query = $pdo->prepare("
    SELECT id_user, nisn, nama, kelas, alamat, gmail, pas_foto
    FROM users
    WHERE id_user = :id_user AND role = 'user'
");

$query->execute([
    ":id_user" => $id_user
]);

$siswa = $query->fetch(PDO::FETCH_ASSOC);

// Jika siswa tidak ditemukan
if (!$siswa) {
    header("Location: data_siswa.php");
    exit;
}

// Menghitung jumlah prestasi siswa
$queryPrestasi = $pdo->prepare("
    SELECT COUNT(*) FROM prestasi
    WHERE id_user = :id_user
");

$queryPrestasi->execute([
    ":id_user" => $id_user
]);

$totalPrestasi = $queryPrestasi->fetchColumn();

// Menghitung jumlah portofolio siswa
$queryPortofolio = $pdo->prepare("
    SELECT COUNT(*) FROM portofolio
    WHERE id_user = :id_user
");

$queryPortofolio->execute([
    ":id_user" => $id_user
]);

$totalPortofolio = $queryPortofolio->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - PRESPOR</title>
</head>
<body>

    <h1>Detail Siswa</h1>
    <p>Informasi lengkap siswa PRESPOR.</p>

    <a href="data_siswa.php">Kembali ke Data Siswa</a>

    <hr>

    <h2>Informasi Siswa</h2>

    <?php if (!empty($siswa["pas_foto"])): ?>

    <img
        src="../<?= htmlspecialchars($siswa["pas_foto"], ENT_QUOTES, 'UTF-8') ?>"
        alt="Foto Profil Siswa"
        width="150"
        style="object-fit: cover;"
    >

<?php else: ?>

    <p>Belum ada foto profil.</p>

<?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>NISN</th>
            <td><?= htmlspecialchars($siswa["nisn"]) ?></td>
        </tr>

        <tr>
            <th>Nama</th>
            <td><?= htmlspecialchars($siswa["nama"]) ?></td>
        </tr>

        <tr>
            <th>Kelas</th>
            <td><?= htmlspecialchars($siswa["kelas"]) ?></td>
        </tr>

        <tr>
            <th>Alamat</th>
            <td><?= htmlspecialchars($siswa["alamat"]) ?></td>
        </tr>

        <tr>
            <th>Gmail</th>
            <td><?= htmlspecialchars($siswa["gmail"]) ?></td>
        </tr>

    </table>

    <hr>

    <h2>Ringkasan Aktivitas</h2>

    <div>
        <h3>Total Prestasi</h3>
        <p><?= number_format($totalPrestasi) ?></p>
    </div>

    <div>
        <h3>Total Portofolio</h3>
        <p><?= number_format($totalPortofolio) ?></p>
    </div>

</body>
</html>
