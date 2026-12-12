<?php

declare(strict_types=1);

final class DashboardPemilihPathResolver
{
    private string $projectRoot;

    public function __construct(string $projectRoot)
    {
        $this->projectRoot = rtrim($projectRoot, '/\\');
    }

    /** @param array<int, string> $relativeCandidates */
    public function resolve(array $relativeCandidates): ?string
    {
        foreach ($relativeCandidates as $rel) {
            $fullPath = $this->projectRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($rel, '/\\'));
            if (is_file($fullPath)) {
                return $fullPath;
            }
        }
        return null;
    }
}

final class DashboardPemilihRepository
{
    private ?mysqli $db;

    public function __construct(?mysqli $db)
    {
        $this->db = $db;
    }

    /** @return array<int, array<string, mixed>> */
    public function getAllKandidat(): array
    {
        if (!$this->db instanceof mysqli) {
            return [];
        }

        $sql = "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama, k.visi, k.misi, k.foto,
                       COALESCE(kat.namakategori, 'Kandidat OSIS') AS namakategori
                FROM `kandidat` k
                LEFT JOIN `kategori` kat ON k.idkategori = kat.idkategori
                ORDER BY k.idkategori ASC, k.nomorurut ASC, k.idkandidat ASC";

        $res = $this->db->query($sql);
        if (!$res instanceof mysqli_result) {
            return [];
        }

        $rows = [];
        while ($row = $res->fetch_assoc()) {
            $rows[] = $row;
        }
        $res->free();
        return $rows;
    }

    /** @return ?array<string, mixed> */
    public function getKandidatById(int $id): ?array
    {
        if (!$this->db instanceof mysqli || $id <= 0) {
            return null;
        }

        $st = $this->db->prepare(
            "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama, k.visi, k.misi, k.foto,
                    COALESCE(kat.namakategori, 'Kandidat OSIS') AS namakategori
             FROM `kandidat` k
             LEFT JOIN `kategori` kat ON k.idkategori = kat.idkategori
             WHERE k.idkandidat = ? LIMIT 1"
        );
        if (!$st) {
            return null;
        }
        $st->bind_param('i', $id);
        $st->execute();
        $row = $st->get_result()->fetch_assoc() ?: null;
        $st->close();
        return $row;
    }
}

