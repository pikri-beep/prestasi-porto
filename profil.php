<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/database.php';

$isLoggedIn = isset($_SESSION['id_user']);
$userRole   = $_SESSION['role'] ?? $_SESSION['roles'] ?? 'user';
$userName   = $_SESSION['nama'] ?? '';

$nisn = trim($_GET['nisn'] ?? '');
$id = trim($_GET['id'] ?? '');

$student = null;
if ($nisn !== '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE nisn = ? AND roles = 'user'");
    $stmt->execute([$nisn]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$student) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE nisn = ?");
        $stmt->execute([$nisn]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} elseif ($id !== '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$student && isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $pdo->prepare("SELECT * FROM users WHERE nama LIKE ? LIMIT 1");
    $stmt->execute(["%$search%"]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}

$prestasi = [];
$portofolio = [];
if ($student) {
    $stmtP = $pdo->prepare("SELECT * FROM prestasi WHERE id_user = ? AND status IN ('diterima', 'valid', 'validated') ORDER BY id_prestasi DESC");
    $stmtP->execute([$student['id_user']]);
    $prestasi = $stmtP->fetchAll(PDO::FETCH_ASSOC);

    $stmtPorto = $pdo->prepare("SELECT * FROM portofolio WHERE id_user = ? AND status IN ('diterima', 'valid', 'validated') ORDER BY id_portofolio DESC");
    $stmtPorto->execute([$student['id_user']]);
    $portofolio = $stmtPorto->fetchAll(PDO::FETCH_ASSOC);
}

function getInitialsAvatarSvg($name) {
    $initial = strtoupper(substr(trim($name ?: 'S'), 0, 1));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100"><rect width="100" height="100" fill="#0F172A"/><text x="50%" y="54%" font-family="system-ui, -apple-system, sans-serif" font-weight="900" font-size="44" fill="#F8FAFC" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text></svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

function formatTanggalIdPhp($rawDate) {
    $str = trim((string)$rawDate);
    if ($str === '') return '-';
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $str, $m)) {
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $mIdx = (int)$m[2];
        if (isset($bulan[$mIdx])) {
            return $m[3] . ' ' . $bulan[$mIdx] . ' ' . $m[1];
        }
    }
    return $str;
}

$defaultAvatar = getInitialsAvatarSvg($student['nama'] ?? 'S');
$fotoStudent = !empty($student['pas_foto']) ? 
    (str_starts_with($student['pas_foto'], 'http') ? $student['pas_foto'] : $student['pas_foto']) 
    : $defaultAvatar;

$featuredWorks = [];
if ($student) {
    foreach ($prestasi as $p) {
        $buktiP = $p['bukti_prestasi'] ?? '';
        if (!empty($buktiP) && !str_starts_with($buktiP, 'http') && !str_starts_with($buktiP, 'data:')) {
            $buktiP = str_starts_with($buktiP, 'uploads/') ? $buktiP : 'uploads/bukti_prestasi/' . $buktiP;
        }
        $featuredWorks[] = [
            'type' => 'Prestasi',
            'typeClass' => 'bg-slate-100 text-slate-800 border-slate-300',
            'title' => $p['prestasi'],
            'desc' => formatTanggalIdPhp($p['tanggal'] ?? ''),
            'status' => 'Valid',
            'bukti' => $buktiP,
            'tipe_bukti' => 'img'
        ];
    }
    foreach ($portofolio as $porto) {
        $buktiPo = $porto['bukti_portofolio'] ?? '';
        $tipePo = 'text';
        if (!empty($buktiPo)) {
            if (str_starts_with($buktiPo, 'http://') || str_starts_with($buktiPo, 'https://')) {
                $tipePo = 'link';
            } elseif (preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $buktiPo) || str_contains($buktiPo, 'uploads/portofolio')) {
                $tipePo = 'img';
                if (!str_starts_with($buktiPo, 'http') && !str_starts_with($buktiPo, 'data:')) {
                    $buktiPo = str_starts_with($buktiPo, 'uploads/') ? $buktiPo : 'uploads/portofolio/' . $buktiPo;
                }
            }
        }
        $featuredWorks[] = [
            'type' => 'Portofolio',
            'typeClass' => 'bg-slate-100 text-slate-800 border-slate-300',
            'title' => $porto['portofolio'],
            'desc' => $porto['deskripsi'] ?: 'Karya Portofolio Siswa',
            'status' => 'Valid',
            'bukti' => $buktiPo,
            'tipe_bukti' => $tipePo
        ];
    }
}

