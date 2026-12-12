<?php
declare(strict_types=1);

final class DetailKandidatRepository
{
    private ?mysqli $db;

    public function __construct(?mysqli $db)
    {
        $this->db = $db;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        if (!$this->db instanceof mysqli || $id <= 0) {
            return null;
        }

        $sql = "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama, k.visi, k.misi, k.foto,
                       COALESCE(kat.namakategori, 'Kandidat OSIS') AS namakategori
                FROM `kandidat` k
                LEFT JOIN `kategori` kat ON k.idkategori = kat.idkategori
                WHERE k.idkandidat = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $result = $stmt->get_result();
        $row = ($result instanceof mysqli_result) ? ($result->fetch_assoc() ?: null) : null;
        $stmt->close();

        return $row;
    }
}

final class DetailKandidatPresenter
{
    /**
     * Preset yang sama dengan halaman daftar kandidat agar konsisten.
     *
     * @return array<int, array{visi: string, misi: string}>
     */
    private static function getPresets(): array
    {
        return [
            [
                'visi' => 'Mewujudkan OSIS yang aktif, inklusif, dan menjadi wadah aspirasi siswa yang kreatif serta berkarakter.',
                'misi' => "Membuka kanal aspirasi rutin tiap kelas\nMengadakan program mentoring akademik dan bakat\nMemperkuat kolaborasi ekstrakurikuler",
            ],
            [
                'visi' => 'Membangun lingkungan sekolah yang kolaboratif, peduli lingkungan, dan adaptif terhadap perkembangan teknologi.',
                'misi' => "Menginisiasi gerakan kebersihan dan daur ulang bulanan\nMengoptimalkan media informasi digital OSIS\nMendukung kegiatan sosial siswa",
            ],
            [
                'visi' => 'Menjadikan OSIS sebagai motor penggerak prestasi, solidaritas, dan kedisiplinan positif seluruh warga sekolah.',
                'misi' => "Menyelenggarakan kompetisi minat bakat antarkelas\nMempererat hubungan antarangkatan\nMenyusun program kerja yang terukur dan transparan",
            ],
            [
                'visi' => 'Menciptakan budaya sekolah yang suportif, sehat mental dan fisik, serta berani berinovasi.',
                'misi' => "Mengadakan sesi berbagi inspirasi dan kesehatan mental\nMenggiatkan olahraga bersama\nMendorong ide kreatif siswa dalam kegiatan sekolah",
            ],
            [
                'visi' => 'Menghadirkan kepengurusan OSIS yang responsif, beretika, dan mampu merangkul seluruh potensi siswa.',
                'misi' => "Melakukan evaluasi program kerja secara terbuka\nMempermudah perizinan kegiatan siswa\nMenumbuhkan sikap saling menghargai",
            ],
            [
                'visi' => 'Mendorong terciptanya siswa yang berintegritas, berwawasan luas, dan berkontribusi nyata bagi sekolah.',
                'misi' => "Menggelar pelatihan kepemimpinan dasar\nMenghidupkan kegiatan literasi dan diskusi\nMemperkuat kerja sama dengan guru dan pembina",
            ],
        ];
    }

    /**
     * Menghasilkan visi & misi yang konsisten berdasarkan nama kandidat
     * (dan fallback ke database jika sudah terisi nilai asli).
     *
     * @param array<string, mixed> $item
     * @return array{visi: string, misi: string}
     */
    public static function resolveVisiMisiByName(array $item): array
    {
        $visiDb = trim((string) ($item['visi'] ?? ''));
        $misiDb = trim((string) ($item['misi'] ?? ''));

        $placeholderValues = ['', '-', 'visi', 'misi', 'belum ada', 'belum diisi', 'null'];
        $isVisiValid = !in_array(strtolower($visiDb), $placeholderValues, true);
        $isMisiValid = !in_array(strtolower($misiDb), $placeholderValues, true);

        $namaNormalized = strtolower(trim((string) ($item['nama'] ?? '')));
        $presets = self::getPresets();

        if ($namaNormalized !== '') {
            $seed = abs((int) crc32($namaNormalized));
        } else {
            $idFallback = (int) ($item['idkandidat'] ?? 0);
            $seed = $idFallback > 0 ? $idFallback : 0;
        }

        $preset = $presets[$seed % count($presets)];

        return [
            'visi' => $isVisiValid ? $visiDb : $preset['visi'],
            'misi' => $isMisiValid ? $misiDb : $preset['misi'],
        ];
    }

    public static function cleanText($value, string $fallback = '-'): string
    {
        $text = trim((string) ($value ?? ''));
        return $text !== '' ? $text : $fallback;
    }

    public static function resolveFotoSrc(string $fotoRaw): ?string
    {
        $clean = trim(str_replace('\\', '/', $fotoRaw));
        if ($clean === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $clean)) {
            return $clean;
        }

        $trimmed = ltrim($clean, '/');
        if (str_starts_with($trimmed, 'assets/') || str_starts_with($trimmed, 'uploads/')) {
            return base_url($trimmed);
        }

