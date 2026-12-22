<?php

require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getConnection();
    $user = $db->query('SELECT username, nama_lengkap FROM users')->fetch();

    echo 'Koneksi berhasil. User: ' . htmlspecialchars($user['username'] ?? 'tidak ada');
    echo '<br>Koneksi dipakai ulang: ' . ($db === Database::getConnection() ? 'ya' : 'tidak');
} catch (PDOException $e) {
    echo 'Koneksi gagal: ' . htmlspecialchars($e->getMessage());
}