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
foreach ($data_prestasi as $p) {
    $st = $p['status'] ?? 'pending';
    if ($st === 'diterima' || $st === 'valid' || $st === 'validated') {
        $total_valid++;
    } else {
        $total_pending++;
    }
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
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="dashboard" data-backend="true">

<header class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-xs border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            
            <!-- Left: Brand Logo & Title -->
            <div class="flex items-center gap-3">
                <a href="../index.html" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-2xl bg-slate-900 border-2 border-slate-950 flex items-center justify-center text-white font-black text-sm">
                        P
                    </div>
                    <div>
                        <span class="block text-base font-black text-slate-900 tracking-tight leading-none">PresPor</span>
                        <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Direktori Siswa</span>
                    </div>
                </a>
            </div>

            <!-- Center: Simple Navigation Links -->
            <nav class="hidden md:flex items-center gap-1.5 text-xs font-bold">
                <a href="../index.html" class="px-3.5 py-2 rounded-full transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Home
                </a>
                <a href="../prestasi.html" class="px-3.5 py-2 rounded-full transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Prestasi
                </a>
                <a href="../portofolio.html" class="px-3.5 py-2 rounded-full transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Portfolio
                </a>
                
                <span id="nav-role-links" class="flex items-center gap-1"></span>
            </nav>

            <!-- Right: Minimal Testing Switcher + Auth Button -->
            <div class="flex items-center gap-3">
                <div id="nav-auth-container" class="hidden md:flex items-center gap-3">
                    <span class="text-xs font-bold text-slate-700"><?= htmlspecialchars($user['nama']) ?></span>
                    <a href="../auth/logout.php" class="btn-tactile btn-tactile-dark px-3.5 py-1.5 text-xs font-bold">
                        Keluar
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
            <a href="../index.html" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Home
            </a>
            <a href="../prestasi.html" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Prestasi
            </a>
            <a href="../portofolio.html" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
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
            
            <!-- Left Sidebar Column: Student Identity Profile Card -->
            <div class="md:col-span-4 lg:col-span-3">
                <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 md:p-0 md:bg-transparent md:border-0 shadow-xs md:shadow-none space-y-4">
                    
                    <!-- Avatar & Primary Info -->
                    <div class="flex flex-row md:flex-col items-center md:items-start gap-4">
                        <div class="relative shrink-0 w-20 h-20 sm:w-24 sm:h-24 md:w-52 md:h-52">
                            <img 
                                id="student-card-avatar"
                                src="<?= !empty($user['pas_foto']) ? '../' . htmlspecialchars($user['pas_foto']) : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=240&h=240&fit=crop&crop=faces' ?>" 
                                alt="Foto Profil Siswa" 
                                class="w-full h-full rounded-full object-cover border-2 md:border-4 border-slate-300 shadow-xs"
                            >
                        </div>

                        <div class="min-w-0 flex-1 space-y-1">
                            <h1 class="text-lg sm:text-xl md:text-2xl font-black text-slate-900 tracking-tight truncate" id="student-card-name"><?= htmlspecialchars($user['nama']) ?></h1>
                            <div class="text-xs sm:text-sm font-mono text-slate-500 font-bold truncate" id="student-card-handle"><?= htmlspecialchars($user['gmail']) ?></div>
                            <div class="md:hidden pt-1">
                                <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-900 border border-blue-200" id="student-card-stats-mobile"><?= $total_prestasi ?> Prestasi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Button -->
                    <button 
                        type="button" 
                        onclick="openEditProfileModal()" 
                        class="btn-tactile btn-tactile-white w-full py-2.5 text-xs font-bold min-touch-target"
                    >
                        Edit Profil Siswa
                    </button>

                    <!-- Metadata List -->
                    <div class="space-y-2.5 text-xs text-slate-600 font-medium pt-3 border-t border-slate-200">
                        <div class="hidden md:flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            <span id="student-card-stats"><?= $total_prestasi ?> Prestasi Terdaftar</span>
                        </div>
                        <div class="flex items-center gap-2 font-mono">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                            <span class="truncate">NISN: <strong class="text-slate-900" id="student-card-nisn"><?= htmlspecialchars($user['nisn']) ?></strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span id="student-card-kelas" class="truncate"><?= htmlspecialchars($user['kelas']) ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            <span id="student-card-gmail" class="truncate break-all"><?= htmlspecialchars($user['gmail']) ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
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
                            <!-- Tab 1: README.md -->
                            <button 
                                type="button" 
                                id="btn-tab-readme"
                                onclick="PresPorApp.switchDashboardTab('readme')" 
                                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 bg-slate-900 text-white shadow-xs shrink-0 whitespace-nowrap min-touch-target"
                            >
                                <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
                                <span id="student-card-readme-title">siswa / README.md</span>
                            </button>

                            <!-- Tab 2: Pengajuan & Riwayat Prestasi -->
                            <button 
                                type="button" 
                                id="btn-tab-prestasi"
                                onclick="PresPorApp.switchDashboardTab('prestasi')" 
                                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 transition flex items-center gap-1.5 shrink-0 whitespace-nowrap min-touch-target"
                            >
                                <svg class="w-4 h-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Pengajuan &amp; Riwayat Prestasi</span>
                            </button>

                            <!-- Tab 3: Kelola Portofolio Mandiri -->
                            <button 
                                type="button" 
                                id="btn-tab-portofolio"
                                onclick="PresPorApp.switchDashboardTab('portofolio')" 
                                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 transition flex items-center gap-1.5 shrink-0 whitespace-nowrap min-touch-target"
                            >
                                <svg class="w-4 h-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <span>Kelola Portofolio Mandiri</span>
                            </button>
                        </div>

                        <!-- Right: Interactive Workspace Actions Button (Fixed, Never Clipped) -->
                        <div class="shrink-0">
                            <button 
                                type="button" 
                                id="btn-workspace-menu"
                                onclick="PresPorApp.openWorkspaceModal()" 
                                class="btn-tactile btn-tactile-white px-3 py-1.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 text-slate-700 hover:text-slate-900 transition min-touch-target"
                                title="Kelola &amp; Atur Widget Box"
                            >
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                <span class="hidden sm:inline">Atur Widget</span>
                                <span class="sm:hidden">Atur</span>
                            </button>
                        </div>
                    </div>

                    <!-- Window Body: Dynamic Tab Panes -->
                    <div class="p-4 sm:p-6 lg:p-7">
                        
                        <!-- TAB 1: README.MD (MODULAR BENTO BOX SYSTEM) -->
                        <div id="tab-content-readme" class="space-y-5">
                            
                            <!-- Top Bar: Clean Header -->
                            <div class="flex items-center justify-between gap-3 pb-3 border-b-2 border-slate-200">
                                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight" id="student-card-readme-heading">@Ahmad Fauzan</h2>
                                <button 
                                    type="button" 
                                    onclick="PresPorApp.openWorkspaceModal()" 
                                    class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 min-touch-target"
                                >
                                    <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    <span>Tambah Box</span>
                                </button>
                            </div>

                            <!-- Bento Grid Layout Container (Drag & Drop Enabled) -->
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-5" id="bento-grid-container">
                                
                                <!-- Box 1: Biografi & Profil Utama (Span 7) -->
                                <div class="md:col-span-7 bento-card flex flex-col justify-between" id="bento-box-bio" data-bento-id="bio" ondragover="PresPorApp.onBoxDragOver(event, 'bio')" ondragleave="PresPorApp.onBoxDragLeave(event)" ondrop="PresPorApp.onBoxDrop(event, 'bio')">
                                    <div class="bento-header">
                                        <div class="flex items-center gap-2">
                                            <div class="bento-drag-handle" title="Tahan dan geser untuk memindahkan posisi box" draggable="true" ondragstart="PresPorApp.onBoxDragStart(event, 'bio')" ondragend="PresPorApp.onBoxDragEnd(event)">
                                                <svg class="w-4 h-4 text-slate-400 hover:text-slate-700 pointer-events-none" fill="currentColor" viewBox="0 0 20 20"><path d="M7 4a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm6-12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                                            </div>
                                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.toggleBoxEdit('bio')" 
                                                class="text-xs font-bold text-blue-700 hover:text-blue-900 transition min-touch-target px-2 py-0.5 rounded-lg hover:bg-blue-50"
                                                id="btn-edit-box-bio"
                                            >
                                                Edit
                                            </button>
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.deleteBentoBox('bio')" 
                                                class="text-slate-400 hover:text-rose-600 p-1 rounded-lg transition min-touch-target"
                                                title="Hapus Box"
                                                aria-label="Hapus Box Bio"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- View State -->
                                    <div id="bento-bio-view" class="space-y-2">
                                        <div class="space-y-1">
                                            <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight" id="bento-val-name">Ahmad Fauzan</h3>
                                            <div class="text-xs font-bold text-blue-800 bg-blue-50 border border-blue-200 inline-block px-2.5 py-1 rounded-lg" id="bento-val-headline">
                                                Web Technologies &bull; Rekayasa Perangkat Lunak &bull; Desain UI/UX
                                            </div>
                                        </div>
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-1" id="bento-val-bio">
                                            Siswa aktif kejuruan. Membangun portofolio karya nyata dan mengikuti kejuaraan kompetensi dari utilitas desktop hingga antarmuka taktil modern.
                                        </p>
                                    </div>

                                    <!-- Edit State -->
                                    <div id="bento-bio-edit" class="space-y-3 hidden pt-1">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Tampilan</label>
                                            <input type="text" id="input-bento-name" class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600 font-bold min-touch-target">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Bidang Keahlian Utama (Headline)</label>
                                            <input type="text" id="input-bento-headline" class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600 font-bold min-touch-target">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Paragraf Biografi Singkat</label>
                                            <textarea id="input-bento-bio" rows="3" class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
                                        </div>
                                        <div class="flex items-center justify-end gap-2 pt-1">
                                            <button type="button" onclick="PresPorApp.cancelBoxEdit('bio')" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold">Batal</button>
                                            <button type="button" onclick="PresPorApp.saveBioBox()" class="btn-tactile btn-tactile-dark px-4 py-1.5 text-xs font-bold">Simpan Box</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Box 2: Keahlian & Minat Teknologi (Span 5 - Optional Default Hidden) -->
                                <div class="md:col-span-5 bento-card flex flex-col justify-between hidden" id="bento-box-skills" data-bento-id="skills" ondragover="PresPorApp.onBoxDragOver(event, 'skills')" ondragleave="PresPorApp.onBoxDragLeave(event)" ondrop="PresPorApp.onBoxDrop(event, 'skills')">
                                    <div class="bento-header">
                                        <div class="flex items-center gap-2">
                                            <div class="bento-drag-handle" title="Tahan dan geser untuk memindahkan posisi box" draggable="true" ondragstart="PresPorApp.onBoxDragStart(event, 'skills')" ondragend="PresPorApp.onBoxDragEnd(event)">
                                                <svg class="w-4 h-4 text-slate-400 hover:text-slate-700 pointer-events-none" fill="currentColor" viewBox="0 0 20 20"><path d="M7 4a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm6-12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                                            </div>
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.toggleBoxEdit('skills')" 
                                                class="text-xs font-bold text-blue-700 hover:text-blue-900 transition min-touch-target px-2 py-0.5 rounded-lg hover:bg-blue-50"
                                                id="btn-edit-box-skills"
                                            >
                                                Edit
                                            </button>
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.deleteBentoBox('skills')" 
                                                class="text-slate-400 hover:text-rose-600 p-1 rounded-lg transition min-touch-target"
                                                title="Hapus Box"
                                                aria-label="Hapus Box Keahlian"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- View State -->
                                    <div id="bento-skills-view" class="space-y-3">
                                        <div class="flex flex-wrap gap-1.5" id="bento-val-skills-list">
                                            <!-- Injected by app.js -->
                                        </div>
                                    </div>

                                    <!-- Edit State -->
                                    <div id="bento-skills-edit" class="space-y-3 hidden pt-1">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Daftar Keahlian (Klik tanda ✕ untuk menghapus)</label>
                                            <div class="flex flex-wrap gap-1.5 p-2 bg-white rounded-lg border border-slate-300 min-h-[44px]" id="bento-edit-skills-chips">
                                                <!-- Chips with remove button -->
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <input type="text" id="input-bento-new-skill" placeholder="Tambah keahlian baru..." class="flex-1 px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600 min-touch-target">
                                            <button type="button" onclick="PresPorApp.addSkillChip()" class="btn-tactile btn-tactile-dark px-3 py-1.5 text-xs font-bold min-touch-target">+ Tambah</button>
                                        </div>
                                        <div class="flex items-center justify-end gap-2 pt-1">
                                            <button type="button" onclick="PresPorApp.cancelBoxEdit('skills')" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold">Batal</button>
                                            <button type="button" onclick="PresPorApp.saveSkillsBox()" class="btn-tactile btn-tactile-dark px-4 py-1.5 text-xs font-bold">Simpan Box</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Box 3: Kontak & Jejaring Publik (Span 5 - Optional Default Hidden) -->
                                <div class="md:col-span-5 bento-card flex flex-col justify-between hidden" id="bento-box-socials" data-bento-id="socials" ondragover="PresPorApp.onBoxDragOver(event, 'socials')" ondragleave="PresPorApp.onBoxDragLeave(event)" ondrop="PresPorApp.onBoxDrop(event, 'socials')">
                                    <div class="bento-header">
                                        <div class="flex items-center gap-2">
                                            <div class="bento-drag-handle" title="Tahan dan geser untuk memindahkan posisi box" draggable="true" ondragstart="PresPorApp.onBoxDragStart(event, 'socials')" ondragend="PresPorApp.onBoxDragEnd(event)">
                                                <svg class="w-4 h-4 text-slate-400 hover:text-slate-700 pointer-events-none" fill="currentColor" viewBox="0 0 20 20"><path d="M7 4a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm6-12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                                            </div>
                                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.toggleBoxEdit('socials')" 
                                                class="text-xs font-bold text-blue-700 hover:text-blue-900 transition min-touch-target px-2 py-0.5 rounded-lg hover:bg-blue-50"
                                                id="btn-edit-box-socials"
                                            >
                                                Edit
                                            </button>
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.deleteBentoBox('socials')" 
                                                class="text-slate-400 hover:text-rose-600 p-1 rounded-lg transition min-touch-target"
                                                title="Hapus Box"
                                                aria-label="Hapus Box Kontak"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- View State -->
                                    <div id="bento-socials-view" class="space-y-2">
                                        <div class="space-y-1.5 text-xs" id="bento-val-socials-list">
                                            <!-- Injected by app.js -->
                                        </div>
                                    </div>

                                    <!-- Edit State -->
                                    <div id="bento-socials-edit" class="space-y-2 hidden pt-1">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-700">Tautan GitHub</label>
                                            <input type="text" id="input-bento-github" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-700">Tautan LinkedIn</label>
                                            <input type="text" id="input-bento-linkedin" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-700">Email Portofolio</label>
                                            <input type="email" id="input-bento-email" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-700">Website / Demo Pribadi</label>
                                            <input type="text" id="input-bento-website" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600 font-mono">
                                        </div>
                                        <div class="flex items-center justify-end gap-2 pt-1">
                                            <button type="button" onclick="PresPorApp.cancelBoxEdit('socials')" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold">Batal</button>
                                            <button type="button" onclick="PresPorApp.saveSocialsBox()" class="btn-tactile btn-tactile-dark px-4 py-1.5 text-xs font-bold">Simpan Box</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Box 4: Motto & Catatan Portofolio (Span 7 - Optional Default Hidden) -->
                                <div class="md:col-span-7 bento-card flex flex-col justify-between hidden" id="bento-box-quote" data-bento-id="quote" ondragover="PresPorApp.onBoxDragOver(event, 'quote')" ondragleave="PresPorApp.onBoxDragLeave(event)" ondrop="PresPorApp.onBoxDrop(event, 'quote')">
                                    <div class="bento-header">
                                        <div class="flex items-center gap-2">
                                            <div class="bento-drag-handle" title="Tahan dan geser untuk memindahkan posisi box" draggable="true" ondragstart="PresPorApp.onBoxDragStart(event, 'quote')" ondragend="PresPorApp.onBoxDragEnd(event)">
                                                <svg class="w-4 h-4 text-slate-400 hover:text-slate-700 pointer-events-none" fill="currentColor" viewBox="0 0 20 20"><path d="M7 4a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm6-12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                                            </div>
                                            <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.toggleBoxEdit('quote')" 
                                                class="text-xs font-bold text-blue-700 hover:text-blue-900 transition min-touch-target px-2 py-0.5 rounded-lg hover:bg-blue-50"
                                                id="btn-edit-box-quote"
                                            >
                                                Edit
                                            </button>
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.deleteBentoBox('quote')" 
                                                class="text-slate-400 hover:text-rose-600 p-1 rounded-lg transition min-touch-target"
                                                title="Hapus Box"
                                                aria-label="Hapus Box Motto"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- View State -->
                                    <div id="bento-quote-view" class="space-y-2">
                                        <blockquote class="p-3.5 rounded-xl bg-slate-50 border-l-4 border-slate-900 text-xs sm:text-sm text-slate-700 italic font-medium leading-relaxed" id="bento-val-quote">
                                            &ldquo;Membangun aplikasi bermanfaat untuk sekolah dan masyarakat melalui kode yang bersih, efisien, dan teruji.&rdquo;
                                        </blockquote>
                                    </div>

                                    <!-- Edit State -->
                                    <div id="bento-quote-edit" class="space-y-3 hidden pt-1">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Motto atau Catatan Portofolio</label>
                                            <textarea id="input-bento-quote" rows="3" class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
                                        </div>
                                        <div class="flex items-center justify-end gap-2 pt-1">
                                            <button type="button" onclick="PresPorApp.cancelBoxEdit('quote')" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold">Batal</button>
                                            <button type="button" onclick="PresPorApp.saveQuoteBox()" class="btn-tactile btn-tactile-dark px-4 py-1.5 text-xs font-bold">Simpan Box</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Box 5: Sorotan Capaian / Prestasi & Portofolio (Span 12 - Default Active) -->
                                <div class="md:col-span-12 bento-card space-y-4" id="bento-box-capaian" data-bento-id="capaian" ondragover="PresPorApp.onBoxDragOver(event, 'capaian')" ondragleave="PresPorApp.onBoxDragLeave(event)" ondrop="PresPorApp.onBoxDrop(event, 'capaian')">
                                    <div class="bento-header">
                                        <div class="flex items-center gap-2">
                                            <div class="bento-drag-handle" title="Tahan dan geser untuk memindahkan posisi box" draggable="true" ondragstart="PresPorApp.onBoxDragStart(event, 'capaian')" ondragend="PresPorApp.onBoxDragEnd(event)">
                                                <svg class="w-4 h-4 text-slate-400 hover:text-slate-700 pointer-events-none" fill="currentColor" viewBox="0 0 20 20"><path d="M7 4a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm6-12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                                            </div>
                                            <span class="w-2 h-2 rounded-full bg-slate-900"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button 
                                                type="button" 
                                                onclick="PresPorApp.deleteBentoBox('capaian')" 
                                                class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg transition min-touch-target"
                                                title="Hapus Box"
                                                aria-label="Hapus Box Capaian"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Table of Featured Works (Responsive Wrapper) -->
                                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                                        <table class="table-excel text-xs min-w-[520px]">
                                            <thead>
                                                <tr>
                                                    <th>Prestasi / Proyek</th>
                                                    <th>Deskripsi / Tingkat</th>
                                                    <th>Bidang &amp; Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="student-featured-works-rows">
                                                <!-- Injected by app.js -->
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Bottom Links: Clean School Directories -->
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
                                        <span class="text-slate-500 font-medium">Jelajahi karya &amp; prestasi seluruh siswa sekolah:</span>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <a href="../prestasi.html" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold min-touch-target">Direktori Prestasi &rarr;</a>
                                            <a href="../portofolio.html" class="btn-tactile btn-tactile-white px-3 py-1.5 text-xs font-bold min-touch-target">Galeri Portofolio &rarr;</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- TAB 2: PENGAJUAN & RIWAYAT PRESTASI (SIMPLE & FUNGSIONAL) -->
                        <div id="tab-content-prestasi" class="space-y-6 hidden">
                            
                            <!-- Header & Summary Counter -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-slate-200">
                                <div>
                                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Pengajuan &amp; Riwayat Prestasi</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Pantau status kurasi capaian kompetensi dan ajukan sertifikat baru secara mandiri.</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openAddPrestasiModal()" 
                                        class="btn-tactile btn-tactile-dark px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5 min-touch-target"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>+ Ajukan Prestasi Baru</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Prestasi Summary Badges (KPI Row) -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="p-3.5 rounded-xl bg-slate-50 border-2 border-slate-200 flex items-center justify-between">
                                    <div>
                                        <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Diajukan</span>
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
                                        ⏳
                                    </div>
                                </div>
                            </div>

                            <!-- List Riwayat Prestasi Siswa -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between pb-1">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 font-mono">Daftar Prestasi Terdaftar</h3>
                                    <span class="text-[11px] text-slate-500">Klik 'Bukti Piagam' untuk memeriksa dokumen</span>
                                </div>

                                <div class="space-y-2.5" id="student-prestasi-list">
                                    <?php if (count($data_prestasi) === 0): ?>
                                        <div class="py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-2">
                                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center font-bold text-xs">
                                                #
                                            </div>
                                            <h4 class="text-xs font-black text-slate-800">Belum Ada Pengajuan Prestasi</h4>
                                            <p class="text-[11px] text-slate-500 max-w-xs mx-auto">Klik tombol '+ Ajukan Prestasi Baru' di atas untuk mendaftarkan sertifikat kejuaraan Anda.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($data_prestasi as $prestasi): 
                                            $ekstensi = strtolower(pathinfo($prestasi["bukti_prestasi"], PATHINFO_EXTENSION));
                                            $isImg = in_array($ekstensi, ["jpg", "jpeg", "png", "webp"]);
                                            $st = $prestasi["status"] ?? "pending";
                                        ?>
                                            <div class="p-3.5 sm:p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
                                                <div class="space-y-1.5 min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5 flex-wrap">
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700 border border-slate-200">
                                                            Prestasi Siswa
                                                        </span>
                                                        <span class="text-[10px] text-slate-500 font-mono font-bold">
                                                            Tanggal: <?= htmlspecialchars($prestasi["tanggal"]) ?>
                                                        </span>
                                                    </div>
                                                    <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-snug truncate" title="<?= htmlspecialchars($prestasi["prestasi"]) ?>">
                                                        <?= htmlspecialchars($prestasi["prestasi"]) ?>
                                                    </h4>
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0 self-start sm:self-center flex-wrap">
                                                    <?php if ($st === 'valid' || $st === 'validated'): ?>
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Tervalidasi Resmi
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>Menunggu Kurasi
                                                        </span>
                                                    <?php endif; ?>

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

                                                    <form action="../proses/proses_hapus_prestasi.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus prestasi ini?')" class="inline">
                                                        <input type="hidden" name="id_prestasi" value="<?= htmlspecialchars($prestasi["id_prestasi"]) ?>">
                                                        <button type="submit" class="btn-tactile btn-tactile-white text-red-600 border-red-200 hover:bg-red-50 px-2.5 py-1.5 text-xs font-bold min-touch-target">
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
                        <div id="tab-content-portofolio" class="space-y-6 hidden">
                            
                            <!-- Header & Add Button -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-slate-200">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Kelola Portofolio Mandiri</h2>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-blue-100 text-blue-900 border border-blue-300" id="student-porto-count-badge">
                                            <?= $total_portofolio ?> Karya
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">Daftarkan dan publikasikan karya nyata Anda ke galeri portofolio publik sekolah.</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button 
                                        type="button" 
                                        onclick="PresPorApp.openAddPortoModal()" 
                                        class="btn-tactile btn-tactile-dark px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5 min-touch-target"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>+ Tambah Karya Baru</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Portfolio Cards Grid -->
                            <div id="student-portofolio-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php if (count($data_portofolio) === 0): ?>
                                    <div class="col-span-full py-12 px-4 text-center bg-white rounded-2xl border-2 border-dashed border-slate-300 space-y-2">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center font-bold text-xs">
                                            +P
                                        </div>
                                        <h4 class="text-xs font-black text-slate-800">Belum Ada Karya Portofolio</h4>
                                        <p class="text-[11px] text-slate-500 max-w-xs mx-auto">Klik tombol '+ Tambah Karya Baru' di atas untuk mempublikasikan proyek nyata Anda.</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($data_portofolio as $porto): 
                                        $st = $porto["status"] ?? "pending";
                                    ?>
                                        <div class="p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 transition flex flex-col justify-between gap-3 shadow-xs">
                                            <div class="space-y-1.5">
                                                <div class="flex items-center justify-between gap-1 flex-wrap">
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-50 text-blue-800 border border-blue-200">
                                                        Portofolio Siswa
                                                    </span>
                                                    <?php if ($st === 'diterima' || $st === 'valid' || $st === 'validated'): ?>
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                                                            Terverifikasi
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                            Menunggu Kurasi
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <h4 class="text-xs font-black text-slate-900 leading-snug">
                                                    <?= htmlspecialchars($porto["portofolio"]) ?>
                                                </h4>
                                                <?php if (!empty($porto["deskripsi"])): ?>
                                                    <p class="text-[11px] text-slate-500 line-clamp-2">
                                                        <?= htmlspecialchars($porto["deskripsi"]) ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($porto["bukti_portofolio"])): ?>
                                                <div class="pt-2 border-t border-slate-100">
                                                    <a href="<?= htmlspecialchars($porto["bukti_portofolio"]) ?>" target="_blank" class="btn-tactile btn-tactile-white w-full py-1.5 text-center text-xs font-bold block truncate">
                                                        Buka Tautan Karya &rarr;
                                                    </a>
                                                </div>
                                            <?php endif; ?>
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-500">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<!-- Include NISN & Evidence Modals across all pages -->
<!-- Modal Backdrop & Dialog -->
<div id="modal-nisn" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-nisn-title" role="dialog" aria-modal="true">
    <!-- Backdrop Blur with dark overlay -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closeNISNModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border-2 border-slate-300">
            <!-- Modal Header (Hardware Style) -->
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 border border-blue-400 flex items-center justify-center font-black text-sm">
                        ID
                    </div>
                    <div>
                        <h3 class="text-sm font-black leading-tight" id="modal-nisn-title">Kartu Profil &amp; Direktori Siswa</h3>
                        <p class="text-[11px] text-slate-400 font-mono">Verifikasi Resmi Database Sekolah</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeNISNModal()" 
                    class="rounded-full p-2 text-slate-400 hover:text-white hover:bg-slate-800 transition"
                    aria-label="Tutup Jendela"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Content (Dynamically filled by app.js) -->
            <div id="modal-nisn-body" class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-500 text-sm font-medium">
                    Memuat data siswa...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Universal Bukti Sertifikat / Dokumen -->
