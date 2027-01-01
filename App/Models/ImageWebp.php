<?php

/**
 * Menyimpan gambar upload HANYA sebagai WebP. File asli (JPG/PNG) tidak pernah
 * ditulis ke folder tujuan; ia cuma ada di folder sementara PHP.
 */
class ImageWebp
{
    private const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];
    private const MAX_PIXELS = 25000000; // 25 MP
    private const QUALITY = 82;

    public static function supported(): bool
    {
        return function_exists('imagecreatefromstring') && function_exists('imagewebp');
    }

    /**
     * Konversi $source menjadi file WebP di $target.
     * Mengembalikan false bila gagal (tidak ada file yang tertinggal).
     */
    public static function convert(string $source, string $target, int $maxDimension = 1800): bool
    {
        $info = @getimagesize($source);
        if (!$info || !in_array($info['mime'], self::ALLOWED, true)) {
            return false;
        }

        // Sumber sudah WebP: cukup disalin.
        if ($info['mime'] === 'image/webp') {
            return copy($source, $target);
        }

        if (!self::supported() || $info[0] * $info[1] > self::MAX_PIXELS) {
            error_log('[HIBRIZI][IMAGE] GD/WebP tidak tersedia atau resolusi terlalu besar.');
            return false;
        }

        // Foto kamera HP (12 MP) butuh memori cukup besar saat diproses GD.
        $limit = trim((string) ini_get('memory_limit'));
        $bytes = (int) $limit * (['G' => 1073741824, 'M' => 1048576, 'K' => 1024][strtoupper(substr($limit, -1))] ?? 1);
        if ($bytes > 0 && $bytes < 268435456) {
            @ini_set('memory_limit', '256M');
        }

        $image = @imagecreatefromstring((string) file_get_contents($source));
        if ($image === false) {
            return false;
        }

        // imagewebp tidak menerima gambar palet (sebagian PNG).
        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        // Perkecil dulu supaya rotasi di bawah hemat memori.
        $width = imagesx($image);
        $height = imagesy($image);
        if (max($width, $height) > $maxDimension) {
            $scale = $maxDimension / max($width, $height);
            $resized = imagescale($image, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));
            if ($resized !== false) {
                imagedestroy($image);
                $image = $resized;
            }
        }

        // WebP hasil GD tidak membawa EXIF, jadi orientasi foto HP diterapkan di sini.
        if ($info['mime'] === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
            $angle = [3 => 180, 4 => 180, 5 => 270, 6 => 270, 7 => 90, 8 => 90][$orientation] ?? 0;
            if ($angle !== 0) {
                $rotated = imagerotate($image, $angle, 0);
                if ($rotated !== false) {
                    imagedestroy($image);
                    $image = $rotated;
                }
            }
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($image, IMG_FLIP_HORIZONTAL);
            }
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        $ok = imagewebp($image, $target, self::QUALITY);
        imagedestroy($image);

        clearstatcache(true, $target);
        if (!$ok || !is_file($target) || filesize($target) === 0) {
            if (is_file($target)) {
                unlink($target);
            }
            return false;
        }

        return true;
    }

    /** Nama dasar file dari merek + nama produk, mis. "samsung-galaxy-a54". */
    public static function slug(string $merek, string $nama): string
    {
        $merek = trim($merek);
        $nama = trim($nama);
        // Hindari merek dobel bila nama produk sudah diawali merek.
        if ($merek !== '' && stripos($nama, $merek) !== 0) {
            $nama = $merek . ' ' . $nama;
        }
        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($nama)), '-');

        return rtrim(substr($slug, 0, 80), '-') ?: 'produk';
    }

    /** Samakan nama semua foto satu produk dengan merek + nama, lalu perbarui database. */
    public static function renameProductPhotos(PDO $db, int $productId, string $dir): void
    {
        $stmt = $db->prepare('SELECT merek, nama_produk, foto FROM products WHERE id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$product) {
            return;
        }

        $gallery = $db->prepare('SELECT foto FROM product_images WHERE product_id = ? ORDER BY urutan, id');
        $gallery->execute([$productId]);
        $files = array_unique(array_merge([$product['foto']], $gallery->fetchAll(PDO::FETCH_COLUMN)));

        $slug = self::slug((string) $product['merek'], (string) $product['nama_produk']);

        foreach ($files as $old) {
            $old = (string) $old;
            // Lewati yang bukan WebP, tidak ada, atau namanya sudah sesuai.
            if ($old !== basename($old) || !preg_match('/\.webp$/i', $old) || !is_file($dir . $old)
                || preg_match('/^' . $slug . '-[0-9a-f]{6}\.webp$/', $old)) {
                continue;
            }

            // Kode acak pendek mencegah nama bentrok dan cache browser menampilkan foto lama.
            do {
                $new = $slug . '-' . bin2hex(random_bytes(3)) . '.webp';
            } while (is_file($dir . $new));

            if (!rename($dir . $old, $dir . $new)) {
                continue;
            }

            try {
                foreach (['products', 'product_images'] as $table) {
                    $db->prepare("UPDATE `$table` SET foto = ? WHERE foto = ?")->execute([$new, $old]);
                }
            } catch (Throwable $exception) {
                rename($dir . $new, $dir . $old);
                error_log('[HIBRIZI][IMAGE] Gagal ganti nama: ' . $exception->getMessage());
            }
        }
    }

    /** Simpan file upload sebagai WebP. Mengembalikan nama file, atau null bila gagal. */
    public static function store(string $tmpName, string $dir, int $maxDimension = 1800): ?string
    {
        if (!is_uploaded_file($tmpName) || (!is_dir($dir) && !mkdir($dir, 0755, true))) {
            return null;
        }

        $fileName = bin2hex(random_bytes(16)) . '.webp';

        return self::convert($tmpName, $dir . $fileName, $maxDimension) ? $fileName : null;
    }
}
