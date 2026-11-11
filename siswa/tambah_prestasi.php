<?php
require_once "../functions/auth.php";
cekSiswa();

header("Location: dashboard.php?tab=prestasi&action=tambah", true, 302);
exit;
