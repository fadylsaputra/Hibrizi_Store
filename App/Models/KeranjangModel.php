<?php

/**
 * Keranjang per pengguna, disimpan di tabel `keranjang` (user_id + product_id).
 * Memakai koneksi PDO yang sama dengan model lain (App/Config/DatabaseConfig.php).
 */
class Keranjang {

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
        $this->ensureTable();
    }

    // Membuat tabel bila belum diimpor dari database/keranjang.sql.
    private function ensureTable(): void {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        $columns = "
            `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_id` int UNSIGNED NOT NULL,
            `product_id` int NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_keranjang_user_product` (`user_id`, `product_id`),
            KEY `idx_keranjang_product` (`product_id`)";
        $foreignKeys = ",
            CONSTRAINT `fk_keranjang_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_keranjang_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE";
        $options = ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        try {
            $this->conn->exec("CREATE TABLE IF NOT EXISTS `keranjang` ($columns $foreignKeys $options");
        } catch (Throwable $withKeys) {
            try {
                // Hosting tertentu menolak foreign key; tabel tetap berfungsi tanpa itu.
                $this->conn->exec("CREATE TABLE IF NOT EXISTS `keranjang` ($columns $options");
            } catch (Throwable $exception) {
                error_log('[HIBRIZI][KERANJANG][CREATE] ' . $exception->getMessage());
            }
        }
    }

    /** @return int[] */
    public function getProductIds(int $userId): array {
        $stmt = $this->conn->prepare(
            "SELECT product_id FROM keranjang WHERE user_id = :user_id ORDER BY id DESC"
        );
        $stmt->execute([':user_id' => $userId]);

        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function getProducts(int $userId): array {
        $stmt = $this->conn->prepare(
            "SELECT p.*
             FROM keranjang w
             INNER JOIN products p ON p.id = w.product_id
             WHERE w.user_id = :user_id
             ORDER BY w.id DESC"
        );
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah jika belum ada, hapus jika sudah ada.
     * @return bool|null true = sekarang tersimpan, false = dihapus, null = produk tidak ada
     */
    public function toggle(int $userId, int $productId): ?bool {
        $check = $this->conn->prepare("SELECT 1 FROM products WHERE id = :id LIMIT 1");
        $check->execute([':id' => $productId]);

        if (!$check->fetchColumn()) {
            return null;
        }

        $delete = $this->conn->prepare(
            "DELETE FROM keranjang WHERE user_id = :user_id AND product_id = :product_id"
        );
        $delete->execute([':user_id' => $userId, ':product_id' => $productId]);

        if ($delete->rowCount() > 0) {
            return false;
        }

        $insert = $this->conn->prepare(
            "INSERT IGNORE INTO keranjang (user_id, product_id) VALUES (:user_id, :product_id)"
        );
        $insert->execute([':user_id' => $userId, ':product_id' => $productId]);

        return true;
    }
}

/**
 * ID produk keranjang milik pengguna yang sedang login (cache per request).
 * Pengunjung yang belum login atau database bermasalah -> array kosong.
 *
 * @return int[]
 */
if (!function_exists('hibrizi_keranjang_ids')) {
    function hibrizi_keranjang_ids(): array {
        static $cache = null;

        if ($cache !== null) {
            return $cache;
        }

        $cache = [];
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if ($userId > 0) {
            try {
                require_once APP_ROOT . '/App/Config/DatabaseConfig.php';
                $cache = (new Keranjang((new Database())->getConnection()))->getProductIds($userId);
            } catch (Throwable $exception) {
                error_log('[HIBRIZI][KERANJANG][IDS] ' . $exception->getMessage());
            }
        }

        return $cache;
    }
}
