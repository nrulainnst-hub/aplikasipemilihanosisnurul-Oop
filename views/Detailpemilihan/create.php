<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Tambah Data Pemilihan';

if (!isset($_SESSION['data_pemilihan_list']) || !is_array($_SESSION['data_pemilihan_list'])) {
    $_SESSION['data_pemilihan_list'] = [];
}

$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaPemilih  = trim((string) ($_POST['nama_pemilih'] ?? ''));
    $jenisPemilih = trim((string) ($_POST['jenis_pemilih'] ?? 'Siswa'));
    $namaKetua    = trim((string) ($_POST['nama_ketua'] ?? ''));
    $namaWakil    = trim((string) ($_POST['nama_wakil'] ?? ''));
    $tanggalVote  = trim((string) ($_POST['tanggalpemilihan'] ?? ''));

    if ($namaPemilih === '' || $namaKetua === '' || $namaWakil === '') {
        $errorMsg = 'Nama pemilih, calon ketua, dan calon wakil ketua wajib diisi.';
    } else {
        $maxId = 21;
        foreach ($_SESSION['data_pemilihan_list'] as $existing) {
            $currId = (int) ($existing['idpemilihan'] ?? 0);
            if ($currId > $maxId) {
                $maxId = $currId;
            }
        }
        $newId = $maxId + 1;

        if ($tanggalVote === '') {
            $tanggalVote = date('d-m-Y H:i:s');
        }

        $newItem = [
            'idpemilihan'      => $newId,
            'nama_pemilih'     => $namaPemilih,
            'jenis_pemilih'    => ($jenisPemilih === 'Guru') ? 'Guru' : 'Siswa',
            'tanggalpemilihan' => $tanggalVote,
            'kandidat'         => [
                ['kategori' => 'Ketua', 'nama' => $namaKetua],
                ['kategori' => 'Wakil Ketua', 'nama' => $namaWakil],
            ],
        ];

        array_unshift($_SESSION['data_pemilihan_list'], $newItem);
        $_SESSION['_flash']['success'] = 'Data pemilihan #' . $newId . ' (' . $namaPemilih . ') berhasil ditambahkan.';
        header('Location: index.php?halaman=pemilihan');
        exit;
    }
}

$baseDir        = dirname(__DIR__);
$headerPath     = $baseDir . '/component/header.php';
$navbarPath     = $baseDir . '/component/user/navbar.php';
$sidebarPetugas = $baseDir . '/component/user/sidebarpetugas.php';
$sidebarAdmin   = $baseDir . '/component/user/sidebaradmin.php';
$footerPath     = $baseDir . '/component/user/footer.php';
$footerJsPath   = $baseDir . '/component/footerjs.php';

if (is_file($headerPath)) {
    require_once $headerPath;
}
if (is_file($navbarPath)) {
    require_once $navbarPath;
}
if (($_SESSION['role'] ?? '') === 'petugas' && is_file($sidebarPetugas)) {
    require_once $sidebarPetugas;
} elseif (is_file($sidebarAdmin)) {
    require_once $sidebarAdmin;
}
?>

<style>
.create-pemilihan-main,
.create-pemilihan-main * {
    box-sizing: border-box;
}

.create-pemilihan-main {
    --home-navy: #0e2447;
    --home-blue: #2563eb;
    --home-blue-dark: #1d4ed8;
    --home-blue-soft: #e6efff;
    --home-border: #d7e5fb;
    --home-muted: #5b6b84;
    --ui-font: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, 'Roboto', 'Helvetica Neue', Arial, sans-serif;
    margin-left: 240px;
    padding: 20px 24px 32px;
    min-height: calc(100vh - 64px);
    background: linear-gradient(180deg, #f8fbff 0%, #edf4ff 100%);
    font-family: var(--ui-font);
    font-size: 14px;
    color: var(--home-navy);
}

.create-card {
    width: 100%;
    max-width: 820px;
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    padding: 24px 28px;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
}

.create-card h2 {
    margin: 0 0 6px;
    font-size: 22px;
    font-weight: 800;
    color: var(--home-navy);
}

.create-card p.sub {
    margin: 0 0 20px;
    font-size: 14px;
    color: var(--home-muted);
}

.form-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.form-group-item {
    margin-bottom: 16px;
}

.form-group-item label {
    display: block;
    margin-bottom: 6px;
    font-size: 13px;
    font-weight: 700;
    color: var(--home-navy);
}

.form-control-custom {
    width: 100%;
    padding: 10px 13px;
    border: 1px solid var(--home-border);
    border-radius: 10px;
    font-size: 14px;
    color: var(--home-navy);
    background: #ffffff;
}

.form-control-custom:focus {
    outline: none;
    border-color: var(--home-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
}

.alert-err-box {
    padding: 12px 15px;
    border-radius: 10px;
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
    font-weight: 600;
    margin-bottom: 16px;
}

.form-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 8px;
    flex-wrap: wrap;
}

.btn-simpan {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border: 0;
    border-radius: 10px;
    background: var(--home-blue);
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
}

.btn-simpan:hover {
    background: var(--home-blue-dark);
}

.btn-batal {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 10px;
    background: var(--home-blue-soft);
    color: var(--home-navy) !important;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
}

.btn-batal:hover {
    background: #dbeafe;
    text-decoration: none;
}

@media (max-width: 768px) {
    .create-pemilihan-main {
        margin-left: 0;
        padding: 14px;
    }
    .form-grid-2 {
        grid-template-columns: 1fr;
    }
    .create-card {
        padding: 18px;
    }
}
</style>

<main class="create-pemilihan-main">
    <div class="create-card">
        <h2>Tambah Data Pemilihan</h2>
        <p class="sub">Input contoh data suara pemilih dan kandidat pilihan.</p>

        <?php if ($errorMsg !== ''): ?>
            <div class="alert-err-box"><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-grid-2">
                <div class="form-group-item">
                    <label for="nama_pemilih">Nama Pemilih</label>
                    <input type="text" id="nama_pemilih" name="nama_pemilih" class="form-control-custom"
                           placeholder="Contoh: ahmad" required>
                </div>

                <div class="form-group-item">
                    <label for="jenis_pemilih">Role / Jenis Pemilih</label>
                    <select id="jenis_pemilih" name="jenis_pemilih" class="form-control-custom">
                        <option value="Siswa">Siswa</option>
                        <option value="Guru">Guru</option>
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group-item">
                    <label for="nama_ketua">Kandidat Ketua</label>
                    <input type="text" id="nama_ketua" name="nama_ketua" class="form-control-custom"
                           placeholder="Contoh: kayla" required>
                </div>

                <div class="form-group-item">
                    <label for="nama_wakil">Kandidat Wakil Ketua</label>
                    <input type="text" id="nama_wakil" name="nama_wakil" class="form-control-custom"
                           placeholder="Contoh: amanda" required>
                </div>
            </div>

            <div class="form-group-item">
                <label for="tanggalpemilihan">Waktu Vote (WIB)</label>
                <input type="text" id="tanggalpemilihan" name="tanggalpemilihan" class="form-control-custom"
                       value="<?= htmlspecialchars(date('d-m-Y H:i:s'), ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-simpan">
                    <i class="fas fa-save"></i> Simpan Data
                </button>
                <a href="index.php?halaman=pemilihan" class="btn-batal">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</main>

<?php
if (is_file($footerPath)) {
    require_once $footerPath;
}
if (is_file($footerJsPath)) {
    require_once $footerJsPath;
}
?>