<?php
require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$id_user = $_SESSION["id_user"];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Data siswa tidak ditemukan.");
}

$stmt_prestasi = $pdo->prepare("SELECT * FROM prestasi WHERE id_user = ? ORDER BY tanggal DESC");
$stmt_prestasi->execute([$id_user]);
$data_prestasi = $stmt_prestasi->fetchAll(PDO::FETCH_ASSOC);

$stmt_portofolio = $pdo->prepare("SELECT * FROM portofolio WHERE id_user = ? ORDER BY id_portofolio DESC");
$stmt_portofolio->execute([$id_user]);
$data_portofolio = $stmt_portofolio->fetchAll(PDO::FETCH_ASSOC);

$total_prestasi = count($data_prestasi);
$total_portofolio = count($data_portofolio);
$total_valid = 0;
$total_pending = 0;
$total_ditolak = 0;
foreach ($data_prestasi as $p) {
    $st = $p['status'] ?? 'pending';
    if ($st === 'diterima' || $st === 'valid' || $st === 'validated') {
        $total_valid++;
    } elseif ($st === 'ditolak') {
        $total_ditolak++;
    } else {
        $total_pending++;
    }
}
$porto_valid = 0;
$porto_pending = 0;
$porto_ditolak = 0;
foreach ($data_portofolio as $porto) {
    $stPo = $porto['status'] ?? 'pending';
    if ($stPo === 'diterima' || $stPo === 'valid' || $stPo === 'validated') {
        $porto_valid++;
    } elseif ($stPo === 'ditolak') {
        $porto_ditolak++;
    } else {
        $porto_pending++;
    }
}

$activeTab = $_GET['tab'] ?? 'ringkasan';
if ($activeTab === 'readme') {
    $activeTab = 'ringkasan';
}
if (!in_array($activeTab, ['ringkasan', 'prestasi', 'portofolio'], true)) {
    $activeTab = 'ringkasan';
}

