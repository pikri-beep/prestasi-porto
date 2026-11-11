<?php
require_once "../functions/auth.php";
cekSiswa();

header("Location: dashboard.php?tab=readme", true, 302);
exit;
