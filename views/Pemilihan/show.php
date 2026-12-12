<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Detail Pemilihan';
$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
};

$contohMap = [
    21 => [
        'idpemilihan'      => 21,
        'nama_pemilih'     => 'shifa',
        'jenis_pemilih'    => 'Siswa',
        'idsiswa'          => 21,
        'idguru'           => null,
        'tanggalpemilihan' => '10-12-2026 08:09:26',
        'kandidat'         => [
            ['kategori' => 'Ketua', 'nama' => 'kayla'],
            ['kategori' => 'Wakil Ketua', 'nama' => 'amanda'],
        ],
    ],
    20 => [
        'idpemilihan'      => 20,
        'nama_pemilih'     => 'nuri',
        'jenis_pemilih'    => 'Siswa',
        'idsiswa'          => 20,
        'idguru'           => null,
        'tanggalpemilihan' => '09-12-2026 11:46:56',
        'kandidat'         => [
            ['kategori' => 'Ketua', 'nama' => 'habibi'],
            ['kategori' => 'Wakil Ketua', 'nama' => 'juwanda'],
        ],
    ],
    19 => [
        'idpemilihan'      => 19,
        'nama_pemilih'     => 'ahmadiguru',
        'jenis_pemilih'    => 'Guru',
        'idsiswa'          => null,
        'idguru'           => 19,
        'tanggalpemilihan' => '27-10-2026 12:15:00',
        'kandidat'         => [
            ['kategori' => 'Ketua', 'nama' => 'ridho salman'],
            ['kategori' => 'Wakil Ketua', 'nama' => 'azkia'],
        ],
    ],
];

$idParam = isset($_GET['id']) ? (int) $_GET['id'] : 21;
if ($idParam < 1) {
    $idParam = 21;
}

if (!isset($pemilihan) || !is_array($pemilihan) || empty($pemilihan)) {
    $pemilihan = null;
    if (!empty($_SESSION['data_pemilihan_list']) && is_array($_SESSION['data_pemilihan_list'])) {
        foreach ($_SESSION['data_pemilihan_list'] as $row) {
            if ((int) ($row['idpemilihan'] ?? 0) === $idParam) {
                $pemilihan = $row;
                break;
            }
        }
    }
    if ($pemilihan === null) {
        $pemilihan = $contohMap[$idParam] ?? $contohMap[21];
    }
}

$kandidatList = [];
if (!empty($pemilihan['kandidat']) && is_array($pemilihan['kandidat'])) {
    $kandidatList = $pemilihan['kandidat'];
} elseif (isset($contohMap[(int) ($pemilihan['idpemilihan'] ?? 0)]['kandidat'])) {
    $kandidatList = $contohMap[(int) ($pemilihan['idpemilihan'] ?? 0)]['kandidat'];
}

$namaPemilih = $pemilihan['nama_pemilih']
    ?? $pemilihan['namasiswa']
    ?? $pemilihan['namaguru']
    ?? $pemilihan['namauser']
    ?? 'shifa';

$jenisPemilih = $pemilihan['jenis_pemilih']
    ?? (!empty($pemilihan['idsiswa']) ? 'Siswa' : (!empty($pemilihan['idguru']) ? 'Guru' : 'User'));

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
?>

<style>
.pemilihan-shell,
.pemilihan-shell * {
    box-sizing: border-box;
}

.pemilihan-shell {
    --home-navy: #0e2447;
    --home-blue: #2563eb;
    --home-blue-dark: #1d4ed8;
    --home-blue-soft: #e6efff;
    --home-border: #d7e5fb;
    --home-muted: #5b6b84;
    --ui-font: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, 'Roboto', 'Helvetica Neue', Arial, sans-serif;
    display: flex;
    align-items: flex-start;
    width: 100%;
    min-height: calc(100vh - 64px);
    background: linear-gradient(180deg, #f8fbff 0%, #edf4ff 100%);
    font-family: var(--ui-font);
    font-size: 14px;
    color: var(--home-navy);
}

.pemilihan-shell :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"]),
.pemilihan-shell :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"])::before,
.pemilihan-shell :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"])::after {
    font-family: var(--ui-font);
}

