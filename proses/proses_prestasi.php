
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/tambah_prestasi.php");
    exit;
}

$id_user = $_SESSION["id_user"];

$prestasi = trim($_POST["prestasi"] ?? "");
$tanggal = $_POST["tanggal"] ?? "";

if ($prestasi === "" || $tanggal === "") {
    die("Nama prestasi dan tanggal wajib diisi.");
}

if (strlen($prestasi) > 200) {
    die("Nama prestasi maksimal 200 karakter.");
}

$date = DateTime::createFromFormat("Y-m-d", $tanggal);

if (!$date || $date->format("Y-m-d") !== $tanggal) {
    die("Tanggal prestasi tidak valid.");
}

if (
    !isset($_FILES["bukti_prestasi"]) ||
    $_FILES["bukti_prestasi"]["error"] !== UPLOAD_ERR_OK
) {
    die("Bukti prestasi wajib diunggah.");
}

if ($_FILES["bukti_prestasi"]["size"] > 5 * 1024 * 1024) {
    die("Ukuran bukti maksimal 5 MB.");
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
    die("Bukti harus berupa JPG, PNG, WebP, atau PDF.");
}

$stmt = $pdo->prepare(
    "SELECT nisn, nama, kelas, pas_foto FROM users WHERE id_user = ?"
);
$stmt->execute([$id_user]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Data siswa tidak ditemukan.");
}

$folder = "../uploads/bukti_prestasi/";

if (!is_dir($folder)) {
    die("Folder bukti prestasi tidak ditemukan.");
}

$nama_file = uniqid("prestasi_") . "." . $tipe_valid[$tipe];

if (!move_uploaded_file(
    $_FILES["bukti_prestasi"]["tmp_name"],
    $folder . $nama_file
)) {
    die("Gagal menyimpan bukti prestasi.");
}

$bukti_prestasi = "uploads/bukti_prestasi/" . $nama_file;

$sql = "INSERT INTO prestasi
        (id_user, nisn, nama, kelas, pas_foto, prestasi, bukti_prestasi, tanggal)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $id_user,
    $user["nisn"],
    $user["nama"],
    $user["kelas"],
    $user["pas_foto"],
    $prestasi,
    $bukti_prestasi,
    $tanggal
]);

header("Location: ../siswa/dashboard.php?tab=prestasi");
exit;
