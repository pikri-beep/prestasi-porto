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
    $stmtPrestasi = $pdo->query("SELECT p.id_prestasi, p.id_user, u.nisn, u.nama, u.kelas, p.prestasi, p.tanggal, p.bukti_prestasi, 'validated' as status, 'Prestasi Siswa' as bidang_prestasi FROM prestasi p JOIN users u ON p.id_user = u.id_user WHERE p.status IN ('diterima', 'valid') ORDER BY p.tanggal DESC");
    $prestasi = $stmtPrestasi->fetchAll(PDO::FETCH_ASSOC);

    // Ambil portofolio terverifikasi
    $stmtPorto = $pdo->query("SELECT p.id_portofolio, p.id_user, u.nisn, u.nama, u.kelas, p.portofolio, p.bukti_portofolio, p.deskripsi, 'validated' as status, 'link' as tipe_bukti, 'Teknologi & Aplikasi' as kategori, u.pas_foto FROM portofolio p JOIN users u ON p.id_user = u.id_user WHERE p.status IN ('diterima', 'valid') ORDER BY p.id_portofolio DESC");
    $portofolio = $stmtPorto->fetchAll(PDO::FETCH_ASSOC);

    $session = null;
    if (isset($_SESSION['id_user'])) {
        $session = [
            'id_user' => $_SESSION['id_user'],
            'nama' => $_SESSION['nama'] ?? '',
            'nisn' => $_SESSION['nisn'] ?? '',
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
