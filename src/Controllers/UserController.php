<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use mysqli;

class UserController
{
    private mysqli $koneksi;
    private User $userModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
        $this->userModel = new User($koneksi);
    }

    private function cekAdmin(): void
    {
        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/Errors/403.php';
            exit;
        }
    }

    private function render(string $file, array $data = []): void
    {
        $path = dirname(__DIR__, 2) . '/views/User/' . $file . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException('View user tidak ditemukan.');
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    public function index(): void
    {
        $this->cekAdmin();

        $users = $this->userModel->getAll();

        $this->render('index', compact('users'));
    }

    public function tampil(): void
    {
        $this->index();
    }

    public function create(): void
    {
        $this->cekAdmin();
        $this->render('create');
    }

    public function store(): void
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?halaman=user');
            exit;
        }

        $nama = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $role = $_POST['role'] ?? '';
        $alamat = trim($_POST['alamat'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $foto = trim($_POST['foto'] ?? '');

        if (
            $nama === '' || $username === '' ||
            $password === '' || $alamat === ''
        ) {
            $_SESSION['_flash']['error'] = 'Lengkapi seluruh data wajib.';
            header('Location: index.php?halaman=createuser');
            exit;
        }

        if (strlen($password) < 8) {
            $_SESSION['_flash']['error'] =
                'Password minimal 8 karakter.';
            header('Location: index.php?halaman=createuser');
            exit;
        }

        if ($this->userModel->usernameExists($username)) {
            $_SESSION['_flash']['error'] =
                'Username sudah digunakan.';
            header('Location: index.php?halaman=createuser');
            exit;
        }

        $berhasil = $this->userModel->create(
            $nama,
            $username,
            $password,
            $role,
            $alamat,
            $nohp,
            $foto
        );

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'User berhasil ditambahkan.' : 'Gagal menambahkan user.';

        header('Location: index.php?halaman=user');
        exit;
    }

    public function edit(int $id): void
    {
        $this->cekAdmin();

        $user = $this->userModel->getById($id);

        if (!$user) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('edit', compact('user'));
    }

    public function update(int $id): void
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?halaman=user');
            exit;
        }

        $nama = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $role = $_POST['role'] ?? '';
        $alamat = trim($_POST['alamat'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $foto = trim($_POST['foto'] ?? '');

        if ($nama === '' || $username === '' || $alamat === '') {
            $_SESSION['_flash']['error'] = 'Data wajib diisi.';
            header('Location: index.php?halaman=edituser&id=' . $id);
            exit;
        }

        if ($this->userModel->usernameExists($username, $id)) {
            $_SESSION['_flash']['error'] = 'Username sudah digunakan.';
            header('Location: index.php?halaman=edituser&id=' . $id);
            exit;
        }

        $berhasil = $this->userModel->update(
            $id,
            $nama,
            $username,
            $role,
            $alamat,
            $nohp,
            $foto
        );

        $password = (string) ($_POST['password'] ?? '');

        if ($berhasil && $password !== '') {
            if (strlen($password) < 8) {
                $_SESSION['_flash']['error'] =
                    'Password baru minimal 8 karakter.';
                header('Location: index.php?halaman=edituser&id=' . $id);
                exit;
            }

            $berhasil = $this->userModel->updatePassword($id, $password);
        }

        $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
            $berhasil ? 'Data user berhasil diperbarui.' : 'Gagal memperbarui user.';

        header('Location: index.php?halaman=user');
        exit;
    }

    public function show(int $id): void
    {
        $this->cekAdmin();

        $user = $this->userModel->getById($id);

        if (!$user) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/Errors/404.php';
            return;
        }

        $this->render('show', compact('user'));
    }

    public function delete(int $id): void
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if ($id === (int) ($_SESSION['iduser'] ?? 0)) {
            $_SESSION['_flash']['error'] =
                'Akun yang sedang digunakan tidak boleh dihapus.';
            header('Location: index.php?halaman=user');
            exit;
        }

        $stmt = $this->koneksi->prepare(
            "SELECT COUNT(*) AS total FROM pemilihan WHERE iduser = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        if ($total > 0) {
            $_SESSION['_flash']['error'] =
                'User memiliki riwayat pemilihan dan tidak dapat dihapus.';
        } else {
            $berhasil = $this->userModel->delete($id);

            $_SESSION['_flash'][$berhasil ? 'success' : 'error'] =
                $berhasil ? 'User berhasil dihapus.' : 'Gagal menghapus user.';
        }

        header('Location: index.php?halaman=user');
        exit;
    }
}
