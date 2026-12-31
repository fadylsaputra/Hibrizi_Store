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
    }
}
