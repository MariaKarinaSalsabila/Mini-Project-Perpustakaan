<?php
declare(strict_types=1);

class Database
{
    protected PDO $conn;

    public function getConnection(): PDO
    {
        return $this->conn;
    }

    public function __construct()
    {
        $host = 'localhost';
        $dbname = 'perpustakaan';
        $username = 'root';
        $password = '';

        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

        try {
            $this->conn = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            exit('Koneksi database gagal. Periksa konfigurasi Database.php dan MySQL.');
        }
    }
}
