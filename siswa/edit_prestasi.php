<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$id_prestasi = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id_prestasi || $id_prestasi < 1) {
    die("ID prestasi tidak valid.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM prestasi WHERE id_prestasi = ? AND id_user = ?"
);

$stmt->execute([$id_prestasi, $_SESSION["id_user"]]);

$prestasi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prestasi) {
    die("Data prestasi tidak ditemukan.");
}

?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Prestasi : PresPor</title>
    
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
                        <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-0.5">Edit Prestasi Siswa</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-3">
                <a href="dashboard.php?tab=prestasi" class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold">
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
                <div class="w-12 h-12 rounded-2xl bg-amber-500 border-2 border-amber-300 mx-auto flex items-center justify-center font-black text-xl mb-3 shadow-sm text-slate-950">
                    🏆
                </div>
                <h1 class="text-xl font-black tracking-tight">Edit Data Prestasi</h1>
                <p class="text-xs text-slate-300 mt-1">Perbarui judul capaian, tanggal, atau perbarui lampiran bukti sertifikat</p>
            </div>

            <div class="p-6">
                <form action="../proses/proses_edit_prestasi.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="id_prestasi" value="<?= htmlspecialchars($prestasi["id_prestasi"]) ?>">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kejuaraan / Capaian Prestasi</label>
                        <input 
                            type="text" 
                            name="prestasi" 
                            value="<?= htmlspecialchars($prestasi["prestasi"]) ?>" 
                            maxlength="200" 
                            required 
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-bold transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Capaian</label>
                        <input 
                            type="date" 
                            name="tanggal" 
                            value="<?= htmlspecialchars($prestasi["tanggal"]) ?>" 
                            required 
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-bold transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bukti Berkas Saat Ini</label>
                        <?php
                        $ekstensi = strtolower(pathinfo($prestasi["bukti_prestasi"], PATHINFO_EXTENSION));
                        ?>
                        <div class="p-3 bg-slate-100 rounded-xl border border-slate-200">
                            <?php if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"])): ?>
                                <img src="../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>" class="max-h-40 rounded-lg border border-slate-300 mx-auto" alt="Bukti Prestasi">
                            <?php else: ?>
                                <a href="../<?= htmlspecialchars($prestasi["bukti_prestasi"]) ?>" target="_blank" class="text-blue-700 font-bold text-xs underline underline-offset-2 flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Buka Dokumen PDF Piagam
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Berkas Bukti (Opsional - JPG, PNG, WebP, PDF Maks. 5MB)</label>
                        <input 
                            type="file" 
                            name="bukti_prestasi" 
                            accept="image/jpeg,image/png,image/webp,application/pdf"
                            class="w-full px-3.5 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-mono transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        >
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                        <a href="dashboard.php?tab=prestasi" class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold">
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
