<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DetailPemilihan;
use App\Models\Kategori;
use mysqli;

class HasilPemilihanController
{
    private mysqli $koneksi;
    private DetailPemilihan $detailModel;
    private Kategori $kategoriModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->detailModel = new DetailPemilihan($koneksi);
        $this->kategoriModel = new Kategori($koneksi);
    }

    private function cekAkses(): void
    {
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'petugas'], true)) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/Errors/403.php';
            exit;
        }
    }

    public function index(): void
    {
        $this->cekAkses();

        $kategori = $this->kategoriModel->getAll();
        $semuaSuara = $this->detailModel->getHasilSuara();
        $hasil = [];

        foreach ($kategori as $itemKategori) {
            $idKategori = (int) $itemKategori['idkategori'];
            $daftarKandidat = array_values(array_filter(
                $semuaSuara,
                static fn(array $suara): bool => (int) ($suara['idkategori'] ?? 0) === $idKategori
            ));

            usort(
                $daftarKandidat,
                static fn(array $a, array $b): int => (int) ($b['total_suara'] ?? 0) <=> (int) ($a['total_suara'] ?? 0)
            );

            $totalSuaraKategori = array_sum(array_map(
                static fn(array $item): int => (int) ($item['total_suara'] ?? 0),
                $daftarKandidat
            ));

            $hasil[] = [
                'kategori'    => $itemKategori['namakategori'],
                'idkategori'  => $idKategori,
                'total_suara' => $totalSuaraKategori,
                'kandidat'    => $daftarKandidat,
            ];
        }

        $totalSuara = $this->detailModel->getTotalSuara();
        $path = dirname(__DIR__, 2) . '/views/HasilPemilihan/index.php';

        if (!is_file($path)) {
            throw new \RuntimeException('Halaman hasil pemilihan tidak ditemukan.');
        }

        extract(compact('hasil', 'totalSuara', 'kategori', 'semuaSuara'), EXTR_SKIP);
        require $path;
    }

    public function tampil(): void
    {
        $this->index();
    }

    public function hasilPemilihan(): void
    {
        $this->index();
    }

    public function rekap(): void
    {
        $this->index();
    }
}
