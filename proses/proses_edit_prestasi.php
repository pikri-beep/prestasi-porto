<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";
require_once __DIR__ . "/../functions/feedback.php";
require_once __DIR__ . "/../functions/upload.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/dashboard.php?tab=prestasi");
    exit;
}

$id_prestasi = $_POST["id_prestasi"] ?? "";
$id_user = $_SESSION["id_user"];

$redirectUrl = "../siswa/edit_prestasi.php?id=" . urlencode($id_prestasi);

if (!ctype_digit((string) $id_prestasi)) {
    tampilkanPopup("error", "Data Tidak Valid", "ID prestasi tidak valid.", "../siswa/dashboard.php?tab=prestasi");
}

$nama_prestasi = trim($_POST["prestasi"] ?? "");
$tanggal = $_POST["tanggal"] ?? "";

if ($nama_prestasi === "" || $tanggal === "") {
    tampilkanPopup("error", "Validasi Gagal", "Nama prestasi dan tanggal wajib diisi.", $redirectUrl);
}

if (strlen($nama_prestasi) > 200) {
    tampilkanPopup("error", "Validasi Gagal", "Nama prestasi maksimal 200 karakter.", $redirectUrl);
}

$date = DateTime::createFromFormat("Y-m-d", $tanggal);
if (!$date || $date->format("Y-m-d") !== $tanggal) {
    tampilkanPopup("error", "Format Tanggal Salah", "Format tanggal harus berupa YYYY-MM-DD.", $redirectUrl);
}

$stmt = $pdo->prepare("SELECT * FROM prestasi WHERE id_prestasi = ? AND id_user = ?");
$stmt->execute([$id_prestasi, $id_user]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    tampilkanPopup("error", "Prestasi Tidak Ditemukan", "Data prestasi tidak ditemukan atau bukan milik akun Anda.", "../siswa/dashboard.php?tab=prestasi");
}

$bukti = $data["bukti_prestasi"];

if (
    isset($_FILES["bukti_prestasi"]) &&
    $_FILES["bukti_prestasi"]["error"] !== UPLOAD_ERR_NO_FILE
) {
    $upload = presporUploadBukti($_FILES["bukti_prestasi"], [
        "targetDir" => __DIR__ . "/../uploads/bukti_prestasi/",
        "relativePrefix" => "uploads/bukti_prestasi/",
        "filePrefix" => "prestasi_",
        "maxBytes" => 5 * 1024 * 1024,
        "allowedMimes" => presporAllowedDocMimes(),
        "label" => "berkas bukti prestasi",
    ]);

    if (!$upload["ok"]) {
        tampilkanPopup("error", $upload["title"], $upload["message"], $redirectUrl);
    }

    $bukti = $upload["path"];
}

try {
    $sql = "UPDATE prestasi
            SET prestasi = ?, tanggal = ?, bukti_prestasi = ?, status = 'pending'
            WHERE id_prestasi = ? AND id_user = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $nama_prestasi,
        $tanggal,
        $bukti,
        $id_prestasi,
        $id_user
    ]);
} catch (PDOException $e) {
    $sql = "UPDATE prestasi
            SET prestasi = ?, tanggal = ?, bukti_prestasi = ?
            WHERE id_prestasi = ? AND id_user = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $nama_prestasi,
        $tanggal,
        $bukti,
        $id_prestasi,
        $id_user
    ]);
}

tampilkanPopup("success", "Prestasi Berhasil Diperbarui!", "Perubahan data prestasi Anda telah disimpan dan menunggu kurasi administrator.", "../siswa/dashboard.php?tab=prestasi");