$featuredWorks = [];
foreach ($data_prestasi as $p) {
    $st = $p['status'] ?? 'pending';
    $isValid = ($st === 'diterima' || $st === 'valid' || $st === 'validated');
    $isDitolak = ($st === 'ditolak');
    $buktiP = $p['bukti_prestasi'] ?? '';
    if (!empty($buktiP) && !str_starts_with($buktiP, 'http') && !str_starts_with($buktiP, 'data:')) {
        $buktiP = str_starts_with($buktiP, 'uploads/') ? '../' . $buktiP : '../uploads/bukti_prestasi/' . $buktiP;
    }
    $featuredWorks[] = [
        'type' => 'Prestasi',
        'typeClass' => 'bg-slate-100 text-slate-800 border-slate-300',
        'title' => $p['prestasi'],
        'desc' => 'Tanggal: ' . $p['tanggal'],
        'status' => $isValid ? 'Disetujui' : ($isDitolak ? 'Ditolak' : 'Menunggu'),
        'statusClass' => $isValid ? 'text-emerald-700' : ($isDitolak ? 'text-rose-700' : 'text-amber-700'),
        'bukti' => $buktiP,
        'tipe_bukti' => 'img'
    ];
}
foreach ($data_portofolio as $porto) {
    $st = $porto['status'] ?? 'pending';
    $isValid = ($st === 'diterima' || $st === 'valid' || $st === 'validated');
    $isDitolak = ($st === 'ditolak');
    $buktiPo = $porto['bukti_portofolio'] ?? '';
    $tipePo = 'text';
    if (!empty($buktiPo)) {
        if (str_starts_with($buktiPo, 'http://') || str_starts_with($buktiPo, 'https://')) {
            $tipePo = 'link';
        } elseif (preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $buktiPo) || str_contains($buktiPo, 'uploads/portofolio')) {
            $tipePo = 'img';
            if (!str_starts_with($buktiPo, 'http') && !str_starts_with($buktiPo, 'data:')) {
                $buktiPo = str_starts_with($buktiPo, 'uploads/') ? '../' . $buktiPo : '../uploads/portofolio/' . $buktiPo;
            }
        }
    }
    $featuredWorks[] = [
        'type' => 'Portofolio',
        'typeClass' => 'bg-slate-100 text-slate-800 border-slate-300',
        'title' => $porto['portofolio'],
        'desc' => $porto['deskripsi'] ?: 'Artefak Portofolio Siswa',
        'status' => $isValid ? 'Disetujui' : ($isDitolak ? 'Ditolak' : 'Menunggu'),
        'statusClass' => $isValid ? 'text-emerald-700' : ($isDitolak ? 'text-rose-700' : 'text-amber-700'),
        'bukti' => $buktiPo,
        'tipe_bukti' => $tipePo
    ];
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa : PresPor</title>
    
    <!-- Meta Identity -->
    <meta name="description" content="Portal Direktori Resmi Prestasi dan Portofolio Siswa Terverifikasi">
    <meta name="theme-color" content="#1E3A8A">
    
    <!-- Google Fonts: Plus Jakarta Sans (Primary) & JetBrains Mono (Codes / NISN) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        corporate: {
                            50: '#F8FAFC',
                            100: '#F1F5F9',
                            200: '#E2E8F0',
                            300: '#CBD5E1',
                            400: '#94A3B8',
                            500: '#64748B',
                            600: '#475569',
                            700: '#334155',
                            800: '#1E293B',
                            900: '#0F172A',
                        },
                        navy: {
                            800: '#1E3A8A',
                            900: '#172554',
                            primary: '#1E3A8A',
                            accent: '#1D4ED8',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Corporate Stylesheet -->
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<?php
function getInitialsAvatarSvg($name) {
    $initial = strtoupper(substr(trim($name ?: 'S'), 0, 1));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100"><rect width="100" height="100" fill="#0F172A"/><text x="50%" y="54%" font-family="system-ui, -apple-system, sans-serif" font-weight="900" font-size="44" fill="#F8FAFC" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text></svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

$defaultAvatar = getInitialsAvatarSvg($user['nama'] ?? 'S');
$fotoNavbar = !empty($user['pas_foto']) ? 
    (str_starts_with($user['pas_foto'], 'http') ? $user['pas_foto'] : '../' . $user['pas_foto']) 
    : $defaultAvatar;
?>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" 
      data-page="dashboard" 
      data-backend="true"
      data-user-nisn="<?= htmlspecialchars($user['nisn']) ?>"
      data-user-nama="<?= htmlspecialchars($user['nama']) ?>"
      data-user-kelas="<?= htmlspecialchars($user['kelas']) ?>"
      data-user-gmail="<?= htmlspecialchars($user['gmail']) ?>"
      data-user-alamat="<?= htmlspecialchars($user['alamat']) ?>"
      data-user-foto="<?= htmlspecialchars($fotoNavbar) ?>">

<header class="sticky top-0 z-40 w-full bg-white border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            
            <!-- Left: Brand Logo & Title -->
            <div class="flex items-center gap-3">
                <a href="../index.php" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 border-2 border-slate-950 flex items-center justify-center text-white font-black text-sm">
                        P
                    </div>
                    <div>
                        <span class="block text-base font-black text-slate-900 tracking-tight leading-none">PresPor</span>
                        <span class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mt-0.5">Direktori Siswa</span>
                    </div>
                </a>
            </div>

            <!-- Center: Simple Navigation Links -->
            <nav class="hidden md:flex items-center gap-1.5 text-xs font-bold">
                <a href="../index.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
                    Home
                </a>
                <a href="../prestasi.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
                    Prestasi
                </a>
                <a href="../portofolio.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
                    Portfolio
                </a>
                
                <span id="nav-role-links" class="flex items-center gap-1"></span>
            </nav>

            <!-- Right: Auth Button -->
            <div class="flex items-center gap-3">
                <div id="nav-auth-container" class="hidden md:flex items-center gap-2">
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 border-2 border-slate-200">
                        <img 
                            src="<?= htmlspecialchars($fotoNavbar) ?>" 
                            alt="<?= htmlspecialchars($user['nama']) ?>" 
                            width="28"
                            height="28"
                            onerror="this.src='<?= $defaultAvatar ?>'" 
                            class="w-7 h-7 rounded-lg object-cover border border-slate-300"
                        >
                        <div class="text-left text-xs pr-1">
                            <div class="font-extrabold text-slate-900 leading-tight"><?= htmlspecialchars($user['nama']) ?></div>
                            <div class="text-[10px] text-slate-600 font-mono">NISN: <?= htmlspecialchars($user['nisn']) ?></div>
                        </div>
                    </div>
                    <a href="../auth/logout.php" class="inline-flex items-center justify-center w-10 h-10 text-slate-600 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition shrink-0" title="Keluar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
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

    <!-- Mobile Drawer Menu -->
    <div id="mobile-menu-drawer" class="hidden md:hidden border-t-2 border-slate-200 bg-white px-4 pt-3 pb-6 shadow-xl space-y-3">
        <div class="space-y-1 text-sm font-bold">
            <a href="../index.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Home
            </a>
            <a href="../prestasi.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Prestasi
            </a>
            <a href="../portofolio.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Portfolio
            </a>
            <div id="mobile-role-links"></div>
        </div>

        <div class="pt-2 border-t border-slate-100" id="mobile-auth-container">
            <a href="../auth/logout.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs font-bold">
                Keluar (<?= htmlspecialchars($user['nama']) ?>)
            </a>
        </div>
    </div>
</header>

<main class="flex-1 py-6 sm:py-8" data-page="dashboard">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        
        <!-- Student Dashboard Layout -->
        <section class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-start">
            
            <!-- Left Sidebar Column: Student Identity Profile Card (Seragam dengan profil.php) -->
            <div class="md:col-span-4 lg:col-span-3">
                <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 md:p-0 md:bg-transparent md:border-0 shadow-xs md:shadow-none space-y-4">
                    
                    <!-- Avatar & Primary Info -->
                    <div class="flex flex-row md:flex-col items-center md:items-start gap-4">
                        <div class="relative shrink-0 w-20 h-20 sm:w-24 sm:h-24 md:w-52 md:h-52">
                            <img 
                                id="student-card-avatar"
                                src="<?= !empty($user['pas_foto']) ? '../' . htmlspecialchars($user['pas_foto']) : $defaultAvatar ?>" 
                                alt="Foto Profil Siswa" 
                                width="208"
                                height="208"
                                onerror="this.src='<?= $defaultAvatar ?>'"
                                class="w-full h-full rounded-2xl object-cover border-2 md:border-4 border-slate-300 shadow-xs"
                            >
                        </div>

                        <div class="min-w-0 flex-1 space-y-1">
                            <h1 class="text-lg sm:text-xl md:text-2xl font-black text-slate-900 tracking-tight truncate" id="student-card-name"><?= htmlspecialchars($user['nama']) ?></h1>
                            <div class="text-xs sm:text-sm font-mono text-slate-600 font-bold truncate" id="student-card-handle"><?= htmlspecialchars($user['gmail']) ?></div>
                            <div class="md:hidden pt-1">
                                <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-800 border border-slate-200" id="student-card-stats-mobile"><?= $total_prestasi ?> Prestasi &bull; <?= $total_portofolio ?> Karya</span>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Button (Hanya Profil Siswa Nyata) -->
                    <button 
                        type="button" 
                        onclick="openEditProfileModal()" 
                        class="btn-tactile btn-tactile-white w-full py-2.5 text-xs font-bold min-touch-target"
                    >
                        Edit Profil Siswa
                    </button>

                    <!-- Metadata List -->
                    <div class="space-y-2.5 text-xs text-slate-700 font-medium pt-3 border-t border-slate-200">
                        <div class="hidden md:flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            <span id="student-card-stats"><?= $total_prestasi ?> Prestasi &bull; <?= $total_portofolio ?> Karya</span>
                        </div>
                        <div class="flex items-center gap-2 font-mono">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                            <span class="truncate">NISN: <strong class="text-slate-900" id="student-card-nisn"><?= htmlspecialchars($user['nisn']) ?></strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span id="student-card-kelas" class="truncate"><?= htmlspecialchars($user['kelas']) ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            <span id="student-card-gmail" class="truncate break-all"><?= htmlspecialchars($user['gmail']) ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span id="student-card-alamat" class="truncate"><?= htmlspecialchars($user['alamat']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Main Column: Unified Workspace Window with Header Tabs -->
            <div class="md:col-span-8 lg:col-span-9">
                <div class="rounded-2xl border-2 border-slate-300 bg-white shadow-xs overflow-hidden">
                    
                    <!-- Header Bar: Integrated Workspace Tabs -->
                    <div class="bg-slate-100 px-3 sm:px-4 py-2 border-b-2 border-slate-300 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5 min-w-0">
                            <!-- Tab 1: Ringkasan -->
                            <button 
                                type="button" 
                                id="btn-tab-ringkasan"
                                onclick="PresPorApp.switchDashboardTab('ringkasan')" 
                                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 <?= $activeTab === 'ringkasan' ? 'bg-slate-900 text-white shadow-xs' : 'font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' ?> shrink-0 whitespace-nowrap min-touch-target"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                <span>Ringkasan</span>
                            </button>

                            <!-- Tab 2: Pengajuan & Riwayat Prestasi -->
                            <button 
                                type="button" 
                                id="btn-tab-prestasi"
                                onclick="PresPorApp.switchDashboardTab('prestasi')" 
                                class="px-3.5 py-2 rounded-xl text-xs transition flex items-center gap-1.5 <?= $activeTab === 'prestasi' ? 'font-bold bg-blue-900 text-white shadow-xs' : 'font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' ?> shrink-0 whitespace-nowrap min-touch-target"
                            >
                                <svg class="w-4 h-4 shrink-0 <?= $activeTab === 'prestasi' ? 'text-white' : 'text-slate-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Pengajuan &amp; Riwayat Prestasi</span>
                            </button>

                            <!-- Tab 3: Kelola Portofolio Mandiri -->
                            <button 
                                type="button" 
                                id="btn-tab-portofolio"
                                onclick="PresPorApp.switchDashboardTab('portofolio')" 
                                class="px-3.5 py-2 rounded-xl text-xs transition flex items-center gap-1.5 <?= $activeTab === 'portofolio' ? 'font-bold bg-blue-900 text-white shadow-xs' : 'font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' ?> shrink-0 whitespace-nowrap min-touch-target"
                            >
                                <svg class="w-4 h-4 shrink-0 <?= $activeTab === 'portofolio' ? 'text-white' : 'text-slate-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <span>Kelola Portofolio Mandiri</span>
                            </button>
                        </div>
                    </div>

                    <!-- Window Body: Dynamic Tab Panes -->
                    <div class="p-4 sm:p-6 lg:p-7">
                        
                        <!-- TAB 1: RINGKASAN (Simetris Identik profil.php, Berbasis MySQL Nyata) -->
                        <div id="tab-content-ringkasan" class="space-y-6 <?= $activeTab === 'ringkasan' ? '' : 'hidden' ?>">
                            
                            <!-- Top Bar: Clean Header -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b-2 border-slate-200">
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight" id="student-card-readme-heading"><?= htmlspecialchars($user['nama']) ?></h2>
                                    <p class="text-xs text-slate-600 font-mono mt-0.5">Kelas <?= htmlspecialchars($user['kelas']) ?> &bull; NISN <?= htmlspecialchars($user['nisn']) ?></p>
                                </div>
                                <a href="../profil.php?id=<?= (int)$user['id_user'] ?>" class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold self-start sm:self-auto">
                                    Pratinjau Profil Publik
                                </a>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-5">
                                <!-- Card Kiri: Statistik & Status Capaian -->
                                <div class="md:col-span-6 bento-card space-y-4">
                                    <div class="bento-header">
                                        <span class="text-xs font-black text-slate-900">Statistik &amp; Status Capaian</span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Total Prestasi</span>
                                            <span class="block text-xl font-black text-slate-900 font-mono mt-0.5"><?= $total_prestasi ?></span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Karya Portofolio</span>
                                            <span class="block text-xl font-black text-slate-900 font-mono mt-0.5"><?= $total_portofolio ?></span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Disetujui Kurator</span>
                                            <span class="block text-xl font-black text-emerald-700 font-mono mt-0.5"><?= $total_valid + $porto_valid ?></span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                            <span class="block text-[11px] font-bold text-slate-600">Menunggu / Ditolak</span>
                                            <span class="block text-xl font-black text-amber-700 font-mono mt-0.5"><?= $total_pending + $porto_pending ?> <span class="text-xs text-rose-700 font-bold">/ <?= $total_ditolak + $porto_ditolak ?></span></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Kanan: Aktivitas & Karya Terkini -->
                                <div class="md:col-span-6 bento-card space-y-3">
                                    <div class="bento-header">
                                        <span class="text-xs font-black text-slate-900">Aktivitas &amp; Karya Terkini</span>
                                    </div>
                                    <?php if (count($featuredWorks) === 0): ?>
                                        <p class="text-xs text-slate-600 leading-relaxed py-2">
                                            Belum ada catatan prestasi atau portofolio. Ajukan melalui tab Prestasi atau Portofolio.
                                        </p>
                                    <?php else: ?>
                                        <ul class="divide-y divide-slate-200 text-xs">
                                            <?php foreach (array_slice($featuredWorks, 0, 3) as $latest): ?>
                                                <li class="py-2 first:pt-0 last:pb-0 flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-slate-900 truncate"><?= htmlspecialchars($latest['title']) ?></p>
                                                        <p class="text-[11px] text-slate-600 font-mono truncate"><?= htmlspecialchars($latest['type']) ?> &bull; <?= htmlspecialchars($latest['desc']) ?></p>
                                                    </div>
                                                    <span class="text-[11px] font-bold <?= $latest['statusClass'] ?> shrink-0"><?= htmlspecialchars($latest['status']) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>

                                <!-- Card Bawah: Sorotan Capaian (Span 12) -->
                                <div class="md:col-span-12 bento-card space-y-4">
                                    <div class="bento-header">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-black text-slate-900">Sorotan Capaian</span>
                                        </div>
                                        <span class="text-[11px] font-mono text-slate-600 font-bold"><?= count($featuredWorks) ?> Catatan</span>
                                    </div>

                                    <!-- Table of Featured Works (Responsive Wrapper) -->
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
                                            <tbody id="student-featured-works-rows">
                                                <?php if (count($featuredWorks) === 0): ?>
                                                    <tr>
                                                        <td colspan="4" class="py-4 text-center text-xs text-slate-600">Belum ada data prestasi atau portofolio. Silakan ajukan melalui tab pengajuan prestasi.</td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach (array_slice($featuredWorks, 0, 5) as $item): ?>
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
                                                                <span class="font-mono text-[11px] <?= $item['statusClass'] ?> font-bold">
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

                                    <!-- Bottom Links: Clean School Directories -->
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
                                        <span class="text-slate-600 font-medium">Jelajahi karya &amp; prestasi seluruh siswa sekolah:</span>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <a href="../prestasi.php" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold">Direktori Prestasi</a>
                                            <a href="../portofolio.php" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold">Galeri Portofolio</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: PENGAJUAN & RIWAYAT PRESTASI (SIMPLE & FUNGSIONAL) -->
                        <div id="tab-content-prestasi" class="space-y-6 <?= $activeTab === 'prestasi' ? '' : 'hidden' ?>">
                            
                            <!-- Header & Summary Counter -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-slate-200">
                                <div>
                                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Pengajuan &amp; Riwayat Prestasi</h2>
                                    <p class="text-xs text-slate-600 mt-0.5">Pantau status kurasi capaian kompetensi dan ajukan sertifikat baru secara mandiri.</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openAddPrestasiModal()" 
                                        class="btn-tactile btn-tactile-dark px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5 min-touch-target"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>Ajukan Prestasi Baru</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Prestasi Summary Badges (KPI Row) -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="p-3.5 rounded-xl bg-slate-50 border-2 border-slate-200 flex items-center justify-between">
                                    <div>
                                        <span class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider">Total Diajukan</span>
                                        <span class="text-lg font-black text-slate-900" id="kpi-prestasi-total"><?= $total_prestasi ?></span>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs">
                                        #
                                    </div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-emerald-50/70 border-2 border-emerald-200 flex items-center justify-between">
                                    <div>
                                        <span class="block text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Tervalidasi Resmi</span>
                                        <span class="text-lg font-black text-emerald-900" id="kpi-prestasi-valid"><?= $total_valid ?></span>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg bg-emerald-200 text-emerald-900 flex items-center justify-center font-bold text-xs">
                                        ✓
                                    </div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-amber-50/70 border-2 border-amber-200 flex items-center justify-between">
                                    <div>
                                        <span class="block text-[10px] font-bold text-amber-800 uppercase tracking-wider">Menunggu Kurasi</span>
                                        <span class="text-lg font-black text-amber-900" id="kpi-prestasi-pending"><?= $total_pending ?></span>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg bg-amber-200 text-amber-900 flex items-center justify-center font-bold text-xs">
                                        ...
                                    </div>
                                </div>
                            </div>

                            <!-- List Riwayat Prestasi Siswa -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between pb-1">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 font-mono">Daftar Prestasi Terdaftar</h3>
                                    <span class="text-[11px] text-slate-600">Klik 'Bukti Piagam' untuk memeriksa dokumen</span>
                                </div>

                                <div class="space-y-2.5" id="student-prestasi-list">
                                    <?php if (count($data_prestasi) === 0): ?>
                                        <div class="py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-2">
                                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 mx-auto flex items-center justify-center font-bold text-xs">
                                                #
                                            </div>
                                            <h4 class="text-xs font-black text-slate-800">Belum Ada Pengajuan Prestasi</h4>
                                            <p class="text-[11px] text-slate-600 max-w-xs mx-auto">Klik tombol 'Ajukan Prestasi Baru' di atas untuk mendaftarkan sertifikat kejuaraan Anda.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($data_prestasi as $prestasi): 
                                            $ekstensi = strtolower(pathinfo($prestasi["bukti_prestasi"], PATHINFO_EXTENSION));
                                            $isImg = in_array($ekstensi, ["jpg", "jpeg", "png", "webp"]);
                                            $st = $prestasi["status"] ?? "pending";
                                        ?>
                                            <div class="p-3.5 sm:p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
                                                <div class="space-y-1 min-w-0 flex-1">
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-[10px] text-slate-600 font-mono font-bold">
                                                            <?= htmlspecialchars($prestasi["tanggal"]) ?>
                                                        </span>
                                                        <?php if ($st === 'ditolak'): ?>
                                                            <span class="text-[10px] font-bold text-rose-700 font-mono">(Ditolak Kurator)</span>
                                                        <?php elseif (!($st === 'diterima' || $st === 'valid' || $st === 'validated')): ?>
                                                            <span class="text-[10px] font-bold text-amber-700 font-mono">(Menunggu Kurasi)</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-snug truncate" title="<?= htmlspecialchars($prestasi["prestasi"]) ?>">
                                                        <?= htmlspecialchars($prestasi["prestasi"]) ?>
                                                    </h4>
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0 self-start sm:self-center flex-wrap">

                                                    <?php if ($isImg): ?>
                                                        <button 
                                                            type="button" 
                                                            onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($prestasi["prestasi"])) ?>', 'img', '../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>')" 
                                                            class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold min-touch-target"
                                                        >
                                                            Bukti Piagam
                                                        </button>
                                                    <?php else: ?>
                                                        <a 
                                                            href="../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>" 
                                                            target="_blank" 
                                                            class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold min-touch-target"
                                                        >
                                                            Lihat PDF
                                                        </a>
                                                    <?php endif; ?>

                                                    <a 
                                                        href="edit_prestasi.php?id=<?= $prestasi["id_prestasi"] ?>" 
                                                        class="btn-tactile btn-tactile-white px-2.5 py-1.5 text-xs font-bold text-slate-700 min-touch-target"
                                                    >
                                                        Edit
                                                    </a>

                                                    <form action="../proses/proses_hapus_prestasi.php" method="POST" data-ajax-form="true" data-confirm="Apakah Anda yakin ingin menghapus data prestasi ini?" data-confirm-title="Hapus Prestasi" data-confirm-label="Ya, Hapus" data-confirm-tone="danger" class="inline">
                                                        <input type="hidden" name="id_prestasi" value="<?= htmlspecialchars($prestasi["id_prestasi"]) ?>">
                                                        <button type="submit" class="btn-tactile btn-tactile-white text-rose-700 border-rose-200 hover:bg-rose-50 px-2.5 py-1.5 text-xs font-bold min-touch-target">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 3: KELOLA PORTOFOLIO MANDIRI (BERSIH & MODAL TAMBAH KARYA) -->
                        <div id="tab-content-portofolio" class="space-y-6 <?= $activeTab === 'portofolio' ? '' : 'hidden' ?>">
                            
                            <!-- Header & Add Button -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-slate-200">
                                <div>
                                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Kelola Portofolio Mandiri</h2>
                                    <p class="text-xs text-slate-600 mt-0.5">Daftarkan dan publikasikan karya nyata Anda ke galeri portofolio publik sekolah.</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openAddPortoModal()" 
                                        class="btn-tactile btn-tactile-dark px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5 min-touch-target"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>Tambah Karya Baru</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Portfolio Cards Grid -->
                            <div id="student-portofolio-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php if (count($data_portofolio) === 0): ?>
                                    <div class="col-span-full py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-2">
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 mx-auto flex items-center justify-center font-bold text-xs">
                                            +P
                                        </div>
                                        <h4 class="text-xs font-black text-slate-800">Belum Ada Karya Portofolio</h4>
                                        <p class="text-[11px] text-slate-600 max-w-xs mx-auto">Klik tombol 'Tambah Karya Baru' di atas untuk mempublikasikan proyek nyata Anda.</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($data_portofolio as $porto): 
                                        $st = $porto["status"] ?? "pending";
                                    ?>
                                        <div class="p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 transition flex flex-col justify-between gap-3 shadow-xs">
                                            <div class="space-y-1">
                                                <div class="flex items-center justify-between gap-1 flex-wrap">
                                                    <h4 class="text-xs font-black text-slate-900 leading-snug">
                                                        <?= htmlspecialchars($porto["portofolio"]) ?>
                                                    </h4>
                                                    <?php if ($st === 'ditolak'): ?>
                                                        <span class="text-[10px] font-bold text-rose-700 font-mono">(Ditolak)</span>
                                                    <?php elseif (!($st === 'diterima' || $st === 'valid' || $st === 'validated')): ?>
                                                        <span class="text-[10px] font-bold text-amber-700 font-mono">(Menunggu)</span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($porto["deskripsi"])): ?>
                                                    <p class="text-[11px] text-slate-600 line-clamp-2">
                                                        <?= htmlspecialchars($porto["deskripsi"]) ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                                                <?php if (!empty($porto["bukti_portofolio"])): 
                                                    $buktiVal = $porto["bukti_portofolio"];
                                                    $isHttp = str_starts_with($buktiVal, "http://") || str_starts_with($buktiVal, "https://");
                                                    $isImg = preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $buktiVal) || str_contains($buktiVal, "uploads/portofolio");
                                                ?>
                                                    <?php if ($isHttp): ?>
                                                        <a href="<?= htmlspecialchars($buktiVal) ?>" target="_blank" rel="noopener noreferrer" class="btn-tactile btn-tactile-white flex-1 py-1.5 text-center text-xs font-bold block truncate" title="<?= htmlspecialchars($buktiVal) ?>">
                                                            Buka Tautan
                                                        </a>
                                                    <?php elseif ($isImg): 
                                                        $imgSrc = str_starts_with($buktiVal, "uploads/") ? "../" . $buktiVal : $buktiVal;
                                                    ?>
                                                        <button type="button" onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($porto['portofolio'])) ?>', 'img', '<?= htmlspecialchars(addslashes($imgSrc)) ?>')" class="btn-tactile btn-tactile-white flex-1 py-1.5 text-center text-xs font-bold flex items-center justify-center gap-1.5">
                                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                            <span>Lihat Gambar</span>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($porto['portofolio'])) ?>', 'text', '<?= htmlspecialchars(addslashes($buktiVal)) ?>')" class="btn-tactile btn-tactile-white flex-1 py-1.5 text-center text-xs font-bold block truncate">
                                                            Baca Laporan
                                                        </button>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <a href="edit_portofolio.php?id=<?= $porto['id_portofolio'] ?>" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold text-slate-700 shrink-0">
                                                    Edit
                                                </a>

                                                <form action="../proses/proses_hapus_portofolio.php" method="POST" data-ajax-form="true" data-confirm="Apakah Anda yakin ingin menghapus karya portofolio ini?" data-confirm-title="Hapus Portofolio" data-confirm-label="Ya, Hapus" data-confirm-tone="danger" class="inline shrink-0">
                                                    <input type="hidden" name="id_portofolio" value="<?= htmlspecialchars($porto['id_portofolio']) ?>">
                                                    <button type="submit" class="btn-tactile btn-tactile-white text-rose-700 border-rose-200 hover:bg-rose-50 px-2.5 py-1.5 text-xs font-bold">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </section>

    </div>
