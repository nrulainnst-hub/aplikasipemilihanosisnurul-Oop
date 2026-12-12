<?php

declare(strict_types=1);

use App\Models\Guru;

final class GuruIndexViewHelper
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
                return (new Guru($db))->getAll();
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

$rowsGuru = GuruIndexViewHelper::resolveRows($guru ?? ($GLOBALS['guru'] ?? null), $dbConn);
$roleSess = strtolower(trim((string) ($_SESSION['role'] ?? 'admin')));

$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);

$title = 'Data Guru';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.g-head,.g-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.g-head h1{margin:0;font-size:22px;font-weight:800}.g-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.g-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;flex-wrap:wrap}.g-top h2{margin:0;font-size:16px;font-weight:700}
.g-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:#2563eb;color:#fff!important;font-weight:700;font-size:13px;text-decoration:none}.g-btn:hover{background:#1d4ed8;text-decoration:none}
.g-tbl{width:100%;min-width:680px;border-collapse:collapse;font-size:13.5px}.g-tbl th,.g-tbl td{padding:11px 14px;border-bottom:1px solid #edf2f9;text-align:left;vertical-align:middle}.g-tbl th{background:#f4f8ff;font-size:12px;text-transform:uppercase;border-top:1px solid #d7e5fb}
.g-pill{display:inline-flex;align-items:center;padding:4px 11px;border-radius:999px;font-size:12px;font-weight:700}.g-ok{background:#dcfce7;color:#15803d}.g-no{background:#f1f5f9;color:#64748b}
.g-acts{display:inline-flex;gap:6px}.g-act{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:0;cursor:pointer;text-decoration:none}
.g-v{background:#e6efff;color:#2563eb}.g-e{background:#fef3c7;color:#a16207}.g-d{background:#ffe4e6;color:#be123c}
.g-al{padding:11px 14px;border-radius:10px;font-weight:600}.g-ok-al{background:#dcfce7;color:#166534}.g-err-al{background:#fff1f2;color:#be123c}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}}
</style>

<div class="stay-shell">
    <?php GuruIndexViewHelper::renderSidebar($roleSess); ?>

    <main class="stay-sheet">
        <div class="g-head">
            <h1>Data Guru</h1>
            <p>Kelola data pemilih dewan guru dan status partisipasi E-Voting OSIS Nurul.</p>
        </div>

        <?php if (!empty($flash['success'])): ?><div class="g-al g-ok-al"><?= GuruIndexViewHelper::e($flash['success']) ?></div><?php endif; ?>
        <?php if (!empty($flash['error'])): ?><div class="g-al g-err-al"><?= GuruIndexViewHelper::e($flash['error']) ?></div><?php endif; ?>

        <div class="g-card">
            <div class="g-top">
                <h2><i class="fas fa-chalkboard-teacher text-primary mr-1"></i>Daftar Guru</h2>
                <a href="index.php?halaman=createguru" class="g-btn"><i class="fas fa-plus"></i><span>Tambah Guru</span></a>
            </div>
            <div style="overflow-x:auto">
                <table class="g-tbl">
                    <thead>
                        <tr>
                            <th style="width:55px;text-align:center">No.</th>
                            <th style="width:190px">NIP</th>
                            <th>Nama Guru</th>
                            <th style="width:140px;text-align:center">Status Memilih</th>
                            <th style="width:125px;text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rowsGuru)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:28px;color:#5b6b84;">Belum ada data guru.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rowsGuru as $i => $row):
                                $sudah = GuruIndexViewHelper::isSudah($row);
                                $idRow = (int) ($row['idguru'] ?? 0);
                            ?>
                                <tr>
                                    <td style="text-align:center"><?= $i + 1 ?></td>
                                    <td><?= GuruIndexViewHelper::e($row['nip'] ?? '-') ?></td>
                                    <td><strong><?= GuruIndexViewHelper::e($row['namaguru'] ?? '-') ?></strong></td>
                                    <td style="text-align:center"><span class="g-pill <?= $sudah ? 'g-ok' : 'g-no' ?>"><?= $sudah ? 'Sudah' : 'Belum' ?></span></td>
                                    <td style="text-align:center">
                                        <div class="g-acts">
                                            <a href="index.php?halaman=showguru&id=<?= $idRow ?>" class="g-act g-v" title="Detail"><i class="fas fa-eye"></i></a>
                                            <a href="index.php?halaman=editguru&id=<?= $idRow ?>" class="g-act g-e" title="Edit"><i class="fas fa-edit"></i></a>
                                            <form action="index.php?halaman=deleteguru&id=<?= $idRow ?>" method="POST" style="display:inline;margin:0" onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                                <button type="submit" class="g-act g-d" title="Hapus"><i class="fas fa-trash"></i></button>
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
