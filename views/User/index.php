<?php

declare(strict_types=1);

final class UserIndexViewHelper
{
    public static function e(mixed $val): string
    {
        $s = trim((string) ($val ?? ''));
        return htmlspecialchars($s !== '' ? $s : '-', ENT_QUOTES, 'UTF-8');
    }

    public static function badge(string $role): string
    {
        $r = strtolower(trim($role));
        if (str_contains($r, 'admin')) {
            return 'u-b-adm';
        }
        if (str_contains($r, 'petugas')) {
            return 'u-b-pet';
        }
        return 'u-b-def';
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

    /** @return array{rows: array<int, array<string, mixed>>, error: string} */
    public static function loadUsers(mixed $supplied, ?mysqli $db): array
    {
        if (is_array($supplied) && !empty($supplied)) {
            return ['rows' => $supplied, 'error' => ''];
        }
        if (!$db instanceof mysqli) {
            return ['rows' => [], 'error' => 'Koneksi database belum tersedia.'];
        }
        foreach (['user', 'users'] as $tbl) {
            $res = $db->query("SHOW COLUMNS FROM `{$tbl}`");
            if (!$res) {
                continue;
            }
            $cols = [];
            while ($c = $res->fetch_assoc()) {
                if (!empty($c['Field'])) {
                    $cols[] = strtolower((string) $c['Field']);
                }
            }
            if (empty($cols)) {
                continue;
            }
            $pick = static function (array $cands, ?string $def = null) use ($cols): ?string {
                foreach ($cands as $cand) {
                    if (in_array(strtolower($cand), $cols, true)) {
                        return $cand;
                    }
                }
                return $def;
            };
            $cId   = $pick(['iduser', 'id_user', 'id'], $cols[0]);
            $cNama = $pick(['namauser', 'nama', 'nama_user', 'namalengkap', 'name']);
            $cUname = $pick(['username', 'user_name', 'email']);
            $cRole = $pick(['role', 'level', 'hak_akses']);
            $cHp   = $pick(['nohp', 'no_hp', 'telepon', 'telp', 'hp']);
            $cAlmt = $pick(['alamat', 'address']);
            $cFoto = $pick(['foto', 'avatar', 'photo', 'gambar']);

            $sel = [
                "`{$cId}` AS iduser",
                $cNama ? "`{$cNama}` AS nama" : "'-' AS nama",
                $cUname ? "`{$cUname}` AS username" : "'-' AS username",
                $cRole ? "`{$cRole}` AS role" : "'User' AS role",
                $cHp ? "`{$cHp}` AS no_hp" : "'-' AS no_hp",
                $cAlmt ? "`{$cAlmt}` AS alamat" : "'-' AS alamat",
                $cFoto ? "`{$cFoto}` AS foto" : "'' AS foto",
            ];
            $q = $db->query("SELECT " . implode(', ', $sel) . " FROM `{$tbl}` ORDER BY `{$cId}` ASC");
            if (!$q) {
                return ['rows' => [], 'error' => $db->error];
            }
            $rows = [];
            while ($r = $q->fetch_assoc()) {
                $rows[] = $r;
            }
            return ['rows' => $rows, 'error' => ''];
        }
        return ['rows' => [], 'error' => 'Tabel user tidak ditemukan pada database.'];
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

$loaded = UserIndexViewHelper::loadUsers($GLOBALS['users'] ?? $GLOBALS['dataUser'] ?? ($users ?? null), $dbConn);
$users = $loaded['rows'];
$dbError = $loaded['error'];

$flashOk = (string) ($_SESSION['_flash']['success'] ?? $_SESSION['flash_success'] ?? $_SESSION['success'] ?? '');
$flashErr = (string) ($_SESSION['_flash']['error'] ?? $_SESSION['flash_error'] ?? $_SESSION['error'] ?? '');
unset($_SESSION['_flash'], $_SESSION['flash_success'], $_SESSION['success'], $_SESSION['flash_error'], $_SESSION['error']);

$pageTitle = 'Data User';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.u-head,.u-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.u-head h1{margin:0;font-size:22px;font-weight:800}.u-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.u-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;flex-wrap:wrap}
.u-top h2{margin:0;font-size:16px;font-weight:700}
.u-btn{display:inline-flex;align-items:center;gap:7px;padding:9px 15px;border-radius:9px;background:#2563eb;color:#fff!important;font-weight:700;font-size:13px;text-decoration:none}
.u-btn:hover{background:#1d4ed8;text-decoration:none}
.u-tbl{width:100%;min-width:820px;border-collapse:collapse;font-size:13.5px}.u-tbl th,.u-tbl td{padding:11px 13px;border-bottom:1px solid #edf2f9;text-align:left;vertical-align:middle}
.u-tbl th{background:#f4f8ff;font-size:12px;text-transform:uppercase;border-top:1px solid #d7e5fb}
.u-av{width:38px;height:38px;border-radius:50%;background:#eff6ff;color:#2563eb;border:1px solid #dbeafe;display:grid;place-items:center;overflow:hidden}.u-av img{width:100%;height:100%;object-fit:cover;display:block}
.u-b-adm{padding:4px 10px;border-radius:7px;background:#dbeafe;color:#1d4ed8;font-size:12px;font-weight:700}.u-b-pet{padding:4px 10px;border-radius:7px;background:#e0f2fe;color:#0369a1;font-size:12px;font-weight:700}.u-b-def{padding:4px 10px;border-radius:7px;background:#f1f5f9;color:#334155;font-size:12px;font-weight:700}
.u-acts{display:inline-flex;gap:6px}.u-act{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;border:0;cursor:pointer;text-decoration:none}
.u-v{background:#e0f2fe;color:#0284c7}.u-e{background:#fef3c7;color:#d97706}.u-d{background:#fee2e2;color:#dc2626}
.u-ok{padding:11px 14px;border-radius:10px;background:#dcfce7;color:#166534;font-weight:600}.u-err{padding:11px 14px;border-radius:10px;background:#fef3f2;color:#b42318;border:1px solid #fecdca;font-weight:600}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}}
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
        <div class="u-head">
            <h1>Data User</h1>
            <p>Kelola akun administrator dan petugas E-Voting OSIS Nurul.</p>
        </div>

        <?php if ($flashOk !== ''): ?><div class="u-ok"><?= UserIndexViewHelper::e($flashOk) ?></div><?php endif; ?>
        <?php if ($flashErr !== ''): ?><div class="u-err"><?= UserIndexViewHelper::e($flashErr) ?></div><?php endif; ?>
        <?php if ($dbError !== ''): ?><div class="u-err"><strong>Data user gagal dimuat:</strong> <?= UserIndexViewHelper::e($dbError) ?></div><?php endif; ?>

        <div class="u-card">
            <div class="u-top">
                <h2><i class="fas fa-users text-primary mr-1"></i>Daftar User</h2>
                <a href="index.php?halaman=createuser" class="u-btn"><i class="fas fa-plus"></i><span>Tambah User</span></a>
            </div>
            <div style="overflow-x:auto">
                <table class="u-tbl">
                    <thead>
                        <tr>
                            <th style="width:55px;text-align:center">No.</th>
                            <th style="width:72px;text-align:center">Foto</th>
                            <th>Nama User</th>
                            <th>Username</th>
                            <th style="width:130px;text-align:center">Role</th>
                            <th style="width:145px">No. HP</th>
                            <th>Alamat</th>
                            <th style="width:125px;text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr><td colspan="8" style="text-align:center;padding:28px;color:#5b6b84;">Belum ada data user pada database.</td></tr>
                        <?php else: ?>
                            <?php foreach ($users as $i => $u):
                                $idU = (int) ($u['iduser'] ?? $u['id'] ?? 0);
                                $roleU = (string) ($u['role'] ?? 'User');
                                $foto = UserIndexViewHelper::fotoUrl((string) ($u['foto'] ?? ''), $baseDir);
                                $namaU = (string) ($u['nama'] ?? $u['namauser'] ?? '-');
                            ?>
                                <tr>
                                    <td style="text-align:center"><?= $i + 1 ?></td>
                                    <td style="text-align:center">
                                        <div class="u-av" style="margin:0 auto">
                                            <?php if ($foto !== null): ?><img src="<?= UserIndexViewHelper::e($foto) ?>" alt="<?= UserIndexViewHelper::e($namaU) ?>"><?php else: ?><i class="fas fa-user"></i><?php endif; ?>
                                        </div>
                                    </td>
                                    <td><strong><?= UserIndexViewHelper::e($namaU) ?></strong></td>
                                    <td><?= UserIndexViewHelper::e($u['username'] ?? '-') ?></td>
                                    <td style="text-align:center"><span class="<?= UserIndexViewHelper::badge($roleU) ?>"><?= UserIndexViewHelper::e($roleU) ?></span></td>
                                    <td><?= UserIndexViewHelper::e($u['no_hp'] ?? $u['nohp'] ?? '-') ?></td>
                                    <td><?= UserIndexViewHelper::e($u['alamat'] ?? '-') ?></td>
                                    <td style="text-align:center">
                                        <div class="u-acts">
                                            <a href="index.php?halaman=showuser&id=<?= $idU ?>" class="u-act u-v" title="Detail"><i class="fas fa-eye"></i></a>
                                            <a href="index.php?halaman=edituser&id=<?= $idU ?>" class="u-act u-e" title="Edit"><i class="fas fa-edit"></i></a>
                                            <form action="index.php?halaman=deleteuser&id=<?= $idU ?>" method="POST" style="display:inline;margin:0" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                <button type="submit" class="u-act u-d" title="Hapus"><i class="fas fa-trash"></i></button>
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
