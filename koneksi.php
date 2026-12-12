<?php

declare(strict_types=1);

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'pemilihanosisnurul';
$port = 3306;

try {
    $koneksi = new mysqli(
        $host,
        $username,
        $password,
        $database,
        $port
    );

    if ($koneksi->connect_error) {
        throw new RuntimeException(
            'Koneksi database gagal: ' . $koneksi->connect_error
        );
    }

    $koneksi->set_charset('utf8mb4');

} catch (Throwable $e) {
    error_log($e->getMessage());

    die('Koneksi database gagal. Periksa konfigurasi database.');
}