<div id="modal-evidence" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-evidence-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closeEvidenceModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-3.5 flex items-center justify-between text-white border-b-2 border-slate-800">
                <h3 class="text-sm font-black" id="modal-evidence-title">Verifikasi Dokumen Bukti &amp; Capaian Siswa</h3>
                <button type="button" onclick="PresPorApp.closeEvidenceModal()" class="rounded-full p-1.5 text-slate-400 hover:text-white transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="modal-evidence-body" class="p-6 max-h-[82vh] overflow-y-auto">
                <!-- Content injected via JS -->
            </div>
        </div>
    </div>
</div>

<!-- Dedicated Rich Portfolio Detail Modal (Funimated Hardware Style) -->
<div id="modal-portfolio-detail" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-porto-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closePortfolioDetail()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border-2 border-slate-300">
            <!-- Modal Header -->
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 border border-blue-400 flex items-center justify-center font-black text-xs">
                        PK
                    </div>
                    <div>
                        <h3 class="text-sm font-black leading-tight" id="modal-porto-title">Detail Karya Portofolio Siswa</h3>
                        <p class="text-[11px] text-slate-400 font-mono">Direktori Resmi &bull; Terverifikasi Sekolah</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closePortfolioDetail()" 
                    class="rounded-full p-2 text-slate-400 hover:text-white hover:bg-slate-800 transition" 
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <!-- Modal Body -->
            <div id="modal-porto-body" class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-500 text-sm font-medium">
                    Memuat rincian karya...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Karya Portofolio (Ringkas & Fungsional) -->
