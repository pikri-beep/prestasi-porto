<?php
require_once "../functions/auth.php";
cekAdmin();

$params = [];
if (!empty($_GET['status'])) {
    $params['status'] = $_GET['status'];
}
if (!empty($_GET['keyword']) || !empty($_GET['cari'])) {
    $params['keyword'] = $_GET['keyword'] ?? $_GET['cari'];
}

$query = http_build_query($params);
$target = "dashboard.php?tab=kurasi" . ($query ? "&" . $query : "");

header("Location: $target", true, 302);
exit;
