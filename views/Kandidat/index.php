<?php
$title = 'Data Kandidat';

require dirname(__DIR__) . '/component/header.php';
require dirname(__DIR__) . '/component/user/navbar.php';

$dataKategoriMap = [
    1 => 'Ketua',
    2 => 'Wakil Ketua',
];

$dataKandidatAsli = [
    [
        'idkandidat'   => 1,
        'idkategori'   => 1,
        'namakategori' => 'Ketua',
        'namakandidat' => 'Rizky Pratama',
        'foto'         => '',
        'visi'         => 'Mewujudkan OSIS Nurul yang aktif, aspiratif, dan berintegritas tinggi.',
        'misi'         => "1. Mengaktifkan forum aspirasi siswa.\n2. Menyelenggarakan kegiatan ekstrakurikuler yang inklusif.\n3. Menjaga transparansi program kerja OSIS.",
    ],
    [
        'idkandidat'   => 2,
        'idkategori'   => 2,
        'namakategori' => 'Wakil Ketua',
        'namakandidat' => 'amanda',
        'foto'         => '',
        'visi'         => 'Membangun kolaborasi siswa yang kreatif, disiplin, dan peduli lingkungan sekolah.',
        'misi'         => "1. Mendukung program kerja ketua secara optimal.\n2. Menggerakkan budaya literasi dan kebersihan kelas.\n3. Mempererat komunikasi antar kelas dan organisasi.",
    ],
    [
        'idkandidat'   => 3,
        'idkategori'   => 1,
        'namakategori' => 'Ketua',
        'namakandidat' => 'habibi',
        'foto'         => '',
        'visi'         => 'Menjadikan OSIS wadah pengembangan kepemimpinan, kreativitas, dan prestasi siswa.',
        'misi'         => "1. Mengadakan pelatihan kepemimpinan dan organisasi.\n2. Mendukung event akademik maupun non-akademik siswa.\n3. Menjalin komunikasi terbuka antara siswa dan pihak sekolah.",
    ],
    [
        'idkandidat'   => 4,
        'idkategori'   => 2,
        'namakategori' => 'Wakil Ketua',
        'namakandidat' => 'juwanda',
        'foto'         => '',
        'visi'         => 'Mendorong partisipasi aktif seluruh siswa dalam kegiatan positif dan tertib.',
        'misi'         => "1. Membantu koordinasi program kerja antar seksi bidang.\n2. Menumbuhkan semangat sportivitas dan kerja sama tim.\n3. Mendukung program ketertiban dan kedisiplinan siswa.",
    ],
    [
        'idkandidat'   => 5,
        'idkategori'   => 1,
        'namakategori' => 'Ketua',
        'namakandidat' => 'kayla',
        'foto'         => '',
        'visi'         => 'Menciptakan lingkungan OSIS yang ramah, inovatif, dan responsif terhadap kebutuhan siswa.',
        'misi'         => "1. Membuka kanal saran dan evaluasi kegiatan secara rutin.\n2. Mendorong program kreatif berbasis minat dan bakat siswa.\n3. Menjaga kekompakan pengurus OSIS dan seluruh warga sekolah.",
    ],
    [
        'idkandidat'   => 6,
        'idkategori'   => 2,
        'namakategori' => 'Wakil Ketua',
        'namakandidat' => 'azkia',
        'foto'         => '',
        'visi'         => 'Menumbuhkan budaya peduli, berakhlak, dan berdaya saing di kalangan siswa.',
        'misi'         => "1. Mendukung penuh pelaksanaan agenda kerja OSIS.\n2. Menggalakkan kegiatan sosial, literasi, dan kebersihan.\n3. Menjadi penghubung aspirasi yang ramah dan solutif.",
    ],
];

$rawKandidat = [];
if (!empty($kandidats) && is_array($kandidats)) {
    $rawKandidat = $kandidats;
} elseif (!empty($kandidat) && is_array($kandidat)) {
    $rawKandidat = $kandidat;
} elseif (isset($koneksi) && ($koneksi instanceof mysqli)) {
    $resKat = $koneksi->query("SELECT idkategori, namakategori FROM kategori");
    if ($resKat) {
        while ($rk = $resKat->fetch_assoc()) {
            $dataKategoriMap[(int) ($rk['idkategori'] ?? 0)] = (string) ($rk['namakategori'] ?? '');
        }
    }

    $resKan = $koneksi->query(
        "SELECT k.idkandidat, k.idkategori, k.namakandidat, k.foto, k.visi, k.misi, kat.namakategori
         FROM kandidat k
         LEFT JOIN kategori kat ON k.idkategori = kat.idkategori
         ORDER BY k.idkandidat ASC"
    );
    if ($resKan) {
        while ($row = $resKan->fetch_assoc()) {
            $rawKandidat[] = $row;
        }
    }
    if (empty($rawKandidat)) {
        $rawKandidat = $dataKandidatAsli;
    }
} else {
    $rawKandidat = $dataKandidatAsli;
}

