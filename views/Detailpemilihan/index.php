<?php

declare(strict_types=1);

use App\Models\DetailPemilihan;

final class DetailPemilihanViewPresenter
{
    public static function e(mixed $val): string
    {
        $s = trim((string) ($val ?? ''));
        return htmlspecialchars($s !== '' ? $s : '-', ENT_QUOTES, 'UTF-8');
    }

    public static function waktu(mixed $raw): string
    {
        $s = trim((string) ($raw ?? ''));
        if ($s === '' || $s === '0000-00-00 00:00:00') {
            return '-';
        }
        $ts = strtotime($s);
        return $ts !== false ? date('d/m/Y H:i:s', $ts) : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}

$rows = $detailpemilihan ?? $detailPemilihan ?? [];
if (!is_array($rows)) {
    $rows = [];
}
if (empty($rows) && isset($koneksi) && ($koneksi instanceof mysqli)) {
    $rows = (new DetailPemilihan($koneksi))->getAll();
}

require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;height:calc(100vh - 56px);overflow:hidden;background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-shell aside,.stay-shell .main-sidebar,.stay-shell .sidebar{height:100%;overflow-y:auto;flex-shrink:0}
.stay-sheet{flex:1;min-width:0;height:100%;overflow-y:auto;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.s-head,.s-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.s-head h1{margin:0;font-size:22px;font-weight:800}.s-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.s-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
.s-top h2{margin:0;font-size:16px;font-weight:700}
.s-cnt{background:#e6efff;color:#2563eb;font-size:12px;font-weight:700;padding:4px 12px;border-radius:999px}
.s-tbl{width:100%;min-width:700px;border-collapse:collapse;font-size:13.5px}.s-tbl th,.s-tbl td{padding:11px 14px;border-bottom:1px solid #edf2f9;text-align:left;vertical-align:middle}
.s-tbl th{background:#f4f8ff;font-size:12px;text-transform:uppercase;border-top:1px solid #d7e5fb}
.s-pill{display:inline-block;padding:4px 10px;border-radius:7px;background:#e6efff;color:#1d4ed8;font-size:12px;font-weight:700}
@media(max-width:768px){.stay-shell{flex-direction:column;height:auto;overflow:visible}.stay-sheet{height:auto;overflow:visible;padding:14px}}
</style>

<div class="stay-shell">
    <?php
    $roleSess = strtolower((string) ($_SESSION['role'] ?? ''));
    if ($roleSess === 'petugas' && is_file(dirname(__DIR__) . '/component/user/sidebarpetugas.php')) {
        require_once dirname(__DIR__) . '/component/user/sidebarpetugas.php';
    } else {
        require_once dirname(__DIR__) . '/component/user/sidebaradmin.php';
    }
    ?>

    <main class="stay-sheet">
        <div class="s-head">
            <h1>Detail Pemilihan</h1>
            <p>Rincian kandidat yang dipilih dalam setiap transaksi voting.</p>
        </div>

        <div class="s-card">
            <div class="s-top">
                <h2><i class="fas fa-table text-primary mr-1"></i>Daftar Detail Pemilihan</h2>
                <span class="s-cnt"><?= count($rows) ?> Data</span>
            </div>
            <div style="overflow-x:auto">
                <table class="s-tbl">
                    <thead>
                        <tr><th>ID Detail</th><th>ID Pemilihan</th><th>Kategori</th><th>Kandidat</th><th>Waktu Voting</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:24px;color:#5b6b84;">Belum ada data detail pemilihan.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $r):
                                $idDet = $r['iddetailpemilihan'] ?? $r['id_detail'] ?? $r['id'] ?? '-';
                                $idPem = $r['idpemilihan'] ?? $r['id_pemilihan'] ?? '-';
                                $kat   = $r['namakategori'] ?? $r['kategori'] ?? '-';
                                $kand  = $r['namakandidat'] ?? $r['nama'] ?? '-';
                                $noUr  = isset($r['nomorurut']) && (int) $r['nomorurut'] > 0 ? ' (No. ' . (int) $r['nomorurut'] . ')' : '';
                                $wkt   = $r['waktu_voting'] ?? $r['tanggalpemilihan'] ?? $r['created_at'] ?? null;
                            ?>
                                <tr>
                                    <td><strong>#<?= DetailPemilihanViewPresenter::e($idDet) ?></strong></td>
                                    <td>#<?= DetailPemilihanViewPresenter::e($idPem) ?></td>
                                    <td><span class="s-pill"><?= DetailPemilihanViewPresenter::e($kat) ?></span></td>
                                    <td><strong><?= DetailPemilihanViewPresenter::e($kand) ?></strong><?= DetailPemilihanViewPresenter::e($noUr) ?></td>
                                    <td><?= DetailPemilihanViewPresenter::e(DetailPemilihanViewPresenter::waktu($wkt)) ?></td>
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
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
