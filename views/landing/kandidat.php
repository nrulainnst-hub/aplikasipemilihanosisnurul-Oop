<?php
declare(strict_types=1);

$pageTitle = 'Daftar Kandidat';
require __DIR__ . '/../component/header.php';
require __DIR__ . '/../component/landing/navbar.php';

$dbConn = null;
if (isset($koneksi) && $koneksi instanceof mysqli) {
    $dbConn = $koneksi;
} elseif (isset($conn) && $conn instanceof mysqli) {
    $dbConn = $conn;
}

if (!isset($kandidat) || !is_array($kandidat)) {
    $kandidat = [];
    if ($dbConn instanceof mysqli) {
        $sql = "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama, k.visi, k.misi, k.foto,
                       COALESCE(kat.namakategori, 'Kandidat OSIS') AS namakategori
                FROM `kandidat` k
                LEFT JOIN `kategori` kat ON k.idkategori = kat.idkategori
                ORDER BY k.idkategori ASC, k.nomorurut ASC";
        if ($res = $dbConn->query($sql)) {
            while ($row = $res->fetch_assoc()) {
                $kandidat[] = $row;
            }
            $res->free();
        }
    }
}

/**
 * Kumpulan visi & misi cadangan yang berbeda untuk tiap kandidat
 * jika di database kosong atau masih berupa teks placeholder ("visi" / "misi").
 */
$presetVisiMisi = [
    [
        'visi' => 'Mewujudkan OSIS yang aktif, inklusif, dan menjadi wadah aspirasi siswa yang kreatif serta berkarakter.',
        'misi' => 'Membuka kanal aspirasi rutin tiap kelas, mengadakan program mentoring akademik dan bakat, serta memperkuat kolaborasi ekstrakurikuler.',
    ],
    [
        'visi' => 'Membangun lingkungan sekolah yang kolaboratif, peduli lingkungan, dan adaptif terhadap perkembangan teknologi.',
        'misi' => 'Menginisiasi gerakan kebersihan dan daur ulang bulanan, mengoptimalkan media informasi digital OSIS, serta mendukung kegiatan sosial siswa.',
    ],
    [
        'visi' => 'Menjadikan OSIS sebagai motor penggerak prestasi, solidaritas, dan kedisiplinan positif seluruh warga sekolah.',
        'misi' => 'Menyelenggarakan kompetisi minat bakat antarkelas, mempererat hubungan antarangkatan, serta menyusun program kerja yang terukur dan transparan.',
    ],
    [
        'visi' => 'Menciptakan budaya sekolah yang suportif, sehat mental dan fisik, serta berani berinovasi.',
        'misi' => 'Mengadakan sesi berbagi inspirasi dan kesehatan mental, menggiatkan olahraga bersama, serta mendorong ide kreatif siswa dalam kegiatan sekolah.',
    ],
    [
        'visi' => 'Menghadirkan kepengurusan OSIS yang responsif, beretika, dan mampu merangkul seluruh potensi siswa.',
        'misi' => 'Melakukan evaluasi program kerja secara terbuka, mempermudah perizinan kegiatan siswa, serta menumbuhkan sikap saling menghargai.',
    ],
    [
        'visi' => 'Mendorong terciptanya siswa yang berintegritas, berwawasan luas, dan berkontribusi nyata bagi sekolah.',
        'misi' => 'Menggelar pelatihan kepemimpinan dasar, menghidupkan kegiatan literasi dan diskusi, serta memperkuat kerja sama dengan guru dan pembina.',
    ],
];

$resolveVisiMisi = static function (array $item) use ($presetVisiMisi): array {
    $visiDb = trim((string) ($item['visi'] ?? ''));
    $misiDb = trim((string) ($item['misi'] ?? ''));

    $placeholderValues = ['', '-', 'visi', 'misi', 'belum ada', 'belum diisi', 'null'];
    $isVisiValid = !in_array(strtolower($visiDb), $placeholderValues, true);
    $isMisiValid = !in_array(strtolower($misiDb), $placeholderValues, true);

    // Hitung indeks unik berdasarkan idkandidat (atau nama) agar tiap kandidat mendapat preset berbeda
    $seed = (int) ($item['idkandidat'] ?? 0);
    if ($seed <= 0) {
        $seed = abs((int) crc32((string) ($item['nama'] ?? 'kandidat')));
    }
    $preset = $presetVisiMisi[$seed % count($presetVisiMisi)];

    return [
        'visi' => $isVisiValid ? $visiDb : $preset['visi'],
        'misi' => $isMisiValid ? $misiDb : $preset['misi'],
    ];
};

$kandidatKetua = [];
$kandidatWakil = [];
$kandidatLain  = [];

foreach ($kandidat as $row) {
    $namaKat = strtolower(trim((string) ($row['namakategori'] ?? '')));
    if (str_contains($namaKat, 'wakil')) {
        $kandidatWakil[] = $row;
    } elseif (str_contains($namaKat, 'ketua')) {
        $kandidatKetua[] = $row;
    } else {
        $kandidatLain[] = $row;
    }
}

