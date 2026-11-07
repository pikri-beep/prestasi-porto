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
    
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="login">

<header class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-xs border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            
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
            </nav>

            <div class="flex items-center gap-3">
                <a href="register.php" class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold">
                    Daftar Siswa Baru
                </a>
            </div>
        </div>
    </div>
</header>

<main class="flex-1 py-10 flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        <div class="bg-white rounded-3xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-6 text-white text-center border-b-2 border-slate-950">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 border-2 border-blue-400 mx-auto flex items-center justify-center font-black text-xl mb-3 shadow-sm">
                    P
                </div>
                <h1 class="text-xl font-black tracking-tight">Portal Kesiswaan PresPor</h1>
                <p class="text-xs text-slate-300 mt-1">Akses Mandiri Pengelolaan Prestasi &amp; Portofolio</p>
            </div>

            <div class="flex border-b-2 border-slate-200 bg-slate-50 text-xs font-bold">
                <div class="flex-1 py-3 text-center border-b-2 border-blue-900 text-blue-900 bg-white">
                    Masuk Akun
                </div>
                <a href="register.php" class="flex-1 py-3 text-center border-b-2 border-transparent text-slate-500 hover:text-slate-900 transition">
                    Daftar Siswa Baru &rarr;
                </a>
            </div>

            <div class="p-6">
                <div id="auth-panel-login" class="space-y-4">
                    <form id="form-login" method="POST" action="../proses/proses_login.php" class="space-y-4">
                        <div>
                            <label for="login-identifier" class="block text-xs font-bold text-slate-700 mb-1">
                                Nomor NISN atau Alamat Gmail
                            </label>
                            <input 
                                type="text" 
                                id="login-identifier" 
                                name="identifier" 
                                required 
                                placeholder="Contoh: 0067823411 atau email..."
                                class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:outline-none focus:border-blue-600 transition font-mono"
                            >
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label for="login-password" class="block text-xs font-bold text-slate-700">
                                    Kata Sandi (Password)
                                </label>
                                <span class="text-[10px] text-slate-400 font-mono">Standar Kesiswaan</span>
                            </div>
                            <input 
                                type="password" 
                                id="login-password" 
                                name="password" 
                                required 
                                placeholder="Masukkan kata sandi akun..."
                                class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:outline-none focus:border-blue-600 transition"
                            >
                        </div>

                        <button 
                            type="submit" 
                            class="btn-tactile btn-tactile-dark w-full py-3 text-xs tracking-wider"
                        >
                            Masuk ke Dashboard &rarr;
                        </button>
                    </form>

                    <div class="pt-4 border-t-2 border-slate-100 space-y-2">
                        <span class="block text-[11px] font-bold text-slate-400 text-center uppercase tracking-wider">
                            Akses Cepat Pengujian (1-Klik)
                        </span>
                        <div class="grid grid-cols-2 gap-2">
                            <button 
                                type="button" 
                                onclick="fillQuickDemo('1234567891', 'password123')" 
                                class="btn-tactile btn-tactile-white py-2 text-[11px] font-bold"
                            >
                                Isi Demo Siswa
                            </button>
                            <button 
                                type="button" 
                                onclick="fillQuickDemo('admin@gamil.com', 'admin123')" 
                                class="btn-tactile btn-tactile-yellow py-2 text-[11px] font-bold"
                            >
                                Isi Demo Admin
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-500">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<script>
function fillQuickDemo(id, pass) {
    document.getElementById('login-identifier').value = id;
    document.getElementById('login-password').value = pass;
}
</script>
</body>
</html>
