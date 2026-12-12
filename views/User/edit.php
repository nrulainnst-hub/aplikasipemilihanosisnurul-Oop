<?php

declare(strict_types=1);

use App\Models\User;

final class UserEditViewHelper
{
    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /** @return ?array<string, mixed> */
    public static function resolveUser(mixed $supplied, ?mysqli $db, int $id): ?array
    {
        if (is_array($supplied) && !empty($supplied)) {
            return $supplied;
        }
        if ($id <= 0 || !$db instanceof mysqli) {
            return null;
        }
        if (class_exists(User::class)) {
            try {
                $found = (new User($db))->getById($id);
                if (is_array($found)) {
                    return $found;
                }
            } catch (\Throwable) {
            }
        }
        $st = $db->prepare("SELECT * FROM `user` WHERE `iduser` = ? LIMIT 1");
        if (!$st) {
            return null;
        }
        $st->bind_param('i', $id);
        $st->execute();
        $row = $st->get_result()->fetch_assoc() ?: null;
        $st->close();
        return $row;
    }

    public static function fotoUrl(string $fotoRaw, string $baseDir): ?string
    {
        $clean = trim($fotoRaw);
        if ($clean === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $clean)) {
            return $clean;
        }
        $rel = ltrim(str_replace('\\', '/', $clean), '/');
        foreach ([$rel, 'uploads/user/' . $rel, 'uploads/foto/' . $rel, 'assets/images/user/' . $rel, 'assets/images/' . $rel] as $c) {
            if (is_file($baseDir . '/' . $c)) {
                return function_exists('base_url') ? base_url($c) : $c;
            }
        }
        return null;
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseDir = dirname(__DIR__, 2);
$dbConn = null;
foreach (['koneksi', 'conn', 'db'] as $v) {
    if (($$v ?? null) instanceof mysqli) {
        $dbConn = $$v;
        break;
    }
    if (($GLOBALS[$v] ?? null) instanceof mysqli) {
        $dbConn = $GLOBALS[$v];
        break;
    }
}

$idParam = (int) ($id ?? $_GET['id'] ?? 0);
$userData = UserEditViewHelper::resolveUser($GLOBALS['user'] ?? ($user ?? null), $dbConn, $idParam);
$idVal = (int) ($userData['iduser'] ?? $userData['id'] ?? $idParam);
$roleVal = strtolower(trim((string) ($userData['role'] ?? 'admin')));
$fotoPreview = is_array($userData) ? UserEditViewHelper::fotoUrl((string) ($userData['foto'] ?? ''), $baseDir) : null;

$flashErr = (string) ($_SESSION['_flash']['error'] ?? $_SESSION['flash_error'] ?? '');
unset($_SESSION['_flash']['error'], $_SESSION['flash_error']);

$pageTitle = 'Edit User';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.ue-head,.ue-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:18px 22px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.ue-head h1{margin:0;font-size:22px;font-weight:800}.ue-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.ue-card{max-width:860px}
.ue-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px}
.ue-field{display:flex;flex-direction:column;gap:6px}.ue-field label{font-size:13px;font-weight:700}
.ue-input{width:100%;padding:10px 13px;border:1px solid #cbd5e1;border-radius:10px;font-size:13.5px;color:#0e2447;background:#fff;transition:.15s}
.ue-input:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.ue-foto-box{display:flex;align-items:center;gap:12px;margin-top:4px}.ue-av{width:50px;height:50px;border-radius:50%;background:#eff6ff;color:#2563eb;border:1px solid #dbeafe;display:grid;place-items:center;overflow:hidden;flex-shrink:0}.ue-av img{width:100%;height:100%;object-fit:cover;display:block}
.ue-actions{display:flex;align-items:center;gap:10px;margin-top:18px;flex-wrap:wrap}
.ue-save{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border:0;border-radius:10px;background:#2563eb;color:#fff;font-size:13.5px;font-weight:700;cursor:pointer}.ue-save:hover{background:#1d4ed8}
.ue-back{display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:10px;background:#f1f5f9;color:#0e2447!important;font-size:13.5px;font-weight:700;text-decoration:none}.ue-back:hover{background:#e2e8f0;text-decoration:none}
.ue-err{padding:11px 14px;border-radius:10px;background:#fef3f2;color:#b42318;border:1px solid #fecdca;font-weight:600;max-width:860px}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}.ue-grid{grid-template-columns:1fr}}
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
        <div class="ue-head">
            <h1>Edit User</h1>
            <p>Perbarui data akun administrator atau petugas E-Voting OSIS Nurul.</p>
        </div>

        <?php if ($flashErr !== ''): ?><div class="ue-err"><?= UserEditViewHelper::e($flashErr) ?></div><?php endif; ?>

        <div class="ue-card">
            <?php if (!is_array($userData) || empty($userData)): ?>
                <p style="margin:0 0 14px;color:#5b6b84;">Data user tidak ditemukan.</p>
                <a href="index.php?halaman=user" class="ue-back"><i class="fas fa-arrow-left"></i><span>Kembali</span></a>
            <?php else: ?>
                <form action="index.php?halaman=updateuser&id=<?= $idVal ?>" method="POST" enctype="multipart/form-data">
                    <div class="ue-grid">
                        <div class="ue-field">
                            <label for="namauser">Nama Lengkap</label>
                            <input type="text" id="namauser" name="namauser" class="ue-input" required value="<?= UserEditViewHelper::e($userData['namauser'] ?? $userData['nama'] ?? '') ?>">
                        </div>
                        <div class="ue-field">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" class="ue-input" required value="<?= UserEditViewHelper::e($userData['username'] ?? '') ?>">
                        </div>
                        <div class="ue-field">
                            <label for="role">Role</label>
                            <select id="role" name="role" class="ue-input" required>
                                <option value="admin" <?= $roleVal === 'admin' ? 'selected' : '' ?>>Administrator</option>
                                <option value="petugas" <?= $roleVal === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                            </select>
                        </div>
                        <div class="ue-field">
                            <label for="nohp">No. HP</label>
                            <input type="text" id="nohp" name="nohp" class="ue-input" value="<?= UserEditViewHelper::e($userData['nohp'] ?? $userData['no_hp'] ?? '') ?>">
                        </div>
                        <div class="ue-field">
                            <label for="password">Password Baru (Opsional)</label>
                            <input type="password" id="password" name="password" class="ue-input" minlength="8" placeholder="Kosongkan jika tidak diubah">
                        </div>
                        <div class="ue-field">
                            <label for="foto">Foto Profil (Opsional)</label>
                            <div class="ue-foto-box">
                                <span class="ue-av">
                                    <?php if ($fotoPreview !== null): ?><img src="<?= UserEditViewHelper::e($fotoPreview) ?>" alt="Foto"><?php else: ?><i class="fas fa-user"></i><?php endif; ?>
                                </span>
                                <input type="file" id="foto" name="foto" class="ue-input" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="ue-field" style="margin-top:14px">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" class="ue-input" required value="<?= UserEditViewHelper::e($userData['alamat'] ?? '') ?>">
                    </div>

                    <div class="ue-actions">
                        <button type="submit" class="ue-save"><i class="fas fa-save"></i><span>Simpan Perubahan</span></button>
                        <a href="index.php?halaman=user" class="ue-back"><i class="fas fa-arrow-left"></i><span>Kembali</span></a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
