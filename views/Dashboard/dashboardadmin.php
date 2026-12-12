<?php

declare(strict_types=1);

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kandidat;
use App\Models\DetailPemilihan;

final class DashboardAdminPresenter
{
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

    /** @return array{nama:string,role:string,inisial:string} */
    public static function profil(): array
    {
        $u = is_array($_SESSION['user'] ?? null) ? $_SESSION['user'] : [];
        $nama = trim((string) ($_SESSION['username'] ?? $_SESSION['nama'] ?? $u['username'] ?? $u['nama'] ?? 'Administrator'));
        $nama = $nama !== '' ? $nama : 'Administrator';
        $role = strtolower((string) ($_SESSION['role'] ?? $u['role'] ?? 'admin')) === 'petugas' ? 'Petugas Pemilihan' : 'Administrator';
        $inisial = strtoupper(function_exists('mb_substr') ? mb_substr($nama, 0, 1) : substr($nama, 0, 1));
        return ['nama' => $nama, 'role' => $role, 'inisial' => $inisial ?: 'A'];
    }
}

$totalSiswa    = isset($totalSiswa) ? (int) $totalSiswa : 0;
$totalGuru     = isset($totalGuru) ? (int) $totalGuru : 0;
$totalKandidat = isset($totalKandidat) ? (int) $totalKandidat : 0;
$totalSuara    = isset($totalSuara) ? (int) $totalSuara : 0;
$jumlahPemilih = isset($totalPemilih) ? (int) $totalPemilih : ($totalSiswa + $totalGuru);
$sudahMemilih  = isset($totalSudah) ? (int) $totalSudah : 0;

if (!isset($topKandidat) || !is_array($topKandidat)) {
    $topKandidat = [];
}

if (isset($koneksi) && ($koneksi instanceof mysqli) && ($totalSiswa === 0 && $totalGuru === 0)) {
    $sModel = new Siswa($koneksi);
    $gModel = new Guru($koneksi);
    $kModel = new Kandidat($koneksi);
    $dModel = new DetailPemilihan($koneksi);

    $totalSiswa    = $sModel->getTotal();
    $totalGuru     = $gModel->getTotal();
    $totalKandidat = $kModel->getTotal();
    $totalSuara    = $dModel->getTotalSuara();
    $sudahMemilih  = $sModel->getTotalSudahMemilih() + $gModel->getTotalSudahMemilih();
    $jumlahPemilih = $totalSiswa + $totalGuru;
    $topKandidat   = array_slice($dModel->getHasilSuara(), 0, 6);
}

$belumMemilih = max(0, $jumlahPemilih - $sudahMemilih);
$persenPart   = DashboardAdminPresenter::persen($sudahMemilih, $jumlahPemilih);
$profil       = DashboardAdminPresenter::profil();

