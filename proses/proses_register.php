
<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../auth/register.php");
    exit;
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
) {
    die("Semua data wajib diisi.");
}

if (!preg_match("/^[0-9]{10}$/", $nisn)) {
    die("NISN harus berupa 10 digit angka.");
}

if (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}

if (mb_strlen($password) < 6) {
    die("Password minimal 6 karakter.");
}

if (mb_strlen($nama) > 100) {
    die("Nama maksimal 100 karakter.");
}

if (mb_strlen($kelas) > 50) {
    die("Kelas maksimal 50 karakter.");
}

if (mb_strlen($alamat) > 255) {
    die("Alamat maksimal 255 karakter.");
}

$cek = $pdo->prepare(
    "SELECT id_user FROM users WHERE nisn = ? OR gmail = ? LIMIT 1"
);

$cek->execute([$nisn, $gmail]);

if ($cek->fetch(PDO::FETCH_ASSOC)) {
    die("NISN atau email sudah terdaftar.");
}

$pas_foto = null;
$lokasi_file = null;

if (
    isset($_FILES["pas_foto"]) &&
    $_FILES["pas_foto"]["error"] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES["pas_foto"]["error"] !== UPLOAD_ERR_OK) {
        die("Upload foto gagal.");
    }

    if (
        !is_uploaded_file($_FILES["pas_foto"]["tmp_name"]) ||
        $_FILES["pas_foto"]["size"] <= 0
    ) {
        die("File foto tidak valid.");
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
        die("Foto harus berupa JPEG, PNG, atau WebP.");
    }

    $folder = "../uploads/foto_profil/";

    if (!is_dir($folder)) {
        die("Folder foto profil tidak ditemukan.");
    }

    $nama_file = bin2hex(random_bytes(16)) . "." . $tipe_valid[$tipe];

    $lokasi_file = $folder . $nama_file;

    if (!move_uploaded_file(
        $_FILES["pas_foto"]["tmp_name"],
        $lokasi_file
    )) {
        die("Gagal menyimpan foto.");
    }

    $pas_foto = "uploads/foto_profil/" . $nama_file;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

try {

    $sql = "INSERT INTO users
            (nisn, nama, kelas, alamat, gmail, pas_foto, password)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nisn,
        $nama,
        $kelas,
        $alamat,
        $gmail,
        $pas_foto,
        $password_hash
    ]);

} catch (PDOException $e) {

    if ($lokasi_file !== null && is_file($lokasi_file)) {
        unlink($lokasi_file);
    }

    error_log($e->getMessage());

    die("Registrasi gagal. Silakan coba lagi.");
}

header("Location: ../auth/login.php");
exit;