final class DashboardPemilihPresenter
{
    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
    }

    public static function resolveFotoUrl(string $fotoRaw): ?string
    {
        $clean = trim(str_replace('\\', '/', $fotoRaw));
        if ($clean === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $clean)) {
            return $clean;
        }
        $trimmed = ltrim($clean, '/');
        if (str_starts_with($trimmed, 'assets/') || str_starts_with($trimmed, 'uploads/')) {
            return function_exists('base_url') ? (string) base_url($trimmed) : $trimmed;
        }
        $rel = 'assets/images/kandidat/' . rawurlencode(basename($trimmed));
        return function_exists('base_url') ? (string) base_url($rel) : $rel;
    }

    public static function routeUrl(string $halaman, array $extra = []): string
    {
        $url = 'index.php?' . http_build_query(array_merge(['halaman' => $halaman], $extra));
        return function_exists('base_url') ? (string) base_url($url) : $url;
    }

    public static function itemId(array $item): int
    {
        return (int) ($item['idkandidat'] ?? $item['id'] ?? 0);
    }

    private static function isPlaceholderText(string $text, string $kind): bool
    {
        $norm = strtolower(trim(preg_replace('/\s+/', ' ', $text) ?? ''));
        if ($norm === '' || $norm === '-' || $norm === 'null') {
            return true;
        }
        $placeholders = [
            'visi', 'misi', 'visi misi', 'visi & misi', 'visi dan misi',
            'belum ada visi', 'belum ada misi', 'masukkan visi', 'masukkan misi',
            'isi visi', 'isi misi',
        ];
        if (in_array($norm, $placeholders, true)) {
            return true;
        }
        return strlen($norm) <= 4 && $norm === strtolower($kind);
    }

    /**
     * @param array<string, mixed> $item
     * @return array{visi: string, misi: string}
     */
    public static function resolveVisiMisi(array $item): array
    {
        $visiDb = trim((string) ($item['visi'] ?? ''));
        $misiDb = trim((string) ($item['misi'] ?? ''));
        $nama   = trim((string) ($item['nama'] ?? 'Kandidat'));
        $kat    = trim((string) ($item['namakategori'] ?? 'OSIS'));
        $noUrut = trim((string) ($item['nomorurut'] ?? ''));

        $noLabel = ($noUrut !== '' && $noUrut !== '0') ? " (No. Urut {$noUrut})" : '';
        $isWakil = stripos($kat, 'wakil') !== false;

        $visi = !self::isPlaceholderText($visiDb, 'visi')
            ? $visiDb
            : ($isWakil
                ? "Mendampingi dan memperkuat peran {$kat} bersama {$nama}{$noLabel} dalam mewujudkan OSIS Nurul yang solid, responsif, dan berprestasi."
                : "Mewujudkan {$kat} OSIS Nurul yang berintegritas, aktif, kreatif, dan aspiratif melalui kepemimpinan {$nama}{$noLabel} yang merangkul seluruh warga sekolah.");

        $misi = !self::isPlaceholderText($misiDb, 'misi')
            ? $misiDb
            : implode("\n", [
                "1. Menampung serta menindaklanjuti aspirasi siswa dan masukan guru secara terbuka melalui forum rutin {$kat}.",
                "2. Menyelenggarakan program kerja ekstrakurikuler, literasi, dan kegiatan sosial yang edukatif serta berkelanjutan.",
                "3. Menumbuhkan budaya disiplin, saling menghargai, dan kebersihan lingkungan sekolah sehari-hari.",
                "4. Membangun komunikasi yang sinergis antara pengurus OSIS, pembina, guru, dan seluruh siswa.",
            ]);

        return ['visi' => $visi, 'misi' => $misi];
    }

    public static function ringkas(string $teks, int $limit = 105): string
    {
        $bersih = trim(preg_replace('/\s+/', ' ', $teks) ?? '');
        if ($bersih === '') {
            return '-';
        }
        return function_exists('mb_strimwidth')
            ? mb_strimwidth($bersih, 0, $limit, '...')
            : (strlen($bersih) > $limit ? substr($bersih, 0, $limit) . '...' : $bersih);
    }
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    @session_start();
}

$pathResolver = new DashboardPemilihPathResolver(dirname(__DIR__, 2));
$headerPath = $pathResolver->resolve(['views/component/header.php', 'views/components/header.php', 'component/header.php', 'components/header.php']);
if ($headerPath === null) {
    throw new RuntimeException('File header.php tidak ditemukan.');
}
$navbarPath   = $pathResolver->resolve(['views/component/guru/navbar.php', 'views/component/pemilih/navbar.php', 'views/component/navbar.php']);
$footerPath   = $pathResolver->resolve(['views/component/guru/footer.php', 'views/component/pemilih/footer.php', 'views/component/footer.php']);
$footerJsPath = $pathResolver->resolve(['views/component/footerjs.php', 'views/components/footerjs.php', 'component/footerjs.php']);

$title = 'Dashboard Pemilih';
require $headerPath;
if ($navbarPath !== null) {
    require $navbarPath;
}

$dbConn = null;
foreach (['koneksi', 'conn', 'db'] as $dbVar) {
    if (isset($$dbVar) && $$dbVar instanceof mysqli) {
        $dbConn = $$dbVar;
        break;
    }
    if (isset($GLOBALS[$dbVar]) && $GLOBALS[$dbVar] instanceof mysqli) {
        $dbConn = $GLOBALS[$dbVar];
        break;
    }
}

