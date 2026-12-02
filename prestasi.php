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

$stmtPrestasi = $pdo->query("
    SELECT p.*, 
           COALESCE(u.nisn, p.nisn) as nisn, 
           COALESCE(u.nama, p.nama) as nama, 
           COALESCE(u.kelas, p.kelas) as kelas, 
           COALESCE(u.pas_foto, p.pas_foto, '') as pas_foto 
    FROM prestasi p 
    LEFT JOIN users u ON p.id_user = u.id_user 
    WHERE p.status IN ('diterima', 'valid', 'validated') 
    ORDER BY p.id_prestasi DESC
");
$serverPrestasi = $stmtPrestasi->fetchAll(PDO::FETCH_ASSOC);

$availableYears = [];
foreach ($serverPrestasi as $sp) {
    if (!empty($sp['tanggal'])) {
        $yr = date('Y', strtotime($sp['tanggal']));
        if ($yr && !in_array($yr, $availableYears)) {
            $availableYears[] = $yr;
        }
    }
}
rsort($availableYears);
if (empty($availableYears)) {
    $availableYears = [date('Y')];
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Prestasi Siswa : PresPor</title>
    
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
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="prestasi" data-backend="true">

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
                <a href="prestasi.php" class="px-3.5 py-2 rounded-xl transition text-blue-900 bg-blue-100 border border-blue-200">
                    Prestasi
                </a>
                <a href="portofolio.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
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
            <a href="prestasi.php" class="block px-3.5 py-2.5 rounded-xl text-blue-900 bg-blue-100">
                Prestasi
            </a>
            <a href="portofolio.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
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

<main class="flex-1 py-8 sm:py-10 space-y-6 overflow-x-hidden" data-page="prestasi">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-slate-200">
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight leading-tight">
                    Direktori Prestasi Siswa
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                    Daftar rekam jejak capaian kejuaraan resmi yang telah diverifikasi sekolah.
                </p>
            </div>
            
            <div class="flex items-center gap-3">
                <button 
                    type="button" 
                    onclick="PresPorApp.handleAjukanPrestasiClick()" 
                    class="btn-tactile btn-tactile-dark px-4 py-2 text-xs tracking-wider inline-flex items-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Ajukan Prestasi
                </button>
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="hardware-slot flex items-center px-4 py-2 flex-1 w-full bg-white border-2 border-slate-300 rounded-xl">
                    <svg class="w-4 h-4 text-slate-500 shrink-0 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <label for="filter-search" class="sr-only">Cari Prestasi, Nama Siswa, atau NISN</label>
                    <input 
                        type="text" 
                        id="filter-search" 
                        oninput="PresPorApp.filterPrestasi()" 
                        placeholder="Ketik kata kunci prestasi, nama siswa, atau NISN..." 
                        class="w-full py-1 text-xs sm:text-sm font-semibold bg-transparent text-slate-900 placeholder:text-slate-500 focus:outline-none font-mono"
                        autocomplete="off"
                    >
                    <button 
                        type="button" 
                        onclick="PresPorApp.clearSearchFilter()" 
                        id="clear-search-btn"
                        class="text-slate-500 hover:text-slate-700 p-1 hidden"
                        title="Hapus pencarian"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <button 
                    type="button" 
                    id="btn-toggle-filter"
                    onclick="PresPorApp.togglePrestasiFilterExpand()"
                    class="btn-tactile btn-tactile-white w-full sm:w-auto px-4 py-2 text-xs font-bold inline-flex items-center justify-center gap-2 shrink-0"
                    aria-expanded="false"
                    aria-controls="prestasi-filter-panel"
                >
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter</span>
                    <span id="filter-active-indicator" class="w-2 h-2 rounded bg-blue-600 hidden"></span>
                    <svg id="filter-chevron-icon" class="w-3 h-3 text-slate-600 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>

            <div id="prestasi-filter-panel" class="hidden bg-white border-2 border-slate-300 rounded-2xl p-4 shadow-xs space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="filter-kelas" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Kelas</label>
                        <select 
                            id="filter-kelas" 
                            onchange="PresPorApp.filterPrestasi()"
                            class="w-full px-3 py-2 text-xs font-semibold bg-[#F8FAFC] border-2 border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:border-blue-600 focus:outline-none transition"
                        >
                            <option value="semua">Semua Kelas</option>
                            <option value="X">Kelas X</option>
                            <option value="XI">Kelas XI</option>
                            <option value="XII">Kelas XII</option>
                        </select>
                    </div>

                    <div>
                        <label for="filter-tahun" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Tahun Capaian</label>
                        <select 
                            id="filter-tahun" 
                            onchange="PresPorApp.filterPrestasi()"
                            class="w-full px-3 py-2 text-xs font-semibold bg-[#F8FAFC] border-2 border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:border-blue-600 focus:outline-none transition"
                        >
                            <option value="semua">Semua Tahun</option>
                            <?php foreach ($availableYears as $yr): ?>
                                <option value="<?= htmlspecialchars($yr) ?>">Tahun <?= htmlspecialchars($yr) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <span class="font-mono text-slate-600 font-bold" id="prestasi-filter-status">Semua data ditampilkan</span>
                    <button 
                        type="button" 
                        onclick="PresPorApp.resetPrestasiFilters()" 
                        class="text-blue-700 hover:text-blue-900 font-bold transition"
                    >
                        Atur Ulang Filter
                    </button>
                </div>
            </div>
        </div>

        <section class="space-y-4">
            <div id="prestasi-grid-container" class="w-full">
                <div class="hidden md:block overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white shadow-xs">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th class="w-36 whitespace-nowrap th-sortable" aria-sort="none">
                                    <button type="button" onclick="PresPorApp.togglePrestasiSort('tanggal')" title="Urutkan berdasarkan Tanggal">
                                        <span>Tanggal</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                    </button>
                                </th>
                                <th class="whitespace-nowrap th-sortable" aria-sort="none">
                                    <button type="button" onclick="PresPorApp.togglePrestasiSort('nama')" title="Urutkan berdasarkan Nama Siswa">
                                        <span>Nama Siswa</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                    </button>
                                </th>
                                <th class="whitespace-nowrap th-sortable" aria-sort="none">
                                    <button type="button" onclick="PresPorApp.togglePrestasiSort('kelas')" title="Urutkan berdasarkan Kelas">
                                        <span>Kelas</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                    </button>
                                </th>
                                <th class="th-sortable" aria-sort="none">
                                    <button type="button" onclick="PresPorApp.togglePrestasiSort('prestasi')" title="Urutkan berdasarkan Capaian Prestasi">
                                        <span>Capaian Prestasi</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                    </button>
                                </th>
                                <th class="w-36 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($serverPrestasi)): ?>
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-xs text-slate-500 font-medium">Belum ada data prestasi terverifikasi di direktori sekolah.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($serverPrestasi as $p): 
                                    $tgl = formatTanggalIdPhp($p['tanggal'] ?? '');
                                ?>
                                    <tr>
                                        <td class="font-mono text-slate-600 font-semibold whitespace-nowrap"><?= htmlspecialchars($tgl) ?></td>
                                        <td class="font-bold text-slate-900 whitespace-nowrap">
                                            <button type="button" onclick="PresPorApp.searchNISN('<?= htmlspecialchars($p['nisn']) ?>')" class="font-bold text-slate-900 underline decoration-slate-300 underline-offset-2 hover:text-blue-700 hover:decoration-blue-600 transition text-left" title="Lihat ringkasan profil siswa">
                                                <?= htmlspecialchars($p['nama']) ?>
                                            </button>
                                        </td>
                                        <td class="text-slate-600 font-medium whitespace-nowrap"><?= htmlspecialchars($p['kelas']) ?></td>
                                        <td class="font-semibold text-slate-800"><?= htmlspecialchars($p['prestasi']) ?></td>
                                        <td class="text-center whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button 
                                                    type="button" 
                                                    onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($p['prestasi'])) ?>', 'img', '<?= htmlspecialchars($p['bukti_prestasi']) ?>')" 
                                                    class="btn-tactile btn-tactile-white px-2.5 py-1 text-xs"
                                                    title="Lihat Sertifikat"
                                                >
                                                    Bukti
                                                </button>
                                                <button 
                                                    type="button" 
                                                    onclick="PresPorApp.openPrestasiDetail(<?= (int)$p['id_prestasi'] ?>)" 
                                                    class="btn-tactile btn-tactile-dark px-3 py-1 text-xs"
                                                    title="Detail Kartu Prestasi"
                                                >
                                                    Detail
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden divide-y-2 divide-slate-100 rounded-2xl border-2 border-slate-300 bg-white shadow-xs overflow-hidden">
                    <?php foreach ($serverPrestasi as $p): 
                        $tgl = formatTanggalIdPhp($p['tanggal'] ?? '');
                    ?>
                        <div class="p-4 space-y-2.5 hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] font-semibold text-slate-500">
                                    <?= htmlspecialchars($tgl) ?>
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                <?= htmlspecialchars($p['prestasi']) ?>
                            </h3>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100 gap-2">
                                <div class="text-xs truncate">
                                    <button type="button" onclick="PresPorApp.searchNISN('<?= htmlspecialchars($p['nisn']) ?>')" class="font-bold text-slate-900 underline decoration-slate-300 underline-offset-2 hover:text-blue-700 hover:decoration-blue-600 transition text-left">
                                        <?= htmlspecialchars($p['nama']) ?>
                                    </button>
                                    <span class="text-slate-600 font-mono text-[11px]"> &bull; <?= htmlspecialchars($p['kelas']) ?></span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openEvidence('<?= htmlspecialchars(addslashes($p['prestasi'])) ?>', 'img', '<?= htmlspecialchars($p['bukti_prestasi']) ?>')" 
                                        class="btn-tactile btn-tactile-white px-2.5 py-1 text-xs"
                                        title="Lihat Sertifikat"
                                    >
                                        Bukti
                                    </button>
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openPrestasiDetail(<?= (int)$p['id_prestasi'] ?>)" 
                                        class="btn-tactile btn-tactile-dark px-3 py-1 text-xs"
                                        title="Detail Kartu Prestasi"
                                    >
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="prestasi-pagination" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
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

<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<?php require_once __DIR__ . '/includes/ui_modals.php'; ?>
<script src="assets/js/app.js?v=<?= filemtime(__DIR__ . '/assets/js/app.js') ?>"></script>
</body>
</html>
