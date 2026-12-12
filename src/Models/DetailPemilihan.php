<?php

declare(strict_types=1);

namespace App\Models;

use mysqli;
use RuntimeException;

class DetailPemilihan
{
    private mysqli $koneksi;
    private string $namaTabel = 'detailpemilihan';

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    /**
     * @return array<int, string>
     */
    private function getColumns(string $table): array
    {
        $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        if ($safeTable === '') {
            return [];
        }

        $res = $this->koneksi->query("SHOW COLUMNS FROM `{$safeTable}`");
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

    /**
     * @param array<int, string> $cols
     * @param array<int, string> $candidates
     */
    private function pickCol(array $cols, array $candidates, ?string $default = null): ?string
    {
        foreach ($candidates as $cand) {
            if (in_array(strtolower($cand), $cols, true)) {
                return $cand;
            }
        }

        return $default;
    }

    /**
     * Mengambil seluruh data detail pemilihan sesuai database.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $colsDp = $this->getColumns($this->namaTabel);
        if (empty($colsDp)) {
            return [];
        }

        $colIdDetail = $this->pickCol($colsDp, ['iddetailpemilihan', 'id_detailpemilihan', 'id_detail', 'id'], $colsDp[0]);
        $colIdPem    = $this->pickCol($colsDp, ['idpemilihan', 'id_pemilihan']);
        $colIdKand   = $this->pickCol($colsDp, ['idkandidat', 'id_kandidat']);
        $colWaktuDp  = $this->pickCol($colsDp, ['tanggalpemilihan', 'waktu_voting', 'waktu', 'created_at', 'tanggal']);

        $colsP    = $this->getColumns('pemilihan');
        $colsK    = $this->getColumns('kandidat');
        $colsKat  = $this->getColumns('kategori');
        $colsS    = $this->getColumns('siswa');
        $colsG    = $this->getColumns('guru');

        $joins = [];
        $idPemSelect = $colIdPem !== null ? "d.`{$colIdPem}` AS idpemilihan" : "NULL AS idpemilihan";

        if (!empty($colsP) && $colIdPem !== null) {
            $pIdCol = $this->pickCol($colsP, ['idpemilihan', 'id_pemilihan', 'id'], 'idpemilihan');
            $joins[] = "LEFT JOIN `pemilihan` p ON d.`{$colIdPem}` = p.`{$pIdCol}`";
            $idPemSelect = "COALESCE(p.`{$pIdCol}`, d.`{$colIdPem}`) AS idpemilihan";

            $pSiswaCol = $this->pickCol($colsP, ['idsiswa', 'id_siswa']);
            if (!empty($colsS) && $pSiswaCol !== null) {
                $sIdCol = $this->pickCol($colsS, ['idsiswa', 'id_siswa', 'id'], 'idsiswa');
                $joins[] = "LEFT JOIN `siswa` s ON p.`{$pSiswaCol}` = s.`{$sIdCol}`";
            }

            $pGuruCol = $this->pickCol($colsP, ['idguru', 'id_guru']);
            if (!empty($colsG) && $pGuruCol !== null) {
                $gIdCol = $this->pickCol($colsG, ['idguru', 'id_guru', 'id'], 'idguru');
                $joins[] = "LEFT JOIN `guru` g ON p.`{$pGuruCol}` = g.`{$gIdCol}`";
            }
        }

        $kandExpr = "'Kandidat'";
        $noUrutExpr = "0";
        $kandIdKatCol = null;
        if (!empty($colsK) && $colIdKand !== null) {
            $kIdCol   = $this->pickCol($colsK, ['idkandidat', 'id_kandidat', 'id'], 'idkandidat');
            $kNamaCol = $this->pickCol($colsK, ['nama', 'namakandidat', 'nama_kandidat'], 'nama');
            $kNoCol   = $this->pickCol($colsK, ['nomorurut', 'nomor_urut', 'no_urut']);
            $kandIdKatCol = $this->pickCol($colsK, ['idkategori', 'id_kategori']);
            $joins[]  = "LEFT JOIN `kandidat` k ON d.`{$colIdKand}` = k.`{$kIdCol}`";
            $kandExpr = "COALESCE(k.`{$kNamaCol}`, '-')";
            if ($kNoCol !== null) {
                $noUrutExpr = "COALESCE(k.`{$kNoCol}`, 0)";
            }
        }

        $katExpr = "'Kategori'";
        if (!empty($colsKat) && $kandIdKatCol !== null) {
            $katIdCol   = $this->pickCol($colsKat, ['idkategori', 'id_kategori', 'id'], 'idkategori');
            $katNamaCol = $this->pickCol($colsKat, ['namakategori', 'nama_kategori', 'kategori', 'nama'], 'namakategori');
            $joins[]    = "LEFT JOIN `kategori` kt ON k.`{$kandIdKatCol}` = kt.`{$katIdCol}`";
            $katExpr    = "COALESCE(kt.`{$katNamaCol}`, 'Kategori')";
        }

        $waktuParts = [];
        if ($colWaktuDp !== null) {
            $waktuParts[] = "d.`{$colWaktuDp}`";
        }
        if (!empty($colsP)) {
            $pWaktuCol = $this->pickCol($colsP, ['tanggalpemilihan', 'waktu_voting', 'waktu', 'created_at', 'tanggal']);
            if ($pWaktuCol !== null) {
                $waktuParts[] = "p.`{$pWaktuCol}`";
            }
        }
        $waktuExpr = !empty($waktuParts)
            ? 'COALESCE(' . implode(', ', $waktuParts) . ')'
            : 'NULL';

        $pemilihParts = [];
        if (!empty($colsS)) {
            $sNamaCol = $this->pickCol($colsS, ['namasiswa', 'nama_siswa', 'nama']);
            if ($sNamaCol !== null) {
                $pemilihParts[] = "CONCAT('Siswa: ', s.`{$sNamaCol}`)";
            }
        }
        if (!empty($colsG)) {
            $gNamaCol = $this->pickCol($colsG, ['namaguru', 'nama_guru', 'nama']);
            if ($gNamaCol !== null) {
                $pemilihParts[] = "CONCAT('Guru: ', g.`{$gNamaCol}`)";
            }
        }
        $pemilihExpr = !empty($pemilihParts)
            ? 'COALESCE(' . implode(', ', $pemilihParts) . ", 'Pemilih')"
            : "'Pemilih'";

        $sql = "SELECT
                    d.`{$colIdDetail}` AS iddetailpemilihan,
                    {$idPemSelect},
                    {$katExpr} AS namakategori,
                    {$kandExpr} AS namakandidat,
                    {$noUrutExpr} AS nomorurut,
                    {$pemilihExpr} AS nama_pemilih,
                    {$waktuExpr} AS waktu_voting
                FROM `{$this->namaTabel}` d
                " . implode("\n                ", $joins) . "
                ORDER BY d.`{$colIdDetail}` DESC";

        $result = $this->koneksi->query($sql);

        if (!$result) {
            throw new RuntimeException($this->koneksi->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM `{$this->namaTabel}`
             WHERE iddetailpemilihan = ?"
        );

        if (!$stmt) {
            throw new RuntimeException($this->koneksi->error);
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data ?: null;
    }

    public function create(
        int $idpemilihan,
        int $idkandidat
    ): bool {
        $colsDp = $this->getColumns($this->namaTabel);
        $colWaktuDp = $this->pickCol($colsDp, ['tanggalpemilihan', 'waktu_voting', 'waktu', 'created_at']);

        if ($colWaktuDp !== null) {
            $waktu = date('Y-m-d H:i:s');
            $stmt = $this->koneksi->prepare(
                "INSERT INTO `{$this->namaTabel}`
                (idpemilihan, idkandidat, `{$colWaktuDp}`)
                VALUES (?, ?, ?)"
            );
            if (!$stmt) {
                throw new RuntimeException($this->koneksi->error);
            }
            $stmt->bind_param('iis', $idpemilihan, $idkandidat, $waktu);
        } else {
            $stmt = $this->koneksi->prepare(
                "INSERT INTO `{$this->namaTabel}`
                (idpemilihan, idkandidat)
                VALUES (?, ?)"
            );
            if (!$stmt) {
                throw new RuntimeException($this->koneksi->error);
            }
            $stmt->bind_param('ii', $idpemilihan, $idkandidat);
        }

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function update(
        int $id,
        int $idpemilihan,
        int $idkandidat
    ): bool {
        $stmt = $this->koneksi->prepare(
            "UPDATE `{$this->namaTabel}`
             SET idpemilihan = ?, idkandidat = ?
             WHERE iddetailpemilihan = ?"
        );

        if (!$stmt) {
            throw new RuntimeException($this->koneksi->error);
        }

        $stmt->bind_param(
            'iii',
            $idpemilihan,
            $idkandidat,
            $id
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM `{$this->namaTabel}`
             WHERE iddetailpemilihan = ?"
        );

        if (!$stmt) {
            throw new RuntimeException($this->koneksi->error);
        }

        $stmt->bind_param('i', $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function getByPemilihan(int $idpemilihan): array
    {
        $stmt = $this->koneksi->prepare(
            "SELECT d.*, k.nama, k.nomorurut, k.foto
             FROM `{$this->namaTabel}` d
             INNER JOIN `kandidat` k
             ON d.idkandidat = k.idkandidat
             WHERE d.idpemilihan = ?
             ORDER BY k.nomorurut ASC"
        );

        if (!$stmt) {
            throw new RuntimeException($this->koneksi->error);
        }

        $stmt->bind_param('i', $idpemilihan);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $data;
    }

    public function getHasilSuara(): array
    {
        $sql = "SELECT k.idkandidat,
                       k.nama,
                       k.nomorurut,
                       k.foto,
                       k.idkategori,
                       COUNT(d.iddetailpemilihan) AS total_suara
                FROM `kandidat` k
                LEFT JOIN `{$this->namaTabel}` d
                    ON k.idkandidat = d.idkandidat
                GROUP BY k.idkandidat, k.nama,
                         k.nomorurut, k.foto, k.idkategori
                ORDER BY k.nomorurut ASC";

        $result = $this->koneksi->query($sql);

        if (!$result) {
            throw new RuntimeException($this->koneksi->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotalSuara(): int
    {
        $result = $this->koneksi->query(
            "SELECT COUNT(*) AS total FROM `{$this->namaTabel}`"
        );

        if (!$result) {
            throw new RuntimeException($this->koneksi->error);
        }

        return (int) ($result->fetch_assoc()['total'] ?? 0);
    }
}
