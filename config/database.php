<?php

declare(strict_types=1);

class Database
{
    // Pengaturan bawaan XAMPP
    private const HOST = '127.0.0.1';
    private const PORT = '3306';
    private const DB_NAME = 'db_inventra';
    private const USERNAME = 'root';
    private const PASSWORD = '';

    // Menyimpan koneksi agar cukup dibuat satu kali per request
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . self::HOST
                . ';port=' . self::PORT
                . ';dbname=' . self::DB_NAME
                . ';charset=utf8mb4';

            self::$connection = new PDO($dsn, self::USERNAME, self::PASSWORD, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return self::$connection;
    }
}   