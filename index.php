<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['id_user']);
$userRole   = $_SESSION['role'] ?? $_SESSION['roles'] ?? 'user';
$userName   = $_SESSION['nama'] ?? '';

function getInitialsAvatarSvg($name) {
    $initial = strtoupper(substr(trim($name ?: 'S'), 0, 1));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100"><rect width="100" height="100" fill="#0F172A"/><text x="50%" y="54%" font-family="system-ui, -apple-system, sans-serif" font-weight="900" font-size="44" fill="#F8FAFC" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text></svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PresPor : Portal Prestasi &amp; Portofolio Siswa</title>
    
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
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="home" data-backend="true">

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
                <a href="index.php" class="px-3.5 py-2 rounded-xl transition text-blue-900 bg-blue-100 border border-blue-200">
                    Beranda
                </a>
                <a href="prestasi.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-transparent">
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
            <a href="index.php" class="block px-3.5 py-2.5 rounded-xl text-blue-900 bg-blue-100">
                Beranda
            </a>
            <a href="prestasi.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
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

<main class="flex-1 py-8 sm:py-12 space-y-8 overflow-x-hidden" data-page="home">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <section class="max-w-4xl mx-auto pt-12 pb-2 md:py-6">
            <div class="flex flex-col md:flex-row items-center gap-6 sm:gap-10">
                
                <div class="shrink-0 flex justify-center">
                    <div class="relative inline-flex flex-col items-center select-none" id="pixel-mascot-wrapper">
    <div 
        id="mascot-speech-bubble"
        onclick="PresPorApp.pokeMascot()"
        class="anim-bubble-float absolute -top-11 left-1/2 whitespace-nowrap bg-white border-2 border-slate-900 rounded-xl px-2.5 py-1 text-[11px] font-mono font-bold text-slate-900 shadow-[2px_2px_0px_#0F172A] z-20 cursor-pointer transition transform hover:scale-105"
        title="Klik maskot"
    >
        <span id="mascot-speech-bubble-text"><span class="hidden md:inline">Ketik NISN di sebelah kanan ya!</span><span class="md:hidden">Ketik NISN di bawah ini ya!</span></span>
        <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-white border-b-2 border-r-2 border-slate-900 rotate-45"></span>
    </div>

    <div 
        onclick="PresPorApp.pokeMascot()" 
        class="mascot-frame w-36 h-36 sm:w-44 sm:h-44 rounded-3xl bg-[#EEF2F6] border-2 border-slate-300 p-3.5 flex items-center justify-center shadow-xs cursor-pointer transition-all duration-150 transform hover:border-blue-500 hover:shadow-md active:translate-y-1 active:border-b-2"
        title="Klik maskot PresPor"
        role="button"
        tabindex="0"
        onkeydown="if(event.key==='Enter'||event.key===' ') PresPorApp.pokeMascot()"
    >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-full h-full drop-shadow-xs overflow-visible" style="image-rendering: pixelated; shape-rendering: crispEdges;">
            <g fill="#CBD5E1">
                <rect x="2" y="30" width="28" height="1"/>
                <rect x="4" y="31" width="24" height="1"/>
            </g>

            <g fill="#1E293B">
                <rect x="10" y="7" width="12" height="1"/>
                <rect x="9" y="8" width="14" height="7"/>
                <rect x="8" y="11" width="16" height="5"/>
            </g>
            <g fill="#334155">
                <rect x="10" y="8" width="12" height="1"/>
                <rect x="9" y="9" width="1" height="6"/>
                <rect x="22" y="9" width="1" height="6"/>
            </g>

            <g id="pixel-mascot-figure" class="anim-admin-busy-body">
                
                <g fill="#0F172A">
                    <rect x="14" y="2" width="4" height="1"/>
                    <rect x="11" y="3" width="10" height="1"/>
                    <rect x="8" y="4" width="16" height="1"/>
                    <rect x="10" y="5" width="12" height="1"/>
                    <rect x="11" y="6" width="10" height="1"/>
                </g>
                <g fill="#334155">
                    <rect x="13" y="3" width="6" height="1"/>
                    <rect x="10" y="4" width="12" height="1"/>
                </g>
                <g fill="#F59E0B">
                    <rect x="15" y="3" width="2" height="1"/>
                </g>

                <g class="anim-mascot-tassel">
                    <g fill="#F59E0B">
                        <rect x="7" y="4" width="2" height="1"/>
                        <rect x="7" y="5" width="1" height="2"/>
                    </g>
                    <g fill="#FDE047">
                        <rect x="6" y="7" width="2" height="2"/>
                    </g>
                </g>

                <g fill="#FED7AA">
                    <rect x="11" y="7" width="10" height="1"/>
                    <rect x="10" y="8" width="12" height="6"/>
                    <rect x="11" y="14" width="10" height="1"/>
                </g>

                <g fill="#0F172A">
                    <rect x="9" y="7" width="2" height="4"/>
                    <rect x="21" y="7" width="2" height="4"/>
                </g>

                <g fill="#0F172A">
                    <rect x="11" y="8" width="3" height="1"/>
                    <rect x="18" y="8" width="3" height="1"/>
                    <rect x="10" y="9" width="5" height="1"/>
                    <rect x="17" y="9" width="5" height="1"/>
                    <rect x="10" y="10" width="1" height="2"/>
                    <rect x="14" y="10" width="4" height="1"/>
                    <rect x="21" y="10" width="1" height="2"/>
                    <rect x="10" y="12" width="5" height="1"/>
                    <rect x="17" y="12" width="5" height="1"/>
                </g>

                <g class="anim-mascot-eyes">
                    <g fill="#A5F3FC">
                        <rect x="11" y="10" width="3" height="2"/>
                        <rect x="18" y="10" width="3" height="2"/>
                    </g>
                    <g fill="#0F172A">
                        <rect x="12" y="11" width="2" height="1"/>
                        <rect x="19" y="11" width="2" height="1"/>
                    </g>
                    <g fill="#FFFFFF">
                        <rect x="11" y="10" width="1" height="1"/>
                        <rect x="18" y="10" width="1" height="1"/>
                    </g>
                </g>

                <g fill="#FB7185">
                    <rect x="10" y="13" width="2" height="1"/>
                    <rect x="20" y="13" width="2" height="1"/>
                </g>

                <g fill="#0F172A">
                    <rect x="15" y="13" width="2" height="1"/>
                </g>

                <g fill="#1D4ED8">
                    <rect x="8" y="15" width="16" height="6"/>
                </g>
                <g fill="#1E3A8A">
                    <rect x="8" y="15" width="2" height="6"/>
                    <rect x="22" y="15" width="2" height="6"/>
                    <rect x="11" y="17" width="2" height="4"/>
                    <rect x="19" y="17" width="2" height="4"/>
                </g>
                <g fill="#FFFFFF">
                    <rect x="13" y="15" width="6" height="2"/>
                    <rect x="14" y="17" width="4" height="4"/>
                </g>
                <g fill="#E11D48">
                    <rect x="15" y="16" width="2" height="5"/>
                </g>
            </g>

            <g fill="#0F172A">
                <rect x="10" y="24" width="12" height="6"/>
            </g>
            <g fill="#92400E">
                <rect x="3" y="24" width="7" height="6"/>
            </g>
            <g fill="#B45309">
                <rect x="4" y="24" width="5" height="2"/>
                <rect x="4" y="27" width="5" height="2"/>
            </g>
            <g fill="#FCD34D">
                <rect x="5" y="25" width="3" height="1"/>
                <rect x="5" y="28" width="3" height="1"/>
            </g>
            <g fill="#92400E">
                <rect x="24" y="24" width="4" height="6"/>
            </g>
            <g fill="#B45309">
                <rect x="25" y="24" width="2" height="6"/>
            </g>

            <g fill="#F59E0B">
                <rect x="2" y="21" width="28" height="1"/>
            </g>
            <g fill="#D97706">
                <rect x="2" y="22" width="28" height="1"/>
            </g>
            <g fill="#B45309">
                <rect x="2" y="23" width="28" height="1"/>
            </g>
            <g fill="#78350F">
                <rect x="3" y="24" width="26" height="1"/>
            </g>

            <g fill="#E2E8F0">
                <rect x="4" y="18" width="5" height="3"/>
            </g>
            <g fill="#FFFFFF">
                <rect x="4" y="17" width="5" height="1"/>
                <rect x="4" y="19" width="4" height="1"/>
            </g>
            <g fill="#16A34A">
                <rect x="7" y="17" width="2" height="1"/>
                <rect x="6" y="18" width="1" height="1"/>
            </g>
            <g fill="#3B82F6">
                <rect x="9" y="19" width="2" height="2"/>
            </g>
            <g fill="#EF4444">
                <rect x="9" y="17" width="1" height="2"/>
            </g>
            <g fill="#F59E0B">
                <rect x="10" y="18" width="1" height="1"/>
            </g>

            <g fill="#EA580C">
                <rect x="24" y="18" width="3" height="3"/>
                <rect x="27" y="19" width="1" height="2"/>
            </g>
            <g fill="#451A03">
                <rect x="24" y="18" width="3" height="1"/>
            </g>
            <g class="anim-coffee-steam" fill="#94A3B8">
                <rect x="24" y="15" width="1" height="2"/>
                <rect x="26" y="14" width="1" height="2"/>
            </g>

            <g id="pixel-mascot-laptop">
                <g fill="#334155">
                    <rect x="12" y="20" width="8" height="1"/>
                    <rect x="11" y="21" width="10" height="1"/>
                </g>
                <g fill="#0F172A">
                    <rect x="12" y="16" width="8" height="4"/>
                </g>
                <g fill="#1E293B">
                    <rect x="13" y="17" width="6" height="3"/>
                </g>
                <g class="anim-laptop-glow" fill="#38BDF8">
                    <rect x="15" y="18" width="2" height="1"/>
                    <rect x="15" y="19" width="1" height="1"/>
                </g>
                <g class="anim-laptop-glow" fill="#FFFFFF">
                    <rect x="16" y="18" width="1" height="1"/>
                </g>
            </g>

            <g id="pixel-mascot-hands">
                <g class="anim-typing-left">
                    <g fill="#1D4ED8">
                        <rect x="8" y="19" width="2" height="1"/>
                    </g>
                    <g fill="#FED7AA">
                        <rect x="10" y="19" width="2" height="2"/>
                    </g>
                    <g fill="#FDBA74">
                        <rect x="11" y="20" width="1" height="1"/>
                    </g>
                </g>
                <g class="anim-typing-right">
                    <g fill="#1D4ED8">
                        <rect x="22" y="19" width="2" height="1"/>
                    </g>
                    <g fill="#FED7AA">
                        <rect x="20" y="19" width="2" height="2"/>
                    </g>
                    <g fill="#FDBA74">
                        <rect x="20" y="20" width="1" height="1"/>
                    </g>
                </g>
            </g>
        </svg>
    </div>
</div>
                </div>

                <div class="flex-1 min-w-0 space-y-4 text-center md:text-left">
                    <div class="space-y-1.5">
                        <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                            Sistem Informasi Prestasi &amp; Portofolio Siswa
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-xl">
                            Direktori resmi pencatatan prestasi dan karya siswa terverifikasi.
                        </p>
                    </div>

                    <form onsubmit="event.preventDefault(); PresPorApp.searchNISN(document.getElementById('home-nisn-input').value.trim());" class="space-y-2 pt-1 max-w-xl">
                        <div class="hardware-slot flex flex-col sm:flex-row items-center p-2 sm:pl-4 sm:pr-2 gap-2 bg-white border-2 border-slate-300 shadow-xs rounded-xl">
                            <div class="flex items-center gap-2.5 w-full flex-1 min-w-0">
                                <svg class="w-5 h-5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <label for="home-nisn-input" class="sr-only">Masukkan Nomor NISN atau Nama Siswa</label>
                                <input 
                                    type="text" 
                                    id="home-nisn-input"
                                    placeholder="Cari NISN atau nama siswa..."
                                    class="w-full min-w-0 py-2 text-sm font-semibold bg-transparent text-slate-900 placeholder:text-slate-500 focus:outline-none font-mono"
                                    autocomplete="off"
                                >
                            </div>
                            <button 
                                type="submit" 
                                class="btn-tactile btn-tactile-dark w-full sm:w-auto px-6 py-2.5 text-xs tracking-wider shrink-0"
                            >
                                Cari Siswa
                            </button>
                        </div>

                        
                    </form>
                </div>

            </div>
        </section>

        <section class="space-y-4 pt-4 border-t-2 border-slate-200/80">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-1">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Daftar Prestasi Siswa Terverifikasi</h2>
                    <p class="text-xs text-slate-600">Data resmi capaian kejuaraan dan kompetensi siswa.</p>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <a href="prestasi.php" class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs whitespace-nowrap">
                        Direktori Lengkap
                    </a>
                </div>
            </div>

            <div id="home-prestasi-list" class="w-full">
                <div class="hidden md:block overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white shadow-xs" aria-hidden="true">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th class="w-32 whitespace-nowrap">Tanggal</th>
                                <th class="whitespace-nowrap">Nama Siswa</th>
                                <th class="whitespace-nowrap">Kelas</th>
                                <th>Capaian Prestasi</th>
                                <th class="w-24 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="animate-pulse">
                                <td><div class="h-3.5 w-20 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-28 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-16 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-48 bg-slate-200 rounded"></div></td>
                                <td class="text-center"><div class="h-6 w-14 bg-slate-200 rounded-lg mx-auto"></div></td>
                            </tr>
                            <tr class="animate-pulse">
                                <td><div class="h-3.5 w-20 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-32 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-16 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-40 bg-slate-200 rounded"></div></td>
                                <td class="text-center"><div class="h-6 w-14 bg-slate-200 rounded-lg mx-auto"></div></td>
                            </tr>
                            <tr class="animate-pulse">
                                <td><div class="h-3.5 w-20 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-24 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-16 bg-slate-200 rounded"></div></td>
                                <td><div class="h-3.5 w-44 bg-slate-200 rounded"></div></td>
                                <td class="text-center"><div class="h-6 w-14 bg-slate-200 rounded-lg mx-auto"></div></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="md:hidden divide-y-2 divide-slate-100 rounded-2xl border-2 border-slate-300 bg-white shadow-xs overflow-hidden" aria-hidden="true">
                    <div class="p-4 space-y-2.5 animate-pulse">
                        <div class="h-3 w-20 bg-slate-200 rounded"></div>
                        <div class="h-4 w-48 bg-slate-200 rounded"></div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <div class="h-3 w-32 bg-slate-200 rounded"></div>
                            <div class="h-6 w-14 bg-slate-200 rounded-lg"></div>
                        </div>
                    </div>
                    <div class="p-4 space-y-2.5 animate-pulse">
                        <div class="h-3 w-20 bg-slate-200 rounded"></div>
                        <div class="h-4 w-40 bg-slate-200 rounded"></div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <div class="h-3 w-28 bg-slate-200 rounded"></div>
                            <div class="h-6 w-14 bg-slate-200 rounded-lg"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="home-prestasi-pagination" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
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
