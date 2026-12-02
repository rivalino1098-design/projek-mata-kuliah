<?php

// Mengatur koneksi aplikasi ke database MySQL.
class Database
{
    // Informasi akses database lokal XAMPP.
    private string $host = 'localhost';
    private string $dbName = 'db_akademik';
    private string $username = 'root';
    private string $password = '';

    // Membuat koneksi PDO dengan format karakter dan mode error yang aman.
    public function getConnection(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";

        // Mengembalikan koneksi agar dapat digunakan oleh model.
        return new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
