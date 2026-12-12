<?php

declare(strict_types=1);

final class SidebarPetugasComponent
{
    /** @return array<int, array{halaman:string,icon:string,label:string}> */
    public static function menus(): array
    {
        return [
            ['halaman' => 'dashboardpetugas', 'icon' => 'fa-gauge',               'label' => 'Dashboard Petugas'],
            ['halaman' => 'siswa',            'icon' => 'fa-user-graduate',      'label' => 'Data Siswa'],
            ['halaman' => 'guru',             'icon' => 'fa-chalkboard-user',    'label' => 'Data Guru'],
            ['halaman' => 'hasilpemilihan',   'icon' => 'fa-square-poll-vertical','label' => 'Hasil Pemilihan'],
        ];
    }

    public static function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function href(string $halaman): string
    {
        $rel = 'index.php?halaman=' . rawurlencode($halaman);
        return function_exists('base_url') ? (string) base_url($rel) : $rel;
    }
}

$aktif = strtolower(trim((string) ($_GET['halaman'] ?? 'dashboardpetugas')));
$menus = SidebarPetugasComponent::menus();
?>

<style>
.pt-side{width:236px;min-width:236px;background:#0e2447;color:#e2ecfb;padding:18px 14px;display:flex;flex-direction:column;gap:6px;font-family:'Segoe UI',system-ui,sans-serif;font-size:13.5px;flex-shrink:0}
.pt-side-title{padding:4px 10px 8px;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#93c5fd}
.pt-side-link{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;color:#dbeafe!important;font-weight:600;text-decoration:none;transition:.16s}.pt-side-link:hover{background:rgba(255,255,255,.09);color:#fff!important;text-decoration:none}.pt-side-link.active{background:#2563eb;color:#fff!important;font-weight:700;box-shadow:0 6px 14px rgba(37,99,235,.32)}
@media(max-width:768px){.pt-side{width:100%;min-width:0;padding:12px}}
@media print{.pt-side{display:none!important}}
</style>

<aside class="pt-side" aria-label="Menu Petugas">
    <div class="pt-side-title">Menu Petugas</div>
    <?php foreach ($menus as $m):
        $isActive = ($aktif === $m['halaman']);
    ?>
        <a href="<?= SidebarPetugasComponent::e(SidebarPetugasComponent::href($m['halaman'])) ?>"
           class="pt-side-link <?= $isActive ? 'active' : '' ?>">
            <i class="fas <?= SidebarPetugasComponent::e($m['icon']) ?>" style="width:16px;text-align:center;"></i>
            <span><?= SidebarPetugasComponent::e($m['label']) ?></span>
        </a>
    <?php endforeach; ?>
</aside>
