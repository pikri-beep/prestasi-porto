
<?php

require_once "../functions/auth.php";
cekAdmin();

require_once "../config/database.php";

$keyword = trim($_GET["cari"] ?? "");

$sql = "SELECT id_user, nisn, nama, kelas, alamat, gmail, pas_foto
        FROM users
        WHERE role = 'user'";

if ($keyword !== "") {
    $sql .= " AND (nama LIKE :keyword OR nisn LIKE :keyword)";
}

$sql .= " ORDER BY nama ASC";

$stmt = $pdo->prepare($sql);

if ($keyword !== "") {
    $stmt->bindValue(":keyword", "%$keyword%");
}

$stmt->execute();

$dataSiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - PRESPOR</title>
</head>
<body>

    <h1>Data Siswa</h1>
    <p>Halaman pengelolaan data siswa PRESPOR.</p>

    <a href="dashboard.php">Kembali ke Dashboard</a>

    <hr>

    <h2>Daftar Seluruh Siswa</h2>

    <form method="GET">
        <input
            type="text"
            name="cari"
            placeholder="Cari nama atau NISN..."
            value="<?= htmlspecialchars($keyword) ?>"
        >

        <button type="submit">Cari</button>

        <a href="data_siswa.php">Reset</a>
    </form>

    <br>

    <p>
        Total siswa ditemukan:
        <strong><?= count($dataSiswa) ?></strong>
    </p>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($dataSiswa) > 0): ?>

                <?php $no = 1; ?>

                <?php foreach ($dataSiswa as $siswa): ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($siswa["nisn"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($siswa["nama"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($siswa["kelas"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($siswa["gmail"]) ?>
                        </td>

                        <td>
                            <a href="detail_siswa.php?id=<?= $siswa["id_user"] ?>">
                                Detail
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">
                        Data siswa tidak ditemukan.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>
</html>
