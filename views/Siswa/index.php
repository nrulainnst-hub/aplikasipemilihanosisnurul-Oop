<?php

declare(strict_types=1);

use App\Models\Siswa;

final class SiswaIndexViewHelper
{
    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? '-'), ENT_QUOTES, 'UTF-8');
    }

    public static function isSudah(array $row): bool
    {
        return strtolower(trim((string) ($row['statuspemilih'] ?? 'belum'))) === 'sudah';
    }

    /** @return array<int, array<string, mixed>> */
    public static function resolveRows(mixed $supplied, ?mysqli $db): array
    {
        if (is_array($supplied)) {
            return $supplied;
        }
        if ($db instanceof mysqli) {
            try {
                return (new Siswa($db))->getAll();
            } catch (\Throwable) {
                return [];
            }
        }
        return [];
    }

    public static function renderSidebar(string $role): void
    {
        $base = dirname(__DIR__) . '/component/user/';
        if ($role === 'petugas' && is_file($base . 'sidebarpetugas.php')) {
            require_once $base . 'sidebarpetugas.php';
            return;
        }
        require_once $base . 'sidebaradmin.php';
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbConn = isset($koneksi) && ($koneksi instanceof mysqli)
    ? $koneksi
    : ((isset($GLOBALS['koneksi']) && ($GLOBALS['koneksi'] instanceof mysqli)) ? $GLOBALS['koneksi'] : null);

$rowsSiswa = SiswaIndexViewHelper::resolveRows($siswa ?? ($GLOBALS['siswa'] ?? null), $dbConn);
$roleSess  = strtolower(trim((string) ($_SESSION['role'] ?? 'admin')));

$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);

$title = 'Data Siswa';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.s-head,.s-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.s-head h1{margin:0;font-size:22px;font-weight:800}.s-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.s-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;flex-wrap:wrap}.s-top h2{margin:0;font-size:16px;font-weight:700}
.s-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:#2563eb;color:#fff!important;font-weight:700;font-size:13px;text-decoration:none}.s-btn:hover{background:#1d4ed8;text-decoration:none}
.s-tbl{width:100%;min-width:680px;border-collapse:collapse;font-size:13.5px}.s-tbl th,.s-tbl td{padding:11px 14px;border-bottom:1px solid #edf2f9;text-align:left;vertical-align:middle}.s-tbl th{background:#f4f8ff;font-size:12px;text-transform:uppercase;border-top:1px solid #d7e5fb}
.s-pill{display:inline-flex;align-items:center;padding:4px 11px;border-radius:999px;font-size:12px;font-weight:700}.s-ok{background:#dcfce7;color:#15803d}.s-no{background:#f1f5f9;color:#64748b}
.s-acts{display:inline-flex;gap:6px}.s-act{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:0;cursor:pointer;text-decoration:none}
.s-v{background:#e6efff;color:#2563eb}.s-e{background:#fef3c7;color:#a16207}.s-d{background:#ffe4e6;color:#be123c}
.s-al{padding:11px 14px;border-radius:10px;font-weight:600}.s-ok-al{background:#dcfce7;color:#166534}.s-err-al{background:#fff1f2;color:#be123c}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}}
</style>

<div class="stay-shell">
    <?php SiswaIndexViewHelper::renderSidebar($roleSess); ?>

    <main class="stay-sheet">
        <div class="s-head">
            <h1>Data Siswa</h1>
            <p>Kelola data pemilih siswa dan status partisipasi E-Voting OSIS Nurul.</p>
        </div>

        <?php if (!empty($flash['success'])): ?><div class="s-al s-ok-al"><?= SiswaIndexViewHelper::e($flash['success']) ?></div><?php endif; ?>
        <?php if (!empty($flash['error'])): ?><div class="s-al s-err-al"><?= SiswaIndexViewHelper::e($flash['error']) ?></div><?php endif; ?>

        <div class="s-card">
            <div class="s-top">
                <h2><i class="fas fa-user-graduate text-primary mr-1"></i>Daftar Siswa</h2>
                <a href="index.php?halaman=createsiswa" class="s-btn"><i class="fas fa-plus"></i><span>Tambah Siswa</span></a>
            </div>
            <div style="overflow-x:auto">
                <table class="s-tbl">
                    <thead>
                        <tr>
                            <th style="width:55px;text-align:center">No.</th>
                            <th style="width:160px">NISN</th>
                            <th>Nama Siswa</th>
                            <th style="width:140px">Kelas</th>
                            <th style="width:140px;text-align:center">Status Memilih</th>
                            <th style="width:125px;text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rowsSiswa)): ?>
                            <tr><td colspan="6" style="text-align:center;padding:28px;color:#5b6b84;">Belum ada data siswa.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rowsSiswa as $i => $row):
                                $sudah = SiswaIndexViewHelper::isSudah($row);
                                $idRow = (int) ($row['idsiswa'] ?? 0);
                            ?>
                                <tr>
                                    <td style="text-align:center"><?= $i + 1 ?></td>
                                    <td><?= SiswaIndexViewHelper::e($row['nisn'] ?? '-') ?></td>
                                    <td><strong><?= SiswaIndexViewHelper::e($row['namasiswa'] ?? '-') ?></strong></td>
                                    <td><?= SiswaIndexViewHelper::e($row['kelas'] ?? '-') ?></td>
                                    <td style="text-align:center"><span class="s-pill <?= $sudah ? 's-ok' : 's-no' ?>"><?= $sudah ? 'Sudah' : 'Belum' ?></span></td>
                                    <td style="text-align:center">
                                        <div class="s-acts">
                                            <a href="index.php?halaman=showsiswa&id=<?= $idRow ?>" class="s-act s-v" title="Detail"><i class="fas fa-eye"></i></a>
                                            <a href="index.php?halaman=editsiswa&id=<?= $idRow ?>" class="s-act s-e" title="Edit"><i class="fas fa-edit"></i></a>
                                            <form action="index.php?halaman=deletesiswa&id=<?= $idRow ?>" method="POST" style="display:inline;margin:0" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                                <button type="submit" class="s-act s-d" title="Hapus"><i class="fas fa-trash"></i></button>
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
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
