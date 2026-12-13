<?php

/**
 * Alamat tersimpan milik pelanggan (satu alamat utama per akun).
 * Dipakai di halaman Profil dan untuk mengisi otomatis form pemesanan.
 */
class UserAddress {

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
        $this->ensureTable();
    }

    // Membuat tabel bila belum diimpor dari database/migration_profil_alamat.sql.
    private function ensureTable(): void {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `user_addresses` (
                    `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
                    `user_id` int UNSIGNED NOT NULL,
                    `nama_depan` varchar(50) NOT NULL,
                    `nama_belakang` varchar(50) NOT NULL DEFAULT '',
                    `alamat` varchar(255) NOT NULL,
                    `kota` varchar(100) NOT NULL,
                    `no_unit` varchar(50) NOT NULL DEFAULT '',
                    `kelurahan` varchar(100) NOT NULL,
                    `kecamatan` varchar(100) NOT NULL,
                    `kode_pos` varchar(10) NOT NULL,
                    `provinsi` varchar(100) NOT NULL,
                    `no_wa` varchar(20) NOT NULL,
                    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_address_user` (`user_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][ADDRESS][ENSURE_TABLE] ' . $exception->getMessage());
        }
    }

    public function findByUser(int $userId): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM user_addresses WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    // Menyimpan (insert atau update) alamat utama pelanggan.
    public function save(int $userId, array $d): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO user_addresses
                (user_id, nama_depan, nama_belakang, alamat, kota, no_unit, kelurahan, kecamatan, kode_pos, provinsi, no_wa)
             VALUES
                (:user_id, :nama_depan, :nama_belakang, :alamat, :kota, :no_unit, :kelurahan, :kecamatan, :kode_pos, :provinsi, :no_wa)
             ON DUPLICATE KEY UPDATE
                nama_depan = VALUES(nama_depan),
                nama_belakang = VALUES(nama_belakang),
                alamat = VALUES(alamat),
                kota = VALUES(kota),
                no_unit = VALUES(no_unit),
                kelurahan = VALUES(kelurahan),
                kecamatan = VALUES(kecamatan),
                kode_pos = VALUES(kode_pos),
                provinsi = VALUES(provinsi),
                no_wa = VALUES(no_wa)"
        );

        return $stmt->execute([
            ':user_id' => $userId,
            ':nama_depan' => $d['nama_depan'],
            ':nama_belakang' => $d['nama_belakang'],
            ':alamat' => $d['alamat'],
            ':kota' => $d['kota'],
            ':no_unit' => $d['no_unit'],
            ':kelurahan' => $d['kelurahan'],
            ':kecamatan' => $d['kecamatan'],
            ':kode_pos' => $d['kode_pos'],
            ':provinsi' => $d['provinsi'],
            ':no_wa' => $d['no_wa']
        ]);
    }

    // Nama penerima lengkap dari alamat tersimpan.
    public static function fullName(array $a): string {
        return trim(($a['nama_depan'] ?? '') . ' ' . ($a['nama_belakang'] ?? ''));
    }

    // Alamat dalam satu teks, dipakai sebagai isian otomatis kolom alamat pesanan.
    public static function formatFull(array $a): string {
        $parts = [];

        $street = trim((string) ($a['alamat'] ?? ''));
        if (!empty($a['no_unit'])) {
            $street .= ($street !== '' ? ', ' : '') . 'No/Unit ' . trim((string) $a['no_unit']);
        }
        if ($street !== '') {
            $parts[] = $street;
        }
        if (!empty($a['kelurahan'])) {
            $parts[] = 'Kel. ' . trim((string) $a['kelurahan']);
        }
        if (!empty($a['kecamatan'])) {
            $parts[] = 'Kec. ' . trim((string) $a['kecamatan']);
        }
        if (!empty($a['kota'])) {
            $parts[] = trim((string) $a['kota']);
        }
        if (!empty($a['provinsi'])) {
            $parts[] = trim((string) $a['provinsi']);
        }

        $text = implode(', ', $parts);
        if (!empty($a['kode_pos'])) {
            $text .= ' ' . trim((string) $a['kode_pos']);
        }

        return trim($text);
    }
}
