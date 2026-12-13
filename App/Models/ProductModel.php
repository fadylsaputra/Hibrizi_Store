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
                (nama_produk, merek, harga, harga_modal, stok, kondisi, warna, ram, memori_internal, deskripsi, foto, kategori, garansi)
                VALUES
                (:nama_produk, :merek, :harga, :harga_modal, :stok, :kondisi, :warna, :ram, :memori_internal, :deskripsi, :foto, :kategori, :garansi)";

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
            ':memori_internal' => $data['memori_internal'],
            ':deskripsi' => $data['deskripsi'],
            ':foto' => $data['foto'],
            ':kategori' => $data['kategori'],
            ':garansi' => $data['garansi']
        ]);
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
                memori_internal = :memori_internal,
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

}
