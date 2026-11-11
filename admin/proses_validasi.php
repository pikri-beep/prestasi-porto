<?php
require_once "../functions/auth.php";
cekAdmin();
require_once "../config/database.php";
require_once __DIR__ . "/../functions/upload.php";

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
          || (isset($_REQUEST['ajax']) && $_REQUEST['ajax'] == '1')
          || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

function kirimResponse($sukses, $pesan, $redirectUrl = "dashboard.php") {
    global $isAjax;
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => (bool)$sukses,
            'success' => (bool)$sukses,
            'title' => $sukses ? 'Berhasil' : 'Gagal Memproses Data',
            'message' => $pesan,
            'redirect' => $redirectUrl,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($sukses) {
        header("Location: $redirectUrl" . (strpos($redirectUrl, '?') !== false ? '&' : '?') . "sukses=" . urlencode($pesan));
    } else {
        header("Location: $redirectUrl" . (strpos($redirectUrl, '?') !== false ? '&' : '?') . "error=" . urlencode($pesan));
    }
    exit;
}

function findValidAdminTargetStudent(PDO $pdo, int $idUser): ?array {
    if ($idUser <= 0) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT id_user, nisn, nama, kelas, pas_foto FROM users WHERE id_user = ? AND roles = 'user'");
    $stmt->execute([$idUser]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

$aksi = $_REQUEST['aksi'] ?? '';

try {
    if ($aksi === 'validasi_prestasi') {
        $id_prestasi = (int)($_REQUEST['id_prestasi'] ?? 0);
        $status = $_REQUEST['status'] ?? '';

        if ($id_prestasi <= 0 || !in_array($status, ['diterima', 'ditolak', 'pending'], true)) {
            kirimResponse(false, 'Parameter validasi prestasi tidak valid.', 'dashboard.php?tab=kurasi');
        }

        $stmt = $pdo->prepare("UPDATE prestasi SET status = ? WHERE id_prestasi = ?");
        $stmt->execute([$status, $id_prestasi]);

        $statusText = ($status === 'diterima') ? 'disetujui' : (($status === 'ditolak') ? 'ditolak' : 'dikembalikan ke antrean kurasi');
        kirimResponse(true, "Prestasi berhasil $statusText dan diperbarui di sistem.", 'dashboard.php?tab=kurasi');

    } elseif ($aksi === 'validasi_portofolio') {
        $id_portofolio = (int)($_REQUEST['id_portofolio'] ?? 0);
        $status = $_REQUEST['status'] ?? '';

        if ($id_portofolio <= 0 || !in_array($status, ['diterima', 'ditolak', 'pending'], true)) {
            kirimResponse(false, 'Parameter validasi portofolio tidak valid.', 'dashboard.php?tab=portofolio');
        }

        $stmt = $pdo->prepare("UPDATE portofolio SET status = ? WHERE id_portofolio = ?");
        $stmt->execute([$status, $id_portofolio]);

        $statusText = ($status === 'diterima') ? 'disetujui' : (($status === 'ditolak') ? 'ditolak' : 'dikembalikan ke antrean kurasi');
        kirimResponse(true, "Karya portofolio berhasil $statusText dan dipublikasikan.", 'dashboard.php?tab=portofolio');

    } elseif ($aksi === 'simpan_siswa') {
        $id_user = (int)($_POST['id_user'] ?? 0);
        $nisn = trim($_POST['nisn'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        $gmail = trim($_POST['gmail'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $password = $_POST['password'] ?? '';
        $hapusFoto = (($_POST['hapus_pas_foto'] ?? '') === '1');
        $fallbackPostFoto = isset($_POST['pas_foto']) && is_string($_POST['pas_foto'])
            ? trim($_POST['pas_foto'])
            : null;

        if ($nisn === '' || $nama === '' || $kelas === '' || $gmail === '') {
            kirimResponse(false, 'NISN, Nama, Kelas, dan Gmail wajib diisi.', 'dashboard.php?tab=siswa');
        }

        $hapusBerkasLokal = function (?string $relPath): void {
            if (empty($relPath) || str_starts_with($relPath, 'http://') || str_starts_with($relPath, 'https://')) {
                return;
            }
            $folder = realpath(__DIR__ . '/../uploads/foto_profil/');
            $target = realpath(__DIR__ . '/../' . ltrim($relPath, '/'));
            if ($folder !== false && $target !== false && strpos($target, $folder . DIRECTORY_SEPARATOR) === 0 && is_file($target)) {
                @unlink($target);
            }
        };

        $prosesFotoUpload = function (string $existingPath) use ($hapusFoto, $fallbackPostFoto, $hapusBerkasLokal): string {
            if (isset($_FILES['pas_foto']) && ($_FILES['pas_foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['pas_foto'];
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    throw new RuntimeException('Terjadi kesalahan saat mengunggah berkas pas foto.');
                }
                if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
                    throw new RuntimeException('Ukuran berkas pas foto maksimal adalah 2 MB.');
                }
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $mimeMap = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                ];
                if (!isset($mimeMap[$mime])) {
                    throw new RuntimeException('Format pas foto harus berupa JPG, PNG, atau WebP.');
                }
                $folder = __DIR__ . '/../uploads/foto_profil/';
                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }
                $namaFile = uniqid('foto_') . '.' . $mimeMap[$mime];
                if (!move_uploaded_file($file['tmp_name'], $folder . $namaFile)) {
                    throw new RuntimeException('Gagal menyimpan berkas pas foto ke server.');
                }
                if ($existingPath !== '') {
                    $hapusBerkasLokal($existingPath);
                }
                return 'uploads/foto_profil/' . $namaFile;
            }

            if ($hapusFoto) {
                if ($existingPath !== '') {
                    $hapusBerkasLokal($existingPath);
                }
                return '';
            }

            if ($fallbackPostFoto !== null && $fallbackPostFoto !== '') {
                return $fallbackPostFoto;
            }

            return $existingPath;
        };

        if ($id_user > 0) {
            $stmtCek = $pdo->prepare("SELECT COUNT(*) FROM users WHERE (nisn = ? OR gmail = ?) AND id_user != ?");
            $stmtCek->execute([$nisn, $gmail, $id_user]);
            if ($stmtCek->fetchColumn() > 0) {
                kirimResponse(false, 'NISN atau Gmail sudah digunakan siswa lain.', 'dashboard.php?tab=siswa');
            }

            $stmtOld = $pdo->prepare("SELECT pas_foto FROM users WHERE id_user = ? AND roles = 'user'");
            $stmtOld->execute([$id_user]);
            $oldUser = $stmtOld->fetch(PDO::FETCH_ASSOC);
            if (!$oldUser) {
                kirimResponse(false, 'Data siswa tidak ditemukan.', 'dashboard.php?tab=siswa');
            }

            $existingFoto = (string)($oldUser['pas_foto'] ?? $_POST['pas_foto_existing'] ?? '');
            try {
                $pas_foto = $prosesFotoUpload($existingFoto);
            } catch (RuntimeException $uploadErr) {
                kirimResponse(false, $uploadErr->getMessage(), 'dashboard.php?tab=siswa');
            }

            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET nisn = ?, nama = ?, kelas = ?, alamat = ?, gmail = ?, pas_foto = ?, password = ? WHERE id_user = ?");
                $stmt->execute([$nisn, $nama, $kelas, $alamat, $gmail, $pas_foto, $hash, $id_user]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET nisn = ?, nama = ?, kelas = ?, alamat = ?, gmail = ?, pas_foto = ? WHERE id_user = ?");
                $stmt->execute([$nisn, $nama, $kelas, $alamat, $gmail, $pas_foto, $id_user]);
            }

            kirimResponse(true, "Data siswa $nama berhasil diperbarui.", 'dashboard.php?tab=siswa');

        } else {
            $stmtCek = $pdo->prepare("SELECT COUNT(*) FROM users WHERE nisn = ? OR gmail = ?");
            $stmtCek->execute([$nisn, $gmail]);
            if ($stmtCek->fetchColumn() > 0) {
                kirimResponse(false, 'NISN atau Gmail sudah terdaftar di sistem.', 'dashboard.php?tab=siswa');
            }

            try {
                $pas_foto = $prosesFotoUpload('');
            } catch (RuntimeException $uploadErr) {
                kirimResponse(false, $uploadErr->getMessage(), 'dashboard.php?tab=siswa');
            }

            $passRaw = !empty($password) ? $password : 'siswa123';
            $hash = password_hash($passRaw, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (nisn, nama, kelas, alamat, gmail, pas_foto, password, roles) VALUES (?, ?, ?, ?, ?, ?, ?, 'user')");
            $stmt->execute([$nisn, $nama, $kelas, $alamat, $gmail, $pas_foto, $hash]);

            kirimResponse(true, "Siswa baru $nama berhasil ditambahkan ke database.", 'dashboard.php?tab=siswa');
        }

    } elseif ($aksi === 'hapus_siswa') {
        $id_user = (int)($_REQUEST['id_user'] ?? 0);
        if ($id_user <= 0) {
            kirimResponse(false, 'ID siswa tidak valid.', 'dashboard.php?tab=siswa');
        }

        $stmtOld = $pdo->prepare("SELECT pas_foto FROM users WHERE id_user = ? AND roles = 'user'");
        $stmtOld->execute([$id_user]);
        $oldFoto = (string)($stmtOld->fetchColumn() ?: '');
        if ($oldFoto !== '' && !str_starts_with($oldFoto, 'http')) {
            $folder = realpath(__DIR__ . '/../uploads/foto_profil/');
            $target = realpath(__DIR__ . '/../' . ltrim($oldFoto, '/'));
            if ($folder !== false && $target !== false && strpos($target, $folder . DIRECTORY_SEPARATOR) === 0 && is_file($target)) {
                @unlink($target);
            }
        }

        // Hapus relasi prestasi & portofolio milik siswa
        $stmtPres = $pdo->prepare("DELETE FROM prestasi WHERE id_user = ?");
        $stmtPres->execute([$id_user]);

        $stmtPorto = $pdo->prepare("DELETE FROM portofolio WHERE id_user = ?");
        $stmtPorto->execute([$id_user]);

        $stmtUser = $pdo->prepare("DELETE FROM users WHERE id_user = ? AND roles = 'user'");
        $stmtUser->execute([$id_user]);

        kirimResponse(true, 'Data siswa beserta berkas terkait berhasil dihapus dari sistem.', 'dashboard.php?tab=siswa');

    } elseif ($aksi === 'tambah_prestasi') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            kirimResponse(false, 'Metode request tidak valid.', 'dashboard.php?tab=kurasi');
        }

        $siswa = findValidAdminTargetStudent($pdo, (int)($_POST['id_user'] ?? 0));
        if (!$siswa) {
            kirimResponse(false, 'Silakan pilih siswa yang valid dari daftar master data siswa.', 'dashboard.php?tab=kurasi');
        }

        $prestasi = trim($_POST['prestasi'] ?? '');
        $tanggal = trim($_POST['tanggal'] ?? '');
        if ($prestasi === '' || $tanggal === '') {
            kirimResponse(false, 'Nama kejuaraan / prestasi dan tanggal capaian wajib diisi lengkap.', 'dashboard.php?tab=kurasi');
        }
        if (mb_strlen($prestasi, 'UTF-8') > 200) {
            kirimResponse(false, 'Nama prestasi maksimal 200 karakter.', 'dashboard.php?tab=kurasi');
        }

        $dateObj = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $tanggal) {
            kirimResponse(false, 'Format tanggal prestasi tidak valid.', 'dashboard.php?tab=kurasi');
        }

        if (!isset($_FILES['bukti_prestasi']) || ($_FILES['bukti_prestasi']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            kirimResponse(false, 'Dokumen bukti piagam atau sertifikat wajib diunggah.', 'dashboard.php?tab=kurasi');
        }

        $upload = presporUploadBukti($_FILES['bukti_prestasi'], [
            'targetDir' => __DIR__ . '/../uploads/bukti_prestasi/',
            'relativePrefix' => 'uploads/bukti_prestasi/',
            'filePrefix' => 'prestasi_',
            'maxBytes' => 5 * 1024 * 1024,
            'allowedMimes' => presporAllowedDocMimes(),
            'label' => 'berkas bukti prestasi',
        ]);

        if (!$upload['ok']) {
            kirimResponse(false, $upload['message'], 'dashboard.php?tab=kurasi');
        }

        $stmtInsert = $pdo->prepare("
            INSERT INTO prestasi (id_user, nisn, nama, kelas, pas_foto, prestasi, bukti_prestasi, tanggal, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'diterima')
        ");
        $stmtInsert->execute([
            (int)$siswa['id_user'],
            $siswa['nisn'],
            $siswa['nama'],
            $siswa['kelas'],
            $siswa['pas_foto'],
            $prestasi,
            $upload['path'],
            $tanggal,
        ]);

        kirimResponse(true, "Prestasi untuk {$siswa['nama']} berhasil ditambahkan dan langsung disetujui.", 'dashboard.php?tab=kurasi');

    } elseif ($aksi === 'tambah_portofolio') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            kirimResponse(false, 'Metode request tidak valid.', 'dashboard.php?tab=portofolio');
        }

        $siswa = findValidAdminTargetStudent($pdo, (int)($_POST['id_user'] ?? 0));
        if (!$siswa) {
            kirimResponse(false, 'Silakan pilih siswa yang valid dari daftar master data siswa.', 'dashboard.php?tab=portofolio');
        }

        $judul = trim($_POST['portofolio'] ?? '');
        $tipeBukti = $_POST['tipe_bukti'] ?? 'link';
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if ($judul === '') {
            kirimResponse(false, 'Judul proyek atau karya portofolio wajib diisi.', 'dashboard.php?tab=portofolio');
        }
        if (!in_array($tipeBukti, ['link', 'img', 'text'], true)) {
            kirimResponse(false, 'Format bukti karya tidak valid.', 'dashboard.php?tab=portofolio');
        }

        $bukti = '';
        if ($tipeBukti === 'img') {
            if (!isset($_FILES['bukti_portofolio_file']) || ($_FILES['bukti_portofolio_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                kirimResponse(false, 'Berkas gambar bukti karya wajib diunggah.', 'dashboard.php?tab=portofolio');
            }

            $upload = presporUploadBukti($_FILES['bukti_portofolio_file'], [
                'targetDir' => __DIR__ . '/../uploads/portofolio/',
                'relativePrefix' => 'uploads/portofolio/',
                'filePrefix' => 'porto_',
                'maxBytes' => 5 * 1024 * 1024,
                'allowedMimes' => presporAllowedImageMimes(),
                'label' => 'gambar bukti portofolio',
            ]);

            if (!$upload['ok']) {
                kirimResponse(false, $upload['message'], 'dashboard.php?tab=portofolio');
            }

            $bukti = $upload['path'];
        } elseif ($tipeBukti === 'text') {
            $bukti = trim($_POST['bukti_portofolio_text'] ?? '');
            if ($bukti === '') {
                kirimResponse(false, 'Isi teks bukti atau ringkasan laporan wajib diisi.', 'dashboard.php?tab=portofolio');
            }
        } else {
            $bukti = trim($_POST['bukti_portofolio_link'] ?? '');
            if ($bukti === '' || !filter_var($bukti, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $bukti)) {
                kirimResponse(false, 'Tautan URL bukti karya wajib diisi dengan alamat http:// atau https:// yang valid.', 'dashboard.php?tab=portofolio');
            }
        }

        $stmtInsert = $pdo->prepare("
            INSERT INTO portofolio (id_user, nisn, nama, kelas, pas_foto, portofolio, bukti_portofolio, status, deskripsi)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'diterima', ?)
        ");
        $stmtInsert->execute([
            (int)$siswa['id_user'],
            $siswa['nisn'],
            $siswa['nama'],
            $siswa['kelas'],
            $siswa['pas_foto'],
            $judul,
            $bukti,
            $deskripsi,
        ]);

        kirimResponse(true, "Portofolio untuk {$siswa['nama']} berhasil ditambahkan dan langsung disetujui.", 'dashboard.php?tab=portofolio');

    } else {
        kirimResponse(false, 'Aksi tidak dikenal.', 'dashboard.php');
    }

} catch (Exception $e) {
    kirimResponse(false, 'Terjadi kesalahan sistem: ' . $e->getMessage(), 'dashboard.php');
}
