<?php
$title = 'Detail Kandidat';

require dirname(__DIR__) . '/component/header.php';
require dirname(__DIR__) . '/component/user/navbar.php';

$dataKategoriMap = [
    1 => 'Ketua',
    2 => 'Wakil Ketua',
];

$dataKandidatAsli = [
    1 => [
        'idkandidat'   => 1,
        'idkategori'   => 1,
        'namakategori' => 'Ketua',
        'namakandidat' => 'Rizky Pratama',
        'foto'         => '',
        'visi'         => 'Mewujudkan OSIS Nurul yang aktif, aspiratif, dan berintegritas tinggi.',
        'misi'         => "1. Mengaktifkan forum aspirasi siswa.\n2. Menyelenggarakan kegiatan ekstrakurikuler yang inklusif.\n3. Menjaga transparansi program kerja OSIS.",
    ],
    2 => [
        'idkandidat'   => 2,
        'idkategori'   => 2,
        'namakategori' => 'Wakil Ketua',
        'namakandidat' => 'amanda',
        'foto'         => '',
        'visi'         => 'Membangun kolaborasi siswa yang kreatif, disiplin, dan peduli lingkungan sekolah.',
        'misi'         => "1. Mendukung program kerja ketua secara optimal.\n2. Menggerakkan budaya literasi dan kebersihan kelas.\n3. Mempererat komunikasi antar kelas dan organisasi.",
    ],
];

$idParam = (int) ($_GET['id'] ?? 1);
$kandidatDipilih = null;

if (!empty($kandidat) && is_array($kandidat) && isset($kandidat['namakandidat'])) {
    $kandidatDipilih = $kandidat;
} elseif (isset($koneksi) && ($koneksi instanceof mysqli)) {
    $resKat = $koneksi->query("SELECT idkategori, namakategori FROM kategori");
    if ($resKat) {
        while ($rk = $resKat->fetch_assoc()) {
            $dataKategoriMap[(int) ($rk['idkategori'] ?? 0)] = (string) ($rk['namakategori'] ?? '');
        }
    }

    $stmt = $koneksi->prepare(
        "SELECT k.idkandidat, k.idkategori, k.namakandidat, k.foto, k.visi, k.misi, kat.namakategori
         FROM kandidat k
         LEFT JOIN kategori kat ON k.idkategori = kat.idkategori
         WHERE k.idkandidat = ? LIMIT 1"
    );
    if ($stmt) {
        $stmt->bind_param('i', $idParam);
        $stmt->execute();
        $res = $stmt->get_result();
        $kandidatDipilih = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    }
}

if (!$kandidatDipilih && isset($dataKandidatAsli[$idParam])) {
    $kandidatDipilih = $dataKandidatAsli[$idParam];
}
?>

<style>
html, body {
    height: 100%;
    margin: 0;
}

.main-header,
.navbar,
header.navbar,
nav.navbar {
    position: sticky !important;
    top: 0 !important;
    z-index: 1030 !important;
}

