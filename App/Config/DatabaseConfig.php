<?php

// Root aplikasi dan URL dasar. APP_BASE_URL mendukung instalasi di root maupun subfolder.
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__, 2));
}

if (!defined('APP_BASE_URL')) {
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $scriptDir = rtrim(dirname($scriptName), '/.');
    define('APP_BASE_URL', $scriptDir === '' ? '' : $scriptDir);
}

if (!function_exists('app_url')) {
    function app_url(string $path = ''): string
    {
        $base = rtrim((string) APP_BASE_URL, '/');
        return $base . '/' . ltrim($path, '/');
    }
}

class Database
{
    private string $host;
    private string $db_name;
    private string $username;
    private string $password;

    public ?PDO $conn = null;

    public function __construct()
    {
       
        $env = static function (string $key, string $fallback): string {
            $value = getenv($key);
            return $value === false ? $fallback : $value;
        };

        $this->host = $env('HIBRIZI_DB_HOST', $env('DB_HOST', 'localhost'));
        $this->db_name = $env('HIBRIZI_DB_NAME', $env('DB_NAME', 'hibrizi_database'));
        $this->username = $env('HIBRIZI_DB_USER', $env('DB_USER', 'root'));
        $this->password = $env('HIBRIZI_DB_PASS', $env('DB_PASS', ''));
    }

    public function getConnection(): PDO
    {
        if ($this->conn instanceof PDO) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false,
                PDO::ATTR_TIMEOUT => 8,
                // Samakan jam koneksi dengan jam toko (WITA) agar waktu pesanan
                // tampil konsisten di laporan, halaman admin, dan halaman pelanggan.
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+08:00'",
            ]);

            return $this->conn;
        } catch (PDOException $exception) {
            error_log('[HIBRIZI][DATABASE] ' . $exception->getMessage());
            throw new RuntimeException(
                'Database tidak dapat dihubungi. Periksa konfigurasi MySQL pada hosting.',
                0,
                $exception
            );
        }
    }
}