        return base_url('assets/images/kandidat/' . rawurlencode($trimmed));
    }

    /**
     * @return array<int, string>
     */
    public static function splitMisi(string $misiRaw): array
    {
        $clean = trim($misiRaw);
        if ($clean === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $clean) ?: [];
        $items = [];
        foreach ($lines as $line) {
            $item = trim((string) preg_replace('/^(\d+[\.\)]\s*|[-•*]\s*)/', '', trim($line)));
            if ($item !== '') {
                $items[] = $item;
            }
        }

        return $items;
    }
}

$pageTitle = 'Detail Kandidat';
require __DIR__ . '/../component/header.php';
require __DIR__ . '/../component/landing/navbar.php';

$dbConn = null;
if (isset($koneksi) && $koneksi instanceof mysqli) {
    $dbConn = $koneksi;
} elseif (isset($conn) && $conn instanceof mysqli) {
    $dbConn = $conn;
} elseif (isset($GLOBALS['koneksi']) && $GLOBALS['koneksi'] instanceof mysqli) {
    $dbConn = $GLOBALS['koneksi'];
}

$idKandidat = (int) ($id ?? $_GET['id'] ?? $_GET['idkandidat'] ?? 0);

if (!isset($item) || !is_array($item)) {
    $repo = new DetailKandidatRepository($dbConn);
    $item = $repo->findById($idKandidat);
}

$resolvedVisiMisi = is_array($item) ? DetailKandidatPresenter::resolveVisiMisiByName($item) : ['visi' => '-', 'misi' => '-'];

$fotoSrc   = is_array($item) ? DetailKandidatPresenter::resolveFotoSrc((string) ($item['foto'] ?? '')) : null;
$namaKand  = is_array($item) ? DetailKandidatPresenter::cleanText($item['nama'] ?? '-') : '-';
$katKand   = is_array($item) ? DetailKandidatPresenter::cleanText($item['namakategori'] ?? 'Kandidat OSIS', 'Kandidat OSIS') : 'Kandidat OSIS';
$noUrut    = is_array($item) ? DetailKandidatPresenter::cleanText($item['nomorurut'] ?? '-') : '-';
$visiText  = is_array($item) ? DetailKandidatPresenter::cleanText($resolvedVisiMisi['visi']) : '-';
$misiText  = is_array($item) ? DetailKandidatPresenter::cleanText($resolvedVisiMisi['misi']) : '-';
$misiList  = is_array($item) ? DetailKandidatPresenter::splitMisi($misiText) : [];
?>

<section style="max-width:960px;margin:44px auto 70px;padding:0 22px;">
    <div style="margin-bottom:20px;">
        <a href="<?= escape(base_url('index.php?halaman=kandidat')) ?>"
           style="display:inline-flex;align-items:center;gap:8px;color:#2563eb;font-size:13.5px;font-weight:750;text-decoration:none;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Kandidat
        </a>
    </div>

    <?php if (!is_array($item) || empty($item)): ?>
        <div style="background:#fff;border:1px solid #e2ebf6;border-radius:20px;padding:38px;text-align:center;color:#64748b;">
            Data kandidat tidak ditemukan.
        </div>
    <?php else: ?>
        <div style="background:#fff;border:1px solid #e2ebf6;border-radius:22px;padding:28px;box-shadow:0 12px 30px rgba(16,43,80,.06);display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:30px;align-items:start;">
            <div style="border-radius:18px;overflow:hidden;background:#e7edf5;aspect-ratio:4/5;">
                <?php if ($fotoSrc !== null): ?>
                    <img src="<?= escape($fotoSrc) ?>"
                         alt="<?= escape($namaKand) ?>"
                         style="width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block;">
                <?php else: ?>
                    <div style="width:100%;height:100%;display:grid;place-items:center;color:#64748b;">
                        <i class="fas fa-user fa-4x"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <span style="display:inline-block;background:#eaf2ff;color:#2563eb;padding:6px 14px;border-radius:999px;font-size:12px;font-weight:800;">
                    NOMOR URUT <?= escape($noUrut) ?> · <?= escape($katKand) ?>
                </span>

                <h1 style="margin:14px 0 18px;font-size:30px;font-weight:850;color:#102b50;">
                    <?= escape($namaKand) ?>
                </h1>

                <div style="margin-bottom:20px;padding:18px;background:#f8fafc;border-radius:14px;border:1px solid #e2ebf6;">
                    <div style="font-size:12px;font-weight:800;letter-spacing:1px;color:#2563eb;text-transform:uppercase;margin-bottom:6px;">Visi</div>
                    <p style="margin:0;color:#334155;font-size:14px;line-height:1.7;"><?= nl2br(escape($visiText)) ?></p>
                </div>

                <div style="padding:18px;background:#f8fafc;border-radius:14px;border:1px solid #e2ebf6;">
                    <div style="font-size:12px;font-weight:800;letter-spacing:1px;color:#2563eb;text-transform:uppercase;margin-bottom:8px;">Misi</div>
                    <?php if (count($misiList) > 1): ?>
                        <ol style="margin:0;padding-left:20px;color:#334155;font-size:14px;line-height:1.75;">
                            <?php foreach ($misiList as $poinMisi): ?>
                                <li style="margin-bottom:4px;"><?= escape($poinMisi) ?></li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <p style="margin:0;color:#334155;font-size:14px;line-height:1.7;"><?= nl2br(escape($misiText)) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php
require __DIR__ . '/../component/landing/footer.php';
require __DIR__ . '/../component/footerjs.php';
?>
