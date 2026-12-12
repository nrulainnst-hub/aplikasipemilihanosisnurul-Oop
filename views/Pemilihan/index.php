<?php

declare(strict_types=1);

final class PemilihanIndexViewHelper
{
    public static function e(mixed $val): string
    {
        $s = trim((string) ($val ?? ''));
        return htmlspecialchars($s !== '' ? $s : '-', ENT_QUOTES, 'UTF-8');
    }

    /**
     * @param mixed $siswaRaw
     * @param mixed $guruRaw
     * @param mixed $umumRaw
     * @return array{siswa: array<int, array<string, mixed>>, guru: array<int, array<string, mixed>>}
     */
    public static function resolveLists(mixed $siswaRaw, mixed $guruRaw, mixed $umumRaw): array
    {
        $siswa = is_array($siswaRaw) ? array_values(array_filter($siswaRaw, 'is_array')) : [];
        $guru  = is_array($guruRaw)  ? array_values(array_filter($guruRaw,  'is_array')) : [];

        if (empty($siswa) && empty($guru) && is_array($umumRaw)) {
            foreach ($umumRaw as $row) {
                if (!is_array($row)) {
                    continue;
                }
                if (!empty($row['idguru'])) {
                    $guru[] = $row;
                } else {
                    $siswa[] = $row;
                }
            }
        }

        return ['siswa' => $siswa, 'guru' => $guru];
    }

    /** @return ?mysqli */
    public static function resolveDb(array $vars): ?mysqli
    {
        foreach (['koneksi', 'conn', 'db'] as $k) {
            if (($vars[$k] ?? null) instanceof mysqli) {
                return $vars[$k];
            }
            if (($GLOBALS[$k] ?? null) instanceof mysqli) {
                return $GLOBALS[$k];
            }
        }
        return null;
    }

