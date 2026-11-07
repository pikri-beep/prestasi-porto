
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/prestasi.php");
    exit;
}

$id_prestasi = $_POST["id_prestasi"] ?? "";
$id_user = $_SESSION["id_user"];

$nama_prestasi = trim($_POST["prestasi"] ?? "");
$tanggal = $_POST["tanggal"] ?? "";

if ($nama_prestasi === "" || $tanggal === "") {
    die("Nama prestasi dan tanggal wajib diisi.");
}

if (strlen($nama_prestasi) > 200) {
    die("Nama prestasi maksimal 200 karakter.");
}

$date = DateTime::createFromFormat("Y-m-d", $tanggal);

if (!$date || $date->format("Y-m-d") !== $tanggal) {
    die("Tanggal tidak valid.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM prestasi WHERE id_prestasi = ? AND id_user = ?"
);

$stmt->execute([$id_prestasi, $id_user]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Data prestasi tidak ditemukan.");
}

$bukti = $data["bukti_prestasi"];

if (isset($_FILES["bukti_prestasi"]) &&
    $_FILES["bukti_prestasi"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["bukti_prestasi"]["error"] !== UPLOAD_ERR_OK) {
        die("Upload bukti prestasi gagal.");
    }

    if ($_FILES["bukti_prestasi"]["size"] > 5 * 1024 * 1024) {
        die("Ukuran file maksimal 5 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipe = $finfo->file($_FILES["bukti_prestasi"]["tmp_name"]);

    $tipe_valid = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "application/pdf" => "pdf"
    ];

    if (!isset($tipe_valid[$tipe])) {
        die("File harus JPG, PNG, WebP, atau PDF.");
    }

    $folder = "../uploads/bukti_prestasi/";

    $nama_file = uniqid("prestasi_") . "." . $tipe_valid[$tipe];

    if (!move_uploaded_file(
        $_FILES["bukti_prestasi"]["tmp_name"],
        $folder . $nama_file
    )) {
        die("Gagal menyimpan bukti baru.");
    }

    $bukti = "uploads/bukti_prestasi/" . $nama_file;
}

try {
    $sql = "UPDATE prestasi
            SET prestasi = ?, tanggal = ?, bukti_prestasi = ?, status = 'pending'
            WHERE id_prestasi = ? AND id_user = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nama_prestasi,
        $tanggal,
        $bukti,
        $id_prestasi,
        $id_user
    ]);
} catch (PDOException $e) {
    $sql = "UPDATE prestasi
            SET prestasi = ?, tanggal = ?, bukti_prestasi = ?
            WHERE id_prestasi = ? AND id_user = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nama_prestasi,
        $tanggal,
        $bukti,
        $id_prestasi,
        $id_user
    ]);
}

header("Location: ../siswa/prestasi.php");
exit;
