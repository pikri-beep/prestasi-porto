<?php
require_once "../functions/auth.php";
cekAdmin();
require_once "../config/database.php";

$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$_SESSION["id_user"]]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrator Kesiswaan : PresPor</title>
    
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
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="admin">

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
                <!-- Compact Testing Switcher -->
                <div class="hidden sm:inline-flex items-center rounded-full bg-slate-100 p-0.5 border border-slate-200 text-[11px]">
                    <button type="button" onclick="PresPorApp.switchRole('guest')" id="role-btn-guest" class="role-switch-btn px-2.5 py-1 rounded-full font-bold text-slate-500 hover:text-slate-900 transition">Tamu</button>
                    <button type="button" onclick="PresPorApp.switchRole('user')" id="role-btn-user" class="role-switch-btn px-2.5 py-1 rounded-full font-bold text-slate-500 hover:text-slate-900 transition">Siswa</button>
                    <button type="button" onclick="PresPorApp.switchRole('admin')" id="role-btn-admin" class="role-switch-btn px-2.5 py-1 rounded-full font-bold text-slate-500 hover:text-slate-900 transition">Admin</button>
                </div>

                <div id="nav-auth-container" class="hidden md:flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-700"><?= htmlspecialchars($admin['nama'] ?? 'Admin') ?></span>
                    <a href="../auth/logout.php" class="btn-tactile btn-tactile-dark px-3 py-1.5 text-xs">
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

        <!-- Mobile Simulation Switcher -->
        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-slate-600">
            <span>Simulasi:</span>
            <div class="inline-flex items-center rounded-full bg-slate-100 p-0.5 border border-slate-200 text-[11px]">
                <button type="button" onclick="PresPorApp.switchRole('guest')" class="px-2 py-0.5 rounded-full">Tamu</button>
                <button type="button" onclick="PresPorApp.switchRole('user')" class="px-2 py-0.5 rounded-full">Siswa</button>
                <button type="button" onclick="PresPorApp.switchRole('admin')" class="px-2 py-0.5 rounded-full">Admin</button>
            </div>
        </div>

        <div class="pt-2 border-t border-slate-100" id="mobile-auth-container">
            <a href="../auth/login.html" class="btn-tactile btn-tactile-dark block w-full py-2.5 text-center text-xs">
                Masuk / Registrasi Akun
            </a>
        </div>
    </div>
</header>

