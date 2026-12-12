<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Guru;
use App\Models\Kandidat;
use App\Models\Pemilihan;
use App\Models\Siswa;
use mysqli;
use RuntimeException;
use Throwable;

class PemilihanController
{
    private mysqli $koneksi;
    private Pemilihan $pemilihanModel;
    private Kandidat $kandidatModel;
    private Siswa $siswaModel;
    private Guru $guruModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->pemilihanModel = new Pemilihan($koneksi);
        $this->kandidatModel = new Kandidat($koneksi);
        $this->siswaModel = new Siswa($koneksi);
        $this->guruModel = new Guru($koneksi);
    }

    private function cekPetugas(): void
    {
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'petugas'], true)) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/Errors/403.php';
            exit;
        }
    }

    public function index(): void
    {
        $this->cekPetugas();

        $pemilihan = $this->pemilihanModel->getAll();
        $grouped = $this->pemilihanModel->getAllGrouped();
        $pemilihanSiswa = $grouped['siswa'];
        $pemilihanGuru = $grouped['guru'];

        $path = dirname(__DIR__, 2) . '/views/Pemilihan/index.php';
        extract(compact('pemilihan', 'pemilihanSiswa', 'pemilihanGuru'));
        require $path;
    }

    public function tampil(): void
    {
        $this->index();
    }

    public function vote(): void
    {
        $this->simpanSuara();
    }

    public function simpanSuara(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if (empty($_SESSION['login']) || !in_array($_SESSION['role_pemilih'] ?? '', ['siswa', 'guru'], true)) {
            header('Location: index.php?halaman=loginpemilih');
            exit;
        }

        $jenis = $_SESSION['role_pemilih'];
        $idPemilih = (int) ($_SESSION['idpemilih'] ?? 0);
        $idKetua = (int) ($_POST['idkandidat_ketua'] ?? 0);
        $idWakil = (int) ($_POST['idkandidat_wakil'] ?? 0);

        if ($idPemilih <= 0 || $idKetua <= 0 || $idWakil <= 0 || $idKetua === $idWakil) {
            $_SESSION['_flash']['error'] = 'Silakan pilih kandidat ketua dan wakil dengan benar.';
            header('Location: index.php?halaman=dashboardpemilih');
            exit;
        }

        $ketua = $this->kandidatModel->getById($idKetua);
        $wakil = $this->kandidatModel->getById($idWakil);
        if (!$ketua || !$wakil) {
            $_SESSION['_flash']['error'] = 'Kandidat yang dipilih tidak ditemukan.';
            header('Location: index.php?halaman=dashboardpemilih');
            exit;
        }

        if ((int) $ketua['idkategori'] === (int) $wakil['idkategori']) {
            $_SESSION['_flash']['error'] = 'Ketua dan wakil harus berasal dari kategori berbeda.';
            header('Location: index.php?halaman=dashboardpemilih');
            exit;
        }

        $idSiswa = $jenis === 'siswa' ? $idPemilih : null;
        $idGuru = $jenis === 'guru' ? $idPemilih : null;

        try {
            $this->koneksi->begin_transaction();

            $sqlLock = $jenis === 'siswa'
                ? "SELECT statuspemilih FROM siswa WHERE idsiswa = ? FOR UPDATE"
                : "SELECT statuspemilih FROM guru WHERE idguru = ? FOR UPDATE";
            $stmt = $this->koneksi->prepare($sqlLock);
            if (!$stmt) {
                throw new RuntimeException($this->koneksi->error);
            }
            $stmt->bind_param('i', $idPemilih);
            $stmt->execute();
            $pemilih = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$pemilih) {
                throw new RuntimeException('Data pemilih tidak ditemukan.');
            }
            if (strtolower((string) ($pemilih['statuspemilih'] ?? '')) === 'sudah') {
                throw new RuntimeException('Anda sudah menggunakan hak pilih.');
            }

            $sqlHist = $jenis === 'siswa'
                ? "SELECT idpemilihan FROM pemilihan WHERE idsiswa = ? LIMIT 1"
                : "SELECT idpemilihan FROM pemilihan WHERE idguru = ? LIMIT 1";
            $stmt = $this->koneksi->prepare($sqlHist);
            if (!$stmt) {
                throw new RuntimeException($this->koneksi->error);
            }
            $stmt->bind_param('i', $idPemilih);
            $stmt->execute();
            $pernah = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($pernah) {
                throw new RuntimeException('Riwayat pemilihan sudah ditemukan.');
            }

            $stmt = $this->koneksi->prepare(
                "INSERT INTO pemilihan (iduser, idsiswa, idguru, idkandidat, tanggalpemilihan) VALUES (NULL, ?, ?, NULL, NOW())"
            );
            if (!$stmt) {
                throw new RuntimeException($this->koneksi->error);
            }
            $stmt->bind_param('ii', $idSiswa, $idGuru);
            $stmt->execute();
            $idPemilihan = (int) $this->koneksi->insert_id;
            $stmt->close();

            $stmt = $this->koneksi->prepare("INSERT INTO detailpemilihan (idpemilihan, idkandidat) VALUES (?, ?)");
            if (!$stmt) {
                throw new RuntimeException($this->koneksi->error);
            }
            $stmt->bind_param('ii', $idPemilihan, $idKetua);
            $stmt->execute();
            $stmt->bind_param('ii', $idPemilihan, $idWakil);
            $stmt->execute();
            $stmt->close();

            $this->koneksi->commit();

            $okStatus = $jenis === 'siswa'
                ? $this->siswaModel->updateStatus($idPemilih, 'Sudah')
                : $this->guruModel->updateStatus($idPemilih, 'Sudah');

            if (!$okStatus) {
                throw new RuntimeException('Gagal memperbarui status pemilih.');
            }

            $_SESSION['statuspemilih'] = 'Sudah';
            $_SESSION['_flash']['success'] = 'Pemilihan berhasil disimpan. Terima kasih telah menggunakan hak pilih Anda.';
            header('Location: index.php?halaman=dashboardpemilih');
            exit;
        } catch (Throwable $e) {
            try {
                $this->koneksi->rollback();
            } catch (Throwable) {
            }
            error_log($e->getMessage());
            $_SESSION['_flash']['error'] = $e instanceof RuntimeException
                ? $e->getMessage()
                : 'Pemilihan gagal disimpan. Silakan coba kembali.';
            header('Location: index.php?halaman=dashboardpemilih');
            exit;
        }
    }

    public function show(int $id): void
    {
        $this->cekPetugas();
        $pemilihan = $this->pemilihanModel->getById($id);
        if (!$pemilihan) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }
        $path = dirname(__DIR__, 2) . '/views/Pemilihan/show.php';
        extract(compact('pemilihan'));
        require $path;
    }

    public function edit(int $id): void
    {
        $this->cekPetugas();
        $pemilihan = $this->pemilihanModel->getById($id);
        if (!$pemilihan) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }
        $path = dirname(__DIR__, 2) . '/views/Pemilihan/edit.php';
        extract(compact('pemilihan'));
        require $path;
    }

    public function update(int $id): void
    {
        $this->cekPetugas();
        $_SESSION['_flash']['error'] = 'Riwayat pemilihan tidak boleh diubah melalui halaman edit.';
        header('Location: index.php?halaman=pemilihan');
        exit;
    }

    public function delete(int $id): void
    {
        $this->cekPetugas();
        $_SESSION['_flash']['error'] = 'Riwayat pemilihan tidak boleh dihapus karena merupakan catatan suara.';
        header('Location: index.php?halaman=pemilihan');
        exit;
    }
}
