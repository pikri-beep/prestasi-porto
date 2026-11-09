
<?php

require_once "config/database.php";

function aman($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, "UTF-8");
}

// Mengambil prestasi yang sudah diterima admin
$stmt = $pdo->query("
    SELECT
        p.id_prestasi,
        p.id_user,
        p.nama,
        p.kelas,
        p.prestasi,
        p.tanggal,
        p.bukti_prestasi,
        u.pas_foto
    FROM prestasi p
    LEFT JOIN users u ON p.id_user = u.id_user
    WHERE p.status = 'diterima'
    ORDER BY RAND()
    LIMIT 4
");

$prestasi = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Mengambil portofolio yang sudah diterima admin
$stmt = $pdo->query("
    SELECT
        p.id_portofolio,
        p.id_user,
        p.nama,
        p.kelas,
        p.portofolio,
        p.deskripsi,
        p.bukti_portofolio,
        u.pas_foto
    FROM portofolio p
    LEFT JOIN users u ON p.id_user = u.id_user
    WHERE p.status = 'diterima'
    ORDER BY RAND()
    LIMIT 4
");

$portofolio = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Menampilkan bukti berdasarkan jenis file
function tampilkanBukti($path, $alt) {

    if (empty($path)) {
        echo '<div class="no-image">Bukti belum tersedia</div>';
        return;
    }

    $path = ltrim((string) $path, "/");

    // Pastikan path hanya berasal dari folder uploads
    if (
        strpos($path, "uploads/") !== 0 ||
        strpos($path, "..") !== false
    ) {
        echo '<div class="no-image">Bukti tidak valid</div>';
        return;
    }

    $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    $gambar = ["jpg", "jpeg", "png", "webp"];
    $dokumen = ["pdf"];

    $url = aman($path);

    if (in_array($ekstensi, $gambar)) {

        echo '
            <img
                src="' . $url . '"
                class="evidence-image"
                alt="' . aman($alt) . '"
                loading="lazy"
            >
        ';

    } elseif (in_array($ekstensi, $dokumen)) {

        echo '
            <div class="pdf-preview">
                <span>PDF</span>
                <a href="' . $url . '" target="_blank" rel="noopener">
                    Lihat Dokumen
                </a>
            </div>
        ';

    } else {

        echo '
            <div class="no-image">
                Format bukti tidak didukung
            </div>
        ';

    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PRESPOR - Beranda</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1e293b;
        }

        header {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #00000010;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #2563eb;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: #334155;
            font-weight: bold;
            font-size: 14px;
        }

        nav a:hover {
            color: #2563eb;
        }

        nav .login {
            background: #2563eb;
            color: white;
            padding: 11px 22px;
            border-radius: 8px;
        }

        nav .login:hover {
            background: #1d4ed8;
            color: white;
        }

        .hero {
            padding: 100px 8%;
            text-align: center;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            max-width: 700px;
            margin: auto;
        }

        .hero-buttons {
            margin-top: 30px;
        }

        .hero-buttons a {
            display: inline-block;
            padding: 13px 23px;
            margin: 5px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-white {
            background: white;
            color: #2563eb;
        }

        .btn-outline {
            border: 1px solid white;
            color: white;
        }

        .content {
            padding: 65px 8%;
        }

        .section-header {
            margin-bottom: 30px;
        }

        .section-header h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .section-header p {
            color: #64748b;
            line-height: 1.6;
        }

        .data-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .data-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 3px 15px #00000008;
            transition: 0.2s;
        }

        .data-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px #00000012;
        }

        .evidence-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .pdf-preview {
            width: 100%;
            height: 150px;
            background: #fee2e2;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 12px;
            color: #991b1b;
        }

        .pdf-preview span {
            font-size: 35px;
            font-weight: bold;
        }

        .pdf-preview a {
            color: #991b1b;
            font-weight: bold;
            text-decoration: none;
        }

        .no-image {
            width: 100%;
            height: 150px;
            background: #e2e8f0;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #64748b;
            font-size: 14px;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .student-photo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            background: #e2e8f0;
        }

        .student-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .student-class {
            font-size: 13px;
            color: #64748b;
        }

        .data-card h3 {
            font-size: 19px;
            margin-bottom: 12px;
            color: #1e293b;
        }

        .description {
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .date {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 18px;
        }

        .detail-link {
            display: inline-block;
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
            font-size: 14px;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .empty-data {
            background: white;
            padding: 30px;
            border-radius: 12px;
            color: #64748b;
            text-align: center;
            grid-column: 1 / -1;
        }

        .all-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 22px;
            background: #2563eb;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .all-link:hover {
            background: #1d4ed8;
        }

        .portfolio-section {
            background: #eef2ff;
        }

        footer {
            background: #1e293b;
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 14px;
        }

        @media (max-width: 700px) {

            header {
                flex-direction: column;
                gap: 20px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .hero {
                padding: 75px 6%;
            }

            .hero h1 {
                font-size: 30px;
            }

            .hero p {
                font-size: 15px;
            }

            .content {
                padding: 45px 6%;
            }

            .data-container {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>


    <!-- NAVBAR -->

    <header>

        <div class="logo">PRESPOR</div>

        <nav>

            <a href="index.php">Beranda</a>

            <a href="prestasi.php">Prestasi</a>

            <a href="portofolio.php">Portofolio</a>

            <a href="auth/login.php" class="login">Login</a>

        </nav>

    </header>


    <!-- HERO -->

    <section class="hero">

        <h1>Karya dan Prestasi Siswa</h1>

        <p>
            Selamat datang di PRESPOR, platform informasi
            portofolio dan prestasi siswa. Temukan berbagai
            pencapaian, karya, dan kreativitas siswa.
        </p>

        <div class="hero-buttons">

            <a href="prestasi.php" class="btn-white">
                Jelajahi Prestasi
            </a>

            <a href="portofolio.php" class="btn-outline">
                Jelajahi Portofolio
            </a>

        </div>

    </section>


    <!-- PRESTASI SISWA -->

    <section class="content">

        <div class="section-header">

            <h2>Prestasi Siswa</h2>

            <p>
                Berbagai pencapaian siswa yang telah
                divalidasi oleh admin.
            </p>

        </div>

        <div class="data-container">

            <?php if (!empty($prestasi)): ?>

                <?php foreach ($prestasi as $p): ?>

                    <div class="data-card">

                        <?php
                        tampilkanBukti(
                            $p["bukti_prestasi"],
                            "Bukti Prestasi"
                        );
                        ?>

                        <div class="student-info">

                            <?php if (!empty($p["pas_foto"])): ?>

                                <img
                                    src="<?= aman($p["pas_foto"]) ?>"
                                    class="student-photo"
                                    alt="Foto Siswa"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="student-photo"></div>

                            <?php endif; ?>

                            <div>

                                <p class="student-name">
                                    <?= aman($p["nama"]) ?>
                                </p>

                                <p class="student-class">
                                    Kelas <?= aman($p["kelas"]) ?>
                                </p>

                            </div>

                        </div>

                        <h3><?= aman($p["prestasi"]) ?></h3>

                        <p class="date">
                            Tanggal: <?= aman($p["tanggal"]) ?>
                        </p>

                        <a
                            href="detail_prestasi.php?id=<?= (int) $p["id_prestasi"] ?>"
                            class="detail-link"
                        >
                            Lihat Detail →
                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-data">
                    Belum ada prestasi siswa yang dipublikasikan.
                </div>

            <?php endif; ?>

        </div>

        <a href="prestasi.php" class="all-link">
            Lihat Semua Prestasi
        </a>

    </section>


    <!-- PORTOFOLIO SISWA -->

    <section class="content portfolio-section">

        <div class="section-header">

            <h2>Portofolio Siswa</h2>

            <p>
                Kumpulan karya, proyek, dan kreativitas
                siswa yang telah divalidasi oleh admin.
            </p>

        </div>

        <div class="data-container">

            <?php if (!empty($portofolio)): ?>

                <?php foreach ($portofolio as $p): ?>

                    <div class="data-card">

                        <?php
                        tampilkanBukti(
                            $p["bukti_portofolio"],
                            "Bukti Portofolio"
                        );
                        ?>

                        <div class="student-info">

                            <?php if (!empty($p["pas_foto"])): ?>

                                <img
                                    src="<?= aman($p["pas_foto"]) ?>"
                                    class="student-photo"
                                    alt="Foto Siswa"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="student-photo"></div>

                            <?php endif; ?>

                            <div>

                                <p class="student-name">
                                    <?= aman($p["nama"]) ?>
                                </p>

                                <p class="student-class">
                                    Kelas <?= aman($p["kelas"]) ?>
                                </p>

                            </div>

                        </div>

                        <h3><?= aman($p["portofolio"]) ?></h3>

                        <p class="description">
                            <?= aman($p["deskripsi"] ?? "") ?>
                        </p>

                        <a
                            href="detail_portofolio.php?id=<?= (int) $p["id_portofolio"] ?>"
                            class="detail-link"
                        >
                            Lihat Detail →
                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-data">
                    Belum ada portofolio siswa yang dipublikasikan.
                </div>

            <?php endif; ?>

        </div>

        <a href="portofolio.php" class="all-link">
            Lihat Semua Portofolio
        </a>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>
            &copy; <?= date("Y") ?>
            PRESPOR - Sistem Informasi Portofolio dan Prestasi Siswa
        </p>

    </footer>


</body>

</html>
