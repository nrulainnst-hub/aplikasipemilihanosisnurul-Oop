<?php

declare(strict_types=1);

namespace App\Models;

use mysqli;
use RuntimeException;

class Pemilihan
{
    private mysqli $koneksi;
    private string $namaTabel = 'pemilihan';

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    /** @return array<int, string> */
    private function getColumns(string $table): array
    {
        $safe = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        if ($safe === '') {
            return [];
        }
        $res = $this->koneksi->query("SHOW COLUMNS FROM `{$safe}`");
        if (!$res) {
            return [];
        }
        $cols = [];
        while ($row = $res->fetch_assoc()) {
            if (!empty($row['Field'])) {
                $cols[] = strtolower((string) $row['Field']);
            }
        }
        return $cols;
    }

    /** @param array<int, string> $cols @param array<int, string> $candidates */
    private function pickCol(array $cols, array $candidates, ?string $default = null): ?string
    {
        foreach ($candidates as $cand) {
            if (in_array(strtolower($cand), $cols, true)) {
                return $cand;
            }
        }
        return $default;
    }

    public function getAll(): array
    {
        $colsP = $this->getColumns($this->namaTabel);
        $colsS = $this->getColumns('siswa');
        $colsG = $this->getColumns('guru');
        $colsU = $this->getColumns('user');
        $colsK = $this->getColumns('kandidat');

        $colIdPem = $this->pickCol($colsP, ['idpemilihan', 'id_pemilihan', 'id'], 'idpemilihan');
        $colSiswa = $this->pickCol($colsP, ['idsiswa', 'id_siswa']);
        $colGuru  = $this->pickCol($colsP, ['idguru', 'id_guru']);
        $colUser  = $this->pickCol($colsP, ['iduser', 'id_user']);
        $colKand  = $this->pickCol($colsP, ['idkandidat', 'id_kandidat']);

        $joins = [];
        $sIdCol = null;
        $gIdCol = null;

        $siswaSelect = "NULL AS namasiswa";
        if (!empty($colsS) && $colSiswa !== null) {
            $sIdCol = $this->pickCol($colsS, ['idsiswa', 'id_siswa', 'id'], 'idsiswa');
            $sNama  = $this->pickCol($colsS, ['namasiswa', 'nama_siswa', 'nama'], 'namasiswa');
            $joins[] = "LEFT JOIN `siswa` s ON p.`{$colSiswa}` = s.`{$sIdCol}`";
            $siswaSelect = "s.`{$sNama}` AS namasiswa";
        }

        $guruSelect = "NULL AS namaguru";
        if (!empty($colsG) && $colGuru !== null) {
            $gIdCol = $this->pickCol($colsG, ['idguru', 'id_guru', 'id'], 'idguru');
            $gNama  = $this->pickCol($colsG, ['namaguru', 'nama_guru', 'nama'], 'namaguru');
            $joins[] = "LEFT JOIN `guru` g ON p.`{$colGuru}` = g.`{$gIdCol}`";
            $guruSelect = "g.`{$gNama}` AS namaguru";
        }

        $userSelect = "NULL AS namauser";
        if (!empty($colsU) && $colUser !== null) {
            $uIdCol = $this->pickCol($colsU, ['iduser', 'id_user', 'id'], 'iduser');
            $uNama  = $this->pickCol($colsU, ['namauser', 'nama_user', 'username', 'nama'], 'username');
            $joins[] = "LEFT JOIN `user` u ON p.`{$colUser}` = u.`{$uIdCol}`";
            $userSelect = "u.`{$uNama}` AS namauser";
        }

        $kandSelect = "NULL AS namakandidat";
        if (!empty($colsK) && $colKand !== null) {
            $kIdCol = $this->pickCol($colsK, ['idkandidat', 'id_kandidat', 'id'], 'idkandidat');
            $kNama  = $this->pickCol($colsK, ['nama', 'namakandidat', 'nama_kandidat'], 'nama');
            $joins[] = "LEFT JOIN `kandidat` k ON p.`{$colKand}` = k.`{$kIdCol}`";
            $kandSelect = "k.`{$kNama}` AS namakandidat";
        }

        $when = [];
        if ($gIdCol !== null) {
            $when[] = "WHEN g.`{$gIdCol}` IS NOT NULL THEN 'Guru'";
        }
        if ($sIdCol !== null) {
            $when[] = "WHEN s.`{$sIdCol}` IS NOT NULL THEN 'Siswa'";
        }
        $jenisExpr = !empty($when)
            ? "CASE " . implode(' ', $when) . " ELSE 'Pemilih' END AS jenis_pemilih"
            : "'Pemilih' AS jenis_pemilih";

        $namaParts = [];
        if ($gIdCol !== null) {
            $namaParts[] = "g.`" . $this->pickCol($colsG, ['namaguru', 'nama_guru', 'nama'], 'namaguru') . "`";
        }
        if ($sIdCol !== null) {
            $namaParts[] = "s.`" . $this->pickCol($colsS, ['namasiswa', 'nama_siswa', 'nama'], 'namasiswa') . "`";
        }
        if (!empty($colsU) && $colUser !== null) {
            $namaParts[] = "u.`" . $this->pickCol($colsU, ['namauser', 'nama_user', 'username', 'nama'], 'username') . "`";
        }
        $namaParts[] = "'Pemilih'";
        $namaExpr = "COALESCE(" . implode(', ', $namaParts) . ") AS nama_pemilih";

        $sql = "SELECT p.*, {$userSelect}, {$siswaSelect}, {$guruSelect}, {$kandSelect}, {$jenisExpr}, {$namaExpr}
                FROM `{$this->namaTabel}` p " . implode(' ', $joins) . " ORDER BY p.`{$colIdPem}` DESC";

        $res = $this->koneksi->query($sql);
        if (!$res) {
            throw new RuntimeException($this->koneksi->error);
        }
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    /** @return array{siswa: array<int, array<string, mixed>>, guru: array<int, array<string, mixed>>} */
    public function getAllGrouped(): array
    {
        $siswa = [];
        $guru = [];
        foreach ($this->getAll() as $row) {
            $jenis = strtolower(trim((string) ($row['jenis_pemilih'] ?? '')));
            if ($jenis === 'guru' || !empty($row['idguru'])) {
                $guru[] = $row;
            } else {
                $siswa[] = $row;
            }
        }
        return ['siswa' => $siswa, 'guru' => $guru];
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM `{$this->namaTabel}` WHERE idpemilihan = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function create(?int $iduser, ?int $idsiswa, ?int $idguru, ?int $idkandidat, ?string $tanggalpemilihan = null): bool
    {
        $tgl = $tanggalpemilihan ?? date('Y-m-d H:i:s');
        $stmt = $this->koneksi->prepare(
            "INSERT INTO `{$this->namaTabel}` (iduser, idsiswa, idguru, idkandidat, tanggalpemilihan) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('iiiis', $iduser, $idsiswa, $idguru, $idkandidat, $tgl);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function update(int $id, ?int $iduser, ?int $idsiswa, ?int $idguru, ?int $idkandidat, string $tanggalpemilihan): bool
    {
        $stmt = $this->koneksi->prepare(
            "UPDATE `{$this->namaTabel}` SET iduser = ?, idsiswa = ?, idguru = ?, idkandidat = ?, tanggalpemilihan = ? WHERE idpemilihan = ?"
        );
        $stmt->bind_param('iiiisi', $iduser, $idsiswa, $idguru, $idkandidat, $tanggalpemilihan, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare("DELETE FROM `{$this->namaTabel}` WHERE idpemilihan = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getTotal(): int
    {
        $res = $this->koneksi->query("SELECT COUNT(*) AS total FROM `{$this->namaTabel}`");
        if (!$res) {
            throw new RuntimeException($this->koneksi->error);
        }
        return (int) ($res->fetch_assoc()['total'] ?? 0);
    }

    public function getBySiswa(int $idsiswa): array
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM `{$this->namaTabel}` WHERE idsiswa = ? ORDER BY idpemilihan DESC");
        $stmt->bind_param('i', $idsiswa);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getByGuru(int $idguru): array
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM `{$this->namaTabel}` WHERE idguru = ? ORDER BY idpemilihan DESC");
        $stmt->bind_param('i', $idguru);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }
}
