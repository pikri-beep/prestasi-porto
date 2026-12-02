<?php
session_start();
if (isset($_SESSION['id_user'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
        exit;
    } else {
        header("Location: ../siswa/dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun : PresPor</title>
    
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
    
    <link rel="stylesheet" href="../assets/css/custom.css?v=<?= filemtime(__DIR__ . '/../assets/css/custom.css') ?>">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="login">

<header class="sticky top-0 z-40 w-full bg-white border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            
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

            <nav class="hidden md:flex items-center gap-1.5 text-xs font-bold">
                <a href="../index.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Beranda
                </a>
                <a href="../prestasi.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Prestasi
                </a>
                <a href="../portofolio.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Portofolio
                </a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="register.php" class="hidden md:inline-flex btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold">
                    Daftar Siswa Baru
                </a>
                <button 
                    type="button" 
                    onclick="document.getElementById('mobile-menu-drawer')?.classList.toggle('hidden')" 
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
            <a href="../index.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">Beranda</a>
            <a href="../prestasi.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">Prestasi</a>
            <a href="../portofolio.php" class="block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">Portofolio</a>
        </div>
        <div class="pt-2 border-t border-slate-100">
            <a href="register.php" class="btn-tactile btn-tactile-white block w-full py-2.5 text-center text-xs">
                Daftar Siswa Baru
            </a>
        </div>
    </div>
</header>

<main class="flex-1 py-10 flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        <div class="bg-white rounded-2xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-6 text-white text-center border-b-2 border-slate-950">
                <div class="w-12 h-12 rounded-xl bg-blue-600 border-2 border-blue-400 mx-auto flex items-center justify-center font-black text-xl mb-3 shadow-sm">
                    P
                </div>
                <h1 class="text-xl font-black tracking-tight">Portal Kesiswaan PresPor</h1>
                <p class="text-xs text-slate-300 mt-1">Akses Mandiri Pengelolaan Prestasi &amp; Portofolio</p>
            </div>

            <div class="flex border-b-2 border-slate-200 bg-slate-50 text-xs font-bold">
                <div class="flex-1 py-3 text-center border-b-2 border-blue-900 text-blue-900 bg-white">
                    Masuk Akun
                </div>
                <a href="register.php" class="flex-1 py-3 text-center border-b-2 border-transparent text-slate-600 hover:text-slate-900 transition">
                    Daftar Siswa Baru
                </a>
            </div>

            <div class="p-6">
                <div id="auth-panel-login" class="space-y-4">
                    <form id="form-login" method="POST" action="../proses/proses_login.php" data-ajax-form="true" class="space-y-4">
                        <div>
                            <label for="login-identifier" class="block text-xs font-bold text-slate-700 mb-1">
                                NISN atau Alamat Email
                            </label>
                            <input 
                                type="text" 
                                id="login-identifier" 
                                name="identifier" 
                                required 
                                autocomplete="username"
                                placeholder="Contoh: 0067823411 atau email@gmail.com"
                                class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:outline-none focus:border-blue-600 transition font-mono"
                            >
                        </div>

                        <div>
                            <label for="login-password" class="block text-xs font-bold text-slate-700 mb-1">
                                Kata Sandi (Password)
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="login-password" 
                                    name="password" 
                                    required 
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi akun..."
                                    class="w-full pl-3.5 pr-10 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:outline-none focus:border-blue-600 transition"
                                >
                                <button
                                    type="button"
                                    onclick="togglePasswordVisibility('login-password', this)"
                                    aria-label="Tampilkan kata sandi"
                                    aria-pressed="false"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-200/70 transition"
                                >
                                    <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg data-eye-closed class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <button 
                            type="submit" 
                            class="btn-tactile btn-tactile-dark w-full py-3 text-xs tracking-wider"
                        >
                            Masuk ke Dashboard
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-600">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<script>
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const showing = input.type === 'password';
    input.type = showing ? 'text' : 'password';
    btn.setAttribute('aria-pressed', showing ? 'true' : 'false');
    btn.setAttribute('aria-label', showing ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', showing);
    btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !showing);
}
</script>
<?php require_once __DIR__ . '/../includes/ui_modals.php'; ?>
</body>
</html>
