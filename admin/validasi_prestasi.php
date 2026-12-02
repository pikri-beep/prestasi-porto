<?php
require_once "../functions/auth.php";
cekAdmin();
require_once "../config/database.php";

$id_prestasi = (int)($_GET["id"] ?? 0);
if ($id_prestasi <= 0) {
    header("Location: dashboard.php?tab=kurasi");
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, u.nisn as u_nisn, u.nama as u_nama, u.kelas as u_kelas, u.gmail, u.alamat, u.pas_foto as u_foto
    FROM prestasi p
    LEFT JOIN users u ON p.id_user = u.id_user
    WHERE p.id_prestasi = ?
");
$stmt->execute([$id_prestasi]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header("Location: dashboard.php?tab=kurasi&error=" . urlencode("Data prestasi tidak ditemukan."));
    exit;
}

$nisn = $item['nisn'] ?: $item['u_nisn'];
$nama = $item['nama'] ?: $item['u_nama'];
$kelas = $item['kelas'] ?: $item['u_kelas'];
$status = $item['status'] ?? 'pending';
$isApproved = ($status === 'diterima' || $status === 'valid');
$isRejected = ($status === 'ditolak');
$bukti = $item['bukti_prestasi'] ?? '';
$isImage = preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $bukti) || str_starts_with($bukti, 'data:image');
$adminNama = $_SESSION['nama'] ?? 'Administrator';

