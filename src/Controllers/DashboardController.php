<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kandidat;
use App\Models\DetailPemilihan;
use mysqli;
use Throwable;

class DashboardController
{
    private mysqli $koneksi;
    private Siswa $siswaModel;
    private Guru $guruModel;
    private Kandidat $kandidatModel;
    private DetailPemilihan $detailModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->siswaModel = new Siswa($koneksi);
        $this->guruModel = new Guru($koneksi);
        $this->kandidatModel = new Kandidat($koneksi);
        $this->detailModel = new DetailPemilihan($koneksi);
    }

    private function render(string $file, array $data = []): void
    {
        $path = dirname(__DIR__, 2) . '/views/Dashboard/' . $file . '.php';
        if (!is_file($path)) {
            throw new \RuntimeException('Dashboard tidak ditemukan: ' . $file);
        }
        extract($data, EXTR_SKIP);
        require $path;
    }

    private function getStatistik(): array
    {
        $totalSiswa = $this->siswaModel->getTotal();
        $totalGuru = $this->guruModel->getTotal();
        $totalKandidat = $this->kandidatModel->getTotal();

        $siswaSudah = $this->siswaModel->getTotalSudahMemilih();
        $guruSudah = $this->guruModel->getTotalSudahMemilih();

        $totalDetail = $this->detailModel->getTotalSuara();
        $resPemilihan = $this->koneksi->query("SELECT COUNT(*) AS total FROM pemilihan");
        $totalPemilihanRow = $resPemilihan ? (int) ($resPemilihan->fetch_assoc()['total'] ?? 0) : 0;
        $totalSuara = $totalDetail > 0 ? $totalDetail : $totalPemilihanRow;

        $totalPemilih = $totalSiswa + $totalGuru;
        $totalSudah = $siswaSudah + $guruSudah;
        $totalBelum = max(0, $totalPemilih - $totalSudah);

        $topKandidat = array_slice($this->detailModel->getHasilSuara(), 0, 6);

        return [
            'totalSiswa'    => $totalSiswa,
            'totalGuru'     => $totalGuru,
            'totalKandidat' => $totalKandidat,
            'siswaSudah'    => $siswaSudah,
            'siswaBelum'    => max(0, $totalSiswa - $siswaSudah),
            'guruSudah'     => $guruSudah,
            'guruBelum'     => max(0, $totalGuru - $guruSudah),
            'totalPemilih'  => $totalPemilih,
            'totalSudah'    => $totalSudah,
            'totalBelum'    => $totalBelum,
            'totalSuara'    => $totalSuara,
            'topKandidat'   => $topKandidat,
        ];
    }

    public function index(): void
    {
        $role = $_SESSION['role'] ?? '';
        if ($role === 'admin') {
            $this->admin();
        } elseif ($role === 'petugas') {
            $this->petugas();
        } else {
            $this->pemilih();
        }
    }

    public function admin(): void
    {
        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/Errors/403.php';
            return;
        }
        $this->render('dashboardadmin', $this->getStatistik());
    }

    public function dashboardAdmin(): void
    {
        $this->admin();
    }

    public function petugas(): void
    {
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'petugas'], true)) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/Errors/403.php';
            return;
        }
        $this->render('dashboardpetugas', $this->getStatistik());
    }

    public function dashboardPetugas(): void
    {
        $this->petugas();
    }

    private function resolveIdentitasPemilih(): array
    {
        $authArr = is_array($_SESSION['auth_pemilih'] ?? null) ? $_SESSION['auth_pemilih'] : [];
        $jenisRaw = strtolower(trim((string) (
            $_SESSION['role_pemilih'] ?? $authArr['role'] ?? $_SESSION['role'] ?? ''
        )));
        $idGuru = (int) ($_SESSION['idguru'] ?? $_SESSION['id_guru'] ?? $authArr['idguru'] ?? $authArr['id_guru'] ?? 0);
        $idSiswa = (int) ($_SESSION['idsiswa'] ?? $_SESSION['id_siswa'] ?? $authArr['idsiswa'] ?? $authArr['id_siswa'] ?? 0);
        $idUmum = (int) ($_SESSION['idpemilih'] ?? $authArr['idpemilih'] ?? $authArr['id'] ?? $_SESSION['id'] ?? 0);

        if (!in_array($jenisRaw, ['siswa', 'guru'], true)) {
            $jenisRaw = $idGuru > 0 ? 'guru' : ($idSiswa > 0 ? 'siswa' : '');
        }

        $idPemilih = match ($jenisRaw) {
            'guru'  => $idGuru > 0 ? $idGuru : $idUmum,
            'siswa' => $idSiswa > 0 ? $idSiswa : $idUmum,
            default => 0,
        };

        return ['jenis' => $jenisRaw, 'id' => $idPemilih];
    }

    public function pemilih(): void
    {
        $identitas = $this->resolveIdentitasPemilih();
        $jenisPemilih = $identitas['jenis'];
        $idPemilih = $identitas['id'];

        if (empty($_SESSION['login']) || !in_array($jenisPemilih, ['siswa', 'guru'], true) || $idPemilih <= 0) {
            header('Location: index.php?halaman=loginpemilih');
            exit;
        }

        $pemilih = $jenisPemilih === 'siswa'
            ? $this->siswaModel->getById($idPemilih)
            : $this->guruModel->getById($idPemilih);

        if (!$pemilih) {
            header('Location: index.php?halaman=logout');
            exit;
        }

        $flashSuccess = '';
        $flashError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_vote_dashboard'])) {
            $sudah = strtolower(trim((string) ($pemilih['statuspemilih'] ?? 'belum'))) === 'sudah';
            if ($sudah) {
                $flashError = 'Anda sudah menggunakan hak pilih.';
            } else {
                $ids = [];
                if (!empty($_POST['idkandidat'])) {
                    $ids[] = (int) $_POST['idkandidat'];
                }
                if (!empty($_POST['pilihan_kategori']) && is_array($_POST['pilihan_kategori'])) {
                    foreach ($_POST['pilihan_kategori'] as $kId) {
                        if ((int) $kId > 0) {
                            $ids[] = (int) $kId;
                        }
                    }
                }
                $ids = array_values(array_unique(array_filter($ids, static fn(int $v): bool => $v > 0)));

                if (empty($ids)) {
                    $flashError = 'Silakan pilih kandidat terlebih dahulu sebelum mengirim suara.';
                } else {
                    $resVote = $this->simpanSuaraPemilih($jenisPemilih, $idPemilih, $ids);
                    if ($resVote['ok']) {
                        $flashSuccess = 'Suara Anda berhasil tercatat. Terima kasih telah berpartisipasi!';
                        $pemilih = $jenisPemilih === 'siswa'
                            ? $this->siswaModel->getById($idPemilih)
                            : $this->guruModel->getById($idPemilih);
                        $_SESSION['statuspemilih'] = 'Sudah';
                    } else {
                        $flashError = $resVote['message'];
                    }
                }
            }
        }

        $sqlKandidat = "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama, k.visi, k.misi, k.foto,
                               COALESCE(kat.namakategori, 'Kandidat OSIS') AS namakategori
                        FROM `kandidat` k
                        LEFT JOIN `kategori` kat ON k.idkategori = kat.idkategori
                        ORDER BY k.idkategori ASC, k.nomorurut ASC, k.idkandidat ASC";
        $resKandidat = $this->koneksi->query($sqlKandidat);
        $kandidat = $resKandidat ? $resKandidat->fetch_all(MYSQLI_ASSOC) : $this->kandidatModel->getAll();

        $detailId = isset($_GET['detail']) ? (int) $_GET['detail'] : 0;
        $detailKandidat = null;
        foreach ($kandidat as $rowK) {
            if ((int) ($rowK['idkandidat'] ?? 0) === $detailId) {
                $detailKandidat = $rowK;
                break;
            }
        }

        $namaPemilih = $jenisPemilih === 'siswa'
            ? ($pemilih['namasiswa'] ?? ($_SESSION['username'] ?? 'Siswa'))
            : ($pemilih['namaguru'] ?? ($_SESSION['username'] ?? 'Guru'));

        $this->render('dashboardpemilih', [
            'pemilih'        => $pemilih,
            'jenisPemilih'   => $jenisPemilih,
            'namaPemilih'    => $namaPemilih,
            'statusPemilih'  => $pemilih['statuspemilih'] ?? 'belum',
            'kandidat'       => $kandidat,
            'detailKandidat' => $detailKandidat,
            'flashSuccess'   => $flashSuccess,
            'flashError'     => $flashError,
        ]);
    }

    public function dashboardPemilih(): void
    {
        $this->pemilih();
    }

    /**
     * @param array<int, int> $kandidatIds
     * @return array{ok: bool, message: string}
     */
    private function simpanSuaraPemilih(string $jenisPemilih, int $idPemilih, array $kandidatIds): array
    {
        $placeholders = implode(',', array_fill(0, count($kandidatIds), '?'));
        $types = str_repeat('i', count($kandidatIds));
        $stmtCheck = $this->koneksi->prepare("SELECT idkandidat FROM `kandidat` WHERE idkandidat IN ({$placeholders})");
        if (!$stmtCheck) {
            return ['ok' => false, 'message' => 'Gagal memvalidasi kandidat.'];
        }
        $stmtCheck->bind_param($types, ...$kandidatIds);
        $stmtCheck->execute();
        $validRows = $stmtCheck->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmtCheck->close();

        if (count($validRows) !== count($kandidatIds)) {
            return ['ok' => false, 'message' => 'Salah satu kandidat tidak ditemukan.'];
        }

        $this->koneksi->begin_transaction();
        try {
            $tanggal = date('Y-m-d H:i:s');
            $idSiswa = $jenisPemilih === 'siswa' ? $idPemilih : null;
            $idGuru = $jenisPemilih === 'guru' ? $idPemilih : null;

            $stmtP = $this->koneksi->prepare(
                "INSERT INTO `pemilihan` (iduser, idsiswa, idguru, idkandidat, tanggalpemilihan) VALUES (NULL, ?, ?, NULL, ?)"
            );
            if (!$stmtP) {
                throw new \RuntimeException($this->koneksi->error);
            }
            $stmtP->bind_param('iis', $idSiswa, $idGuru, $tanggal);
            $stmtP->execute();
            $idPemilihanBaru = (int) $this->koneksi->insert_id;
            $stmtP->close();

            foreach ($kandidatIds as $idKand) {
                if (!$this->detailModel->create($idPemilihanBaru, $idKand)) {
                    throw new \RuntimeException('Gagal menyimpan detail suara kandidat.');
                }
            }

            $okStatus = $jenisPemilih === 'siswa'
                ? $this->siswaModel->updateStatus($idPemilih, 'Sudah')
                : $this->guruModel->updateStatus($idPemilih, 'Sudah');

            if (!$okStatus) {
                throw new \RuntimeException('Gagal memperbarui status pemilih.');
            }

            $this->koneksi->commit();
            return ['ok' => true, 'message' => 'Berhasil'];
        } catch (Throwable $e) {
            $this->koneksi->rollback();
            return ['ok' => false, 'message' => 'Terjadi kesalahan saat menyimpan suara: ' . $e->getMessage()];
        }
    }
}