$daftarKetua = [];
$daftarWakil = [];
$daftarLainnya = [];

foreach ($rawKandidat as $row) {
    $idKan = (int) ($row['idkandidat'] ?? $row['id'] ?? 0);
    $idKat = (int) ($row['idkategori'] ?? 0);
    $namaKat = trim((string) ($row['namakategori'] ?? ''));
    if ($namaKat === '' && isset($dataKategoriMap[$idKat])) {
        $namaKat = $dataKategoriMap[$idKat];
    }
    if ($namaKat === '') {
        $namaKat = '-';
    }

    $namaKan = trim((string) ($row['namakandidat'] ?? $row['nama'] ?? '-'));
    $fotoFile = trim((string) ($row['foto'] ?? ''));
    $fotoPath = $fotoFile !== '' ? 'assets/images/kandidat/' . basename($fotoFile) : '';
    $fotoAda  = $fotoPath !== '' && is_file(dirname(__DIR__, 2) . '/' . $fotoPath);

    $visiRaw = trim((string) ($row['visi'] ?? ''));
    $misiRaw = trim((string) ($row['misi'] ?? ''));

    // Jika di database masih berisi placeholder singkat 'visi'/'misi' atau kosong, beri isi yang informatif
    if ($visiRaw === '' || strtolower($visiRaw) === 'visi') {
        $visiRaw = 'Mewujudkan OSIS Nurul yang aktif, aspiratif, dan berintegritas tinggi.';
    }
    if ($misiRaw === '' || strtolower($misiRaw) === 'misi') {
        $misiRaw = "1. Menampung dan menyalurkan aspirasi siswa.\n2. Menjalankan program kerja OSIS secara transparan.\n3. Mendorong kegiatan siswa yang kreatif dan berprestasi.";
    }

    $item = [
        'idkandidat'   => $idKan,
        'idkategori'   => $idKat,
        'namakategori' => $namaKat,
        'namakandidat' => $namaKan,
        'foto_path'    => $fotoPath,
        'foto_ada'     => $fotoAda,
        'visi'         => $visiRaw,
        'misi'         => $misiRaw,
    ];

    $katLower = strtolower($namaKat);
    if (str_contains($katLower, 'wakil')) {
        $daftarWakil[] = $item;
    } elseif (str_contains($katLower, 'ketua')) {
        $daftarKetua[] = $item;
    } else {
        $daftarLainnya[] = $item;
    }
}

$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);
?>

<style>
html, body {
    height: 100%;
    margin: 0;
}

/* Navbar tetap diam di atas, lembar konten yang menggulir */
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

.kandidat-toolbar-top {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    margin-bottom: 16px;
}

.kandidat-card {
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
    overflow: hidden;
    margin-bottom: 22px;
}

.kandidat-card:last-child {
    margin-bottom: 0;
}

.kandidat-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e6eefb;
}

.kandidat-card-title {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--home-navy);
    font-size: 16.5px;
    font-weight: 700;
    line-height: 1.35;
    margin: 0;
}

