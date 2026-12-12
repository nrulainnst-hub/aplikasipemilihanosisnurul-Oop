<?php
declare(strict_types=1);

final class PemilihNavbarPresenter
{
    public static function escape($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function routeUrl(string $halaman): string
    {
        $url = 'index.php?halaman=' . rawurlencode($halaman);
        return function_exists('base_url') ? base_url($url) : $url;
    }

    public static function getDisplayName(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        foreach (['username', 'nama_pemilih', 'namasiswa', 'namaguru'] as $key) {
            if (!empty($_SESSION[$key]) && is_string($_SESSION[$key])) {
                return trim($_SESSION[$key]);
            }
        }

        if (!empty($_SESSION['auth_pemilih']['nama']) && is_string($_SESSION['auth_pemilih']['nama'])) {
            return trim($_SESSION['auth_pemilih']['nama']);
        }

        return 'Pemilih';
    }

    public static function getRoleLabel(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        $role = (string) ($_SESSION['role'] ?? $_SESSION['role_pemilih'] ?? $_SESSION['auth_pemilih']['role'] ?? 'Pemilih');
        $clean = trim($role);
        return $clean !== '' ? ucfirst(strtolower($clean)) : 'Pemilih';
    }
}

$currentHalaman = strtolower(trim((string) ($_GET['halaman'] ?? 'dashboardpemilih')));
$namaUserNav    = PemilihNavbarPresenter::getDisplayName();
$roleUserNav    = PemilihNavbarPresenter::getRoleLabel();
?>

<style>
.pm-topbar {
    position: sticky;
    top: 0;
    z-index: 60;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    font-family: inherit;
}

.pm-topbar * {
    box-sizing: border-box;
}

.pm-topbar-inner {
    max-width: 1140px;
    margin: 0 auto;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.pm-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: #0e2447;
    font-weight: 800;
    font-size: 16px;
}

.pm-brand-badge {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    background: linear-gradient(135deg, #2563eb, #0284c7);
    color: #ffffff;
    font-size: 15px;
}

.pm-nav-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.pm-nav-list li {
    list-style: none;
    margin: 0;
    padding: 0;
}

.pm-nav-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 13px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 650;
    color: #475569;
    text-decoration: none;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.pm-nav-link:hover,
.pm-nav-link.is-active {
    background: #eff6ff;
    color: #2563eb;
}

.pm-user-box {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.pm-user-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #0e2447;
    font-size: 13px;
    font-weight: 700;
}

.pm-user-role {
    padding: 2px 8px;
    border-radius: 999px;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 11px;
    font-weight: 800;
}

.pm-logout-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 13px;
    border-radius: 10px;
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #be123c;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.pm-logout-btn:hover {
    background: #be123c;
    color: #ffffff;
}
</style>

<header class="pm-topbar">
    <div class="pm-topbar-inner">
        <a href="<?= PemilihNavbarPresenter::escape(PemilihNavbarPresenter::routeUrl('dashboardpemilih')) ?>" class="pm-brand">
            <span class="pm-brand-badge"><i class="fas fa-vote-yea"></i></span>
            <span>E-Voting OSIS Nurul</span>
        </a>

        <ul class="pm-nav-list">
            <li>
                <a href="<?= PemilihNavbarPresenter::escape(PemilihNavbarPresenter::routeUrl('dashboardpemilih')) ?>"
                   class="pm-nav-link <?= $currentHalaman === 'dashboardpemilih' ? 'is-active' : '' ?>">
                    <i class="fas fa-home"></i>
                    <span>Dashboard Pemilih</span>
                </a>
            </li>
           
        </ul>

        <div class="pm-user-box">
            <div class="pm-user-chip">
                <i class="fas fa-user-circle" style="color:#2563eb;"></i>
                <span><?= PemilihNavbarPresenter::escape($namaUserNav) ?></span>
                <span class="pm-user-role"><?= PemilihNavbarPresenter::escape($roleUserNav) ?></span>
            </div>

            <a href="<?= PemilihNavbarPresenter::escape(PemilihNavbarPresenter::routeUrl('logout')) ?>" class="pm-logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
        </div>
    </div>
</header>