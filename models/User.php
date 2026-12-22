<?php

declare(strict_types=1);

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function login(string $username, string $password): array|false
    {
        // 1. Cari user berdasarkan username
        $sql = 'SELECT id, username, password, nama_lengkap
                FROM users
                WHERE username = :username
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();

        // 2. Username tidak ditemukan
        if ($user === false) {
            return false;
        }

        // 3. Cocokkan password dengan hash di database
        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // 4. Hash tidak perlu keluar dari Model
        unset($user['password']);

        return $user;
    }
}