require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.adm-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.adm-content{flex:1;min-width:0;padding:20px 24px 32px;display:flex;flex-direction:column;gap:16px}
.adm-head,.adm-box{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.adm-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.adm-head h1{margin:0;font-size:22px;font-weight:800}.adm-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.adm-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.adm-chip{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;background:#f4f8ff;border:1px solid #d7e5fb;font-size:12.5px;font-weight:700}
.adm-avatar{width:28px;height:28px;border-radius:50%;background:#2563eb;color:#fff;display:grid;place-items:center;font-size:12px}
.adm-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:#2563eb;color:#fff!important;font-weight:700;font-size:13px;text-decoration:none}
.adm-btn:hover{background:#1d4ed8;text-decoration:none}
.adm-btn-out{background:#fef2f2;color:#dc2626!important;border:1px solid #fecaca}.adm-btn-out:hover{background:#dc2626;color:#fff!important}
.kpi-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.kpi{border-radius:14px;padding:16px 18px;color:#fff;box-shadow:0 8px 20px rgba(14,36,71,.08)}
.kpi-1{background:linear-gradient(135deg,#2563eb,#1d4ed8)}.kpi-2{background:linear-gradient(135deg,#10b981,#059669)}
.kpi-3{background:linear-gradient(135deg,#f59e0b,#d97706)}.kpi-4{background:linear-gradient(135deg,#3b82f6,#1e40af)}
.kpi-val{font-size:28px;font-weight:800;line-height:1.1}.kpi-lbl{font-size:13px;opacity:.95;margin:4px 0 10px}
.kpi a{color:#fff;font-size:12.5px;font-weight:600;text-decoration:none}
.part-row{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.part-stats{display:flex;gap:24px;flex-wrap:wrap}.part-stats strong{display:block;font-size:22px}.part-stats span{font-size:12.5px;color:#5b6b84}
.part-bar-box{flex:1;min-width:220px;max-width:420px}
.bar-bg{height:10px;background:#e6eefb;border-radius:999px;overflow:hidden;margin-top:6px}.bar-fill{height:100%;background:#2563eb}
.bottom-row{display:grid;grid-template-columns:1.5fr 1fr;gap:16px}
.box-title{margin:0 0 12px;font-size:15px;font-weight:700;display:flex;align-items:center;justify-content:space-between}
.adm-tbl{width:100%;border-collapse:collapse;font-size:13px}.adm-tbl th,.adm-tbl td{padding:9px 12px;border-bottom:1px solid #edf2f9;text-align:left}
.adm-tbl th{background:#f4f8ff;font-size:12px;border-top:1px solid #d7e5fb}
.quick-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.q-link{display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:10px;border:1px solid #e2ecfb;background:#f8fbff;color:#0e2447;font-size:12.5px;font-weight:700;text-decoration:none}
.q-link:hover{background:#e6efff;color:#1d4ed8;text-decoration:none}
@media(max-width:1024px){.kpi-row{grid-template-columns:repeat(2,1fr)}.bottom-row,.quick-grid{grid-template-columns:1fr}}
@media(max-width:768px){.adm-shell{flex-direction:column}.adm-content{padding:14px}.kpi-row{grid-template-columns:1fr}}
</style>

<div class="adm-shell">
    <?php require_once dirname(__DIR__) . '/component/user/sidebaradmin.php'; ?>

    <main class="adm-content">
        <div class="adm-head">
            <div>
                <h1>Dashboard Administrator</h1>
                <p>Selamat datang, <strong><?= DashboardAdminPresenter::e($profil['nama']) ?></strong> · E-Voting OSIS Nurul</p>
            </div>
            <div class="adm-actions">
                <div class="adm-chip">
                    <span class="adm-avatar"><?= DashboardAdminPresenter::e($profil['inisial']) ?></span>
                    <span><?= DashboardAdminPresenter::e($profil['nama']) ?> (<?= DashboardAdminPresenter::e($profil['role']) ?>)</span>
                </div>
                <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('hasilpemilihan')) ?>" class="adm-btn">
                    <i class="fas fa-poll"></i><span>Rekap & Cetak</span>
                </a>
                <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('logout')) ?>" class="adm-btn adm-btn-out" onclick="return confirm('Yakin ingin keluar?')">
                    <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
                </a>
            </div>
        </div>

        <div class="kpi-row">
            <div class="kpi kpi-1">
                <div class="kpi-val"><?= $totalSiswa ?></div>
                <div class="kpi-lbl">Total Siswa</div>
                <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('siswa')) ?>">Kelola Siswa →</a>
            </div>
            <div class="kpi kpi-2">
                <div class="kpi-val"><?= $totalGuru ?></div>
                <div class="kpi-lbl">Total Guru</div>
                <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('guru')) ?>">Kelola Guru →</a>
            </div>
            <div class="kpi kpi-3">
                <div class="kpi-val"><?= $totalKandidat ?></div>
                <div class="kpi-lbl">Total Kandidat</div>
                <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('kandidatadmin')) ?>">Kelola Kandidat →</a>
            </div>
            <div class="kpi kpi-4">
                <div class="kpi-val"><?= $totalSuara ?></div>
                <div class="kpi-lbl">Total Suara Tercatat</div>
                <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('hasilpemilihan')) ?>">Lihat Hasil →</a>
            </div>
        </div>

        <div class="adm-box part-row">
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
            <div class="adm-box">
                <div class="box-title">
                    <span><i class="fas fa-trophy text-primary mr-1"></i>Perolehan Suara Kandidat</span>
                    <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('hasilpemilihan')) ?>" style="font-size:12.5px;text-decoration:none;">Selengkapnya →</a>
                </div>
                <div style="overflow-x:auto">
                    <table class="adm-tbl">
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
                                        <td><strong><?= DashboardAdminPresenter::e($k['nama'] ?? $k['nama_kandidat'] ?? '-') ?></strong></td>
                                        <td><strong><?= (int) ($k['total_suara'] ?? $k['jumlah_suara'] ?? 0) ?></strong> suara</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="adm-box">
                <div class="box-title"><span><i class="fas fa-th-large text-primary mr-1"></i>Akses Cepat</span></div>
                <div class="quick-grid">
                    <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('user')) ?>" class="q-link"><i class="fas fa-user-cog text-primary"></i><span>User</span></a>
                    <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('siswa')) ?>" class="q-link"><i class="fas fa-user-graduate text-primary"></i><span>Siswa</span></a>
                    <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('guru')) ?>" class="q-link"><i class="fas fa-chalkboard-teacher text-primary"></i><span>Guru</span></a>
                    <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('kategoriadmin')) ?>" class="q-link"><i class="fas fa-layer-group text-primary"></i><span>Kategori</span></a>
                    <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('kandidatadmin')) ?>" class="q-link"><i class="fas fa-users text-primary"></i><span>Kandidat</span></a>
                    <a href="<?= DashboardAdminPresenter::e(DashboardAdminPresenter::url('detailpemilihan')) ?>" class="q-link"><i class="fas fa-list-ul text-primary"></i><span>Detail</span></a>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