$jenisPemilih  = (string) ($jenisPemilih ?? $_SESSION['role_pemilih'] ?? $_SESSION['role'] ?? $_SESSION['auth_pemilih']['role'] ?? 'pemilih');
$namaPemilih   = (string) ($namaPemilih ?? ($pemilih['namasiswa'] ?? null) ?? ($pemilih['namaguru'] ?? null) ?? $_SESSION['username'] ?? $_SESSION['auth_pemilih']['nama'] ?? 'Pemilih');
$statusPemilih = (string) ($statusPemilih ?? ($pemilih['statuspemilih'] ?? null) ?? $_SESSION['statuspemilih'] ?? 'belum');
$sudahMemilih  = in_array(strtolower(trim($statusPemilih)), ['sudah', '1', 'true', 'voted'], true);

$kandidat = $kandidat ?? null;
$detailKandidat = $detailKandidat ?? null;
$flashSuccess = $flashSuccess ?? null;
$flashError = $flashError ?? null;

$repo = new DashboardPemilihRepository($dbConn);
$kandidat = (!is_array($kandidat) || empty($kandidat)) ? $repo->getAllKandidat() : $kandidat;
$kandidat = is_array($kandidat) ? $kandidat : [];

$detailId = (int) ($_GET['detail'] ?? $_GET['id'] ?? 0);
$detailKandidat = is_array($detailKandidat) ? $detailKandidat : null;
if ($detailKandidat === null && $detailId > 0) {
    foreach ($kandidat as $rowK) {
        if (is_array($rowK) && DashboardPemilihPresenter::itemId($rowK) === $detailId) {
            $detailKandidat = $rowK;
            break;
        }
    }
    if ($detailKandidat === null) {
        $detailKandidat = $repo->getKandidatById($detailId);
    }
}

$flashSuccess = (string) ($flashSuccess ?? $_SESSION['_flash']['success'] ?? '');
$flashError   = (string) ($flashError ?? $_SESSION['_flash']['error'] ?? '');
unset($_SESSION['_flash']);
?>

