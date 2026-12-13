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


/**
 * Rekening toko untuk pembayaran via transfer.
 * GANTI dengan data rekening yang asli, atau set lewat environment variable
 * HIBRIZI_BANK_NAME, HIBRIZI_BANK_ACCOUNT, dan HIBRIZI_BANK_HOLDER.
 */
if (!function_exists('hibrizi_config_env')) {
    function hibrizi_config_env(string $key, string $fallback): string
    {
        $value = getenv($key);
        return $value !== false && $value !== '' ? $value : $fallback;
    }
}

if (!defined('HIBRIZI_BANK_NAME')) {
    define('HIBRIZI_BANK_NAME', hibrizi_config_env('HIBRIZI_BANK_NAME', 'Bank BCA'));
}
if (!defined('HIBRIZI_BANK_ACCOUNT')) {
    define('HIBRIZI_BANK_ACCOUNT', hibrizi_config_env('HIBRIZI_BANK_ACCOUNT', '1234567890'));
}
if (!defined('HIBRIZI_BANK_HOLDER')) {
    define('HIBRIZI_BANK_HOLDER', hibrizi_config_env('HIBRIZI_BANK_HOLDER', 'Hibrizi Store'));
}
