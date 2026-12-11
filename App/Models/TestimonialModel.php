<?php

class Testimonial {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getActive(): array {
        $stmt = $this->conn->prepare("SELECT * FROM testimonials WHERE status = 'Aktif' ORDER BY created_at DESC, id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll(): array {
        $stmt = $this->conn->prepare("SELECT * FROM testimonials ORDER BY created_at DESC, id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool {
        $stmt = $this->conn->prepare("INSERT INTO testimonials (nama_pelanggan, ulasan, foto, status) VALUES (:nama_pelanggan, :ulasan, :foto, :status)");
        return $stmt->execute([
            ':nama_pelanggan' => $data['nama_pelanggan'],
            ':ulasan' => $data['ulasan'],
            ':foto' => $data['foto'],
            ':status' => $data['status']
        ]);
    }

    public function getById(int $id): array|false {
        $stmt = $this->conn->prepare("SELECT * FROM testimonials WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->conn->prepare("UPDATE testimonials SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM testimonials WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
