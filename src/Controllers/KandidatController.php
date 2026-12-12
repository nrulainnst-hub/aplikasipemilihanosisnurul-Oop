<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Kandidat;
use App\Models\Kategori;
use mysqli;

class KandidatController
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
        $path = dirname(__DIR__, 2) . '/views/Kandidat/' . $file . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException('View kandidat tidak ditemukan.');
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    private function uploadFoto(): ?string
    {
        if (
            !isset($_FILES['foto']) ||
            $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES['foto'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Upload foto gagal.');
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new \RuntimeException('Ukuran foto maksimal 2 MB.');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))
            ->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Format foto tidak didukung.');
        }

        $folder = dirname(__DIR__, 2) . '/assets/images/kandidat/';

        if (!is_dir($folder) &&
            !mkdir($folder, 0755, true) &&
            !is_dir($folder)
        ) {
            throw new \RuntimeException('Folder foto tidak dapat dibuat.');
        }

        $namaFoto = 'kandidat_' . bin2hex(random_bytes(8)) .
            '.' . $allowed[$mime];

        if (!move_uploaded_file(
            $file['tmp_name'],
            $folder . $namaFoto
        )) {
            throw new \RuntimeException('Foto gagal disimpan.');
        }

        return $namaFoto;
    }

    public function index(): void
    {
        $this->cekAkses();

        $kandidat = $this->kandidatModel->getAll();

        $this->render('index', compact('kandidat'));
    }

    public function tampil(): void
    {
        $this->index();
    }

    public function create(): void
    {
        $this->cekAkses();

        $kategori = $this->kategoriModel->getAll();

        $this->render('create', compact('kategori'));
    }

    public function store(): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $kategori = (int) ($_POST['idkategori'] ?? 0);
        $nomor = (int) ($_POST['nomorurut'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $visi = trim($_POST['visi'] ?? '');
        $misi = trim($_POST['misi'] ?? '');

        if (
            $kategori <= 0 || $nomor <= 0 ||
            $nama === '' || $visi === '' || $misi === ''
        ) {
            $_SESSION['_flash']['error'] = 'Lengkapi seluruh data kandidat.';
            header('Location: index.php?halaman=createkandidat');
            exit;
        }

        if (!$this->kategoriModel->getById($kategori)) {
            $_SESSION['_flash']['error'] = 'Kategori tidak ditemukan.';
            header('Location: index.php?halaman=createkandidat');
            exit;
        }

        $foto = '';

        try {
            $foto = $this->uploadFoto() ?? '';

            $berhasil = $this->kandidatModel->create(
                $kategori,
                $nomor,
                $nama,
                $visi,
                $misi,
                $foto
            );

            if (!$berhasil && $foto !== '') {
                @unlink(
                    dirname(__DIR__, 2) .
                    '/assets/images/kandidat/' . $foto
                );
            }

            $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
                $berhasil ? 'Kandidat berhasil ditambahkan.' : 'Gagal menambahkan kandidat.';
        } catch (\Throwable $e) {
            error_log($e->getMessage());

            $_SESSION['_flash']['error'] = $e->getMessage();
        }

        header('Location: index.php?halaman=kandidatadmin');
        exit;
    }

    public function edit(int $id): void
    {
        $this->cekAkses();

        $kandidat = $this->kandidatModel->getById($id);

        if (!$kandidat) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $kategori = $this->kategoriModel->getAll();

        $this->render('edit', compact('kandidat', 'kategori'));
    }

    public function update(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $lama = $this->kandidatModel->getById($id);

        if (!$lama) {
            http_response_code(404);
            return;
        }

        $kategori = (int) ($_POST['idkategori'] ?? 0);
        $nomor = (int) ($_POST['nomorurut'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $visi = trim($_POST['visi'] ?? '');
        $misi = trim($_POST['misi'] ?? '');

        if (
            $kategori <= 0 || $nomor <= 0 ||
            $nama === '' || $visi === '' || $misi === ''
        ) {
            $_SESSION['_flash']['error'] = 'Lengkapi seluruh data kandidat.';
            header('Location: index.php?halaman=editkandidat&id=' . $id);
            exit;
        }

        $fotoBaru = null;

        try {
            $fotoBaru = $this->uploadFoto();
            $foto = $fotoBaru ?? ($lama['foto'] ?? '');

            $berhasil = $this->kandidatModel->update(
                $id,
                $kategori,
                $nomor,
                $nama,
                $visi,
                $misi,
                $foto
            );

            if (!$berhasil && $fotoBaru !== null) {
                @unlink(
                    dirname(__DIR__, 2) .
                    '/assets/images/kandidat/' . $fotoBaru
                );
            }

            $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
                $berhasil ? 'Data kandidat berhasil diperbarui.' : 'Gagal memperbarui kandidat.';
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            $_SESSION['_flash']['error'] = $e->getMessage();
        }

        header('Location: index.php?halaman=kandidatadmin');
        exit;
    }

    public function show(int $id): void
    {
        $this->cekAkses();

        $kandidat = $this->kandidatModel->getById($id);

        if (!$kandidat) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('show', compact('kandidat'));
    }

    public function delete(int $id): void
    {
        $this->cekAkses();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $stmt = $this->koneksi->prepare(
            "SELECT COUNT(*) AS total
             FROM detailpemilihan
             WHERE idkandidat = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        if ($total > 0) {
            $_SESSION['_flash']['error'] =
                'Kandidat memiliki riwayat suara dan tidak dapat dihapus.';
        } else {
            $berhasil = $this->kandidatModel->delete($id);

            $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
                $berhasil ? 'Kandidat berhasil dihapus.' : 'Gagal menghapus kandidat.';
        }

        header('Location: index.php?halaman=kandidatadmin');
        exit;
    }
}
