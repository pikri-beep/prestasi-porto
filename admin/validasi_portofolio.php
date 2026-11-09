
<?php

require_once "../functions/auth.php";
cekAdmin();

require_once "../config/database.php";

function aman($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, "UTF-8");
}

$id = $_GET["id"] ?? "";

if (!ctype_digit((string) $id) || (int) $id < 1) {
    header("Location: kelola_portofolio.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_portofolio = $_POST["id_portofolio"] ?? "";
    $status = $_POST["status"] ?? "";

    if (
        !ctype_digit((string) $id_portofolio) ||
        !in_array($status, ["diterima", "ditolak"])
    ) {
        header("Location: kelola_portofolio.php?hasil=gagal");
        exit;
    }

    $stmt = $pdo->prepare("
        UPDATE portofolio
        SET status = ?
        WHERE id_portofolio = ?
        AND status = 'pending'
    ");

    $stmt->execute([$status, $id_portofolio]);

    if ($stmt->rowCount() > 0) {
        header("Location: kelola_portofolio.php?hasil=berhasil");
    } else {
        header("Location: kelola_portofolio.php?hasil=gagal");
    }

    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM portofolio
    WHERE id_portofolio = ?
");

$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: kelola_portofolio.php");
    exit;
}

$bukti = $data["bukti_portofolio"];

$ekstensi = strtolower(
    pathinfo((string) $bukti, PATHINFO_EXTENSION)
);

$jenisGambar = ["jpg", "jpeg", "png", "webp"];
$jenisDokumen = ["pdf"];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Portofolio</title>
</head>
<body>

    <h2>Validasi Portofolio Siswa</h2>

    <hr>

    <h3>Informasi Siswa</h3>

    <p>Nama: <?= aman($data["nama"]) ?></p>
    <p>NISN: <?= aman($data["nisn"]) ?></p>
    <p>Kelas: <?= aman($data["kelas"]) ?></p>

    <hr>

    <h3>Detail Portofolio</h3>

    <p>Portofolio: <?= aman($data["portofolio"]) ?></p>

    <p>
        Deskripsi:
        <?= nl2br(aman($data["deskripsi"] ?? "-")) ?>
    </p>

    <p>Status: <?= aman(ucfirst($data["status"])) ?></p>

    <hr>

    <h3>Bukti Portofolio</h3>

    <?php if (!empty($bukti)): ?>

        <?php if (in_array($ekstensi, $jenisGambar)): ?>

            <img
                src="../<?= aman($bukti) ?>"
                alt="Bukti Portofolio"
                style="max-width: 500px; width: 100%;"
            >

        <?php elseif (in_array($ekstensi, $jenisDokumen)): ?>

            <iframe
                src="../<?= aman($bukti) ?>"
                width="100%"
                height="500px"
            ></iframe>

        <?php else: ?>

            <p>
                <a href="../<?= aman($bukti) ?>" target="_blank">
                    Lihat atau unduh bukti portofolio
                </a>
            </p>

        <?php endif; ?>

    <?php else: ?>

        <p>Bukti portofolio belum tersedia.</p>

    <?php endif; ?>

    <hr>

    <?php if ($data["status"] === "pending"): ?>

        <h3>Keputusan Admin</h3>

        <form method="POST">

            <input
                type="hidden"
                name="id_portofolio"
                value="<?= (int) $data["id_portofolio"] ?>"
            >

            <button
                type="submit"
                name="status"
                value="diterima"
                onclick="return confirm('Terima portofolio ini?')"
            >
                Terima
            </button>

            <button
                type="submit"
                name="status"
                value="ditolak"
                onclick="return confirm('Tolak portofolio ini?')"
            >
                Tolak
            </button>

        </form>

    <?php else: ?>

        <p>Portofolio ini sudah divalidasi.</p>

    <?php endif; ?>

    <br>

    <a href="kelola_portofolio.php">Kembali ke Kelola Portofolio</a>

</body>
</html>
