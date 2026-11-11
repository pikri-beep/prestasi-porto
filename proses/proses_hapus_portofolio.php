
<?php

require_once "../functions/auth.php";
cekSiswa();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../siswa/portofolio.php");
    exit;
}

$id_portofolio = $_POST["id_portofolio"] ?? "";
$id_user = $_SESSION["id_user"];

if (!ctype_digit((string) $id_portofolio) || (int)$id_portofolio < 1) {
    die("ID portofolio tidak valid.");
}

$csrf_token = $_POST["csrf_token"] ?? "";

if (
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $csrf_token)
) {
    die("Permintaan tidak valid. Silakan muat ulang halaman.");
}

$stmt = $pdo->prepare(
    "SELECT bukti_portofolio FROM portofolio
     WHERE id_portofolio = ? AND id_user = ?"
);

$stmt->execute([$id_portofolio, $id_user]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Portofolio tidak ditemukan atau bukan milik kamu.");
}

$stmt = $pdo->prepare(
    "DELETE FROM portofolio
     WHERE id_portofolio = ? AND id_user = ?"
);

$stmt->execute([$id_portofolio, $id_user]);

if ($stmt->rowCount() > 0) {

    $folder = realpath("../uploads/bukti_portofolio/");
    $file = realpath("../" . $data["bukti_portofolio"]);

    if (
        $folder !== false &&
        $file !== false &&
        strpos($file, $folder . DIRECTORY_SEPARATOR) === 0 &&
        is_file($file)
    ) {
        unlink($file);
    }
}

header("Location: ../siswa/portofolio.php");
exit;