<main class="flex-1 py-8" data-page="admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Corporate Identity Header -->
        <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-xs border border-slate-800 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-600 border border-blue-500 flex items-center justify-center font-black text-lg shrink-0">
                    ADM
                </div>
                <div>
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-blue-900/60 border border-blue-700 text-blue-200 text-[11px] font-semibold mb-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Otoritas Pengelola Kesiswaan</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">Pusat Kendali Administrasi Kesiswaan</h1>
                    <p class="text-xs text-slate-400">Verifikasi berkas kurasi prestasi, manajemen master data siswa, dan publikasi warta sekolah.</p>
                </div>
            </div>

            <div class="flex items-center gap-3 bg-slate-800/80 px-4 py-2.5 rounded-xl border border-slate-700 text-xs">
                <div class="text-right">
                    <div class="font-bold text-white leading-tight"><?= htmlspecialchars($admin['nama'] ?? 'Admin Kesiswaan') ?></div>
                    <div class="text-[11px] text-slate-400 font-mono">NISN/ID: <?= htmlspecialchars($admin['nisn'] ?? $admin['id_user']) ?> &bull; Administrator</div>
                </div>
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div>
            </div>
        </div>

        <!-- 4 Corporate KPI Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border-2 border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Menunggu Kurasi</span>
                    <span class="text-2xl font-extrabold text-amber-600" id="admin-kpi-pending">0</span>
                    <span class="block text-[11px] text-slate-400 mt-0.5 font-medium">Perlu tindakan validasi</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border-2 border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Siswa Aktif</span>
                    <span class="text-2xl font-extrabold text-slate-900" id="admin-kpi-siswa">0</span>
                    <span class="block text-[11px] text-slate-400 mt-0.5 font-medium">Master user terdaftar</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border-2 border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Prestasi Terdata</span>
                    <span class="text-2xl font-extrabold text-slate-900" id="admin-kpi-prestasi">0</span>
                    <span class="block text-[11px] text-slate-400 mt-0.5 font-medium">Rekap sertifikat resmi</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border-2 border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Warta & Pengumuman</span>
                    <span class="text-2xl font-extrabold text-slate-900" id="admin-kpi-berita">0</span>
                    <span class="block text-[11px] text-slate-400 mt-0.5 font-medium">Buletin sekolah aktif</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 border border-purple-200 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
            </div>
        </div>

        <!-- Corporate Sub-Nav Navigation Tabs -->
        <div class="border-b-2 border-slate-200">
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <button 
                    type="button" 
                    id="btn-admin-kurasi" 
                    onclick="PresPorApp.switchAdminTab('kurasi')" 
                    class="px-4 py-2.5 text-xs font-bold rounded-xl transition flex items-center gap-2 shrink-0 bg-slate-900 text-white"
                >
                    <span>Kurasi Prestasi Siswa</span>
                    <span id="admin-badge-kurasi-pending" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400 text-slate-950">0</span>
                </button>
                <button 
                    type="button" 
                    id="btn-admin-siswa" 
                    onclick="PresPorApp.switchAdminTab('siswa')" 
                    class="px-4 py-2.5 text-xs font-bold rounded-xl transition flex items-center gap-2 shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100"
                >
                    <span>Master Data Siswa</span>
                    <span id="admin-badge-siswa-count" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-200 text-slate-700">0</span>
                </button>
                <button 
                    type="button" 
                    id="btn-admin-berita" 
                    onclick="PresPorApp.switchAdminTab('berita')" 
                    class="px-4 py-2.5 text-xs font-bold rounded-xl transition flex items-center gap-2 shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100"
                >
                    <span>Warta &amp; Pengumuman</span>
                    <span id="admin-badge-berita-count" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-200 text-slate-700">0</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: KURASI PRESTASI -->
        <div id="admin-tab-kurasi" class="space-y-4">
            <div class="bg-white rounded-2xl border-2 border-slate-200 shadow-xs overflow-hidden">
                <!-- Toolbar Kurasi -->
                <div class="p-4 bg-slate-50 border-b-2 border-slate-200 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 max-w-2xl">
                        <!-- Search Bar -->
                        <div class="relative flex-1">
                            <input 
                                type="text" 
                                id="admin-search-prestasi" 
                                oninput="PresPorApp.renderAdminPrestasiTable()" 
                                placeholder="Cari nama siswa, NISN, atau judul prestasi..." 
                                class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border-2 border-slate-200 focus:outline-none focus:border-slate-800 bg-white"
                            >
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <!-- Status Filter -->
                        <div class="w-full sm:w-48">
                            <select 
                                id="admin-filter-status" 
                                onchange="PresPorApp.renderAdminPrestasiTable()" 
                                class="w-full px-3 py-2 text-xs rounded-xl border-2 border-slate-200 focus:outline-none focus:border-slate-800 bg-white font-medium"
                            >
                                <option value="semua">Semua Status</option>
                                <option value="pending">Menunggu Kurasi</option>
                                <option value="validated">Tervalidasi (ACC)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="text-xs text-slate-500 font-medium shrink-0">
                        Menampilkan <span id="admin-prestasi-count" class="font-bold text-slate-900">0</span> berkas
                    </div>
                </div>

                <!-- Corporate Table Kurasi -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse table-corporate">
                        <thead>
                            <tr>
                                <th class="w-16">ID</th>
                                <th>Siswa</th>
                                <th>Prestasi &amp; Bidang</th>
                                <th>Bukti Sertifikat</th>
                                <th>Status</th>
                                <th class="text-right w-44">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody id="admin-prestasi-tbody">
                            <!-- Populated by app.js -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: MASTER DATA SISWA -->
        <div id="admin-tab-siswa" class="hidden space-y-4">
            <div class="bg-white rounded-2xl border-2 border-slate-200 shadow-xs overflow-hidden">
                <!-- Toolbar Siswa -->
                <div class="p-4 bg-slate-50 border-b-2 border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="relative flex-1 max-w-md">
                        <input 
                            type="text" 
                            id="admin-search-siswa" 
                            oninput="PresPorApp.renderAdminSiswaTable()" 
                            placeholder="Cari nama siswa, NISN, atau kelas..." 
                            class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border-2 border-slate-200 focus:outline-none focus:border-slate-800 bg-white"
                        >
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <div class="flex items-center gap-3 justify-between sm:justify-end">
                        <span class="text-xs text-slate-500 font-medium">
                            Total <span id="admin-siswa-count" class="font-bold text-slate-900">0</span> siswa
                        </span>
                        <button 
                            type="button" 
                            onclick="PresPorApp.openDrawerSiswa()" 
                            class="btn-tactile btn-tactile-dark px-3.5 py-2 text-xs flex items-center gap-1.5"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Siswa Baru</span>
                        </button>
                    </div>
                </div>

                <!-- Corporate Table Siswa -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse table-corporate">
                        <thead>
                            <tr>
                                <th>Profil Siswa</th>
                                <th class="w-32">NISN</th>
                                <th class="w-32">Kelas</th>
                                <th>Akun Gmail</th>
                                <th>Alamat / Domisili</th>
                                <th class="text-right w-44">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody id="admin-siswa-tbody">
                            <!-- Populated by app.js -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 3: WARTA & PENGUMUMAN -->
        <div id="admin-tab-berita" class="hidden space-y-4">
            <div class="bg-white rounded-2xl border-2 border-slate-200 shadow-xs overflow-hidden">
                <!-- Toolbar Berita -->
                <div class="p-4 bg-slate-50 border-b-2 border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="relative flex-1 max-w-md">
                        <input 
                            type="text" 
                            id="admin-search-berita" 
                            oninput="PresPorApp.renderAdminBeritaList()" 
                            placeholder="Cari judul warta atau rilis berita..." 
                            class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border-2 border-slate-200 focus:outline-none focus:border-slate-800 bg-white"
                        >
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <div class="flex items-center gap-3 justify-between sm:justify-end">
                        <span class="text-xs text-slate-500 font-medium">
                            Total <span id="admin-berita-count" class="font-bold text-slate-900">0</span> warta
                        </span>
                        <button 
                            type="button" 
                            onclick="PresPorApp.openDrawerBerita()" 
                            class="btn-tactile btn-tactile-dark px-3.5 py-2 text-xs flex items-center gap-1.5"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Terbitkan Warta Baru</span>
                        </button>
                    </div>
                </div>

                <!-- List Berita High Density -->
                <div class="p-4 sm:p-6 space-y-3" id="admin-berita-list">
                    <!-- Populated by app.js -->
                </div>
            </div>
        </div>

    </div>