    /** @return array{siswa: array<int, array<string, mixed>>, guru: array<int, array<string, mixed>>} */
    public static function fetchFromDb(?mysqli $db): array
    {
        if (!$db instanceof mysqli) {
            return ['siswa' => [], 'guru' => []];
        }

        $siswa = [];
        $sqlSiswa = "SELECT p.idpemilihan, p.idsiswa, p.tanggal, s.nis, s.namasiswa, s.kelas, s.jurusan
                     FROM `pemilihan` p
                     INNER JOIN `siswa` s ON p.idsiswa = s.idsiswa
                     WHERE p.idsiswa IS NOT NULL
                     ORDER BY p.idpemilihan DESC";
        if ($resS = $db->query($sqlSiswa)) {
            while ($r = $resS->fetch_assoc()) {
                $siswa[] = $r;
            }
            $resS->free();
        }

        $guru = [];
        $sqlGuru = "SELECT p.idpemilihan, p.idguru, p.tanggal, g.nip, g.namaguru
                    FROM `pemilihan` p
                    INNER JOIN `guru` g ON p.idguru = g.idguru
                    WHERE p.idguru IS NOT NULL
                    ORDER BY p.idpemilihan DESC";
        if ($resG = $db->query($sqlGuru)) {
            while ($r = $resG->fetch_assoc()) {
                $guru[] = $r;
            }
            $resG->free();
        }

        return ['siswa' => $siswa, 'guru' => $guru];
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$roleSession = strtolower((string) ($_SESSION['role'] ?? 'admin'));

$pemilihanSiswa = $pemilihanSiswa ?? ($GLOBALS['pemilihanSiswa'] ?? null);
$pemilihanGuru  = $pemilihanGuru  ?? ($GLOBALS['pemilihanGuru']  ?? null);
$pemilihan      = $pemilihan      ?? ($GLOBALS['pemilihan']      ?? null);

$lists = PemilihanIndexViewHelper::resolveLists($pemilihanSiswa, $pemilihanGuru, $pemilihan);
$listSiswa = $lists['siswa'];
$listGuru  = $lists['guru'];

$dbConn = PemilihanIndexViewHelper::resolveDb(get_defined_vars());
if (empty($listSiswa) && empty($listGuru) && $dbConn instanceof mysqli) {
    $dbLists   = PemilihanIndexViewHelper::fetchFromDb($dbConn);
    $listSiswa = $dbLists['siswa'];
    $listGuru  = $dbLists['guru'];
}

$flashOk  = (string) ($_SESSION['_flash']['success'] ?? $_SESSION['flash_success'] ?? '');
$flashErr = (string) ($_SESSION['_flash']['error']   ?? $_SESSION['flash_error']   ?? '');
unset($_SESSION['_flash'], $_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle = 'Data Pemilihan';
require_once dirname(__DIR__) . '/component/header.php';
require_once dirname(__DIR__) . '/component/user/navbar.php';
?>

<style>
.stay-shell{display:flex;min-height:calc(100vh - 56px);background:#edf4ff;font-family:'Segoe UI',system-ui,sans-serif;font-size:14px;color:#0e2447}
.stay-sheet{flex:1;min-width:0;padding:20px 24px 36px;display:flex;flex-direction:column;gap:14px}
.pm-head,.pm-card{background:#fff;border:1px solid #d7e5fb;border-radius:14px;padding:16px 20px;box-shadow:0 6px 18px rgba(14,36,71,.04)}
.pm-head h1{margin:0;font-size:22px;font-weight:800}.pm-head p{margin:2px 0 0;color:#5b6b84;font-size:13px}
.pm-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;flex-wrap:wrap}
.pm-top h2{margin:0;font-size:16px;font-weight:700}
.pm-badge{padding:4px 12px;border-radius:999px;background:#e6efff;color:#2563eb;font-size:12px;font-weight:700}
.pm-tbl{width:100%;min-width:680px;border-collapse:collapse;font-size:13.5px}.pm-tbl th,.pm-tbl td{padding:10px 13px;border-bottom:1px solid #edf2f9;text-align:left;vertical-align:middle}
.pm-tbl th{background:#f4f8ff;font-size:12px;text-transform:uppercase;border-top:1px solid #d7e5fb}
.pm-acts{display:inline-flex;gap:6px}.pm-act{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;border:0;cursor:pointer;text-decoration:none;font-size:12.5px}
.pm-v{background:#e0f2fe;color:#0284c7}.pm-d{background:#fee2e2;color:#dc2626}
.pm-ok{padding:11px 14px;border-radius:10px;background:#dcfce7;color:#166534;font-weight:600}.pm-err{padding:11px 14px;border-radius:10px;background:#fef3f2;color:#b42318;border:1px solid #fecdca;font-weight:600}
@media(max-width:768px){.stay-shell{flex-direction:column}.stay-sheet{padding:14px}}
</style>

<div class="stay-shell">
    <?php
    if ($roleSession === 'petugas' && is_file(dirname(__DIR__) . '/component/user/sidebarpetugas.php')) {
        require_once dirname(__DIR__) . '/component/user/sidebarpetugas.php';
    } else {
        require_once dirname(__DIR__) . '/component/user/sidebaradmin.php';
    }
    ?>

    <main class="stay-sheet">
        <div class="pm-head">
            <h1>Data Pemilihan</h1>
            <p>Riwayat partisipasi pemilihan OSIS Nurul berdasarkan pemilih siswa dan dewan guru.</p>
        </div>

        <?php if ($flashOk !== ''): ?><div class="pm-ok"><?= PemilihanIndexViewHelper::e($flashOk) ?></div><?php endif; ?>
        <?php if ($flashErr !== ''): ?><div class="pm-err"><?= PemilihanIndexViewHelper::e($flashErr) ?></div><?php endif; ?>

        <div class="pm-card">
            <div class="pm-top">
                <h2><i class="fas fa-user-graduate text-primary mr-1"></i>Pemilihan Siswa</h2>
                <span class="pm-badge"><?= count($listSiswa) ?> Data</span>
            </div>
            <div style="overflow-x:auto">
                <table class="pm-tbl">
                    <thead>
                        <tr>
                            <th style="width:55px;text-align:center">No.</th>
                            <th style="width:140px">NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width:140px">Kelas</th>
                            <th style="width:165px">Waktu Memilih</th>
                            <th style="width:100px;text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($listSiswa)): ?>
                            <tr><td colspan="6" style="text-align:center;padding:20px;color:#5b6b84;">Belum ada data pemilihan siswa.</td></tr>
                        <?php else: ?>
                            <?php foreach ($listSiswa as $i => $s):
                                $idP = (int) ($s['idpemilihan'] ?? $s['id'] ?? 0);
                                $kls = trim(((string) ($s['kelas'] ?? '')) . ' ' . ((string) ($s['jurusan'] ?? '')));
                            ?>
                                <tr>
                                    <td style="text-align:center"><?= $i + 1 ?></td>
                                    <td><?= PemilihanIndexViewHelper::e($s['nis'] ?? '-') ?></td>
                                    <td><strong><?= PemilihanIndexViewHelper::e($s['namasiswa'] ?? $s['nama'] ?? '-') ?></strong></td>
                                    <td><?= PemilihanIndexViewHelper::e($kls !== '' ? $kls : '-') ?></td>
                                    <td><?= PemilihanIndexViewHelper::e($s['tanggal'] ?? $s['waktu'] ?? '-') ?></td>
                                    <td style="text-align:center">
                                        <div class="pm-acts">
                                            <a href="index.php?halaman=showpemilihan&id=<?= $idP ?>" class="pm-act pm-v" title="Detail"><i class="fas fa-eye"></i></a>
                                            <form action="index.php?halaman=deletepemilihan&id=<?= $idP ?>" method="POST" style="display:inline;margin:0" onsubmit="return confirm('Hapus data pemilihan ini?')">
                                                <button type="submit" class="pm-act pm-d" title="Hapus"><i class="fas fa-trash"></i></button>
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

        <div class="pm-card">
            <div class="pm-top">
                <h2><i class="fas fa-chalkboard-teacher text-primary mr-1"></i>Pemilihan Guru</h2>
                <span class="pm-badge"><?= count($listGuru) ?> Data</span>
            </div>
            <div style="overflow-x:auto">
                <table class="pm-tbl">
                    <thead>
                        <tr>
                            <th style="width:55px;text-align:center">No.</th>
                            <th style="width:180px">NIP</th>
                            <th>Nama Guru</th>
                            <th style="width:165px">Waktu Memilih</th>
                            <th style="width:100px;text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($listGuru)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:20px;color:#5b6b84;">Belum ada data pemilihan guru.</td></tr>
                        <?php else: ?>
                            <?php foreach ($listGuru as $j => $g):
                                $idPg = (int) ($g['idpemilihan'] ?? $g['id'] ?? 0);
                            ?>
                                <tr>
                                    <td style="text-align:center"><?= $j + 1 ?></td>
                                    <td><?= PemilihanIndexViewHelper::e($g['nip'] ?? '-') ?></td>
                                    <td><strong><?= PemilihanIndexViewHelper::e($g['namaguru'] ?? $g['nama'] ?? '-') ?></strong></td>
                                    <td><?= PemilihanIndexViewHelper::e($g['tanggal'] ?? $g['waktu'] ?? '-') ?></td>
                                    <td style="text-align:center">
                                        <div class="pm-acts">
                                            <a href="index.php?halaman=showpemilihan&id=<?= $idPg ?>" class="pm-act pm-v" title="Detail"><i class="fas fa-eye"></i></a>
                                            <form action="index.php?halaman=deletepemilihan&id=<?= $idPg ?>" method="POST" style="display:inline;margin:0" onsubmit="return confirm('Hapus data pemilihan ini?')">
                                                <button type="submit" class="pm-act pm-d" title="Hapus"><i class="fas fa-trash"></i></button>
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