$activeTab = $_GET['tab'] ?? 'ringkasan';
if ($activeTab === 'readme') {
    $activeTab = 'ringkasan';
}
if (!in_array($activeTab, ['ringkasan', 'prestasi', 'portofolio'], true)) {
    $activeTab = 'ringkasan';
}
$fromContext = $_GET['from'] ?? '';
$isOwner = $student && $isLoggedIn && isset($_SESSION['id_user']) && (int)$_SESSION['id_user'] === (int)$student['id_user'];
$isAdminViewer = $isLoggedIn && (($_SESSION['role'] ?? '') === 'admin');
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $student ? htmlspecialchars($student['nama']) . ' - Profil Siswa' : 'Profil Siswa' ?> : PresPor</title>
    
    <meta name="description" content="Profil Resmi Siswa Terverifikasi Sistem PresPor">
    <meta name="theme-color" content="#0F172A">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="assets/css/custom.css?v=<?= filemtime(__DIR__ . '/assets/css/custom.css') ?>">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900 bg-slate-50" data-page="profil" data-backend="true">

<header class="sticky top-0 z-40 w-full bg-white border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            <div class="flex items-center gap-3">
                <a href="index.php" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 border-2 border-slate-950 flex items-center justify-center text-white font-black text-sm">
                        P
                    </div>
                    <div>
                        <span class="block text-base font-black text-slate-900 tracking-tight leading-none">PresPor</span>
                        <span class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mt-0.5">Direktori Siswa</span>
                    </div>
                </a>
            </div>

            <nav class="hidden md:flex items-center gap-1.5 text-xs font-bold">
                <a href="index.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
                    Beranda
                </a>
                <a href="prestasi.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
                    Prestasi
                </a>
                <a href="portofolio.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
                    Portofolio
                </a>
            </nav>

            <div class="flex items-center gap-2">
                <div class="hidden md:flex items-center gap-2">
                    <?php if ($isLoggedIn): ?>
                        <?php if ($isAdminViewer): ?>
                            <a href="admin/dashboard.php" class="btn-tactile btn-tactile-dark px-3.5 py-1.5 text-xs font-bold">
                                Dashboard Admin
                            </a>
                        <?php else: ?>
                            <a href="siswa/dashboard.php" class="btn-tactile btn-tactile-dark px-3.5 py-1.5 text-xs font-bold">
                                Dashboard Saya
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="auth/login.php" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs font-bold">
                            Masuk
                        </a>
                        <a href="auth/register.php" class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold">
                            Daftar
                        </a>
                    <?php endif; ?>
                </div>

                <button 
                    type="button" 
                    onclick="PresPorApp.toggleMobileMenu()" 
                    aria-label="Buka Menu Navigasi"
                    class="md:hidden p-2 rounded-xl text-slate-700 bg-slate-100 border-2 border-slate-200 hover:bg-slate-200 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu-drawer" class="hidden md:hidden border-t-2 border-slate-200 bg-white px-4 pt-3 pb-6 shadow-xl space-y-3">
        <div class="space-y-1 text-sm font-bold">
            <a href="index.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Beranda
            </a>
            <a href="prestasi.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Prestasi
            </a>
            <a href="portofolio.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Portofolio
            </a>
        </div>
        <div class="pt-2 border-t border-slate-100 space-y-2">
            <?php if ($isLoggedIn): ?>
                <?php if ($isAdminViewer): ?>
                    <a href="admin/dashboard.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                        Dashboard Admin
                    </a>
                <?php else: ?>
                    <a href="siswa/dashboard.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                        Dashboard Saya
                    </a>
                <?php endif; ?>
                <a href="auth/logout.php" class="btn-tactile btn-tactile-white block w-full py-2 text-center text-xs text-rose-600">
                    Keluar
                </a>
            <?php else: ?>
                <a href="auth/login.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                    Masuk ke Akun
                </a>
                <a href="auth/register.php" class="btn-tactile btn-tactile-white block w-full py-2.5 text-center text-xs">
                    Daftar Siswa Baru
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="flex-1 py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!$student): ?>
            <div class="max-w-md mx-auto text-center py-16 space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-600 mx-auto flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h2 class="text-xl font-black text-slate-900">Siswa Tidak Ditemukan</h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Tidak ditemukan data siswa dengan kata kunci "<span class="font-mono text-slate-800 font-bold"><?= htmlspecialchars($nisn ?: $search ?? '') ?></span>". Pastikan data siswa terdaftar resmi.
                </p>
                <div class="pt-2">
                    <a href="<?= $isAdminViewer ? 'admin/dashboard.php' : 'index.php' ?>" class="btn-tactile btn-tactile-dark px-6 py-2.5 text-xs font-bold inline-block">
                        <?= $isAdminViewer ? 'Kembali ke Dashboard Admin' : 'Kembali ke Beranda' ?>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-start">
                
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 md:p-0 md:bg-transparent md:border-0 shadow-xs md:shadow-none space-y-4">
                        
                        <div class="flex flex-row md:flex-col items-center md:items-start gap-4">
                            <div class="relative shrink-0 w-20 h-20 sm:w-24 sm:h-24 md:w-52 md:h-52">
                                <img 
                                    src="<?= htmlspecialchars($fotoStudent) ?>" 
                                    alt="<?= htmlspecialchars($student['nama']) ?>" 
                                    width="208"
                                    height="208"
                                    onerror="this.src='<?= $defaultAvatar ?>'"
                                    class="w-full h-full rounded-2xl object-cover border-2 md:border-4 border-slate-300 shadow-xs"
                                >
                            </div>

                            <div class="min-w-0 flex-1 space-y-1">
                                <h1 class="text-lg sm:text-xl md:text-2xl font-black text-slate-900 tracking-tight truncate"><?= htmlspecialchars($student['nama']) ?></h1>
                                <div class="text-xs sm:text-sm font-mono text-slate-600 font-semibold truncate">Kelas <?= htmlspecialchars($student['kelas']) ?></div>
                                <div class="md:hidden pt-1">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-800 border border-slate-200"><?= count($prestasi) ?> Prestasi &bull; <?= count($portofolio) ?> Karya</span>
                                </div>
                            </div>
                        </div>

                        <?php
                        $backHref = 'prestasi.php';
                        $backLabel = 'Kembali ke Direktori';
                        if ($fromContext === 'portofolio') {
                            $backHref = 'portofolio.php';
                            $backLabel = 'Kembali ke Portofolio';
                        } elseif ($fromContext === 'home') {
                            $backHref = 'index.php';
                            $backLabel = 'Kembali ke Beranda';
                        } elseif ($fromContext === 'prestasi') {
                            $backHref = 'prestasi.php';
                            $backLabel = 'Kembali ke Prestasi';
                        }
                        ?>
                        <?php if ($isOwner): ?>
                            <a href="siswa/dashboard.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs font-bold min-touch-target">
                                Buka Dashboard Saya
                            </a>
                        <?php elseif ($isAdminViewer): ?>
                            <div class="space-y-2">
                                <?php if ($fromContext === 'admin_detail'): ?>
                                    <a href="admin/detail_siswa.php?id=<?= (int)$student['id_user'] ?>" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs font-bold min-touch-target">
                                        Kembali ke Detail Siswa
                                    </a>
                                    <a href="admin/dashboard.php?tab=siswa" class="btn-tactile btn-tactile-white block w-full py-2 text-center text-xs font-bold text-slate-700">
                                        Kembali ke Dashboard Admin
                                    </a>
                                <?php else: ?>
                                    <a href="admin/dashboard.php?tab=siswa" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs font-bold min-touch-target">
                                        Kembali ke Dashboard Admin
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <a href="<?= htmlspecialchars($backHref) ?>" class="btn-tactile btn-tactile-white block w-full py-2.5 text-center text-xs font-bold text-slate-700 min-touch-target">
                                <?= htmlspecialchars($backLabel) ?>
                            </a>
                        <?php endif; ?>

                        <div class="space-y-2.5 text-xs text-slate-700 font-medium pt-3 border-t border-slate-200">
                            <div class="hidden md:flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                <span><?= count($prestasi) ?> Prestasi &bull; <?= count($portofolio) ?> Karya</span>
                            </div>
                            <div class="flex items-center gap-2 font-mono">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                                <span class="truncate">NISN: <strong class="text-slate-900"><?= htmlspecialchars($student['nisn']) ?></strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                <span class="truncate"><?= htmlspecialchars($student['kelas']) ?></span>
                            </div>
                            <?php if (!empty($student['gmail'])): ?>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                <span class="truncate break-all font-mono text-[11px]"><?= htmlspecialchars($student['gmail']) ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($student['alamat']) && ($isOwner || $isAdminViewer)): ?>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span class="truncate"><?= htmlspecialchars($student['alamat']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-8 lg:col-span-9">
                    <div class="rounded-2xl border-2 border-slate-300 bg-white shadow-xs overflow-hidden">
                        
                        <div class="bg-slate-100 px-3 sm:px-4 py-2 border-b-2 border-slate-300 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5 min-w-0">
                                <button 
                                    type="button" 
                                    id="btn-tab-ringkasan"
                                    onclick="switchProfileTab('ringkasan')" 
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 <?= $activeTab === 'ringkasan' ? 'bg-slate-900 text-white shadow-xs' : 'font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' ?> shrink-0 whitespace-nowrap min-touch-target"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    <span>Ringkasan</span>
                                </button>

                                <button 
                                    type="button" 
                                    id="btn-tab-prestasi"
                                    onclick="switchProfileTab('prestasi')" 
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 <?= $activeTab === 'prestasi' ? 'bg-slate-900 text-white shadow-xs' : 'font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' ?> shrink-0 whitespace-nowrap min-touch-target"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Prestasi (<?= count($prestasi) ?>)</span>
                                </button>

                                <button 
                                    type="button" 
                                    id="btn-tab-portofolio"
                                    onclick="switchProfileTab('portofolio')" 
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 <?= $activeTab === 'portofolio' ? 'bg-slate-900 text-white shadow-xs' : 'font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' ?> shrink-0 whitespace-nowrap min-touch-target"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    <span>Portofolio (<?= count($portofolio) ?>)</span>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 sm:p-6 lg:p-8">
                            
                            <div id="tab-content-ringkasan" class="space-y-6 <?= $activeTab === 'ringkasan' ? '' : 'hidden' ?>">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b-2 border-slate-200">
                                    <div>
                                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight"><?= htmlspecialchars($student['nama']) ?></h2>
                                        <p class="text-xs text-slate-600 font-mono mt-0.5">Kelas <?= htmlspecialchars($student['kelas']) ?> &bull; NISN <?= htmlspecialchars($student['nisn']) ?></p>
                                    </div>
                                </div>

                                <div class="space-y-5">
                                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Prestasi Terverifikasi</span>
                                            <span class="block text-xl font-black text-slate-900 font-mono mt-1"><?= count($prestasi) ?></span>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Karya Portofolio</span>
                                            <span class="block text-xl font-black text-slate-900 font-mono mt-1"><?= count($portofolio) ?></span>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Total Catatan Publik</span>
                                            <span class="block text-xl font-black text-slate-900 font-mono mt-1"><?= count($featuredWorks) ?></span>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Kelas Terdaftar</span>
                                            <span class="block text-sm font-black text-slate-900 mt-2 truncate"><?= htmlspecialchars($student['kelas']) ?></span>
                                        </div>
                                    </div>

                                    <div class="bento-card space-y-4">
                                        <div class="bento-header">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-black text-slate-900">Sorotan Capaian</span>
                                            </div>
                                            <span class="text-[11px] font-mono text-slate-600 font-bold"><?= count($featuredWorks) ?> Catatan</span>
                                        </div>

                                        <div class="overflow-x-auto rounded-xl border border-slate-200">
                                            <table class="table-excel text-xs min-w-[520px]">
                                                <thead>
                                                    <tr>
                                                        <th>Prestasi / Proyek</th>
                                                        <th>Deskripsi / Tanggal</th>
                                                        <th>Status</th>
                                                        <th class="text-right w-28">Bukti</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (count($featuredWorks) === 0): ?>
                                                        <tr>
                                                            <td colspan="4" class="py-6 text-center text-xs text-slate-600">
                                                                Siswa ini belum memiliki catatan capaian resmi terdaftar.
                                                            </td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php foreach (array_slice($featuredWorks, 0, 8) as $item): ?>
                                                            <tr>
                                                                <td class="font-bold text-slate-900">
                                                                    <div class="flex items-center gap-1.5">
                                                                        <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold uppercase border <?= $item['typeClass'] ?>">
                                                                            <?= htmlspecialchars($item['type']) ?>
                                                                        </span>
                                                                        <span><?= htmlspecialchars($item['title']) ?></span>
                                                                    </div>
                                                                </td>
                                                                <td class="text-slate-600 font-mono text-[11px]"><?= htmlspecialchars($item['desc']) ?></td>
                                                                <td>
                                                                    <span class="font-mono text-[11px] text-emerald-700 font-bold">
                                                                        <?= htmlspecialchars($item['status']) ?>
                                                                    </span>
                                                                </td>
                                                                <td class="text-right whitespace-nowrap">
                                                                    <?php if (!empty($item['bukti'])): ?>
                                                                        <button 
                                                                            type="button" 
                                                                            onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($item['title'])) ?>', '<?= htmlspecialchars(addslashes($item['tipe_bukti'])) ?>', '<?= htmlspecialchars(addslashes($item['bukti'])) ?>')" 
                                                                            class="px-3 py-1.5 rounded-lg border-2 border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-bold transition"
                                                                        >
                                                                            Lihat Bukti
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <span class="text-[11px] text-slate-600 font-mono">-</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="tab-content-prestasi" class="space-y-4 <?= $activeTab === 'prestasi' ? '' : 'hidden' ?>">
                                <div class="flex items-center justify-between pb-2 border-b-2 border-slate-200">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 font-mono">Daftar Prestasi Siswa</h3>
                                    <span class="text-[11px] text-slate-600 font-mono font-bold">Total: <?= count($prestasi) ?></span>
                                </div>

                                <div class="space-y-2.5">
                                    <?php if (count($prestasi) === 0): ?>
                                        <div class="py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-2">
                                            <h4 class="text-xs font-black text-slate-800">Belum Ada Prestasi Terdaftar</h4>
                                            <p class="text-[11px] text-slate-600 max-w-xs mx-auto">Siswa ini belum memiliki catatan kejuaraan resmi.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($prestasi as $item): 
                                            $buktiP = $item['bukti_prestasi'] ?? '';
                                            if (!empty($buktiP) && !str_starts_with($buktiP, 'http') && !str_starts_with($buktiP, 'data:')) {
                                                $buktiP = str_starts_with($buktiP, 'uploads/') ? $buktiP : 'uploads/bukti_prestasi/' . $buktiP;
                                            }
                                        ?>
                                            <div class="p-3.5 sm:p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
                                                <div class="space-y-1 min-w-0 flex-1">
                                                    <div class="text-[10px] text-slate-600 font-mono font-bold">
                                                        <?= htmlspecialchars(formatTanggalIdPhp($item['tanggal'] ?? '')) ?>
                                                    </div>
                                                    <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-snug truncate" title="<?= htmlspecialchars($item['prestasi']) ?>">
                                                        <?= htmlspecialchars($item['prestasi']) ?>
                                                    </h4>
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0 self-start sm:self-center">
                                                    <?php if (!empty($buktiP)): ?>
                                                        <button 
                                                            type="button" 
                                                            onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($item['prestasi'])) ?>', 'img', '<?= htmlspecialchars(addslashes($buktiP)) ?>')" 
                                                            class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold"
                                                        >
                                                            Bukti Piagam
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div id="tab-content-portofolio" class="space-y-4 <?= $activeTab === 'portofolio' ? '' : 'hidden' ?>">
                                <div class="flex items-center justify-between pb-2 border-b-2 border-slate-200">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 font-mono">Galeri Karya Siswa</h3>
                                    <span class="text-[11px] text-slate-600 font-mono font-bold">Total: <?= count($portofolio) ?></span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <?php if (count($portofolio) === 0): ?>
                                        <div class="col-span-full py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-2">
                                            <h4 class="text-xs font-black text-slate-800">Belum Ada Karya Portofolio</h4>
                                            <p class="text-[11px] text-slate-600 max-w-xs mx-auto">Siswa ini belum mempublikasikan karya nyata pada galeri portofolio.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($portofolio as $porto): 
                                            $buktiVal = $porto['bukti_portofolio'] ?? '';
                                            $isHttp = str_starts_with($buktiVal, "http://") || str_starts_with($buktiVal, "https://");
                                            $isImg = preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $buktiVal) || str_contains($buktiVal, "uploads/portofolio");
                                            $imgSrc = str_starts_with($buktiVal, "uploads/") ? $buktiVal : $buktiVal;
                                        ?>
                                            <div class="p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 transition flex flex-col justify-between gap-3 shadow-xs">
                                                <div class="space-y-1">
                                                    <h4 class="text-xs font-black text-slate-900 leading-snug">
                                                        <?= htmlspecialchars($porto["portofolio"]) ?>
                                                    </h4>
                                                    <?php if (!empty($porto["deskripsi"])): ?>
                                                        <p class="text-[11px] text-slate-600 line-clamp-2">
                                                            <?= htmlspecialchars($porto["deskripsi"]) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                                                    <?php if (!empty($buktiVal)): ?>
                                                        <?php if ($isHttp): ?>
                                                            <a href="<?= htmlspecialchars($buktiVal) ?>" target="_blank" rel="noopener noreferrer" class="btn-tactile btn-tactile-white flex-1 py-1.5 text-center text-xs font-bold block truncate" title="<?= htmlspecialchars($buktiVal) ?>">
                                                                Buka Tautan
                                                            </a>
                                                        <?php elseif ($isImg): ?>
                                                            <button type="button" onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($porto['portofolio'])) ?>', 'img', '<?= htmlspecialchars(addslashes($imgSrc)) ?>')" class="btn-tactile btn-tactile-white flex-1 py-1.5 text-center text-xs font-bold flex items-center justify-center gap-1.5">
                                                                <span>Lihat Gambar</span>
                                                            </button>
                                                        <?php else: ?>
                                                            <button type="button" onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($porto['portofolio'])) ?>', 'text', '<?= htmlspecialchars(addslashes($buktiVal)) ?>')" class="btn-tactile btn-tactile-white flex-1 py-1.5 text-center text-xs font-bold block truncate">
                                                                Baca Laporan
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>
</main>

