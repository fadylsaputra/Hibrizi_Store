<?php

require_once APP_ROOT . '/App/Models/UsersModel.php';
require_once APP_ROOT . '/App/Config/DatabaseConfig.php';

class AuthController {

    public function login() {

        // 1. Mengambil data JSON dari request
        $data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // 2. Membuat koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 3. Membuat objek Model User
        $userModel = new User($db);

        // 4. Mencari user berdasarkan email
        $user = $userModel->findByEmail($email);

        // 5. Memeriksa email dan password
        if (!$user || !password_verify($password, $user['password'])) {
            return [
                'success' => false,
                'message' => 'Email atau password salah'
            ];
        }

        // 6. Jika berhasil
        return [
            'success' => true,
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user['id'],
                'name' => $user['nama'],
                'email' => $user['email'],
                // Kolom role opsional; default pelanggan jika belum ada di tabel users
                'role' => $user['role'] ?? 'pelanggan'
            ]
        ];
    }

public function register() {

        // 1. Mengambil data JSON
        // $data = json_decode(file_get_contents("php://input"), true);
        $data = $_POST;
        if (!is_array($data)) {
            return [
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ];
        }

        $nama = trim($data['nama'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $confirm_password = $data['confirm_password'] ?? '';

        // 2. Validasi input kosong
        if ($nama === '' || $email === '' ||
            $password === '' || $confirm_password === '') {
            return [
                'success' => false,
                'message' => 'Semua data wajib diisi'
            ];
        }

        // 3. Validasi konfirmasi password
        if ($password !== $confirm_password) {
            return [
                'success' => false,
                'message' => 'Password dan konfirmasi password tidak cocok'
            ];
        }

        // 4. Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Format email tidak valid'
            ];
        }

        // 5. Validasi password
        if (strlen($password) < 8) {
            return [
                'success' => false,
                'message' => 'Password minimal 8 karakter'
            ];
        }

        // 6. Validasi nama
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 50) {
            return [
                'success' => false,
                'message' => 'Nama harus terdiri dari 3-50 karakter'
            ];
        }

        if (!preg_match("/^[\p{L}\s'-]+$/u", $nama)) {
            return [
                'success' => false,
                'message' => 'Nama hanya boleh berisi huruf dan spasi'
            ];
        }

        try {

            // 7. Koneksi database
            $database = new Database();
            $db = $database->getConnection();

            // 8. Membuat objek User
            $userModel = new User($db);

            // 9. Memeriksa email
            if ($userModel->findByEmail($email)) {
                return [
                    'success' => false,
                    'message' => 'Email sudah terdaftar'
                ];
            }

            // 10. Hash password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // 11. Menyimpan user
            $result = $userModel->register(
                $nama,
                $email,
                $hashedPassword
            );

            if (!$result) {
                return [
                    'success' => false,
                    'message' => 'Registrasi gagal'
                ];
            }

            return [
                'success' => true,
                'message' => 'Registrasi berhasil'
            ];

        } catch (PDOException $e) {

            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan pada database'
            ];
        }
    }

public function test() {

    }

}

