<?php

declare(strict_types=1);

final class KategoriLandingItem
{
    public readonly int $id;
    public readonly string $nama;
    public readonly int $jumlah;
    public readonly string $icon;
    public readonly string $desc;
    public readonly string $btn;
    public readonly string $url;

    public function __construct(array $raw)
    {
        $this->id = max(0, (int) ($raw['idkategori'] ?? $raw['id'] ?? 0));
        $nama = trim((string) ($raw['namakategori'] ?? $raw['nama'] ?? ''));
        $this->nama = $nama !== '' ? $nama : '-';
        $this->jumlah = max(0, (int) ($raw['jumlah_kandidat'] ?? $raw['total_kandidat'] ?? 0));

        $low = mb_strtolower($this->nama);
        $this->icon = str_contains($low, 'wakil') ? 'fa-users' : (str_contains($low, 'ketua') ? 'fa-user-tie' : 'fa-layer-group');
        $this->desc = 'Lihat kandidat ' . $low . ' dan pelajari visi serta misi mereka.';
        $this->btn = 'Lihat ' . $low;
        $this->url = base_url('index.php?halaman=detailkategori&id=' . $this->id);
    }
}

final class KategoriLandingRepo
{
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

    /** @return array<int, KategoriLandingItem> */
    public static function fetchItems(?mysqli $db, mixed $supplied): array
    {
        if (is_array($supplied) && !empty($supplied)) {
            return array_map(static fn(array $r): KategoriLandingItem => new KategoriLandingItem($r), $supplied);
        }
        if (!$db instanceof mysqli) {
            return [];
        }
        $sql = "SELECT kat.idkategori, kat.namakategori, COUNT(k.idkandidat) AS jumlah_kandidat
                FROM `kategori` kat LEFT JOIN `kandidat` k ON k.idkategori = kat.idkategori
                GROUP BY kat.idkategori, kat.namakategori ORDER BY kat.idkategori ASC";
        $res = $db->query($sql);
        if (!$res) {
            return [];
        }
        $out = [];
        while ($row = $res->fetch_assoc()) {
            $out[] = new KategoriLandingItem($row);
        }
        return $out;
    }
}

$pageTitle = 'Kategori Pemilihan';
require __DIR__ . '/../component/header.php';
require __DIR__ . '/../component/landing/navbar.php';

$db = KategoriLandingRepo::resolveDb(get_defined_vars());
$items = KategoriLandingRepo::fetchItems($db, $kategori ?? null);
?>

<style>
.k-wrap{max-width:1120px;margin:0 auto 64px;padding:36px 20px 0;font-family:'Segoe UI',system-ui,sans-serif;color:#102b50}
.k-hero{text-align:center;max-width:680px;margin:0 auto 32px}.k-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 13px;border-radius:999px;background:#eaf2ff;color:#2563eb;font-size:11px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}.k-hero h1{margin:10px 0 8px;font-size:34px;font-weight:800;line-height:1.2}.k-hero h1 span{color:#2563eb}.k-hero p{margin:0 auto 14px;color:#64748b;font-size:14.5px;line-height:1.6}.k-line{width:44px;height:4px;margin:0 auto;border-radius:999px;background:#2563eb}
.k-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:22px}
.k-card{position:relative;background:#fff;border:1px solid #e2ebf6;border-radius:18px;padding:28px 24px;box-shadow:0 8px 24px rgba(16,43,80,.05);display:flex;flex-direction:column;align-items:center;text-align:center;overflow:hidden;transition:.2s}.k-card::before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:#2563eb}.k-card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(37,99,235,.12)}
.k-ico{width:58px;height:58px;border-radius:16px;background:#eaf2ff;color:#2563eb;display:grid;place-items:center;font-size:22px;margin-bottom:16px}.k-card h2{margin:0 0 8px;font-size:21px;font-weight:800}.k-card p{margin:0 0 16px;color:#64748b;font-size:13.5px;line-height:1.55;max-width:320px}.k-pill{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:999px;background:#f1f6ff;border:1px solid #dbeafe;color:#475569;font-size:12.5px;font-weight:600;margin-bottom:20px}.k-pill strong{color:#2563eb}
.k-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:11px;background:#2563eb;color:#fff!important;font-size:13.5px;font-weight:700;text-decoration:none}.k-btn:hover{background:#1d4ed8;text-decoration:none}.k-btn.off{background:#cbd5e1;pointer-events:none}
.k-empty{background:#fff;border:1px solid #e2ebf6;border-radius:16px;padding:34px;text-align:center;color:#64748b}
@media(max-width:640px){.k-wrap{padding:24px 14px 0}.k-hero h1{font-size:26px}}
</style>

<section class="k-wrap">
    <div class="k-hero">
        <span class="k-badge"><i class="fas fa-bolt"></i> Kategori Pemilihan</span>
        <h1>Pilih <span>Kategori Kandidat</span></h1>
        <p>Kenali calon pemimpin OSIS berdasarkan kategori pemilihan. Pilih kategori untuk melihat daftar kandidat yang terdaftar.</p>
        <div class="k-line"></div>
    </div>

    <?php if (empty($items)): ?>
        <div class="k-empty">Belum ada kategori pemilihan.</div>
    <?php else: ?>
        <div class="k-grid">
            <?php foreach ($items as $it): ?>
                <article class="k-card">
                    <div class="k-ico"><i class="fas <?= escape($it->icon) ?>"></i></div>
                    <h2><?= escape($it->nama) ?></h2>
                    <p><?= escape($it->desc) ?></p>
                    <div class="k-pill"><i class="fas fa-user-friends" style="color:#2563eb"></i><span><strong><?= $it->jumlah ?></strong> kandidat terdaftar</span></div>
                    <?php if ($it->id > 0): ?>
                        <a href="<?= escape($it->url) ?>" class="k-btn"><span><?= escape($it->btn) ?></span><i class="fas fa-arrow-right"></i></a>
                    <?php else: ?>
                        <span class="k-btn off"><span><?= escape($it->btn) ?></span></span>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
require __DIR__ . '/../component/landing/footer.php';
require __DIR__ . '/../component/footerjs.php';