function formatTanggalAdmin($rawDate) {
    $str = trim((string)$rawDate);
    if ($str === '') return '-';
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $str, $m)) {
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $mIdx = (int)$m[2];
        if (isset($bulan[$mIdx])) {
            return $m[3] . ' ' . $bulan[$mIdx] . ' ' . $m[1];
        }
    }
    return $str;
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Prestasi : PresPor</title>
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
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="../assets/css/custom.css?v=<?= filemtime(__DIR__ . '/../assets/css/custom.css') ?>">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900">

    <header class="sticky top-0 z-40 w-full bg-white border-b-2 border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="../index.php" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 border-2 border-slate-950 text-white flex items-center justify-center font-black text-sm">
                        P
                    </div>
                    <div>
                        <span class="block text-base font-black text-slate-900 tracking-tight leading-none">PresPor</span>
                        <span class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mt-0.5">Admin Kurator</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1.5 text-xs font-bold">
                    <a href="../index.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">Beranda</a>
                    <a href="../prestasi.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">Prestasi</a>
                    <a href="../portofolio.php" class="px-3.5 py-2 rounded-xl transition text-slate-600 hover:text-slate-900 hover:bg-slate-100">Portofolio</a>
                    <a href="dashboard.php" class="px-3.5 py-2 rounded-xl transition text-blue-900 bg-blue-50 border border-blue-200">Panel Admin</a>
                </nav>

                <div class="flex items-center gap-3">
                    <div class="hidden md:flex items-center gap-2.5">
                        <span class="text-xs font-bold text-slate-800"><?= htmlspecialchars($adminNama) ?></span>
                        <a href="../auth/logout.php" class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-700 bg-white border-2 border-slate-200 hover:border-rose-300 hover:text-rose-700 hover:bg-rose-50 transition">
                            Keluar
                        </a>
                    </div>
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
                <a href="dashboard.php" class="block px-3.5 py-2.5 rounded-xl text-blue-900 bg-blue-50 border border-blue-200">Panel Admin</a>
            </div>
            <div class="pt-2 border-t border-slate-100">
                <a href="../auth/logout.php" class="block w-full py-2.5 text-center text-xs font-bold rounded-xl border-2 border-rose-200 text-rose-700 bg-rose-50">
                    Keluar
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div>
                <a href="dashboard.php?tab=kurasi" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Dashboard Kurasi</span>
                </a>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Kurasi &amp; Validasi Prestasi</h1>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Tinjau kesesuaian berkas piagam dan putuskan status verifikasi.</p>
                </div>
                <div class="text-sm font-bold shrink-0">
                    <span class="text-xs text-slate-600 font-medium mr-1.5">Status:</span>
                    <?php if ($status === 'diterima' || $status === 'valid'): ?>
                        <span class="text-emerald-700">Disetujui</span>
                    <?php elseif ($status === 'ditolak'): ?>
                        <span class="text-rose-700">Ditolak</span>
                    <?php else: ?>
                        <span class="text-amber-700">Menunggu Validasi</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                <div class="md:col-span-1 bg-white rounded-2xl border-2 border-slate-200 p-5 space-y-5">
                    <div class="space-y-2 pb-4 border-b border-slate-200">
                        <h2 class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Identitas Pengunggah</h2>
                        <div class="font-extrabold text-slate-900 text-sm"><?= htmlspecialchars($nama) ?></div>
                        <div class="text-xs text-slate-700 font-mono">NISN: <?= htmlspecialchars($nisn) ?></div>
                        <div class="text-xs text-slate-700 font-semibold">Kelas: <?= htmlspecialchars($kelas) ?></div>
                        <?php if (!empty($item['gmail'])): ?>
                            <div class="text-xs text-slate-600 font-mono break-all"><?= htmlspecialchars($item['gmail']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-3 pb-4 border-b border-slate-200">
                        <h2 class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Rincian Prestasi</h2>
                        <div>
                            <span class="text-[11px] font-bold text-slate-600 block">Nama Prestasi</span>
                            <div class="font-extrabold text-slate-900 text-sm mt-0.5"><?= htmlspecialchars($item['prestasi']) ?></div>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-600 block">Tanggal Diperoleh</span>
                            <div class="font-mono font-semibold text-slate-800 text-xs mt-0.5"><?= htmlspecialchars(formatTanggalAdmin($item['tanggal'] ?? '')) ?></div>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <h2 class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Keputusan Kurator</h2>
                        <?php if ($isApproved): ?>
                            <div class="w-full py-2.5 px-4 rounded-xl bg-emerald-50 border-2 border-emerald-200 text-emerald-800 text-xs font-bold text-center">
                                Sudah Disetujui
                            </div>
                        <?php else: ?>
                            <form action="proses_validasi.php" method="POST">
                                <input type="hidden" name="aksi" value="validasi_prestasi">
                                <input type="hidden" name="id_prestasi" value="<?= $id_prestasi ?>">
                                <input type="hidden" name="status" value="diterima">
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                    Setujui Prestasi
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if ($isRejected): ?>
                            <div class="w-full py-2.5 px-4 rounded-xl bg-rose-50 border-2 border-rose-200 text-rose-800 text-xs font-bold text-center">
                                Sudah Ditolak
                            </div>
                        <?php else: ?>
                            <form action="proses_validasi.php" method="POST" data-confirm="Apakah Anda yakin ingin menolak pengajuan prestasi ini?" data-confirm-title="Konfirmasi Penolakan" data-confirm-label="Ya, Tolak" data-confirm-tone="danger">
                                <input type="hidden" name="aksi" value="validasi_prestasi">
                                <input type="hidden" name="id_prestasi" value="<?= $id_prestasi ?>">
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-white border-2 border-rose-300 hover:bg-rose-50 text-rose-700 text-xs font-bold transition">
                                    Tolak Pengajuan
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if ($isApproved || $isRejected): ?>
                            <form action="proses_validasi.php" method="POST" data-confirm="Kembalikan status berkas prestasi ini ke Menunggu Kurasi?" data-confirm-title="Reset Status Prestasi" data-confirm-label="Ya, Kembalikan" data-confirm-tone="danger">
                                <input type="hidden" name="aksi" value="validasi_prestasi">
                                <input type="hidden" name="id_prestasi" value="<?= $id_prestasi ?>">
                                <input type="hidden" name="status" value="pending">
                                <button type="submit" class="w-full py-2 px-4 rounded-xl bg-white border-2 border-amber-300 hover:bg-amber-50 text-amber-800 text-xs font-semibold transition">
                                    Kembalikan ke Menunggu
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="md:col-span-2 bg-white rounded-2xl border-2 border-slate-200 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <h2 class="text-sm font-black text-slate-900">Berkas Lampiran Piagam / Sertifikat</h2>
                        <?php if (!empty($bukti)): ?>
                            <a href="<?= (str_starts_with($bukti, 'http') ? htmlspecialchars($bukti) : '../' . htmlspecialchars($bukti)) ?>" target="_blank" download class="text-xs font-bold text-blue-700 hover:underline">
                                Unduh Asli
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($bukti)): ?>
                        <div class="py-16 text-center text-slate-600 text-xs">
                            Berkas bukti prestasi tidak tersedia.
                        </div>
                    <?php elseif ($isImage): ?>
                        <div class="flex justify-center bg-slate-50 p-4 rounded-xl border border-slate-200">
                            <img src="<?= (str_starts_with($bukti, 'http') ? htmlspecialchars($bukti) : '../' . htmlspecialchars($bukti)) ?>" 
                                 alt="Bukti Prestasi" 
                                 width="900"
                                 height="600"
                                 class="max-h-[600px] w-auto rounded-lg border border-slate-200 object-contain">
                        </div>
                    <?php else: ?>
                        <div class="p-8 bg-slate-50 rounded-xl border border-slate-200 text-center space-y-3">
                            <p class="text-xs text-slate-700 font-semibold">Berkas lampiran berformat dokumen (PDF / Eksternal).</p>
                            <a href="<?= (str_starts_with($bukti, 'http') ? htmlspecialchars($bukti) : '../' . htmlspecialchars($bukti)) ?>" target="_blank" class="inline-flex px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                Buka Berkas Dokumen
                            </a>
                        </div>
                    <?php endif; ?>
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
