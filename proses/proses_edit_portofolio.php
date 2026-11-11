
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/portofolio.php");
    exit;
}

$id_portofolio = $_POST["id_portofolio"] ?? "";
$id_user = $_SESSION["id_user"];

$portofolio = trim($_POST["portofolio"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");

if (!ctype_digit((string) $id_portofolio) || (int)$id_portofolio < 1) {
    die("ID portofolio tidak valid.");
}

if ($portofolio === "") {
    die("Nama portofolio wajib diisi.");
}

if (mb_strlen($portofolio) > 200) {
    die("Nama portofolio maksimal 200 karakter.");
}

if ($deskripsi === "") {
    die("Deskripsi portofolio wajib diisi.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM portofolio WHERE id_portofolio = ? AND id_user = ?"
);

$stmt->execute([$id_portofolio, $id_user]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Portofolio tidak ditemukan.");
}

$bukti = $data["bukti_portofolio"];
$file_baru = null;

if (
    isset($_FILES["bukti_portofolio"]) &&
    $_FILES["bukti_portofolio"]["error"] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES["bukti_portofolio"]["error"] !== UPLOAD_ERR_OK) {
        die("Upload bukti portofolio gagal.");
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
        die("File harus JPG, PNG, WebP, atau PDF.");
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
        die("Gagal menyimpan bukti baru.");
    }

    $file_baru = $lokasi_file;

    $bukti = "uploads/bukti_portofolio/" . $nama_file;
}

try {

    $sql = "UPDATE portofolio
            SET portofolio = ?, deskripsi = ?, bukti_portofolio = ?, status = 'pending'
            WHERE id_portofolio = ? AND id_user = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $portofolio,
        $deskripsi,
        $bukti,
        $id_portofolio,
        $id_user
    ]);

} catch (PDOException $e) {

    if ($file_baru !== null && is_file($file_baru)) {
        unlink($file_baru);
    }

    error_log($e->getMessage());

    die("Gagal memperbarui portofolio. Silakan coba lagi.");
}

// Hapus bukti lama jika diganti dengan file baru
if ($file_baru !== null) {

    $folder_lama = realpath("../uploads/bukti_portofolio/");
    $file_lama = realpath("../" . $data["bukti_portofolio"]);

    if (
        $folder_lama !== false &&
        $file_lama !== false &&
        strpos($file_lama, $folder_lama . DIRECTORY_SEPARATOR) === 0 &&
        is_file($file_lama)
    ) {
        unlink($file_lama);
    }
}

header("Location: ../siswa/portofolio.php");
exit;
