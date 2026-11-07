<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['id_user']);
$userRole   = $_SESSION['role'] ?? $_SESSION['roles'] ?? 'user';
$userName   = $_SESSION['nama'] ?? '';
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Portofolio Digital Siswa : PresPor</title>
    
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
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="portofolio">

<header class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-xs border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            
            <!-- Left: Brand Logo & Title -->
            <div class="flex items-center gap-3">
                <a href="index.php" class="flex items-center gap-2.5 group">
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
                <a href="index.php" class="px-3.5 py-2 rounded-full transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Home
                </a>
                <a href="prestasi.php" class="px-3.5 py-2 rounded-full transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Prestasi
                </a>
                <a href="portofolio.php" class="px-3.5 py-2 rounded-full transition text-blue-900 bg-blue-100 border border-blue-200">
                    Portfolio
                </a>
                
                <span id="nav-role-links" class="flex items-center gap-1"></span>
            </nav>

            <!-- Right: Auth Button -->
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
                        <a href="admin/dashboard.php" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Panel Admin</span>
                        </a>
                        <a href="auth/logout.php" class="btn-tactile btn-tactile-white px-3 py-2 text-xs text-rose-600 hover:text-rose-700">
                            Keluar
                        </a>
                    <?php else: ?>
                        <a href="siswa/dashboard.php" class="btn-tactile btn-tactile-dark px-4 py-2 text-xs flex items-center gap-2">
                            <span>Dashboard Siswa (<?= htmlspecialchars($userName) ?>)</span>
                        </a>
                        <a href="auth/logout.php" class="btn-tactile btn-tactile-white px-3 py-2 text-xs text-rose-600 hover:text-rose-700">
                            Keluar
                        </a>
                    <?php endif; ?>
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
            <a href="index.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Home
            </a>
            <a href="prestasi.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
                Prestasi
            </a>
            <a href="portofolio.php" class="block px-3.5 py-2.5 rounded-xl text-blue-900 bg-blue-100">
                Portfolio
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
        
        <!-- Page Header: Simple & Direct (Matches Prestasi Style) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-slate-200">
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight leading-tight">
                    Direktori Portofolio Siswa
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Daftar rekam karya, proyek kejuruan, dan artefak digital siswa tervalidasi.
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

        <!-- Search Bar with Expandable Filter Button -->
        <div class="space-y-3">
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <!-- Search Slot -->
                <div class="hardware-slot flex items-center px-4 py-2 flex-1 w-full bg-white border-2 border-slate-300">
                    <svg class="w-4 h-4 text-slate-400 shrink-0 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <label for="porto-filter-search" class="sr-only">Cari Portofolio, Nama Siswa, atau NISN</label>
                    <input 
                        type="text" 
                        id="porto-filter-search" 
                        oninput="PresPorApp.filterPortofolio()" 
                        placeholder="Ketik kata kunci portofolio, nama siswa, atau NISN..." 
                        class="w-full py-1 text-xs sm:text-sm font-semibold bg-transparent text-slate-900 placeholder:text-slate-400 focus:outline-none font-mono"
                        autocomplete="off"
                    >
                    <button 
                        type="button" 
                        onclick="PresPorApp.clearPortoSearch()" 
                        id="porto-clear-search-btn"
                        class="text-slate-400 hover:text-slate-600 p-1 hidden"
                        title="Hapus pencarian"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Filter Toggle Button (Click to Expand) -->
                <button 
                    type="button" 
                    id="btn-toggle-porto-filter"
                    onclick="PresPorApp.togglePortoFilterExpand()"
                    class="btn-tactile btn-tactile-white w-full sm:w-auto px-4 py-2 text-xs font-bold inline-flex items-center justify-center gap-2 shrink-0"
                    aria-expanded="false"
                    aria-controls="porto-filter-panel"
                >
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter</span>
                    <span id="porto-filter-active-indicator" class="w-2 h-2 rounded-full bg-blue-600 hidden"></span>
                    <svg id="porto-filter-chevron-icon" class="w-3 h-3 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>

            <!-- Collapsible Filter Panel (Expands when clicked) -->
            <div id="porto-filter-panel" class="hidden bg-white border-2 border-slate-300 rounded-2xl p-4 shadow-xs space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- Filter Kategori / Bidang -->
                    <div>
                        <label for="porto-filter-kategori" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Bidang / Kategori</label>
                        <select 
                            id="porto-filter-kategori" 
                            onchange="PresPorApp.filterPortofolio()"
                            class="w-full px-3 py-2 text-xs font-semibold bg-[#F8FAFC] border-2 border-slate-200 rounded-xl text-slate-800 focus:bg-white focus:border-blue-600 focus:outline-none transition"
                        >
                            <option value="semua">Semua Kategori</option>
                            <option value="Teknologi & Aplikasi">Teknologi &amp; Aplikasi</option>
                            <option value="Desain Grafis & Multimedia">Desain Grafis &amp; Multimedia</option>
                            <option value="Jaringan & Keamanan Sistem">Jaringan &amp; Keamanan Sistem</option>
                            <option value="Bisnis & Keuangan">Bisnis &amp; Keuangan</option>
                        </select>
                    </div>

                    <!-- Filter Kelas -->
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

                    <!-- Filter Format Bukti -->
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
                            <option value="screenshot">Tangkapan Layar</option>
                            <option value="text">Dokumen Laporan</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <span class="font-mono text-slate-500 font-bold" id="porto-filter-status">Semua data ditampilkan</span>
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

        <!-- Portofolio Grid (Card Showcase) -->
        <section class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" id="porto-grid-container">
                <!-- Dynamically populated by app.js -->
            </div>
        </section>
    </div>
</main>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-500">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<!-- Include NISN Modal -->
<div id="modal-nisn" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-nisn-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closeNISNModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl sm:rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-4xl border-2 border-slate-300">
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
            <div id="modal-nisn-body" class="p-4 sm:p-6 space-y-6 max-h-[75vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-500 text-sm font-medium">
                    Memuat data siswa...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dedicated Rich Portfolio Detail Modal (Funimated Hardware Style) -->
<div id="modal-portfolio-detail" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-porto-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closePortfolioDetail()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl sm:rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-3xl border-2 border-slate-300">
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
            <div id="modal-porto-body" class="p-4 sm:p-6 space-y-5 max-h-[80vh] overflow-y-auto">
                <div class="py-8 text-center text-slate-500 text-sm font-medium">
                    Memuat rincian karya...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Universal Bukti Sertifikat / Dokumen -->
<div id="modal-evidence" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-evidence-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="PresPorApp.closeEvidenceModal()"></div>
    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl sm:rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-4xl border-2 border-slate-300">
            <div class="bg-slate-900 px-6 py-3.5 flex items-center justify-between text-white border-b-2 border-slate-800">
                <h3 class="text-sm font-black" id="modal-evidence-title">Verifikasi Dokumen Bukti &amp; Capaian Siswa</h3>
                <button type="button" onclick="PresPorApp.closeEvidenceModal()" class="rounded-full p-1.5 text-slate-400 hover:text-white transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="modal-evidence-body" class="p-4 sm:p-6 max-h-[82vh] overflow-y-auto">
                <!-- Content injected via JS -->
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<!-- Core Client-Side Logic & State Store -->
<script src="assets/js/app.js"></script>
</body>
</html>

