<?php
require_once "../functions/auth.php";
cekAdmin();
require_once "../config/database.php";

function getAdminInitialsAvatar($name) {
    $initial = strtoupper(substr(trim($name ?: 'S'), 0, 1));
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100"><rect width="100" height="100" fill="#0F172A"/><text x="50%" y="54%" font-family="system-ui, -apple-system, sans-serif" font-weight="900" font-size="44" fill="#F8FAFC" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text></svg>';
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

function renderAdminStatusText($status) {
    if ($status === 'diterima' || $status === 'valid') {
        return '<span class="text-xs font-bold text-emerald-700">Disetujui</span>';
    }
    if ($status === 'ditolak') {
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

function renderAdminStudentPicker($prefix) {
    $id = htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8');
    return <<<HTML
            <div class="relative" id="{$id}-student-picker">
                <label for="{$id}-student-search" class="block text-xs font-bold text-slate-700 mb-1">
                    Pilih Siswa Pemilik <span class="text-rose-600">*</span>
                </label>
                <input type="hidden" id="{$id}-student-id" name="id_user" value="">
                <div class="relative">
                    <input
                        type="text"
                        id="{$id}-student-search"
                        autocomplete="off"
                        placeholder="Ketik nama, NISN, atau kelas siswa..."
                        aria-autocomplete="list"
                        aria-expanded="false"
                        aria-controls="{$id}-student-dropdown"
                        class="input-tactile w-full pl-9 pr-8 py-2 text-xs rounded-xl"
                    >
                    <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <button
                        type="button"
                        id="{$id}-student-clear"
                        class="hidden absolute right-2 top-1.5 p-1 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition"
                        title="Hapus pilihan siswa"
                        aria-label="Hapus pilihan siswa"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div id="{$id}-student-selected" class="hidden mt-2 p-2.5 rounded-xl bg-blue-50 border-2 border-blue-200 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p id="{$id}-student-selected-name" class="text-xs font-extrabold text-slate-900 truncate"></p>
                        <p id="{$id}-student-selected-meta" class="text-[11px] font-mono text-slate-700 truncate"></p>
                    </div>
                    <button type="button" id="{$id}-student-change" class="px-2.5 py-1 rounded-lg bg-white border border-blue-200 hover:bg-blue-100 text-[11px] font-bold text-blue-900 shrink-0 transition">
                        Ganti
                    </button>
                </div>
                <div
                    id="{$id}-student-dropdown"
                    role="listbox"
                    class="hidden absolute left-0 right-0 z-30 mt-1 rounded-xl border-2 border-slate-300 bg-white shadow-xl max-h-56 overflow-y-auto divide-y divide-slate-100"
                ></div>
            </div>
HTML;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$_SESSION["id_user"]]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

$totalSiswa = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE roles = 'user'")->fetchColumn();
$totalPrestasi = (int)$pdo->query("SELECT COUNT(*) FROM prestasi")->fetchColumn();
$totalPortofolio = (int)$pdo->query("SELECT COUNT(*) FROM portofolio")->fetchColumn();
$pendingPrestasi = (int)$pdo->query("SELECT COUNT(*) FROM prestasi WHERE status = 'pending'")->fetchColumn();
$pendingPortofolio = (int)$pdo->query("SELECT COUNT(*) FROM portofolio WHERE status = 'pending'")->fetchColumn();
$totalPending = $pendingPrestasi + $pendingPortofolio;

$stmtPrestasi = $pdo->query("
    SELECT p.*, u.nisn as u_nisn, u.nama as u_nama, u.kelas as u_kelas, u.pas_foto as u_foto 
    FROM prestasi p 
    LEFT JOIN users u ON p.id_user = u.id_user 
    ORDER BY p.id_prestasi DESC
");
$listPrestasi = $stmtPrestasi->fetchAll(PDO::FETCH_ASSOC);

$stmtPorto = $pdo->query("
    SELECT po.*, u.nisn as u_nisn, u.nama as u_nama, u.kelas as u_kelas, u.pas_foto as u_foto 
    FROM portofolio po 
    LEFT JOIN users u ON po.id_user = u.id_user 
    ORDER BY po.id_portofolio DESC
");
$listPorto = $stmtPorto->fetchAll(PDO::FETCH_ASSOC);

$stmtSiswa = $pdo->query("
    SELECT u.id_user, u.nisn, u.nama, u.kelas, u.alamat, u.gmail, u.pas_foto,
           (SELECT COUNT(*) FROM prestasi WHERE id_user = u.id_user) as total_prestasi,
           (SELECT COUNT(*) FROM portofolio WHERE id_user = u.id_user) as total_portofolio
    FROM users u 
    WHERE u.roles = 'user' 
    ORDER BY u.nama ASC
");
$listSiswa = $stmtSiswa->fetchAll(PDO::FETCH_ASSOC);

$activeTab = $_GET['tab'] ?? 'kurasi';
if (!in_array($activeTab, ['kurasi', 'portofolio', 'siswa'], true)) {
    $activeTab = 'kurasi';
}

$pesanSukses = $_GET['sukses'] ?? '';
$pesanError = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin : PresPor</title>
    
    <meta name="description" content="Panel Administrasi Kurasi Prestasi dan Portofolio Siswa PresPor">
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
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="../assets/css/custom.css?v=<?= filemtime(__DIR__ . '/../assets/css/custom.css') ?>">
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900" data-page="admin" data-backend="true">

<header class="sticky top-0 z-40 w-full bg-white border-b-2 border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            <a href="../index.php" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-slate-900 border-2 border-slate-950 flex items-center justify-center text-white font-black text-sm">
                    P
                </div>
                <div>
                    <span class="block text-base font-black text-slate-900 tracking-tight leading-none">PresPor</span>
                    <span class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mt-0.5">Admin Kurator</span>
                </div>
            </a>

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
                <a href="dashboard.php" class="px-3.5 py-2 rounded-xl transition text-blue-900 bg-blue-50 border border-blue-200">
                    Panel Admin
                </a>
            </nav>

            <div class="flex items-center gap-3">
                <div class="hidden md:flex items-center gap-2.5">
                    <span class="text-xs font-bold text-slate-800"><?= htmlspecialchars($admin['nama'] ?? 'Administrator') ?></span>
                    <a href="../auth/logout.php" class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-700 bg-white border-2 border-slate-200 hover:border-rose-300 hover:text-rose-700 hover:bg-rose-50 transition">
                        Keluar
                    </a>
                </div>

                <button 
                    type="button" 
                    onclick="PresPorApp.toggleMobileMenu()" 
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

<main class="flex-1 py-8" data-page="admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Panel Administrasi Kesiswaan</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Kurasi pengajuan prestasi, validasi portofolio, dan kelola data siswa.</p>
        </div>

        <div class="bg-white rounded-2xl border-2 border-slate-200 grid grid-cols-2 lg:grid-cols-4 overflow-hidden">
            <div class="p-4 border-b border-r border-slate-200 lg:border-b-0">
                <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Menunggu Kurasi</span>
                <span class="text-2xl font-black <?= $totalPending > 0 ? 'text-amber-700' : 'text-slate-900' ?> mt-0.5 block" id="admin-kpi-pending"><?= number_format($totalPending) ?></span>
                <span class="text-xs text-slate-600 font-medium mt-0.5 block"><?= $pendingPrestasi ?> prestasi, <?= $pendingPortofolio ?> portofolio</span>
            </div>
            <div class="p-4 border-b border-slate-200 lg:border-b-0 lg:border-r">
                <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Siswa Terdaftar</span>
                <span class="text-2xl font-black text-slate-900 mt-0.5 block" id="admin-kpi-siswa"><?= number_format($totalSiswa) ?></span>
            </div>
            <div class="p-4 border-r border-slate-200">
                <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Total Prestasi</span>
                <span class="text-2xl font-black text-slate-900 mt-0.5 block" id="admin-kpi-prestasi"><?= number_format($totalPrestasi) ?></span>
            </div>
            <div class="p-4">
                <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Total Portofolio</span>
                <span class="text-2xl font-black text-slate-900 mt-0.5 block" id="admin-kpi-porto"><?= number_format($totalPortofolio) ?></span>
            </div>
        </div>

        <div class="border-b-2 border-slate-200">
            <div class="flex items-center gap-6 overflow-x-auto">
                <button 
                    type="button" 
                    id="btn-admin-kurasi" 
                    onclick="switchAdminTabUI('kurasi')" 
                    class="pb-3 pt-1 text-xs transition shrink-0 border-b-2 <?= $activeTab === 'kurasi' ? 'border-slate-900 text-slate-900 font-bold' : 'border-transparent text-slate-600 hover:text-slate-900 font-medium' ?>"
                >
                    Kurasi Prestasi<?= $pendingPrestasi > 0 ? " ($pendingPrestasi menunggu)" : '' ?>
                </button>
                <button 
                    type="button" 
                    id="btn-admin-portofolio" 
                    onclick="switchAdminTabUI('portofolio')" 
                    class="pb-3 pt-1 text-xs transition shrink-0 border-b-2 <?= $activeTab === 'portofolio' ? 'border-slate-900 text-slate-900 font-bold' : 'border-transparent text-slate-600 hover:text-slate-900 font-medium' ?>"
                >
                    Kurasi Portofolio<?= $pendingPortofolio > 0 ? " ($pendingPortofolio menunggu)" : '' ?>
                </button>
                <button 
                    type="button" 
                    id="btn-admin-siswa" 
                    onclick="switchAdminTabUI('siswa')" 
                    class="pb-3 pt-1 text-xs transition shrink-0 border-b-2 <?= $activeTab === 'siswa' ? 'border-slate-900 text-slate-900 font-bold' : 'border-transparent text-slate-600 hover:text-slate-900 font-medium' ?>"
                >
                    Data Siswa (<?= $totalSiswa ?>)
                </button>
            </div>
        </div>

        <div id="admin-tab-kurasi" class="<?= $activeTab === 'kurasi' ? '' : 'hidden' ?> space-y-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 max-w-2xl">
                    <div class="relative flex-1">
                        <input 
                            type="text" 
                            id="admin-search-prestasi" 
                            oninput="filterPrestasiTable()" 
                            placeholder="Cari nama siswa, NISN, atau judul prestasi..." 
                            class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border-2 border-slate-300 focus:outline-none focus:border-slate-800 bg-white"
                        >
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <div class="w-full sm:w-48">
                        <select 
                            id="admin-filter-status" 
                            onchange="filterPrestasiTable()" 
                            class="w-full px-3 py-2 text-xs rounded-xl border-2 border-slate-300 focus:outline-none focus:border-slate-800 bg-white font-semibold"
                        >
                            <option value="semua" selected>Semua Status</option>
                            <option value="pending">Menunggu Kurasi</option>
                            <option value="diterima">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-3 justify-between sm:justify-end">
                    <div class="text-xs text-slate-600 font-medium shrink-0">
                        Menampilkan <span id="admin-prestasi-count" class="font-bold text-slate-900"><?= count($listPrestasi) ?></span> berkas
                    </div>
                    <button 
                        type="button" 
                        onclick="openDrawerPrestasi()" 
                        class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shrink-0"
                    >
                        + Tambah Prestasi
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white">
                <table class="table-excel">
                    <thead>
                        <tr>
                            <th class="w-36 whitespace-nowrap th-sortable" data-sort-table="prestasi" data-sort-col="tanggal" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('prestasi', 'tanggal')" title="Urutkan berdasarkan Tanggal">
                                    <span>Tanggal</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="whitespace-nowrap th-sortable" data-sort-table="prestasi" data-sort-col="nama" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('prestasi', 'nama')" title="Urutkan berdasarkan Nama Siswa">
                                    <span>Siswa</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="whitespace-nowrap th-sortable" data-sort-table="prestasi" data-sort-col="kelas" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('prestasi', 'kelas')" title="Urutkan berdasarkan Kelas">
                                    <span>Kelas</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="th-sortable" data-sort-table="prestasi" data-sort-col="judul" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('prestasi', 'judul')" title="Urutkan berdasarkan Capaian Prestasi">
                                    <span>Capaian Prestasi</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="w-28 whitespace-nowrap">Bukti</th>
                            <th class="w-28 whitespace-nowrap th-sortable" data-sort-table="prestasi" data-sort-col="status" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('prestasi', 'status')" title="Urutkan berdasarkan Status">
                                    <span>Status</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="text-right w-52 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-prestasi-tbody">
                        <?php if (count($listPrestasi) > 0): ?>
                            <?php foreach ($listPrestasi as $item): ?>
                                <?php
                                $pId = (int)$item['id_prestasi'];
                                $sNama = $item['nama'] ?: $item['u_nama'];
                                $sNisn = $item['nisn'] ?: $item['u_nisn'];
                                $sKelas = $item['kelas'] ?: $item['u_kelas'];
                                $st = $item['status'] ?? 'pending';
                                $stFilter = ($st === 'valid' ? 'diterima' : $st);
                                $bukti = $item['bukti_prestasi'] ?? '';
                                ?>
                                <tr class="row-prestasi hover:bg-slate-50 transition" 
                                    id="row-prestasi-<?= $pId ?>"
                                    data-id="<?= $pId ?>"
                                    data-tanggal="<?= htmlspecialchars($item['tanggal'] ?? '') ?>"
                                    data-nama="<?= htmlspecialchars($sNama) ?>"
                                    data-kelas="<?= htmlspecialchars($sKelas) ?>"
                                    data-judul="<?= htmlspecialchars($item['prestasi']) ?>"
                                    data-status="<?= htmlspecialchars($stFilter) ?>"
                                    data-search="<?= htmlspecialchars(strtolower($sNama . ' ' . $sNisn . ' ' . $item['prestasi'])) ?>">
                                    <td class="font-mono text-xs text-slate-700 whitespace-nowrap"><?= htmlspecialchars(formatTanggalAdmin($item['tanggal'] ?? '')) ?></td>
                                    <td class="whitespace-nowrap">
                                        <span class="font-bold text-slate-900 text-xs block"><?= htmlspecialchars($sNama) ?></span>
                                        <span class="text-[11px] text-slate-600 font-mono block"><?= htmlspecialchars($sNisn) ?></span>
                                    </td>
                                    <td class="text-xs text-slate-700 font-medium whitespace-nowrap"><?= htmlspecialchars($sKelas) ?></td>
                                    <td class="font-semibold text-slate-900 text-xs"><?= htmlspecialchars($item['prestasi']) ?></td>
                                    <td class="whitespace-nowrap">
                                        <?php if (!empty($bukti)): ?>
                                            <button type="button" 
                                                    onclick="previewBuktiPrestasi('<?= htmlspecialchars(addslashes($item['prestasi'])) ?>', '<?= htmlspecialchars(addslashes($bukti)) ?>')" 
                                                    class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 font-bold text-xs transition">
                                                Lihat Bukti
                                            </button>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-500">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <span id="badge-prestasi-<?= $pId ?>"><?= renderAdminStatusText($st) ?></span>
                                    </td>
                                    <td class="text-right whitespace-nowrap">
                                        <div id="action-prestasi-<?= $pId ?>" class="inline-flex items-center justify-end gap-1.5">
                                            <?php if ($st === 'diterima' || $st === 'valid' || $st === 'ditolak'): ?>
                                                <a href="validasi_prestasi.php?id=<?= $pId ?>" 
                                                   class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                                                    Periksa
                                                </a>
                                                <button type="button" 
                                                        onclick="validasiPrestasi(<?= $pId ?>, 'pending')" 
                                                        class="px-2.5 py-1 rounded-lg border border-amber-300 bg-white hover:bg-amber-50 text-amber-800 text-xs font-semibold transition"
                                                        title="Kembalikan status ke Menunggu Kurasi">
                                                    Reset
                                                </button>
                                            <?php else: ?>
                                                <a href="validasi_prestasi.php?id=<?= $pId ?>" 
                                                   class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                                                    Periksa
                                                </a>
                                                <button type="button" 
                                                        onclick="validasiPrestasi(<?= $pId ?>, 'diterima')" 
                                                        class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                                    Setujui
                                                </button>
                                                <button type="button" 
                                                        onclick="validasiPrestasi(<?= $pId ?>, 'ditolak')" 
                                                        class="px-2.5 py-1 rounded-lg border border-rose-300 bg-white hover:bg-rose-50 text-rose-700 text-xs font-bold transition">
                                                    Tolak
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-600 text-xs">
                                    Belum ada pengajuan berkas prestasi dari siswa.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="admin-tab-portofolio" class="<?= $activeTab === 'portofolio' ? '' : 'hidden' ?> space-y-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 max-w-2xl">
                    <div class="relative flex-1">
                        <input 
                            type="text" 
                            id="admin-search-portofolio" 
                            oninput="filterPortoTable()" 
                            placeholder="Cari nama siswa, NISN, atau judul karya..." 
                            class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border-2 border-slate-300 focus:outline-none focus:border-slate-800 bg-white"
                        >
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <div class="w-full sm:w-48">
                        <select 
                            id="admin-filter-status-porto" 
                            onchange="filterPortoTable()" 
                            class="w-full px-3 py-2 text-xs rounded-xl border-2 border-slate-300 focus:outline-none focus:border-slate-800 bg-white font-semibold"
                        >
                            <option value="semua" selected>Semua Status</option>
                            <option value="pending">Menunggu Kurasi</option>
                            <option value="diterima">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-3 justify-between sm:justify-end">
                    <div class="text-xs text-slate-600 font-medium shrink-0">
                        Menampilkan <span id="admin-porto-count" class="font-bold text-slate-900"><?= count($listPorto) ?></span> karya
                    </div>
                    <button 
                        type="button" 
                        onclick="openDrawerPortofolio()" 
                        class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shrink-0"
                    >
                        + Tambah Portofolio
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white">
                <table class="table-excel">
                    <thead>
                        <tr>
                            <th class="whitespace-nowrap th-sortable" data-sort-table="porto" data-sort-col="nama" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('porto', 'nama')" title="Urutkan berdasarkan Nama Siswa">
                                    <span>Siswa</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="whitespace-nowrap th-sortable" data-sort-table="porto" data-sort-col="kelas" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('porto', 'kelas')" title="Urutkan berdasarkan Kelas">
                                    <span>Kelas</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="th-sortable" data-sort-table="porto" data-sort-col="judul" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('porto', 'judul')" title="Urutkan berdasarkan Judul Karya">
                                    <span>Judul Karya &amp; Deskripsi</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="w-28 whitespace-nowrap">Bukti</th>
                            <th class="w-28 whitespace-nowrap th-sortable" data-sort-table="porto" data-sort-col="status" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('porto', 'status')" title="Urutkan berdasarkan Status">
                                    <span>Status</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="text-right w-52 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-porto-tbody">
                        <?php if (count($listPorto) > 0): ?>
                            <?php foreach ($listPorto as $po): ?>
                                <?php
                                $poId = (int)$po['id_portofolio'];
                                $sNama = $po['nama'] ?: $po['u_nama'];
                                $sNisn = $po['nisn'] ?: $po['u_nisn'];
                                $sKelas = $po['kelas'] ?: $po['u_kelas'];
                                $st = $po['status'] ?? 'pending';
                                $stFilter = ($st === 'valid' ? 'diterima' : $st);
                                $bukti = $po['bukti_portofolio'] ?? '';
                                $deskripsi = $po['deskripsi'] ?? '';
                                ?>
                                <tr class="row-porto hover:bg-slate-50 transition" 
                                    id="row-porto-<?= $poId ?>"
                                    data-id="<?= $poId ?>"
                                    data-nama="<?= htmlspecialchars($sNama) ?>"
                                    data-kelas="<?= htmlspecialchars($sKelas) ?>"
                                    data-judul="<?= htmlspecialchars($po['portofolio']) ?>"
                                    data-status="<?= htmlspecialchars($stFilter) ?>"
                                    data-search="<?= htmlspecialchars(strtolower($sNama . ' ' . $sNisn . ' ' . $po['portofolio'] . ' ' . $deskripsi)) ?>">
                                    <td class="whitespace-nowrap">
                                        <span class="font-bold text-slate-900 text-xs block"><?= htmlspecialchars($sNama) ?></span>
                                        <span class="text-[11px] text-slate-600 font-mono block"><?= htmlspecialchars($sNisn) ?></span>
                                    </td>
                                    <td class="text-xs text-slate-700 font-medium whitespace-nowrap"><?= htmlspecialchars($sKelas) ?></td>
                                    <td>
                                        <span class="font-semibold text-slate-900 text-xs block"><?= htmlspecialchars($po['portofolio']) ?></span>
                                        <?php if (!empty($deskripsi)): ?>
                                            <span class="text-[11px] text-slate-600 block line-clamp-1"><?= htmlspecialchars($deskripsi) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <?php if (!empty($bukti)): ?>
                                            <button type="button" 
                                                    onclick="previewBuktiPortofolio('<?= htmlspecialchars(addslashes($po['portofolio'])) ?>', '<?= htmlspecialchars(addslashes($bukti)) ?>', '<?= htmlspecialchars(addslashes($deskripsi)) ?>')" 
                                                    class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 font-bold text-xs transition">
                                                Lihat Bukti
                                            </button>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-500">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <span id="badge-porto-<?= $poId ?>"><?= renderAdminStatusText($st) ?></span>
                                    </td>
                                    <td class="text-right whitespace-nowrap">
                                        <div id="action-porto-<?= $poId ?>" class="inline-flex items-center justify-end gap-1.5">
                                            <?php if ($st === 'diterima' || $st === 'valid' || $st === 'ditolak'): ?>
                                                <a href="validasi_portofolio.php?id=<?= $poId ?>" 
                                                   class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                                                    Periksa
                                                </a>
                                                <button type="button" 
                                                        onclick="validasiPortofolio(<?= $poId ?>, 'pending')" 
                                                        class="px-2.5 py-1 rounded-lg border border-amber-300 bg-white hover:bg-amber-50 text-amber-800 text-xs font-semibold transition"
                                                        title="Kembalikan status ke Menunggu Kurasi">
                                                    Reset
                                                </button>
                                            <?php else: ?>
                                                <a href="validasi_portofolio.php?id=<?= $poId ?>" 
                                                   class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                                                    Periksa
                                                </a>
                                                <button type="button" 
                                                        onclick="validasiPortofolio(<?= $poId ?>, 'diterima')" 
                                                        class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                                    Setujui
                                                </button>
                                                <button type="button" 
                                                        onclick="validasiPortofolio(<?= $poId ?>, 'ditolak')" 
                                                        class="px-2.5 py-1 rounded-lg border border-rose-300 bg-white hover:bg-rose-50 text-rose-700 text-xs font-bold transition">
                                                    Tolak
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-600 text-xs">
                                    Belum ada pengajuan karya portofolio dari siswa.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="admin-tab-siswa" class="<?= $activeTab === 'siswa' ? '' : 'hidden' ?> space-y-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="relative flex-1 max-w-md">
                    <input 
                        type="text" 
                        id="admin-search-siswa" 
                        oninput="filterSiswaTable()" 
                        placeholder="Cari nama siswa, NISN, atau kelas..." 
                        class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border-2 border-slate-300 focus:outline-none focus:border-slate-800 bg-white"
                    >
                    <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="flex items-center gap-3 justify-between sm:justify-end">
                    <span class="text-xs text-slate-600 font-medium">
                        Total <span id="admin-siswa-count" class="font-bold text-slate-900"><?= count($listSiswa) ?></span> siswa
                    </span>
                    <button 
                        type="button" 
                        onclick="openDrawerSiswa()" 
                        class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition"
                    >
                        + Tambah Siswa
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto w-full rounded-2xl border-2 border-slate-300 bg-white">
                <table class="table-excel">
                    <thead>
                        <tr>
                            <th class="th-sortable" data-sort-table="siswa" data-sort-col="nama" aria-sort="ascending">
                                <button type="button" onclick="sortAdminTable('siswa', 'nama')" title="Urutkan berdasarkan Nama Siswa">
                                    <span>Nama Siswa</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                                </button>
                            </th>
                            <th class="w-32 whitespace-nowrap th-sortable" data-sort-table="siswa" data-sort-col="nisn" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('siswa', 'nisn')" title="Urutkan berdasarkan NISN">
                                    <span>NISN</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="w-28 whitespace-nowrap th-sortable" data-sort-table="siswa" data-sort-col="kelas" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('siswa', 'kelas')" title="Urutkan berdasarkan Kelas">
                                    <span>Kelas</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="th-sortable" data-sort-table="siswa" data-sort-col="email" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('siswa', 'email')" title="Urutkan berdasarkan Email">
                                    <span>Email</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="w-36 whitespace-nowrap th-sortable" data-sort-table="siswa" data-sort-col="capaian" aria-sort="none">
                                <button type="button" onclick="sortAdminTable('siswa', 'capaian')" title="Urutkan berdasarkan Jumlah Capaian">
                                    <span>Capaian</span>
                                    <svg data-sort-icon class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            </th>
                            <th class="text-right w-44 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-siswa-tbody">
                        <?php if (count($listSiswa) > 0): ?>
                            <?php foreach ($listSiswa as $siswa): ?>
                                <?php
                                $uId = (int)$siswa['id_user'];
                                $foto = !empty($siswa['pas_foto']) ? 
                                    (str_starts_with($siswa['pas_foto'], 'http') ? $siswa['pas_foto'] : '../' . $siswa['pas_foto']) 
                                    : getAdminInitialsAvatar($siswa['nama']);
                                $totalCapaianSiswa = (int)$siswa['total_prestasi'] + (int)$siswa['total_portofolio'];
                                ?>
                                <tr class="row-siswa hover:bg-slate-50 transition" 
                                    id="row-siswa-<?= $uId ?>"
                                    data-id="<?= $uId ?>"
                                    data-nama="<?= htmlspecialchars($siswa['nama']) ?>"
                                    data-nisn="<?= htmlspecialchars($siswa['nisn']) ?>"
                                    data-kelas="<?= htmlspecialchars($siswa['kelas']) ?>"
                                    data-email="<?= htmlspecialchars($siswa['gmail']) ?>"
                                    data-capaian="<?= $totalCapaianSiswa ?>"
                                    data-search="<?= htmlspecialchars(strtolower($siswa['nama'] . ' ' . $siswa['nisn'] . ' ' . $siswa['kelas'] . ' ' . $siswa['gmail'])) ?>">
                                    <td>
                                        <div class="flex items-center gap-2.5">
                                            <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($siswa['nama']) ?>" width="32" height="32" class="w-8 h-8 rounded-lg object-cover border border-slate-200 shrink-0">
                                            <span class="font-bold text-slate-900 text-xs"><?= htmlspecialchars($siswa['nama']) ?></span>
                                        </div>
                                    </td>
                                    <td class="font-mono text-xs text-slate-800 whitespace-nowrap"><?= htmlspecialchars($siswa['nisn']) ?></td>
                                    <td class="text-xs text-slate-700 font-medium whitespace-nowrap"><?= htmlspecialchars($siswa['kelas']) ?></td>
                                    <td class="font-mono text-xs text-slate-700"><?= htmlspecialchars($siswa['gmail']) ?></td>
                                    <td class="text-xs text-slate-700 font-medium whitespace-nowrap">
                                        <?= (int)$siswa['total_prestasi'] ?> Prestasi &bull; <?= (int)$siswa['total_portofolio'] ?> Karya
                                    </td>
                                    <td class="text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a href="detail_siswa.php?id=<?= $uId ?>" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                                                Detail
                                            </a>
                                            <button type="button" 
                                                    onclick='editSiswa(<?= json_encode($siswa) ?>)' 
                                                    class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                                                Edit
                                            </button>
                                            <button type="button" 
                                                    onclick="hapusSiswa(<?= $uId ?>, '<?= htmlspecialchars(addslashes($siswa['nama'])) ?>')" 
                                                    class="px-2.5 py-1 rounded-lg border border-rose-300 bg-white hover:bg-rose-50 text-rose-700 text-xs font-bold transition">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-600 text-xs">
                                    Belum ada data siswa terdaftar.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<div id="admin-drawer-backdrop" class="fixed inset-0 bg-slate-900/50 drawer-backdrop z-50 transition-opacity" onclick="closeAllDrawers()"></div>

<div id="admin-drawer-siswa" class="fixed inset-y-0 right-0 w-full max-w-md h-full bg-white z-50 shadow-2xl drawer-panel flex flex-col border-l-2 border-slate-200">
    <div class="px-6 py-4 bg-white flex items-center justify-between border-b-2 border-slate-200 shrink-0">
        <div>
            <h3 id="admin-drawer-siswa-title" class="text-sm font-black text-slate-900">Tambah Siswa Baru</h3>
            <p class="text-xs text-slate-600">Data akun siswa kesiswaan</p>
        </div>
        <button 
            type="button" 
            onclick="closeDrawerSiswa()" 
            class="p-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition"
            aria-label="Tutup form"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <form id="admin-form-siswa" action="proses_validasi.php" method="POST" enctype="multipart/form-data" autocomplete="off" class="flex-1 flex flex-col min-h-0">
        <div class="p-6 overflow-y-auto flex-1 space-y-4">
            <input type="hidden" name="aksi" value="simpan_siswa">
            <input type="hidden" name="id_user" id="admin-siswa-id" value="">

            <div>
                <label for="admin-siswa-nisn" class="block text-xs font-bold text-slate-700 mb-1">
                    NISN (10 Digit) <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-siswa-nisn" 
                    name="nisn" 
                    required 
                    maxlength="10"
                    autocomplete="off"
                    placeholder="Contoh: 0078912345" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
            </div>

            <div>
                <label for="admin-siswa-nama" class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Lengkap <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-siswa-nama" 
                    name="nama" 
                    required 
                    autocomplete="off"
                    placeholder="Nama lengkap siswa" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                >
            </div>

            <div>
                <label for="admin-siswa-kelas" class="block text-xs font-bold text-slate-700 mb-1">
                    Kelas <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-siswa-kelas" 
                    name="kelas" 
                    required 
                    autocomplete="off"
                    placeholder="Contoh: XII PPLG 1" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                >
            </div>

            <div>
                <label for="admin-siswa-gmail" class="block text-xs font-bold text-slate-700 mb-1">
                    Alamat Email <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="email" 
                    id="admin-siswa-gmail" 
                    name="gmail" 
                    required 
                    autocomplete="off"
                    placeholder="siswa@gmail.com" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
            </div>

            <div>
                <label for="admin-siswa-alamat" class="block text-xs font-bold text-slate-700 mb-1">
                    Alamat Domisili
                </label>
                <textarea 
                    id="admin-siswa-alamat" 
                    name="alamat" 
                    rows="2" 
                    placeholder="Alamat tempat tinggal siswa" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                ></textarea>
            </div>

            <div>
                <label for="admin-siswa-foto-file" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Pas Foto Siswa (Opsional - JPG, PNG, WebP Maks. 2MB)
                </label>
                <input type="hidden" id="admin-siswa-foto-existing" name="pas_foto_existing" value="">
                <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border-2 border-slate-200 mb-2">
                    <img id="admin-siswa-foto-preview" src="" alt="Pratinjau Pas Foto" width="48" height="48" class="w-12 h-12 rounded-xl object-cover border border-slate-300 bg-white shrink-0 hidden">
                    <div id="admin-siswa-foto-placeholder" class="w-12 h-12 rounded-xl bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-700 text-[10px] font-black shrink-0">
                        FOTO
                    </div>
                    <div class="min-w-0 flex-1">
                        <p id="admin-siswa-foto-status" class="text-xs font-bold text-slate-800 truncate">Belum ada pas foto</p>
                        <label id="admin-siswa-foto-clear-wrap" class="hidden inline-flex items-center gap-1.5 mt-1 text-[11px] font-bold text-rose-700 cursor-pointer">
                            <input type="checkbox" id="admin-siswa-foto-clear" name="hapus_pas_foto" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            <span>Hapus foto saat ini</span>
                        </label>
                    </div>
                </div>
                <input 
                    type="file" 
                    id="admin-siswa-foto-file" 
                    name="pas_foto" 
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full px-3.5 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200"
                >
            </div>

            <div>
                <label for="admin-siswa-password" class="block text-xs font-bold text-slate-700 mb-1">
                    Kata Sandi Akun
                </label>
                <input 
                    type="password" 
                    id="admin-siswa-password" 
                    name="password" 
                    autocomplete="new-password"
                    placeholder="Kosongkan jika tidak mengubah (default: siswa123)" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t-2 border-slate-200 flex items-center justify-end gap-2.5 shrink-0">
            <button 
                type="button" 
                onclick="closeDrawerSiswa()" 
                class="px-4 py-2 text-xs font-bold text-slate-700 bg-white border-2 border-slate-200 hover:bg-slate-100 rounded-xl transition"
            >
                Batal
            </button>
            <button 
                type="submit" 
                id="admin-drawer-siswa-submit" 
                class="px-4 py-2 text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white rounded-xl transition"
            >
                Simpan Data Siswa
            </button>
        </div>
    </form>
</div>

<div id="admin-drawer-prestasi" class="fixed inset-y-0 right-0 w-full max-w-md h-full bg-white z-50 shadow-2xl drawer-panel flex flex-col border-l-2 border-slate-200">
    <div class="px-6 py-4 bg-white flex items-center justify-between border-b-2 border-slate-200 shrink-0">
        <div>
            <h3 class="text-sm font-black text-slate-900">Tambah Prestasi Siswa</h3>
            <p class="text-xs text-slate-600">Langsung disetujui &amp; tayang di direktori publik</p>
        </div>
        <button 
            type="button" 
            onclick="closeDrawerPrestasi()" 
            class="p-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition"
            aria-label="Tutup form tambah prestasi"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <form id="admin-form-prestasi" action="proses_validasi.php" method="POST" enctype="multipart/form-data" data-ajax-form="true" autocomplete="off" class="flex-1 flex flex-col min-h-0">
        <div class="p-6 overflow-y-auto flex-1 space-y-4">
            <input type="hidden" name="aksi" value="tambah_prestasi">

            <?= renderAdminStudentPicker('admin-prestasi') ?>

            <div>
                <label for="admin-prestasi-judul" class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Kejuaraan / Capaian Prestasi <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-prestasi-judul" 
                    name="prestasi" 
                    required 
                    maxlength="200"
                    placeholder="Contoh: Juara 1 LKS Tingkat Kota Bidang Web Design" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                >
            </div>

            <div>
                <label for="admin-prestasi-tanggal" class="block text-xs font-bold text-slate-700 mb-1">
                    Tanggal Capaian Prestasi <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="date" 
                    id="admin-prestasi-tanggal" 
                    name="tanggal" 
                    required 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
            </div>

            <div>
                <label for="admin-prestasi-bukti-file" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Berkas Bukti Piagam / Sertifikat (JPG, PNG, WebP, PDF Maks. 5MB) <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="file" 
                    id="admin-prestasi-bukti-file" 
                    name="bukti_prestasi" 
                    required
                    accept="image/jpeg,image/png,image/webp,application/pdf"
                    class="w-full px-3.5 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200"
                >
                <div id="admin-prestasi-bukti-preview-wrap" class="hidden mt-3 p-3 bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl text-center space-y-2">
                    <img id="admin-prestasi-bukti-preview-img" src="" alt="Pratinjau Bukti Prestasi" width="320" height="192" class="hidden max-h-44 w-auto mx-auto rounded-lg object-contain border border-slate-200 bg-white">
                    <div id="admin-prestasi-bukti-preview-pdf" class="hidden inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-800">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <span>Dokumen PDF</span>
                    </div>
                    <p id="admin-prestasi-bukti-file-label" class="text-[11px] font-mono text-slate-600 break-all"></p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t-2 border-slate-200 flex items-center justify-end gap-2.5 shrink-0">
            <button 
                type="button" 
                onclick="closeDrawerPrestasi()" 
                class="px-4 py-2 text-xs font-bold text-slate-700 bg-white border-2 border-slate-200 hover:bg-slate-100 rounded-xl transition"
            >
                Batal
            </button>
            <button 
                type="submit" 
                class="px-4 py-2 text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white rounded-xl transition"
            >
                Simpan &amp; Setujui
            </button>
        </div>
    </form>
</div>

<div id="admin-drawer-portofolio" class="fixed inset-y-0 right-0 w-full max-w-md h-full bg-white z-50 shadow-2xl drawer-panel flex flex-col border-l-2 border-slate-200">
    <div class="px-6 py-4 bg-white flex items-center justify-between border-b-2 border-slate-200 shrink-0">
        <div>
            <h3 class="text-sm font-black text-slate-900">Tambah Portofolio Siswa</h3>
            <p class="text-xs text-slate-600">Langsung disetujui &amp; tayang di direktori publik</p>
        </div>
        <button 
            type="button" 
            onclick="closeDrawerPortofolio()" 
            class="p-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition"
            aria-label="Tutup form tambah portofolio"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <form id="admin-form-portofolio" action="proses_validasi.php" method="POST" enctype="multipart/form-data" data-ajax-form="true" autocomplete="off" class="flex-1 flex flex-col min-h-0">
        <div class="p-6 overflow-y-auto flex-1 space-y-4">
            <input type="hidden" name="aksi" value="tambah_portofolio">

            <?= renderAdminStudentPicker('admin-porto') ?>

            <div>
                <label for="admin-porto-judul" class="block text-xs font-bold text-slate-700 mb-1">
                    Judul Proyek / Karya <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="admin-porto-judul" 
                    name="portofolio" 
                    required 
                    placeholder="Contoh: Sistem Absensi QR Code Siswa" 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                >
            </div>

            <div>
                <label for="admin-porto-tipe" class="block text-xs font-bold text-slate-700 mb-1">
                    Format Bukti Karya <span class="text-rose-600">*</span>
                </label>
                <select 
                    id="admin-porto-tipe" 
                    name="tipe_bukti" 
                    onchange="onAdminPortoTypeChange(this.value)"
                    class="input-tactile w-full px-3 py-2 text-xs rounded-xl font-bold"
                >
                    <option value="link">Tautan Web / GitHub / Repository (Link)</option>
                    <option value="img">Unggah Gambar Mockup / Screenshot / Poster (Image)</option>
                    <option value="text">Laporan Dokumentasi / Teks Ringkasan (Text)</option>
                </select>
            </div>

            <div id="admin-porto-group-link">
                <label for="admin-porto-link" class="block text-xs font-bold text-slate-700 mb-1">
                    Tautan Bukti / URL Proyek <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="url" 
                    id="admin-porto-link" 
                    name="bukti_portofolio_link" 
                    required
                    placeholder="https://github.com/... atau https://..." 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl font-mono"
                >
            </div>

            <div id="admin-porto-group-img" class="hidden">
                <label for="admin-porto-file" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Pilih Gambar Bukti Karya (Maks. 5MB - JPG, PNG, WebP) <span class="text-rose-600">*</span>
                </label>
                <input 
                    type="file" 
                    id="admin-porto-file" 
                    name="bukti_portofolio_file" 
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full px-3.5 py-2 text-xs bg-white border-2 border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200"
                >
                <div id="admin-porto-file-preview-wrap" class="hidden mt-3 p-3 bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl text-center space-y-1.5">
                    <img id="admin-porto-file-preview" src="" alt="Preview Bukti Karya" width="320" height="192" class="max-h-44 w-auto mx-auto rounded-lg object-contain border border-slate-200 bg-white">
                    <span class="block text-[11px] font-mono text-slate-600 break-all" id="admin-porto-file-label"></span>
                </div>
            </div>

            <div id="admin-porto-group-text" class="hidden">
                <label for="admin-porto-text" class="block text-xs font-bold text-slate-700 mb-1">
                    Isi Laporan / Dokumentasi Teks Bukti <span class="text-rose-600">*</span>
                </label>
                <textarea 
                    id="admin-porto-text" 
                    name="bukti_portofolio_text" 
                    rows="4" 
                    placeholder="Tuliskan dokumentasi teknis, ringkasan riset, atau uraian lengkap karya ini..." 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                ></textarea>
            </div>

            <div>
                <label for="admin-porto-deskripsi" class="block text-xs font-bold text-slate-700 mb-1">
                    Deskripsi Ringkas Karya
                </label>
                <textarea 
                    id="admin-porto-deskripsi" 
                    name="deskripsi" 
                    rows="2" 
                    placeholder="Jelaskan secara ringkas fitur dan keunggulan artefak ini..." 
                    class="input-tactile w-full px-3.5 py-2 text-xs rounded-xl"
                ></textarea>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t-2 border-slate-200 flex items-center justify-end gap-2.5 shrink-0">
            <button 
                type="button" 
                onclick="closeDrawerPortofolio()" 
                class="px-4 py-2 text-xs font-bold text-slate-700 bg-white border-2 border-slate-200 hover:bg-slate-100 rounded-xl transition"
            >
                Batal
            </button>
            <button 
                type="submit" 
                class="px-4 py-2 text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white rounded-xl transition"
            >
                Simpan &amp; Setujui
            </button>
        </div>
    </form>
</div>

<div id="modal-evidence" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-evidence-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="closeEvidenceModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border-2 border-slate-300">
            <div class="bg-white px-6 py-4 flex items-center justify-between border-b-2 border-slate-200">
                <h3 class="text-sm font-black text-slate-900" id="modal-evidence-title">Dokumen Bukti &amp; Capaian Siswa</h3>
                <button type="button" onclick="closeEvidenceModal()" class="rounded-lg p-1.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="modal-evidence-body" class="p-6 max-h-[80vh] overflow-y-auto"></div>
        </div>
    </div>
</div>

<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

<footer class="mt-auto bg-white border-t-2 border-slate-200 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-medium text-slate-600">
        <p>&copy; 2026 PresPor &bull; Portal Prestasi &amp; Portofolio Siswa</p>
    </div>
</footer>

<script src="../assets/js/app.js?v=<?= filemtime(__DIR__ . '/../assets/js/app.js') ?>"></script>

<script>
    function switchAdminTabUI(tabName) {
        const tabs = {
            'kurasi': document.getElementById('admin-tab-kurasi'),
            'portofolio': document.getElementById('admin-tab-portofolio'),
            'siswa': document.getElementById('admin-tab-siswa')
        };
        const btns = {
            'kurasi': document.getElementById('btn-admin-kurasi'),
            'portofolio': document.getElementById('btn-admin-portofolio'),
            'siswa': document.getElementById('btn-admin-siswa')
        };

        const activeClass = 'pb-3 pt-1 text-xs transition shrink-0 border-b-2 border-slate-900 text-slate-900 font-bold';
        const inactiveClass = 'pb-3 pt-1 text-xs transition shrink-0 border-b-2 border-transparent text-slate-600 hover:text-slate-900 font-medium';

        Object.keys(tabs).forEach(k => {
            if (tabs[k]) tabs[k].classList.add('hidden');
            if (btns[k]) btns[k].className = inactiveClass;
        });

        if (tabs[tabName]) tabs[tabName].classList.remove('hidden');
        if (btns[tabName]) btns[tabName].className = activeClass;

        const url = new URL(window.location);
        url.searchParams.set('tab', tabName);
        window.history.replaceState({}, '', url);
    }

    const adminTableSortState = {
        prestasi: { col: 'default', dir: 'desc' },
        porto: { col: 'default', dir: 'desc' },
        siswa: { col: 'nama', dir: 'asc' }
    };

    function compareAdminKelas(a, b) {
        const parse = (val) => {
            const s = String(val || '').trim().toUpperCase();
            const m = s.match(/^(XII|XI|X)\b\s*(.*)$/);
            if (m) {
                const rank = m[1] === 'X' ? 10 : (m[1] === 'XI' ? 11 : 12);
                return { rank, rest: m[2] || '' };
            }
            return { rank: 99, rest: s };
        };
        const pa = parse(a);
        const pb = parse(b);
        if (pa.rank !== pb.rank) return pa.rank - pb.rank;
        return pa.rest.localeCompare(pb.rest, 'id', { numeric: true, sensitivity: 'base' });
    }

    function sortAdminTable(tableKey, colKey) {
        const cfg = {
            prestasi: { tbodyId: 'admin-prestasi-tbody', rowSel: '.row-prestasi' },
            porto: { tbodyId: 'admin-porto-tbody', rowSel: '.row-porto' },
            siswa: { tbodyId: 'admin-siswa-tbody', rowSel: '.row-siswa' }
        }[tableKey];
        if (!cfg) return;

        const tbody = document.getElementById(cfg.tbodyId);
        if (!tbody) return;

        const state = adminTableSortState[tableKey];
        if (state.col === colKey) {
            state.dir = state.dir === 'asc' ? 'desc' : 'asc';
        } else {
            state.col = colKey;
            state.dir = (colKey === 'tanggal' || colKey === 'capaian') ? 'desc' : 'asc';
        }

        const statusRank = (s) => (s === 'pending' ? 0 : (s === 'diterima' ? 1 : 2));
        const mul = state.dir === 'asc' ? 1 : -1;
        const rows = Array.from(tbody.querySelectorAll(cfg.rowSel));

        rows.sort((ra, rb) => {
            const idDiff = Number(rb.dataset.id || 0) - Number(ra.dataset.id || 0);
            if (colKey === 'tanggal') {
                const cmp = String(ra.dataset.tanggal || '').localeCompare(String(rb.dataset.tanggal || ''));
                return cmp !== 0 ? cmp * mul : idDiff;
            }
            if (colKey === 'kelas') {
                const cmp = compareAdminKelas(ra.dataset.kelas, rb.dataset.kelas);
                if (cmp !== 0) return cmp * mul;
                return String(ra.dataset.nama || '').localeCompare(String(rb.dataset.nama || ''), 'id', { sensitivity: 'base' });
            }
            if (colKey === 'status') {
                const cmp = statusRank(ra.dataset.status) - statusRank(rb.dataset.status);
                return cmp !== 0 ? cmp * mul : idDiff;
            }
            if (colKey === 'capaian') {
                const cmp = Number(ra.dataset.capaian || 0) - Number(rb.dataset.capaian || 0);
                return cmp !== 0 ? cmp * mul : idDiff;
            }
            const va = String(ra.dataset[colKey] || '');
            const vb = String(rb.dataset[colKey] || '');
            const cmp = va.localeCompare(vb, 'id', { numeric: true, sensitivity: 'base' });
            return cmp !== 0 ? cmp * mul : idDiff;
        });

        rows.forEach(r => tbody.appendChild(r));

        document.querySelectorAll(`th[data-sort-table="${tableKey}"]`).forEach(th => {
            const isActive = th.dataset.sortCol === colKey;
            th.setAttribute('aria-sort', isActive ? (state.dir === 'asc' ? 'ascending' : 'descending') : 'none');
            const icon = th.querySelector('[data-sort-icon]');
            if (icon) {
                if (!isActive) {
                    icon.setAttribute('class', 'w-3.5 h-3.5 text-slate-400 shrink-0');
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>';
                } else if (state.dir === 'asc') {
                    icon.setAttribute('class', 'w-3.5 h-3.5 text-slate-900 shrink-0');
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>';
                } else {
                    icon.setAttribute('class', 'w-3.5 h-3.5 text-slate-900 shrink-0');
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>';
                }
            }
        });
    }

    function filterPrestasiTable() {
        const query = (document.getElementById('admin-search-prestasi')?.value || '').toLowerCase().trim();
        const status = document.getElementById('admin-filter-status')?.value || 'semua';
        const rows = document.querySelectorAll('.row-prestasi');
        let count = 0;

        rows.forEach(r => {
            const matchStatus = (status === 'semua' || r.dataset.status === status);
            const matchQuery = (!query || r.dataset.search.includes(query));
            if (matchStatus && matchQuery) {
                r.style.display = '';
                count++;
            } else {
                r.style.display = 'none';
            }
        });

        const countEl = document.getElementById('admin-prestasi-count');
        if (countEl) countEl.textContent = count;
    }

    function filterPortoTable() {
        const query = (document.getElementById('admin-search-portofolio')?.value || '').toLowerCase().trim();
        const status = document.getElementById('admin-filter-status-porto')?.value || 'semua';
        const rows = document.querySelectorAll('.row-porto');
        let count = 0;

        rows.forEach(r => {
            const matchStatus = (status === 'semua' || r.dataset.status === status);
            const matchQuery = (!query || r.dataset.search.includes(query));
            if (matchStatus && matchQuery) {
                r.style.display = '';
                count++;
            } else {
                r.style.display = 'none';
            }
        });

        const countEl = document.getElementById('admin-porto-count');
        if (countEl) countEl.textContent = count;
    }

    function filterSiswaTable() {
        const query = (document.getElementById('admin-search-siswa')?.value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('.row-siswa');
        let count = 0;

        rows.forEach(r => {
            if (!query || r.dataset.search.includes(query)) {
                r.style.display = '';
                count++;
            } else {
                r.style.display = 'none';
            }
        });

        const countEl = document.getElementById('admin-siswa-count');
        if (countEl) countEl.textContent = count;
    }

    function renderCleanStatusText(status) {
        if (status === 'diterima') return '<span class="text-xs font-bold text-emerald-700">Disetujui</span>';
        if (status === 'ditolak') return '<span class="text-xs font-bold text-rose-700">Ditolak</span>';
        return '<span class="text-xs font-bold text-amber-700">Menunggu</span>';
    }

    async function validasiPrestasi(id, status) {
        if (status === 'ditolak') {
            const accepted = await PresPorModal.confirm({
                title: 'Tolak Pengajuan Prestasi',
                message: 'Apakah Anda yakin ingin menolak pengajuan prestasi ini?',
                confirmLabel: 'Ya, Tolak',
                tone: 'danger'
            });
            if (!accepted) return;
        } else if (status === 'pending') {
            const accepted = await PresPorModal.confirm({
                title: 'Reset Status Prestasi',
                message: 'Kembalikan status berkas prestasi ini ke Menunggu Kurasi?',
                confirmLabel: 'Ya, Reset Status',
                tone: 'danger'
            });
            if (!accepted) return;
        }

        try {
            const formData = new FormData();
            formData.append('aksi', 'validasi_prestasi');
            formData.append('id_prestasi', id);
            formData.append('status', status);
            formData.append('ajax', '1');

            const res = await fetch('proses_validasi.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message, 'success');
                const row = document.getElementById(`row-prestasi-${id}`);
                const badge = document.getElementById(`badge-prestasi-${id}`);
                const actions = document.getElementById(`action-prestasi-${id}`);

                if (row) row.dataset.status = status;
                if (badge) badge.innerHTML = renderCleanStatusText(status);
                if (actions) {
                    if (status === 'diterima' || status === 'ditolak') {
                        actions.innerHTML = `
                            <a href="validasi_prestasi.php?id=${id}" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">Periksa</a>
                            <button type="button" onclick="validasiPrestasi(${id}, 'pending')" class="px-2.5 py-1 rounded-lg border border-amber-300 bg-white hover:bg-amber-50 text-amber-800 text-xs font-semibold transition" title="Kembalikan status ke Menunggu Kurasi">Reset</button>
                        `;
                    } else {
                        actions.innerHTML = `
                            <a href="validasi_prestasi.php?id=${id}" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">Periksa</a>
                            <button type="button" onclick="validasiPrestasi(${id}, 'diterima')" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">Setujui</button>
                            <button type="button" onclick="validasiPrestasi(${id}, 'ditolak')" class="px-2.5 py-1 rounded-lg border border-rose-300 bg-white hover:bg-rose-50 text-rose-700 text-xs font-bold transition">Tolak</button>
                        `;
                    }
                }
                setTimeout(() => window.location.reload(), 1200);
            } else {
                showToast(data.message || 'Gagal memproses validasi.', 'error');
            }
        } catch (err) {
            window.location.href = `proses_validasi.php?aksi=validasi_prestasi&id_prestasi=${id}&status=${status}`;
        }
    }

    async function validasiPortofolio(id, status) {
        if (status === 'ditolak') {
            const accepted = await PresPorModal.confirm({
                title: 'Tolak Karya Portofolio',
                message: 'Apakah Anda yakin ingin menolak karya portofolio ini?',
                confirmLabel: 'Ya, Tolak',
                tone: 'danger'
            });
            if (!accepted) return;
        } else if (status === 'pending') {
            const accepted = await PresPorModal.confirm({
                title: 'Reset Status Portofolio',
                message: 'Kembalikan status karya portofolio ini ke Menunggu Kurasi?',
                confirmLabel: 'Ya, Reset Status',
                tone: 'danger'
            });
            if (!accepted) return;
        }

        try {
            const formData = new FormData();
            formData.append('aksi', 'validasi_portofolio');
            formData.append('id_portofolio', id);
            formData.append('status', status);
            formData.append('ajax', '1');

            const res = await fetch('proses_validasi.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message, 'success');
                const row = document.getElementById(`row-porto-${id}`);
                const badge = document.getElementById(`badge-porto-${id}`);
                const actions = document.getElementById(`action-porto-${id}`);

                if (row) row.dataset.status = status;
                if (badge) badge.innerHTML = renderCleanStatusText(status);
                if (actions) {
                    if (status === 'diterima' || status === 'ditolak') {
                        actions.innerHTML = `
                            <a href="validasi_portofolio.php?id=${id}" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">Periksa</a>
                            <button type="button" onclick="validasiPortofolio(${id}, 'pending')" class="px-2.5 py-1 rounded-lg border border-amber-300 bg-white hover:bg-amber-50 text-amber-800 text-xs font-semibold transition" title="Kembalikan status ke Menunggu Kurasi">Reset</button>
                        `;
                    } else {
                        actions.innerHTML = `
                            <a href="validasi_portofolio.php?id=${id}" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold transition">Periksa</a>
                            <button type="button" onclick="validasiPortofolio(${id}, 'diterima')" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">Setujui</button>
                            <button type="button" onclick="validasiPortofolio(${id}, 'ditolak')" class="px-2.5 py-1 rounded-lg border border-rose-300 bg-white hover:bg-rose-50 text-rose-700 text-xs font-bold transition">Tolak</button>
                        `;
                    }
                }
                setTimeout(() => window.location.reload(), 1200);
            } else {
                showToast(data.message || 'Gagal memproses validasi portofolio.', 'error');
            }
        } catch (err) {
            window.location.href = `proses_validasi.php?aksi=validasi_portofolio&id_portofolio=${id}&status=${status}`;
        }
    }

    function escapeAdminHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function previewBuktiPrestasi(judul, fileUrl) {
        const modalTitle = document.getElementById('modal-evidence-title');
        const modalBody = document.getElementById('modal-evidence-body');
        const modal = document.getElementById('modal-evidence');
        
        if (modalTitle) modalTitle.textContent = 'Verifikasi Piagam: ' + judul;
        if (modalBody) {
            const url = fileUrl.startsWith('http') ? fileUrl : '../' + fileUrl;
            const cleanUrl = url.toLowerCase().split('?')[0];
            if (cleanUrl.endsWith('.pdf')) {
                const fileName = url.split('/').pop() || 'dokumen-prestasi.pdf';
                modalBody.innerHTML = `
                    <div class="p-6 bg-slate-50 rounded-xl border-2 border-slate-200 text-center space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-rose-50 border-2 border-rose-200 text-rose-700 mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="text-xs font-bold text-slate-900">Dokumen Bukti Berformat PDF</p>
                        <p class="text-[11px] font-mono text-slate-600 break-all">${escapeAdminHtml(fileName)}</p>
                        <div class="pt-2 flex items-center justify-center gap-2">
                            <a href="${escapeAdminHtml(url)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition">
                                Buka Berkas PDF
                            </a>
                            <a href="${escapeAdminHtml(url)}" download class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-xl bg-white border-2 border-slate-200 hover:bg-slate-100 text-slate-800 transition">
                                Unduh
                            </a>
                        </div>
                    </div>
                `;
            } else {
                modalBody.innerHTML = `
                    <div class="text-center space-y-4">
                        <img src="${escapeAdminHtml(url)}" alt="${escapeAdminHtml(judul)}" class="max-h-[65vh] mx-auto rounded-xl border-2 border-slate-200 object-contain">
                        <div class="pt-2">
                            <a href="${escapeAdminHtml(url)}" target="_blank" download class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition">
                                Unduh Dokumen Piagam Asli
                            </a>
                        </div>
                    </div>
                `;
            }
        }
        if (modal) modal.classList.remove('hidden');
    }

    function previewBuktiPortofolio(judul, bukti, deskripsi) {
        const modalTitle = document.getElementById('modal-evidence-title');
        const modalBody = document.getElementById('modal-evidence-body');
        const modal = document.getElementById('modal-evidence');
        
        if (modalTitle) modalTitle.textContent = 'Verifikasi Portofolio: ' + judul;
        if (modalBody) {
            let html = '';
            if (deskripsi) {
                html += `
                    <div class="p-4 bg-slate-50 rounded-xl border-2 border-slate-200 mb-4 text-xs text-slate-700 leading-relaxed font-medium">
                        <strong class="text-slate-900 block mb-1">Deskripsi Karya:</strong>
                        ${deskripsi.replace(/\n/g, '<br>')}
                    </div>
                `;
            }

            if (bukti && (bukti.startsWith('http://') || bukti.startsWith('https://'))) {
                html += `
                    <div class="p-6 bg-slate-50 rounded-xl border-2 border-slate-200 text-center space-y-3">
                        <p class="text-xs font-bold text-slate-600">Tautan Repositori / Demo Proyek:</p>
                        <p class="text-xs font-mono text-blue-700 font-bold break-all">${bukti}</p>
                        <div class="pt-2">
                            <a href="${bukti}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition">
                                Buka Tautan Eksternal
                            </a>
                        </div>
                    </div>
                `;
            } else if (bukti && bukti.match(/\.(jpg|jpeg|png|webp|gif)$/i)) {
                const url = bukti.startsWith('http') ? bukti : '../' + bukti;
                html += `
                    <div class="text-center space-y-4">
                        <img src="${url}" alt="${judul}" class="max-h-[60vh] mx-auto rounded-xl border-2 border-slate-200 object-contain">
                        <div class="pt-2">
                            <a href="${url}" target="_blank" download class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition">
                                Unduh Gambar Asli
                            </a>
                        </div>
                    </div>
                `;
            } else if (bukti) {
                html += `
                    <div class="p-4 bg-slate-100 rounded-xl border-2 border-slate-200 text-xs font-mono text-slate-800 whitespace-pre-wrap">
                        ${bukti}
                    </div>
                `;
            }

            modalBody.innerHTML = html;
        }
        if (modal) modal.classList.remove('hidden');
    }

    function closeEvidenceModal() {
        document.getElementById('modal-evidence')?.classList.add('hidden');
    }

    function updateAdminFotoPreview(fotoPath) {
        const img = document.getElementById('admin-siswa-foto-preview');
        const placeholder = document.getElementById('admin-siswa-foto-placeholder');
        const status = document.getElementById('admin-siswa-foto-status');
        const clearWrap = document.getElementById('admin-siswa-foto-clear-wrap');
        const clearBox = document.getElementById('admin-siswa-foto-clear');

        if (clearBox) clearBox.checked = false;

        if (fotoPath) {
            const src = (fotoPath.startsWith('http://') || fotoPath.startsWith('https://') || fotoPath.startsWith('blob:') || fotoPath.startsWith('data:'))
                ? fotoPath
                : '../' + fotoPath.replace(/^\/+/, '');
            if (img) {
                img.src = src;
                img.classList.remove('hidden');
            }
            if (placeholder) placeholder.classList.add('hidden');
            if (status) {
                status.textContent = fotoPath.startsWith('blob:') ? 'Foto baru siap diunggah' : fotoPath.split('/').pop();
            }
            if (clearWrap) {
                clearWrap.classList.toggle('hidden', fotoPath.startsWith('blob:'));
            }
        } else {
            if (img) {
                img.src = '';
                img.classList.add('hidden');
            }
            if (placeholder) placeholder.classList.remove('hidden');
            if (status) status.textContent = 'Belum ada pas foto';
            if (clearWrap) clearWrap.classList.add('hidden');
        }
    }

    const adminStudentMasterList = <?= json_encode(array_map(function ($s) {
        return [
            'id_user' => (int)$s['id_user'],
            'nisn' => (string)$s['nisn'],
            'nama' => (string)$s['nama'],
            'kelas' => (string)$s['kelas'],
        ];
    }, $listSiswa), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

    const adminStudentPickers = {};

    function initAdminStudentPicker(prefix, formId) {
        const container = document.getElementById(`${prefix}-student-picker`);
        const hiddenInput = document.getElementById(`${prefix}-student-id`);
        const searchInput = document.getElementById(`${prefix}-student-search`);
        const clearBtn = document.getElementById(`${prefix}-student-clear`);
        const selectedCard = document.getElementById(`${prefix}-student-selected`);
        const selectedName = document.getElementById(`${prefix}-student-selected-name`);
        const selectedMeta = document.getElementById(`${prefix}-student-selected-meta`);
        const changeBtn = document.getElementById(`${prefix}-student-change`);
        const dropdown = document.getElementById(`${prefix}-student-dropdown`);
        const form = document.getElementById(formId);

        if (!container || !hiddenInput || !searchInput || !dropdown) {
            return { reset() {} };
        }

        let currentMatches = [];
        let activeIndex = -1;

        function setDropdownOpen(isOpen) {
            dropdown.classList.toggle('hidden', !isOpen);
            searchInput.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }

        function updateActiveHighlight() {
            const buttons = dropdown.querySelectorAll('[data-picker-option]');
            buttons.forEach((btn, idx) => {
                btn.classList.toggle('bg-blue-50', idx === activeIndex);
            });
            if (activeIndex >= 0 && buttons[activeIndex]) {
                buttons[activeIndex].scrollIntoView({ block: 'nearest' });
            }
        }

        function selectStudent(student) {
            hiddenInput.value = String(student.id_user);
            searchInput.value = student.nama;
            if (selectedName) selectedName.textContent = student.nama;
            if (selectedMeta) selectedMeta.textContent = `${student.kelas} • NISN ${student.nisn}`;
            if (selectedCard) selectedCard.classList.remove('hidden');
            if (clearBtn) clearBtn.classList.remove('hidden');
            activeIndex = -1;
            setDropdownOpen(false);
        }

        function clearSelection(focusSearch = false) {
            hiddenInput.value = '';
            if (selectedCard) selectedCard.classList.add('hidden');
            if (clearBtn) clearBtn.classList.toggle('hidden', searchInput.value.trim() === '');
            if (focusSearch) {
                searchInput.value = '';
                searchInput.focus();
                renderMatches('');
                setDropdownOpen(true);
            }
        }

        function renderMatches(query) {
            const q = String(query || '').toLowerCase().trim();
            const filtered = q
                ? adminStudentMasterList.filter((s) =>
                    s.nama.toLowerCase().includes(q) ||
                    s.nisn.toLowerCase().includes(q) ||
                    s.kelas.toLowerCase().includes(q)
                )
                : adminStudentMasterList;

            currentMatches = filtered.slice(0, 30);
            activeIndex = -1;
            dropdown.innerHTML = '';

            if (currentMatches.length === 0) {
                const emptyDiv = document.createElement('div');
                emptyDiv.className = 'px-3.5 py-3 text-xs text-slate-600 text-center';
                emptyDiv.textContent = 'Siswa tidak ditemukan di master data.';
                dropdown.appendChild(emptyDiv);
                return;
            }

            currentMatches.forEach((student, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.pickerOption = '1';
                btn.setAttribute('role', 'option');
                btn.className = 'w-full text-left px-3.5 py-2.5 hover:bg-slate-50 transition flex items-center justify-between gap-2';

                const leftWrap = document.createElement('div');
                leftWrap.className = 'min-w-0';

                const nameEl = document.createElement('div');
                nameEl.className = 'text-xs font-bold text-slate-900 truncate';
                nameEl.textContent = student.nama;

                const metaEl = document.createElement('div');
                metaEl.className = 'text-[11px] font-mono text-slate-600 truncate';
                metaEl.textContent = `${student.kelas} • NISN ${student.nisn}`;

                leftWrap.appendChild(nameEl);
                leftWrap.appendChild(metaEl);

                const pickLabel = document.createElement('span');
                pickLabel.className = 'text-[11px] font-bold text-blue-700 shrink-0';
                pickLabel.textContent = 'Pilih';

                btn.appendChild(leftWrap);
                btn.appendChild(pickLabel);

                btn.addEventListener('mousedown', (ev) => {
                    ev.preventDefault();
                    selectStudent(student);
                });
                btn.addEventListener('mouseenter', () => {
                    activeIndex = idx;
                    updateActiveHighlight();
                });

                dropdown.appendChild(btn);
            });

            if (filtered.length > 30) {
                const moreInfo = document.createElement('div');
                moreInfo.className = 'px-3.5 py-2 text-[11px] text-slate-600 bg-slate-50 text-center';
                moreInfo.textContent = `Menampilkan 30 dari ${filtered.length} siswa. Ketik nama/NISN untuk menyaring.`;
                dropdown.appendChild(moreInfo);
            }
        }

        searchInput.addEventListener('focus', () => {
            if (!hiddenInput.value) {
                renderMatches(searchInput.value);
                setDropdownOpen(true);
            }
        });

        searchInput.addEventListener('input', () => {
            if (hiddenInput.value) {
                hiddenInput.value = '';
                if (selectedCard) selectedCard.classList.add('hidden');
            }
            if (clearBtn) clearBtn.classList.toggle('hidden', searchInput.value.trim() === '');
            renderMatches(searchInput.value);
            setDropdownOpen(true);
        });

        searchInput.addEventListener('keydown', (e) => {
            if (dropdown.classList.contains('hidden')) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    renderMatches(searchInput.value);
                    setDropdownOpen(true);
                }
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (currentMatches.length > 0) {
                    activeIndex = (activeIndex + 1) % currentMatches.length;
                    updateActiveHighlight();
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (currentMatches.length > 0) {
                    activeIndex = (activeIndex <= 0 ? currentMatches.length : activeIndex) - 1;
                    updateActiveHighlight();
                }
            } else if (e.key === 'Enter') {
                if (activeIndex >= 0 && currentMatches[activeIndex]) {
                    e.preventDefault();
                    selectStudent(currentMatches[activeIndex]);
                } else if (currentMatches.length === 1) {
                    e.preventDefault();
                    selectStudent(currentMatches[0]);
                }
            } else if (e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                setDropdownOpen(false);
            }
        });

        clearBtn?.addEventListener('click', () => clearSelection(true));
        changeBtn?.addEventListener('click', () => clearSelection(true));

        document.addEventListener('click', (e) => {
            if (!container.contains(e.target)) {
                setDropdownOpen(false);
            }
        });

        form?.addEventListener('submit', (e) => {
            if (!hiddenInput.value.trim()) {
                e.preventDefault();
                e.stopImmediatePropagation();
                renderMatches(searchInput.value);
                setDropdownOpen(true);
                searchInput.focus();
                PresPorModal.showFeedback({
                    tipe: 'error',
                    title: 'Siswa Belum Dipilih',
                    message: 'Silakan cari dan pilih siswa dari daftar dropdown terlebih dahulu.'
                });
            }
        }, true);

        return {
            reset() {
                searchInput.value = '';
                clearSelection(false);
                setDropdownOpen(false);
            }
        };
    }

    let adminPrestasiPreviewUrl = null;
    let adminPortoPreviewUrl = null;

    function resetAdminPrestasiPreview() {
        const wrap = document.getElementById('admin-prestasi-bukti-preview-wrap');
        const img = document.getElementById('admin-prestasi-bukti-preview-img');
        const pdfBox = document.getElementById('admin-prestasi-bukti-preview-pdf');
        const label = document.getElementById('admin-prestasi-bukti-file-label');

        if (adminPrestasiPreviewUrl) {
            URL.revokeObjectURL(adminPrestasiPreviewUrl);
            adminPrestasiPreviewUrl = null;
        }
        if (img) {
            img.src = '';
            img.classList.add('hidden');
        }
        if (pdfBox) pdfBox.classList.add('hidden');
        if (label) label.textContent = '';
        if (wrap) wrap.classList.add('hidden');
    }

    function resetAdminPortoPreview() {
        const wrap = document.getElementById('admin-porto-file-preview-wrap');
        const img = document.getElementById('admin-porto-file-preview');
        const label = document.getElementById('admin-porto-file-label');

        if (adminPortoPreviewUrl) {
            URL.revokeObjectURL(adminPortoPreviewUrl);
            adminPortoPreviewUrl = null;
        }
        if (img) img.src = '';
        if (label) label.textContent = '';
        if (wrap) wrap.classList.add('hidden');
    }

    function formatFileSizeKbMb(bytes) {
        return bytes >= 1024 * 1024
            ? `${(bytes / (1024 * 1024)).toFixed(2)} MB`
            : `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }

    function onAdminPortoTypeChange(mode) {
        const groupLink = document.getElementById('admin-porto-group-link');
        const groupImg = document.getElementById('admin-porto-group-img');
        const groupText = document.getElementById('admin-porto-group-text');
        const inputLink = document.getElementById('admin-porto-link');
        const inputFile = document.getElementById('admin-porto-file');
        const inputText = document.getElementById('admin-porto-text');

        groupLink?.classList.add('hidden');
        groupImg?.classList.add('hidden');
        groupText?.classList.add('hidden');

        if (inputLink) inputLink.required = false;
        if (inputFile) inputFile.required = false;
        if (inputText) inputText.required = false;

        if (mode === 'img') {
            groupImg?.classList.remove('hidden');
            if (inputFile) inputFile.required = true;
        } else if (mode === 'text') {
            groupText?.classList.remove('hidden');
            if (inputText) inputText.required = true;
        } else {
            groupLink?.classList.remove('hidden');
            if (inputLink) inputLink.required = true;
        }
    }

    function openDrawerSiswa() {
        closeAllDrawers();
        document.getElementById('admin-drawer-siswa-title').textContent = 'Tambah Siswa Baru';
        document.getElementById('admin-drawer-siswa-submit').textContent = 'Simpan Data Siswa';
        document.getElementById('admin-form-siswa').reset();
        document.getElementById('admin-siswa-id').value = '';
        document.getElementById('admin-siswa-gmail').value = '';
        document.getElementById('admin-siswa-password').value = '';
        document.getElementById('admin-siswa-foto-existing').value = '';
        updateAdminFotoPreview('');
        document.getElementById('admin-drawer-backdrop').classList.add('backdrop-active');
        document.getElementById('admin-drawer-siswa').classList.add('drawer-open');
    }

    function editSiswa(siswa) {
        closeAllDrawers();
        document.getElementById('admin-drawer-siswa-title').textContent = 'Edit Data Siswa: ' + siswa.nama;
        document.getElementById('admin-drawer-siswa-submit').textContent = 'Perbarui Data Siswa';
        document.getElementById('admin-siswa-id').value = siswa.id_user;
        document.getElementById('admin-siswa-nisn').value = siswa.nisn;
        document.getElementById('admin-siswa-nama').value = siswa.nama;
        document.getElementById('admin-siswa-kelas').value = siswa.kelas;
        document.getElementById('admin-siswa-gmail').value = siswa.gmail;
        document.getElementById('admin-siswa-alamat').value = siswa.alamat || '';
        document.getElementById('admin-siswa-foto-existing').value = siswa.pas_foto || '';
        document.getElementById('admin-siswa-foto-file').value = '';
        updateAdminFotoPreview(siswa.pas_foto || '');
        document.getElementById('admin-siswa-password').value = '';
        document.getElementById('admin-drawer-backdrop').classList.add('backdrop-active');
        document.getElementById('admin-drawer-siswa').classList.add('drawer-open');
    }

    function closeDrawerSiswa() {
        document.getElementById('admin-drawer-siswa')?.classList.remove('drawer-open');
        document.getElementById('admin-drawer-backdrop')?.classList.remove('backdrop-active');
    }

    function openDrawerPrestasi() {
        closeAllDrawers();
        document.getElementById('admin-form-prestasi')?.reset();
        adminStudentPickers.prestasi?.reset();
        resetAdminPrestasiPreview();
        const dateEl = document.getElementById('admin-prestasi-tanggal');
        if (dateEl) {
            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const dd = String(now.getDate()).padStart(2, '0');
            dateEl.value = `${yyyy}-${mm}-${dd}`;
        }
        document.getElementById('admin-drawer-backdrop')?.classList.add('backdrop-active');
        document.getElementById('admin-drawer-prestasi')?.classList.add('drawer-open');
    }

    function closeDrawerPrestasi() {
        document.getElementById('admin-drawer-prestasi')?.classList.remove('drawer-open');
        document.getElementById('admin-drawer-backdrop')?.classList.remove('backdrop-active');
    }

    function openDrawerPortofolio() {
        closeAllDrawers();
        document.getElementById('admin-form-portofolio')?.reset();
        adminStudentPickers.porto?.reset();
        resetAdminPortoPreview();
        const tipeEl = document.getElementById('admin-porto-tipe');
        if (tipeEl) tipeEl.value = 'link';
        onAdminPortoTypeChange('link');
        document.getElementById('admin-drawer-backdrop')?.classList.add('backdrop-active');
        document.getElementById('admin-drawer-portofolio')?.classList.add('drawer-open');
    }

    function closeDrawerPortofolio() {
        document.getElementById('admin-drawer-portofolio')?.classList.remove('drawer-open');
        document.getElementById('admin-drawer-backdrop')?.classList.remove('backdrop-active');
    }

    function closeAllDrawers() {
        closeDrawerSiswa();
        closeDrawerPrestasi();
        closeDrawerPortofolio();
        document.getElementById('admin-drawer-backdrop')?.classList.remove('backdrop-active');
        closeEvidenceModal();
    }

    async function hapusSiswa(idUser, nama) {
        const accepted = await PresPorModal.confirm({
            title: 'Hapus Data Siswa',
            message: `Apakah Anda yakin ingin menghapus siswa "${nama}"? Semua relasi berkas prestasi dan portofolio miliknya akan ikut terhapus.`,
            confirmLabel: 'Ya, Hapus Siswa',
            tone: 'danger'
        });
        if (!accepted) {
            return;
        }
        window.location.href = `proses_validasi.php?aksi=hapus_siswa&id_user=${idUser}`;
    }

    function showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `p-4 rounded-xl shadow-lg border-2 text-xs font-bold pointer-events-auto transition duration-200 ${
            type === 'error' ? 'bg-rose-50 border-rose-300 text-rose-800' : 'bg-emerald-50 border-emerald-300 text-emerald-800'
        }`;
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 3200);
    }

    document.addEventListener('DOMContentLoaded', () => {
        filterPrestasiTable();
        filterPortoTable();

        adminStudentPickers.prestasi = initAdminStudentPicker('admin-prestasi', 'admin-form-prestasi');
        adminStudentPickers.porto = initAdminStudentPicker('admin-porto', 'admin-form-portofolio');
        onAdminPortoTypeChange(document.getElementById('admin-porto-tipe')?.value || 'link');

        const prestasiFileInput = document.getElementById('admin-prestasi-bukti-file');
        prestasiFileInput?.addEventListener('change', () => {
            const file = prestasiFileInput.files && prestasiFileInput.files[0];
            if (!file) {
                resetAdminPrestasiPreview();
                return;
            }
            resetAdminPrestasiPreview();
            const wrap = document.getElementById('admin-prestasi-bukti-preview-wrap');
            const img = document.getElementById('admin-prestasi-bukti-preview-img');
            const pdfBox = document.getElementById('admin-prestasi-bukti-preview-pdf');
            const label = document.getElementById('admin-prestasi-bukti-file-label');

            if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                pdfBox?.classList.remove('hidden');
            } else if (file.type.startsWith('image/')) {
                adminPrestasiPreviewUrl = URL.createObjectURL(file);
                if (img) {
                    img.src = adminPrestasiPreviewUrl;
                    img.classList.remove('hidden');
                }
            }
            if (label) {
                label.textContent = `${file.name} (${formatFileSizeKbMb(file.size)})`;
            }
            wrap?.classList.remove('hidden');
        });

        const portoFileInput = document.getElementById('admin-porto-file');
        portoFileInput?.addEventListener('change', () => {
            const file = portoFileInput.files && portoFileInput.files[0];
            if (!file || !file.type.startsWith('image/')) {
                resetAdminPortoPreview();
                return;
            }
            resetAdminPortoPreview();
            const wrap = document.getElementById('admin-porto-file-preview-wrap');
            const img = document.getElementById('admin-porto-file-preview');
            const label = document.getElementById('admin-porto-file-label');

            adminPortoPreviewUrl = URL.createObjectURL(file);
            if (img) img.src = adminPortoPreviewUrl;
            if (label) label.textContent = `${file.name} (${formatFileSizeKbMb(file.size)})`;
            wrap?.classList.remove('hidden');
        });

        const fotoInput = document.getElementById('admin-siswa-foto-file');
        const fotoClear = document.getElementById('admin-siswa-foto-clear');
        if (fotoInput) {
            fotoInput.addEventListener('change', () => {
                const file = fotoInput.files && fotoInput.files[0];
                if (file) {
                    updateAdminFotoPreview(URL.createObjectURL(file));
                } else {
                    updateAdminFotoPreview(document.getElementById('admin-siswa-foto-existing')?.value || '');
                }
            });
        }
        if (fotoClear) {
            fotoClear.addEventListener('change', () => {
                if (fotoClear.checked) {
                    if (fotoInput) fotoInput.value = '';
                    const status = document.getElementById('admin-siswa-foto-status');
                    if (status) status.textContent = 'Foto akan dihapus saat disimpan';
                } else {
                    updateAdminFotoPreview(document.getElementById('admin-siswa-foto-existing')?.value || '');
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            const feedbackOpen = !document.getElementById('prespor-feedback-modal')?.classList.contains('hidden');
            const confirmOpen = !document.getElementById('prespor-confirm-modal')?.classList.contains('hidden');
            if (feedbackOpen || confirmOpen) return;
            closeAllDrawers();
        });

        <?php if (!empty($pesanSukses)): ?>
            showToast(<?= json_encode($pesanSukses) ?>, 'success');
        <?php endif; ?>
        <?php if (!empty($pesanError)): ?>
            PresPorModal.showFeedback({
                tipe: 'error',
                title: 'Gagal Memproses Data',
                message: <?= json_encode($pesanError) ?>
            });
        <?php endif; ?>
    });
</script>
<?php require_once __DIR__ . '/../includes/ui_modals.php'; ?>
</body>
</html>