</main>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-600">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<!-- Include NISN & Evidence Modals across all pages -->
<div id="modal-nisn" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-nisn-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closeNISNModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 border border-blue-400 flex items-center justify-center font-black text-sm">
                        ID
                    </div>
                    <div>
                        <h3 class="text-sm font-black leading-tight" id="modal-nisn-title">Kartu Profil &amp; Direktori Siswa</h3>
                        <p class="text-[11px] text-slate-300 font-mono">Verifikasi Resmi Database Sekolah</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeNISNModal()" 
                    class="rounded-lg p-2 text-slate-300 hover:text-white hover:bg-slate-800 transition"
                    aria-label="Tutup Jendela"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div id="modal-nisn-body" class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-600 text-sm font-medium">
                    Memuat data siswa...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Universal Bukti Sertifikat / Dokumen -->
<div id="modal-evidence" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-evidence-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closeEvidenceModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-3.5 flex items-center justify-between text-white border-b-2 border-slate-800">
                <h3 class="text-sm font-black" id="modal-evidence-title">Verifikasi Dokumen Bukti &amp; Capaian Siswa</h3>
                <button type="button" onclick="PresPorApp.closeEvidenceModal()" class="rounded-lg p-1.5 text-slate-300 hover:text-white transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="modal-evidence-body" class="p-6 max-h-[82vh] overflow-y-auto">
            </div>
        </div>
    </div>
