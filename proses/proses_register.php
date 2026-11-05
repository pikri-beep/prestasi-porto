<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: ../auth/register.php");
    exit();
}

$nisn = trim($_POST["nisn"] ?? "");
$nama = trim($_POST["nama"] ?? "");
$kelas = trim($_POST["kelas"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$gmail = trim($_POST["gmail"] ?? "");
$password = $_POST["password"] ?? "";

if (
    $nisn === "" ||
    $nama === "" ||
    $kelas === "" ||
    $alamat === "" ||
    $gmail === "" ||
    $password === ""
){
    die("Semua data wajib diisi.");
}

if (!preg_match("/^[0-9]{10}$/", $nisn)){
    die("NISN harus berupa 10 digit angka.");
}

if (!filter_var($gmail, FILTER_VALIDATE_EMAIL)){
    die("Format email tidak valid.");
}

if (strlen($password) < 6){
    die("Password minimal 6 karakter.");
}

$cek = $pdo->prepare(
    "SELECT id_user FROM users WHERE nisn = ? OR gmail = ?"
);

$cek->execute([$nisn, $gmail]);

if ($cek->rowCount() > 0){
    die("NISN atau email sudah terdaftar.");
}

$pas_foto = null;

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
        die("Foto harus berupa file gambar (JPEG, PNG, atau WebP).");
    }

    $folder = "../uploads/foto_profil/";

    $nama_file = uniqid("foto_") . "." . $tipe_valid[$tipe];

    if (!move_uploaded_file($_FILES["pas_foto"]["tmp_name"], $folder . $nama_file)) {
        die("Gagal menyimpan foto.");
    }

    $pas_foto = "uploads/foto_profil/" . $nama_file;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
        (nisn,nama,kelas,alamat,gmail,pas_foto,password)
        VALUES (?,?,?,?,?,?,?)";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(1, $nisn);
$stmt->bindValue(2, $nama);
$stmt->bindValue(3, $kelas);
$stmt->bindValue(4, $alamat);
$stmt->bindValue(5, $gmail);
$stmt->bindValue(6, $pas_foto);
$stmt->bindValue(7, $password_hash);

$stmt->execute();

header("Location: ../auth/login.php");
exit;

