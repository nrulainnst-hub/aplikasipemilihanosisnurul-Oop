<?php
$title = 'Edit Kandidat';

require dirname(__DIR__) . '/component/header.php';
require dirname(__DIR__) . '/component/user/navbar.php';

$daftarKategori = [
    ['idkategori' => 1, 'namakategori' => 'Ketua'],
    ['idkategori' => 2, 'namakategori' => 'Wakil Ketua'],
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

if (!empty($kategoris) && is_array($kategoris)) {
    $daftarKategori = $kategoris;
} elseif (!empty($kategori) && is_array($kategori) && isset($kategori[0])) {
    $daftarKategori = $kategori;
} elseif (isset($koneksi) && ($koneksi instanceof mysqli)) {
    $resKat = $koneksi->query("SELECT idkategori, namakategori FROM kategori ORDER BY idkategori ASC");
    if ($resKat && $resKat->num_rows > 0) {
        $daftarKategori = [];
        while ($rk = $resKat->fetch_assoc()) {
            $daftarKategori[] = $rk;
        }
    }
}

$idParam = (int) ($_GET['id'] ?? 1);
$kandidatDipilih = null;

if (!empty($kandidat) && is_array($kandidat) && isset($kandidat['namakandidat'])) {
    $kandidatDipilih = $kandidat;
} elseif (isset($koneksi) && ($koneksi instanceof mysqli)) {
    $stmt = $koneksi->prepare(
        "SELECT idkandidat, idkategori, namakandidat, foto, visi, misi FROM kandidat WHERE idkandidat = ? LIMIT 1"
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

$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);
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

.kandidat-form-box {
    width: 100%;
    max-width: 820px;
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(14, 36, 71, 0.05);
    overflow: hidden;
}

.kandidat-form-header {
    padding: 18px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e6eefb;
}

.kandidat-form-header h2 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--home-navy);
    display: inline-flex;
    align-items: center;
    gap: 9px;
}

.kandidat-form-body {
    padding: 24px;
}

.kandidat-field {
    margin-bottom: 18px;
}

.kandidat-field:last-child {
    margin-bottom: 0;
}

.kandidat-field label {
    display: block;
    width: 100%;
    margin-bottom: 7px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--home-navy);
}

.kandidat-field .form-control {
    display: block;
    width: 100% !important;
    max-width: 100% !important;
    padding: 11px 14px;
    border: 1.5px solid var(--home-border);
    border-radius: 10px;
    background: #f8fbff;
    color: var(--home-navy);
    font-size: 14px;
    box-shadow: none;
}

.kandidat-field input.form-control,
.kandidat-field select.form-control {
    height: 44px;
    padding: 0 14px;
}

.kandidat-field textarea.form-control {
    min-height: 105px;
    line-height: 1.5;
    resize: vertical;
}

.kandidat-field .form-control:focus {
    outline: 0;
    border-color: var(--home-blue);
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.11);
}

.foto-preview-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
}

.foto-preview-img {
    width: 56px;
    height: 56px;
    border-radius: 10px;
    object-fit: cover;
    border: 1px solid var(--home-border);
}

.kandidat-form-footer {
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

.btn-simpan-kandidat {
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

.btn-simpan-kandidat:hover {
    background: var(--home-blue-dark);
}

.kandidat-alert-err {
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 16px;
    font-size: 13.5px;
    font-weight: 600;
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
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
    .kandidat-form-body {
        padding: 16px;
    }
}
</style>

<div class="admin-kandidat-layout">
    <?php require dirname(__DIR__) . '/component/user/sidebaradmin.php'; ?>

    <main class="kandidat-main-area">
        <div class="kandidat-page-head">
            <h1>Edit Kandidat</h1>
            <p>Perbarui data kandidat, kategori, foto, serta visi dan misi.</p>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="kandidat-alert-err">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($flash['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($kandidatDipilih)): ?>
            <div class="kandidat-alert-warn">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Data kandidat tidak ditemukan.
            </div>
        <?php else:
            $idKan = (int) ($kandidatDipilih['idkandidat'] ?? 0);
            $idKatAktif = (int) ($kandidatDipilih['idkategori'] ?? 0);
            $fotoLama = trim((string) ($kandidatDipilih['foto'] ?? ''));
            $fotoPathLama = $fotoLama !== '' ? 'assets/images/kandidat/' . basename($fotoLama) : '';
            $fotoAdaLama  = $fotoPathLama !== '' && is_file(dirname(__DIR__, 2) . '/' . $fotoPathLama);

            $visiVal = trim((string) ($kandidatDipilih['visi'] ?? ''));
            $misiVal = trim((string) ($kandidatDipilih['misi'] ?? ''));
            if ($visiVal === '' || strtolower($visiVal) === 'visi') {
                $visiVal = 'Mewujudkan OSIS Nurul yang aktif, aspiratif, dan berintegritas tinggi.';
            }
            if ($misiVal === '' || strtolower($misiVal) === 'misi') {
                $misiVal = "1. Menampung dan menyalurkan aspirasi siswa.\n2. Menjalankan program kerja OSIS secara transparan.\n3. Mendorong kegiatan siswa yang kreatif dan berprestasi.";
            }
        ?>
            <div class="kandidat-form-box">
                <div class="kandidat-form-header">
                    <h2>
                        <i class="fas fa-user-edit" style="color:#2563eb;"></i>
                        Form Edit Kandidat
                    </h2>
                </div>

                <form action="index.php?halaman=updatekandidat&id=<?= $idKan ?>" method="POST" enctype="multipart/form-data">
                    <div class="kandidat-form-body">
                        <div class="kandidat-field">
                            <label for="namakandidat">Nama Kandidat</label>
                            <input id="namakandidat" type="text" name="namakandidat" class="form-control"
                                   maxlength="100"
                                   value="<?= htmlspecialchars($kandidatDipilih['namakandidat'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                   required>
                        </div>

                        <div class="kandidat-field">
                            <label for="idkategori">Kategori</label>
                            <select id="idkategori" name="idkategori" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($daftarKategori as $kat):
                                    $idKatOpsi = (int) ($kat['idkategori'] ?? 0);
                                ?>
                                    <option value="<?= $idKatOpsi ?>" <?= $idKatOpsi === $idKatAktif ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat['namakategori'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="kandidat-field">
                            <label for="foto">Foto Kandidat</label>
                            <?php if ($fotoAdaLama): ?>
                                <div class="foto-preview-row">
                                    <img src="<?= htmlspecialchars($fotoPathLama, ENT_QUOTES, 'UTF-8') ?>"
                                         alt="Foto Kandidat" class="foto-preview-img">
                                    <span style="font-size:13px;color:#5b6b84;">
                                        Foto saat ini: <?= htmlspecialchars(basename($fotoLama), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                            <input id="foto" type="file" name="foto" class="form-control" accept="image/*">
                        </div>

                        <div class="kandidat-field">
                            <label for="visi">Visi</label>
                            <textarea id="visi" name="visi" class="form-control" required><?= htmlspecialchars($visiVal, ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <div class="kandidat-field">
                            <label for="misi">Misi</label>
                            <textarea id="misi" name="misi" class="form-control" style="min-height:130px;" required><?= htmlspecialchars($misiVal, ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                    </div>

                    <div class="kandidat-form-footer">
                        <a href="index.php?halaman=kandidatadmin" class="btn-kembali-kandidat">
                            <i class="fas fa-arrow-left"></i>
                            <span>Kembali</span>
                        </a>

                        <button type="submit" class="btn-simpan-kandidat">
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