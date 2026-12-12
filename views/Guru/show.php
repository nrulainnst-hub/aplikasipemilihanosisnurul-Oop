<?php

declare(strict_types=1);

use App\Models\Guru;

final class GuruShowViewHelper
{
    public static function e(mixed $val): string
    {
        $s = trim((string) ($val ?? ''));
        return htmlspecialchars($s !== '' ? $s : '-', ENT_QUOTES, 'UTF-8');
    }

    public static function isSudah(array $row): bool
    {
        return strtolower(trim((string) ($row['statuspemilih'] ?? 'belum'))) === 'sudah';
    }

    /** @return ?array<string, mixed> */
    public static function resolveGuru(mixed $supplied, ?mysqli $db, int $id): ?array
    {
        if (is_array($supplied) && !empty($supplied)) {
            return $supplied;
        }
        if ($id <= 0 || !$db instanceof mysqli) {
            return null;
        }
        if (class_exists(Guru::class)) {
            try {
                $row = (new Guru($db))->getById($id);
                if (is_array($row)) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        $st = $db->prepare("SELECT idguru, namaguru, nip, statuspemilih FROM guru WHERE idguru = ? LIMIT 1");
        if (!$st) {
            return null;
        }
        $st->bind_param('i', $id);
        $st->execute();
        $row = $st->get_result()->fetch_assoc() ?: null;
        $st->close();
        return $row;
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

$idParam = (int) ($id ?? $_GET['id'] ?? 0);
$guruDipilih = GuruShowViewHelper::resolveGuru($guru ?? ($GLOBALS['guru'] ?? null), $dbConn, $idParam);
$roleSess = strtolower(trim((string) ($_SESSION['role'] ?? 'admin')));

$title = 'Detail Guru';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.gs-head,.gs-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:18px 22px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.gs-head h1{margin:0;font-size:22px;font-weight:800}.gs-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.gs-card{max-width:780px}
.gs-row{display:grid;grid-template-columns:160px 1fr;gap:12px;padding:11px 0;border-bottom:1px solid #edf2f9;font-size:13.5px;align-items:center}.gs-row:last-of-type{border-bottom:0}.gs-lbl{font-weight:700;color:#5b6b84}.gs-val{font-weight:600;color:#0e2447}
.gs-pill{display:inline-flex;padding:4px 11px;border-radius:999px;font-size:12px;font-weight:700}.gs-ok{background:#dcfce7;color:#15803d}.gs-no{background:#f1f5f9;color:#64748b}
.gs-acts{display:flex;align-items:center;gap:10px;margin-top:18px;flex-wrap:wrap}
.gs-edit{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;background:#fef3c7;color:#b45309!important;font-size:13px;font-weight:700;text-decoration:none}.gs-edit:hover{background:#fde68a;text-decoration:none}
.gs-back{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;background:#2563eb;color:#fff!important;font-size:13px;font-weight:700;text-decoration:none}.gs-back:hover{background:#1d4ed8;text-decoration:none}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}.gs-row{grid-template-columns:1fr;gap:4px}}
</style>

<div class="stay-shell">
    <?php GuruShowViewHelper::renderSidebar($roleSess); ?>

    <main class="stay-sheet">
        <div class="gs-head">
            <h1>Detail Guru</h1>
            <p>Informasi lengkap data pemilih dewan guru E-Voting OSIS Nurul.</p>
        </div>

        <div class="gs-card">
            <?php if (!is_array($guruDipilih) || empty($guruDipilih)): ?>
                <p style="margin:0;color:#5b6b84;">Data guru tidak ditemukan.</p>
            <?php else:
                $idGuru = (int) ($guruDipilih['idguru'] ?? $idParam);
                $sudah = GuruShowViewHelper::isSudah($guruDipilih);
            ?>
                <div class="gs-row"><div class="gs-lbl">ID Guru</div><div class="gs-val">#<?= $idGuru ?></div></div>
                <div class="gs-row"><div class="gs-lbl">NIP</div><div class="gs-val"><?= GuruShowViewHelper::e($guruDipilih['nip'] ?? '-') ?></div></div>
                <div class="gs-row"><div class="gs-lbl">Nama Guru</div><div class="gs-val"><strong><?= GuruShowViewHelper::e($guruDipilih['namaguru'] ?? '-') ?></strong></div></div>
                <div class="gs-row">
                    <div class="gs-lbl">Status Memilih</div>
                    <div class="gs-val"><span class="gs-pill <?= $sudah ? 'gs-ok' : 'gs-no' ?>"><?= $sudah ? 'Sudah' : 'Belum' ?></span></div>
                </div>
            <?php endif; ?>

            <div class="gs-acts">
                <?php if (is_array($guruDipilih) && !empty($guruDipilih)):
                    $idEdit = (int) ($guruDipilih['idguru'] ?? $idParam);
                ?>
                    <a href="index.php?halaman=editguru&id=<?= $idEdit ?>" class="gs-edit"><i class="fas fa-edit"></i><span>Edit Guru</span></a>
                <?php endif; ?>
                <a href="index.php?halaman=guru" class="gs-back"><i class="fas fa-arrow-left"></i><span>Kembali ke Daftar</span></a>
            </div>
        </div>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
