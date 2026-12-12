<?php

declare(strict_types=1);

final class DetailKategoriLandingView
{
    public static function e(mixed $val): string
    {
        if (function_exists('escape')) {
            return (string) escape($val);
        }
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function url(string $path): string
    {
        if (function_exists('base_url')) {
            return (string) base_url($path);
        }
        return $path;
    }

    public static function resolveDb(array $vars): ?mysqli
    {
        foreach (['koneksi', 'conn', 'db'] as $k) {
            if (($vars[$k] ?? null) instanceof mysqli) {
                return $vars[$k];
            }
            if (($GLOBALS[$k] ?? null) instanceof mysqli) {
                return $GLOBALS[$k];
            }
        }
        return null;
    }

    /** @return array{kategori: ?array<string, mixed>, kandidat: array<int, array<string, mixed>>} */
    public static function load(?mysqli $db, int $id): array
    {
        if (!$db instanceof mysqli || $id <= 0) {
            return ['kategori' => null, 'kandidat' => []];
        }

        $kat = null;
        $stK = $db->prepare("SELECT idkategori, namakategori FROM `kategori` WHERE idkategori = ? LIMIT 1");
        if ($stK) {
            $stK->bind_param('i', $id);
            $stK->execute();
            $kat = $stK->get_result()->fetch_assoc() ?: null;
            $stK->close();
        }

        $list = [];
        $stC = $db->prepare(
            "SELECT idkandidat, idkategori, nomorurut, nama, visi, misi, foto
             FROM `kandidat` WHERE idkategori = ? ORDER BY nomorurut ASC, idkandidat ASC"
        );
        if ($stC) {
            $stC->bind_param('i', $id);
            $stC->execute();
            $res = $stC->get_result();
            while ($row = $res->fetch_assoc()) {
                $list[] = $row;
            }
            $stC->close();
        }

        return ['kategori' => $kat, 'kandidat' => $list];
    }

    public static function fotoUrl(string $foto): ?string
    {
        $clean = trim(str_replace('\\', '/', $foto));
        if ($clean === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $clean)) {
            return $clean;
        }
        $rel = ltrim($clean, '/');
        if (str_starts_with($rel, 'assets/') || str_starts_with($rel, 'uploads/')) {
            return self::url($rel);
        }
        return self::url('assets/images/kandidat/' . rawurlencode(basename($rel)));
    }

    public static function detailHref(array $item): string
    {
        $idK = (int) ($item['idkandidat'] ?? $item['id'] ?? 0);
        return self::url('index.php?halaman=detailkandidat&id=' . $idK);
    }
}

$pageTitle = 'Detail Kategori';
require __DIR__ . '/../component/header.php';
require __DIR__ . '/../component/landing/navbar.php';

$id = $id ?? null;
$kategori = $kategori ?? null;
$kandidat = $kandidat ?? null;

$db = DetailKategoriLandingView::resolveDb(get_defined_vars());
$idKategori = (int) ($id ?? $_GET['id'] ?? $_GET['idkategori'] ?? 0);
$data = DetailKategoriLandingView::load($db, $idKategori);

$infoKategori = is_array($kategori) ? $kategori : $data['kategori'];
$kandidatKategori = is_array($kandidat) ? $kandidat : $data['kandidat'];
$namaKategori = trim((string) ($infoKategori['namakategori'] ?? $infoKategori['nama'] ?? ''));
?>

