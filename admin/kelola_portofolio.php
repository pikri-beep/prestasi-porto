<?php
require_once "../functions/auth.php";
cekAdmin();

$params = [];
if (!empty($_GET['status'])) {
    $params['status'] = $_GET['status'];
}
if (!empty($_GET['keyword'])) {
    $params['keyword'] = $_GET['keyword'];
}

$query = http_build_query($params);
$target = "dashboard.php?tab=portofolio" . ($query ? "&" . $query : "");

header("Location: $target", true, 302);
exit;
