<?php

declare(strict_types=1);

use App\Models\Siswa;

final class SiswaEditViewHelper
{
    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** @return ?array<string, mixed> */
    public static function resolveSiswa(mixed $supplied, ?mysqli $db, int $id): ?array
    {
        if (is_array($supplied) && !empty($supplied)) {
            return $supplied;
        }
        if ($id <= 0 || !$db instanceof mysqli) {
            return null;
        }
        if (class_exists(Siswa::class)) {
            try {
                $row = (new Siswa($db))->getById($id);
                if (is_array($row)) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        $st = $db->prepare("SELECT idsiswa, namasiswa, nisn, kelas, statuspemilih FROM siswa WHERE idsiswa = ? LIMIT 1");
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
$siswaDipilih = SiswaEditViewHelper::resolveSiswa($siswa ?? ($GLOBALS['siswa'] ?? null), $dbConn, $idParam);
$st = strtolower(trim((string) ($siswaDipilih['statuspemilih'] ?? 'belum')));
$roleSess = strtolower(trim((string) ($_SESSION['role'] ?? 'admin')));

$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);

$title = 'Edit Siswa';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.se-head,.se-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:18px 22px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.se-head h1{margin:0;font-size:22px;font-weight:800}.se-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.se-card{max-width:780px}
.se-field{margin-bottom:14px}.se-field label{display:block;margin-bottom:6px;font-size:13px;font-weight:700}
.se-input{width:100%;height:42px;padding:0 13px;border:1px solid #cbd5e1;border-radius:10px;background:#f8fbff;color:#0e2447;font-size:13.5px}.se-input:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.se-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:18px}
.se-back{display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:10px;background:#e6efff;color:#0e2447!important;font-size:13.5px;font-weight:700;text-decoration:none}.se-back:hover{background:#dbeafe;text-decoration:none}
.se-save{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border:0;border-radius:10px;background:#2563eb;color:#fff;font-size:13.5px;font-weight:700;cursor:pointer}.se-save:hover{background:#1d4ed8}
.se-err{padding:11px 14px;border-radius:10px;background:#fff1f2;color:#be123c;border:1px solid #fecdd3;font-weight:600;max-width:780px}.se-warn{padding:11px 14px;border-radius:10px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-weight:600;max-width:780px}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}}
</style>

<div class="stay-shell">
    <?php SiswaEditViewHelper::renderSidebar($roleSess); ?>

    <main class="stay-sheet">
        <div class="se-head">
            <h1>Edit Siswa</h1>
            <p>Perbarui informasi data pemilih siswa E-Voting OSIS Nurul.</p>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="se-err"><?= SiswaEditViewHelper::e($flash['error']) ?></div>
        <?php endif; ?>

        <?php if (!is_array($siswaDipilih) || empty($siswaDipilih)): ?>
            <div class="se-warn">Data siswa tidak ditemukan.</div>
        <?php else:
            $idSiswa = (int) ($siswaDipilih['idsiswa'] ?? $idParam);
        ?>
            <div class="se-card">
                <form action="index.php?halaman=updatesiswa&id=<?= $idSiswa ?>" method="POST">
                    <div class="se-field">
                        <label for="namasiswa">Nama Lengkap Siswa</label>
                        <input id="namasiswa" type="text" name="namasiswa" class="se-input" maxlength="50" required value="<?= SiswaEditViewHelper::e($siswaDipilih['namasiswa'] ?? '') ?>">
                    </div>
                    <div class="se-field">
                        <label for="nisn">NISN</label>
                        <input id="nisn" type="text" name="nisn" class="se-input" maxlength="14" required value="<?= SiswaEditViewHelper::e($siswaDipilih['nisn'] ?? '') ?>">
                    </div>
                    <div class="se-field">
                        <label for="kelas">Kelas</label>
                        <input id="kelas" type="text" name="kelas" class="se-input" maxlength="30" required value="<?= SiswaEditViewHelper::e($siswaDipilih['kelas'] ?? '') ?>">
                    </div>
                    <div class="se-field" style="margin-bottom:0">
                        <label for="statuspemilih">Status Memilih</label>
                        <select id="statuspemilih" name="statuspemilih" class="se-input" required>
                            <option value="Belum" <?= $st !== 'sudah' ? 'selected' : '' ?>>Belum</option>
                            <option value="Sudah" <?= $st === 'sudah' ? 'selected' : '' ?>>Sudah</option>
                        </select>
                    </div>
                    <div class="se-foot">
                        <a href="index.php?halaman=siswa" class="se-back"><i class="fas fa-arrow-left"></i><span>Kembali</span></a>
                        <button type="submit" class="se-save"><i class="fas fa-save"></i><span>Simpan Perubahan</span></button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
