<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DetailPemilihan;
use mysqli;

class DetailPemilihanController
{
    private mysqli $koneksi;
    private DetailPemilihan $detailModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->detailModel = new DetailPemilihan($koneksi);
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
        $path = dirname(__DIR__, 2) .
            '/views/DetailPemilihan/' . $file . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException('View detail pemilihan tidak ditemukan.');
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    public function index(): void
    {
        $this->cekAkses();

        $detailpemilihan = $this->detailModel->getAll();

        $this->render('index', compact('detailpemilihan'));
    }

    public function tampil(): void
    {
        $this->index();
    }

    public function show(int $id): void
    {
        $this->cekAkses();

        $detail = $this->detailModel->getById($id);

        if (!$detail) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('show', compact('detail'));
    }

    public function create(): void
    {
        $this->cekAkses();

        $_SESSION['_flash']['error'] =
            'Detail suara hanya boleh dibuat melalui proses pemilihan.';

        header('Location: index.php?halaman=detailpemilihan');
        exit;
    }

    public function edit(int $id): void
    {
        $this->cekAkses();

        $_SESSION['_flash']['error'] =
            'Detail suara tidak boleh diubah secara manual.';

        header('Location: index.php?halaman=detailpemilihan');
        exit;
    }

    public function delete(int $id): void
    {
        $this->cekAkses();

        $_SESSION['_flash']['error'] =
            'Detail suara tidak boleh dihapus karena merupakan riwayat pemilihan.';

        header('Location: index.php?halaman=detailpemilihan');
        exit;
    }
}
