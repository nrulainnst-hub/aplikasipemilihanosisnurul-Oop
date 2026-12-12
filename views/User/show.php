<?php

declare(strict_types=1);

use App\Models\User;

final class UserShowViewHelper
{
    public static function e(mixed $val): string
    {
        $s = trim((string) ($val ?? ''));
        return htmlspecialchars($s !== '' ? $s : '-', ENT_QUOTES, 'UTF-8');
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
$userData = UserShowViewHelper::resolveUser($GLOBALS['user'] ?? ($user ?? null), $dbConn, $idParam);
$fotoUrl = is_array($userData) ? UserShowViewHelper::fotoUrl((string) ($userData['foto'] ?? ''), $baseDir) : null;

$pageTitle = 'Detail User';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.us-head,.us-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:18px 22px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.us-head h1{margin:0;font-size:22px;font-weight:800}.us-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.us-card{max-width:780px}
.us-top{display:flex;align-items:center;gap:14px;padding-bottom:16px;margin-bottom:12px;border-bottom:1px solid #edf2f9}.us-av{width:60px;height:60px;border-radius:50%;background:#eff6ff;color:#2563eb;border:2px solid #dbeafe;display:grid;place-items:center;font-size:22px;overflow:hidden;flex-shrink:0}.us-av img{width:100%;height:100%;object-fit:cover;display:block}.us-top h2{margin:0;font-size:18px;font-weight:800}.us-top span{font-size:12.5px;color:#2563eb;font-weight:700}
.us-row{display:grid;grid-template-columns:160px 1fr;gap:12px;padding:10px 0;border-bottom:1px solid #edf2f9;font-size:13.5px}.us-row:last-of-type{border-bottom:0}.us-lbl{font-weight:700;color:#5b6b84}.us-val{font-weight:600;color:#0e2447}
.us-acts{display:flex;align-items:center;gap:10px;margin-top:18px;flex-wrap:wrap}
.us-edit{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;background:#fef3c7;color:#b45309!important;font-size:13px;font-weight:700;text-decoration:none}.us-edit:hover{background:#fde68a;text-decoration:none}
.us-back{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;background:#2563eb;color:#fff!important;font-size:13px;font-weight:700;text-decoration:none}.us-back:hover{background:#1d4ed8;text-decoration:none}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}.us-row{grid-template-columns:1fr;gap:4px}}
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
        <div class="us-head">
            <h1>Detail User</h1>
            <p>Informasi lengkap akun pengguna E-Voting OSIS Nurul.</p>
        </div>

        <div class="us-card">
            <?php if (!is_array($userData) || empty($userData)): ?>
                <p style="margin:0 0 14px;color:#5b6b84;">Data user tidak ditemukan.</p>
            <?php else:
                $idVal = (int) ($userData['iduser'] ?? $userData['id'] ?? $idParam);
                $namaVal = (string) ($userData['namauser'] ?? $userData['nama'] ?? $userData['username'] ?? '-');
                $roleVal = (string) ($userData['role'] ?? '-');
            ?>
                <div class="us-top">
                    <span class="us-av">
                        <?php if ($fotoUrl !== null): ?><img src="<?= UserShowViewHelper::e($fotoUrl) ?>" alt="<?= UserShowViewHelper::e($namaVal) ?>"><?php else: ?><i class="fas fa-user"></i><?php endif; ?>
                    </span>
                    <div>
                        <h2><?= UserShowViewHelper::e($namaVal) ?></h2>
                        <span><?= UserShowViewHelper::e(ucfirst($roleVal)) ?></span>
                    </div>
                </div>

                <div class="us-row"><div class="us-lbl">ID User</div><div class="us-val">#<?= $idVal ?></div></div>
                <div class="us-row"><div class="us-lbl">Nama Lengkap</div><div class="us-val"><?= UserShowViewHelper::e($userData['namauser'] ?? $userData['nama'] ?? '-') ?></div></div>
                <div class="us-row"><div class="us-lbl">Username</div><div class="us-val"><?= UserShowViewHelper::e($userData['username'] ?? '-') ?></div></div>
                <div class="us-row"><div class="us-lbl">Role</div><div class="us-val"><?= UserShowViewHelper::e($roleVal) ?></div></div>
                <div class="us-row"><div class="us-lbl">No. HP</div><div class="us-val"><?= UserShowViewHelper::e($userData['nohp'] ?? $userData['no_hp'] ?? '-') ?></div></div>
                <div class="us-row"><div class="us-lbl">Alamat</div><div class="us-val"><?= UserShowViewHelper::e($userData['alamat'] ?? '-') ?></div></div>
            <?php endif; ?>

            <div class="us-acts">
                <?php if (is_array($userData) && !empty($userData)):
                    $idEdit = (int) ($userData['iduser'] ?? $userData['id'] ?? $idParam);
                ?>
                    <a href="index.php?halaman=edituser&id=<?= $idEdit ?>" class="us-edit"><i class="fas fa-edit"></i><span>Edit User</span></a>
                <?php endif; ?>
                <a href="index.php?halaman=user" class="us-back"><i class="fas fa-arrow-left"></i><span>Kembali ke Daftar</span></a>
            </div>
        </div>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
