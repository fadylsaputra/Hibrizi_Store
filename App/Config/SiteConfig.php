<?php

/**
 * Pengaturan toko (di luar konfigurasi database).
 *
 * GANTI nomor WhatsApp di bawah dengan nomor toko yang asli, format internasional
 * tanpa tanda + (contoh: 6281234567890). Bisa juga lewat environment variable
 * HIBRIZI_WA_NUMBER.
 */
if (!defined('HIBRIZI_WA_NUMBER')) {
    $envWa = getenv('HIBRIZI_WA_NUMBER');
    define('HIBRIZI_WA_NUMBER', $envWa !== false && $envWa !== '' ? $envWa : '6281234567890');
}

if (!defined('HIBRIZI_WA_DEFAULT_MESSAGE')) {
    define('HIBRIZI_WA_DEFAULT_MESSAGE', 'Halo Hibrizi Store, saya ingin bertanya tentang produk.');
}

if (!function_exists('hibrizi_whatsapp_url')) {
    // Link wa.me; nomor diawali 0 otomatis diubah ke kode negara Indonesia (62).
    function hibrizi_whatsapp_url(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) HIBRIZI_WA_NUMBER);

        if (strpos($number, '0') === 0) {
            $number = '62' . substr($number, 1);
        }

        $text = $message !== null && $message !== '' ? $message : HIBRIZI_WA_DEFAULT_MESSAGE;

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
    }
}
