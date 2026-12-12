<?php

declare(strict_types=1);

use App\Models\User;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

final class NavbarUserSessionService
{
    private string $baseDir;
    private ?mysqli $db;

    public function __construct(string $baseDir, ?mysqli $db = null)
    {
        $this->baseDir = rtrim($baseDir, '/\\');
        $this->db = $db;
    }

    /** @return array{id:int,nama:string,username:string,role:string,alamat:string,nohp:string,fotoUrl:?string,inisial:string,isLogin:bool} */
    public function resolve(): array
    {
        $sessUser = is_array($_SESSION['user'] ?? null) ? $_SESSION['user'] : [];
        $id = (int) ($_SESSION['iduser'] ?? $_SESSION['id'] ?? $sessUser['iduser'] ?? $sessUser['id'] ?? 0);
        $uname = trim((string) ($_SESSION['username'] ?? $sessUser['username'] ?? ''));

        $row = [];
        if ($this->db instanceof mysqli && class_exists(User::class)) {
            try {
                $model = new User($this->db);
                if ($id > 0) {
                    $found = $model->getById($id);
                    if (is_array($found)) {
                        $row = $found;
                    }
                }
                if (empty($row) && $uname !== '') {
                    $found = $model->getByUsername($uname);
                    if (is_array($found)) {
                        $row = $found;
                        $id = (int) ($found['iduser'] ?? $id);
                    }
                }
            } catch (\Throwable) {
            }
        }

        $nama = trim((string) ($row['namauser'] ?? $_SESSION['nama'] ?? $sessUser['namauser'] ?? $sessUser['nama'] ?? $uname ?: 'Pengguna'));
        $username = trim((string) ($row['username'] ?? $uname ?: $nama));
        $roleRaw = strtolower(trim((string) ($row['role'] ?? $_SESSION['role'] ?? $sessUser['role'] ?? 'admin')));
        $role = $roleRaw === 'petugas' ? 'Petugas Pemilihan' : 'Administrator';
        $alamat = trim((string) ($row['alamat'] ?? $_SESSION['alamat'] ?? $sessUser['alamat'] ?? ''));
        $nohp = trim((string) ($row['nohp'] ?? $_SESSION['nohp'] ?? $sessUser['nohp'] ?? ''));
        $fotoRaw = trim((string) ($row['foto'] ?? $_SESSION['foto'] ?? $sessUser['foto'] ?? ''));
        $inisial = strtoupper(function_exists('mb_substr') ? mb_substr($nama, 0, 1) : substr($nama, 0, 1));

        return [
            'id'       => $id,
            'nama'     => $nama !== '' ? $nama : 'Pengguna',
            'username' => $username !== '' ? $username : '-',
            'role'     => $role,
            'alamat'   => $alamat !== '' ? $alamat : 'Belum diisi',
            'nohp'     => $nohp !== '' ? $nohp : 'Belum diisi',
            'fotoUrl'  => $this->resolveFoto($fotoRaw),
            'inisial'  => $inisial !== '' ? $inisial : 'U',
            'isLogin'  => !empty($_SESSION['login']) || $id > 0 || $uname !== '',
        ];
    }

    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? '-'), ENT_QUOTES, 'UTF-8');
    }

    private function resolveFoto(string $foto): ?string
    {
        if ($foto === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $foto)) {
            return $foto;
        }
        $rel = ltrim(str_replace('\\', '/', $foto), '/');
        $prefix = function_exists('base_url') ? rtrim((string) base_url(''), '/') . '/' : '';
        foreach ([$rel, 'uploads/user/' . $rel, 'assets/images/user/' . $rel, 'assets/images/' . $rel] as $c) {
            if (is_file($this->baseDir . '/' . $c)) {
                return $prefix . $c;
            }
        }
        return null;
    }
}

$dbNav = isset($koneksi) && ($koneksi instanceof mysqli)
    ? $koneksi
    : ((isset($GLOBALS['koneksi']) && ($GLOBALS['koneksi'] instanceof mysqli)) ? $GLOBALS['koneksi'] : null);

$navProfil = (new NavbarUserSessionService(dirname(__DIR__, 3), $dbNav))->resolve();
$teksSapaanNavbar = ($navProfil['username'] !== '-') ? 'Hello, Selamat Datang, ' . $navProfil['username'] : 'Pengguna';
$logoutHref = function_exists('base_url') ? base_url('index.php?halaman=logout') : 'index.php?halaman=logout';
$editHref = $navProfil['id'] > 0
    ? (function_exists('base_url') ? base_url('index.php?halaman=edituser&id=' . $navProfil['id']) : 'index.php?halaman=edituser&id=' . $navProfil['id'])
    : (function_exists('base_url') ? base_url('index.php?halaman=user') : 'index.php?halaman=user');
?>