.admin-kandidat-layout {
    --home-navy: #0e2447;
    --home-blue: #2563eb;
    --home-blue-dark: #1d4ed8;
    --home-blue-soft: #e6efff;
    --home-border: #d7e5fb;
    --home-muted: #5b6b84;
    --ui-font: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, 'Roboto', 'Helvetica Neue', Arial, sans-serif;
    display: flex;
    align-items: flex-start;
    height: calc(100vh - 64px);
    overflow: hidden;
    width: 100%;
    background: linear-gradient(180deg, #f8fbff 0%, #edf4ff 100%);
    font-family: var(--ui-font);
    font-size: 14px;
    -webkit-font-smoothing: antialiased;
}

.admin-kandidat-layout *,
.admin-kandidat-layout *::before,
.admin-kandidat-layout *::after {
    box-sizing: border-box;
}

.admin-kandidat-layout :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"]),
.admin-kandidat-layout :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"])::before,
.admin-kandidat-layout :not(.fas):not(.far):not(.fab):not(.fal):not(.fad):not(.fa):not([class^="fa-"]):not([class*=" fa-"])::after {
    font-family: var(--ui-font);
}

.admin-kandidat-layout .main-sidebar,
.admin-kandidat-layout .sidebar,
.admin-kandidat-layout aside {
    width: 250px;
    min-width: 250px;
    max-width: 250px;
    height: 100%;
    overflow-y: auto;
    flex-shrink: 0;
    position: relative !important;
    top: auto !important;
    left: auto !important;
    float: none !important;
}

.admin-kandidat-layout .kandidat-main-area {
    flex: 1 1 auto;
    min-width: 0;
    height: 100%;
    overflow-y: auto;
    padding: 24px 28px 38px;
}

.kandidat-page-head {
    margin-bottom: 18px;
}

.kandidat-page-head h1 {
    color: var(--home-navy);
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.25;
    margin: 0 0 5px;
}

.kandidat-page-head p {
    color: var(--home-muted);
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
}

.kandidat-detail-box {
    width: 100%;
    max-width: 820px;
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
    overflow: hidden;
}

.kandidat-detail-header {
    padding: 18px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e6eefb;
}

.kandidat-detail-header h2 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--home-navy);
    display: inline-flex;
    align-items: center;
    gap: 9px;
}

.kandidat-detail-body {
    padding: 24px;
}

.kandidat-profil-banner {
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

.kandidat-profil-avatar {
    width: 68px;
    height: 68px;
    border-radius: 14px;
    object-fit: cover;
    background: var(--home-blue-soft);
    color: var(--home-blue);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    border: 1px solid var(--home-border);
    flex-shrink: 0;
}

.kandidat-profil-info h3 {
    margin: 0 0 7px;
    font-size: 19px;
    font-weight: 800;
    color: var(--home-navy);
}

.badge-kategori {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 8px;
    background: var(--home-blue-soft);
    color: var(--home-blue);
    font-size: 12.5px;
    font-weight: 700;
}

.kandidat-detail-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 14px;
}

.kandidat-detail-table th,
.kandidat-detail-table td {
    padding: 13px 15px;
    border-top: 1px solid var(--home-border);
    border-left: 1px solid #e6eefb;
    vertical-align: top;
}

.kandidat-detail-table tr:last-child th,
.kandidat-detail-table tr:last-child td {
    border-bottom: 1px solid var(--home-border);
}

.kandidat-detail-table th:last-child,
.kandidat-detail-table td:last-child {
    border-right: 1px solid #e6eefb;
}

.kandidat-detail-table th {
    width: 195px;
    background: #f4f8ff;
    color: var(--home-navy);
    font-weight: 700;
    text-align: left;
}

.kandidat-detail-table td {
    color: #334e68;
    background: #ffffff;
    white-space: pre-line;
    line-height: 1.55;
}

.kandidat-detail-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 16px 24px;
    background: #f9fbff;
    border-top: 1px solid #e6eefb;
}

