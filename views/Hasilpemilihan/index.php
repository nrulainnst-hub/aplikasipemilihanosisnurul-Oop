<?php

declare(strict_types=1);

use App\Models\DetailPemilihan;

final class HasilPemilihanView
{
    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? '-'), ENT_QUOTES, 'UTF-8');
    }

    public static function badge(string $kategori): string
    {
        return stripos($kategori, 'wakil') !== false ? 'b-wakil' : 'b-ketua';
    }

    public static function pct(int $suara, int $total): float
    {
        return $total > 0 ? round(($suara / $total) * 100, 1) : 0.0;
    }

    /** @return array<int, array<string, mixed>> */
    public static function flattenRows(mixed $hasilController, ?mysqli $db, int &$totalSuara, string &$dbError): array
    {
        $rows = [];
        if (is_array($hasilController) && !empty($hasilController)) {
            foreach ($hasilController as $grup) {
                $namaKat = (string) ($grup['kategori'] ?? 'Kandidat');
                if (!is_array($grup['kandidat'] ?? null)) {
                    continue;
                }
                foreach ($grup['kandidat'] as $k) {
                    $rows[] = [
                        'nomorurut'     => (int) ($k['nomorurut'] ?? 0),
                        'nama_kandidat' => (string) ($k['nama'] ?? $k['namakandidat'] ?? $k['nama_kandidat'] ?? '-'),
                        'kategori'      => (string) ($k['namakategori'] ?? $namaKat),
                        'jumlah_suara'  => (int) ($k['total_suara'] ?? $k['jumlah_suara'] ?? 0),
                    ];
                }
            }
            return $rows;
        }

        if ($db instanceof mysqli) {
            try {
                $dModel = new DetailPemilihan($db);
                $rows = $dModel->getHasilSuara();
                if ($totalSuara === 0) {
                    $totalSuara = $dModel->getTotalSuara();
                }
            } catch (\Throwable $e) {
                $dbError = $e->getMessage();
            }
        }
        return $rows;
    }
}

$dbLink = isset($koneksi) && ($koneksi instanceof mysqli) ? $koneksi : null;
$totalSuara = (int) ($totalSuara ?? 0);
$dbError = '';
$rowsHasil = HasilPemilihanView::flattenRows($hasil ?? null, $dbLink, $totalSuara, $dbError);
if ($totalSuara === 0 && !empty($rowsHasil)) {
    $totalSuara = array_sum(array_map(static fn(array $r): int => (int) ($r['jumlah_suara'] ?? $r['total_suara'] ?? 0), $rowsHasil));
}