<div id="modal-evidence" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 hidden" role="dialog" aria-modal="true">
    <div class="relative w-full max-w-2xl bg-white rounded-2xl border-2 border-slate-300 shadow-2xl overflow-hidden">
        <div class="p-4 sm:p-5 bg-slate-900 text-white flex items-center justify-between border-b-2 border-slate-950">
            <h3 id="modal-evidence-title" class="text-sm sm:text-base font-black truncate max-w-[80%]">Pratinjau Berkas Bukti</h3>
            <button 
                type="button" 
                onclick="PresPorApp.closeEvidenceModal()" 
                class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition"
                title="Tutup Modal"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="modal-evidence-body" class="p-6 max-h-[75vh] overflow-y-auto">
        </div>
        <div class="p-3 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button 
                type="button" 
                onclick="PresPorApp.closeEvidenceModal()" 
                class="btn-tactile btn-tactile-white px-4 py-1.5 text-xs font-bold text-slate-700"
            >
                Kembali
            </button>
        </div>
    </div>
</div>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-600">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<script>
function switchProfileTab(tab) {
    const target = tab === 'readme' ? 'ringkasan' : tab;
    const tabs = ['ringkasan', 'prestasi', 'portofolio'];
    tabs.forEach(t => {
        const btn = document.getElementById('btn-tab-' + t);
        const content = document.getElementById('tab-content-' + t);
        if (!btn || !content) return;
        if (t === target) {
            btn.className = 'px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-slate-900 text-white shadow-xs shrink-0 whitespace-nowrap min-touch-target';
            content.classList.remove('hidden');
        } else {
            btn.className = 'px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 shrink-0 whitespace-nowrap min-touch-target';
            content.classList.add('hidden');
        }
    });
}
</script>
<?php require_once __DIR__ . '/includes/ui_modals.php'; ?>
<script src="assets/js/app.js?v=<?= filemtime(__DIR__ . '/assets/js/app.js') ?>"></script>
</body>
</html>