</main>

<!-- SLIDE-OVER DRAWER BACKDROP -->
<div id="admin-drawer-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs drawer-backdrop z-50 transition-opacity" onclick="PresPorApp.closeAllAdminDrawers()"></div>

<!-- SLIDE-OVER DRAWER 1: FORM SISWA (CREATE & EDIT) -->
<div id="admin-drawer-siswa" class="fixed inset-y-0 right-0 w-full max-w-md bg-white z-50 shadow-2xl drawer-panel flex flex-col border-l-2 border-slate-300">
    <!-- Drawer Header -->
    <div class="p-5 bg-slate-900 text-white flex items-center justify-between border-b-2 border-slate-800">
        <div>
            <h3 id="admin-drawer-siswa-title" class="text-sm font-black">Tambah Siswa Baru</h3>
            <p class="text-[11px] text-slate-400">Master database pengguna kesiswaan</p>
        </div>
        <button 
            type="button" 
            onclick="PresPorApp.closeDrawerSiswa()" 
            class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition"
            aria-label="Tutup form"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Drawer Body -->
    <div class="p-6 overflow-y-auto flex-1">
        <form id="admin-form-siswa" onsubmit="PresPorApp.handleAdminSaveSiswa(event)" class="space-y-4">
            <input type="hidden" name="id_user" id="admin-siswa-id">

            <div>
                <label for="admin-siswa-nisn" class="block text-xs font-bold text-slate-700 mb-1">
                    Nomor Induk Siswa Nasional (NISN) <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-siswa-nisn" 
                    name="nisn" 
                    required 
                    placeholder="Contoh: 0078912345" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
            </div>

            <div>
                <label for="admin-siswa-nama" class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Lengkap Siswa <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-siswa-nama" 
                    name="nama" 
                    required 
                    placeholder="Nama lengkap sesuai rapor" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                >
            </div>

            <div>
                <label for="admin-siswa-kelas" class="block text-xs font-bold text-slate-700 mb-1">
                    Kelas / Rombel <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-siswa-kelas" 
                    name="kelas" 
                    required 
                    placeholder="Contoh: XII IPA 1 atau XI DKV 2" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                >
            </div>

            <div>
                <label for="admin-siswa-gmail" class="block text-xs font-bold text-slate-700 mb-1">
                    Alamat Email (Gmail) <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="email" 
                    id="admin-siswa-gmail" 
                    name="gmail" 
                    required 
                    placeholder="siswa@gmail.com" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
            </div>

            <div>
                <label for="admin-siswa-alamat" class="block text-xs font-bold text-slate-700 mb-1">
                    Alamat Domisili Siswa <span class="text-rose-500">*</span>
                </label>
                <textarea 
                    id="admin-siswa-alamat" 
                    name="alamat" 
                    rows="2" 
                    required 
                    placeholder="Alamat tempat tinggal siswa saat ini" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                ></textarea>
            </div>

            <div>
                <label for="admin-siswa-foto" class="block text-xs font-bold text-slate-700 mb-1">
                    URL Pas Foto Resmi (Opsional)
                </label>
                <input 
                    type="url" 
                    id="admin-siswa-foto" 
                    name="pas_foto" 
                    placeholder="https://images.unsplash.com/..." 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl text-slate-600 font-mono"
                >
            </div>

            <div>
                <label for="admin-siswa-password" class="block text-xs font-bold text-slate-700 mb-1">
                    Kata Sandi Akun
                </label>
                <input 
                    type="password" 
                    id="admin-siswa-password" 
                    name="password" 
                    placeholder="Kosongkan untuk gunakan bawaan (siswa123)" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
                <p class="text-[10px] text-slate-400 mt-1">Jika edit, kosongkan jika tidak ingin mengubah kata sandi.</p>
            </div>

            <div class="pt-4 flex items-center justify-end gap-2.5 border-t border-slate-100">
                <button 
                    type="button" 
                    onclick="PresPorApp.closeDrawerSiswa()" 
                    class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    id="admin-drawer-siswa-submit" 
                    class="btn-tactile btn-tactile-dark px-4 py-2 text-xs"
                >
                    Simpan Data Siswa
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SLIDE-OVER DRAWER 2: FORM WARTA & PENGUMUMAN -->
<div id="admin-drawer-berita" class="fixed inset-y-0 right-0 w-full max-w-md bg-white z-50 shadow-2xl drawer-panel flex flex-col border-l-2 border-slate-300">
    <!-- Drawer Header -->
    <div class="p-5 bg-slate-900 text-white flex items-center justify-between border-b-2 border-slate-800">
        <div>
            <h3 class="text-sm font-black">Terbitkan Warta &amp; Pengumuman</h3>
            <p class="text-[11px] text-slate-400">Rilis buletin resmi ke halaman depan portal</p>
        </div>
        <button 
            type="button" 
            onclick="PresPorApp.closeDrawerBerita()" 
            class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition"
            aria-label="Tutup form"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Drawer Body -->
    <div class="p-6 overflow-y-auto flex-1">
        <form id="admin-form-berita" onsubmit="PresPorApp.handleAdminSaveBerita(event)" class="space-y-4">
            <div>
                <label for="admin-berita-judul" class="block text-xs font-bold text-slate-700 mb-1">
                    Judul Warta / Pengumuman <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-berita-judul" 
                    name="judul" 
                    required 
                    placeholder="Contoh: Rekapitulasi Juara FLS2N Tingkat Nasional 2026" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                >
            </div>

            <div>
                <label for="admin-berita-kategori" class="block text-xs font-bold text-slate-700 mb-1">
                    Kategori Buletin <span class="text-rose-500">*</span>
                </label>
                <select 
                    id="admin-berita-kategori" 
                    name="kategori" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-medium"
                >
                    <option value="Akademik">Akademik &amp; Sains</option>
                    <option value="Olahraga">Olahraga &amp; Atletik</option>
                    <option value="Seni &amp; Budaya">Seni &amp; Budaya</option>
                    <option value="Keorganisasian">Keorganisasian &amp; Ekstrakurikuler</option>
                    <option value="Pengumuman Sekolah">Pengumuman Resmi Sekolah</option>
                </select>
            </div>

            <div>
                <label for="admin-berita-isi" class="block text-xs font-bold text-slate-700 mb-1">
                    Isi &amp; Rincian Pengumuman <span class="text-rose-500">*</span>
                </label>
                <textarea 
                    id="admin-berita-isi" 
                    name="isi" 
                    rows="5" 
                    required 
                    placeholder="Tuliskan berita atau arahan resmi secara jelas..." 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                ></textarea>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                <label class="flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer">
                    <input 
                        type="checkbox" 
                        id="admin-berita-trending" 
                        name="trending" 
                        class="w-4 h-4 rounded text-blue-600 border-slate-300 focus:ring-blue-500"
                    >
                    <span>Sematkan sebagai Berita Pilihan / Trending</span>
                </label>
                <p class="text-[10px] text-slate-400 mt-1 pl-6">Akan muncul dengan badge sorotan di halaman Beranda portal.</p>
            </div>

            <div class="pt-4 flex items-center justify-end gap-2.5 border-t border-slate-100">
                <button 
                    type="button" 
                    onclick="PresPorApp.closeDrawerBerita()" 
                    class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="btn-tactile btn-tactile-dark px-4 py-2 text-xs"
                >
                    Terbitkan Warta
                </button>
            </div>
        </form>
    </div>
</div>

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

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<!-- Core Client-Side Logic & State Store -->
<script src="../assets/js/app.js"></script>
</body>
</html>
