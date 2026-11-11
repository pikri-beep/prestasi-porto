
<?php

require_once "config/database.php";

function aman($data) {
    return htmlspecialchars($data ?? "", ENT_QUOTES, "UTF-8");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: portofolio.php");
    exit;
}

$stmt = $pdo->prepare("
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
    WHERE p.id_portofolio = :id
    AND p.status = 'diterima'
    LIMIT 1
");

$stmt->execute(["id" => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header("Location: portofolio.php");
    exit;
}

function tampilkanBukti($path) {
    if (empty($path)) {
        echo '<div class="bukti-kosong">Bukti portofolio tidak tersedia.</div>';
        return;
    }

    $path = ltrim($path, "/");

    if (strpos($path, "uploads/") !== 0 || strpos($path, "..") !== false) {
        echo '<div class="bukti-kosong">Bukti portofolio tidak tersedia.</div>';
        return;
    }

    $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"])) {
        echo '<img class="gambar-bukti" src="' . aman($path) . '" alt="Bukti portofolio">';
    } elseif ($ekstensi === "pdf") {
        echo '<a class="pdf" href="' . aman($path) . '" target="_blank">Lihat Dokumen PDF</a>';
    } else {
        echo '<div class="bukti-kosong">Format bukti tidak dikenali.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Portofolio - PRESPOR</title>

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
            max-width: 850px;
            width: 90%;
            margin: 45px auto;
        }

        .kembali {
            display: inline-block;
            text-decoration: none;
            color: #2563eb;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .judul {
            font-size: 27px;
            margin-bottom: 15px;
        }

        .profil {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 20px 0 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            text-decoration: none;
            color: inherit;
        }

        .foto {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            object-fit: cover;
            background: #eee;
        }

        .nama {
            font-weight: bold;
            font-size: 17px;
        }

        .kelas {
            color: #888;
            margin-top: 5px;
            font-size: 14px;
        }

        .profil:hover .nama {
            color: #2563eb;
        }

        .informasi {
            margin-bottom: 25px;
        }

        .informasi label {
            display: block;
            color: #888;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .informasi p {
            font-size: 16px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .bukti-container {
            margin-top: 25px;
        }

        .bukti-container h3 {
            margin-bottom: 15px;
        }

        .gambar-bukti {
            width: 100%;
            max-height: 500px;
            object-fit: contain;
            border-radius: 10px;
            background: #f1f5f9;
        }

        .bukti-kosong {
            padding: 25px;
            background: #f1f5f9;
            color: #777;
            border-radius: 8px;
        }

        .pdf {
            display: inline-block;
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            border-radius: 7px;
            text-decoration: none;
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

            .card {
                padding: 20px;
            }

            .judul {
                font-size: 22px;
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

    <a href="portofolio.php" class="kembali">
        &larr; Kembali ke Daftar Portofolio
    </a>

    <div class="card">

        <h1 class="judul">
            <?= aman($data["portofolio"]) ?>
        </h1>

        <a
            href="profil_siswa.php?id=<?= (int)$data["id_user"] ?>"
            class="profil"
        >

            <?php if (!empty($data["pas_foto"])): ?>
                <img
                    src="<?= aman($data["pas_foto"]) ?>"
                    class="foto"
                    alt="Foto siswa"
                >
            <?php else: ?>
                <div class="foto"></div>
            <?php endif; ?>

            <div>
                <div class="nama">
                    <?= aman($data["nama"]) ?>
                </div>

                <div class="kelas">
                    <?= aman($data["kelas"]) ?>
                </div>
            </div>

        </a>

        <div class="informasi">
            <label>Nama Portofolio</label>
            <p><?= aman($data["portofolio"]) ?></p>
        </div>

        <div class="informasi">
            <label>Deskripsi Portofolio</label>
            <p><?= aman($data["deskripsi"] ?: "Tidak ada deskripsi.") ?></p>
        </div>

        <div class="bukti-container">
            <h3>Bukti Portofolio</h3>

            <?php tampilkanBukti($data["bukti_portofolio"]); ?>
        </div>

    </div>

</div>

<footer>
    &copy; <?= date("Y") ?> PRESPOR - Sistem Informasi Portofolio dan Prestasi Siswa
</footer>

</body>
</html>
