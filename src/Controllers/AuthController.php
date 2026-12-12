<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use mysqli;

class AuthController
{
    private mysqli $koneksi;
    private User $userModel;
    private Siswa $siswaModel;
    private Guru $guruModel;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;

        $this->userModel = new User($koneksi);
        $this->siswaModel = new Siswa($koneksi);
        $this->guruModel = new Guru($koneksi);
    }

    private function render(string $file, array $data = []): void
    {
        $path = dirname(__DIR__, 2) . '/views/Auth/' . $file . '.php';

        if (!is_file($path)) {
            throw new \RuntimeException('Halaman autentikasi tidak ditemukan.');
        }

        extract($data, EXTR_SKIP);
        require $path;
    }

    private function setPemilihSession(
        array $pemilih,
        string $jenis
    ): void {
        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['role_pemilih'] = $jenis;
        $_SESSION['idpemilih'] = $jenis === 'siswa'
            ? (int) $pemilih['idsiswa']
            : (int) $pemilih['idguru'];

        $_SESSION['namapemilih'] = $jenis === 'siswa'
            ? $pemilih['namasiswa']
            : $pemilih['namaguru'];

        $_SESSION['statuspemilih'] = $pemilih['statuspemilih'] ?? 'belum';

        $_SESSION['waktu_login'] = time();
    }

    public function index(): void
    {
        $this->loginUser();
    }

    public function login(): void
    {
        $this->loginUser();
    }

    public function loginUser(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('loginuser');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->render('loginuser', [
                'error' => 'Username dan password wajib diisi.'
            ]);
            return;
        }

        $user = $this->userModel->verifyLogin(
            $username,
            $password
        );

        if (!$user) {
            $this->render('loginuser', [
                'error' => 'Username atau password tidak sesuai.'
            ]);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['iduser'] = (int) $user['iduser'];
        $_SESSION['namauser'] = $user['namauser'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['waktu_login'] = time();

        header('Location: index.php?halaman=dashboard' .
            ($user['role'] === 'petugas' ? 'petugas' : 'admin'));
        exit;
    }

    public function loginSiswa(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('loginpemilih/loginsiswa');
            return;
        }

        $nisn = trim($_POST['nisn'] ?? '');

        if ($nisn === '') {
            $this->render('loginpemilih/loginsiswa', [
                'error' => 'NISN wajib diisi.'
            ]);
            return;
        }

        $siswa = $this->siswaModel->getByNisn($nisn);

        if (!$siswa) {
            $this->render('loginpemilih/loginsiswa', [
                'error' => 'Data siswa tidak ditemukan. Silakan registrasi terlebih dahulu.'
            ]);
            return;
        }

        $this->setPemilihSession($siswa, 'siswa');

        header('Location: index.php?halaman=dashboardpemilih');
        exit;
    }

    public function loginGuru(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('loginpemilih/loginguru');
            return;
        }

        $nip = trim($_POST['nip'] ?? '');

        if ($nip === '') {
            $this->render('loginpemilih/loginguru', [
                'error' => 'NIP wajib diisi.'
            ]);
            return;
        }

        $guru = $this->guruModel->getByNip($nip);

        if (!$guru) {
            $this->render('loginpemilih/loginguru', [
                'error' => 'Data guru tidak ditemukan. Silakan registrasi terlebih dahulu.'
            ]);
            return;
        }

        $this->setPemilihSession($guru, 'guru');

        header('Location: index.php?halaman=dashboardpemilih');
        exit;
    }

    public function registerSiswa(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('registersiswa');
            return;
        }

        $nama = trim($_POST['namasiswa'] ?? '');
        $nisn = trim($_POST['nisn'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');

        if ($nama === '' || $nisn === '' || $kelas === '') {
            $this->render('registersiswa', [
                'error' => 'Semua identitas wajib diisi.'
            ]);
            return;
        }

        if (!preg_match('/^[0-9]{10}$/', $nisn)) {
            $this->render('registersiswa', [
                'error' => 'NISN harus terdiri dari 10 angka.'
            ]);
            return;
        }

        if ($this->siswaModel->nisnExists($nisn)) {
            $this->render('registersiswa', [
                'error' => 'NISN sudah terdaftar. Silakan langsung login.'
            ]);
            return;
        }

        try {
            $berhasil = $this->siswaModel->create(
                $nama,
                $nisn,
                $kelas,
                'belum'
            );

            if (!$berhasil) {
                throw new \RuntimeException('Registrasi siswa gagal.');
            }

            $this->render('registersiswa', [
                'success' => 'Registrasi berhasil. Silakan login menggunakan NISN.'
            ]);
        } catch (\Throwable $e) {
            error_log($e->getMessage());

            $this->render('registersiswa', [
                'error' => 'Registrasi gagal. Periksa kembali data yang dimasukkan.'
            ]);
        }
    }

    public function registerGuru(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('registerguru');
            return;
        }

        $nama = trim($_POST['namaguru'] ?? '');
        $nip = trim($_POST['nip'] ?? '');

        if ($nama === '' || $nip === '') {
            $this->render('registerguru', [
                'error' => 'Nama dan NIP wajib diisi.'
            ]);
            return;
        }

        if ($this->guruModel->nipExists($nip)) {
            $this->render('registerguru', [
                'error' => 'NIP sudah terdaftar. Silakan langsung login.'
            ]);
            return;
        }

        try {
            $berhasil = $this->guruModel->create(
                $nama,
                $nip,
                'belum'
            );

            if (!$berhasil) {
                throw new \RuntimeException('Registrasi guru gagal.');
            }

            $this->render('registerguru', [
                'success' => 'Registrasi berhasil. Silakan login menggunakan NIP.'
            ]);
        } catch (\Throwable $e) {
            error_log($e->getMessage());

            $this->render('registerguru', [
                'error' => 'Registrasi gagal. Periksa kembali data yang dimasukkan.'
            ]);
        }
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
            session_destroy();
        }

        header('Location: index.php?halaman=beranda');
        exit;
    }
}
