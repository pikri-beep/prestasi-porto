<?php
/**
 * Shared Dual-Mode Feedback Helper for PresPor `proses/` Handlers.
 * Sends JSON for AJAX fetch() requests or stores a session flash modal payload
 * and issues a 302 PRG redirect for standard HTML form posts.
 */

if (!function_exists('isAjaxRequest')) {
    function isAjaxRequest(): bool
    {
        if (
            !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            return true;
        }
        if (isset($_REQUEST['ajax']) && (string)$_REQUEST['ajax'] === '1') {
            return true;
        }
        if (
            !empty($_SERVER['HTTP_ACCEPT']) &&
            strpos((string)$_SERVER['HTTP_ACCEPT'], 'application/json') !== false
        ) {
            return true;
        }
        return false;
    }
}

if (!function_exists('tampilkanPopup')) {
    function tampilkanPopup($tipe, $judul, $pesan, $urlKembali = '../index.php', $autoRedirect = false)
    {
        $normalizedType = ($tipe === 'success') ? 'success' : 'error';
        $targetUrl = (is_string($urlKembali) && trim($urlKembali) !== '')
            ? trim($urlKembali)
            : '../index.php';

        if (isAjaxRequest()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok' => ($normalizedType === 'success'),
                'success' => ($normalizedType === 'success'),
                'tipe' => $normalizedType,
                'title' => (string)$judul,
                'message' => (string)$pesan,
                'redirect' => $targetUrl,
                'autoRedirect' => (bool)$autoRedirect,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_popup'] = [
            'tipe' => $normalizedType,
            'title' => (string)$judul,
            'message' => (string)$pesan,
        ];
        header("Location: " . $targetUrl);
        exit;
    }
}