<?php if ($navProfil['isLogin']): ?>
<style>
.top-stay-bar{position:sticky;top:0;z-index:1040;height:56px;padding:0 22px;background:#fff;border-bottom:1px solid #d7e5fb;display:flex;align-items:center;justify-content:space-between;gap:12px;font-family:'Segoe UI',system-ui,sans-serif;font-size:13.5px;color:#0e2447}
.top-brand{font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.top-right{display:flex;align-items:center;gap:10px;position:relative}
.top-chip{display:inline-flex;align-items:center;gap:9px;padding:4px 12px 4px 5px;border-radius:11px;background:#f4f8ff;border:1px solid #d7e5fb;color:#0e2447;font-size:12.5px;font-weight:700;cursor:pointer}
.top-chip:hover{background:#e6efff}
.top-av{width:30px;height:30px;border-radius:8px;background:#2563eb;color:#fff;display:grid;place-items:center;font-size:12px;font-weight:800;overflow:hidden;flex-shrink:0}.top-av img{width:100%;height:100%;object-fit:cover;display:block}
.top-pop{display:none;position:absolute;top:calc(100% + 8px);right:0;width:285px;background:#fff;border:1px solid #d7e5fb;border-radius:14px;box-shadow:0 14px 32px rgba(14,36,71,.14);z-index:2050;overflow:hidden;text-align:left}
.top-pop.open{display:block}.top-pop-h{display:flex;align-items:center;gap:10px;padding:12px 14px;background:#f4f8ff;border-bottom:1px solid #e2ebf6}.top-pop-h .top-av{width:42px;height:42px;border-radius:10px}.top-pop-h strong{display:block;font-size:14px}.top-pop-h span{font-size:11.5px;color:#2563eb;font-weight:700}
.top-pop-b{padding:10px 14px;display:flex;flex-direction:column;gap:7px;font-size:12px}.top-pop-b div{display:flex;flex-direction:column;border-bottom:1px dashed #e2ebf6;padding-bottom:5px}.top-pop-b div:last-child{border-bottom:0;padding-bottom:0}.top-pop-b small{color:#64748b;font-size:11px}.top-pop-b span{font-weight:700;color:#0e2447}
.top-pop-f{padding:8px 14px 12px}.top-pop-f a{display:flex;align-items:center;justify-content:center;gap:6px;padding:8px;border-radius:9px;background:#2563eb;color:#fff!important;font-weight:700;font-size:12.5px;text-decoration:none}
.top-out{display:inline-flex;align-items:center;gap:6px;padding:7px 13px;border-radius:9px;background:#fef2f2;color:#dc2626!important;border:1px solid #fecaca;font-size:12.5px;font-weight:700;text-decoration:none;white-space:nowrap}.top-out:hover{background:#dc2626;color:#fff!important;text-decoration:none}
@media print{.top-stay-bar{display:none!important}}
</style>

<div class="top-stay-bar">
    <div class="top-brand"><i class="fas fa-vote-yea text-primary mr-1"></i>E-Voting OSIS Nurul</div>
    <div class="top-right" id="navProfilWrap">
        <button type="button" class="top-chip" id="navProfilBtn" aria-expanded="false">
            <span class="top-av">
                <?php if ($navProfil['fotoUrl'] !== null): ?>
                    <img src="<?= NavbarUserSessionService::e($navProfil['fotoUrl']) ?>" alt="<?= NavbarUserSessionService::e($navProfil['nama']) ?>">
                <?php else: ?>
                    <?= NavbarUserSessionService::e($navProfil['inisial']) ?>
                <?php endif; ?>
            </span>
            <span><?= NavbarUserSessionService::e($navProfil['username']) ?> (<?= NavbarUserSessionService::e($navProfil['role']) ?>)</span>
            <i class="fas fa-chevron-down" style="font-size:10px;color:#5b6b84;"></i>
        </button>

        <div class="top-pop" id="navProfilPop">
            <div class="top-pop-h">
                <span class="top-av">
                    <?php if ($navProfil['fotoUrl'] !== null): ?>
                        <img src="<?= NavbarUserSessionService::e($navProfil['fotoUrl']) ?>" alt="<?= NavbarUserSessionService::e($navProfil['nama']) ?>">
                    <?php else: ?>
                        <?= NavbarUserSessionService::e($navProfil['inisial']) ?>
                    <?php endif; ?>
                </span>
                <div>
                    <strong><?= NavbarUserSessionService::e($navProfil['nama']) ?></strong>
                    <span><?= NavbarUserSessionService::e($navProfil['role']) ?></span>
                </div>
            </div>
            <div class="top-pop-b">
                <div><small>Username</small><span><?= NavbarUserSessionService::e($navProfil['username']) ?></span></div>
                <div><small>Alamat</small><span><?= NavbarUserSessionService::e($navProfil['alamat']) ?></span></div>
                <div><small>Nomor HP</small><span><?= NavbarUserSessionService::e($navProfil['nohp']) ?></span></div>
            </div>
            <div class="top-pop-f">
                <a href="<?= NavbarUserSessionService::e($editHref) ?>"><i class="fas fa-user-edit"></i><span>Edit Profil</span></a>
            </div>
        </div>

        <a href="<?= NavbarUserSessionService::e($logoutHref) ?>" class="top-out" onclick="return confirm('Yakin ingin keluar?')">
            <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
        </a>
    </div>
</div>

<script>
(() => {
    const wrap = document.getElementById('navProfilWrap');
    const btn = document.getElementById('navProfilBtn');
    const pop = document.getElementById('navProfilPop');
    if (!wrap || !btn || !pop) return;
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        btn.setAttribute('aria-expanded', pop.classList.toggle('open') ? 'true' : 'false');
    });
    document.addEventListener('click', (e) => {
        if (!wrap.contains(e.target)) {
            pop.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
})();
</script>
<?php endif; ?>
