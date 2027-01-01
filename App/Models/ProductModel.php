<?php
require_once __DIR__ . '/SchemaHelper.php';

class Product {

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
        SchemaHelper::ensureCostColumns($db);
    }

    public function getAllProducts() {

        $query = "SELECT * FROM products ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Daftar produk untuk admin; $keyword (opsional) mencari nama, merek, warna, RAM, memori, kategori, kondisi.
    public function searchAdminProducts(string $keyword = ''): array {

        if ($keyword === '') {
            return $this->getAllProducts();
        }

        $stmt = $this->conn->prepare(
            "SELECT * FROM products
             WHERE nama_produk LIKE :q1 OR merek LIKE :q2 OR warna LIKE :q3
                OR ram LIKE :q4 OR memori_internal LIKE :q5 OR kategori LIKE :q6
                OR kondisi LIKE :q7 OR garansi LIKE :q8
             ORDER BY created_at DESC, id DESC"
        );

        // Escape wildcard LIKE agar tanda % dan _ dicari apa adanya.
        $like = '%' . addcslashes($keyword, '%_\\') . '%';
        $params = [];
        foreach (range(1, 8) as $i) {
            $params[':q' . $i] = $like;
        }
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kategori: 'iphone' (merek Apple/iPhone) atau 'android' (selain itu)
    public function getByCategory($kategori) {

        $apple = "(LOWER(merek) LIKE '%apple%' OR LOWER(merek) LIKE '%iphone%')";

        $where = $kategori === 'iphone' ? $apple : "NOT $apple";

        $stmt = $this->conn->prepare(
            "SELECT * FROM products WHERE $where AND stok > 0 ORDER BY created_at DESC"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats() {

        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total, COALESCE(SUM(stok), 0) AS total_stok,
                    COALESCE(SUM(stok <= 2), 0) AS stok_menipis
             FROM products"
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {

        $query = "SELECT * FROM products WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteProduct($id) {

        $query = "DELETE FROM products WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function createProduct($data) {

        $query = "INSERT INTO products
                (nama_produk, merek, harga, harga_modal, stok, kondisi, warna, ram, ram_tambahan, memori_internal, battery_health, deskripsi, foto, kategori, garansi)
                VALUES
                (:nama_produk, :merek, :harga, :harga_modal, :stok, :kondisi, :warna, :ram, :ram_tambahan, :memori_internal, :battery_health, :deskripsi, :foto, :kategori, :garansi)";

        $stmt = $this->conn->prepare($query);

        $ok = $stmt->execute([
            ':nama_produk' => $data['nama_produk'],
            ':merek' => $data['merek'],
            ':harga' => $data['harga'],
            ':harga_modal' => $data['harga_modal'] ?? null,
            ':stok' => $data['stok'],
            ':kondisi' => $data['kondisi'],
            ':warna' => $data['warna'],
            ':ram' => $data['ram'],
            ':ram_tambahan' => $data['ram_tambahan'],
            ':battery_health' => $data['battery_health'],
            ':memori_internal' => $data['memori_internal'],
            ':deskripsi' => $data['deskripsi'],
            ':foto' => $data['foto'],
            ':kategori' => $data['kategori'],
            ':garansi' => $data['garansi']
        ]);

        return $ok ? (int) $this->conn->lastInsertId() : 0;
    }

    public function updateProduct($id, $data) {

        $query = "UPDATE products SET
                nama_produk = :nama_produk,
                merek = :merek,
                harga = :harga,
                harga_modal = :harga_modal,
                stok = :stok,
                kondisi = :kondisi,
                warna = :warna,
                ram = :ram,
                ram_tambahan = :ram_tambahan,
                memori_internal = :memori_internal,
                battery_health = :battery_health,
                deskripsi = :deskripsi,
                foto = :foto,
                kategori = :kategori,
                garansi = :garansi
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':nama_produk' => $data['nama_produk'],
            ':merek' => $data['merek'],
            ':harga' => $data['harga'],
            ':harga_modal' => $data['harga_modal'] ?? null,
            ':stok' => $data['stok'],
            ':kondisi' => $data['kondisi'],
            ':warna' => $data['warna'],
            ':ram' => $data['ram'],
            ':ram_tambahan' => $data['ram_tambahan'],
            ':battery_health' => $data['battery_health'],
            ':memori_internal' => $data['memori_internal'],
            ':deskripsi' => $data['deskripsi'],
            ':foto' => $data['foto'],
            ':kategori' => $data['kategori'],
            ':garansi' => $data['garansi'],
            ':id' => $id
        ]);
    }

// Fungsi pencarian produk
    public function searchProducts($keyword) {
        $query = "SELECT * FROM products
                WHERE stok > 0
                  AND (nama_produk LIKE :keyword1
                    OR merek LIKE :keyword2
                    OR ram LIKE :keyword3
                    OR warna LIKE :keyword4
                    OR memori_internal LIKE :keyword5
                    OR garansi LIKE :keyword6)
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $like = '%' . $keyword . '%';
        $stmt->execute([
            ':keyword1' => $like,
            ':keyword2' => $like,
            ':keyword3' => $like,
            ':keyword4' => $like,
            ':keyword5' => $like,
            ':keyword6' => $like
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil pilihan filter unik dari database
public function getFilterOptions() {

    $fields = [
        'merek',
        'kondisi',
        'ram',
        'memori_internal'
    ];

    $options = [];

    foreach ($fields as $field) {

        $stmt = $this->conn->query(
            "SELECT DISTINCT `$field`
             FROM products
             WHERE `$field` IS NOT NULL
             AND `$field` <> ''
             " . ($field === 'ram' ? "AND kategori = 'Android'" : '') . "
             ORDER BY `$field` ASC"
        );

        $options[$field] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    return $options;
}

public function filterProducts($keyword = '', $filters = []) {

    $conditions = [];
    $params = [];

    // Search produk
    if ($keyword !== '') {

        $conditions[] = "(
            nama_produk LIKE :keyword1
            OR merek LIKE :keyword2
            OR ram LIKE :keyword3
            OR warna LIKE :keyword4
            OR memori_internal LIKE :keyword5
            OR garansi LIKE :keyword6
        )";

        $like = '%' . $keyword . '%';
        $params[':keyword1'] = $like;
        $params[':keyword2'] = $like;
        $params[':keyword3'] = $like;
        $params[':keyword4'] = $like;
        $params[':keyword5'] = $like;
        $params[':keyword6'] = $like;
    }

    // Filter checkbox
    $allowedFields = [
        'merek',
        'kondisi',
        'ram',
        'memori_internal'
    ];

    foreach ($allowedFields as $field) {

        if (!empty($filters[$field]) && is_array($filters[$field])) {

            $placeholders = [];

            foreach (array_values($filters[$field]) as $i => $value) {

                $placeholder = ':' . $field . $i;

                $placeholders[] = $placeholder;

                $params[$placeholder] = $value;
            }

            $conditions[] = "`$field` IN (" .
                implode(',', $placeholders) . ")";
            if ($field === 'ram') {
                $conditions[] = "kategori = 'Android'";
            }
        }
    }

        // Kondisi stok selalu menjadi bagian dari WHERE yang sama,
        // sehingga pencarian dan checkbox tetap bisa dipakai bersamaan.
        $conditions[] = 'stok > 0';
        $sql = "SELECT * FROM products WHERE " . implode(' AND ', $conditions);
        $sql .= " ORDER BY created_at DESC, id DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

/** Pilihan filter sesuai kategori pada kolom kategori database. */
    public function getCategoryFilterOptions($kategori) {
        $kategoriDb = $kategori === 'iphone' ? 'iPhone' : 'Android';
        $fields = $kategori === 'iphone'
            ? ['garansi', 'warna', 'kondisi', 'memori_internal']
            : ['ram', 'warna', 'kondisi', 'memori_internal'];
        $options = [];
        foreach ($fields as $field) {
            $stmt = $this->conn->prepare(
                "SELECT DISTINCT `$field` FROM products
                 WHERE kategori = :kategori AND `$field` IS NOT NULL AND `$field` <> ''
                 ORDER BY `$field` ASC"
            );
            $stmt->execute([':kategori' => $kategoriDb]);
            $options[$field] = $stmt->fetchAll(PDO::FETCH_COLUMN);
        }
        return $options;
    }

    /** Produk kategori dengan pencarian navbar dan filter checkbox. */
    public function getFilteredByCategory($kategori, $filters = [], $keyword = '') {
        $kategoriDb = $kategori === 'iphone' ? 'iPhone' : 'Android';
        $allowedFields = $kategori === 'iphone'
            ? ['garansi', 'warna', 'kondisi', 'memori_internal']
            : ['ram', 'warna', 'kondisi', 'memori_internal'];
        $conditions = ['kategori = :kategori', 'stok > 0'];
        $params = [':kategori' => $kategoriDb];

        if ($keyword !== '') {
            $conditions[] = '(nama_produk LIKE :q1 OR merek LIKE :q2 OR warna LIKE :q3 OR ram LIKE :q4 OR memori_internal LIKE :q5 OR garansi LIKE :q6)';
            $like = '%' . $keyword . '%';
            foreach (range(1, 6) as $i) $params[':q' . $i] = $like;
        }

        foreach ($allowedFields as $field) {
            $values = $filters[$field] ?? [];
            if (!is_array($values) || !$values) continue;
            $validStmt = $this->conn->prepare(
                "SELECT DISTINCT `$field` FROM products WHERE kategori = :kategori AND `$field` IS NOT NULL AND `$field` <> ''"
            );
            $validStmt->execute([':kategori' => $kategoriDb]);
            $validValues = $validStmt->fetchAll(PDO::FETCH_COLUMN);
            $values = array_values(array_intersect(array_unique(array_filter($values, 'is_string')), $validValues));
            if (!$values) continue;
            $holders = [];
            foreach ($values as $i => $value) {
                $key = ':' . $field . $i;
                $holders[] = $key;
                $params[$key] = $value;
            }
            $conditions[] = "`$field` IN (" . implode(',', $holders) . ")";
        }

        $sql = 'SELECT * FROM products WHERE ' . implode(' AND ', $conditions) . ' ORDER BY created_at DESC';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getIphoneProducts($garansi = [], $kondisi = []) {

    $sql = "SELECT * FROM products
            WHERE kategori = 'iPhone' AND stok > 0";

    $params = [];

    if (!empty($garansi)) {
        $placeholders = [];

        foreach ($garansi as $i => $value) {
            $key = ":garansi$i";
            $placeholders[] = $key;
            $params[$key] = $value;
        }

        $sql .= " AND garansi IN (" .
                implode(',', $placeholders) . ")";
    }

    if (!empty($kondisi)) {
        $placeholders = [];

        foreach ($kondisi as $i => $value) {
            $key = ":kondisi$i";
            $placeholders[] = $key;
            $params[$key] = $value;
        }

        $sql .= " AND kondisi IN (" .
                implode(',', $placeholders) . ")";
    }

        $sql .= " ORDER BY created_at DESC, id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ===== Galeri multi-foto produk =====

    public function getProductImages(int $productId): array {
        try {
            $stmt = $this->conn->prepare(
                "SELECT id, product_id, foto, urutan, created_at
                 FROM product_images
                 WHERE product_id = :product_id
                 ORDER BY urutan ASC, id ASC"
            );
            $stmt->execute([':product_id' => $productId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][PRODUCT_IMAGES][LIST] ' . $exception->getMessage());
            return [];
        }
    }

    /**
     * Daftar foto produk terurut (foto utama selalu di posisi pertama, tanpa duplikat).
     * @return string[]
     */
    public function getProductGallery(array $product): array {
        $productId = (int) ($product['id'] ?? 0);
        $primary = basename((string) ($product['foto'] ?? ''));
        $gallery = [];

        if ($primary !== '') {
            $gallery[] = $primary;
        }

        if ($productId > 0) {
            foreach ($this->getProductImages($productId) as $row) {
                $file = basename((string) ($row['foto'] ?? ''));
                if ($file !== '' && !in_array($file, $gallery, true)) {
                    $gallery[] = $file;
                }
            }
        }

        return $gallery;
    }

    /**
     * Menghitung jumlah foto per produk untuk badge galeri di katalog & admin.
     * @param int[] $productIds
     * @return array<int,int>
     */
    public function getProductImageCounts(array $productIds): array {
        $ids = array_values(array_unique(array_filter(array_map('intval', $productIds), static fn($v) => $v > 0)));
        if (!$ids) {
            return [];
        }

        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $this->conn->prepare(
                "SELECT product_id, COUNT(DISTINCT foto) AS total
                 FROM product_images
                 WHERE product_id IN ($placeholders)
                 GROUP BY product_id"
            );
            $stmt->execute($ids);
            $counts = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $counts[(int) $row['product_id']] = (int) $row['total'];
            }
            return $counts;
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][PRODUCT_IMAGES][COUNT] ' . $exception->getMessage());
            return [];
        }
    }

    public function attachImageCounts(array &$products): void {
        if (!$products) {
            return;
        }
        $ids = array_column($products, 'id');
        $counts = $this->getProductImageCounts($ids);
        foreach ($products as &$product) {
            $pid = (int) ($product['id'] ?? 0);
            $hasMain = !empty($product['foto']) ? 1 : 0;
            $product['image_count'] = max($hasMain, $counts[$pid] ?? 0);
        }
        unset($product);
    }

    public function addProductImage(int $productId, string $fileName, ?int $urutan = null): bool {
        try {
            if ($urutan === null) {
                $maxStmt = $this->conn->prepare(
                    "SELECT COALESCE(MAX(urutan), -1) + 1 FROM product_images WHERE product_id = :product_id"
                );
                $maxStmt->execute([':product_id' => $productId]);
                $urutan = (int) $maxStmt->fetchColumn();
            }

            $stmt = $this->conn->prepare(
                "INSERT INTO product_images (product_id, foto, urutan)
                 VALUES (:product_id, :foto, :urutan)"
            );
            return $stmt->execute([
                ':product_id' => $productId,
                ':foto' => basename($fileName),
                ':urutan' => $urutan
            ]);
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][PRODUCT_IMAGES][ADD] ' . $exception->getMessage());
            return false;
        }
    }

    public function getProductImageById(int $imageId, int $productId): ?array {
        try {
            $stmt = $this->conn->prepare(
                "SELECT id, product_id, foto, urutan
                 FROM product_images
                 WHERE id = :id AND product_id = :product_id
                 LIMIT 1"
            );
            $stmt->execute([':id' => $imageId, ':product_id' => $productId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][PRODUCT_IMAGES][FIND] ' . $exception->getMessage());
            return null;
        }
    }

    public function deleteProductImage(int $imageId, int $productId): bool {
        try {
            $stmt = $this->conn->prepare(
                "DELETE FROM product_images WHERE id = :id AND product_id = :product_id"
            );
            return $stmt->execute([':id' => $imageId, ':product_id' => $productId]);
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][PRODUCT_IMAGES][DELETE] ' . $exception->getMessage());
            return false;
        }
    }

    public function deleteProductImagesByFile(int $productId, string $fileName): bool {
        try {
            $stmt = $this->conn->prepare(
                "DELETE FROM product_images WHERE product_id = :product_id AND foto = :foto"
            );
            return $stmt->execute([':product_id' => $productId, ':foto' => basename($fileName)]);
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][PRODUCT_IMAGES][DELETE_FILE] ' . $exception->getMessage());
            return false;
        }
    }

    public function setPrimaryProductPhoto(int $productId, string $fileName): bool {
        try {
            $fileName = basename($fileName);
            $this->conn->beginTransaction();

            $update = $this->conn->prepare("UPDATE products SET foto = :foto WHERE id = :id");
            $update->execute([':foto' => $fileName, ':id' => $productId]);

            // Urutkan ulang: foto utama urutan 0, lainnya naik
            $bump = $this->conn->prepare(
                "UPDATE product_images SET urutan = urutan + 1 WHERE product_id = :product_id AND foto <> :foto"
            );
            $bump->execute([':product_id' => $productId, ':foto' => $fileName]);

            $setMain = $this->conn->prepare(
                "UPDATE product_images SET urutan = 0 WHERE product_id = :product_id AND foto = :foto"
            );
            $setMain->execute([':product_id' => $productId, ':foto' => $fileName]);

            $this->conn->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('[HIBRIZI][PRODUCT_IMAGES][PRIMARY] ' . $exception->getMessage());
            return false;
        }
    }

    // ===== Opsi RAM dinamis (tetap memakai tipe kolom MySQL ENUM) =====

    private static function ramToMegabytes(string $value): int {
        if (!preg_match('/^(\d+)\s*(MB|GB|TB)$/i', trim($value), $m)) {
            return PHP_INT_MAX;
        }
        $num = (int) $m[1];
        $unit = strtoupper($m[2]);
        $multiplier = ['MB' => 1, 'GB' => 1024, 'TB' => 1048576][$unit] ?? 1024;
        return $num * $multiplier;
    }

    private function sortRamOptions(array $values): array {
        usort($values, static function (string $a, string $b): int {
            $diff = self::ramToMegabytes($a) <=> self::ramToMegabytes($b);
            return $diff !== 0 ? $diff : strnatcasecmp($a, $b);
        });
        return array_values($values);
    }

    /**
     * Membaca daftar opsi RAM langsung dari definisi ENUM kolom `products.ram`.
     * @return string[]
     */
    public function getRamOptions(): array {
        $fallback = ['2GB', '3GB', '4GB', '6GB', '8GB', '12GB', '16GB', '18GB', '24GB'];

        try {
            $stmt = $this->conn->query(
                "SELECT COLUMN_TYPE FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'ram'
                 LIMIT 1"
            );
            $columnType = (string) ($stmt->fetchColumn() ?: '');
            if (preg_match('/^enum\((.*)\)$/i', $columnType, $matches)) {
                preg_match_all("/'((?:[^']|'')*)'/", $matches[1], $valueMatches);
                $options = array_map(
                    static fn(string $v): string => str_replace("''", "'", $v),
                    $valueMatches[1] ?? []
                );
                $options = array_values(array_unique(array_filter($options, static fn($v) => $v !== '')));
                if ($options) {
                    return $this->sortRamOptions($options);
                }
            }
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][RAM][LIST] ' . $exception->getMessage());
        }

        return $fallback;
    }

    /**
     * Jumlah produk yang memakai masing-masing nilai RAM.
     * @return array<string,int>
     */
    public function getRamUsageCounts(): array {
        try {
            $stmt = $this->conn->query(
                "SELECT ram, COUNT(*) AS total FROM (
                    SELECT ram FROM products WHERE ram IS NOT NULL
                    UNION ALL
                    SELECT ram_tambahan FROM products WHERE ram_tambahan IS NOT NULL
                 ) AS pemakaian GROUP BY ram"
            );
            $counts = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $counts[(string) $row['ram']] = (int) $row['total'];
            }
            return $counts;
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][RAM][COUNTS] ' . $exception->getMessage());
            return [];
        }
    }

    /**
     * Menambahkan nilai baru ke ENUM kolom `products.ram`.
     * @return array{success:bool,value:?string,options:string[],message:string}
     */
    public function addRamOption(string $rawValue): array {
        $normalized = strtoupper(preg_replace('/\s+/', '', trim($rawValue)));
        // Jika admin hanya mengetik angka (mis. "32"), otomatis tambahkan "GB".
        if (preg_match('/^[1-9][0-9]{0,2}$/', $normalized)) {
            $normalized .= 'GB';
        }

        $current = $this->getRamOptions();

        if (!preg_match('/^[1-9][0-9]{0,2}(?:MB|GB|TB)$/', $normalized)) {
            return [
                'success' => false,
                'value' => null,
                'options' => $current,
                'message' => 'Format RAM tidak valid. Contoh yang benar: 10GB, 32GB, 512MB, atau 1TB.'
            ];
        }

        foreach ($current as $existing) {
            if (strcasecmp($existing, $normalized) === 0) {
                return [
                    'success' => false,
                    'value' => $existing,
                    'options' => $current,
                    'message' => 'Opsi RAM ' . $existing . ' sudah tersedia.'
                ];
            }
        }

        $updated = $this->sortRamOptions(array_merge($current, [$normalized]));
        $quoted = array_map(fn(string $v): string => $this->conn->quote($v), $updated);

        try {
            $this->conn->exec(
                "ALTER TABLE `products` MODIFY COLUMN `ram` ENUM(" . implode(',', $quoted) . ") NULL DEFAULT NULL"
            );
            return [
                'success' => true,
                'value' => $normalized,
                'options' => $updated,
                'message' => 'Opsi RAM ' . $normalized . ' berhasil ditambahkan.'
            ];
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][RAM][ADD] ' . $exception->getMessage());
            return [
                'success' => false,
                'value' => null,
                'options' => $current,
                'message' => 'Gagal memperbarui ENUM RAM di database. Pastikan akun database memiliki izin ALTER TABLE.'
            ];
        }
    }

    /**
     * Menghapus opsi RAM dari ENUM jika belum digunakan oleh produk mana pun.
     * @return array{success:bool,options:string[],message:string}
     */
    public function deleteRamOption(string $rawValue): array {
        $target = trim($rawValue);
        $current = $this->getRamOptions();

        if (!in_array($target, $current, true)) {
            return [
                'success' => false,
                'options' => $current,
                'message' => 'Opsi RAM tidak ditemukan.'
            ];
        }

        if (count($current) <= 1) {
            return [
                'success' => false,
                'options' => $current,
                'message' => 'Minimal harus tersisa satu opsi RAM.'
            ];
        }

        $usage = $this->getRamUsageCounts();
        $usedBy = $usage[$target] ?? 0;
        if ($usedBy > 0) {
            return [
                'success' => false,
                'options' => $current,
                'message' => "Opsi RAM {$target} sedang dipakai oleh {$usedBy} produk sehingga tidak dapat dihapus."
            ];
        }

        $updated = array_values(array_filter($current, static fn(string $v): bool => $v !== $target));
        $quoted = array_map(fn(string $v): string => $this->conn->quote($v), $updated);

        try {
            $this->conn->exec(
                "ALTER TABLE `products` MODIFY COLUMN `ram` ENUM(" . implode(',', $quoted) . ") NULL DEFAULT NULL"
            );
            return [
                'success' => true,
                'options' => $updated,
                'message' => "Opsi RAM {$target} berhasil dihapus."
            ];
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][RAM][DELETE] ' . $exception->getMessage());
            return [
                'success' => false,
                'options' => $current,
                'message' => 'Gagal menghapus opsi RAM dari ENUM database.'
            ];
        }
    }

    // ===== Merek (ENUM) =====

    /** @return string[] */
    public function getBrandOptions(): array {
        $stmt = $this->conn->query(
            "SELECT COLUMN_TYPE FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'merek'"
        );
        preg_match_all("/'((?:[^']|'')*)'/", (string) $stmt->fetchColumn(), $m);
        return array_map(static fn(string $v): string => str_replace("''", "'", $v), $m[1]);
    }

    /** Mengembalikan ejaan merek yang sudah ada, atau menambahkannya ke ENUM. */
    public function addBrandOption(string $brand): string {
        $options = $this->getBrandOptions();
        foreach ($options as $existing) {
            if (strcasecmp($existing, $brand) === 0) {
                return $existing;
            }
        }
        $options[] = $brand;
        $enum = implode(',', array_map([$this->conn, 'quote'], $options));
        $this->conn->exec("ALTER TABLE `products` MODIFY COLUMN `merek` ENUM($enum) NOT NULL");
        return $brand;
    }
}
