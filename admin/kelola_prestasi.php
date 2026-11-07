
<?php

require_once "../functions/auth.php";
cekAdmin();

require_once "../config/database.php";

// Mengambil filter status
$status = $_GET["status"] ?? "";

$statusValid = ["pending", "diterima", "ditolak"];

if (!in_array($status, $statusValid, true)) {
    $status = "";
}

// Query seluruh prestasi
$sql = "SELECT
            id_prestasi,
            id_user,
            nisn,
            nama,
            kelas,
            prestasi,
            tanggal,
            status
        FROM prestasi";

if ($status !== "") {
    $sql .= " WHERE status = :status";
}

$sql .= " ORDER BY tanggal DESC, id_prestasi DESC";

$stmt = $pdo->prepare($sql);

if ($status !== "") {
    $stmt->bindValue(":status", $status);
}

$stmt->execute();

$dataPrestasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung jumlah berdasarkan status
$queryJumlah = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'pending') AS pending,
        SUM(status = 'diterima') AS diterima,
        SUM(status = 'ditolak') AS ditolak
    FROM prestasi
");

$jumlah = $queryJumlah->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Prestasi - PRESPOR</title>
</head>
<body>

    <h1>Kelola Prestasi</h1>

    <p>Halaman pengelolaan pengajuan prestasi siswa PRESPOR.</p>

    <a href="dashboard.php">Kembali ke Dashboard</a>

    <hr>

    <h2>Ringkasan Prestasi</h2>

    <div>
        <h3>Total Prestasi</h3>
        <p><?= number_format($jumlah["total"] ?? 0) ?></p>
    </div>

    <div>
        <h3>Menunggu Validasi</h3>
        <p><?= number_format($jumlah["pending"] ?? 0) ?></p>
    </div>

    <div>
        <h3>Diterima</h3>
        <p><?= number_format($jumlah["diterima"] ?? 0) ?></p>
    </div>

    <div>
        <h3>Ditolak</h3>
        <p><?= number_format($jumlah["ditolak"] ?? 0) ?></p>
    </div>

    <hr>

    <h2>Daftar Pengajuan Prestasi</h2>

    <form method="GET">

        <label>Filter Status:</label>

        <select name="status">
            <option value="">Semua Status</option>

            <option value="pending"
                <?= $status === "pending" ? "selected" : "" ?>>
                Pending
            </option>

            <option value="diterima"
                <?= $status === "diterima" ? "selected" : "" ?>>
                Diterima
            </option>

            <option value="ditolak"
                <?= $status === "ditolak" ? "selected" : "" ?>>
                Ditolak
            </option>

        </select>

        <button type="submit">Filter</button>

        <a href="kelola_prestasi.php">Reset</a>

    </form>

    <br>

    <p>
        Jumlah data ditampilkan:
        <strong><?= count($dataPrestasi) ?></strong>
    </p>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Prestasi</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($dataPrestasi) > 0): ?>

                <?php $no = 1; ?>

                <?php foreach ($dataPrestasi as $item): ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($item["nisn"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item["nama"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item["kelas"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item["prestasi"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item["tanggal"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(ucfirst($item["status"])) ?>
                        </td>

                        <td>
                            <a href="validasi_prestasi.php?id=<?= (int) $item["id_prestasi"] ?>">
                                Periksa
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">
                        Belum ada pengajuan prestasi.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>
</html>
