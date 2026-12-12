<?php
$title = 'Edit Kategori';

require dirname(__DIR__) . '/component/header.php';
require dirname(__DIR__) . '/component/user/navbar.php';

$dataKategoriAsli = [
    1 => ['idkategori' => 1, 'namakategori' => 'Ketua'],
    2 => ['idkategori' => 2, 'namakategori' => 'Wakil Ketua'],
];

$idParam = (int) ($_GET['id'] ?? 1);
$kategoriDipilih = null;

if (!empty($kategori) && is_array($kategori)) {
    $kategoriDipilih = $kategori;
} elseif (isset($koneksi) && ($koneksi instanceof mysqli)) {
    $stmt = $koneksi->prepare("SELECT idkategori, namakategori FROM kategori WHERE idkategori = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $idParam);
        $stmt->execute();
        $res = $stmt->get_result();
        $kategoriDipilih = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    }
}

if (!$kategoriDipilih && isset($dataKategoriAsli[$idParam])) {
    $kategoriDipilih = $dataKategoriAsli[$idParam];
}

$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);
?>

<style>
.admin-kategori-layout {
    --home-navy: #0e2447;
    --home-blue: #2563eb;
    --home-blue-dark: #1d4ed8;
    --home-blue-soft: #e6efff;
    --home-border: #d7e5fb;
    --home-muted: #5b6b84;
    --ui-font: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, 'Roboto', 'Helvetica Neue', Arial, sans-serif;
    display: flex;
    align-items: stretch;
    min-height: calc(100vh - 64px);
    width: 100%;
    background: linear-gradient(180deg, #f8fbff 0%, #edf4ff 100%);
    font-family: var(--ui-font);
    font-size: 14px;
    -webkit-font-smoothing: antialiased;
}

.admin-kategori-layout *,
.admin-kategori-layout *::before,
.admin-kategori-layout *::after {
    box-sizing: border-box;
}

.admin-kategori-layout :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"]),
.admin-kategori-layout :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"])::before,
.admin-kategori-layout :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"])::after {
    font-family: var(--ui-font);
}

.admin-kategori-layout .main-sidebar,
.admin-kategori-layout .sidebar,
.admin-kategori-layout aside {
    width: 250px;
    min-width: 250px;
    max-width: 250px;
    flex-shrink: 0;
    position: relative !important;
    top: auto !important;
    left: auto !important;
    float: none !important;
}

.admin-kategori-layout .kategori-main-area {
    flex: 1 1 auto;
    min-width: 0;
    padding: 24px 28px 34px;
}

.kategori-page-head {
    margin-bottom: 18px;
}

.kategori-page-head h1 {
    color: var(--home-navy);
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.25;
    margin: 0 0 5px;
}

.kategori-page-head p {
    color: var(--home-muted);
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
}

.kategori-form-box {
    width: 100%;
    max-width: 780px;
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
    overflow: hidden;
}

.kategori-form-header {
    padding: 18px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e6eefb;
}

.kategori-form-header h2 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--home-navy);
    display: inline-flex;
    align-items: center;
    gap: 9px;
}

.kategori-form-body {
    padding: 24px;
}

.kategori-field {
    margin-bottom: 0;
}

.kategori-field label {
    display: block;
    width: 100%;
    margin-bottom: 7px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--home-navy);
}

.kategori-field .form-control {
    display: block;
    width: 100% !important;
    max-width: 100% !important;
    height: 44px;
    padding: 0 14px;
    border: 1.5px solid var(--home-border);
    border-radius: 10px;
    background: #f8fbff;
    color: var(--home-navy);
    font-size: 14px;
    box-shadow: none;
}

.kategori-field .form-control:focus {
    outline: 0;
    border-color: var(--home-blue);
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.11);
}

.kategori-form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 16px 24px;
    background: #f9fbff;
    border-top: 1px solid #e6eefb;
}

.btn-kembali-kategori {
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

.btn-kembali-kategori:hover {
    background: #dbeafe;
    color: var(--home-blue) !important;
    text-decoration: none;
}

.btn-simpan-kategori {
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
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.22);
}

.btn-simpan-kategori:hover {
    background: var(--home-blue-dark);
}

.kategori-alert-err {
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 16px;
    font-size: 13.5px;
    font-weight: 600;
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
}

.kategori-alert-warn {
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 16px;
    font-size: 13.5px;
    font-weight: 600;
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

@media (max-width: 768px) {
    .admin-kategori-layout {
        flex-direction: column;
    }
    .admin-kategori-layout .main-sidebar,
    .admin-kategori-layout .sidebar,
    .admin-kategori-layout aside {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }
    .admin-kategori-layout .kategori-main-area {
        padding: 16px 12px 24px;
    }
    .kategori-form-body {
        padding: 16px;
    }
}
</style>

<div class="admin-kategori-layout">
    <?php require dirname(__DIR__) . '/component/user/sidebaradmin.php'; ?>

    <main class="kategori-main-area">
        <div class="kategori-page-head">
            <h1>Edit Kategori</h1>
            <p>Perbarui nama kategori pemilihan.</p>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="kategori-alert-err">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($flash['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($kategoriDipilih)): ?>
            <div class="kategori-alert-warn">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Data kategori tidak ditemukan.
            </div>
        <?php else: ?>
            <div class="kategori-form-box">
                <div class="kategori-form-header">
                    <h2>
                        <i class="fas fa-edit" style="color:#2563eb;"></i>
                        Form Edit Kategori
                    </h2>
                </div>

                <form action="index.php?halaman=updatekategori&id=<?= (int) ($kategoriDipilih['idkategori'] ?? 0) ?>" method="POST">
                    <div class="kategori-form-body">
                        <div class="kategori-field">
                            <label for="namakategori">Nama Kategori</label>
                            <input id="namakategori" type="text" name="namakategori" class="form-control"
                                   maxlength="50"
                                   value="<?= htmlspecialchars($kategoriDipilih['namakategori'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                   required>
                        </div>
                    </div>

                    <div class="kategori-form-footer">
                        <a href="index.php?halaman=kategori" class="btn-kembali-kategori">
                            <i class="fas fa-arrow-left"></i>
                            <span>Kembali</span>
                        </a>

                        <button type="submit" class="btn-simpan-kategori">
                            <i class="fas fa-save"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php
require dirname(__DIR__) . '/component/user/footer.php';
require dirname(__DIR__) . '/component/footerjs.php';
?>