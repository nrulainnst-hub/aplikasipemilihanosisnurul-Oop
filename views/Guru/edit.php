<?php

declare(strict_types=1);

use App\Models\Guru;

final class GuruEditViewHelper
{
    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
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
$guruDipilih = GuruEditViewHelper::resolveGuru($guru ?? ($GLOBALS['guru'] ?? null), $dbConn, $idParam);
$st = strtolower(trim((string) ($guruDipilih['statuspemilih'] ?? 'belum')));
$roleSess = strtolower(trim((string) ($_SESSION['role'] ?? 'admin')));

$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);

$title = 'Edit Guru';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.ge-head,.ge-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:18px 22px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.ge-head h1{margin:0;font-size:22px;font-weight:800}.ge-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.ge-card{max-width:780px}
.ge-field{margin-bottom:14px}.ge-field label{display:block;margin-bottom:6px;font-size:13px;font-weight:700}
.ge-input{width:100%;height:42px;padding:0 13px;border:1px solid #cbd5e1;border-radius:10px;background:#f8fbff;color:#0e2447;font-size:13.5px}.ge-input:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.ge-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:18px}
.ge-back{display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:10px;background:#e6efff;color:#0e2447!important;font-size:13.5px;font-weight:700;text-decoration:none}.ge-back:hover{background:#dbeafe;text-decoration:none}
.ge-save{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border:0;border-radius:10px;background:#2563eb;color:#fff;font-size:13.5px;font-weight:700;cursor:pointer}.ge-save:hover{background:#1d4ed8}
.ge-err{padding:11px 14px;border-radius:10px;background:#fff1f2;color:#be123c;border:1px solid #fecdd3;font-weight:600;max-width:780px}.ge-warn{padding:11px 14px;border-radius:10px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-weight:600;max-width:780px}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}}
</style>

<div class="stay-shell">
    <?php GuruEditViewHelper::renderSidebar($roleSess); ?>

    <main class="stay-sheet">
        <div class="ge-head">
            <h1>Edit Guru</h1>
            <p>Perbarui informasi data pemilih dewan guru E-Voting OSIS Nurul.</p>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="ge-err"><?= GuruEditViewHelper::e($flash['error']) ?></div>
        <?php endif; ?>

        <?php if (!is_array($guruDipilih) || empty($guruDipilih)): ?>
            <div class="ge-warn">Data guru tidak ditemukan.</div>
        <?php else:
            $idGuru = (int) ($guruDipilih['idguru'] ?? $idParam);
        ?>
            <div class="ge-card">
                <form action="index.php?halaman=updateguru&id=<?= $idGuru ?>" method="POST">
                    <div class="ge-field">
                        <label for="namaguru">Nama Lengkap Guru</label>
                        <input id="namaguru" type="text" name="namaguru" class="ge-input" maxlength="80" required value="<?= GuruEditViewHelper::e($guruDipilih['namaguru'] ?? '') ?>">
                    </div>
                    <div class="ge-field">
                        <label for="nip">NIP</label>
                        <input id="nip" type="text" name="nip" class="ge-input" maxlength="30" required value="<?= GuruEditViewHelper::e($guruDipilih['nip'] ?? '') ?>">
                    </div>
                    <div class="ge-field" style="margin-bottom:0">
                        <label for="statuspemilih">Status Memilih</label>
                        <select id="statuspemilih" name="statuspemilih" class="ge-input" required>
                            <option value="belum" <?= $st !== 'sudah' ? 'selected' : '' ?>>Belum</option>
                            <option value="Sudah" <?= $st === 'sudah' ? 'selected' : '' ?>>Sudah</option>
                        </select>
                    </div>
                    <div class="ge-foot">
                        <a href="index.php?halaman=guru" class="ge-back"><i class="fas fa-arrow-left"></i><span>Kembali</span></a>
                        <button type="submit" class="ge-save"><i class="fas fa-save"></i><span>Simpan Perubahan</span></button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
