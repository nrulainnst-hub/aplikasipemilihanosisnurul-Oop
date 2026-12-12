<?php
declare(strict_types=1);

final class PemilihFooterPresenter
{
    public static function getYearRange(): string
    {
        $currentYear = (int) date('Y');
        return $currentYear > 2026 ? '2026 - ' . $currentYear : '2026';
    }
}

$tahunFooter = PemilihFooterPresenter::getYearRange();
?>

<style>
.pm-footer {
    margin-top: 48px;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    padding: 20px;
    font-family: inherit;
    color: #64748b;
}

.pm-footer * {
    box-sizing: border-box;
}

.pm-footer-inner {
    max-width: 1140px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 13px;
}

.pm-footer-brand {
    font-weight: 700;
    color: #0e2447;
}
</style>

<footer class="pm-footer">
    <div class="pm-footer-inner">
        <div>
            <span class="pm-footer-brand">E-Voting OSIS Nurul</span> &copy; <?= htmlspecialchars($tahunFooter, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <div>
            SMKN 1 Karang Baru, Aceh Tamiang &bull; Sistem Pemilihan Digital
        </div>
    </div>
</footer>