<div id="modal-add-porto" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-add-porto-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closeAddPortoModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-2 border-slate-300">
            <!-- Modal Header -->
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 border border-blue-400 flex items-center justify-center font-black text-xs">
                        +P
                    </div>
                    <div>
                        <h3 class="text-sm font-black leading-tight" id="modal-add-porto-title">Tambah Karya Portofolio</h3>
                        <p class="text-[11px] text-slate-400 font-mono">Publikasi ke Direktori Siswa</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeAddPortoModal()" 
                    class="rounded-full p-2 text-slate-400 hover:text-white hover:bg-slate-800 transition min-touch-target" 
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <!-- Modal Form Body -->
            <form id="form-modal-student-porto" action="../proses/proses_portofolio.php" method="POST" class="p-6 space-y-4">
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="input-modal-porto-kategori" class="block text-xs font-bold text-slate-700 mb-1">
                            Kategori Karya
                        </label>
                        <select 
                            id="input-modal-porto-kategori" 
                            name="kategori" 
                            class="w-full px-3 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition min-touch-target"
                        >
                            <option value="Teknologi &amp; Aplikasi">Teknologi &amp; Aplikasi</option>
                            <option value="Desain Grafis &amp; Multimedia">Desain Grafis &amp; Multimedia</option>
                            <option value="Jaringan &amp; Keamanan Sistem">Jaringan &amp; Keamanan</option>
                            <option value="Riset &amp; Inovasi Kejuruan">Riset &amp; Inovasi</option>
                            <option value="Bisnis &amp; Keuangan">Bisnis &amp; Manajemen</option>
                        </select>
                    </div>

                    <div>
                        <label for="input-modal-porto-tipe" class="block text-xs font-bold text-slate-700 mb-1">
                            Format Bukti Karya
                        </label>
                        <select 
                            id="input-modal-porto-tipe" 
                            name="tipe_bukti" 
                            class="w-full px-3 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-bold transition min-touch-target"
                        >
                            <option value="link">Tautan Web / GitHub (Link)</option>
                            <option value="img">Gambar Mockup / Poster (Image)</option>
                            <option value="text">Laporan / Teks (Text)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="input-modal-porto-bukti" class="block text-xs font-bold text-slate-700 mb-1">
                        Tautan Bukti / Berkas URL
                    </label>
                    <input 
                        type="text" 
                        id="input-modal-porto-bukti" 
                        name="bukti_portofolio" 
                        required 
                        placeholder="https://github.com/... atau URL foto karya" 
                        class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-mono transition min-touch-target"
                    >
                </div>

                <div>
                    <label for="input-modal-porto-deskripsi" class="block text-xs font-bold text-slate-700 mb-1">
                        Deskripsi Ringkas Karya
                    </label>
                    <textarea 
                        id="input-modal-porto-deskripsi" 
                        name="deskripsi" 
                        rows="3" 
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

