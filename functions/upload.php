<?php
/**
 * Shared File Upload & MIME Validation Helper for PresPor.
 */

if (!function_exists('presporAllowedImageMimes')) {
    function presporAllowedImageMimes(): array
    {
        return [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
    }
}

if (!function_exists('presporAllowedDocMimes')) {
    function presporAllowedDocMimes(): array
    {
        return [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
        ];
    }
}

if (!function_exists('presporUploadBukti')) {
    /**
     * Validasi & simpan berkas bukti prestasi atau portofolio secara seragam.
     *
     * @param array $file Element dari $_FILES
     * @param array $options {targetDir, relativePrefix, filePrefix, maxBytes?, allowedMimes?, label?}
     * @return array{ok:bool, path?:string, ext?:string, title?:string, message?:string}
     */
    function presporUploadBukti(array $file, array $options): array
    {
        $label = trim((string)($options['label'] ?? 'berkas bukti'));
        $maxBytes = (int)($options['maxBytes'] ?? (5 * 1024 * 1024));
        $allowedMimes = $options['allowedMimes'] ?? presporAllowedDocMimes();
        $targetDir = rtrim((string)($options['targetDir'] ?? ''), "/\\") . DIRECTORY_SEPARATOR;
        $relativePrefix = rtrim(str_replace('\\', '/', (string)($options['relativePrefix'] ?? '')), '/') . '/';
        $filePrefix = (string)($options['filePrefix'] ?? 'file_');

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return [
                'ok' => false,
                'title' => 'Unggah Berkas Gagal',
                'message' => "Terjadi kesalahan saat mengunggah {$label}.",
            ];
        }

        if (($file['size'] ?? 0) > $maxBytes) {
            $maxMb = max(1, (int)round($maxBytes / (1024 * 1024)));
            return [
                'ok' => false,
                'title' => 'Berkas Terlalu Besar',
                'message' => "Ukuran {$label} maksimal {$maxMb} MB.",
            ];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($file['tmp_name']);
        if (!isset($allowedMimes[$mime])) {
            $exts = array_unique(array_map('strtoupper', array_values($allowedMimes)));
            $extText = implode(', ', $exts);
            return [
                'ok' => false,
                'title' => 'Format Tidak Sesuai',
                'message' => "Format {$label} harus berupa {$extText}.",
            ];
        }

        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            return [
                'ok' => false,
                'title' => 'Simpan Berkas Gagal',
                'message' => "Direktori penyimpanan {$label} gagal dibuat.",
            ];
        }

        $ext = $allowedMimes[$mime];
        $namaFile = uniqid($filePrefix) . '.' . $ext;
        $destPath = $targetDir . $namaFile;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return [
                'ok' => false,
                'title' => 'Simpan Berkas Gagal',
                'message' => "Gagal menyimpan {$label} ke server.",
            ];
        }

        return [
            'ok' => true,
            'path' => $relativePrefix . $namaFile,
            'ext' => $ext,
        ];
    }
}

