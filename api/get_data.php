<?php
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

try {
    // Ambil users
    $stmtUsers = $pdo->query("SELECT id_user, nisn, nama, kelas, alamat, pas_foto, roles as role FROM users");
    $users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

    // Ambil prestasi terverifikasi
    $stmtPrestasi = $pdo->query("SELECT p.id_prestasi, p.id_user, COALESCE(u.nisn, p.nisn) as nisn, COALESCE(u.nama, p.nama) as nama, COALESCE(u.kelas, p.kelas) as kelas, COALESCE(u.pas_foto, p.pas_foto, '') as pas_foto, p.prestasi, p.tanggal, p.bukti_prestasi, 'validated' as status, 'Prestasi Siswa' as bidang_prestasi FROM prestasi p LEFT JOIN users u ON p.id_user = u.id_user WHERE p.status IN ('diterima', 'valid', 'validated') ORDER BY p.tanggal DESC");
    $prestasi = $stmtPrestasi->fetchAll(PDO::FETCH_ASSOC);

    // Ambil portofolio terverifikasi
    $stmtPorto = $pdo->query("SELECT p.id_portofolio, p.id_user, COALESCE(u.nisn, p.nisn) as nisn, COALESCE(u.nama, p.nama) as nama, COALESCE(u.kelas, p.kelas) as kelas, p.portofolio, p.bukti_portofolio, p.deskripsi, 'validated' as status, CASE WHEN p.bukti_portofolio LIKE 'http://%' OR p.bukti_portofolio LIKE 'https://%' THEN 'link' WHEN p.bukti_portofolio LIKE '%.jpg' OR p.bukti_portofolio LIKE '%.jpeg' OR p.bukti_portofolio LIKE '%.png' OR p.bukti_portofolio LIKE '%.webp' OR p.bukti_portofolio LIKE 'uploads/portofolio/%' THEN 'img' ELSE 'text' END as tipe_bukti, 'Teknologi & Aplikasi' as kategori, COALESCE(u.pas_foto, p.pas_foto, '') as pas_foto FROM portofolio p LEFT JOIN users u ON p.id_user = u.id_user WHERE p.status IN ('diterima', 'valid', 'validated') ORDER BY p.id_portofolio DESC");
    $portofolio = $stmtPorto->fetchAll(PDO::FETCH_ASSOC);

    $session = null;
    if (isset($_SESSION['id_user'])) {
        $session = [
            'id_user' => $_SESSION['id_user'],
            'nama' => $_SESSION['nama'] ?? '',
            'nisn' => $_SESSION['nisn'] ?? '',
            'pas_foto' => $_SESSION['pas_foto'] ?? '',
            'role' => $_SESSION['role'] ?? $_SESSION['roles'] ?? 'user'
        ];
    }

    echo json_encode([
        'success' => true,
        'users' => $users,
        'prestasi' => $prestasi,
        'portofolio' => $portofolio,
        'articles' => [],
        'session' => $session
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'users' => [],
        'prestasi' => [],
        'portofolio' => [],
        'articles' => [],
        'session' => null
    ]);
}
