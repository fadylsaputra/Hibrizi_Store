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

}