require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:100vh;background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:18px 24px 32px;display:flex;flex-direction:column;gap:14px}
.h-top,.h-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.h-top{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.h-top h1{margin:0;font-size:22px;font-weight:800}.h-top p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.h-btn{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border:0;border-radius:9px;background:#2563eb;color:#fff;font-weight:700;font-size:13px;cursor:pointer}
.h-btn:hover{background:#1d4ed8}
.h-kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.h-kpi{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:14px 18px}.h-kpi span{font-size:12px;font-weight:700;color:#5b6b84}.h-kpi strong{display:block;font-size:22px;font-weight:800;margin-top:4px}
.h-tbl{width:100%;min-width:680px;border-collapse:collapse;font-size:13.5px}.h-tbl th,.h-tbl td{padding:11px 14px;border-bottom:1px solid #edf2f9;text-align:left;vertical-align:middle}
.h-tbl th{background:#f4f8ff;font-size:12px;text-transform:uppercase;border-top:1px solid #d7e5fb}
.b-ketua{padding:4px 10px;border-radius:7px;background:#e6efff;color:#2563eb;font-size:12px;font-weight:700}.b-wakil{padding:4px 10px;border-radius:7px;background:#dcfce7;color:#15803d;font-size:12px;font-weight:700}
.p-bar{width:150px;height:8px;background:#e6eefb;border-radius:999px;overflow:hidden;margin-top:4px}.p-bar>i{display:block;height:100%;background:#2563eb}
.h-err{padding:11px 14px;border-radius:10px;background:#fef3f2;color:#b42318;border:1px solid #fecdca;font-weight:600}
.print-meta{display:none;font-size:12px;color:#5b6b84;margin-top:4px}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}.h-kpis{grid-template-columns:1fr}}
@media print{
@page{size:A4 portrait;margin:10mm}
*{-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
html,body,.stay-shell,.stay-sheet{display:block!important;width:100%!important;min-height:auto!important;padding:0!important;margin:0!important;background:#fff!important}
.no-print,.stay-shell aside,.stay-shell .main-sidebar,.stay-shell .sidebar{display:none!important}
.print-meta{display:block!important}
.h-top,.h-kpis,.h-card{margin-bottom:12px!important;box-shadow:none!important;border-color:#d7e5fb!important}
.h-kpis{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:10px!important}
.h-card>div{overflow:visible!important}
.h-tbl{min-width:0!important;width:100%!important}
.p-bar{width:110px!important}
}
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
        <div class="h-top">
            <div>
                <h1><i class="fas fa-poll text-primary mr-1"></i>Hasil Pemilihan</h1>
                <p>Rekapitulasi perolehan suara kandidat pemilihan OSIS Nurul.</p>
                <div class="print-meta">Laporan Resmi · Dicetak: <?= HasilPemilihanView::e(date('d-m-Y H:i:s')) ?> WIB</div>
            </div>
            <button type="button" class="h-btn no-print" onclick="window.print()">
                <i class="fas fa-print"></i><span>Cetak Hasil</span>
            </button>
        </div>

        <?php if ($dbError !== ''): ?>
            <div class="h-err no-print"><?= HasilPemilihanView::e($dbError) ?></div>
        <?php endif; ?>

        <div class="h-kpis">
            <div class="h-kpi"><span>Total Kandidat Terdaftar</span><strong><?= count($rowsHasil) ?></strong></div>
            <div class="h-kpi"><span>Total Suara Masuk</span><strong><?= $totalSuara ?></strong></div>
            <div class="h-kpi"><span>Tanggal Rekap</span><strong style="font-size:16px"><?= HasilPemilihanView::e(date('d-m-Y H:i')) ?></strong></div>
        </div>

        <div class="h-card">
            <h2 style="margin:0 0 12px;font-size:15.5px;font-weight:700"><i class="fas fa-chart-bar text-primary mr-1"></i>Rekapitulasi Suara Kandidat</h2>
            <div style="overflow-x:auto">
                <table class="h-tbl">
                    <thead>
                        <tr><th>No.</th><th>No. Urut</th><th>Nama Kandidat</th><th>Kategori</th><th>Suara</th><th>Persentase</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rowsHasil)): ?>
                            <tr><td colspan="6" style="text-align:center;padding:24px;color:#5b6b84;">Belum ada data hasil pemilihan.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rowsHasil as $i => $row):
                                $suara = (int) ($row['jumlah_suara'] ?? $row['total_suara'] ?? 0);
                                $kat = trim((string) ($row['kategori'] ?? 'Kandidat'));
                                $nama = (string) ($row['nama_kandidat'] ?? $row['nama'] ?? '-');
                                $pct = HasilPemilihanView::pct($suara, $totalSuara);
                            ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><strong>No. <?= (int) ($row['nomorurut'] ?? 0) ?></strong></td>
                                    <td><strong><?= HasilPemilihanView::e($nama) ?></strong></td>
                                    <td><span class="<?= HasilPemilihanView::badge($kat) ?>"><?= HasilPemilihanView::e($kat) ?></span></td>
                                    <td><strong><?= $suara ?></strong> suara</td>
                                    <td>
                                        <strong><?= number_format($pct, 1) ?>%</strong>
                                        <div class="p-bar"><i style="width:<?= max(0, min(100, $pct)) ?>%"></i></div>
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
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
