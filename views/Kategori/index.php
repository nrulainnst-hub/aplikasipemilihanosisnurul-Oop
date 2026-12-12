<?php
$title = 'Data Kategori';

require dirname(__DIR__) . '/component/header.php';
require dirname(__DIR__) . '/component/user/navbar.php';

$dataKategoriAsli = [
    ['idkategori' => 1, 'namakategori' => 'Ketua'],
    ['idkategori' => 2, 'namakategori' => 'Wakil Ketua'],
];

if (!empty($kategori) && is_array($kategori)) {
    $daftarKategori = $kategori;
} elseif (!empty($kategoris) && is_array($kategoris)) {
    $daftarKategori = $kategoris;
} elseif (isset($koneksi) && ($koneksi instanceof mysqli)) {
    $daftarKategori = [];
    $resKategori = $koneksi->query("SELECT idkategori, namakategori FROM kategori ORDER BY idkategori ASC");
    if ($resKategori) {
        while ($baris = $resKategori->fetch_assoc()) {
            $daftarKategori[] = $baris;
        }
    }
    if (empty($daftarKategori)) {
        $daftarKategori = $dataKategoriAsli;
    }
} else {
    $daftarKategori = $dataKategoriAsli;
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

.kategori-card {
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
    overflow: hidden;
}

.kategori-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 18px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e6eefb;
}

.kategori-card-title {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--home-navy);
    font-size: 16.5px;
    font-weight: 700;
    line-height: 1.35;
    margin: 0;
}

.btn-tambah-kategori {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 10px;
    background: var(--home-blue);
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1.2;
    text-decoration: none;
    border: 0;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.22);
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.btn-tambah-kategori:hover {
    background: var(--home-blue-dark);
    transform: translateY(-1px);
    text-decoration: none;
}

.kategori-table-wrap {
    width: 100%;
    overflow-x: auto;
    padding: 20px 24px 24px;
}

.kategori-table {
    width: 100%;
    min-width: 560px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 14px;
    line-height: 1.45;
    color: #334e68;
}

.kategori-table thead th {
    background: #f4f8ff;
    color: var(--home-navy);
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 13px 15px;
    border-top: 1px solid var(--home-border);
    border-bottom: 1px solid var(--home-border);
    border-left: 1px solid #e6eefb;
    text-align: left;
    white-space: nowrap;
}

.kategori-table thead th:last-child {
    border-right: 1px solid #e6eefb;
    text-align: center;
}

.kategori-table tbody td {
    padding: 13px 15px;
    font-size: 14px;
    border-bottom: 1px solid #edf2f9;
    border-left: 1px solid #f1f5f9;
    vertical-align: middle;
}

.kategori-table tbody td:last-child {
    border-right: 1px solid #f1f5f9;
}

.kategori-table tbody tr:hover td {
    background: #f8fbff;
}

.aksi-cell {
    text-align: center;
    white-space: nowrap;
}

.aksi-group {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    flex-wrap: nowrap;
}

.btn-aksi {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 8px;
    font-size: 13.5px;
    cursor: pointer;
    text-decoration: none;
    transition: transform 0.15s ease, filter 0.15s ease;
}

.btn-aksi:hover {
    transform: translateY(-1px);
    filter: brightness(0.97);
    text-decoration: none;
}

.btn-aksi-view {
    background: var(--home-blue-soft);
    color: var(--home-blue);
}

.btn-aksi-edit {
    background: #fef3c7;
    color: #a16207;
}

.btn-aksi-del {
    background: #ffe4e6;
    color: #be123c;
}

.kategori-alert {
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 16px;
    font-size: 13.5px;
    font-weight: 600;
}

.kategori-alert-ok {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
}

.kategori-alert-err {
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
}

.table-empty {
    padding: 36px 14px !important;
    text-align: center;
    font-size: 14px;
    color: var(--home-muted);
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
    .kategori-table-wrap {
        padding: 14px;
    }
}
</style>

<div class="admin-kategori-layout">
    <?php require dirname(__DIR__) . '/component/user/sidebaradmin.php'; ?>

    <main class="kategori-main-area">
        <div class="kategori-page-head">
            <h1>Data Kategori</h1>
            <p>Kelola kategori pemilihan kandidat E-Voting OSIS Nurul.</p>
        </div>

        <?php if (!empty($flash['success'])): ?>
            <div class="kategori-alert kategori-alert-ok">
                <i class="fas fa-check-circle mr-2"></i>
                <?= htmlspecialchars($flash['success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($flash['error'])): ?>
            <div class="kategori-alert kategori-alert-err">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($flash['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="kategori-card">
            <div class="kategori-card-top">
                <h2 class="kategori-card-title">
                    <i class="fas fa-layer-group" style="color:#2563eb;"></i>
                    Daftar Kategori
                </h2>

                <a href="index.php?halaman=createkategori" class="btn-tambah-kategori">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Kategori</span>
                </a>
            </div>

            <div class="kategori-table-wrap">
                <table class="kategori-table">
                    <thead>
                        <tr>
                            <th style="width:65px;">No.</th>
                            <th>Nama Kategori</th>
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarKategori)): ?>
                            <tr>
                                <td colspan="3" class="table-empty">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftarKategori as $index => $itemKategori): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($itemKategori['namakategori'] ?? '-', ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td class="aksi-cell">
                                        <div class="aksi-group">
                                            <a href="index.php?halaman=showkategori&id=<?= (int) ($itemKategori['idkategori'] ?? 0) ?>"
                                               class="btn-aksi btn-aksi-view" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="index.php?halaman=editkategori&id=<?= (int) ($itemKategori['idkategori'] ?? 0) ?>"
                                               class="btn-aksi btn-aksi-edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="index.php?halaman=hapuskategori&id=<?= (int) ($itemKategori['idkategori'] ?? 0) ?>"
                                                  method="POST" style="display:inline-flex;margin:0;"
                                                  onsubmit="return confirm('Yakin ingin menghapus data kategori ini?')">
                                                <button type="submit" class="btn-aksi btn-aksi-del" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php
require dirname(__DIR__) . '/component/user/footer.php';
require dirname(__DIR__) . '/component/footerjs.php';
?>