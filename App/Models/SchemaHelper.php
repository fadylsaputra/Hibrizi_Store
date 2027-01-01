<?php

/**
 * Memastikan kolom & tabel tambahan tersedia secara otomatis bila database
 * belum menjalankan migrasi manual (file SQL migrasi tetap disediakan).
 */
class SchemaHelper {

    public static function ensureCostColumns(PDO $db): void {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        try {
            $targets = [
                ['products', 'harga_modal', 'DECIMAL(12,2) NULL DEFAULT NULL AFTER `harga`'],
                ['orders', 'harga_modal', 'DECIMAL(15,2) NULL DEFAULT NULL AFTER `harga`'],
                ['orders', 'metode_pembayaran', "ENUM('COD','Transfer') NOT NULL DEFAULT 'COD' AFTER `no_hp`"],
                ['orders', 'bank_tujuan', 'VARCHAR(50) NULL DEFAULT NULL AFTER `metode_pembayaran`'],
                ['orders', 'bukti_pembayaran', 'VARCHAR(255) NULL DEFAULT NULL AFTER `bank_tujuan`'],
            ];

            foreach ($targets as [$table, $column, $definition]) {
                $stmt = $db->prepare(
                    "SELECT COUNT(*) FROM information_schema.COLUMNS
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c"
                );
                $stmt->execute([':t' => $table, ':c' => $column]);

                if ((int) $stmt->fetchColumn() === 0) {
                    $db->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
                }
            }

            // Tabel galeri multi-foto produk (depan, belakang, samping, dll.)
            $db->exec(
                "CREATE TABLE IF NOT EXISTS `product_images` (
                    `id` int NOT NULL AUTO_INCREMENT,
                    `product_id` int NOT NULL,
                    `foto` varchar(255) NOT NULL,
                    `urutan` int NOT NULL DEFAULT 0,
                    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_product_images_product` (`product_id`),
                    CONSTRAINT `fk_product_images_product`
                        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci"
            );
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][SCHEMA] ' . $exception->getMessage());
        }

        self::ensureProductSpecs($db);
    }

    /** RAM tambahan, battery health, RAM boleh kosong (iPhone), dan merek bertipe ENUM. */
    private static function ensureProductSpecs(PDO $db): void {
        try {
            $stmt = $db->query(
                "SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products'"
            );
            $cols = [];
            foreach ($stmt->fetchAll(PDO::FETCH_NUM) as [$name, $type, $nullable]) {
                $cols[$name] = ['type' => $type, 'nullable' => $nullable === 'YES'];
            }

            if (!isset($cols['ram_tambahan'])) {
                $db->exec("ALTER TABLE `products` ADD COLUMN `ram_tambahan` VARCHAR(10) NULL DEFAULT NULL AFTER `ram`");
            }
            if (!isset($cols['battery_health'])) {
                $db->exec("ALTER TABLE `products` ADD COLUMN `battery_health` TINYINT UNSIGNED NULL DEFAULT NULL AFTER `memori_internal`");
            }
            if (isset($cols['ram']) && !$cols['ram']['nullable']) {
                $db->exec("ALTER TABLE `products` MODIFY COLUMN `ram` {$cols['ram']['type']} NULL DEFAULT NULL");
            }
            if (isset($cols['merek']) && stripos($cols['merek']['type'], 'enum(') !== 0) {
                // Semua merek yang sudah ada ikut dimasukkan agar tidak ada data hilang.
                $db->exec("UPDATE products SET merek = TRIM(merek)");
                $db->exec("UPDATE products SET merek = 'Lainnya' WHERE merek = ''");
                $list = ['Apple', 'Samsung', 'Xiaomi', 'Oppo', 'Vivo', 'Realme', 'Infinix'];
                $seen = array_map('strtolower', $list);
                foreach ($db->query("SELECT merek FROM products")->fetchAll(PDO::FETCH_COLUMN) as $merek) {
                    if (!in_array(strtolower($merek), $seen, true)) {
                        $list[] = $merek;
                        $seen[] = strtolower($merek);
                    }
                }
                $enum = implode(',', array_map([$db, 'quote'], $list));
                $db->exec("ALTER TABLE `products` MODIFY COLUMN `merek` ENUM($enum) NOT NULL");
            }
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][SCHEMA][SPECS] ' . $exception->getMessage());
        }
    }
}

/** RAM hanya untuk Android: "4GB" atau "4GB + 4GB". */
function product_ram_label(array $product): string {
    if (($product['kategori'] ?? '') === 'iPhone' || empty($product['ram'])) {
        return '';
    }
    return $product['ram'] . (empty($product['ram_tambahan']) ? '' : ' + ' . $product['ram_tambahan']);
}

function product_spec_line(array $product): string {
    $parts = [];
    if (product_ram_label($product) !== '') {
        $parts[] = 'RAM: ' . product_ram_label($product);
    }
    $parts[] = 'Storage: ' . ($product['memori_internal'] ?? '-');
    if (($product['kategori'] ?? '') === 'iPhone' && !empty($product['battery_health'])) {
        $parts[] = 'BH: ' . (int) $product['battery_health'] . '%';
    }
    return implode(' | ', $parts);
}
