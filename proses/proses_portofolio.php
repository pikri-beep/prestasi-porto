<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/dashboard.php?tab=portofolio");
    exit;
}

$id_user = $_SESSION["id_user"];

$judul = trim($_POST["portofolio"] ?? "");
$bukti = trim($_POST["bukti_portofolio"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");

if ($judul === "") {
    die("Judul portofolio wajib diisi.");
}

$stmt = $pdo->prepare("SELECT nisn, nama, kelas, pas_foto FROM users WHERE id_user = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Data siswa tidak ditemukan.");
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

header("Location: ../siswa/dashboard.php?tab=portofolio");
exit;
