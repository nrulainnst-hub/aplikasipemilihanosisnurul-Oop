<?php

declare(strict_types=1);

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kandidat;
use App\Models\DetailPemilihan;

final class DashboardPetugasPresenter
{
    /** @return array<int, array{key:string,label:string,icon:string,halaman:string}> */
    public static function allowedMenus(): array
    {
        return [
            ['key' => 'dashboard', 'label' => 'Dashboard Petugas', 'icon' => 'fas fa-tachometer-alt', 'halaman' => 'dashboardpetugas'],
            ['key' => 'siswa',     'label' => 'Data Siswa',        'icon' => 'fas fa-user-graduate',   'halaman' => 'siswa'],
            ['key' => 'guru',      'label' => 'Data Guru',         'icon' => 'fas fa-chalkboard-teacher','halaman' => 'guru'],
            ['key' => 'hasil',     'label' => 'Hasil Pemilihan',   'icon' => 'fas fa-poll',              'halaman' => 'hasilpemilihan'],
        ];
    }

    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? '-'), ENT_QUOTES, 'UTF-8');
    }

    public static function url(string $halaman, array $extra = []): string
    {
        return 'index.php?' . http_build_query(array_merge(['halaman' => $halaman], $extra));
    }

    public static function persen(int $sudah, int $total): float
    {
        return $total > 0 ? round(max(0.0, min(100.0, ($sudah / $total) * 100)), 1) : 0.0;
    }

    public static function namaPetugas(): string
    {
        $u = is_array($_SESSION['user'] ?? null) ? $_SESSION['user'] : [];
        $nama = trim((string) ($_SESSION['nama'] ?? $_SESSION['username'] ?? $u['namauser'] ?? $u['username'] ?? 'Petugas'));
        return $nama !== '' ? $nama : 'Petugas';
    }
}

$totalSiswa    = isset($totalSiswa) ? (int) $totalSiswa : 0;
$totalGuru     = isset($totalGuru) ? (int) $totalGuru : 0;
$totalKandidat = isset($totalKandidat) ? (int) $totalKandidat : 0;
$totalSuara    = isset($totalSuara) ? (int) $totalSuara : 0;
$jumlahPemilih = isset($totalPemilih) ? (int) $totalPemilih : ($totalSiswa + $totalGuru);
$sudahMemilih  = isset($totalSudah) ? (int) $totalSudah : 0;
$topKandidat   = isset($topKandidat) && is_array($topKandidat) ? $topKandidat : [];

$dbConn = isset($koneksi) && ($koneksi instanceof mysqli)
    ? $koneksi
    : ((isset($GLOBALS['koneksi']) && ($GLOBALS['koneksi'] instanceof mysqli)) ? $GLOBALS['koneksi'] : null);

if ($dbConn instanceof mysqli && ($totalSiswa === 0 && $totalGuru === 0)) {
    try {
        $sModel = new Siswa($dbConn);
        $gModel = new Guru($dbConn);
        $kModel = new Kandidat($dbConn);
        $dModel = new DetailPemilihan($dbConn);

        $totalSiswa    = $sModel->getTotal();
        $totalGuru     = $gModel->getTotal();
        $totalKandidat = $kModel->getTotal();
        $totalSuara    = $dModel->getTotalSuara();
        $sudahMemilih  = $sModel->getTotalSudahMemilih() + $gModel->getTotalSudahMemilih();
        $jumlahPemilih = $totalSiswa + $totalGuru;
        $topKandidat   = array_slice($dModel->getHasilSuara(), 0, 6);
    } catch (\Throwable) {
    }
}

$belumMemilih = max(0, $jumlahPemilih - $sudahMemilih);
$persenPart   = DashboardPetugasPresenter::persen($sudahMemilih, $jumlahPemilih);
$namaPetugas  = DashboardPetugasPresenter::namaPetugas();
$menusPetugas = DashboardPetugasPresenter::allowedMenus();

