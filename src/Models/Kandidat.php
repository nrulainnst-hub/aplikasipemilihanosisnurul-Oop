<?php

declare(strict_types=1);

namespace App\Models;

use mysqli;
use RuntimeException;

class Kandidat
{
    private mysqli $koneksi;
    private string $namaTabel = 'kandidat';
    private string $direktoriFoto;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->direktoriFoto = dirname(__DIR__, 2) .
            '/assets/images/kandidat/';
    }

    public function getAll(): array
    {
        $sql = "SELECT k.*, kt.namakategori
                FROM {$this->namaTabel} k
                LEFT JOIN kategori kt
                ON k.idkategori = kt.idkategori
                ORDER BY k.nomorurut ASC";

        $result = $this->koneksi->query($sql);

        if (!$result) {
            throw new RuntimeException($this->koneksi->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare(
            "SELECT k.*, kt.namakategori
             FROM {$this->namaTabel} k
             LEFT JOIN kategori kt
             ON k.idkategori = kt.idkategori
             WHERE k.idkandidat = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    public function getByKategori(int $idkategori): array
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM {$this->namaTabel}
             WHERE idkategori = ?
             ORDER BY nomorurut ASC"
        );

        $stmt->bind_param('i', $idkategori);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $data;
    }

    public function create(
        int $idkategori,
        int $nomorurut,
        string $nama,
        string $visi,
        string $misi,
        string $foto = ''
    ): bool {
        $stmt = $this->koneksi->prepare(
            "INSERT INTO {$this->namaTabel}
            (idkategori, nomorurut, nama, visi, misi, foto)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            'iissss',
            $idkategori,
            $nomorurut,
            $nama,
            $visi,
            $misi,
            $foto
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function update(
        int $id,
        int $idkategori,
        int $nomorurut,
        string $nama,
        string $visi,
        string $misi,
        string $foto = ''
    ): bool {
        $stmt = $this->koneksi->prepare(
            "UPDATE {$this->namaTabel}
             SET idkategori = ?, nomorurut = ?, nama = ?,
                 visi = ?, misi = ?, foto = ?
             WHERE idkandidat = ?"
        );

        $stmt->bind_param(
            'iissssi',
            $idkategori,
            $nomorurut,
            $nama,
            $visi,
            $misi,
            $foto,
            $id
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function updateFoto(int $id, string $foto): bool
    {
        $stmt = $this->koneksi->prepare(
            "UPDATE {$this->namaTabel}
             SET foto = ?
             WHERE idkandidat = ?"
        );

        $stmt->bind_param('si', $foto, $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM {$this->namaTabel} WHERE idkandidat = ?"
        );

        $stmt->bind_param('i', $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function getDirektoriFoto(): string
    {
        return $this->direktoriFoto;
    }

    public function getTotal(): int
    {
        $result = $this->koneksi->query(
            "SELECT COUNT(*) AS total FROM {$this->namaTabel}"
        );

        return (int) $result->fetch_assoc()['total'];
    }
}
