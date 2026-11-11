<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";
require_once __DIR__ . "/../functions/feedback.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/dashboard.php?tab=portofolio");
    exit;
}

$id_portofolio = $_POST["id_portofolio"] ?? "";
$id_user = $_SESSION["id_user"];

if (!ctype_digit((string) $id_portofolio)) {
    tampilkanPopup("error", "Data Tidak Valid", "ID portofolio tidak valid.", "../siswa/dashboard.php?tab=portofolio");
}

$stmt = $pdo->prepare("SELECT * FROM portofolio WHERE id_portofolio = ? AND id_user = ?");
$stmt->execute([$id_portofolio, $id_user]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    tampilkanPopup("error", "Karya Tidak Ditemukan", "Data portofolio tidak ditemukan atau bukan milik akun Anda.", "../siswa/dashboard.php?tab=portofolio");
}

$bukti = $data["bukti_portofolio"];
if (!empty($bukti) && str_starts_with($bukti, "uploads/portofolio/")) {
    $filePath = __DIR__ . "/../" . $bukti;
    if (file_exists($filePath)) {
        @unlink($filePath);
    }
}

$stmtDelete = $pdo->prepare("DELETE FROM portofolio WHERE id_portofolio = ? AND id_user = ?");
$stmtDelete->execute([$id_portofolio, $id_user]);

tampilkanPopup("success", "Portofolio Berhasil Dihapus", "Karya portofolio berhasil dihapus dari direktori Anda.", "../siswa/dashboard.php?tab=portofolio");
