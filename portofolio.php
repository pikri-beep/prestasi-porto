<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "config/database.php";

$isLoggedIn = isset($_SESSION['id_user']);
$userRole   = $_SESSION['role'] ?? $_SESSION['roles'] ?? 'user';
$userName   = $_SESSION['nama'] ?? '';

function getInitialsAvatarSvg($name) {
    $initial = strtoupper(substr(trim($name ?: 'S'), 0, 1));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100"><rect width="100" height="100" fill="#0F172A"/><text x="50%" y="54%" font-family="system-ui, -apple-system, sans-serif" font-weight="900" font-size="44" fill="#F8FAFC" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text></svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

$stmtPorto = $pdo->query("
    SELECT po.*, 
           COALESCE(u.nisn, po.nisn) as nisn, 
           COALESCE(u.nama, po.nama) as nama, 
           COALESCE(u.kelas, po.kelas) as kelas, 
           COALESCE(u.pas_foto, po.pas_foto, '') as pas_foto 
    FROM portofolio po 
    LEFT JOIN users u ON po.id_user = u.id_user 
    WHERE po.status IN ('diterima', 'valid', 'validated') 
    ORDER BY po.id_portofolio DESC
");
$serverPortofolios = $stmtPorto->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Portofolio Digital Siswa : PresPor</title>
    
    <meta name="description" content="Portal Direktori Resmi Prestasi dan Portofolio Siswa Terverifikasi">
    <meta name="theme-color" content="#1E3A8A">
    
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
    
    <link rel="stylesheet" href="assets/css/custom.css?v=<?= filemtime(__DIR__ . '/assets/css/custom.css') ?>">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="portofolio" data-backend="true">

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
                <a href="portofolio.php" class="px-3.5 py-2 rounded-xl transition text-blue-900 bg-blue-100 border border-blue-200">
                    Portofolio
                </a>
                
                <span id="nav-role-links" class="flex items-center gap-1"></span>
            </nav>

            <div class="flex items-center gap-3">
                <div id="nav-auth-container" class="hidden md:flex items-center gap-2">
                    <?php if (!$isLoggedIn): ?>
                        <a href="auth/login.php" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs">
                            Masuk
                        </a>
                        <a href="auth/register.php" class="btn-tactile btn-tactile-white px-4 py-2 text-xs">
                            Daftar
                        </a>
                    <?php elseif ($userRole === "admin"): ?>
                        <div class="flex items-center gap-2">
                            <a href="admin/dashboard.php" class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 border-2 border-slate-200 transition group" title="Panel Admin">
                                <span class="text-xs font-bold text-slate-800">Panel Admin</span>
                            </a>
                            <a href="auth/logout.php" class="inline-flex items-center justify-center w-10 h-10 text-slate-600 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition shrink-0" title="Keluar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </a>
                        </div>
                    <?php else: ?>
                        <?php
                        $userFoto = $_SESSION['pas_foto'] ?? '';
                        $userNisn = $_SESSION['nisn'] ?? '';
                        $defAvatar = getInitialsAvatarSvg($userName);
                        $fotoNav = !empty($userFoto) ? 
                            (str_starts_with($userFoto, 'http') ? $userFoto : $userFoto) 
                            : $defAvatar;
                        ?>
                        <div class="flex items-center gap-2">
                            <a href="siswa/dashboard.php" class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 border-2 border-slate-200 transition group" title="Buka Profil & Dashboard">
                                <img src="<?= htmlspecialchars($fotoNav) ?>" onerror="this.src='<?= $defAvatar ?>'" alt="<?= htmlspecialchars($userName) ?>" width="28" height="28" class="w-7 h-7 rounded-lg object-cover border border-slate-300">
                                <div class="text-left text-xs pr-1">
                                    <div class="font-extrabold text-slate-900 leading-tight group-hover:text-blue-900 transition"><?= htmlspecialchars($userName) ?></div>
                                    <div class="text-[10px] text-slate-600 font-mono"><?= $userNisn ? 'NISN: ' . htmlspecialchars($userNisn) : 'Siswa' ?></div>
                                </div>
                            </a>
                            <a href="auth/logout.php" class="inline-flex items-center justify-center w-10 h-10 text-slate-600 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition shrink-0" title="Keluar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </a>
                        </div>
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
            <a href="portofolio.php" class="block px-3.5 py-2.5 rounded-xl text-blue-900 bg-blue-100">
                Portofolio
            </a>
            <div id="mobile-role-links"></div>
        </div>

        <div class="pt-2 border-t border-slate-100 space-y-2" id="mobile-auth-container">
            <?php if (!$isLoggedIn): ?>
                <a href="auth/login.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                    Masuk ke Akun
                </a>
                <a href="auth/register.php" class="btn-tactile btn-tactile-white block w-full py-2.5 text-center text-xs">
                    Daftar Siswa Baru
                </a>
            <?php elseif ($userRole === "admin"): ?>
                <a href="admin/dashboard.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                    Panel Admin (<?= htmlspecialchars($userName) ?>)
                </a>
                <a href="auth/logout.php" class="btn-tactile btn-tactile-white block w-full py-2 text-center text-xs text-rose-600">
                    Keluar
                </a>
            <?php else: ?>
                <a href="siswa/dashboard.php" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                    Dashboard Siswa (<?= htmlspecialchars($userName) ?>)
                </a>
                <a href="auth/logout.php" class="btn-tactile btn-tactile-white block w-full py-2 text-center text-xs text-rose-600">
                    Keluar
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="flex-1 py-8 sm:py-10 space-y-6 overflow-x-hidden" data-page="portofolio">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-slate-200">
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight leading-tight">
                    Direktori Portofolio Siswa
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                    Daftar karya dan proyek siswa yang telah diverifikasi sekolah.
                </p>
            </div>
            
            <div class="flex items-center gap-3">
                <button 
                    type="button" 
                    onclick="PresPorApp.handleUploadPortofolioClick()" 
                    class="btn-tactile btn-tactile-dark w-full sm:w-auto px-4 py-2 text-xs tracking-wider inline-flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Unggah Portofolio
                </button>
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="hardware-slot flex items-center px-4 py-2 flex-1 w-full bg-white border-2 border-slate-300 rounded-xl">
                    <svg class="w-4 h-4 text-slate-500 shrink-0 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <label for="porto-filter-search" class="sr-only">Cari Portofolio, Nama Siswa, atau NISN</label>
                    <input 
                        type="text" 
                        id="porto-filter-search" 
                        oninput="PresPorApp.filterPortofolio()" 
                        placeholder="Ketik kata kunci portofolio, nama siswa, atau NISN..." 
                        class="w-full py-1 text-xs sm:text-sm font-semibold bg-transparent text-slate-900 placeholder:text-slate-500 focus:outline-none font-mono"
                        autocomplete="off"
                    >
                    <button 
                        type="button" 
                        onclick="PresPorApp.clearPortoSearch()" 
                        id="porto-clear-search-btn"
                        class="text-slate-500 hover:text-slate-700 p-1 hidden"
                        title="Hapus pencarian"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <button 
                    type="button" 
                    id="btn-toggle-porto-filter"
                    onclick="PresPorApp.togglePortoFilterExpand()"
                    class="btn-tactile btn-tactile-white w-full sm:w-auto px-4 py-2 text-xs font-bold inline-flex items-center justify-center gap-2 shrink-0"
                    aria-expanded="false"
                    aria-controls="porto-filter-panel"
                >
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter</span>
                    <span id="porto-filter-active-indicator" class="w-2 h-2 rounded bg-blue-600 hidden"></span>
                    <svg id="porto-filter-chevron-icon" class="w-3 h-3 text-slate-600 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>

            <div id="porto-filter-panel" class="hidden bg-white border-2 border-slate-300 rounded-2xl p-4 shadow-xs space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="porto-filter-kelas" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Kelas</label>
                        <select 
                            id="porto-filter-kelas" 
                            onchange="PresPorApp.filterPortofolio()"
                            class="w-full px-3 py-2 text-xs font-semibold bg-[#F8FAFC] border-2 border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:border-blue-600 focus:outline-none transition"
                        >
                            <option value="semua">Semua Kelas</option>
                            <option value="X">Kelas X</option>
                            <option value="XI">Kelas XI</option>
                            <option value="XII">Kelas XII</option>
                        </select>
                    </div>

                    <div>
                        <label for="porto-filter-tipe" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Format Bukti Karya</label>
                        <select 
                            id="porto-filter-tipe" 
                            onchange="PresPorApp.filterPortofolio()"
                            class="w-full px-3 py-2 text-xs font-semibold bg-[#F8FAFC] border-2 border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:border-blue-600 focus:outline-none transition"
                        >
                            <option value="semua">Semua Format Bukti</option>
                            <option value="link">Tautan Repositori / Demo</option>
                            <option value="img">Gambar Karya / Foto</option>
                            <option value="text">Dokumen Laporan</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <span class="font-mono text-slate-600 font-bold" id="porto-filter-status">Semua data ditampilkan</span>
                    <button 
                        type="button" 
                        onclick="PresPorApp.resetPortoFilters()" 
                        class="text-blue-700 hover:text-blue-900 font-bold transition"
                    >
                        Atur Ulang Filter
                    </button>
                </div>
            </div>
        </div>

        <section class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" id="porto-grid-container">
                <?php if (empty($serverPortofolios)): ?>
                    <div class="col-span-full py-12 px-6 text-center bg-white rounded-2xl border-2 border-slate-300 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 border-2 border-blue-200 text-blue-700 mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-black text-slate-900">Belum Ada Portofolio Terverifikasi</h4>
                        <p class="text-xs text-slate-600 max-w-sm mx-auto leading-relaxed">Karya inovasi siswa yang telah disetujui akan tampil di direktori ini.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($serverPortofolios as $p): 
                        $b = trim((string)($p['bukti_portofolio'] ?? ''));
                        $isImg = preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $b) || str_contains($b, 'uploads/portofolio');
                        $isLink = !$isImg && (str_starts_with($b, 'http://') || str_starts_with($b, 'https://'));
                        $linkHost = $isLink ? (parse_url($b, PHP_URL_HOST) ?: $b) : '';
                        $linkPathRaw = $isLink ? (string)(parse_url($b, PHP_URL_PATH) ?: '') : '';
                        $linkPath = ($linkPathRaw !== '' && $linkPathRaw !== '/') ? $linkPathRaw : '';
                        $defPortoAvatar = getInitialsAvatarSvg($p['nama']);
                        $foto = !empty($p['pas_foto']) ? $p['pas_foto'] : $defPortoAvatar;
                    ?>
                        <div class="card-porto-funimated group cursor-pointer p-3.5 bg-white space-y-3" onclick="PresPorApp.openPortfolioDetail(<?= (int)$p['id_portofolio'] ?>)">
                            <?php if ($isImg): ?>
                                <div class="w-full h-44 sm:h-48 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 relative flex items-center justify-center">
                                    <img 
                                        src="<?= htmlspecialchars($b) ?>" 
                                        alt="<?= htmlspecialchars($p['portofolio']) ?>" 
                                        width="640"
                                        height="360"
                                        onerror="this.classList.add('hidden'); if (this.nextElementSibling) this.nextElementSibling.classList.remove('hidden');"
                                        class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-200"
                                        loading="lazy"
                                    >
                                    <div class="hidden w-full h-full flex flex-col items-center justify-center p-4 text-center bg-slate-100 text-slate-600">
                                        <svg class="w-6 h-6 mb-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-xs font-bold">Pratinjau gambar tidak tersedia</span>
                                    </div>
                                </div>
                            <?php elseif ($isLink): ?>
                                <div class="w-full h-44 sm:h-48 rounded-xl overflow-hidden bg-slate-50 border border-slate-200 p-4 flex flex-col justify-between">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700">
                                            <svg class="w-3.5 h-3.5 text-blue-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                            Tautan Proyek
                                        </span>
                                        <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-700 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </div>
                                    <div class="my-auto py-2 flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-white border-2 border-slate-200 text-slate-800 flex items-center justify-center shrink-0 shadow-2xs">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-mono text-xs font-extrabold text-slate-900 truncate"><?= htmlspecialchars($linkHost) ?></p>
                                            <?php if ($linkPath !== ''): ?>
                                                <p class="font-mono text-[11px] text-slate-500 truncate"><?= htmlspecialchars($linkPath) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <p class="text-[11px] text-slate-600 line-clamp-2 pt-2 border-t border-slate-200/80"><?= htmlspecialchars($p['deskripsi'] ?: 'Tautan repositori atau demonstrasi karya siswa.') ?></p>
                                </div>
                            <?php else: ?>
                                <div class="w-full h-44 sm:h-48 rounded-xl overflow-hidden bg-slate-50 border border-slate-200 p-4 flex flex-col justify-between">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[10px] font-mono font-bold uppercase tracking-wider text-slate-700">
                                            <svg class="w-3.5 h-3.5 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            Dokumentasi Karya
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-700 leading-relaxed line-clamp-4 font-medium my-auto py-2">
                                        <?= htmlspecialchars($p['deskripsi'] ?: ($b ?: 'Ringkasan dokumentasi karya terverifikasi.')) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                            <div class="px-1 flex-1 min-h-[44px] flex items-center">
                                <h3 
                                    class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug line-clamp-2 group-hover:text-blue-700 transition"
                                    title="<?= htmlspecialchars($p['portofolio']) ?>"
                                >
                                    <?= htmlspecialchars($p['portofolio']) ?>
                                </h3>
                            </div>
                            <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2 px-1">
                                <div class="flex items-center gap-2 min-w-0 flex-1 truncate" onclick="event.stopPropagation()">
                                    <img 
                                        src="<?= htmlspecialchars($foto) ?>" 
                                        alt="<?= htmlspecialchars($p['nama']) ?>" 
                                        width="32"
                                        height="32"
                                        onerror="this.src='<?= $defPortoAvatar ?>'"
                                        class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg object-cover border border-slate-200 shrink-0"
                                    >
                                    <div class="text-xs min-w-0 truncate">
                                        <button 
                                            type="button" 
                                            onclick="PresPorApp.searchNISN('<?= htmlspecialchars($p['nisn']) ?>')" 
                                            class="font-bold text-slate-800 hover:text-blue-700 block truncate text-left"
                                        >
                                            <?= htmlspecialchars($p['nama']) ?>
                                        </button>
                                        <span class="text-slate-600 font-mono text-[10px] block truncate">
                                            Kelas <?= htmlspecialchars($p['kelas']) ?>
                                        </span>
                                    </div>
                                </div>
                                <button 
                                    type="button" 
                                    class="btn-tactile btn-tactile-dark px-3 py-1.5 rounded-xl text-xs font-bold shrink-0"
                                >
                                    Detail
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div id="porto-count-badge" class="text-xs font-bold text-slate-600 font-mono pt-1">
                Menampilkan <?= count($serverPortofolios) ?> karya portofolio terverifikasi
            </div>
        </section>
    </div>
</main>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-600">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<div id="modal-nisn" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-nisn-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closeNISNModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-4xl border-2 border-slate-300">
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
            <div id="modal-nisn-body" class="p-4 sm:p-6 space-y-6 max-h-[75vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-600 text-sm font-medium">
                    Memuat data siswa...
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-portfolio-detail" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-porto-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closePortfolioDetail()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-3xl border-2 border-slate-300">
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
            <div id="modal-porto-body" class="p-4 sm:p-6 space-y-5 max-h-[80vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-600 text-sm font-medium">
                    Memuat rincian karya...
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-evidence" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-evidence-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="PresPorApp.closeEvidenceModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-4xl border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-3.5 flex items-center justify-between text-white border-b-2 border-slate-800">
                <h3 class="text-sm font-black" id="modal-evidence-title">Verifikasi Dokumen Bukti &amp; Capaian Siswa</h3>
                <button type="button" onclick="PresPorApp.closeEvidenceModal()" class="rounded-lg p-1.5 text-slate-300 hover:text-white transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="modal-evidence-body" class="p-4 sm:p-6 max-h-[82vh] overflow-y-auto">
            </div>
        </div>
    </div>
</div>

<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<?php require_once __DIR__ . '/includes/ui_modals.php'; ?>
<script src="assets/js/app.js?v=<?= filemtime(__DIR__ . '/assets/js/app.js') ?>"></script>
</body>
</html>

