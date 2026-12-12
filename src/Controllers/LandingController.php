<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Kandidat;
use App\Models\Kategori;
use mysqli;

class LandingController
{
    private mysqli $koneksi;
    private Kandidat $kandidatModel;
    private Kategori $kategoriModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->kandidatModel = new Kandidat($koneksi);
        $this->kategoriModel = new Kategori($koneksi);
    }

    private function render(string $file, array $data = []): void
    {
        $path = dirname(__DIR__, 2) . '/views/Landing/' . $file . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException('View tidak ditemukan: ' . $file);
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    public function index(): void
    {
        $kandidat = $this->kandidatModel->getAll();
        $kategori = $this->kategoriModel->getAll();

        $this->render('home', compact('kandidat', 'kategori'));
    }

    public function home(): void
    {
        $this->index();
    }

    public function beranda(): void
    {
        $this->index();
    }

    public function kandidat(): void
    {
        $kandidat = $this->kandidatModel->getAll();

        $this->render('kandidat', compact('kandidat'));
    }

    public function detailKandidat(int $id): void
    {
        $kandidat = $this->kandidatModel->getById($id);

        if (!$kandidat) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('detailkandidat', compact('kandidat'));
    }

    public function kategori(): void
    {
        $kategori = $this->kategoriModel->getAll();

        $this->render('kategori', compact('kategori'));
    }

    public function detailKategori(int $id): void
    {
        $kategori = $this->kategoriModel->getById($id);

        if (!$kategori) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $kandidat = $this->kandidatModel->getByKategori($id);

        $this->render(
            'detailkategori',
            compact('kategori', 'kandidat')
        );
    }

    public function tentang(): void
    {
        $this->render('tentang');
    }

    public function kontak(): void
    {
        $this->render('kontak');
    }
}
