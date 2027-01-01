<?php

/**
 * Helper environment variable dengan nilai default aman.
 */
if (!function_exists('hibrizi_config_env')) {
    function hibrizi_config_env(string $key, string $fallback): string
    {
        $value = getenv($key);
        return $value !== false && $value !== '' ? $value : $fallback;
    }
}

/**
 * Normalisasi kategori menjadi 'iPhone' atau 'Android'.
 */
if (!function_exists('hibrizi_normalize_category')) {
    function hibrizi_normalize_category(?string $kategori): string
    {
        return stripos((string) $kategori, 'iphone') !== false ? 'iPhone' : 'Android';
    }
}

/**
 * Pengaturan kontak WhatsApp toko.
 *
 * GANTI nomor WhatsApp di bawah dengan nomor asli toko (format internasional
 * tanpa tanda +, contoh: 6281234567890).
 * Bisa juga diset lewat environment variable:
 * - HIBRIZI_WA_NUMBER (fallback umum)
 * - HIBRIZI_WA_IPHONE (khusus kategori iPhone)
 * - HIBRIZI_WA_ANDROID (khusus kategori Android)
 */
if (!defined('HIBRIZI_WA_NUMBER')) {
    define('HIBRIZI_WA_NUMBER', hibrizi_config_env('HIBRIZI_WA_NUMBER', '6285139911690'));
}

if (!defined('HIBRIZI_WA_IPHONE')) {
    define('HIBRIZI_WA_IPHONE', hibrizi_config_env('HIBRIZI_WA_IPHONE', '6285139911690'));
}

if (!defined('HIBRIZI_WA_ANDROID')) {
    define('HIBRIZI_WA_ANDROID', hibrizi_config_env('HIBRIZI_WA_ANDROID', '6285122159738'));
}

if (!defined('HIBRIZI_WA_DEFAULT_MESSAGE')) {
    define('HIBRIZI_WA_DEFAULT_MESSAGE', 'Halo Hibrizi Store, saya ingin bertanya tentang produk.');
}

if (!defined('HIBRIZI_STORE_ADDRESS')) {
    define('HIBRIZI_STORE_ADDRESS', hibrizi_config_env('HIBRIZI_STORE_ADDRESS', 'Jl. H. Andi Ninnong'));
}

if (!defined('HIBRIZI_STORE_HOURS')) {
    define('HIBRIZI_STORE_HOURS', hibrizi_config_env('HIBRIZI_STORE_HOURS', 'Setiap hari, 10.00 – 23.00 WITA'));
}

if (!function_exists('hibrizi_format_wa_display')) {
    function hibrizi_format_wa_display(string $rawNumber): string
    {
        $digits = preg_replace('/\D+/', '', $rawNumber);
        if (strpos($digits, '62') === 0) {
            $local = '0' . substr($digits, 2);
        } else {
            $local = $digits;
        }
        return trim(chunk_split($local, 4, '-'), '-');
    }
}

if (!function_exists('hibrizi_whatsapp_url')) {
    // Link wa.me; nomor diawali 0 otomatis diubah ke kode negara Indonesia (62).
    // Jika $kategori diisi ('iPhone'/'Android'), otomatis memakai nomor khusus kategori.
    function hibrizi_whatsapp_url(?string $message = null, ?string $kategori = null): string
    {
        $target = HIBRIZI_WA_NUMBER;
        if ($kategori !== null && $kategori !== '') {
            $target = hibrizi_normalize_category($kategori) === 'iPhone'
                ? HIBRIZI_WA_IPHONE
                : HIBRIZI_WA_ANDROID;
        }

        $number = preg_replace('/\D+/', '', (string) $target);

        if (strpos($number, '0') === 0) {
            $number = '62' . substr($number, 1);
        }

        $text = $message !== null && $message !== '' ? $message : HIBRIZI_WA_DEFAULT_MESSAGE;

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
    }
}

/**
 * Daftar kontak resmi berdasarkan kategori untuk halaman Contact.
 */