.btn-tambah-kandidat {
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

.btn-tambah-kandidat:hover {
    background: var(--home-blue-dark);
    transform: translateY(-1px);
    text-decoration: none;
}

.kandidat-table-wrap {
    width: 100%;
    overflow-x: auto;
    padding: 18px 24px 22px;
}

.kandidat-table {
    width: 100%;
    min-width: 820px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 14px;
    line-height: 1.45;
    color: #334e68;
}

.kandidat-table thead th {
    background: #f4f8ff;
    color: var(--home-navy);
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 12px 15px;
    border-top: 1px solid var(--home-border);
    border-bottom: 1px solid var(--home-border);
    border-left: 1px solid #e6eefb;
    text-align: left;
    white-space: nowrap;
}

.kandidat-table thead th:last-child {
    border-right: 1px solid #e6eefb;
    text-align: center;
}

.kandidat-table tbody td {
    padding: 13px 15px;
    font-size: 14px;
    border-bottom: 1px solid #edf2f9;
    border-left: 1px solid #f1f5f9;
    vertical-align: middle;
}

.kandidat-table tbody td:last-child {
    border-right: 1px solid #f1f5f9;
}

.kandidat-table tbody tr:hover td {
    background: #f8fbff;
}

.kandidat-foto-box {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    object-fit: cover;
    border: 1px solid var(--home-border);
    background: var(--home-blue-soft);
    color: var(--home-blue);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.vm-text {
    max-width: 260px;
    white-space: pre-line;
    font-size: 13px;
    line-height: 1.5;
    color: #334e68;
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

.kandidat-alert {
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 16px;
    font-size: 13.5px;
    font-weight: 600;
}

.kandidat-alert-ok {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
}

.kandidat-alert-err {
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
}

.table-empty {
    padding: 28px 14px !important;
    text-align: center;
    font-size: 14px;
    color: var(--home-muted);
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
    .kandidat-table-wrap {
        padding: 14px;
    }
}
</style>

<?php
$renderTabelKandidat = static function (array $items, string $judul, string $iconClass, string $labelKosong): void {
?>
    <div class="kandidat-card">
        <div class="kandidat-card-top">
            <h2 class="kandidat-card-title">
                <i class="<?= htmlspecialchars($iconClass, ENT_QUOTES, 'UTF-8') ?>" style="color:#2563eb;"></i>
                <?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') ?>
            </h2>
        </div>

        <div class="kandidat-table-wrap">
            <table class="kandidat-table">
                <thead>
                    <tr>
                        <th style="width:55px;">No.</th>
                        <th style="width:75px;">Foto</th>
                        <th style="width:180px;">Nama Kandidat</th>
                        <th>Visi</th>
                        <th>Misi</th>
                        <th style="width:135px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="6" class="table-empty">
                                <?= htmlspecialchars($labelKosong, ENT_QUOTES, 'UTF-8') ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($items as $index => $item): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?php if ($item['foto_ada']): ?>
                                        <img src="<?= htmlspecialchars($item['foto_path'], ENT_QUOTES, 'UTF-8') ?>"
                                             alt="<?= htmlspecialchars($item['namakandidat'], ENT_QUOTES, 'UTF-8') ?>"
                                             class="kandidat-foto-box">
                                    <?php else: ?>
                                        <span class="kandidat-foto-box">
                                            <i class="fas fa-user-tie"></i>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($item['namakandidat'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><div class="vm-text"><?= htmlspecialchars($item['visi'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td><div class="vm-text"><?= htmlspecialchars($item['misi'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td class="aksi-cell">
                                    <div class="aksi-group">
                                        <a href="index.php?halaman=showkandidat&id=<?= (int) $item['idkandidat'] ?>"
                                           class="btn-aksi btn-aksi-view" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="index.php?halaman=editkandidat&id=<?= (int) $item['idkandidat'] ?>"
                                           class="btn-aksi btn-aksi-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="index.php?halaman=hapuskandidat&id=<?= (int) $item['idkandidat'] ?>"
                                              method="POST" style="display:inline-flex;margin:0;"
                                              onsubmit="return confirm('Yakin ingin menghapus data kandidat ini?')">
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
<?php
};
?>

<div class="admin-kandidat-layout">
    <?php require dirname(__DIR__) . '/component/user/sidebaradmin.php'; ?>

    <main class="kandidat-main-area">
        <div class="kandidat-page-head">
            <h1>Data Kandidat</h1>
            <p>Kelola data kandidat Ketua dan Wakil Ketua beserta visi dan misi E-Voting OSIS Nurul.</p>
        </div>

        <?php if (!empty($flash['success'])): ?>
            <div class="kandidat-alert kandidat-alert-ok">
                <i class="fas fa-check-circle mr-2"></i>
                <?= htmlspecialchars($flash['success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($flash['error'])): ?>
            <div class="kandidat-alert kandidat-alert-err">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($flash['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="kandidat-toolbar-top">
            <a href="index.php?halaman=createkandidat" class="btn-tambah-kandidat">
                <i class="fas fa-plus"></i>
                <span>Tambah Kandidat</span>
            </a>
        </div>

        <?php
        $renderTabelKandidat(
            $daftarKetua,
            'Kandidat Ketua',
            'fas fa-user-shield',
            'Belum ada data kandidat Ketua.'
        );

        $renderTabelKandidat(
            $daftarWakil,
            'Kandidat Wakil Ketua',
            'fas fa-user-friends',
            'Belum ada data kandidat Wakil Ketua.'
        );

        if (!empty($daftarLainnya)) {
            $renderTabelKandidat(
                $daftarLainnya,
                'Kandidat Kategori Lainnya',
                'fas fa-users',
                'Belum ada data kandidat kategori lainnya.'
            );
        }
        ?>
    </main>
</div>

<?php
require dirname(__DIR__) . '/component/user/footer.php';
require dirname(__DIR__) . '/component/footerjs.php';
?>