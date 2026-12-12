<?php

declare(strict_types=1);

namespace App\Models;

use mysqli;
use RuntimeException;

class Siswa
{
    private mysqli $koneksi;
    private string $namaTabel = 'siswa';

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function getAll(): array
    {
        $res = $this->koneksi->query("SELECT * FROM `{$this->namaTabel}` ORDER BY idsiswa DESC");
        if (!$res) {
            throw new RuntimeException($this->koneksi->error);
        }
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM `{$this->namaTabel}` WHERE idsiswa = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function getByNisn(string $nisn): ?array
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM `{$this->namaTabel}` WHERE nisn = ? LIMIT 1");
        $stmt->bind_param('s', $nisn);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function create(string $namasiswa, string $nisn, string $kelas, string $statuspemilih = 'belum'): bool
    {
        $status = strtolower(trim($statuspemilih)) === 'sudah' ? 'Sudah' : 'belum';
        $stmt = $this->koneksi->prepare(
            "INSERT INTO `{$this->namaTabel}` (namasiswa, nisn, kelas, statuspemilih) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $namasiswa, $nisn, $kelas, $status);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function update(int $id, string $namasiswa, string $nisn, string $kelas, string $statuspemilih): bool
    {
        $status = strtolower(trim($statuspemilih)) === 'sudah' ? 'Sudah' : 'belum';
        $stmt = $this->koneksi->prepare(
            "UPDATE `{$this->namaTabel}` SET namasiswa = ?, nisn = ?, kelas = ?, statuspemilih = ? WHERE idsiswa = ?"
        );
        $stmt->bind_param('ssssi', $namasiswa, $nisn, $kelas, $status, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateStatus(int $id, string $status): bool
    {
        $norm = strtolower(trim($status));
        if (!in_array($norm, ['sudah', 'belum'], true)) {
            return false;
        }
        $nilai = $norm === 'sudah' ? 'Sudah' : 'belum';
        $stmt = $this->koneksi->prepare("UPDATE `{$this->namaTabel}` SET statuspemilih = ? WHERE idsiswa = ?");
        $stmt->bind_param('si', $nilai, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare("DELETE FROM `{$this->namaTabel}` WHERE idsiswa = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function nisnExists(string $nisn, ?int $exceptId = null): bool
    {
        if ($exceptId !== null) {
            $stmt = $this->koneksi->prepare("SELECT idsiswa FROM `{$this->namaTabel}` WHERE nisn = ? AND idsiswa != ? LIMIT 1");
            $stmt->bind_param('si', $nisn, $exceptId);
        } else {
            $stmt = $this->koneksi->prepare("SELECT idsiswa FROM `{$this->namaTabel}` WHERE nisn = ? LIMIT 1");
            $stmt->bind_param('s', $nisn);
        }
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function getTotal(): int
    {
        $res = $this->koneksi->query("SELECT COUNT(*) AS total FROM `{$this->namaTabel}`");
        if (!$res) {
            throw new RuntimeException($this->koneksi->error);
        }
        return (int) ($res->fetch_assoc()['total'] ?? 0);
    }

    public function getTotalSudahMemilih(): int
    {
        $res = $this->koneksi->query(
            "SELECT COUNT(*) AS total FROM `{$this->namaTabel}` WHERE LOWER(TRIM(statuspemilih)) = 'sudah'"
        );
        return $res ? (int) ($res->fetch_assoc()['total'] ?? 0) : 0;
    }
}
