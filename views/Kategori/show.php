<?php
$title = 'Detail Kategori';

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

.kategori-detail-box {
    width: 100%;
    max-width: 800px;
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
    overflow: hidden;
}

.kategori-detail-header {
    padding: 18px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e6eefb;
}

.kategori-detail-header h2 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--home-navy);
    display: inline-flex;
    align-items: center;
    gap: 9px;
}

.kategori-detail-body {
    padding: 24px;
}

.kategori-profil-banner {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    padding: 16px 20px;
    border-radius: 14px;
    background: #f4f8ff;
    border: 1px solid var(--home-border);
    margin-bottom: 20px;
}

.kategori-profil-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--home-blue-soft);
    color: var(--home-blue);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
}

.kategori-profil-info h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 800;
    color: var(--home-navy);
}

.kategori-detail-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 14px;
}

.kategori-detail-table th,
.kategori-detail-table td {
    padding: 13px 15px;
    border-top: 1px solid var(--home-border);
    border-left: 1px solid #e6eefb;
    vertical-align: middle;
}

.kategori-detail-table tr:last-child th,
.kategori-detail-table tr:last-child td {
    border-bottom: 1px solid var(--home-border);
}

.kategori-detail-table th:last-child,
.kategori-detail-table td:last-child {
    border-right: 1px solid #e6eefb;
}

.kategori-detail-table th {
    width: 195px;
    background: #f4f8ff;
    color: var(--home-navy);
    font-weight: 700;
    text-align: left;
}

.kategori-detail-table td {
    color: #334e68;
    background: #ffffff;
}

.kategori-detail-footer {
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

.btn-edit-kategori {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 10px;
    background: #fef3c7;
    color: #a16207 !important;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
}

.btn-edit-kategori:hover {
    background: #fde68a;
    color: #854d0e !important;
    text-decoration: none;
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
    .kategori-detail-body {
        padding: 16px;
    }
    .kategori-detail-table th {
        width: 130px;
    }
}
</style>

<div class="admin-kategori-layout">
    <?php require dirname(__DIR__) . '/component/user/sidebaradmin.php'; ?>

    <main class="kategori-main-area">
        <div class="kategori-page-head">
            <h1>Detail Kategori</h1>
            <p>Informasi lengkap kategori pemilihan kandidat.</p>
        </div>

        <?php if (empty($kategoriDipilih)): ?>
            <div class="kategori-alert-warn">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Data kategori tidak ditemukan.
            </div>
        <?php else: ?>
            <div class="kategori-detail-box">
                <div class="kategori-detail-header">
                    <h2>
                        <i class="fas fa-info-circle" style="color:#2563eb;"></i>
                        Informasi Kategori
                    </h2>
                </div>

                <div class="kategori-detail-body">
                    <div class="kategori-profil-banner">
                        <div class="kategori-profil-avatar">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="kategori-profil-info">
                            <h3><?= htmlspecialchars($kategoriDipilih['namakategori'] ?? '-', ENT_QUOTES, 'UTF-8') ?></h3>
                        </div>
                    </div>

                    <div style="overflow-x:auto;">
                        <table class="kategori-detail-table">
                            <tr>
                                <th>ID Kategori</th>
                                <td><?= (int) ($kategoriDipilih['idkategori'] ?? 0) ?></td>
                            </tr>
                            <tr>
                                <th>Nama Kategori</th>
                                <td><?= htmlspecialchars($kategoriDipilih['namakategori'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="kategori-detail-footer">
                    <a href="index.php?halaman=kategori" class="btn-kembali-kategori">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>

                    <a href="index.php?halaman=editkategori&id=<?= (int) ($kategoriDipilih['idkategori'] ?? 0) ?>"
                       class="btn-edit-kategori">
                        <i class="fas fa-edit"></i>
                        <span>Edit Kategori</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php
require dirname(__DIR__) . '/component/user/footer.php';
require dirname(__DIR__) . '/component/footerjs.php';
?>