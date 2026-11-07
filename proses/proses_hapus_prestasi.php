
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/prestasi.php");
    exit;
}

$id_prestasi = $_POST["id_prestasi"] ?? "";
$id_user = $_SESSION["id_user"];

if (!ctype_digit((string) $id_prestasi)) {
    die("ID prestasi tidak valid.");
}

$stmt = $pdo->prepare(
    "SELECT bukti_prestasi FROM prestasi
     WHERE id_prestasi = ? AND id_user = ?"
);

$stmt->execute([$id_prestasi, $id_user]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Prestasi tidak ditemukan atau bukan milik kamu.");
}

$stmt = $pdo->prepare(
    "DELETE FROM prestasi
     WHERE id_prestasi = ? AND id_user = ?"
);

$stmt->execute([$id_prestasi, $id_user]);

if ($stmt->rowCount() > 0) {

    $folder = realpath("../uploads/bukti_prestasi/");
    $file = realpath("../" . $data["bukti_prestasi"]);

    if (
        $folder !== false &&
        $file !== false &&
        strpos($file, $folder . DIRECTORY_SEPARATOR) === 0 &&
        is_file($file)
    ) {
        unlink($file);
    }
}

header("Location: ../siswa/prestasi.php");
exit;