<!-- Modal Tambah Prestasi Baru (Pop-up Center Dialog) -->
<div id="modal-add-prestasi" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-add-prestasi-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closeAddPrestasiModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-2 border-slate-300">
            <!-- Modal Header -->
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 border border-amber-300 flex items-center justify-center font-black text-xs text-slate-900">
                        🏆
                    </div>
                    <div>
                        <h3 class="text-sm font-black leading-tight" id="modal-add-prestasi-title">Ajukan Prestasi Baru</h3>
                        <p class="text-[11px] text-slate-400 font-mono">Verifikasi Sertifikat Resmi</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeAddPrestasiModal()" 
                    class="rounded-full p-2 text-slate-400 hover:text-white hover:bg-slate-800 transition min-touch-target" 
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <!-- Modal Form Body -->
            <form id="form-modal-student-prestasi" action="../proses/proses_prestasi.php" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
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
                        class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 font-mono transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 min-touch-target"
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
                        Kirim Pengajuan Prestasi &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Profil Siswa -->
<div id="modal-edit-profil" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-edit-profil-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeEditProfileModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-3xl border-2 border-slate-300 shadow-2xl overflow-hidden">
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 border border-blue-400 flex items-center justify-center font-black text-xs text-white">
                        👤
                    </div>
                    <div>
                        <h3 class="text-sm font-black leading-tight" id="modal-edit-profil-title">Edit Profil Siswa</h3>
                        <p class="text-[11px] text-slate-400 font-mono">Pembaruan Biodata &amp; Pas Foto</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditProfileModal()" class="rounded-full p-2 text-slate-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="../proses/proses_profil.php" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Siswa Nasional (NISN)</label>
                    <input type="text" value="<?= htmlspecialchars($user["nisn"]) ?>" disabled class="w-full px-3.5 py-2.5 text-xs bg-slate-100 border-2 border-slate-200 rounded-xl text-slate-500 font-mono cursor-not-allowed">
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
                    <input type="file" name="pas_foto" accept="image/jpeg,image/png,image/webp" class="w-full px-3.5 py-2.5 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                    <button type="button" onclick="closeEditProfileModal()" class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold">Batal</button>
                    <button type="submit" class="btn-tactile btn-tactile-dark px-5 py-2 text-xs font-bold">Simpan Perubahan &rarr;</button>
                </div>
            </form>
        </div>
    </div>
        </div>
    </div>
