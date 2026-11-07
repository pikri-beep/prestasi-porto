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
    <title>Registrasi Akun Siswa : PresPor</title>
    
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
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="register">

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
                <a href="login.php" class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold">
                    Masuk Akun
                </a>
            </div>
        </div>
    </div>
</header>

<main class="flex-1 py-10 flex items-center justify-center">
    <div class="max-w-lg w-full mx-auto px-4">
        <div class="bg-white rounded-3xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-6 text-white text-center border-b-2 border-slate-950">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 border-2 border-blue-400 mx-auto flex items-center justify-center font-black text-xl mb-3 shadow-sm">
                    P
                </div>
                <h1 class="text-xl font-black tracking-tight">Registrasi Siswa Baru</h1>
                <p class="text-xs text-slate-300 mt-1">Daftarkan akun resmi untuk mengajukan prestasi &amp; karya</p>
            </div>

            <div class="flex border-b-2 border-slate-200 bg-slate-50 text-xs font-bold">
                <a href="login.php" class="flex-1 py-3 text-center border-b-2 border-transparent text-slate-500 hover:text-slate-900 transition">
                    &larr; Masuk Akun
                </a>
                <div class="flex-1 py-3 text-center border-b-2 border-blue-900 text-blue-900 bg-white">
                    Daftar Siswa Baru
                </div>
            </div>

            <div class="p-6">
                <form id="form-register" method="POST" action="../proses/proses_register.php" enctype="multipart/form-data" onsubmit="return validateRegisterForm(event)" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="reg-nisn" class="block text-xs font-bold text-slate-700 mb-1">
                                NISN (10 Digit Angka)
                            </label>
                            <input 
                                type="text" 
                                id="reg-nisn" 
                                name="nisn" 
                                required 
                                pattern="[0-9]{10}"
                                maxlength="10"
                                placeholder="Contoh: 1234567890"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition font-mono"
                            >
                        </div>

                        <div>
                            <label for="reg-nama" class="block text-xs font-bold text-slate-700 mb-1">
                                Nama Lengkap
                            </label>
                            <input 
                                type="text" 
                                id="reg-nama" 
                                name="nama" 
                                required 
                                placeholder="Nama lengkap siswa..."
                                class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="reg-kelas" class="block text-xs font-bold text-slate-700 mb-1">Kelas</label>
                            <input 
                                type="text" 
                                id="reg-kelas" 
                                name="kelas" 
                                required 
                                placeholder="Contoh: XII PPLG 1" 
                                class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition"
                            >
                        </div>

                        <div>
                            <label for="reg-gmail" class="block text-xs font-bold text-slate-700 mb-1">
                                Alamat Gmail / Email
                            </label>
                            <input 
                                type="email" 
                                id="reg-gmail" 
                                name="gmail" 
                                required 
                                placeholder="siswa@gmail.com"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition font-mono"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="reg-alamat" class="block text-xs font-bold text-slate-700 mb-1">
                            Alamat Domisili
                        </label>
                        <textarea 
                            id="reg-alamat" 
                            name="alamat" 
                            rows="2" 
                            required 
                            placeholder="Alamat lengkap tempat tinggal siswa..."
                            class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition"
                        ></textarea>
                    </div>

                    <div>
                        <label for="reg-pas-foto" class="block text-xs font-bold text-slate-700 mb-1">
                            Pas Foto Resmi Siswa (Maks. 2MB - JPG/PNG/WebP)
                        </label>
                        <input 
                            type="file" 
                            id="reg-pas-foto" 
                            name="pas_foto" 
                            accept="image/jpeg,image/png,image/webp"
                            required
                            class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="reg-password" class="block text-xs font-bold text-slate-700 mb-1">
                                Kata Sandi (Password)
                            </label>
                            <input 
                                type="password" 
                                id="reg-password" 
                                name="password" 
                                required 
                                minlength="6"
                                placeholder="Minimal 6 karakter"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition"
                            >
                        </div>

                        <div>
                            <label for="reg-konfirmasi-password" class="block text-xs font-bold text-slate-700 mb-1">
                                Konfirmasi Kata Sandi
                            </label>
                            <input 
                                type="password" 
                                id="reg-konfirmasi-password" 
                                name="konfirmasi_password" 
                                required 
                                minlength="6"
                                placeholder="Ulangi kata sandi"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition"
                            >
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="btn-tactile btn-tactile-dark w-full py-3 text-xs tracking-wider"
                    >
                        Daftarkan Akun Siswa &rarr;
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-500">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<script>
function validateRegisterForm(e) {
    const p1 = document.getElementById('reg-password').value;
    const p2 = document.getElementById('reg-konfirmasi-password').value;
    if (p1 !== p2) {
        alert('Konfirmasi kata sandi tidak cocok!');
        return false;
    }
    return true;
}
</script>
</body>
</html>
