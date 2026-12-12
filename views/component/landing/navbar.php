<?php
$currentPage = strtolower((string) ($_GET['halaman'] ?? 'beranda'));
$authUser    = function_exists('current_auth') ? current_auth() : null;
?>
<style>
    .osis-nav {
        position: sticky;
        top: 0;
        z-index: 50;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid #e2ebf6;
        padding: 14px 7%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .osis-brand {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        font-weight: 850;
        font-size: 17px;
        color: #102b50;
    }
    .osis-brand-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #2563eb, #174bbd);
        color: #fff;
        font-size: 16px;
    }
    .osis-nav-links {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .osis-nav-links a {
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 650;
        color: #475569;
        transition: .2s;
    }
    .osis-nav-links a:hover,
    .osis-nav-links a.active {
        background: #eaf2ff;
        color: #2563eb;
    }
    .osis-nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .osis-nav-btn {
        padding: 9px 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: .2s;
    }
    .osis-nav-btn-primary {
        background: linear-gradient(120deg, #3478f6, #174bbd);
        color: #fff;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
    }
    .osis-nav-btn-outline {
        background: #fff;
        color: #102b50;
        border: 1px solid #d8e3f2;
    }
    .osis-nav-btn:hover { transform: translateY(-1px); }
</style>
<header class="osis-nav">
    <a class="osis-brand" href="<?= escape(base_url('index.php?halaman=beranda')) ?>">
        <span class="osis-brand-icon"><i class="fas fa-check-to-slot"></i></span>
        <span>E-Voting <strong>OSIS Nurul</strong></span>
    </a>

    <nav class="osis-nav-links">
        <a href="<?= escape(base_url('index.php?halaman=beranda')) ?>" class="<?= in_array($currentPage, ['beranda', 'home', ''], true) ? 'active' : '' ?>">Beranda</a>
        <a href="<?= escape(base_url('index.php?halaman=kandidat')) ?>" class="<?= $currentPage === 'kandidat' ? 'active' : '' ?>">Kandidat</a>
        <a href="<?= escape(base_url('index.php?halaman=kategori')) ?>" class="<?= $currentPage === 'kategori' ? 'active' : '' ?>">Kategori</a>
        <a href="<?= escape(base_url('index.php?halaman=tentang')) ?>" class="<?= $currentPage === 'tentang' ? 'active' : '' ?>">Tentang</a>
        <a href="<?= escape(base_url('index.php?halaman=kontak')) ?>" class="<?= $currentPage === 'kontak' ? 'active' : '' ?>">Kontak</a>
    </nav>

    <div class="osis-nav-actions">
        <?php if ($authUser): ?>
            <a class="osis-nav-btn osis-nav-btn-primary" href="<?= escape(base_url('index.php?halaman=dashboardpemilih')) ?>">
                <i class="fas fa-gauge"></i> <?= escape((string) ($authUser['nama'] ?? 'Dashboard')) ?>
            </a>
            <a class="osis-nav-btn osis-nav-btn-outline" href="<?= escape(base_url('index.php?halaman=logout')) ?>">
                <i class="fas fa-right-from-bracket"></i> Keluar
            </a>
        <?php else: ?>
            <a class="osis-nav-btn osis-nav-btn-primary" href="<?= escape(base_url('index.php?halaman=loginsiswa')) ?>">
                <i class="fas fa-right-to-bracket"></i> Login Pemilih
            </a>
            <a class="osis-nav-btn osis-nav-btn-outline" href="<?= escape(base_url('index.php?halaman=login')) ?>">
                <i class="fas fa-user-shield"></i> Login User
            </a>
        <?php endif; ?>
    </div>
</header>
<?php
$flashSuccess = function_exists('get_flash') ? get_flash('success') : null;
$flashError   = function_exists('get_flash') ? get_flash('error') : null;
if ($flashSuccess): ?>
    <div class="osis-alert osis-alert-success"><i class="fas fa-circle-check"></i> <?= escape($flashSuccess) ?></div>
<?php endif;
if ($flashError): ?>
    <div class="osis-alert osis-alert-error"><i class="fas fa-circle-exclamation"></i> <?= escape($flashError) ?></div>
<?php endif; ?>