if (!function_exists('hibrizi_contacts')) {
    function hibrizi_contacts(): array
    {
        return [
            'iPhone' => [
                'kategori' => 'iPhone',
                'title' => 'Admin iPhone',
                'subtitle' => 'Tanya stok iPhone, status garansi (iBox / Inter / Ex Inter), baterai health, dan konfirmasi transfer.',
                'number' => HIBRIZI_WA_IPHONE,
                'display' => hibrizi_format_wa_display(HIBRIZI_WA_IPHONE),
                'message' => 'Halo Admin iPhone Hibrizi Store, saya ingin bertanya tentang unit iPhone.',
                'highlights' => [
                    'Info garansi iBox, Inter, & Ex Inter',
                    'Cek kondisi unit & foto detail depan/belakang',
                    'Konfirmasi transfer ke BRI atau Seabank',
                ],
            ],
            'Android' => [
                'kategori' => 'Android',
                'title' => 'Admin Android',
                'subtitle' => 'Tanya stok Android, pilihan RAM & memori internal, kondisi fisik, serta konfirmasi pembayaran.',
                'number' => HIBRIZI_WA_ANDROID,
                'display' => hibrizi_format_wa_display(HIBRIZI_WA_ANDROID),
                'message' => 'Halo Admin Android Hibrizi Store, saya ingin bertanya tentang unit Android.',
                'highlights' => [
                    'Info spesifikasi RAM, storage, & warna',
                    'Cek kondisi unit & foto detail depan/belakang',
                    'Konfirmasi transfer ke rekening kategori Android',
                ],
            ],
        ];
    }
}

/**
 * Rekening toko dipisahkan berdasarkan kategori produk (Android & iPhone).
 *
 * - Kategori iPhone memiliki 2 rekening: BRI dan Seabank.
 * - Kategori Android memiliki rekening terpisah.
 *
 * GANTI nomor rekening dan nama pemilik di bawah dengan data asli toko,
 * atau set lewat environment variable:
 * - HIBRIZI_BANK_IPHONE_BRI_ACCOUNT, HIBRIZI_BANK_IPHONE_BRI_HOLDER
 * - HIBRIZI_BANK_IPHONE_SEABANK_ACCOUNT, HIBRIZI_BANK_IPHONE_SEABANK_HOLDER
 * - HIBRIZI_BANK_ANDROID_NAME, HIBRIZI_BANK_ANDROID_ACCOUNT, HIBRIZI_BANK_ANDROID_HOLDER
 */
if (!function_exists('hibrizi_bank_accounts')) {
    function hibrizi_bank_accounts(?string $kategori = null): array
    {
        $accounts = [
            'iPhone' => [
                [
                    'code' => 'BRI',
                    'bank' => 'Bank BRI',
                    'account' => hibrizi_config_env('HIBRIZI_BANK_IPHONE_BRI_ACCOUNT', '0195-01-002196-56-5'),
                    'holder' => hibrizi_config_env('HIBRIZI_BANK_IPHONE_BRI_HOLDER', 'Rini Anggraini Rezky'),
                ],
                [
                    'code' => 'Seabank',
                    'bank' => 'SeaBank',
                    'account' => hibrizi_config_env('HIBRIZI_BANK_IPHONE_SEABANK_ACCOUNT', '901511771734'),
                    'holder' => hibrizi_config_env('HIBRIZI_BANK_IPHONE_SEABANK_HOLDER', 'Rini Anggraini Rezky'),
                ],
            ],
            'Android' => [
                [
                    'code' => hibrizi_config_env('HIBRIZI_BANK_ANDROID_NAME', 'BRI'),
                    'bank' => hibrizi_config_env('HIBRIZI_BANK_ANDROID_LABEL', 'Bank BRI'),
                    'account' => hibrizi_config_env('HIBRIZI_BANK_ANDROID_ACCOUNT', '5053-01-038159-53-8'),
                    'holder' => hibrizi_config_env('HIBRIZI_BANK_ANDROID_HOLDER', 'Rini Anggraini Rezky'),
                ],
            ],
        ];

        if ($kategori === null || $kategori === '') {
            return $accounts;
        }

        $key = hibrizi_normalize_category($kategori);
        return $accounts[$key];
    }
}

/**
 * Konstanta lama tetap dipertahankan agar kompatibel dengan kode yang sudah ada.
 */
if (!defined('HIBRIZI_BANK_NAME')) {
    define('HIBRIZI_BANK_NAME', hibrizi_config_env('HIBRIZI_BANK_NAME', 'Bank BRI'));
}
if (!defined('HIBRIZI_BANK_ACCOUNT')) {
    define('HIBRIZI_BANK_ACCOUNT', hibrizi_config_env('HIBRIZI_BANK_ACCOUNT', '5053-01-038159-53-8'));
}
if (!defined('HIBRIZI_BANK_HOLDER')) {
    define('HIBRIZI_BANK_HOLDER', hibrizi_config_env('HIBRIZI_BANK_HOLDER', 'Rini Anggraini Rezky'));
}