</div>

<!-- Dedicated Rich Portfolio Detail Modal -->
<div id="modal-portfolio-detail" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-porto-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closePortfolioDetail()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div>
                    <h3 class="text-sm font-black leading-tight" id="modal-porto-title">Detail Karya Portofolio Siswa</h3>
                    <p class="text-[11px] text-slate-300 font-mono">Direktori Resmi &bull; Terverifikasi Sekolah</p>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closePortfolioDetail()" 
                    class="rounded-lg p-2 text-slate-300 hover:text-white hover:bg-slate-800 transition" 
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="modal-porto-body" class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-600 text-sm font-medium">
                    Memuat rincian karya...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Karya Portofolio -->
<div id="modal-add-porto" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-add-porto-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closeAddPortoModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div>
                    <h3 class="text-sm font-black leading-tight" id="modal-add-porto-title">Tambah Karya Portofolio</h3>
                    <p class="text-[11px] text-slate-300 font-mono">Publikasi ke Direktori Siswa</p>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeAddPortoModal()" 
                    class="rounded-lg p-2 text-slate-300 hover:text-white hover:bg-slate-800 transition min-touch-target" 
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="form-modal-student-porto" action="../proses/proses_portofolio.php" method="POST" enctype="multipart/form-data" data-ajax-form="true" class="p-6 space-y-4">
                <div>
                    <label for="input-modal-porto-title" class="block text-xs font-bold text-slate-700 mb-1">
                        Judul Proyek / Artefak Karya
                    </label>
                    <input 
                        type="text" 
                        id="input-modal-porto-title" 
                        name="portofolio" 
                        required 
                        placeholder="Contoh: Sistem Absensi QR Code Siswa" 
                        class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition min-touch-target"
                    >
                </div>

                <div>
                    <label for="input-modal-porto-tipe" class="block text-xs font-bold text-slate-700 mb-1">
                        Format Bukti Karya
                    </label>
                    <select 
                        id="input-modal-porto-tipe" 
                        name="tipe_bukti" 
                        onchange="onPortoTypeChange(this.value)"
                        class="w-full px-3 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition min-touch-target"
                    >
                        <option value="link">Tautan Web / GitHub / Repository (Link)</option>
                        <option value="img">Unggah Gambar Mockup / Screenshot / Poster (Image)</option>
                        <option value="text">Laporan Dokumentasi / Teks Ringkasan (Text)</option>
                    </select>
                </div>

                <!-- Input Dinamis 1: Link (Default) -->
                <div id="porto-input-group-link">
                    <label for="input-modal-porto-link" class="block text-xs font-bold text-slate-700 mb-1">
                        Tautan Bukti / URL Proyek
                    </label>
                    <input 
                        type="url" 
                        id="input-modal-porto-link" 
                        name="bukti_portofolio_link" 
                        required
                        placeholder="https://github.com/... atau https://..." 
                        class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-mono transition min-touch-target"
                    >
                </div>

                <!-- Input Dinamis 2: Unggah Gambar (Hidden Default) -->
                <div id="porto-input-group-img" class="hidden">
                    <label for="input-modal-porto-file" class="block text-xs font-bold text-slate-700 mb-1">
                        Pilih Gambar Bukti Karya (Maks. 5MB - JPG/PNG/WebP)
                    </label>
                    <input 
                        type="file" 
                        id="input-modal-porto-file" 
                        name="bukti_portofolio_file" 
                        accept="image/jpeg,image/png,image/webp" 
                        onchange="previewPortoUpload(this)"
                        class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                    >
                    <div id="porto-file-preview-wrap" class="hidden mt-3 p-3 bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl text-center">
                        <img id="porto-file-preview" src="#" alt="Preview Bukti Karya" width="320" height="192" class="max-h-48 w-auto mx-auto rounded-lg object-contain shadow-xs">
                        <span class="block text-[11px] font-mono text-slate-600 mt-1.5" id="porto-file-name-label"></span>
                    </div>
                </div>

                <!-- Input Dinamis 3: Teks Laporan (Hidden Default) -->
                <div id="porto-input-group-text" class="hidden">
                    <label for="input-modal-porto-text" class="block text-xs font-bold text-slate-700 mb-1">
                        Isi Laporan / Dokumentasi Teks Bukti
                    </label>
                    <textarea 
                        id="input-modal-porto-text" 
                        name="bukti_portofolio_text" 
                        rows="4" 
                        placeholder="Tuliskan dokumentasi teknis, ringkasan riset, atau uraian lengkap karya ini..." 
                        class="w-full px-3.5 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-medium transition"
                    ></textarea>
                </div>

                <div>
                    <label for="input-modal-porto-deskripsi" class="block text-xs font-bold text-slate-700 mb-1">
                        Deskripsi Ringkas Karya
                    </label>
                    <textarea 
                        id="input-modal-porto-deskripsi" 
                        name="deskripsi" 
                        rows="2" 
                        placeholder="Jelaskan secara ringkas fitur dan keunggulan artefak ini..." 
                        class="w-full px-3.5 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition font-medium"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                    <button 
                        type="button" 
                        onclick="PresPorApp.closeAddPortoModal()" 
                        class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold min-touch-target"
                    >
                        Batal
                    </button>
                    <button 
                        type="submit" 
                        class="btn-tactile btn-tactile-dark px-5 py-2 text-xs font-black min-touch-target"
                    >
                        Terbitkan Karya
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Prestasi Baru -->
<div id="modal-add-prestasi" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-add-prestasi-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closeAddPrestasiModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div>
                    <h3 class="text-sm font-black leading-tight" id="modal-add-prestasi-title">Ajukan Prestasi Baru</h3>
                    <p class="text-[11px] text-slate-300 font-mono">Verifikasi Sertifikat Resmi</p>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeAddPrestasiModal()" 
                    class="rounded-lg p-2 text-slate-300 hover:text-white hover:bg-slate-800 transition min-touch-target" 
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="form-modal-student-prestasi" action="../proses/proses_prestasi.php" method="POST" enctype="multipart/form-data" data-ajax-form="true" class="p-6 space-y-4">
                <div>
                    <label for="input-modal-prestasi-title" class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Kejuaraan / Capaian Prestasi
                    </label>
                    <input 
                        type="text" 
                        id="input-modal-prestasi-title" 
                        name="prestasi" 
                        required 
                        maxlength="200"
                        placeholder="Contoh: Juara 1 LKS Tingkat Kota Bidang Web Design" 
                        class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition min-touch-target"
                    >
                </div>

                <div>
                    <label for="input-modal-prestasi-tanggal" class="block text-xs font-bold text-slate-700 mb-1">
                        Tanggal Capaian Prestasi
                    </label>
                    <input 
                        type="date" 
                        id="input-modal-prestasi-tanggal" 
                        name="tanggal" 
                        required 
                        class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition min-touch-target"
                    >
                </div>

                <div>
                    <label for="input-modal-prestasi-bukti" class="block text-xs font-bold text-slate-700 mb-1">
                        Berkas Bukti Piagam / Sertifikat (JPG, PNG, WebP, PDF Maks. 5MB)
                    </label>
                    <input 
                        type="file" 
                        id="input-modal-prestasi-bukti" 
                        name="bukti_prestasi" 
                        accept="image/jpeg,image/png,image/webp,application/pdf"
                        required
                        class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-mono transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300 min-touch-target"
                    >
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                    <button 
                        type="button" 
                        onclick="PresPorApp.closeAddPrestasiModal()" 
                        class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold min-touch-target"
                    >
                        Batal
                    </button>
                    <button 
                        type="submit" 
                        class="btn-tactile btn-tactile-dark px-5 py-2 text-xs font-black min-touch-target"
                    >
                        Kirim Pengajuan Prestasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Profil Siswa -->
