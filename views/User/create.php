<?php

declare(strict_types=1);

final class UserCreateFormHelper
{
    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$flashErr = (string) ($_SESSION['_flash']['error'] ?? $_SESSION['flash_error'] ?? '');
unset($_SESSION['_flash']['error'], $_SESSION['flash_error']);

$pageTitle = 'Tambah User';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.uf-head,.uf-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:18px 22px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.uf-head h1{margin:0;font-size:22px;font-weight:800}.uf-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.uf-card{max-width:860px}
.uf-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px}
.uf-field{display:flex;flex-direction:column;gap:6px}.uf-field label{font-size:13px;font-weight:700}
.uf-input{width:100%;padding:10px 13px;border:1px solid #cbd5e1;border-radius:10px;font-size:13.5px;color:#0e2447;background:#fff;transition:.15s}
.uf-input:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.uf-actions{display:flex;align-items:center;gap:10px;margin-top:18px;flex-wrap:wrap}
.uf-save{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border:0;border-radius:10px;background:#2563eb;color:#fff;font-size:13.5px;font-weight:700;cursor:pointer}.uf-save:hover{background:#1d4ed8}
.uf-back{display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:10px;background:#f1f5f9;color:#0e2447!important;font-size:13.5px;font-weight:700;text-decoration:none}.uf-back:hover{background:#e2e8f0;text-decoration:none}
.uf-err{padding:11px 14px;border-radius:10px;background:#fef3f2;color:#b42318;border:1px solid #fecdca;font-weight:600;max-width:860px}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}.uf-grid{grid-template-columns:1fr}}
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
        <div class="uf-head">
            <h1>Tambah User</h1>
            <p>Tambahkan akun administrator atau petugas baru E-Voting OSIS Nurul.</p>
        </div>

        <?php if ($flashErr !== ''): ?><div class="uf-err"><?= UserCreateFormHelper::e($flashErr) ?></div><?php endif; ?>

        <div class="uf-card">
            <form action="index.php?halaman=storeuser" method="POST" enctype="multipart/form-data">
                <div class="uf-grid">
                    <div class="uf-field">
                        <label for="namauser">Nama Lengkap</label>
                        <input type="text" id="namauser" name="namauser" class="uf-input" required placeholder="Contoh: Maya Mustika">
                    </div>
                    <div class="uf-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="uf-input" required placeholder="Contoh: mayamustika1">
                    </div>
                    <div class="uf-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="uf-input" required minlength="8" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="uf-field">
                        <label for="role">Role</label>
                        <select id="role" name="role" class="uf-input" required>
                            <option value="admin">Administrator</option>
                            <option value="petugas">Petugas</option>
                        </select>
                    </div>
                    <div class="uf-field">
                        <label for="nohp">No. HP</label>
                        <input type="text" id="nohp" name="nohp" class="uf-input" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="uf-field">
                        <label for="foto">Foto Profil (Opsional)</label>
                        <input type="file" id="foto" name="foto" class="uf-input" accept="image/*">
                    </div>
                </div>

                <div class="uf-field" style="margin-top:14px">
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat" class="uf-input" required placeholder="Alamat lengkap">
                </div>

                <div class="uf-actions">
                    <button type="submit" class="uf-save"><i class="fas fa-save"></i><span>Simpan User</span></button>
                    <a href="index.php?halaman=user" class="uf-back"><i class="fas fa-arrow-left"></i><span>Kembali</span></a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
