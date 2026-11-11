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
    header("Location: ../siswa/dashboard.php?tab=portofolio");
    exit;
}

$id_portofolio = $_POST["id_portofolio"] ?? "";
$id_user = $_SESSION["id_user"];

$redirectUrl = "../siswa/edit_portofolio.php?id=" . urlencode($id_portofolio);

if (!ctype_digit((string) $id_portofolio)) {
    tampilkanPopup("error", "Data Tidak Valid", "ID portofolio tidak valid.", "../siswa/dashboard.php?tab=portofolio");
}

$portofolio = trim($_POST["portofolio"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");

if ($portofolio === "") {
    tampilkanPopup("error", "Validasi Gagal", "Judul atau nama portofolio wajib diisi.", $redirectUrl);
}

if ($deskripsi === "") {
    tampilkanPopup("error", "Validasi Gagal", "Deskripsi portofolio wajib diisi.", $redirectUrl);
}

$stmt = $pdo->prepare("SELECT * FROM portofolio WHERE id_portofolio = ? AND id_user = ?");
$stmt->execute([$id_portofolio, $id_user]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    tampilkanPopup("error", "Karya Tidak Ditemukan", "Data portofolio tidak ditemukan atau bukan milik akun Anda.", "../siswa/dashboard.php?tab=portofolio");
}

$bukti = $data["bukti_portofolio"];

// Periksa apakah ada pembaruan link atau text
if (!empty($_POST["bukti_portofolio_link"])) {
    $bukti = trim($_POST["bukti_portofolio_link"]);
} elseif (!empty($_POST["bukti_portofolio_text"])) {
    $bukti = trim($_POST["bukti_portofolio_text"]);
}

// Periksa apakah ada unggahan file baru
if (
    isset($_FILES["bukti_portofolio"]) &&
    $_FILES["bukti_portofolio"]["error"] !== UPLOAD_ERR_NO_FILE
) {
    $upload = presporUploadBukti($_FILES["bukti_portofolio"], [
        "targetDir" => __DIR__ . "/../uploads/portofolio/",
        "relativePrefix" => "uploads/portofolio/",
        "filePrefix" => "porto_",
        "maxBytes" => 5 * 1024 * 1024,
        "allowedMimes" => presporAllowedImageMimes(),
        "label" => "gambar bukti portofolio",
    ]);

    if (!$upload["ok"]) {
        tampilkanPopup("error", $upload["title"], $upload["message"], $redirectUrl);
    }

    $bukti = $upload["path"];
}

$sql = "UPDATE portofolio
        SET portofolio = ?, deskripsi = ?, bukti_portofolio = ?, status = 'pending'
        WHERE id_portofolio = ? AND id_user = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $portofolio,
    $deskripsi,
    $bukti,
    $id_portofolio,
    $id_user
]);

tampilkanPopup("success", "Portofolio Berhasil Diperbarui!", "Perubahan karya Anda telah disimpan dan menunggu kurasi ulang administrator.", "../siswa/dashboard.php?tab=portofolio");