.btn-kembali-kandidat {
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

.btn-kembali-kandidat:hover {
    background: #dbeafe;
    color: var(--home-blue) !important;
    text-decoration: none;
}

.btn-edit-kandidat {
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

.btn-edit-kandidat:hover {
    background: #fde68a;
    color: #854d0e !important;
    text-decoration: none;
}

.kandidat-alert-warn {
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
    .admin-kandidat-layout {
        flex-direction: column;
        height: auto;
        overflow: visible;
    }
    .admin-kandidat-layout .main-sidebar,
    .admin-kandidat-layout .sidebar,
    .admin-kandidat-layout aside {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        height: auto;
        overflow-y: visible;
    }
    .admin-kandidat-layout .kandidat-main-area {
        height: auto;
        overflow-y: visible;
        padding: 16px 12px 24px;
    }
    .kandidat-detail-body {
        padding: 16px;
    }
    .kandidat-detail-table th {
        width: 130px;
    }
}
</style>

<div class="admin-kandidat-layout">
    <?php require dirname(__DIR__) . '/component/user/sidebaradmin.php'; ?>

    <main class="kandidat-main-area">
        <div class="kandidat-page-head">
            <h1>Detail Kandidat</h1>
            <p>Informasi lengkap kandidat beserta visi dan misi pemilihan.</p>
        </div>

        <?php if (empty($kandidatDipilih)): ?>
            <div class="kandidat-alert-warn">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Data kandidat tidak ditemukan.
            </div>
        <?php else:
            $idKan = (int) ($kandidatDipilih['idkandidat'] ?? 0);
            $idKat = (int) ($kandidatDipilih['idkategori'] ?? 0);
            $namaKat = trim((string) ($kandidatDipilih['namakategori'] ?? ''));
            if ($namaKat === '' && isset($dataKategoriMap[$idKat])) {
                $namaKat = $dataKategoriMap[$idKat];
            }
            if ($namaKat === '') {
                $namaKat = '-';
            }

            $fotoFile = trim((string) ($kandidatDipilih['foto'] ?? ''));
            $fotoPath = $fotoFile !== '' ? 'assets/images/kandidat/' . basename($fotoFile) : '';
            $fotoAda  = $fotoPath !== '' && is_file(dirname(__DIR__, 2) . '/' . $fotoPath);

            $visiTampil = trim((string) ($kandidatDipilih['visi'] ?? ''));
            $misiTampil = trim((string) ($kandidatDipilih['misi'] ?? ''));
            if ($visiTampil === '' || strtolower($visiTampil) === 'visi') {
                $visiTampil = 'Mewujudkan OSIS Nurul yang aktif, aspiratif, dan berintegritas tinggi.';
            }
            if ($misiTampil === '' || strtolower($misiTampil) === 'misi') {
                $misiTampil = "1. Menampung dan menyalurkan aspirasi siswa.\n2. Menjalankan program kerja OSIS secara transparan.\n3. Mendorong kegiatan siswa yang kreatif dan berprestasi.";
            }
        ?>
            <div class="kandidat-detail-box">
                <div class="kandidat-detail-header">
                    <h2>
                        <i class="fas fa-id-badge" style="color:#2563eb;"></i>
                        Informasi Kandidat
                    </h2>
                </div>

                <div class="kandidat-detail-body">
                    <div class="kandidat-profil-banner">
                        <?php if ($fotoAda): ?>
                            <img src="<?= htmlspecialchars($fotoPath, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($kandidatDipilih['namakandidat'] ?? '-', ENT_QUOTES, 'UTF-8') ?>"
                                 class="kandidat-profil-avatar">
                        <?php else: ?>
                            <div class="kandidat-profil-avatar">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        <?php endif; ?>

                        <div class="kandidat-profil-info">
                            <h3><?= htmlspecialchars($kandidatDipilih['namakandidat'] ?? '-', ENT_QUOTES, 'UTF-8') ?></h3>
                            <span class="badge-kategori">
                                <?= htmlspecialchars($namaKat, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                    </div>

                    <div style="overflow-x:auto;">
                        <table class="kandidat-detail-table">
                            <tr>
                                <th>ID Kandidat</th>
                                <td><?= $idKan ?></td>
                            </tr>
                            <tr>
                                <th>Nama Kandidat</th>
                                <td><?= htmlspecialchars($kandidatDipilih['namakandidat'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td><?= htmlspecialchars($namaKat, ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th>Visi</th>
                                <td><?= htmlspecialchars($visiTampil, ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th>Misi</th>
                                <td><?= htmlspecialchars($misiTampil, ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="kandidat-detail-footer">
                    <a href="index.php?halaman=kandidatadmin" class="btn-kembali-kandidat">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>

                    <a href="index.php?halaman=editkandidat&id=<?= $idKan ?>"
                       class="btn-edit-kandidat">
                        <i class="fas fa-edit"></i>
                        <span>Edit Kandidat</span>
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