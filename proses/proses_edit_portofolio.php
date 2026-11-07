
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

$portofolio = trim($_POST["portofolio"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");

if (!ctype_digit((string) $id_portofolio)) {
    die("ID portofolio tidak valid.");
}

if ($portofolio === "") {
    die("Nama portofolio wajib diisi.");
}

if ($deskripsi === "") {
    die("Deskripsi portofolio wajib diisi.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM portofolio WHERE id_portofolio = ? AND id_user = ?"
);

$stmt->execute([$id_portofolio, $id_user]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);


if ($deskripsi === "") {
    die("Deskripsi wajib diisi.");
}

if (!$data) {
    die("Portofolio tidak ditemukan.");
}

$bukti = $data["bukti_portofolio"];

if (
    isset($_FILES["bukti_portofolio"]) &&
    $_FILES["bukti_portofolio"]["error"] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES["bukti_portofolio"]["error"] !== UPLOAD_ERR_OK) {
        die("Upload bukti portofolio gagal.");
    }

    if ($_FILES["bukti_portofolio"]["size"] > 5 * 1024 * 1024) {
        die("Ukuran file maksimal 5 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipe = $finfo->file($_FILES["bukti_portofolio"]["tmp_name"]);

    $tipe_valid = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "application/pdf" => "pdf"
    ];

    if (!isset($tipe_valid[$tipe])) {
        die("File harus JPG, PNG, WebP, atau PDF.");
    }

    $folder = "../uploads/bukti_portofolio/";

    if (!is_dir($folder)) {
        die("Folder bukti portofolio tidak ditemukan.");
    }

    $nama_file = uniqid("portofolio_") . "." . $tipe_valid[$tipe];

    if (!move_uploaded_file(
        $_FILES["bukti_portofolio"]["tmp_name"],
        $folder . $nama_file
    )) {
        die("Gagal menyimpan bukti baru.");
    }

    $bukti = "uploads/bukti_portofolio/" . $nama_file;
}

$sql = "UPDATE portofolio
        SET portofolio = ?, deskripsi = ?, bukti_portofolio = ?, status = 'pending'
        WHERE id_portofolio = ? AND id_user = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $deskripsi_nama ?? $data["portofolio"],
    $deskripsi,
    $bukti,
    $id_portofolio,
    $id_user
]);

header("Location: ../siswa/portofolio.php");
exit;
