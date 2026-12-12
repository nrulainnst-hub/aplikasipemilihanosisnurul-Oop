<?php
declare(strict_types=1);

$aktif = strtolower((string) ($_GET['halaman'] ?? 'dashboardadmin'));$menus = [
    ['halaman' => 'dashboardadmin', 'icon' => 'fa-gauge', 'label' => 'Dashboard Admin'],
    ['halaman' => 'user', 'icon' => 'fa-user-gear', 'label' => 'Data User'],
    ['halaman' => 'siswa', 'icon' => 'fa-user-graduate', 'label' => 'Data Siswa'],
    ['halaman' => 'guru', 'icon' => 'fa-chalkboard-user', 'label' => 'Data Guru'],
    ['halaman' => 'kategoriadmin', 'icon' => 'fa-layer-group', 'label' => 'Data Kategori'],
    ['halaman' => 'kandidatadmin', 'icon' => 'fa-users', 'label' => 'Data Kandidat'],
    ['halaman' => 'pemilihan', 'icon' => 'fa-check-to-slot', 'label' => 'Data Pemilihan'],
    ['halaman' => 'detailpemilihan', 'icon' => 'fa-list-check', 'label' => 'Detail Pemilihan'],
    ['halaman' => 'hasilpemilihan', 'icon' => 'fa-square-poll-vertical', 'label' => 'Hasil Pemilihan'],
];
?>

<style>
    .osis-sidebar {
        width: 245px;
        flex-shrink: 0;
        background: #102b50;
        color: #cbd5e1;
        min-height: calc(100vh - 61px);
        padding: 20px 14px;
    }
    .osis-sidebar-title {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.4px;
        color: #93c5fd;
        padding: 0 12px 10px;
        text-transform: uppercase;
    }
    .osis-sidebar-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 11px 13px;
        border-radius: 11px;
        font-size: 13.5px;
        font-weight: 650;
        color: #dbeafe;
        margin-bottom: 4px;
        transition: .2s;
    }
    .osis-sidebar-link:hover,
    .osis-sidebar-link.active {
        background: #2563eb;
        color: #ffffff;
    }
    @media (max-width: 820px) {
        .osis-sidebar {
            width: 100%;
            min-height: auto;
        }
    }
</style>

<aside class="osis-sidebar">
    <div class="osis-sidebar-title">Menu Administrator</div>
    <?php foreach ($menus as$m): ?>
        <a href="<?= escape(base_url('index.php?halaman=' . $m['halaman'])) ?>"
           class="osis-sidebar-link <?= $aktif ===$m['halaman'] ? 'active' : '' ?>">
            <i class="fas <?= escape($m['icon']) ?>" style="width:16px;text-align:center;"></i>
            <span><?= escape($m['label']) ?></span>
        </a>
    <?php endforeach; ?>
</aside>
