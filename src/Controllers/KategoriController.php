<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Kategori;
use mysqli;

class KategoriController
{
    private mysqli $koneksi;
    private Kategori $kategoriModel;

    public function __construct(mysqli $koneksi)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->koneksi = $koneksi;
        $this->kategoriModel = new Kategori($koneksi);
    }

    private function cekAkses(): void
    {
        $role = strtolower(trim((string) ($_SESSION['role'] ?? '')));
        if (!in_array($role, ['admin', 'petugas'], true)) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/Errors/403.php';
            exit;
        }
    }

    private function render(string $file, array $data = []): void
    {
        $baseDir = dirname(__DIR__, 2) . '/views/';
        $candidates = [
            $baseDir . 'kategori/' . $file . '.php',
            $baseDir . 'Kategori/' . $file . '.php',
            $baseDir . 'landing/' . $file . '.php',
        ];

        $path = null;
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $path = $candidate;
                break;
            }
        }

        if ($path === null) {
            throw new \RuntimeException('View kategori tidak ditemukan: ' . $file . '.php');
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    /**
     * Jika dibuka dari area publik/landing (bukan admin/petugas), tampilkan daftar kategori publik.
     * Jika sudah login sebagai admin/petugas, tampilkan halaman kelola kategori.
     */
    public function index(): void
    {
        $role = strtolower(trim((string) ($_SESSION['role'] ?? '')));
        $isStaff = in_array($role, ['admin', 'petugas'], true);

        if ($isStaff) {
            $kategoris = $this->kategoriModel->getAll();
            $kategori  = $kategoris;
            $this->render('index', compact('kategoris', 'kategori'));
            return;
        }

        $kategori  = $this->kategoriModel->getAllWithCount();
        $kategoris = $kategori;

        if (is_file(dirname(__DIR__, 2) . '/views/landing/kategori.php')) {
            extract(compact('kategori', 'kategoris'), EXTR_SKIP);
            require dirname(__DIR__, 2) . '/views/landing/kategori.php';
            return;
        }

        $this->render('index', compact('kategoris', 'kategori'));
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

        $nama = trim((string) ($_POST['namakategori'] ?? ''));

        if ($nama === '') {
            $_SESSION['_flash']['error'] = 'Nama kategori wajib diisi.';
            header('Location: index.php?halaman=createkategori');
            exit;
        }

        $berhasil = $this->kategoriModel->create($nama);

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'Kategori berhasil ditambahkan.' : 'Gagal menambahkan kategori.';

        header('Location: index.php?halaman=kategori');
        exit;
    }

    public function edit(int $id): void
    {
        $this->cekAkses();

        $kategori = $this->kategoriModel->getById($id);

        if (!$kategori) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('edit', compact('kategori'));
    }

    public function update(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $nama = trim((string) ($_POST['namakategori'] ?? ''));

        if ($nama === '') {
            $_SESSION['_flash']['error'] = 'Nama kategori wajib diisi.';
            header('Location: index.php?halaman=editkategori&id=' . $id);
            exit;
        }

        $berhasil = $this->kategoriModel->update($id, $nama);

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'Kategori berhasil diperbarui.' : 'Gagal memperbarui kategori.';

        header('Location: index.php?halaman=kategori');
        exit;
    }

    public function show(int $id): void
    {
        $this->cekAkses();

        $kategori = $this->kategoriModel->getById($id);

        if (!$kategori) {
            http_response_code(404);
            require dirname(__DIR__, 2) * '/views/Errors/404.php';
            return;
        }

        $this->render('show', compact('kategori'));
    }

    public function delete(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $stmt = $this->koneksi->prepare(
            "SELECT COUNT(*) AS total FROM kandidat WHERE idkategori = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        if ($total > 0) {
            $_SESSION['_flash']['error'] =
                'Kategori masih memiliki kandidat dan tidak dapat dihapus.';
        } else {
            $berhasil = $this->kategoriModel->delete($id);

            $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
                $berhasil ? 'Kategori berhasil dihapus.' : 'Gagal menghapus kategori.';
        }

        header('Location: index.php?halaman=kategori');
        exit;
    }
}
