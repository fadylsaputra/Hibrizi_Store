<?php

class Order {

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function create(array $data): int
    {
        try {
            $this->conn->beginTransaction();

            // Kunci baris produk agar stok terakhir tidak terjual dua kali.
            $productStmt = $this->conn->prepare(
                "SELECT id, harga, stok
                 FROM products
                 WHERE id = :product_id
                 FOR UPDATE"
            );
            $productStmt->execute([
                ':product_id' => (int) $data['product_id']
            ]);

            $product = $productStmt->fetch(PDO::FETCH_ASSOC);

            if (!$product || (int) $product['stok'] < 1) {
                $this->conn->rollBack();
                return 0;
            }

            // Stok belum dikurangi saat pesanan dibuat.
            // Pengurangan dilakukan ketika admin mengonfirmasi pesanan ke status diproses.

            // Harga diambil dari database, bukan dari input browser.
            $orderStmt = $this->conn->prepare(
                "INSERT INTO orders
                    (user_id, product_id, nama_penerima, alamat, no_hp, harga)
                 VALUES
                    (:user_id, :product_id, :nama_penerima, :alamat, :no_hp, :harga)"
            );
            $orderStmt->execute([
                ':user_id' => (int) $data['user_id'],
                ':product_id' => (int) $data['product_id'],
                ':nama_penerima' => $data['nama_penerima'],
                ':alamat' => $data['alamat'],
                ':no_hp' => $data['no_hp'],
                ':harga' => $product['harga']
            ]);

            $orderId = (int) $this->conn->lastInsertId();
            $this->conn->commit();

            return $orderId;
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            throw $exception;
        }
    }

    // Hanya mengembalikan pesanan milik user yang sedang login
    public function findByIdForUser(int $id, int $userId) {

        $stmt = $this->conn->prepare(
            "SELECT o.*, p.nama_produk, p.foto
             FROM orders o
             JOIN products p ON p.id = o.product_id
             WHERE o.id = :id AND o.user_id = :user_id
             LIMIT 1"
        );

        $stmt->execute([':id' => $id, ':user_id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

        // Mengambil seluruh pesanan untuk admin
    public function getAllOrders(): array {

        $stmt = $this->conn->prepare(
            "SELECT o.*, p.nama_produk, p.foto
             FROM orders o
             LEFT JOIN products p ON p.id = o.product_id
             ORDER BY o.created_at DESC"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengubah status pesanan dan menyinkronkan stok secara atomik.
    public function updateStatus(int $id, string $status): bool {
        $allowedStatus = [
            'menunggu',
            'diproses',
            'dikirim',
            'selesai',
            'dibatalkan'
        ];

        if (!in_array($status, $allowedStatus, true)) {
            return false;
        }

        try {
            $this->conn->beginTransaction();

            $orderStmt = $this->conn->prepare(
                "SELECT id, product_id, status FROM orders WHERE id = :id FOR UPDATE"
            );
            $orderStmt->execute([':id' => $id]);
            $order = $orderStmt->fetch(PDO::FETCH_ASSOC);

            if (!$order) {
                $this->conn->rollBack();
                return false;
            }

            $previousStatus = $order['status'];
            $stockStatuses = ['diproses', 'dikirim', 'selesai'];
            $wasStockDeducted = in_array($previousStatus, $stockStatuses, true);
            $willDeductStock = in_array($status, $stockStatuses, true);

            // Stok dikurangi satu kali, saat pesanan pertama kali dikonfirmasi.
            if (!$wasStockDeducted && $willDeductStock) {
                $stockStmt = $this->conn->prepare(
                    "UPDATE products SET stok = stok - 1
                     WHERE id = :product_id AND stok > 0"
                );
                $stockStmt->execute([':product_id' => (int) $order['product_id']]);

                if ($stockStmt->rowCount() !== 1) {
                    $this->conn->rollBack();
                    return false;
                }
            }

            // Jika status keluar dari tahap yang memakai stok, kembalikan stok.
            if ($wasStockDeducted && !$willDeductStock) {
                $restoreStmt = $this->conn->prepare(
                    "UPDATE products SET stok = stok + 1 WHERE id = :product_id"
                );
                $restoreStmt->execute([':product_id' => (int) $order['product_id']]);
            }

            $updateStmt = $this->conn->prepare(
                "UPDATE orders SET status = :status WHERE id = :id"
            );
            $updateStmt->execute([':status' => $status, ':id' => $id]);

            $this->conn->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $exception;
        }
    }
}
