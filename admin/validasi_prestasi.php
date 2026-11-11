
<?php

require_once "../functions/auth.php";
cekAdmin();

require_once "../config/database.php";

// Memproses keputusan admin
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_prestasi = $_POST["id_prestasi"] ?? "";
    $status_baru = $_POST["status"] ?? "";

    if (
        !ctype_digit((string) $id_prestasi) ||
        (int) $id_prestasi <= 0
    ) {
        die("ID prestasi tidak valid.");
    }

    if (!in_array($status_baru, ["diterima", "ditolak"], true)) {
        die("Status tidak valid.");
    }

    $stmt = $pdo->prepare("
        UPDATE prestasi
        SET status = ?
        WHERE id_prestasi = ?
        AND status = 'pending'
    ");

    $stmt->execute([
        $status_baru,
        $id_prestasi
    ]);

    if ($stmt->rowCount() > 0) {
        header("Location: kelola_prestasi.php?hasil=berhasil");
        exit;
    }

    header("Location: kelola_prestasi.php?hasil=gagal");
    exit;
}

// Mengambil ID prestasi
$id_prestasi = $_GET["id"] ?? "";

if (
    !ctype_digit((string) $id_prestasi) ||
    (int) $id_prestasi <= 0
) {
    header("Location: kelola_prestasi.php");
    exit;
}

// Mengambil detail prestasi
$stmt = $pdo->prepare("
    SELECT
        id_prestasi,
        id_user,
        nisn,
        nama,
        kelas,
        prestasi,
        bukti_prestasi,
        tanggal,
        status
    FROM prestasi
    WHERE id_prestasi = ?
");

$stmt->execute([$id_prestasi]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Data prestasi tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Prestasi - PRESPOR</title>
</head>
<body>

    <h1>Validasi Prestasi</h1>

    <a href="kelola_prestasi.php">Kembali ke Kelola Prestasi</a>

    <hr>

    <h2>Informasi Siswa</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>NISN</th>
            <td><?= htmlspecialchars($data["nisn"]) ?></td>
        </tr>

        <tr>
            <th>Nama</th>
            <td><?= htmlspecialchars($data["nama"]) ?></td>
        </tr>

        <tr>
            <th>Kelas</th>
            <td><?= htmlspecialchars($data["kelas"]) ?></td>
        </tr>

    </table>

    <h2>Informasi Prestasi</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>Nama Prestasi</th>
            <td><?= htmlspecialchars($data["prestasi"]) ?></td>
        </tr>

        <tr>
            <th>Tanggal</th>
            <td><?= htmlspecialchars($data["tanggal"]) ?></td>
        </tr>

        <tr>
            <th>Status</th>
            <td><?= htmlspecialchars(ucfirst($data["status"])) ?></td>
        </tr>

    </table>

    <h2>Bukti Prestasi</h2>

    <?php

    $bukti = $data["bukti_prestasi"];
    $urlBukti = "../" . $bukti;
    $ekstensi = strtolower(pathinfo($bukti, PATHINFO_EXTENSION));

    ?>

    <?php if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"], true)): ?>

        <img
            src="<?= htmlspecialchars($urlBukti) ?>"
            alt="Bukti Prestasi"
            width="400"
        >

    <?php elseif ($ekstensi === "pdf"): ?>

        <iframe
            src="<?= htmlspecialchars($urlBukti) ?>"
            width="100%"
            height="500"
        ></iframe>

    <?php else: ?>

        <p>Format bukti tidak dapat ditampilkan langsung.</p>

    <?php endif; ?>

    <p>
        <a href="<?= htmlspecialchars($urlBukti) ?>" target="_blank">
            Buka Bukti Prestasi
        </a>
    </p>

    <hr>

    <h2>Keputusan Admin</h2>

    <?php if ($data["status"] === "pending"): ?>

        <p>Silakan periksa informasi dan bukti prestasi sebelum menentukan keputusan.</p>

        <form method="POST">

            <input
                type="hidden"
                name="id_prestasi"
                value="<?= (int) $data["id_prestasi"] ?>"
            >

            <button
                type="submit"
                name="status"
                value="diterima"
                onclick="return confirm('Yakin ingin menerima prestasi ini?')"
            >
                Terima Prestasi
            </button>

            <button
                type="submit"
                name="status"
                value="ditolak"
                onclick="return confirm('Yakin ingin menolak prestasi ini?')"
            >
                Tolak Prestasi
            </button>

        </form>

    <?php else: ?>

        <p>Pengajuan ini sudah diproses.</p>

    <?php endif; ?>

</body>
</html>