<div id="modal-edit-profil" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-edit-profil-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="closeEditProfileModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-2xl border-2 border-slate-300 shadow-2xl overflow-hidden">
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div>
                    <h3 class="text-sm font-black leading-tight" id="modal-edit-profil-title">Edit Profil Siswa</h3>
                    <p class="text-[11px] text-slate-300 font-mono">Pembaruan Biodata &amp; Pas Foto</p>
                </div>
                <button type="button" onclick="closeEditProfileModal()" class="rounded-lg p-2 text-slate-300 hover:text-white transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="../proses/proses_profil.php" method="POST" enctype="multipart/form-data" data-ajax-form="true" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Siswa Nasional (NISN)</label>
                    <input type="text" value="<?= htmlspecialchars($user["nisn"]) ?>" disabled class="w-full px-3.5 py-2.5 text-xs bg-slate-100 border-2 border-slate-200 rounded-xl text-slate-600 font-mono cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Siswa</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($user["nama"]) ?>" required class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kelas</label>
                        <input type="text" name="kelas" value="<?= htmlspecialchars($user["kelas"]) ?>" required class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email (Gmail)</label>
                        <input type="email" name="gmail" value="<?= htmlspecialchars($user["gmail"]) ?>" required class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Domisili</label>
                    <textarea name="alamat" rows="2" required class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition"><?= htmlspecialchars($user["alamat"]) ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Pas Foto Resmi (Opsional, Maks. 2MB)</label>
                    <input type="file" name="pas_foto" accept="image/jpeg,image/png,image/webp" class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300">
                </div>
                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                    <button type="button" onclick="closeEditProfileModal()" class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold">Batal</button>
                    <button type="submit" class="btn-tactile btn-tactile-dark px-5 py-2 text-xs font-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<?php require_once __DIR__ . '/../includes/ui_modals.php'; ?>
