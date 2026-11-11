<?php
require_once "../functions/auth.php";
cekAdmin();

$params = [];
if (!empty($_GET['cari']) || !empty($_GET['keyword'])) {
    $params['cari'] = $_GET['cari'] ?? $_GET['keyword'];
}

$query = http_build_query($params);
$target = "dashboard.php?tab=siswa" . ($query ? "&" . $query : "");

header("Location: $target", true, 302);
exit;
