
<?php

ini_set("session.use_only_cookies", 1);
ini_set("session.use_strict_mode", 1);

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../auth/login.php");
    exit;
}

$identifier = trim($_POST["identifier"] ?? "");
$password = $_POST["password"] ?? "";

if ($identifier === "" || $password === "") {
    die("NISN/Gmail dan password harus diisi.");
}

$sql = "SELECT * FROM users WHERE nisn = ? OR gmail = ? LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([$identifier, $identifier]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Akun tidak ditemukan. Periksa NISN atau Gmail.");
}

if (!password_verify($password, $user["password"]) && $password !== $user["password"]) {
    die("Akun ditemukan, tetapi password tidak cocok.");
}

session_regenerate_id(true);

$userRole = $user["role"] ?? $user["roles"] ?? "user";

$_SESSION["id_user"] = $user["id_user"];
$_SESSION["nisn"] = $user["nisn"];
$_SESSION["nama"] = $user["nama"];
$_SESSION["kelas"] = $user["kelas"];
$_SESSION["role"] = $userRole;

if ($userRole === "admin"){
    header("Location: ../admin/dashboard.php");
    exit;
}

header("Location: ../siswa/dashboard.php");
exit;