<!-- Core Client-Side Logic & State Store -->
<script src="../assets/js/app.js?v=<?= filemtime(__DIR__ . '/../assets/js/app.js') ?>"></script>
<script>
function openEditProfileModal() {
    const modal = document.getElementById('modal-edit-profil');
    if (modal) modal.classList.remove('hidden');
}
function closeEditProfileModal() {
    const modal = document.getElementById('modal-edit-profil');
    if (modal) modal.classList.add('hidden');
}

function onPortoTypeChange(val) {
    const groupLink = document.getElementById('porto-input-group-link');
    const groupImg = document.getElementById('porto-input-group-img');
    const groupText = document.getElementById('porto-input-group-text');
    const inputLink = document.getElementById('input-modal-porto-link');
    const inputFile = document.getElementById('input-modal-porto-file');
    const inputText = document.getElementById('input-modal-porto-text');

    if (groupLink) groupLink.classList.add('hidden');
    if (groupImg) groupImg.classList.add('hidden');
    if (groupText) groupText.classList.add('hidden');

    if (inputLink) inputLink.required = false;
    if (inputFile) inputFile.required = false;
    if (inputText) inputText.required = false;

    if (val === 'img') {
        if (groupImg) groupImg.classList.remove('hidden');
        if (inputFile) inputFile.required = true;
    } else if (val === 'text') {
        if (groupText) groupText.classList.remove('hidden');
        if (inputText) inputText.required = true;
    } else {
        if (groupLink) groupLink.classList.remove('hidden');
        if (inputLink) inputLink.required = true;
    }
}

function previewPortoUpload(input) {
    const wrap = document.getElementById('porto-file-preview-wrap');
    const img = document.getElementById('porto-file-preview');
    const label = document.getElementById('porto-file-name-label');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
            if (img) img.src = e.target.result;
            if (label) label.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
            if (wrap) wrap.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        if (wrap) wrap.classList.add('hidden');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('action') === 'tambah') {
        const tab = urlParams.get('tab');
        if (tab === 'portofolio' && typeof PresPorApp !== 'undefined' && PresPorApp.openAddPortoModal) {
            PresPorApp.openAddPortoModal();
        } else if (tab === 'prestasi' && typeof PresPorApp !== 'undefined' && PresPorApp.openAddPrestasiModal) {
            PresPorApp.openAddPrestasiModal();
        }
    }
});
</script>
</body>
</html>
