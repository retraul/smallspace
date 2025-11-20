<?php
// Konfigurasi koneksi ke database
 $host = 'localhost';      // Nama host, biasanya 'localhost'
 $dbname = 'coffee_alkid'; // Nama database yang Anda buat
 $user = 'root';           // Username database MySQL (default XAMPP: 'root')
 $pass = '';               // Password database MySQL (default XAMPP: '')

// Data Source Name (DSN)
 $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// Opsi PDO
 $options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Menampilkan error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch data sebagai array asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Membuat objek PDO untuk koneksi
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Jika koneksi gagal, hentikan script dan tampilkan pesan error
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>