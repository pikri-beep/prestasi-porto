
<?php

require_once "config/database.php";

$cari = trim($_GET["cari"] ?? "");

$sql = "SELECT 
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
        WHERE p.status = 'diterima'";

if ($cari !== "") {
    $sql .= " AND (p.nama LIKE :cari OR p.kelas LIKE :cari OR p.portofolio LIKE :cari)";
}

$sql .= " ORDER BY p.id_portofolio DESC";

$stmt = $pdo->prepare($sql);

if ($cari !== "") {
    $stmt->bindValue(":cari", "%$cari%");
}

$stmt->execute();
$data_portofolio = $stmt->fetchAll(PDO::FETCH_ASSOC);

function aman($teks) {
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Siswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #222;
        }

        .navbar {
            background: #1e293b;
            padding: 16px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar h2 {
            font-size: 21px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        .navbar a:hover {
            color: #93c5fd;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .tombol-kembali {
            display: inline-block;
            padding: 10px 16px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .tombol-kembali:hover {
            background: #475569;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h1 {
            margin-bottom: 10px;
        }

        .search {
            margin-bottom: 25px;
        }

        .search input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .profil-siswa {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            text-decoration: none;
            color: inherit;
        }

        .profil-siswa img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            background: #eee;
        }

        .nama-siswa {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .profil-siswa:hover .nama-siswa {
            color: #2563eb;
        }

        .kelas {
            font-size: 13px;
            color: #777;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .deskripsi {
            color: #666;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .bukti {
            width: 100%;
            max-height: 220px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 15px;
            background: #f4f4f4;
        }

        .detail {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .detail:hover {
            background: #1d4ed8;
        }

        .kosong {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 12px;
            }

            .navbar a {
                margin: 0 7px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <h2>PRESpor</h2>

    <div>
        <a href="index.php">Beranda</a>
        <a href="prestasi.php">Prestasi</a>
        <a href="portofolio.php">Portofolio</a>
    </div>
</nav>

<div class="container">

    <a href="index.php" class="tombol-kembali">
        &larr; Kembali
    </a>

    <div class="judul">
        <h1>Portofolio Siswa</h1>
        <p>Daftar karya dan portofolio siswa yang telah diterima.</p>
    </div>

    <form method="GET" class="search">
        <input
            type="text"
            name="cari"
            placeholder="Cari nama siswa, kelas, atau portofolio..."
            value="<?= aman($cari) ?>"
        >
    </form>

    <?php if (count($data_portofolio) > 0): ?>

        <div class="grid">

            <?php foreach ($data_portofolio as $p): ?>

                <div class="card">

                    <a
                        href="profil_siswa.php?id=<?= (int)$p["id_user"] ?>"
                        class="profil-siswa"
                    >

                        <?php if (!empty($p["pas_foto"])): ?>
                            <img src="<?= aman($p["pas_foto"]) ?>" alt="Foto siswa">
                        <?php else: ?>
                            <img src="https://placehold.co/100x100?text=Foto" alt="Foto siswa">
                        <?php endif; ?>

                        <div>
                            <div class="nama-siswa">
                                <?= aman($p["nama"]) ?>
                            </div>

                            <div class="kelas">
                                <?= aman($p["kelas"]) ?>
                            </div>
                        </div>

                    </a>

                    <h3><?= aman($p["portofolio"]) ?></h3>

                    <p class="deskripsi">
                        <?= aman($p["deskripsi"]) ?>
                    </p>

                    <?php if (!empty($p["bukti_portofolio"])): ?>
                        <img
                            src="<?= aman($p["bukti_portofolio"]) ?>"
                            class="bukti"
                            alt="Bukti portofolio"
                        >
                    <?php endif; ?>

                    <a
                        href="detail_portofolio.php?id=<?= (int)$p["id_portofolio"] ?>"
                        class="detail"
                    >
                        Lihat Detail
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="kosong">
            Belum ada data portofolio siswa.
        </div>

    <?php endif; ?>

</div>

</body>
</html>
