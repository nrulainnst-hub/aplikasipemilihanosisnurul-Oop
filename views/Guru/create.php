<?php

declare(strict_types=1);

final class GuruCreateViewHelper
{
    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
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

$roleSess = strtolower(trim((string) ($_SESSION['role'] ?? 'admin')));
$flash = $_SESSION['_flash'] ?? [];
unset($_SESSION['_flash']);

$title = 'Tambah Guru';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.gc-head,.gc-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:18px 22px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.gc-head h1{margin:0;font-size:22px;font-weight:800}.gc-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.gc-card{max-width:780px}
.gc-field{margin-bottom:14px}.gc-field label{display:block;margin-bottom:6px;font-size:13px;font-weight:700}
.gc-input{width:100%;height:42px;padding:0 13px;border:1px solid #cbd5e1;border-radius:10px;background:#f8fbff;color:#0e2447;font-size:13.5px}.gc-input:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.gc-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:18px}
.gc-back{display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:10px;background:#e6efff;color:#0e2447!important;font-size:13.5px;font-weight:700;text-decoration:none}.gc-back:hover{background:#dbeafe;text-decoration:none}
.gc-save{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border:0;border-radius:10px;background:#2563eb;color:#fff;font-size:13.5px;font-weight:700;cursor:pointer}.gc-save:hover{background:#1d4ed8}
.gc-err{padding:11px 14px;border-radius:10px;background:#fff1f2;color:#be123c;border:1px solid #fecdd3;font-weight:600;max-width:780px}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}}
</style>

<div class="stay-shell">
    <?php GuruCreateViewHelper::renderSidebar($roleSess); ?>

    <main class="stay-sheet">
        <div class="gc-head">
            <h1>Tambah Guru</h1>
            <p>Tambahkan data pemilih dewan guru baru E-Voting OSIS Nurul.</p>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="gc-err"><?= GuruCreateViewHelper::e($flash['error']) ?></div>
        <?php endif; ?>

        <div class="gc-card">
            <form action="index.php?halaman=storeguru" method="POST">
                <div class="gc-field">
                    <label for="namaguru">Nama Lengkap Guru</label>
                    <input id="namaguru" type="text" name="namaguru" class="gc-input" maxlength="80" required placeholder="Contoh: Drs. Ahmad Fauzi">
                </div>
                <div class="gc-field" style="margin-bottom:0">
                    <label for="nip">NIP</label>
                    <input id="nip" type="text" name="nip" class="gc-input" maxlength="30" required placeholder="Contoh: 198501012010011001">
                </div>
                <div class="gc-foot">
                    <a href="index.php?halaman=guru" class="gc-back"><i class="fas fa-arrow-left"></i><span>Kembali</span></a>
                    <button type="submit" class="gc-save"><i class="fas fa-save"></i><span>Simpan Guru</span></button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php
require_once dirname(__DIR__) . '/component/user/footer.php';
require_once dirname(__DIR__) . '/component/footerjs.php';
