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

$id_user = $_SESSION["id_user"];
$judul = trim($_POST["portofolio"] ?? "");
$tipe_bukti = $_POST["tipe_bukti"] ?? "link";
$deskripsi = trim($_POST["deskripsi"] ?? "");

if ($judul === "") {
    tampilkanPopup("error", "Gagal Menambahkan Portofolio", "Judul proyek atau artefak karya wajib diisi.", "../siswa/dashboard.php?tab=portofolio");
}

$stmt = $pdo->prepare("SELECT nisn, nama, kelas, pas_foto FROM users WHERE id_user = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    tampilkanPopup("error", "Gagal Menambahkan Portofolio", "Data siswa tidak ditemukan di sistem.", "../siswa/dashboard.php?tab=portofolio");
}

$bukti = "";

if ($tipe_bukti === "img") {
    if (!isset($_FILES["bukti_portofolio_file"]) || $_FILES["bukti_portofolio_file"]["error"] !== UPLOAD_ERR_OK) {
        tampilkanPopup("error", "Gagal Menambahkan Portofolio", "Berkas gambar bukti karya wajib diunggah.", "../siswa/dashboard.php?tab=portofolio");
    }

    $upload = presporUploadBukti($_FILES["bukti_portofolio_file"], [
        "targetDir" => __DIR__ . "/../uploads/portofolio/",
        "relativePrefix" => "uploads/portofolio/",
        "filePrefix" => "porto_",
        "maxBytes" => 5 * 1024 * 1024,
        "allowedMimes" => presporAllowedImageMimes(),
        "label" => "gambar bukti portofolio",
    ]);

    if (!$upload["ok"]) {
        tampilkanPopup("error", "Gagal Menambahkan Portofolio", $upload["message"], "../siswa/dashboard.php?tab=portofolio");
    }

    $bukti = $upload["path"];
} elseif ($tipe_bukti === "text") {
    $bukti = trim($_POST["bukti_portofolio_text"] ?? "");
    if ($bukti === "") {
        tampilkanPopup("error", "Gagal Menambahkan Portofolio", "Isi teks bukti atau ringkasan laporan wajib diisi.", "../siswa/dashboard.php?tab=portofolio");
    }
} else {
    // Default link / tautan
    $bukti = trim($_POST["bukti_portofolio_link"] ?? $_POST["bukti_portofolio"] ?? "");
    if ($bukti === "") {
        tampilkanPopup("error", "Gagal Menambahkan Portofolio", "Tautan URL bukti karya wajib diisi.", "../siswa/dashboard.php?tab=portofolio");
    }
}

$sql = "INSERT INTO portofolio
        (id_user, nisn, nama, kelas, pas_foto, portofolio, bukti_portofolio, status, deskripsi)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $id_user,
    $user["nisn"],
    $user["nama"],
    $user["kelas"],
    $user["pas_foto"],
    $judul,
    $bukti,
    $deskripsi
]);

tampilkanPopup("success", "Portofolio Berhasil Diajukan!", "Karya portofolio Anda telah tersimpan dan menunggu kurasi administrator.", "../siswa/dashboard.php?tab=portofolio");
