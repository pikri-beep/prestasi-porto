<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";
require_once __DIR__ . "/../functions/feedback.php";
require_once __DIR__ . "/../functions/upload.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/dashboard.php?tab=prestasi");
    exit;
}

$id_user = $_SESSION["id_user"];

$prestasi = trim($_POST["prestasi"] ?? "");
$tanggal = $_POST["tanggal"] ?? "";

if ($prestasi === "" || $tanggal === "") {
    tampilkanPopup("error", "Gagal Mengajukan Prestasi", "Nama prestasi dan tanggal pelaksanaan wajib diisi lengkap.", "../siswa/dashboard.php?tab=prestasi");
}

if (strlen($prestasi) > 200) {
    tampilkanPopup("error", "Gagal Mengajukan Prestasi", "Nama prestasi maksimal 200 karakter.", "../siswa/dashboard.php?tab=prestasi");
}

$date = DateTime::createFromFormat("Y-m-d", $tanggal);

if (!$date || $date->format("Y-m-d") !== $tanggal) {
    tampilkanPopup("error", "Gagal Mengajukan Prestasi", "Format tanggal prestasi tidak valid.", "../siswa/dashboard.php?tab=prestasi");
}

if (
    !isset($_FILES["bukti_prestasi"]) ||
    $_FILES["bukti_prestasi"]["error"] !== UPLOAD_ERR_OK
) {
    tampilkanPopup("error", "Gagal Mengajukan Prestasi", "Dokumen bukti prestasi wajib diunggah.", "../siswa/dashboard.php?tab=prestasi");
}

$stmt = $pdo->prepare(
    "SELECT nisn, nama, kelas, pas_foto FROM users WHERE id_user = ?"
);
$stmt->execute([$id_user]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    tampilkanPopup("error", "Gagal Mengajukan Prestasi", "Data akun siswa tidak ditemukan di sistem.", "../siswa/dashboard.php?tab=prestasi");
}

$upload = presporUploadBukti($_FILES["bukti_prestasi"], [
    "targetDir" => __DIR__ . "/../uploads/bukti_prestasi/",
    "relativePrefix" => "uploads/bukti_prestasi/",
    "filePrefix" => "prestasi_",
    "maxBytes" => 5 * 1024 * 1024,
    "allowedMimes" => presporAllowedDocMimes(),
    "label" => "berkas bukti prestasi",
]);

if (!$upload["ok"]) {
    tampilkanPopup("error", "Gagal Mengajukan Prestasi", $upload["message"], "../siswa/dashboard.php?tab=prestasi");
}

$bukti_prestasi = $upload["path"];

$sql = "INSERT INTO prestasi
        (id_user, nisn, nama, kelas, pas_foto, prestasi, bukti_prestasi, tanggal, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $id_user,
    $user["nisn"],
    $user["nama"],
    $user["kelas"],
    $user["pas_foto"],
    $prestasi,
    $bukti_prestasi,
    $tanggal
]);

tampilkanPopup("success", "Prestasi Berhasil Diajukan!", "Capaian prestasi Anda telah terkirim dan tersimpan di database untuk menunggu kurasi administrator.", "../siswa/dashboard.php?tab=prestasi");