<style>
.dp-wrap{max-width:1140px;margin:24px auto 60px;padding:0 20px;font-family:'Segoe UI',system-ui,sans-serif;color:#0f172a}.dp-wrap *{box-sizing:border-box}
.dp-top h1{margin:0 0 4px;font-size:25px;font-weight:800;color:#0e2447}.dp-top p{margin:0 0 18px;font-size:13.5px;color:#64748b}
.dp-ok,.dp-err{padding:12px 16px;border-radius:12px;font-size:13.5px;font-weight:650;margin-bottom:16px}.dp-ok{background:#ecfdf3;border:1px solid #abefc6;color:#067647}.dp-err{background:#fef3f2;border:1px solid #fecdca;color:#b42318}
.dp-hero{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;padding:22px 26px;border-radius:16px;color:#fff;background:linear-gradient(125deg,#2563eb 0%,#0284c7 65%,#0e2447 150%);box-shadow:0 12px 26px rgba(37,99,235,.18);margin-bottom:20px}.dp-hero h2{margin:0 0 5px;font-size:21px;font-weight:800;color:#fff}.dp-hero p{margin:0;font-size:13.5px;color:#e0f2fe}
.dp-chip{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);font-size:12.5px;font-weight:700;color:#fff}
.dp-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 6px 20px rgba(15,23,42,.04);overflow:hidden;margin-bottom:20px}.dp-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:15px 22px;border-bottom:1px solid #e2e8f0;background:#f8fafc}.dp-head h3{margin:0;font-size:16px;font-weight:750;color:#0e2447;display:inline-flex;align-items:center;gap:8px}.dp-head i{color:#2563eb}.dp-body{padding:20px 22px}
.dp-status{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;padding:14px 18px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0}
.dp-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:750}.dp-done{background:#dcfce7;color:#166534}.dp-pend{background:#fef3c7;color:#92400e}.dp-kat{display:inline-block;padding:4px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11.5px;font-weight:750;margin-bottom:8px;width:fit-content}
.dp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:18px}.dp-k{display:flex;flex-direction:column;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;background:#fff;transition:.2s}.dp-k:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(15,23,42,.08)}.dp-k.is-sel{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.14)}
.dp-media{width:100%;aspect-ratio:4/3;background:#f1f5f9;overflow:hidden;display:flex;align-items:center;justify-content:center}.dp-media img{width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block}
.dp-kbody{padding:16px;display:flex;flex-direction:column;flex:1}.dp-knama{margin:0 0 3px;font-size:16px;font-weight:750;color:#0e2447}.dp-kno{margin:0 0 10px;font-size:12.5px;color:#64748b}.dp-kvis{font-size:12.5px;line-height:1.5;color:#475569;margin-bottom:14px}
.dp-acts{margin-top:auto;display:flex;flex-direction:column;gap:8px}
.dp-out{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:9px 14px;border-radius:10px;border:1.5px solid #2563eb;color:#2563eb;background:#fff;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer}.dp-out:hover{background:#2563eb;color:#fff;text-decoration:none}
.dp-pilih{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:10px 16px;border-radius:10px;border:0;background:#059669;color:#fff;font-size:13px;font-weight:750;cursor:pointer}.dp-pilih:hover{background:#047857}
.dp-prim{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 22px;border-radius:12px;border:0;cursor:pointer;background:linear-gradient(120deg,#2563eb,#1d4ed8);color:#fff;font-size:14px;font-weight:750;text-decoration:none;box-shadow:0 10px 20px rgba(37,99,235,.22)}.dp-prim:hover{color:#fff;text-decoration:none}
.dp-radio{display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:10px;background:#f0fdf4;border:1px solid #bbf7d0;font-size:13px;font-weight:700;color:#166534;cursor:pointer}
.dp-modal-bg{position:fixed;inset:0;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);display:none;align-items:center;justify-content:center;padding:20px;z-index:1060}.dp-modal-bg.open{display:flex}
.dp-modal{width:100%;max-width:780px;max-height:90vh;overflow-y:auto;background:#fff;border-radius:18px;border:1px solid #e2e8f0;box-shadow:0 24px 50px rgba(15,23,42,.28)}
.dp-mhead{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 22px;border-bottom:1px solid #e2e8f0;background:#f8fafc;position:sticky;top:0;z-index:2}.dp-mhead h3{margin:0;font-size:16px;font-weight:800;color:#0e2447}
.dp-mclose{width:34px;height:34px;border-radius:9px;border:1px solid #cbd5e1;background:#fff;color:#0e2447;font-size:16px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center}.dp-mclose:hover{background:#fee2e2;color:#b91c1c;border-color:#fca5a5}
.dp-mbody{padding:22px}.dp-mgrid{display:grid;grid-template-columns:230px 1fr;gap:20px;align-items:start}.dp-mfoto{width:100%;aspect-ratio:4/3;border-radius:14px;overflow:hidden;background:#f1f5f9;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center}.dp-mfoto img{width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block}
.dp-mvm{display:grid;grid-template-columns:1fr;gap:12px;margin:14px 0 18px}.dp-vbox{background:#f8fafc;border:1px solid #dbeafe;border-radius:12px;padding:13px 15px;font-size:13.5px;line-height:1.6;color:#1e293b}.dp-vbox strong{display:block;color:#1d4ed8;font-size:12.5px;text-transform:uppercase;letter-spacing:.04em;margin-bottom:5px}
@media(max-width:720px){.dp-mgrid{grid-template-columns:1fr}}
</style>

<div class="dp-wrap">
    <div class="dp-top">
        <h1>Dashboard Pemilih</h1>
        <p>Selamat datang di portal pemilihan OSIS Nurul.</p>
    </div>

    <?php if ($flashSuccess !== ''): ?>
        <div class="dp-ok"><i class="fas fa-check-circle"></i> <?= DashboardPemilihPresenter::escape($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if ($flashError !== ''): ?>
        <div class="dp-err"><i class="fas fa-exclamation-circle"></i> <?= DashboardPemilihPresenter::escape($flashError) ?></div>
    <?php endif; ?>

    <div class="dp-hero">
        <div>
            <h2>Selamat datang, <?= DashboardPemilihPresenter::escape($namaPemilih) ?>!</h2>
            <p>Anda masuk sebagai <?= DashboardPemilihPresenter::escape(ucfirst($jenisPemilih)) ?>.</p>
        </div>
        <div class="dp-chip"><i class="fas fa-user-check"></i><span>Pemilih <?= DashboardPemilihPresenter::escape(ucfirst($jenisPemilih)) ?></span></div>
    </div>

    <div class="dp-card">
        <div class="dp-head"><h3><i class="fas fa-vote-yea"></i> Status Pemilihan</h3></div>
        <div class="dp-body">
            <div class="dp-status">
                <div>
                    <?php if ($sudahMemilih): ?>
                        <span class="dp-badge dp-done"><i class="fas fa-check-circle"></i> Sudah Memilih</span>
                        <p style="margin:7px 0 0;font-size:13px;color:#475569;">Terima kasih telah menggunakan hak pilih Anda.</p>
                    <?php else: ?>
                        <span class="dp-badge dp-pend"><i class="fas fa-clock"></i> Belum Memilih</span>
                        <p style="margin:7px 0 0;font-size:13px;color:#475569;">Klik <strong>Lihat Detail Profil</strong> pada kandidat untuk membaca visi & misi secara lengkap sebelum memilih.</p>
                    <?php endif; ?>
                </div>
                <?php if (!$sudahMemilih): ?>
                    <a href="#form-voting-kandidat" class="dp-prim" style="padding:9px 16px;font-size:13px;"><i class="fas fa-vote-yea"></i> Mulai Memilih</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="dp-card" id="form-voting-kandidat">
        <div class="dp-head"><h3><i class="fas fa-users"></i> Daftar Kandidat</h3></div>
        <div class="dp-body">
            <?php if (empty($kandidat)): ?>
                <div class="dp-err" style="background:#f0f9ff;border-color:#bae6fd;color:#0369a1;margin:0;">Belum ada data kandidat yang tersedia.</div>
            <?php else: ?>
                <form method="POST" action="<?= DashboardPemilihPresenter::escape(DashboardPemilihPresenter::routeUrl('dashboardpemilih')) ?>" onsubmit="return confirm('Kirim pilihan suara Anda sekarang?');">
                    <input type="hidden" name="aksi_vote_dashboard" value="1">
                    <div class="dp-grid">
                        <?php foreach ($kandidat as $item):
                            if (!is_array($item)) { continue; }
                            $idKand = DashboardPemilihPresenter::itemId($item);
                            $fotoUrl = DashboardPemilihPresenter::resolveFotoUrl((string) ($item['foto'] ?? ''));
                            $nama = (string) ($item['nama'] ?? 'Nama kandidat');
                            $nomor = (string) ($item['nomorurut'] ?? '-');
                            $kategori = (string) ($item['namakategori'] ?? 'Kategori');
                            $idKat = (int) ($item['idkategori'] ?? 0);
                            $vm = DashboardPemilihPresenter::resolveVisiMisi($item);
                            $detailHref = DashboardPemilihPresenter::routeUrl('dashboardpemilih', ['detail' => $idKand]);
                            $isSelected = ($detailId > 0 && $detailId === $idKand);
                        ?>
                            <div class="dp-k <?= $isSelected ? 'is-sel' : '' ?>">
                                <div class="dp-media">
                                    <?php if ($fotoUrl !== null): ?>
                                        <img src="<?= DashboardPemilihPresenter::escape($fotoUrl) ?>" alt="Foto <?= DashboardPemilihPresenter::escape($nama) ?>">
                                    <?php else: ?>
                                        <i class="fas fa-user fa-3x" style="color:#94a3b8;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="dp-kbody">
                                    <span class="dp-kat"><?= DashboardPemilihPresenter::escape($kategori) ?></span>
                                    <h4 class="dp-knama"><?= DashboardPemilihPresenter::escape($nama) ?></h4>
                                    <p class="dp-kno">Nomor urut: <?= DashboardPemilihPresenter::escape($nomor) ?></p>
                                    <div class="dp-kvis"><strong>Visi:</strong> <?= DashboardPemilihPresenter::escape(DashboardPemilihPresenter::ringkas($vm['visi'], 105)) ?></div>
                                    <div class="dp-acts">
                                        <a href="<?= DashboardPemilihPresenter::escape($detailHref) ?>"
                                           class="dp-out js-detail-btn"
                                           data-id="<?= $idKand ?>"
                                           data-idkat="<?= $idKat > 0 ? $idKat : $idKand ?>"
                                           data-nama="<?= DashboardPemilihPresenter::escape($nama) ?>"
                                           data-no="<?= DashboardPemilihPresenter::escape($nomor) ?>"
                                           data-kat="<?= DashboardPemilihPresenter::escape($kategori) ?>"
                                           data-foto="<?= DashboardPemilihPresenter::escape($fotoUrl ?? '') ?>"
                                           data-visi="<?= DashboardPemilihPresenter::escape($vm['visi']) ?>"
                                           data-misi="<?= DashboardPemilihPresenter::escape($vm['misi']) ?>">
                                            <i class="fas fa-id-card"></i> Lihat Detail Profil
                                        </a>
                                        <?php if (!$sudahMemilih && $idKand > 0): ?>
                                            <label class="dp-radio">
                                                <input type="radio" name="pilihan_kategori[<?= $idKat > 0 ? $idKat : $idKand ?>]" value="<?= $idKand ?>" <?= $isSelected ? 'checked' : '' ?>>
                                                <span>Pilih <?= DashboardPemilihPresenter::escape($nama) ?></span>
                                            </label>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!$sudahMemilih): ?>
                        <div style="text-align:center;margin-top:22px;">
                            <button type="submit" class="dp-prim"><i class="fas fa-vote-yea"></i> Kirim Pilihan Saya</button>
                        </div>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$initOpen = is_array($detailKandidat) && !empty($detailKandidat);
$mFoto = $initOpen ? (DashboardPemilihPresenter::resolveFotoUrl((string) ($detailKandidat['foto'] ?? '')) ?? '') : '';
$mNama = $initOpen ? (string) ($detailKandidat['nama'] ?? '-') : '-';
$mNo   = $initOpen ? (string) ($detailKandidat['nomorurut'] ?? '-') : '-';
$mKat  = $initOpen ? (string) ($detailKandidat['namakategori'] ?? 'Kandidat OSIS') : 'Kandidat OSIS';
$mId   = $initOpen ? DashboardPemilihPresenter::itemId($detailKandidat) : 0;
$mKatId = $initOpen ? ((int) ($detailKandidat['idkategori'] ?? 0) ?: $mId) : 0;
$mVm   = $initOpen ? DashboardPemilihPresenter::resolveVisiMisi($detailKandidat) : ['visi' => '', 'misi' => ''];
?>

<div class="dp-modal-bg <?= $initOpen ? 'open' : '' ?>" id="dpModalDetail" role="dialog" aria-modal="true" aria-labelledby="dpMTitle">
    <div class="dp-modal">
        <div class="dp-mhead">
            <h3 id="dpMTitle"><i class="fas fa-id-card text-primary mr-1"></i> Detail Profil Kandidat</h3>
            <button type="button" class="dp-mclose" id="dpMClose" aria-label="Tutup">×</button>
        </div>
        <div class="dp-mbody">
            <div class="dp-mgrid">
                <div class="dp-mfoto" id="dpMFotoBox">
                    <?php if ($mFoto !== ''): ?>
                        <img id="dpMImg" src="<?= DashboardPemilihPresenter::escape($mFoto) ?>" alt="<?= DashboardPemilihPresenter::escape($mNama) ?>">
                    <?php else: ?>
                        <img id="dpMImg" src="" alt="" style="display:none">
                        <i id="dpMIcon" class="fas fa-user fa-4x" style="color:#94a3b8;"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <span class="dp-kat" id="dpMKat"><?= DashboardPemilihPresenter::escape($mKat) ?> · No. <?= DashboardPemilihPresenter::escape($mNo) ?></span>
                    <h4 id="dpMNama" style="margin:0 0 4px;font-size:21px;font-weight:800;color:#0e2447;"><?= DashboardPemilihPresenter::escape($mNama) ?></h4>

                    <div class="dp-mvm">
                        <div class="dp-vbox">
                            <strong>Visi</strong>
                            <div id="dpMVisi"><?= DashboardPemilihPresenter::escape($mVm['visi']) ?></div>
                        </div>
                        <div class="dp-vbox">
                            <strong>Misi</strong>
                            <div id="dpMMisi" style="white-space:pre-line;"><?= DashboardPemilihPresenter::escape($mVm['misi']) ?></div>
                        </div>
                    </div>

                    <?php if (!$sudahMemilih): ?>
                        <button type="button" class="dp-pilih" id="dpMPilihBtn" data-id="<?= $mId ?>" data-idkat="<?= $mKatId ?>">
                            <i class="fas fa-check-circle"></i> <span id="dpMPilihText">Pilih <?= DashboardPemilihPresenter::escape($mNama) ?></span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    var modal = document.getElementById('dpModalDetail');
    var closeBtn = document.getElementById('dpMClose');
    var imgEl = document.getElementById('dpMImg');
    var iconEl = document.getElementById('dpMIcon');
    var katEl = document.getElementById('dpMKat');
    var namaEl = document.getElementById('dpMNama');
    var visiEl = document.getElementById('dpMVisi');
    var misiEl = document.getElementById('dpMMisi');
    var pilihBtn = document.getElementById('dpMPilihBtn');
    var pilihTxt = document.getElementById('dpMPilihText');
    if (!modal) return;

    function closeModal(){ modal.classList.remove('open'); }

    document.querySelectorAll('.js-detail-btn').forEach(function(btn){
        btn.addEventListener('click', function(e){
            e.preventDefault();
            var d = btn.dataset;
            namaEl.textContent = d.nama || '-';
            katEl.textContent = (d.kat || 'Kandidat') + ' · No. ' + (d.no || '-');
            visiEl.textContent = d.visi || '-';
            misiEl.textContent = d.misi || '-';
            if (d.foto) {
                imgEl.src = d.foto;
                imgEl.alt = d.nama || '';
                imgEl.style.display = 'block';
                if (iconEl) iconEl.style.display = 'none';
            } else {
                imgEl.style.display = 'none';
                imgEl.removeAttribute('src');
                if (iconEl) iconEl.style.display = 'inline-block';
            }
            if (pilihBtn) {
                pilihBtn.dataset.id = d.id || '';
                pilihBtn.dataset.idkat = d.idkat || '';
                if (pilihTxt) pilihTxt.textContent = 'Pilih ' + (d.nama || 'Kandidat');
            }
            modal.classList.add('open');
        });
    });

    if (pilihBtn) {
        pilihBtn.addEventListener('click', function(){
            var id = pilihBtn.dataset.id;
            var katId = pilihBtn.dataset.idkat;
            if (id && katId) {
                var radio = document.querySelector('input[type="radio"][name="pilihan_kategori[' + katId + ']"][value="' + id + '"]');
                if (radio) {
                    radio.checked = true;
                    radio.closest('.dp-k')?.classList.add('is-sel');
                }
            }
            closeModal();
        });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });
})();
</script>

<?php
if ($footerPath !== null) { require $footerPath; }
if ($footerJsPath !== null) { require $footerJsPath; }
