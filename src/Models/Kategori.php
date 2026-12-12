<?php

declare(strict_types=1);

namespace App\Models;

use mysqli;
use RuntimeException;

class Kategori
{
    private mysqli $koneksi;
    private string $namaTabel = 'kategori';

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function getAll(): array
    {
        $result = $this->koneksi->query(
            "SELECT * FROM {$this->namaTabel}
             ORDER BY idkategori DESC"
        );

        if (!$result) {
            throw new RuntimeException($this->koneksi->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil semua kategori beserta jumlah kandidat untuk kebutuhan landing/daftar.
     */
    public function getAllWithCount(): array
    {
        $sql = "SELECT kat.idkategori, kat.namakategori, COUNT(k.idkandidat) AS jumlah_kandidat
                FROM `{$this->namaTabel}` kat
                LEFT JOIN `kandidat` k ON k.idkategori = kat.idkategori
                GROUP BY kat.idkategori, kat.namakategori
                ORDER BY kat.idkategori ASC";

        $result = $this->koneksi->query($sql);

        if (!$result) {
            throw new RuntimeException($this->koneksi->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM {$this->namaTabel}
             WHERE idkategori = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    public function create(string $namakategori): bool
    {
        $stmt = $this->koneksi->prepare(
            "INSERT INTO {$this->namaTabel} (namakategori)
             VALUES (?)"
        );

        $stmt->bind_param('s', $namakategori);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function update(int $id, string $namakategori): bool
    {
        $stmt = $this->koneksi->prepare(
            "UPDATE {$this->namaTabel}
             SET namakategori = ?
             WHERE idkategori = ?"
        );

        $stmt->bind_param('si', $namakategori, $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM {$this->namaTabel}
             WHERE idkategori = ?"
        );

        $stmt->bind_param('i', $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function getTotal(): int
    {
        $result = $this->koneksi->query(
            "SELECT COUNT(*) AS total FROM {$this->namaTabel}"
        );

        return (int) $result->fetch_assoc()['total'];
    }
}
