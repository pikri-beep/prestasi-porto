
<?php

require_once "../functions/auth.php";
cekAdmin();

require_once "../config/database.php";

$status = $_GET["status"] ?? "";
$keyword = trim($_GET["keyword"] ?? "");

$jumlah = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'pending') AS pending,
        SUM(status = 'diterima') AS diterima,
        SUM(status = 'ditolak') AS ditolak
    FROM portofolio
")->fetch(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM portofolio WHERE 1=1";
$params = [];

if (in_array($status, ["pending", "diterima", "ditolak"])) {
    $sql .= " AND status = ?";
    $params[] = $status;
}

if ($keyword !== "") {
    $sql .= " AND (
        nama LIKE ?
        OR nisn LIKE ?
        OR portofolio LIKE ?
    )";

    $cari = "%$keyword%";

    $params[] = $cari;
    $params[] = $cari;
    $params[] = $cari;
}

$sql .= " ORDER BY id_portofolio DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$portofolio = $stmt->fetchAll(PDO::FETCH_ASSOC);

function aman($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Portofolio</title>
</head>
<body>

    <h2>Kelola Portofolio Siswa</h2>

    <a href="dashboard.php">Kembali ke Dashboard</a>

    <p>Total Portofolio: <?= $jumlah["total"] ?? 0 ?></p>
    <p>Menunggu Validasi: <?= $jumlah["pending"] ?? 0 ?></p>
    <p>Diterima: <?= $jumlah["diterima"] ?? 0 ?></p>
    <p>Ditolak: <?= $jumlah["ditolak"] ?? 0 ?></p>

    <hr>

    <form method="GET">
        <input
            type="text"
            name="keyword"
            placeholder="Cari nama, NISN, atau portofolio..."
            value="<?= aman($keyword) ?>"
        >

        <select name="status">
            <option value="">Semua Status</option>
            <option value="pending" <?= $status === "pending" ? "selected" : "" ?>>Pending</option>
            <option value="diterima" <?= $status === "diterima" ? "selected" : "" ?>>Diterima</option>
            <option value="ditolak" <?= $status === "ditolak" ? "selected" : "" ?>>Ditolak</option>
        </select>

        <button type="submit">Cari</button>
        <a href="kelola_portofolio.php">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>NISN</th>
                <th>Kelas</th>
                <th>Portofolio</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($portofolio) > 0): ?>

            <?php $no = 1; ?>

            <?php foreach ($portofolio as $p): ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= aman($p["nama"]) ?></td>
                    <td><?= aman($p["nisn"]) ?></td>
                    <td><?= aman($p["kelas"]) ?></td>
                    <td><?= aman($p["portofolio"]) ?></td>
                    <td><?= aman($p["deskripsi"]) ?></td>

                    <td>
                        <?= aman(ucfirst($p["status"])) ?>
                    </td>

                    <td>
                        <a href="validasi_portofolio.php?id=<?= (int) $p["id_portofolio"] ?>">
                            Periksa
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">Data portofolio tidak ditemukan.</td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>

</body>
</html>
