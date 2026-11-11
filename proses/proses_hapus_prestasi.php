<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";
require_once __DIR__ . "/../functions/feedback.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/dashboard.php?tab=prestasi");
    exit;
}

$id_prestasi = $_POST["id_prestasi"] ?? "";
$id_user = $_SESSION["id_user"];

if (!ctype_digit((string) $id_prestasi)) {
    tampilkanPopup("error", "Data Tidak Valid", "ID prestasi tidak valid.", "../siswa/dashboard.php?tab=prestasi");
}

$stmt = $pdo->prepare(
    "SELECT bukti_prestasi FROM prestasi WHERE id_prestasi = ? AND id_user = ?"
);
$stmt->execute([$id_prestasi, $id_user]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    tampilkanPopup("error", "Prestasi Tidak Ditemukan", "Data prestasi tidak ditemukan atau bukan milik akun Anda.", "../siswa/dashboard.php?tab=prestasi");
}

$stmt = $pdo->prepare("DELETE FROM prestasi WHERE id_prestasi = ? AND id_user = ?");
$stmt->execute([$id_prestasi, $id_user]);

if ($stmt->rowCount() > 0) {
    $folder = realpath(__DIR__ . "/../uploads/bukti_prestasi/");
    $file = realpath(__DIR__ . "/../" . $data["bukti_prestasi"]);

    if (
        $folder !== false &&
        $file !== false &&
        strpos($file, $folder . DIRECTORY_SEPARATOR) === 0 &&
        is_file($file)
    ) {
        @unlink($file);
    }
}

tampilkanPopup("success", "Prestasi Berhasil Dihapus", "Data capaian prestasi telah dihapus dari direktori Anda.", "../siswa/dashboard.php?tab=prestasi");
