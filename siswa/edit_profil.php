<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$_SESSION["id_user"]]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil : PresPor</title>
    
    <meta name="description" content="Portal Direktori Resmi Prestasi dan Portofolio Siswa Terverifikasi">
    <meta name="theme-color" content="#1E3A8A">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900">

<header class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-xs border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            <div class="flex items-center gap-3">
                <a href="dashboard.php" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-2xl bg-slate-900 border-2 border-slate-950 flex items-center justify-center text-white font-black text-sm">
                        P
                    </div>
                    <div>
                        <span class="block text-base font-black text-slate-900 tracking-tight leading-none">PresPor</span>
                        <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Edit Profil Siswa</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-3">
                <a href="dashboard.php" class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</header>

<main class="flex-1 py-10 flex items-center justify-center">
    <div class="max-w-lg w-full mx-auto px-4">
        <div class="bg-white rounded-3xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-6 text-white text-center border-b-2 border-slate-950">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 border-2 border-blue-400 mx-auto flex items-center justify-center font-black text-xl mb-3 shadow-sm text-white">
                    👤
                </div>
                <h1 class="text-xl font-black tracking-tight">Edit Biodata Siswa</h1>
                <p class="text-xs text-slate-300 mt-1">Perbarui identitas profil, kelas, alamat, dan foto profil Anda</p>
            </div>

            <div class="p-6">
                <form action="../proses/proses_profil.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Siswa Nasional (NISN)</label>
                        <input type="text" value="<?= htmlspecialchars($user["nisn"]) ?>" disabled class="w-full px-3.5 py-2.5 text-xs bg-slate-100 border-2 border-slate-200 rounded-xl text-slate-500 font-mono cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input 
                            type="text" 
                            name="nama" 
                            value="<?= htmlspecialchars($user["nama"]) ?>" 
                            required 
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-bold transition"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kelas</label>
                            <input 
                                type="text" 
                                name="kelas" 
                                value="<?= htmlspecialchars($user["kelas"]) ?>" 
                                required 
                                class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-bold transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email / Gmail</label>
                            <input 
                                type="email" 
                                name="gmail" 
                                value="<?= htmlspecialchars($user["gmail"]) ?>" 
                                required 
                                class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition font-mono"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Domisili</label>
                        <textarea 
                            name="alamat" 
                            rows="2" 
                            required 
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition"
                        ><?= htmlspecialchars($user["alamat"]) ?></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Foto Profil Saat Ini</label>
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200">
                            <?php if (!empty($user["pas_foto"])): ?>
                                <img src="../<?= htmlspecialchars($user["pas_foto"]) ?>" width="64" height="64" class="w-16 h-16 rounded-full object-cover border-2 border-slate-300" alt="Foto Profil">
                            <?php else: ?>
                                <div class="w-16 h-16 rounded-full bg-slate-200 flex items-center justify-center text-slate-400 font-bold text-xl">👤</div>
                            <?php endif; ?>
                            <div class="flex-1 min-w-0">
                                <span class="text-xs text-slate-600 font-medium block">Unggah foto baru jika ingin mengganti:</span>
                                <input 
                                    type="file" 
                                    name="pas_foto" 
                                    accept="image/jpeg,image/png,image/webp"
                                    class="w-full text-xs mt-1 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                        <a href="dashboard.php" class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold">
                            Batal
                        </a>
                        <button type="submit" class="btn-tactile btn-tactile-dark px-5 py-2 text-xs font-bold">
                            Simpan Perubahan &rarr;
                        </button>
                    </div>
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

</body>
</html>
