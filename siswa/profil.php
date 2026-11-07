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
    <title>Profil Saya : PresPor</title>
    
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
                        <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Profil Siswa</span>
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
    <div class="max-w-md w-full mx-auto px-4">
        <div class="bg-white rounded-3xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-6 text-white text-center border-b-2 border-slate-950">
                <div class="relative w-24 h-24 mx-auto mb-3">
                    <?php if (!empty($user["pas_foto"])): ?>
                        <img src="../<?= htmlspecialchars($user["pas_foto"]) ?>" alt="Foto Profil" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md mx-auto">
                    <?php else: ?>
                        <div class="w-24 h-24 rounded-full bg-slate-800 border-4 border-slate-700 flex items-center justify-center text-3xl mx-auto">👤</div>
                    <?php endif; ?>
                </div>
                <h1 class="text-xl font-black tracking-tight"><?= htmlspecialchars($user["nama"]) ?></h1>
                <p class="text-xs text-slate-300 mt-0.5 font-mono">NISN: <?= htmlspecialchars($user["nisn"]) ?></p>
            </div>

            <div class="p-6 space-y-4 text-xs font-medium text-slate-700">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <span class="text-slate-400 font-bold uppercase tracking-wider">Kelas</span>
                    <span class="font-bold text-slate-900"><?= htmlspecialchars($user["kelas"]) ?></span>
                </div>
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <span class="text-slate-400 font-bold uppercase tracking-wider">Email</span>
                    <span class="font-mono text-slate-900"><?= htmlspecialchars($user["gmail"]) ?></span>
                </div>
                <div class="pb-2 border-b border-slate-100">
                    <span class="text-slate-400 font-bold uppercase tracking-wider block mb-1">Alamat</span>
                    <p class="text-slate-800 leading-relaxed"><?= htmlspecialchars($user["alamat"]) ?></p>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <a href="edit_profil.php" class="btn-tactile btn-tactile-dark flex-1 py-2.5 text-center text-xs font-bold">
                        Edit Profil Siswa &rarr;
                    </a>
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

</body>
</html>
