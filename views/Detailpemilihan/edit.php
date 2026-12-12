<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Riwayat Pemilihan';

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
.pemilihan-main,
.pemilihan-main * {
    box-sizing: border-box;
}

.pemilihan-main {
    --home-navy: #0e2447;
    --home-blue: #2563eb;
    --home-blue-dark: #1d4ed8;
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

.notice-card {
    max-width: 680px;
    margin: 0;
    background: #ffffff;
    padding: 28px;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
}

.notice-icon {
    width: 58px;
    height: 58px;
    margin: 0 auto 16px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fef3c7;
    color: #a16207;
    font-size: 26px;
    font-weight: 800;
}

.notice-card h3 {
    color: var(--home-navy);
    font-size: 21px;
    font-weight: 800;
    margin: 0 0 12px;
}

.notice-card p {
    color: var(--home-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

.btn-back {
    display: inline-block;
    margin-top: 22px;
    padding: 10px 18px;
    border-radius: 10px;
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
    .pemilihan-main {
        margin-left: 0;
        padding: 14px;
    }
}
</style>

<main class="pemilihan-main">
    <div class="notice-card">
        <div class="notice-icon">!</div>
        <h3>Riwayat Pemilihan Tidak Dapat Diubah</h3>
        <p>
            Riwayat pemilihan merupakan catatan suara yang sudah tersimpan.
            Untuk menjaga keutuhan data pemilihan, informasi ini tidak dapat
            diubah melalui halaman edit.
        </p>
        <a href="index.php?halaman=pemilihan" class="btn-back">Kembali ke Data Pemilihan</a>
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