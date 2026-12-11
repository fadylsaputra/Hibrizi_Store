<?php

class Banner {

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getActiveBanners() {

        $query = "SELECT * FROM banners
                  WHERE status = 'Aktif'
                  AND (mulai_tampil IS NULL OR mulai_tampil <= NOW())
                  AND (selesai_tampil IS NULL OR selesai_tampil >= NOW())
                  ORDER BY urutan ASC, id ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllBanners() {

        $query = "SELECT * FROM banners ORDER BY urutan ASC, created_at DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats() {

        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'Aktif'), 0) AS aktif
             FROM banners"
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getBannerById($id) {

        $query = "SELECT * FROM banners WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createBanner($data) {

        $query = "INSERT INTO banners
                (product_id, jenis, judul, deskripsi, gambar, link, status, urutan, mulai_tampil, selesai_tampil)
                VALUES
                (:product_id, :jenis, :judul, :deskripsi, :gambar, :link, :status, :urutan, :mulai_tampil, :selesai_tampil)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':product_id' => $data['product_id'],
            ':jenis' => $data['jenis'],
            ':judul' => $data['judul'],
            ':deskripsi' => $data['deskripsi'],
            ':gambar' => $data['gambar'],
            ':link' => $data['link'],
            ':status' => $data['status'],
            ':urutan' => $data['urutan'],
            ':mulai_tampil' => $data['mulai_tampil'],
            ':selesai_tampil' => $data['selesai_tampil']
        ]);
    }

    public function updateBanner($id, $data) {

        $query = "UPDATE banners SET
                product_id = :product_id,
                jenis = :jenis,
                judul = :judul,
                deskripsi = :deskripsi,
                gambar = :gambar,
                link = :link,
                status = :status,
                urutan = :urutan,
                mulai_tampil = :mulai_tampil,
                selesai_tampil = :selesai_tampil
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':product_id' => $data['product_id'],
            ':jenis' => $data['jenis'],
            ':judul' => $data['judul'],
            ':deskripsi' => $data['deskripsi'],
            ':gambar' => $data['gambar'],
            ':link' => $data['link'],
            ':status' => $data['status'],
            ':urutan' => $data['urutan'],
            ':mulai_tampil' => $data['mulai_tampil'],
            ':selesai_tampil' => $data['selesai_tampil'],
            ':id' => $id
        ]);
    }

    public function deleteBanner($id) {

        $query = "DELETE FROM banners WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

}

