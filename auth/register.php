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

$old = $_SESSION['old_register'] ?? [];
$errors = $_SESSION['register_errors'] ?? [];
unset($_SESSION['old_register'], $_SESSION['register_errors']);

function regFieldClass($field, $errors, $extra = '') {
    $base = "w-full px-3 py-2 text-xs rounded-xl border-2 focus:bg-white focus:outline-none transition";
    if (isset($errors[$field])) {
        return "$base bg-rose-50 border-rose-500 focus:border-rose-600 text-rose-900 placeholder:text-rose-300 $extra";
    }
    return "$base bg-slate-50 border-slate-300 focus:border-blue-600 $extra";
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
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="register">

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
                    Home
                </a>
                <a href="../prestasi.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    Prestasi
                </a>
                <a href="../portofolio.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">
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
        <div class="bg-white rounded-2xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-6 text-white text-center border-b-2 border-slate-950">
                <div class="w-12 h-12 rounded-xl bg-blue-600 border-2 border-blue-400 mx-auto flex items-center justify-center font-black text-xl mb-3 shadow-sm">
                    P
                </div>
                <h1 class="text-xl font-black tracking-tight">Registrasi Siswa Baru</h1>
                <p class="text-xs text-slate-300 mt-1">Daftarkan akun resmi untuk mengajukan prestasi &amp; karya</p>
            </div>

            <div class="flex border-b-2 border-slate-200 bg-slate-50 text-xs font-bold">
                <a href="login.php" class="flex-1 py-3 text-center border-b-2 border-transparent text-slate-600 hover:text-slate-900 transition">
                    Masuk Akun
                </a>
                <div class="flex-1 py-3 text-center border-b-2 border-blue-900 text-blue-900 bg-white">
                    Daftar Siswa Baru
                </div>
            </div>

            <div class="p-6">
                <form id="form-register" method="POST" action="../proses/proses_register.php" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateRegisterForm(event)" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="reg-nisn" class="block text-xs font-bold <?= isset($errors['nisn']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                NISN (10 Digit Angka)
                            </label>
                            <input 
                                type="text" 
                                id="reg-nisn" 
                                name="nisn" 
                                value="<?= htmlspecialchars($old['nisn'] ?? '') ?>"
                                required 
                                pattern="[0-9]{10}"
                                maxlength="10"
                                placeholder="Contoh: 1234567890"
                                oninput="clearFieldError(this)"
                                class="<?= regFieldClass('nisn', $errors, 'font-mono') ?>"
                            >
                            <?php if (isset($errors['nisn'])): ?>
                                <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['nisn']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="reg-nama" class="block text-xs font-bold <?= isset($errors['nama']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                Nama Lengkap
                            </label>
                            <input 
                                type="text" 
                                id="reg-nama" 
                                name="nama" 
                                value="<?= htmlspecialchars($old['nama'] ?? '') ?>"
                                required 
                                placeholder="Nama lengkap siswa..."
                                oninput="clearFieldError(this)"
                                class="<?= regFieldClass('nama', $errors) ?>"
                            >
                            <?php if (isset($errors['nama'])): ?>
                                <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['nama']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="reg-kelas" class="block text-xs font-bold <?= isset($errors['kelas']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">Kelas</label>
                            <input 
                                type="text" 
                                id="reg-kelas" 
                                name="kelas" 
                                value="<?= htmlspecialchars($old['kelas'] ?? '') ?>"
                                required 
                                placeholder="Contoh: XII PPLG 1" 
                                oninput="clearFieldError(this)"
                                class="<?= regFieldClass('kelas', $errors) ?>"
                            >
                            <?php if (isset($errors['kelas'])): ?>
                                <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['kelas']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="reg-gmail" class="block text-xs font-bold <?= isset($errors['gmail']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                Alamat Gmail / Email
                            </label>
                            <input 
                                type="email" 
                                id="reg-gmail" 
                                name="gmail" 
                                value="<?= htmlspecialchars($old['gmail'] ?? '') ?>"
                                required 
                                autocomplete="off"
                                placeholder="siswa@gmail.com"
                                oninput="clearFieldError(this)"
                                class="<?= regFieldClass('gmail', $errors, 'font-mono') ?>"
                            >
                            <?php if (isset($errors['gmail'])): ?>
                                <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['gmail']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <label for="reg-alamat" class="block text-xs font-bold <?= isset($errors['alamat']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                            Alamat Domisili
                        </label>
                        <textarea 
                            id="reg-alamat" 
                            name="alamat" 
                            rows="2" 
                            required 
                            placeholder="Alamat lengkap tempat tinggal siswa..."
                            oninput="clearFieldError(this)"
                            class="<?= regFieldClass('alamat', $errors) ?>"
                        ><?= htmlspecialchars($old['alamat'] ?? '') ?></textarea>
                        <?php if (isset($errors['alamat'])): ?>
                            <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['alamat']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="reg-pas-foto" class="block text-xs font-bold <?= isset($errors['pas_foto']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                            Pas Foto Resmi Siswa (Maks. 2MB - JPG/PNG/WebP)
                        </label>
                        <input 
                            type="file" 
                            id="reg-pas-foto" 
                            name="pas_foto" 
                            accept="image/jpeg,image/png,image/webp"
                            required
                            onchange="clearFieldError(this)"
                            class="<?= regFieldClass('pas_foto', $errors, 'file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300') ?>"
                        >
                        <?php if (isset($errors['pas_foto'])): ?>
                            <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['pas_foto']) ?></p>
                        <?php elseif (!empty($errors)): ?>
                            <p class="text-[11px] text-slate-600 mt-1">Pilih kembali pas foto Anda sebelum mengirim ulang formulir.</p>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="reg-password" class="block text-xs font-bold <?= isset($errors['password']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                Kata Sandi (Password)
                            </label>
                            <input 
                                type="password" 
                                id="reg-password" 
                                name="password" 
                                required 
                                minlength="6"
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                oninput="clearFieldError(this)"
                                class="<?= regFieldClass('password', $errors) ?>"
                            >
                            <?php if (isset($errors['password'])): ?>
                                <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['password']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="reg-konfirmasi-password" class="block text-xs font-bold <?= isset($errors['konfirmasi_password']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                Konfirmasi Kata Sandi
                            </label>
                            <input 
                                type="password" 
                                id="reg-konfirmasi-password" 
                                name="konfirmasi_password" 
                                required 
                                minlength="6"
                                autocomplete="new-password"
                                placeholder="Ulangi kata sandi"
                                oninput="clearFieldError(this)"
                                class="<?= regFieldClass('konfirmasi_password', $errors) ?>"
                            >
                            <p id="err-konfirmasi-password" class="field-err-msg text-[11px] font-bold text-rose-600 mt-1 <?= isset($errors['konfirmasi_password']) ? '' : 'hidden' ?>">
                                <?= htmlspecialchars($errors['konfirmasi_password'] ?? 'Konfirmasi kata sandi tidak cocok.') ?>
                            </p>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="btn-tactile btn-tactile-dark w-full py-3 text-xs tracking-wider"
                    >
                        Daftarkan Akun Siswa
                    </button>
                </form>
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
function clearFieldError(el) {
    el.classList.remove('bg-rose-50', 'border-rose-500', 'focus:border-rose-600', 'text-rose-900', 'placeholder:text-rose-300');
    el.classList.add('bg-slate-50', 'border-slate-300', 'focus:border-blue-600');
    const wrap = el.parentElement;
    if (wrap) {
        const label = wrap.querySelector('label');
        if (label) {
            label.classList.remove('text-rose-700');
            label.classList.add('text-slate-700');
        }
        const err = wrap.querySelector('.field-err-msg');
        if (err) {
            err.classList.add('hidden');
        }
    }
}

function validateRegisterForm(e) {
    const p1 = document.getElementById('reg-password');
    const p2 = document.getElementById('reg-konfirmasi-password');
    const errEl = document.getElementById('err-konfirmasi-password');
    if (p1 && p2 && p1.value !== p2.value) {
        p2.classList.remove('bg-slate-50', 'border-slate-300', 'focus:border-blue-600');
        p2.classList.add('bg-rose-50', 'border-rose-500', 'focus:border-rose-600', 'text-rose-900');
        if (errEl) {
            errEl.textContent = 'Konfirmasi kata sandi tidak cocok.';
            errEl.classList.remove('hidden');
        }
        p2.focus();
        return false;
    }
    return true;
}
</script>
<?php require_once __DIR__ . '/../includes/ui_modals.php'; ?>
</body>
</html>
