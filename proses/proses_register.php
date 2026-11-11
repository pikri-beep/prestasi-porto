<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/database.php";
require_once __DIR__ . "/../functions/feedback.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../auth/register.php");
    exit();
}

$nisn = trim($_POST["nisn"] ?? "");
$nama = trim($_POST["nama"] ?? "");
$kelas = trim($_POST["kelas"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$gmail = trim($_POST["gmail"] ?? "");
$password = $_POST["password"] ?? "";
$konfirmasi = $_POST["konfirmasi_password"] ?? "";

$errors = [];

if ($nisn === "") {
    $errors['nisn'] = "NISN wajib diisi.";
} elseif (!preg_match("/^[0-9]{10}$/", $nisn)) {
    $errors['nisn'] = "Nomor NISN harus terdiri dari tepat 10 digit angka resmi.";
}

if ($nama === "") {
    $errors['nama'] = "Nama lengkap wajib diisi.";
}

if ($kelas === "") {
    $errors['kelas'] = "Kelas wajib diisi.";
}

if ($gmail === "") {
    $errors['gmail'] = "Alamat email wajib diisi.";
} elseif (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
    $errors['gmail'] = "Format alamat email tidak valid.";
}

if ($alamat === "") {
    $errors['alamat'] = "Alamat domisili wajib diisi.";
}

if ($password === "") {
    $errors['password'] = "Kata sandi wajib diisi.";
} elseif (strlen($password) < 6) {
    $errors['password'] = "Kata sandi minimal 6 karakter.";
}

if ($konfirmasi === "") {
    $errors['konfirmasi_password'] = "Konfirmasi kata sandi wajib diisi.";
} elseif ($password !== $konfirmasi) {
    $errors['konfirmasi_password'] = "Konfirmasi kata sandi tidak cocok.";
}

// Cek duplikat NISN dan Email secara terpisah agar sorotan merah tepat sasaran
if (!isset($errors['nisn'])) {
    $cekNisn = $pdo->prepare("SELECT id_user FROM users WHERE nisn = ?");
    $cekNisn->execute([$nisn]);
    if ($cekNisn->rowCount() > 0) {
        $errors['nisn'] = "Nomor NISN ini sudah terdaftar sebelumnya.";
    }
}

if (!isset($errors['gmail'])) {
    $cekGmail = $pdo->prepare("SELECT id_user FROM users WHERE gmail = ?");
    $cekGmail->execute([$gmail]);
    if ($cekGmail->rowCount() > 0) {
        $errors['gmail'] = "Alamat email ini sudah terdaftar sebelumnya.";
    }
}

// Validasi berkas pas foto
$hasPhoto = isset($_FILES["pas_foto"]) && $_FILES["pas_foto"]["error"] !== UPLOAD_ERR_NO_FILE;
$photoExt = null;

if (!$hasPhoto) {
    $errors['pas_foto'] = "Pas foto resmi wajib diunggah.";
} elseif ($_FILES["pas_foto"]["error"] !== UPLOAD_ERR_OK) {
    $errors['pas_foto'] = "Unggah berkas pas foto gagal. Silakan coba lagi.";
} elseif ($_FILES["pas_foto"]["size"] > 2 * 1024 * 1024) {
    $errors['pas_foto'] = "Ukuran pas foto maksimal adalah 2 MB.";
} else {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipe = $finfo->file($_FILES["pas_foto"]["tmp_name"]);
    $tipe_valid = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];
    if (!isset($tipe_valid[$tipe])) {
        $errors['pas_foto'] = "Format foto harus berupa JPG, PNG, atau WebP.";
    } else {
        $photoExt = $tipe_valid[$tipe];
    }
}

// Jika ada error, simpan seluruh isian teks dan kembalikan ke halaman register
if (!empty($errors)) {
    $_SESSION['old_register'] = [
        'nisn'   => $nisn,
        'nama'   => $nama,
        'kelas'  => $kelas,
        'alamat' => $alamat,
        'gmail'  => $gmail,
    ];
    $_SESSION['register_errors'] = $errors;
    header("Location: ../auth/register.php");
    exit;
}

// Simpan berkas pas foto setelah semua validasi lolos
$pas_foto = null;
if ($hasPhoto && $photoExt !== null) {
    $folder = __DIR__ . "/../uploads/foto_profil/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_file = uniqid("foto_") . "." . $photoExt;
    if (!move_uploaded_file($_FILES["pas_foto"]["tmp_name"], $folder . $nama_file)) {
        $_SESSION['old_register'] = [
            'nisn'   => $nisn,
            'nama'   => $nama,
            'kelas'  => $kelas,
            'alamat' => $alamat,
            'gmail'  => $gmail,
        ];
        $_SESSION['register_errors'] = ['pas_foto' => 'Gagal menyimpan berkas pas foto ke server.'];
        header("Location: ../auth/register.php");
        exit;
    }

    $pas_foto = "uploads/foto_profil/" . $nama_file;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
        (nisn, nama, kelas, alamat, gmail, pas_foto, password)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(1, $nisn);
$stmt->bindValue(2, $nama);
$stmt->bindValue(3, $kelas);
$stmt->bindValue(4, $alamat);
$stmt->bindValue(5, $gmail);
$stmt->bindValue(6, $pas_foto);
$stmt->bindValue(7, $password_hash);

$stmt->execute();

unset($_SESSION['old_register'], $_SESSION['register_errors']);

tampilkanPopup("success", "Pendaftaran Berhasil!", "Akun siswa Anda telah terdaftar resmi. Mengalihkan ke halaman masuk...", "../auth/login.php");