$title = 'Dashboard Petugas';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:16px}
.pt-head,.pt-box{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.pt-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.pt-head h1{margin:0;font-size:22px;font-weight:800}.pt-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.pt-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:#2563eb;color:#fff!important;font-weight:700;font-size:13px;text-decoration:none}.pt-btn:hover{background:#1d4ed8;text-decoration:none}
.kpi-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.kpi{border-radius:14px;padding:16px 18px;color:#fff;box-shadow:0 8px 20px rgba(14,36,71,.08)}.kpi-1{background:linear-gradient(135deg,#2563eb,#1d4ed8)}.kpi-2{background:linear-gradient(135deg,#10b981,#059669)}.kpi-3{background:linear-gradient(135deg,#f59e0b,#d97706)}.kpi-4{background:linear-gradient(135deg,#3b82f6,#1e40af)}
.kpi-val{font-size:28px;font-weight:800;line-height:1.1}.kpi-lbl{font-size:13px;opacity:.95;margin:4px 0 10px}.kpi a{color:#fff;font-size:12.5px;font-weight:600;text-decoration:none}
.part-row{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}.part-stats{display:flex;gap:24px;flex-wrap:wrap}.part-stats strong{display:block;font-size:22px}.part-stats span{font-size:12.5px;color:#5b6b84}
.part-bar-box{flex:1;min-width:220px;max-width:420px}.bar-bg{height:10px;background:#e6eefb;border-radius:999px;overflow:hidden;margin-top:6px}.bar-fill{height:100%;background:#2563eb}
.bottom-row{display:grid;grid-template-columns:1.5fr 1fr;gap:16px}.box-title{margin:0 0 12px;font-size:15px;font-weight:700;display:flex;align-items:center;justify-content:space-between}
.pt-tbl{width:100%;border-collapse:collapse;font-size:13px}.pt-tbl th,.pt-tbl td{padding:9px 12px;border-bottom:1px solid #edf2f9;text-align:left}.pt-tbl th{background:#f4f8ff;font-size:12px;border-top:1px solid #d7e5fb}
.quick-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.q-link{display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:10px;border:1px solid #e2ecfb;background:#f8fbff;color:#0e2447;font-size:12.5px;font-weight:700;text-decoration:none}.q-link:hover{background:#e6efff;color:#1d4ed8;text-decoration:none}
@media(max-width:1024px){.kpi-row{grid-template-columns:repeat(2,1fr)}.bottom-row,.quick-grid{grid-template-columns:1fr}}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}.kpi-row{grid-template-columns:1fr}}
</style>

<div class="stay-shell">
    <?php require_once dirname(__DIR__) . '/component/user/sidebarpetugas.php'; ?>

    <main class="stay-sheet">
        <div class="pt-head">
            <div>
                <h1>Dashboard Petugas</h1>
                <p>Selamat datang, <strong><?= DashboardPetugasPresenter::e($namaPetugas) ?></strong> · E-Voting OSIS Nurul</p>
            </div>
            <a href="<?= DashboardPetugasPresenter::e(DashboardPetugasPresenter::url('hasilpemilihan')) ?>" class="pt-btn">
                <i class="fas fa-poll"></i><span>Rekap & Cetak</span>
            </a>
        </div>

        <div class="kpi-row">
            <div class="kpi kpi-1">
                <div class="kpi-val"><?= $totalSiswa ?></div>
                <div class="kpi-lbl">Total Siswa</div>
                <a href="<?= DashboardPetugasPresenter::e(DashboardPetugasPresenter::url('siswa')) ?>">Kelola Siswa →</a>
            </div>
            <div class="kpi kpi-2">
                <div class="kpi-val"><?= $totalGuru ?></div>
                <div class="kpi-lbl">Total Guru</div>
                <a href="<?= DashboardPetugasPresenter::e(DashboardPetugasPresenter::url('guru')) ?>">Kelola Guru →</a>
            </div>
            <div class="kpi kpi-3">
                <div class="kpi-val"><?= $totalKandidat ?></div>
                <div class="kpi-lbl">Total Kandidat</div>
                <a href="<?= DashboardPetugasPresenter::e(DashboardPetugasPresenter::url('hasilpemilihan')) ?>">Pantau Kandidat →</a>
            </div>
            <div class="kpi kpi-4">
                <div class="kpi-val"><?= $totalSuara ?></div>
                <div class="kpi-lbl">Total Suara Tercatat</div>
                <a href="<?= DashboardPetugasPresenter::e(DashboardPetugasPresenter::url('hasilpemilihan')) ?>">Lihat Hasil →</a>
            </div>
        </div>

        <div class="pt-box part-row">
            <div class="part-stats">
                <div><strong><?= $jumlahPemilih ?></strong><span>Jumlah Pemilih</span></div>
                <div><strong style="color:#059669"><?= $sudahMemilih ?></strong><span>Sudah Memilih</span></div>
                <div><strong style="color:#d97706"><?= $belumMemilih ?></strong><span>Belum Memilih</span></div>
            </div>
            <div class="part-bar-box">
                <div style="display:flex;justify-content:space-between;font-size:12.5px;">
                    <span style="color:#5b6b84">Partisipasi Pemilih</span>
                    <strong><?= number_format($persenPart, 1) ?>%</strong>
                </div>
                <div class="bar-bg"><div class="bar-fill" style="width:<?= $persenPart ?>%"></div></div>
            </div>
        </div>

        <div class="bottom-row">
            <div class="pt-box">
                <div class="box-title">
                    <span><i class="fas fa-trophy text-primary mr-1"></i>Perolehan Suara Kandidat</span>
                    <a href="<?= DashboardPetugasPresenter::e(DashboardPetugasPresenter::url('hasilpemilihan')) ?>" style="font-size:12.5px;text-decoration:none;">Selengkapnya →</a>
                </div>
                <div style="overflow-x:auto">
                    <table class="pt-tbl">
                        <thead>
                            <tr><th>No.</th><th>Nama Kandidat</th><th>Suara</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topKandidat)): ?>
                                <tr><td colspan="3" style="text-align:center;color:#5b6b84;padding:18px;">Belum ada data suara kandidat.</td></tr>
                            <?php else: ?>
                                <?php foreach ($topKandidat as $k): ?>
                                    <tr>
                                        <td>No. <?= (int) ($k['nomorurut'] ?? 0) ?></td>
                                        <td><strong><?= DashboardPetugasPresenter::e($k['nama'] ?? $k['nama_kandidat'] ?? '-') ?></strong></td>
                                        <td><strong><?= (int) ($k['total_suara'] ?? $k['jumlah_suara'] ?? 0) ?></strong> suara</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pt-box">
                <div class="box-title"><span><i class="fas fa-th-large text-primary mr-1"></i>Akses Cepat Petugas</span></div>
                <div class="quick-grid">
                    <?php foreach ($menusPetugas as $m): ?>
                        <?php if ($m['key'] === 'dashboard') { continue; } ?>
                        <a href="<?= DashboardPetugasPresenter::e(DashboardPetugasPresenter::url($m['halaman'])) ?>" class="q-link">
                            <i class="<?= DashboardPetugasPresenter::e($m['icon']) ?> text-primary"></i>
                            <span><?= DashboardPetugasPresenter::e($m['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
