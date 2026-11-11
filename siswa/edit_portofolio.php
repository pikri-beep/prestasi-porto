<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$id_portofolio = $_GET["id"] ?? "";

$stmt = $pdo->prepare(
    "SELECT * FROM portofolio WHERE id_portofolio = ? AND id_user = ?"
);

$stmt->execute([$id_portofolio, $_SESSION["id_user"]]);

$portofolio = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$portofolio) {
    die("Data portofolio tidak ditemukan atau bukan milik Anda.");
}

?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portofolio : PresPor</title>
    
    <meta name="description" content="Portal Direktori Resmi Prestasi dan Portofolio Siswa Terverifikasi">
    <meta name="theme-color" content="#1E3A8A">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900">

<header class="sticky top-0 z-40 w-full bg-white border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            <div class="flex items-center gap-3">
                <a href="dashboard.php" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 border-2 border-slate-950 flex items-center justify-center text-white font-black text-sm">
                        P
                    </div>
                    <div>
                        <span class="block text-base font-black text-slate-900 tracking-tight leading-none">PresPor</span>
                        <span class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mt-0.5">Edit Portofolio Karya</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-3">
                <a href="dashboard.php?tab=portofolio" class="btn-tactile btn-tactile-white px-3.5 py-1.5 text-xs font-bold">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</header>

<main class="flex-1 py-10 flex items-center justify-center">
    <div class="max-w-lg w-full mx-auto px-4">
        <div class="bg-white rounded-2xl border-2 border-slate-300 shadow-xl overflow-hidden">
            <div class="bg-slate-900 p-6 text-white text-center border-b-2 border-slate-950">
                <h1 class="text-xl font-black tracking-tight">Edit Karya Portofolio</h1>
                <p class="text-xs text-slate-300 mt-1">Perbarui judul artefak, deskripsi pencapaian, atau perbarui berkas karya Anda</p>
            </div>

            <div class="p-6">
                <form action="../proses/proses_edit_portofolio.php" method="POST" enctype="multipart/form-data" data-ajax-form="true" class="space-y-4">
                    <input type="hidden" name="id_portofolio" value="<?= htmlspecialchars($portofolio["id_portofolio"]) ?>">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Nama Karya Portofolio</label>
                        <input 
                            type="text" 
                            name="portofolio" 
                            value="<?= htmlspecialchars($portofolio["portofolio"]) ?>" 
                            maxlength="200" 
                            required 
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-bold transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Karya</label>
                        <textarea 
                            name="deskripsi" 
                            rows="4" 
                            required 
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-medium transition"
                        ><?= htmlspecialchars($portofolio["deskripsi"]) ?></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bukti Portofolio Saat Ini</label>
                        <?php
                        $buktiVal = $portofolio["bukti_portofolio"];
                        $ekstensi = strtolower(pathinfo($buktiVal, PATHINFO_EXTENSION));
                        $isHttp = str_starts_with($buktiVal, "http://") || str_starts_with($buktiVal, "https://");
                        $isImg = in_array($ekstensi, ["jpg", "jpeg", "png", "webp", "gif"]) || str_contains($buktiVal, "uploads/portofolio");
                        ?>
                        <div class="p-3 bg-slate-100 rounded-xl border border-slate-200">
                            <?php if ($isHttp): ?>
                                <a href="<?= htmlspecialchars($buktiVal) ?>" target="_blank" rel="noopener noreferrer" class="text-blue-700 font-bold text-xs underline underline-offset-2 flex items-center justify-center gap-1.5 truncate">
                                    <span>Tautan: <?= htmlspecialchars($buktiVal) ?></span>
                                </a>
                            <?php elseif ($isImg): 
                                $imgSrc = str_starts_with($buktiVal, "uploads/") ? "../" . $buktiVal : $buktiVal;
                            ?>
                                <img src="<?= htmlspecialchars($imgSrc) ?>" width="480" height="320" class="max-h-40 w-auto rounded-lg border border-slate-300 mx-auto" alt="Bukti Portofolio">
                            <?php else: ?>
                                <p class="text-xs text-slate-600 font-mono text-center truncate"><?= htmlspecialchars($buktiVal) ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ($isHttp): ?>
                            <div class="mt-2.5">
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Perbarui Tautan Bukti (Opsional)</label>
                                <input type="url" name="bukti_portofolio_link" value="<?= htmlspecialchars($buktiVal) ?>" placeholder="https://github.com/..." class="w-full px-3.5 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-mono transition">
                            </div>
                        <?php elseif (!$isImg): ?>
                            <div class="mt-2.5">
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Perbarui Ringkasan Bukti (Opsional)</label>
                                <textarea name="bukti_portofolio_text" rows="2" class="w-full px-3.5 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 transition"><?= htmlspecialchars($buktiVal) ?></textarea>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Berkas Bukti (Opsional - JPG, PNG, WebP, PDF Maks. 5MB)</label>
                        <input 
                            type="file" 
                            name="bukti_portofolio" 
                            accept="image/jpeg,image/png,image/webp,application/pdf"
                            class="w-full px-3.5 py-2 text-xs bg-slate-50 border-2 border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 font-mono transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        >
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-200">
                        <a href="dashboard.php?tab=portofolio" class="btn-tactile btn-tactile-white px-4 py-2 text-xs font-bold">
                            Batal
                        </a>
                        <button type="submit" class="btn-tactile btn-tactile-dark px-5 py-2 text-xs font-bold">
                            Simpan Perubahan
                        </button>
                    </div>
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

<?php require_once __DIR__ . '/../includes/ui_modals.php'; ?>
</body>
</html>