<style>
.dk-wrap{max-width:1120px;margin:0 auto 64px;padding:32px 20px 0;font-family:'Segoe UI',system-ui,sans-serif;color:#102b50}
.dk-back{display:inline-flex;align-items:center;gap:8px;color:#2563eb!important;font-size:13.5px;font-weight:700;text-decoration:none;margin-bottom:14px}.dk-back:hover{text-decoration:underline}
.dk-head{background:#fff;border:1px solid #e2ebf6;border-radius:16px;padding:20px 24px;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;box-shadow:0 6px 20px rgba(16,43,80,.04)}
.dk-head small{display:block;font-size:11px;font-weight:850;letter-spacing:1.4px;color:#2563eb;text-transform:uppercase}.dk-head h1{margin:4px 0 0;font-size:26px;font-weight:850}.dk-cnt{background:#eaf2ff;color:#2563eb;padding:6px 14px;border-radius:999px;font-size:12.5px;font-weight:700}
.dk-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
.dk-card{background:#fff;border:1px solid #e2ebf6;border-radius:16px;overflow:hidden;box-shadow:0 8px 22px rgba(16,43,80,.05);display:flex;flex-direction:column}
.dk-thumb{position:relative;height:220px;background:#eef4ff;display:grid;place-items:center;color:#94a3b8;font-size:36px;overflow:hidden}.dk-thumb img{width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block}.dk-no{position:absolute;top:12px;left:12px;background:#fff;color:#2563eb;padding:5px 12px;border-radius:999px;font-size:11px;font-weight:800;box-shadow:0 4px 10px rgba(16,43,80,.08)}
.dk-body{padding:18px;display:flex;flex-direction:column;flex:1}.dk-body h3{margin:0 0 8px;font-size:18px;font-weight:800}.dk-body p{margin:0 0 16px;color:#64748b;font-size:13px;line-height:1.55;flex:1}
.dk-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 14px;border-radius:10px;background:#2563eb;color:#fff!important;font-size:13px;font-weight:700;text-decoration:none;transition:.16s}.dk-btn:hover{background:#1d4ed8;text-decoration:none}
.dk-empty{background:#fff;border:1px solid #e2ebf6;border-radius:16px;padding:34px;text-align:center;color:#64748b}
@media(max-width:640px){.dk-wrap{padding:22px 14px 0}.dk-head h1{font-size:22px}}
</style>

<section class="dk-wrap">
    <a href="<?= DetailKategoriLandingView::e(DetailKategoriLandingView::url('index.php?halaman=kategori')) ?>" class="dk-back">
        <i class="fas fa-arrow-left"></i><span>Kembali ke Kategori</span>
    </a>

    <div class="dk-head">
        <div>
            <small>Detail Kategori</small>
            <h1><?= DetailKategoriLandingView::e($namaKategori !== '' ? $namaKategori : 'Kategori Tidak Ditemukan') ?></h1>
        </div>
        <span class="dk-cnt"><?= count($kandidatKategori) ?> Kandidat</span>
    </div>

    <?php if (empty($kandidatKategori)): ?>
        <div class="dk-empty">Belum ada kandidat pada kategori ini.</div>
    <?php else: ?>
        <div class="dk-grid">
            <?php foreach ($kandidatKategori as $item):
                $foto = DetailKategoriLandingView::fotoUrl((string) ($item['foto'] ?? ''));
                $href = DetailKategoriLandingView::detailHref($item);
                $namaK = trim((string) ($item['nama'] ?? ''));
                $visiK = trim((string) ($item['visi'] ?? ''));
            ?>
                <article class="dk-card">
                    <div class="dk-thumb">
                        <?php if ($foto !== null): ?>
                            <img src="<?= DetailKategoriLandingView::e($foto) ?>" alt="<?= DetailKategoriLandingView::e($namaK !== '' ? $namaK : 'Kandidat') ?>">
                        <?php else: ?>
                            <i class="fas fa-user"></i>
                        <?php endif; ?>
                        <span class="dk-no">NOMOR <?= (int) ($item['nomorurut'] ?? 0) ?></span>
                    </div>
                    <div class="dk-body">
                        <h3><?= DetailKategoriLandingView::e($namaK !== '' ? $namaK : '-') ?></h3>
                        <p><?= DetailKategoriLandingView::e($visiK !== '' ? mb_strimwidth($visiK, 0, 110, '...') : 'Belum ada visi yang dicantumkan.') ?></p>
                        <a href="<?= DetailKategoriLandingView::e($href) ?>" class="dk-btn">
                            <span>Lihat Detail Profil</span><i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
require __DIR__ . '/../component/landing/footer.php';
require __DIR__ . '/../component/footerjs.php';
