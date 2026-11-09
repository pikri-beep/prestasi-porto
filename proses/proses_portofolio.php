
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/portofolio.php");
    exit;
}

$id_user = $_SESSION["id_user"];

$portofolio = trim($_POST["portofolio"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");

if ($portofolio === "") {
    die("Nama portofolio wajib diisi.");
}

if ($deskripsi === "") {
    die("Deskripsi portofolio wajib diisi.");
}

if (
    !isset($_FILES["bukti_portofolio"]) ||
    $_FILES["bukti_portofolio"]["error"] !== UPLOAD_ERR_OK
) {
    die("Bukti portofolio wajib diunggah.");
}

if (
    !is_uploaded_file($_FILES["bukti_portofolio"]["tmp_name"]) ||
    $_FILES["bukti_portofolio"]["size"] <= 0
) {
    die("File bukti tidak valid.");
}

if ($_FILES["bukti_portofolio"]["size"] > 5 * 1024 * 1024) {
    die("Ukuran file maksimal 5 MB.");
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$tipe = $finfo->file($_FILES["bukti_portofolio"]["tmp_name"]);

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

$folder = "../uploads/bukti_portofolio/";

if (!is_dir($folder)) {
    die("Folder bukti portofolio tidak ditemukan.");
}

$nama_file = bin2hex(random_bytes(16)) . "." . $tipe_valid[$tipe];

$lokasi_file = $folder . $nama_file;

if (!move_uploaded_file(
    $_FILES["bukti_portofolio"]["tmp_name"],
    $lokasi_file
)) {
    die("Gagal menyimpan bukti portofolio.");
}

$bukti_portofolio = "uploads/bukti_portofolio/" . $nama_file;

try {

    $sql = "INSERT INTO portofolio
            (id_user, nisn, nama, kelas, pas_foto, portofolio, deskripsi, bukti_portofolio)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $id_user,
        $user["nisn"],
        $user["nama"],
        $user["kelas"],
        $user["pas_foto"],
        $portofolio,
        $deskripsi,
        $bukti_portofolio
    ]);

} catch (PDOException $e) {

    if (is_file($lokasi_file)) {
        unlink($lokasi_file);
    }

    error_log($e->getMessage());

    die("Gagal menyimpan data portofolio. Silakan coba lagi.");
}

header("Location: ../siswa/portofolio.php");
exit;
