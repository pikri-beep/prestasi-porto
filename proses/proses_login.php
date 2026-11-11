<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/database.php";
require_once __DIR__ . "/../functions/feedback.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../auth/login.php");
    exit();
}

$identifier = trim($_POST["identifier"] ?? "");
$password = $_POST["password"] ?? "";

if ($identifier === "" || $password === "") {
    tampilkanPopup("error", "Gagal Masuk", "NISN / Alamat Gmail dan kata sandi wajib diisi.", "../auth/login.php");
}

$sql = "SELECT * FROM users WHERE nisn = ? OR gmail = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$identifier, $identifier]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    tampilkanPopup("error", "Akun Tidak Ditemukan", "Tidak ditemukan akun dengan NISN atau Gmail tersebut. Pastikan data yang dimasukkan benar.", "../auth/login.php");
}

if (!password_verify($password, $user["password"]) && $password !== $user["password"]) {
    tampilkanPopup("error", "Kata Sandi Salah", "Kata sandi yang Anda masukkan tidak cocok dengan data akun terdaftar.", "../auth/login.php");
}

session_regenerate_id(true);

$userRole = $user["role"] ?? $user["roles"] ?? "user";

$_SESSION["id_user"] = $user["id_user"];
$_SESSION["nisn"] = $user["nisn"];
$_SESSION["nama"] = $user["nama"];
$_SESSION["kelas"] = $user["kelas"];
$_SESSION["pas_foto"] = $user["pas_foto"] ?? "";
$_SESSION["role"] = $userRole;

$targetDashboard = ($userRole === "admin")
    ? "../admin/dashboard.php"
    : "../siswa/dashboard.php";

if (function_exists('isAjaxRequest') && isAjaxRequest()) {
    tampilkanPopup("success", "Berhasil Masuk", "Mengalihkan ke dashboard...", $targetDashboard, true);
}

header("Location: " . $targetDashboard);
exit;
