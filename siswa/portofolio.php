
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

$id_user = $_SESSION["id_user"];

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$stmt = $pdo->prepare(
    "SELECT * FROM portofolio WHERE id_user = ? ORDER BY id_portofolio DESC"
);

$stmt->execute([$id_user]);
$data_portofolio = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Saya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Portofolio Saya</h2>
            <p class="text-muted">Daftar portofolio yang sudah kamu buat.</p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="mb-4">
        <a href="tambah_portofolio.php" class="btn btn-primary">
            + Tambah Portofolio
        </a>
    </div>

    <?php if (count($data_portofolio) > 0): ?>

        <div class="row">

            <?php foreach ($data_portofolio as $item): ?>

                <?php
                $file = "../" . $item["bukti_portofolio"];
                $ekstensi = strtolower(
                    pathinfo($item["bukti_portofolio"], PATHINFO_EXTENSION)
                );
                ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow-sm h-100">

                        <?php if (in_array($ekstensi, ["jpg", "jpeg", "png", "webp"])): ?>

                            <img
                                src="<?= htmlspecialchars($file) ?>"
                                class="card-img-top"
                                alt="Bukti portofolio"
                                style="height: 220px; object-fit: cover;"
                            >

                        <?php elseif ($ekstensi === "pdf"): ?>

                            <div class="bg-light d-flex justify-content-center align-items-center"
                                 style="height: 220px;">
                                <span class="text-danger fw-bold fs-1">PDF</span>
                            </div>

                        <?php endif; ?>

                        <div class="card-body">

                            <h5 class="card-title">
                                <?= htmlspecialchars($item["portofolio"]) ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?= nl2br(htmlspecialchars($item["deskripsi"])) ?>
                            </p>

                            <div class="d-flex gap-2 flex-wrap">

                                <a
                                    href="<?= htmlspecialchars($file) ?>"
                                    target="_blank"
                                    class="btn btn-outline-primary btn-sm"
                                >
                                    Lihat Bukti
                                </a>

                                <a
                                    href="edit_portofolio.php?id=<?= (int)$item["id_portofolio"] ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    Edit
                                </a>

                                <form
                                    action="../proses/proses_hapus_portofolio.php"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')"
                                >

                                    <input
                                        type="hidden"
                                        name="id_portofolio"
                                        value="<?= (int)$item["id_portofolio"] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
                                    >

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info">
            Belum ada portofolio. Klik tombol Tambah Portofolio untuk membuat portofolio pertama kamu.
        </div>

    <?php endif; ?>

</div>

</body>
</html>
