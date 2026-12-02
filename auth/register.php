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
    
    <link rel="stylesheet" href="../assets/css/custom.css?v=<?= filemtime(__DIR__ . '/../assets/css/custom.css') ?>">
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
                <a href="login.php" class="hidden md:inline-flex btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold">
                    Masuk Akun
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
            <a href="login.php" class="btn-tactile btn-tactile-white block w-full py-2.5 text-center text-xs">
                Masuk Akun
            </a>
        </div>
    </div>
</header>

<main class="flex-1 py-6 sm:py-8 flex items-center justify-center">
    <div class="max-w-lg w-full mx-auto px-4">
        <div class="bg-white rounded-2xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-5 text-white text-center border-b-2 border-slate-950">
                <div class="w-11 h-11 rounded-xl bg-blue-600 border-2 border-blue-400 mx-auto flex items-center justify-center font-black text-lg mb-2.5 shadow-sm">
                    P
                </div>
                <h1 class="text-lg sm:text-xl font-black tracking-tight">Registrasi Siswa Baru</h1>
                <p class="text-xs text-slate-300 mt-0.5">Daftarkan akun resmi untuk mengajukan prestasi &amp; karya</p>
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
                        <div data-field-group>
                            <label for="reg-kelas" class="block text-xs font-bold <?= isset($errors['kelas']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">Kelas</label>
                            <input 
                                type="text" 
                                id="reg-kelas" 
                                name="kelas" 
                                list="daftar-kelas-umum"
                                value="<?= htmlspecialchars($old['kelas'] ?? '') ?>"
                                required 
                                placeholder="Contoh: XI PPLG" 
                                oninput="clearFieldError(this)"
                                class="<?= regFieldClass('kelas', $errors) ?>"
                            >
                            <datalist id="daftar-kelas-umum">
                                <option value="X PPLG">
                                <option value="XI PPLG">
                                <option value="XII PPLG">
                                <option value="X TJKT">
                                <option value="XI TJKT">
                                <option value="XII TJKT">
                                <option value="X DKV">
                                <option value="XI DKV">
                                <option value="XII DKV">
                            </datalist>
                            <?php if (isset($errors['kelas'])): ?>
                                <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['kelas']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div data-field-group>
                            <label for="reg-gmail" class="block text-xs font-bold <?= isset($errors['gmail']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                Alamat Email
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

                    <div data-field-group>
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
                            class="<?= regFieldClass('pas_foto', $errors, 'file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-bold file:bg-white file:text-slate-800 hover:file:bg-slate-100 file:cursor-pointer') ?>"
                        >
                        <?php if (isset($errors['pas_foto'])): ?>
                            <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['pas_foto']) ?></p>
                        <?php elseif (!empty($errors)): ?>
                            <p class="text-[11px] text-slate-600 mt-1">Pilih kembali pas foto Anda sebelum mengirim ulang formulir.</p>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div data-field-group>
                            <label for="reg-password" class="block text-xs font-bold <?= isset($errors['password']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                Kata Sandi (Password)
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="reg-password" 
                                    name="password" 
                                    required 
                                    minlength="6"
                                    autocomplete="new-password"
                                    placeholder="Minimal 6 karakter"
                                    oninput="clearFieldError(this)"
                                    class="<?= regFieldClass('password', $errors, 'pr-9') ?>"
                                >
                                <button
                                    type="button"
                                    onclick="togglePasswordVisibility('reg-password', this)"
                                    aria-label="Tampilkan kata sandi"
                                    aria-pressed="false"
                                    class="absolute right-1.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-200/70 transition"
                                >
                                    <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg data-eye-closed class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            <?php if (isset($errors['password'])): ?>
                                <p class="field-err-msg text-[11px] font-bold text-rose-600 mt-1"><?= htmlspecialchars($errors['password']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div data-field-group>
                            <label for="reg-konfirmasi-password" class="block text-xs font-bold <?= isset($errors['konfirmasi_password']) ? 'text-rose-700' : 'text-slate-700' ?> mb-1">
                                Konfirmasi Kata Sandi
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="reg-konfirmasi-password" 
                                    name="konfirmasi_password" 
                                    required 
                                    minlength="6"
                                    autocomplete="new-password"
                                    placeholder="Ulangi kata sandi"
                                    oninput="clearFieldError(this)"
                                    class="<?= regFieldClass('konfirmasi_password', $errors, 'pr-9') ?>"
                                >
                                <button
                                    type="button"
                                    onclick="togglePasswordVisibility('reg-konfirmasi-password', this)"
                                    aria-label="Tampilkan konfirmasi kata sandi"
                                    aria-pressed="false"
                                    class="absolute right-1.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-200/70 transition"
                                >
                                    <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg data-eye-closed class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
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

function clearFieldError(el) {
    el.classList.remove('bg-rose-50', 'border-rose-500', 'focus:border-rose-600', 'text-rose-900', 'placeholder:text-rose-300');
    el.classList.add('bg-slate-50', 'border-slate-300', 'focus:border-blue-600');
    const wrap = el.closest('[data-field-group]') || el.parentElement;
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