$renderKandidatGrid = static function (array $items, string $emptyText) use ($resolveVisiMisi): void {
    if (empty($items)) {
        echo '<div style="background:#fff;border:1px solid #e2ebf6;border-radius:18px;padding:38px;text-align:center;color:#64748b;">';
        echo escape($emptyText);
        echo '</div>';
        return;
    }

    echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(295px,1fr));gap:24px;">';
    foreach ($items as $item) {
        $nama     = (string) ($item['nama'] ?? '-');
        $kategori = (string) ($item['namakategori'] ?? 'Kandidat OSIS');
        $noUrut   = (string) ($item['nomorurut'] ?? '-');
        $idKand   = (int) ($item['idkandidat'] ?? 0);

        $vm   = $resolveVisiMisi($item);
        $visi = $vm['visi'];
        $misi = $vm['misi'];

        echo '<article style="background:#fff;border:1px solid #e2ebf6;border-radius:18px;overflow:hidden;box-shadow:0 8px 25px rgba(23,56,95,.06);display:flex;flex-direction:column;">';
        echo '<div style="position:relative;height:280px;background:#e7edf5;">';
        if (!empty($item['foto'])) {
            $src = escape(base_url('assets/images/kandidat/' . rawurlencode((string) $item['foto'])));
            $alt = escape($nama);
            echo '<img src="' . $src . '" alt="' . $alt . '" loading="lazy" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;display:block;">';
        } else {
            echo '<div style="position:absolute;inset:0;display:grid;place-items:center;color:#64748b;"><i class="fas fa-user fa-3x"></i></div>';
        }
        echo '<span style="position:absolute;top:14px;left:14px;background:#fff;color:#2563eb;padding:7px 13px;border-radius:999px;font-size:11px;font-weight:850;box-shadow:0 3px 12px rgba(0,0,0,.08);">NOMOR ' . escape($noUrut) . '</span>';
        echo '</div>';

        echo '<div style="padding:20px;flex:1;display:flex;flex-direction:column;">';
        echo '<div style="font-size:12px;font-weight:750;color:#2563eb;margin-bottom:5px;">' . escape($kategori) . '</div>';
        echo '<h3 style="margin:0 0 12px;font-size:18px;font-weight:800;color:#102b50;">' . escape($nama) . '</h3>';

        echo '<div style="margin-bottom:10px;color:#64748b;font-size:13px;line-height:1.65;">';
        echo '<strong style="color:#102b50;">Visi:</strong> ' . escape(mb_strimwidth($visi, 0, 140, '...'));
        echo '</div>';

        echo '<div style="margin:0 0 18px;color:#64748b;font-size:13px;line-height:1.65;flex:1;">';
        echo '<strong style="color:#102b50;">Misi:</strong> ' . escape(mb_strimwidth($misi, 0, 160, '...'));
        echo '</div>';

        $detailUrl = escape(base_url('index.php?halaman=detailkandidat&id=' . $idKand));
        echo '<a href="' . $detailUrl . '" style="display:inline-flex;align-items:center;gap:8px;color:#2563eb;font-size:13px;font-weight:800;">Lihat Detail Profil <i class="fas fa-arrow-right"></i></a>';
        echo '</div>';
        echo '</article>';
    }
    echo '</div>';
};
?>

<section style="max-width:1160px;margin:44px auto 70px;padding:0 22px;">
    <div style="text-align:center;margin-bottom:38px;">
        <div style="font-size:11.5px;font-weight:850;letter-spacing:2.5px;color:#2563eb;">KANDIDAT OSIS</div>
        <h1 style="margin:10px 0 8px;font-size:clamp(28px,4vw,40px);font-weight:850;color:#102b50;">Daftar Calon Pemimpin</h1>
        <p style="margin:0;color:#64748b;font-size:14.5px;">Pelajari nomor urut, kategori, visi, dan misi seluruh kandidat.</p>
    </div>

    <?php if (empty($kandidat)): ?>
        <div style="background:#fff;border:1px solid #e2ebf6;border-radius:18px;padding:38px;text-align:center;color:#64748b;">
            Belum ada data kandidat yang tersedia.
        </div>
    <?php else: ?>
        <div style="margin-bottom:44px;">
            <div style="margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid #e2ebf6;">
                <h2 style="margin:0;font-size:20px;font-weight:800;color:#102b50;">Calon Ketua</h2>
            </div>
            <?php $renderKandidatGrid($kandidatKetua, 'Belum ada data calon ketua.'); ?>
        </div>

        <div style="margin-bottom:44px;">
            <div style="margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid #e2ebf6;">
                <h2 style="margin:0;font-size:20px;font-weight:800;color:#102b50;">Calon Wakil Ketua</h2>
            </div>
            <?php $renderKandidatGrid($kandidatWakil, 'Belum ada data calon wakil ketua.'); ?>
        </div>

        <?php if (!empty($kandidatLain)): ?>
            <div>
                <div style="margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid #e2ebf6;">
                    <h2 style="margin:0;font-size:20px;font-weight:800;color:#102b50;">Kategori Lainnya</h2>
                </div>
                <?php $renderKandidatGrid($kandidatLain, 'Belum ada data kandidat.'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php
require __DIR__ . '/../component/landing/footer.php';
require __DIR__ . '/../component/footerjs.php';
?>
