<?php 

class User {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

public function findByEmail (string $email) {

        $query = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':email', $email);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function register($nama, $email, $password) {

        $query = "INSERT INTO users (nama, email, password)
                VALUES (:nama, :email, :password)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);

        return $stmt->execute();
    }

    public function findById(int $id) {

        $stmt = $this->conn->prepare("SELECT id, nama, email, hp, role, created_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateName(int $id, string $nama): bool {

        $stmt = $this->conn->prepare("UPDATE users SET nama = :nama WHERE id = :id");

        return $stmt->execute([':nama' => $nama, ':id' => $id]);
    }

}