</div>

<!-- Modal: Atur Widget Box Dashboard Profil -->
<div id="modal-workspace-menu" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-workspace-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closeWorkspaceModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-3xl border-2 border-slate-300 shadow-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between text-white border-b-2 border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center font-black text-xs text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black leading-tight" id="modal-workspace-title">Atur Widget Box Dashboard</h3>
                        <p class="text-[11px] text-slate-400">Pilih komponen yang ingin ditampilkan di profil Anda</p>
                    </div>
                </div>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeWorkspaceModal()" 
                    class="rounded-full p-1.5 text-slate-400 hover:text-white hover:bg-slate-800 transition min-touch-target"
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Body: Widget Items List -->
            <div class="p-5 space-y-3 max-h-[60vh] overflow-y-auto" id="workspace-modal-list">
                <!-- Injected dynamically by PresPorApp.renderWorkspaceModalItems() -->
            </div>

            <!-- Modal Footer: Reset & Done -->
            <div class="p-4 bg-slate-50 border-t-2 border-slate-200 flex items-center justify-between gap-3">
                <button 
                    type="button" 
                    onclick="PresPorApp.resetBentoLayout()" 
                    class="text-xs font-bold text-rose-600 hover:text-rose-800 transition flex items-center gap-1.5 min-touch-target px-2.5 py-1.5 rounded-lg hover:bg-rose-50"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Reset Default (Nama &amp; Capaian)</span>
                </button>
                <button 
                    type="button" 
                    onclick="PresPorApp.closeWorkspaceModal()" 
                    class="btn-tactile btn-tactile-dark px-5 py-2 text-xs font-black min-touch-target"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<!-- Core Client-Side Logic & State Store -->
<script src="../assets/js/app.js"></script>
<script>
function openEditProfileModal() {
    const modal = document.getElementById('modal-edit-profil');
    if (modal) modal.classList.remove('hidden');
}
function closeEditProfileModal() {
    const modal = document.getElementById('modal-edit-profil');
    if (modal) modal.classList.add('hidden');
}
</script>
</body>
</html>
