<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| E-VOTING OSIS NURUL
| MAIN ROUTER - PHP OOP MVC
|--------------------------------------------------------------------------
*/

$rootDir = __DIR__;

error_reporting(E_ALL);
ini_set(
    'display_errors',
    ($_SERVER['HTTP_HOST'] ?? '') === 'localhost' ? '1' : '0'
);

/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

require_once $rootDir . '/src/helper.php';

/*
|--------------------------------------------------------------------------
| SESSION
|--------------------------------------------------------------------------
*/

require_once $rootDir . '/src/session.php';

$session = new \Session();
$session->start();

/*
|--------------------------------------------------------------------------
| COMPOSER AUTOLOAD
|--------------------------------------------------------------------------
*/

if (!is_file($rootDir . '/vendor/autoload.php')) {
    die('Composer Autoload belum tersedia. Jalankan composer install.');
}

require_once $rootDir . '/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
*/

require_once $rootDir . '/koneksi.php';

if (!isset($koneksi) || !$koneksi instanceof mysqli) {
    die('Koneksi database tidak tersedia.');
}

/*
|--------------------------------------------------------------------------
| ROUTING
|--------------------------------------------------------------------------
*/

$halaman = strtolower(trim(
    (string) ($_GET['halaman'] ?? 'beranda')
));

$rawId = trim((string) ($_GET['id'] ?? '0'));
$id = preg_match('/^\d+$/', $rawId) ? (int) $rawId : 0;

/*
|--------------------------------------------------------------------------
| DAFTAR ROUTE
|--------------------------------------------------------------------------
*/

$routes = [

    // LANDING
    'beranda' => ['LandingController', 'index', false],
    'home' => ['LandingController', 'index', false],
    'kandidat' => ['LandingController', 'kandidat', false],
    'detailkandidat' => ['LandingController', 'detailKandidat', true],
    'kategorilanding' => ['LandingController', 'kategori', false],
    'detailkategori' => ['LandingController', 'detailKategori', true],
    'tentang' => ['LandingController', 'tentang', false],
    'kontak' => ['LandingController', 'kontak', false],

    // AUTH
    'login' => ['AuthController', 'loginUser', false],
    'loginuser' => ['AuthController', 'loginUser', false],
    'loginpemilih' => ['AuthController', 'loginSiswa', false],
    'loginsiswa' => ['AuthController', 'loginSiswa', false],
    'loginguru' => ['AuthController', 'loginGuru', false],
    'registersiswa' => ['AuthController', 'registerSiswa', false],
    'registerguru' => ['AuthController', 'registerGuru', false],

    // DASHBOARD
    'dashboard' => ['DashboardController', 'index', false],
    'dashboardadmin' => ['DashboardController', 'admin', false],
    'dashboardpetugas' => ['DashboardController', 'petugas', false],
    'dashboardpemilih' => ['DashboardController', 'pemilih', false],

    // USER
    'user' => ['UserController', 'index', false],
    'createuser' => ['UserController', 'create', false],
    'simpanuser' => ['UserController', 'store', false],
    'edituser' => ['UserController', 'edit', true],
    'updateuser' => ['UserController', 'update', true],
    'showuser' => ['UserController', 'show', true],
    'hapususer' => ['UserController', 'delete', true],

    // SISWA
    'siswa' => ['SiswaController', 'index', false],
    'createsiswa' => ['SiswaController', 'create', false],
    'simpansiswa' => ['SiswaController', 'store', false],
    'editsiswa' => ['SiswaController', 'edit', true],
    'updatesiswa' => ['SiswaController', 'update', true],
    'showsiswa' => ['SiswaController', 'show', true],
    'hapussiswa' => ['SiswaController', 'delete', true],

    // GURU
    'guru' => ['GuruController', 'index', false],
    'createguru' => ['GuruController', 'create', false],
    'simpanguru' => ['GuruController', 'store', false],
    'editguru' => ['GuruController', 'edit', true],
    'updateguru' => ['GuruController', 'update', true],
    'showguru' => ['GuruController', 'show', true],
    'hapusguru' => ['GuruController', 'delete', true],

    // KANDIDAT
    'kandidatadmin' => ['KandidatController', 'index', false],
    'createkandidat' => ['KandidatController', 'create', false],
    'simpankandidat' => ['KandidatController', 'store', false],
    'editkandidat' => ['KandidatController', 'edit', true],
    'updatekandidat' => ['KandidatController', 'update', true],
    'showkandidat' => ['KandidatController', 'show', true],
    'hapuskandidat' => ['KandidatController', 'delete', true],

    // KATEGORI
    'kategori' => ['KategoriController', 'index', false],
    'kategoriadmin' => ['KategoriController', 'index', false],
    'createkategori' => ['KategoriController', 'create', false],
    'simpankategori' => ['KategoriController', 'store', false],
    'editkategori' => ['KategoriController', 'edit', true],
    'updatekategori' => ['KategoriController', 'update', true],
    'showkategori' => ['KategoriController', 'show', true],
    'hapuskategori' => ['KategoriController', 'delete', true],

    // PEMILIHAN
    'pemilihan' => ['PemilihanController', 'index', false],
    'vote' => ['PemilihanController', 'vote', false],
    'simpan_suara' => ['PemilihanController', 'simpanSuara', false],
    'showpemilihan' => ['PemilihanController', 'show', true],
    'editpemilihan' => ['PemilihanController', 'edit', true],

    // DETAIL PEMILIHAN
    'detailpemilihan' => ['DetailPemilihanController', 'index', false],
    'showdetailpemilihan' => ['DetailPemilihanController', 'show', true],

    // HASIL
    'hasilpemilihan' => ['HasilPemilihanController', 'index', false],
    'hasil_pemilihan' => ['HasilPemilihanController', 'index', false],
    'rekap' => ['HasilPemilihanController', 'rekap', false]
];

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

if (in_array($halaman, ['logout', 'keluar'], true)) {
    $session->destroy();

    header('Location: index.php?halaman=beranda');
    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI ROUTE
|--------------------------------------------------------------------------
*/

if (!isset($routes[$halaman])) {
    http_response_code(404);

    require $rootDir . '/views/Errors/404.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| MENJALANKAN CONTROLLER
|--------------------------------------------------------------------------
*/

[$controllerName, $methodName, $withId] = $routes[$halaman];

$className = 'App\\Controllers\\' . $controllerName;

try {
    if (!class_exists($className)) {
        throw new RuntimeException(
            'Controller tidak ditemukan: ' . $controllerName
        );
    }

    $controller = new $className($koneksi);

    if (!method_exists($controller, $methodName)) {
        throw new RuntimeException(
            'Method tidak ditemukan: ' . $methodName
        );
    }

    if ($withId) {
        if ($id <= 0) {
            http_response_code(400);
            require $rootDir . '/views/Errors/404.php';
            exit;
        }

        $controller->$methodName($id);
    } else {
        $controller->$methodName();
    }

} catch (Throwable $e) {

    error_log(
        $e->getMessage() .
        ' pada ' . $e->getFile() .
        ' baris ' . $e->getLine()
    );

    http_response_code(500);

    require $rootDir . '/views/Errors/500.php';
}