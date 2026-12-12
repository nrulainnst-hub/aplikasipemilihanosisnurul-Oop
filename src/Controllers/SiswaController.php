<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Siswa;
use mysqli;

class SiswaController
{
    private mysqli $koneksi;
    private Siswa $siswaModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->siswaModel = new Siswa($koneksi);
    }

    private function cekAkses(): void
    {
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'petugas'], true)) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/Errors/403.php';
            exit;
        }
    }

    private function render(string $file, array $data = []): void
    {
        $path = dirname(__DIR__, 2) . '/views/Siswa/' . $file . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException('View siswa tidak ditemukan.');
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    public function index(): void
    {
        $this->cekAkses();

        $siswa = $this->siswaModel->getAll();

        $this->render('index', compact('siswa'));
    }

    public function tampil(): void
    {
        $this->index();
    }

    public function create(): void
    {
        $this->cekAkses();
        $this->render('create');
    }

    public function store(): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $nama = trim($_POST['namasiswa'] ?? '');
        $nisn = trim($_POST['nisn'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');

        if ($nama === '' || $nisn === '' || $kelas === '') {
            $_SESSION['_flash']['error'] = 'Semua data wajib diisi.';
            header('Location: index.php?halaman=createsiswa');
            exit;
        }

        if (!preg_match('/^[0-9]{10}$/', $nisn)) {
            $_SESSION['_flash']['error'] = 'NISN harus 10 angka.';
            header('Location: index.php?halaman=createsiswa');
            exit;
        }

        if ($this->siswaModel->nisnExists($nisn)) {
            $_SESSION['_flash']['error'] = 'NISN sudah terdaftar.';
            header('Location: index.php?halaman=createsiswa');
            exit;
        }

        $berhasil = $this->siswaModel->create(
            $nama,
            $nisn,
            $kelas,
            'belum'
        );

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'Data siswa berhasil ditambahkan.' : 'Gagal menambahkan siswa.';

        header('Location: index.php?halaman=siswa');
        exit;
    }

    public function edit(int $id): void
    {
        $this->cekAkses();

        $siswa = $this->siswaModel->getById($id);

        if (!$siswa) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('edit', compact('siswa'));
    }

    public function update(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $nama = trim($_POST['namasiswa'] ?? '');
        $nisn = trim($_POST['nisn'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        $status = $_POST['statuspemilih'] ?? 'belum';

        if ($nama === '' || $nisn === '' || $kelas === '') {
            $_SESSION['_flash']['error'] = 'Data wajib diisi.';
            header('Location: index.php?halaman=editsiswa&id=' . $id);
            exit;
        }

        if (!preg_match('/^[0-9]{10}$/', $nisn)) {
            $_SESSION['_flash']['error'] = 'NISN harus 10 angka.';
            header('Location: index.php?halaman=editsiswa&id=' . $id);
            exit;
        }

        if ($this->siswaModel->nisnExists($nisn, $id)) {
            $_SESSION['_flash']['error'] = 'NISN sudah digunakan.';
            header('Location: index.php?halaman=editsiswa&id=' . $id);
            exit;
        }

        if (!in_array($status, ['Sudah', 'belum'], true)) {
            $status = 'belum';
        }

        $berhasil = $this->siswaModel->update(
            $id,
            $nama,
            $nisn,
            $kelas,
            $status
        );

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'Data siswa berhasil diperbarui.' : 'Gagal memperbarui siswa.';

        header('Location: index.php?halaman=siswa');
        exit;
    }

    public function show(int $id): void
    {
        $this->cekAkses();

        $siswa = $this->siswaModel->getById($id);

        if (!$siswa) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('show', compact('siswa'));
    }

    public function delete(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $stmt = $this->koneksi->prepare(
            "SELECT COUNT(*) AS total FROM pemilihan WHERE idsiswa = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        if ($total > 0) {
            $_SESSION['_flash']['error'] =
                'Siswa memiliki riwayat pemilihan dan tidak dapat dihapus.';
        } else {
            $berhasil = $this->siswaModel->delete($id);

            $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
                $berhasil ? 'Data siswa berhasil dihapus.' : 'Gagal menghapus siswa.';
        }

        header('Location: index.php?halaman=siswa');
        exit;
    }
}
