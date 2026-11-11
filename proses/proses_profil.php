<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";
require_once __DIR__ . "/../functions/feedback.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/dashboard.php?tab=ringkasan");
    exit;
}

$id_user = $_SESSION["id_user"];
$redirectUrl = "../siswa/dashboard.php?tab=ringkasan";

$nama = trim($_POST["nama"] ?? "");
$kelas = trim($_POST["kelas"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$gmail = trim($_POST["gmail"] ?? "");

if ($nama === "" || $kelas === "" || $alamat === "" || $gmail === "") {
    tampilkanPopup("error", "Validasi Gagal", "Semua data profil wajib diisi lengkap.", $redirectUrl);
}

if (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
    tampilkanPopup("error", "Email Tidak Valid", "Format alamat email tidak valid.", $redirectUrl);
}

$cek = $pdo->prepare(
    "SELECT id_user FROM users WHERE gmail = ? AND id_user != ?"
);
$cek->execute([$gmail, $id_user]);

if ($cek->fetch()) {
    tampilkanPopup("error", "Email Sudah Terdaftar", "Alamat email ini sudah digunakan oleh akun lain.", $redirectUrl);
}

$stmt = $pdo->prepare("SELECT pas_foto FROM users WHERE id_user = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    tampilkanPopup("error", "Pengguna Tidak Ditemukan", "Data pengguna tidak ditemukan di sistem.", $redirectUrl);
}

$pas_foto = $user["pas_foto"];

if (isset($_FILES["pas_foto"]) && $_FILES["pas_foto"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["pas_foto"]["error"] !== UPLOAD_ERR_OK) {
        tampilkanPopup("error", "Unggah Foto Gagal", "Terjadi kesalahan saat mengunggah foto profil.", $redirectUrl);
    }

    if ($_FILES["pas_foto"]["size"] > 2 * 1024 * 1024) {
        tampilkanPopup("error", "Ukuran Terlalu Besar", "Ukuran berkas pas foto maksimal adalah 2 MB.", $redirectUrl);
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipe = $finfo->file($_FILES["pas_foto"]["tmp_name"]);

    $tipe_valid = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($tipe_valid[$tipe])) {
        tampilkanPopup("error", "Format Tidak Sesuai", "Foto resmi harus berformat JPG, PNG, atau WebP.", $redirectUrl);
    }

    $folder = __DIR__ . "/../uploads/foto_profil/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_file = uniqid("foto_") . "." . $tipe_valid[$tipe];

    if (!move_uploaded_file($_FILES["pas_foto"]["tmp_name"], $folder . $nama_file)) {
        tampilkanPopup("error", "Simpan Foto Gagal", "Gagal menyimpan berkas foto profil ke server.", $redirectUrl);
    }

    $pas_foto = "uploads/foto_profil/" . $nama_file;
}

$sql = "UPDATE users
        SET nama = ?, kelas = ?, alamat = ?, gmail = ?, pas_foto = ?
        WHERE id_user = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $nama,
    $kelas,
    $alamat,
    $gmail,
    $pas_foto,
    $id_user
]);

$_SESSION["nama"] = $nama;
$_SESSION["kelas"] = $kelas;
$_SESSION["pas_foto"] = $pas_foto ?? "";

tampilkanPopup("success", "Profil Berhasil Diperbarui!", "Informasi profil kesiswaan Anda telah berhasil diperbarui.", $redirectUrl);
