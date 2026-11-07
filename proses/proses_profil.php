
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/edit_profil.php");
    exit;
}

$id_user = $_SESSION["id_user"];

$nama = trim($_POST["nama"] ?? "");
$kelas = trim($_POST["kelas"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$gmail = trim($_POST["gmail"] ?? "");

if ($nama === "" || $kelas === "" || $alamat === "" || $gmail === "") {
    die("Semua data wajib diisi.");
}

if (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}

$cek = $pdo->prepare(
    "SELECT id_user FROM users WHERE gmail = ? AND id_user != ?"
);
$cek->execute([$gmail, $id_user]);

if ($cek->fetch()) {
    die("Gmail sudah digunakan akun lain.");
}

$stmt = $pdo->prepare("SELECT pas_foto FROM users WHERE id_user = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

$pas_foto = $user["pas_foto"];

if (isset($_FILES["pas_foto"]) && $_FILES["pas_foto"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["pas_foto"]["error"] !== UPLOAD_ERR_OK) {
        die("Upload foto gagal.");
    }

    if ($_FILES["pas_foto"]["size"] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipe = $finfo->file($_FILES["pas_foto"]["tmp_name"]);

    $tipe_valid = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($tipe_valid[$tipe])) {
        die("Foto harus JPEG, PNG, atau WebP.");
    }

    $folder = "../uploads/foto_profil/";

    $nama_file = uniqid("foto_") . "." . $tipe_valid[$tipe];

    if (!move_uploaded_file($_FILES["pas_foto"]["tmp_name"], $folder . $nama_file)) {
        die("Gagal menyimpan foto.");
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

header("Location: ../siswa/profil.php");
exit;

