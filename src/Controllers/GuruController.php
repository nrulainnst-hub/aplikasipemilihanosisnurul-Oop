<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Guru;
use mysqli;

class GuruController
{
    private mysqli $koneksi;
    private Guru $guruModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->guruModel = new Guru($koneksi);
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
        $path = dirname(__DIR__, 2) . '/views/Guru/' . $file . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException('View guru tidak ditemukan.');
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    public function index(): void
    {
        $this->cekAkses();

        $guru = $this->guruModel->getAll();

        $this->render('index', compact('guru'));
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

        $nama = trim($_POST['namaguru'] ?? '');
        $nip = trim($_POST['nip'] ?? '');

        if ($nama === '' || $nip === '') {
            $_SESSION['_flash']['error'] = 'Nama dan NIP wajib diisi.';
            header('Location: index.php?halaman=createguru');
            exit;
        }

        if ($this->guruModel->nipExists($nip)) {
            $_SESSION['_flash']['error'] = 'NIP sudah terdaftar.';
            header('Location: index.php?halaman=createguru');
            exit;
        }

        $berhasil = $this->guruModel->create(
            $nama,
            $nip,
            'belum'
        );

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'Data guru berhasil ditambahkan.' : 'Gagal menambahkan guru.';

        header('Location: index.php?halaman=guru');
        exit;
    }

    public function edit(int $id): void
    {
        $this->cekAkses();

        $guru = $this->guruModel->getById($id);

        if (!$guru) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('edit', compact('guru'));
    }

    public function update(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $nama = trim($_POST['namaguru'] ?? '');
        $nip = trim($_POST['nip'] ?? '');
        $status = $_POST['statuspemilih'] ?? 'belum';

        if ($nama === '' || $nip === '') {
            $_SESSION['_flash']['error'] = 'Nama dan NIP wajib diisi.';
            header('Location: index.php?halaman=editguru&id=' . $id);
            exit;
        }

        if ($this->guruModel->nipExists($nip, $id)) {
            $_SESSION['_flash']['error'] = 'NIP sudah digunakan.';
            header('Location: index.php?halaman=editguru&id=' . $id);
            exit;
        }

        if (!in_array($status, ['Sudah', 'belum'], true)) {
            $status = 'belum';
        }

        $berhasil = $this->guruModel->update(
            $id,
            $nama,
            $nip,
            $status
        );

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'Data guru berhasil diperbarui.' : 'Gagal memperbarui guru.';

        header('Location: index.php?halaman=guru');
        exit;
    }

    public function show(int $id): void
    {
        $this->cekAkses();

        $guru = $this->guruModel->getById($id);

        if (!$guru) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('show', compact('guru'));
    }

    public function delete(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $stmt = $this->koneksi->prepare(
            "SELECT COUNT(*) AS total FROM pemilihan WHERE idguru = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        if ($total > 0) {
            $_SESSION['_flash']['error'] =
                'Guru memiliki riwayat pemilihan dan tidak dapat dihapus.';
        } else {
            $berhasil = $this->guruModel->delete($id);

            $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
                $berhasil ? 'Data guru berhasil dihapus.' : 'Gagal menghapus guru.';
        }

        header('Location: index.php?halaman=guru');
        exit;
    }
}
