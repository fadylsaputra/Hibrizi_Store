<?php

/**
 * Menambahkan kolom harga modal dan kolom pembayaran (metode & bukti) secara otomatis bila belum ada, sehingga fitur laba
 * langsung jalan tanpa harus menjalankan SQL manual (file migrasi tetap disediakan).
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
                ['orders', 'bukti_pembayaran', 'VARCHAR(255) NULL DEFAULT NULL AFTER `metode_pembayaran`'],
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
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][SCHEMA] ' . $exception->getMessage());
        }
    }
}
