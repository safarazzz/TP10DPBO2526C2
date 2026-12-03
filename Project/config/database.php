<?php

// Pengaturan dasar untuk menyambungkan aplikasi ke database MySQL
$host = 'localhost';
$database = 'MVVM_Game';
$username = 'root';
$password = '';

// String koneksi DSN dengan charset utf8mb4 agar mendukung semua karakter
$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

// Membuat objek PDO agar query database aman dan melempar exception jika terjadi error
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
