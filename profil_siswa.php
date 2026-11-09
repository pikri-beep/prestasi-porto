
<?php

require_once "config/database.php";

function aman($data) {
    return htmlspecialchars($data ?? "", ENT_QUOTES, "UTF-8");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

// Mengambil data siswa
$stmt = $pdo->prepare("
    SELECT id_user, nama, kelas, alamat, pas_foto
    FROM users
    WHERE id_user = :id
    AND role = 'user'
    LIMIT 1
");

$stmt->execute(["id" => $id]);
$siswa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    header("Location: index.php");
    exit;
}

// Mengambil prestasi yang diterima
$stmt = $pdo->prepare("
    SELECT id_prestasi, prestasi, tanggal, bukti_prestasi
    FROM prestasi
    WHERE id_user = :id
    AND status = 'diterima'
    ORDER BY tanggal DESC
");

$stmt->execute(["id" => $id]);
$prestasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mengambil portofolio yang diterima
$stmt = $pdo->prepare("
    SELECT id_portofolio, portofolio, deskripsi, bukti_portofolio
    FROM portofolio
    WHERE id_user = :id
    AND status = 'diterima'
    ORDER BY id_portofolio DESC
");

$stmt->execute(["id" => $id]);
$portofolio = $stmt->fetchAll(PDO::FETCH_ASSOC);

function tampilkanBukti($path) {
    if (empty($path)) {
        echo '<div class="bukti-kosong">Bukti tidak tersedia</div>';
        return;
    }

    $path = ltrim($path, "/");

    if (strpos($path, "uploads/") !== 0 || strpos($path, "..") !== false) {
        echo '<div class="bukti-kosong">Bukti tidak tersedia</div>';
        return;
    }

    $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"])) {
        echo '<img src="' . aman($path) . '" alt="Bukti">';
    } elseif ($ekstensi === "pdf") {
        echo '<a href="' . aman($path) . '" target="_blank">Lihat Dokumen PDF</a>';
    } else {
        echo '<div class="bukti-kosong">Format bukti tidak dikenali</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa - PRESPOR</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #222;
        }

        nav {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            color: #2563eb;
        }

        nav a {
            text-decoration: none;
            color: #444;
            margin-left: 22px;
            font-weight: 600;
        }

        nav a:hover {
            color: #2563eb;
        }

        .container {
            width: 86%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .kembali {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .profil-card {
            background: white;
            padding: 30px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            gap: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            margin-bottom: 35px;
        }

        .foto {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            background: #eee;
        }

        .profil-info h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .profil-info p {
            color: #777;
            margin-bottom: 7px;
        }

        .bagian {
            margin-bottom: 40px;
        }

        .bagian h2 {
            font-size: 23px;
            margin-bottom: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .bukti {
            height: 180px;
            background: #eef2ff;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .bukti img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .bukti-kosong {
            color: #777;
            padding: 20px;
        }

        .isi {
            padding: 18px;
        }

        .isi h3 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .isi p {
            color: #777;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 13px;
        }

        .tanggal {
            font-size: 13px;
            color: #888;
        }

        .detail {
            display: inline-block;
            padding: 9px 14px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
        }

        .kosong {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            color: #777;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #888;
            margin-top: 50px;
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 7px;
                font-size: 13px;
            }

            .profil-card {
                flex-direction: column;
                text-align: center;
            }

            .profil-info h1 {
                font-size: 23px;
            }

            .container {
                width: 90%;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">PRESPOR</div>

    <div>
        <a href="index.php">Beranda</a>
        <a href="prestasi.php">Prestasi</a>
        <a href="portofolio.php">Portofolio</a>
        <a href="auth/login.php">Login</a>
    </div>
</nav>

<div class="container">

    <a href="index.php" class="kembali">
        &larr; Kembali ke Beranda
    </a>

    <div class="profil-card">

        <?php if (!empty($siswa["pas_foto"])): ?>
            <img
                src="<?= aman($siswa["pas_foto"]) ?>"
                class="foto"
                alt="Foto siswa"
            >
        <?php else: ?>
            <div class="foto"></div>
        <?php endif; ?>

        <div class="profil-info">
            <h1><?= aman($siswa["nama"]) ?></h1>
            <p>Kelas: <?= aman($siswa["kelas"]) ?></p>
            <p>Alamat: <?= aman($siswa["alamat"]) ?></p>
        </div>

    </div>

    <section class="bagian">

        <h2>Prestasi Siswa</h2>

        <?php if (count($prestasi) > 0): ?>

            <div class="grid">

                <?php foreach ($prestasi as $p): ?>

                    <div class="card">

                        <div class="bukti">
                            <?php tampilkanBukti($p["bukti_prestasi"]); ?>
                        </div>

                        <div class="isi">

                            <h3><?= aman($p["prestasi"]) ?></h3>

                            <p class="tanggal">
                                <?= date("d F Y", strtotime($p["tanggal"])) ?>
                            </p>

                            <a
                                href="detail_prestasi.php?id=<?= (int)$p["id_prestasi"] ?>"
                                class="detail"
                            >
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="kosong">
                Belum ada prestasi yang diterima.
            </div>

        <?php endif; ?>

    </section>

    <section class="bagian">

        <h2>Portofolio Siswa</h2>

        <?php if (count($portofolio) > 0): ?>

            <div class="grid">

                <?php foreach ($portofolio as $p): ?>

                    <div class="card">

                        <div class="bukti">
                            <?php tampilkanBukti($p["bukti_portofolio"]); ?>
                        </div>

                        <div class="isi">

                            <h3><?= aman($p["portofolio"]) ?></h3>

                            <p>
                                <?= aman(mb_strimwidth($p["deskripsi"] ?? "", 0, 100, "...")) ?>
                            </p>

                            <a
                                href="detail_portofolio.php?id=<?= (int)$p["id_portofolio"] ?>"
                                class="detail"
                            >
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="kosong">
                Belum ada portofolio yang diterima.
            </div>

        <?php endif; ?>

    </section>

</div>

<footer>
    &copy; <?= date("Y") ?> PRESPOR - Sistem Informasi Portofolio dan Prestasi Siswa
</footer>

</body>
</html>
