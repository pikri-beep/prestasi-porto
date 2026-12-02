<?php
require_once "../functions/auth.php";
cekAdmin();
require_once "../config/database.php";

function getInitialsAvatarSvg($name) {
    $initial = strtoupper(substr(trim($name ?: 'S'), 0, 1));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100"><rect width="100" height="100" fill="#0F172A"/><text x="50%" y="54%" font-family="system-ui, -apple-system, sans-serif" font-weight="900" font-size="44" fill="#F8FAFC" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text></svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

function renderCleanStatus($st) {
    if ($st === 'diterima' || $st === 'valid') {
        return '<span class="text-xs font-bold text-emerald-700">Disetujui</span>';
    }
    if ($st === 'ditolak') {
        return '<span class="text-xs font-bold text-rose-700">Ditolak</span>';
    }
    return '<span class="text-xs font-bold text-amber-700">Menunggu</span>';
}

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

$adminNama = $_SESSION['nama'] ?? 'Administrator';

$id_user = $_GET["id"] ?? "";
if (!ctype_digit((string) $id_user) || (int) $id_user <= 0) {
    header("Location: dashboard.php?tab=siswa");
    exit;
}

$query = $pdo->prepare("
    SELECT id_user, nisn, nama, kelas, alamat, gmail, pas_foto
    FROM users
    WHERE id_user = :id_user AND roles = 'user'
");
$query->execute([":id_user" => $id_user]);
$siswa = $query->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    header("Location: dashboard.php?tab=siswa");
    exit;
}

$stmtPrestasi = $pdo->prepare("SELECT * FROM prestasi WHERE id_user = ? ORDER BY id_prestasi DESC");
$stmtPrestasi->execute([$id_user]);
$listPrestasi = $stmtPrestasi->fetchAll(PDO::FETCH_ASSOC);

$stmtPorto = $pdo->prepare("SELECT * FROM portofolio WHERE id_user = ? ORDER BY id_portofolio DESC");
$stmtPorto->execute([$id_user]);
$listPorto = $stmtPorto->fetchAll(PDO::FETCH_ASSOC);

$totalPrestasi = count($listPrestasi);
$totalPortofolio = count($listPorto);

$fotoSiswa = !empty($siswa['pas_foto']) ? 
    (str_starts_with($siswa['pas_foto'], 'http') ? $siswa['pas_foto'] : '../' . $siswa['pas_foto']) 
    : getInitialsAvatarSvg($siswa['nama']);
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa : <?= htmlspecialchars($siswa['nama']) ?> - PresPor</title>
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
                <a href="dashboard.php?tab=siswa" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Data Siswa</span>
                </a>
            </div>

            <div class="bg-white rounded-2xl border-2 border-slate-200 p-6 flex flex-col sm:flex-row items-center sm:items-start gap-6">
                <img src="<?= htmlspecialchars($fotoSiswa) ?>" alt="Foto Profil <?= htmlspecialchars($siswa['nama']) ?>" width="112" height="112" class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl object-cover border-2 border-slate-300 shrink-0">
                <div class="space-y-3 flex-1 text-center sm:text-left">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight"><?= htmlspecialchars($siswa["nama"]) ?></h1>
                            <p class="text-xs text-slate-600 font-mono mt-0.5">NISN: <?= htmlspecialchars($siswa["nisn"]) ?> &bull; Kelas: <?= htmlspecialchars($siswa["kelas"]) ?></p>
                        </div>
                        <a href="../profil.php?id=<?= $siswa['id_user'] ?>&amp;from=admin_detail" class="px-3.5 py-2 rounded-xl bg-white border-2 border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-800 text-xs font-bold transition inline-flex items-center justify-center gap-1.5">
                            <span>Lihat Profil Publik</span>
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-slate-200 text-xs">
                        <div>
                            <span class="text-slate-600 font-bold block text-[11px]">Email Resmi</span>
                            <span class="font-mono text-slate-800"><?= htmlspecialchars($siswa["gmail"]) ?></span>
                        </div>
                        <div>
                            <span class="text-slate-600 font-bold block text-[11px]">Alamat Domisili</span>
                            <span class="text-slate-800"><?= htmlspecialchars($siswa["alamat"] ?: '-') ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border-2 border-slate-200 grid grid-cols-2 divide-x divide-slate-200">
                <div class="p-4 sm:p-5">
                    <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Prestasi Diunggah</span>
                    <span class="text-2xl font-black text-slate-900 mt-0.5 block"><?= number_format($totalPrestasi) ?></span>
                </div>
                <div class="p-4 sm:p-5">
                    <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Portofolio Karya</span>
                    <span class="text-2xl font-black text-slate-900 mt-0.5 block"><?= number_format($totalPortofolio) ?></span>
                </div>
            </div>

            <div class="space-y-3">
                <h2 class="text-sm font-black text-slate-900">Riwayat Prestasi (<?= $totalPrestasi ?>)</h2>
                <div class="overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th class="w-32 whitespace-nowrap">Tanggal</th>
                                <th>Nama Prestasi</th>
                                <th class="w-28 whitespace-nowrap">Status</th>
                                <th class="text-right w-28 whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($listPrestasi) > 0): ?>
                                <?php foreach ($listPrestasi as $p):
                                    $pStatus = $p['status'] ?? 'pending';
                                    $pDecided = ($pStatus === 'diterima' || $pStatus === 'valid' || $pStatus === 'ditolak');
                                ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="text-xs text-slate-700 font-mono whitespace-nowrap"><?= htmlspecialchars(formatTanggalAdmin($p['tanggal'] ?? '')) ?></td>
                                        <td class="font-bold text-slate-900 text-xs"><?= htmlspecialchars($p['prestasi']) ?></td>
                                        <td class="whitespace-nowrap"><?= renderCleanStatus($pStatus) ?></td>
                                        <td class="text-right whitespace-nowrap">
                                            <a href="validasi_prestasi.php?id=<?= $p['id_prestasi'] ?>" class="px-3 py-1 rounded-lg <?= $pDecided ? 'border border-slate-300 bg-white hover:bg-slate-100 text-slate-800' : 'bg-slate-900 hover:bg-slate-800 text-white' ?> text-xs font-bold transition">
                                                <?= $pDecided ? 'Periksa' : 'Validasi' ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-xs text-slate-600">Siswa ini belum mengunggah berkas prestasi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-3">
                <h2 class="text-sm font-black text-slate-900">Karya Portofolio (<?= $totalPortofolio ?>)</h2>
                <div class="overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white">
                    <table class="table-excel">
                        <thead>
                            <tr>
                                <th>Judul Karya &amp; Deskripsi</th>
                                <th class="w-28 whitespace-nowrap">Status</th>
                                <th class="text-right w-28 whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($listPorto) > 0): ?>
                                <?php foreach ($listPorto as $po):
                                    $poStatus = $po['status'] ?? 'pending';
                                    $poDecided = ($poStatus === 'diterima' || $poStatus === 'valid' || $poStatus === 'ditolak');
                                ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td>
                                            <span class="font-bold text-slate-900 text-xs block"><?= htmlspecialchars($po['portofolio']) ?></span>
                                            <?php if (!empty($po['deskripsi'])): ?>
                                                <span class="text-[11px] text-slate-600 block line-clamp-1"><?= htmlspecialchars($po['deskripsi']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="whitespace-nowrap"><?= renderCleanStatus($poStatus) ?></td>
                                        <td class="text-right whitespace-nowrap">
                                            <a href="validasi_portofolio.php?id=<?= $po['id_portofolio'] ?>" class="px-3 py-1 rounded-lg <?= $poDecided ? 'border border-slate-300 bg-white hover:bg-slate-100 text-slate-800' : 'bg-slate-900 hover:bg-slate-800 text-white' ?> text-xs font-bold transition">
                                                <?= $poDecided ? 'Periksa' : 'Validasi' ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-xs text-slate-600">Siswa ini belum mengunggah karya portofolio.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