.pemilihan-shell .main-sidebar,
.pemilihan-shell .sidebar,
.pemilihan-shell aside {
    width: 240px;
    min-width: 240px;
    max-width: 240px;
    flex-shrink: 0;
    position: relative !important;
    top: auto !important;
    left: auto !important;
    float: none !important;
}

.pemilihan-main {
    flex: 1 1 auto;
    min-width: 0;
    padding: 20px 24px 32px;
}

.detail-card {
    width: 100%;
    max-width: 960px;
    margin: 0;
    background: #ffffff;
    padding: 24px 28px;
    border: 1px solid var(--home-border);
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(14, 36, 71, 0.05);
}

.detail-card h3 {
    color: var(--home-navy);
    font-size: 22px;
    font-weight: 800;
    margin: 0 0 20px;
}

.detail-list {
    display: grid;
    grid-template-columns: 185px 1fr;
    gap: 14px;
    padding: 13px 0;
    border-bottom: 1px solid #e6eefb;
    font-size: 14px;
    align-items: center;
}

.detail-list strong {
    color: #334155;
}

.detail-list span {
    color: var(--home-navy);
    font-weight: 600;
    overflow-wrap: anywhere;
}

.kandidat-detail-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}

.kandidat-detail-item:last-child {
    margin-bottom: 0;
}

.kandidat-detail-badge {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 6px;
    background: var(--home-blue-soft);
    color: var(--home-blue);
    font-size: 11.5px;
    font-weight: 700;
}

.status-label {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 999px;
    background: #dcfce7;
    color: #15803d;
    font-size: 12px;
    font-weight: 700;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 22px;
    padding: 10px 18px;
    border-radius: 8px;
    background: var(--home-blue);
    color: #ffffff !important;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 700;
}

.btn-back:hover {
    background: var(--home-blue-dark);
    text-decoration: none;
}

@media (max-width: 768px) {
    .pemilihan-shell {
        flex-direction: column;
    }
    .pemilihan-shell .main-sidebar,
    .pemilihan-shell .sidebar,
    .pemilihan-shell aside {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }
    .pemilihan-main {
        padding: 14px;
    }
    .detail-list {
        grid-template-columns: 1fr;
        gap: 6px;
    }
    .detail-card {
        padding: 18px;
    }
}
</style>

<div class="pemilihan-shell">
    <?php
    if (($_SESSION['role'] ?? '') === 'petugas' && is_file($sidebarPetugas)) {
        require_once $sidebarPetugas;
    } elseif (is_file($sidebarAdmin)) {
        require_once $sidebarAdmin;
    }
    ?>

    <main class="pemilihan-main">
        <div class="detail-card">
            <h3>Detail Riwayat Pemilihan</h3>

            <div class="detail-list">
                <strong>ID Pemilihan</strong>
                <span>#<?= $escape($pemilihan['idpemilihan'] ?? '-') ?></span>
            </div>

            <div class="detail-list">
                <strong>Nama Pemilih</strong>
                <span><?= $escape($namaPemilih) ?></span>
            </div>

            <div class="detail-list">
                <strong>Jenis Pemilih</strong>
                <span><?= $escape($jenisPemilih) ?></span>
            </div>

            <div class="detail-list">
                <strong>Kandidat Dipilih</strong>
                <div>
                    <?php if (!empty($kandidatList)): ?>
                        <?php foreach ($kandidatList as $k): ?>
                            <div class="kandidat-detail-item">
                                <span class="kandidat-detail-badge"><?= $escape($k['kategori'] ?? 'Kandidat') ?></span>
                                <strong><?= $escape($k['nama'] ?? '-') ?></strong>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span>-</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-list">
                <strong>Tanggal Pemilihan</strong>
                <span><?= $escape($pemilihan['tanggalpemilihan'] ?? '-') ?></span>
            </div>

            <div class="detail-list">
                <strong>Status Riwayat</strong>
                <span><span class="status-label">Tersimpan</span></span>
            </div>

            <a href="index.php?halaman=pemilihan" class="btn-back">Kembali ke Data Pemilihan</a>
        </div>
    </main>
</div>

<?php
if (is_file($footerPath)) {
    require_once $footerPath;
}
if (is_file($footerJsPath)) {
    require_once $footerJsPath;
}
?>