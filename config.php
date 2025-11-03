<?php
$host = 'localhost';
$dbname = 'toko_online';
$username = 'root'; // default Laragon tidak pakai password
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Koneksi berhasil"; // bisa kamu aktifkan untuk tes
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
