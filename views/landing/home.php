<?php
$pageTitle = 'Beranda';
require __DIR__ . '/../component/header.php';
require __DIR__ . '/../component/landing/navbar.php';

// Pisahkan kandidat berdasarkan kategori (Ketua di atas, Wakil Ketua di bawah)
$kandidatKetua = [];
$kandidatWakil = [];
$kandidatLainnya = [];

if (!empty($kandidat) && is_array($kandidat)) {
    foreach ($kandidat as $item) {
        $kategoriNama = strtolower(trim($item['namakategori'] ?? ''));

        if ($kategoriNama === 'wakil ketua' || strpos($kategoriNama, 'wakil') !== false) {
            $kandidatWakil[] = $item;
        } elseif ($kategoriNama === 'ketua' || strpos($kategoriNama, 'ketua') !== false) {
            $kandidatKetua[] = $item;
        } else {
            $kandidatLainnya[] = $item;
        }
    }
}

function renderCandidateCard(array $item): void
{
    ?>
    <article class="osis-candidate-card">

        <div class="osis-candidate-image">

            <?php if (!empty($item['foto'])): ?>

                <img
                    src="<?= base_url('assets/images/kandidat/' . rawurlencode($item['foto'])) ?>"
                    alt="<?= escape($item['nama'] ?? 'Kandidat') ?>"
                    loading="lazy"
                >

            <?php else: ?>

                <div style="position:absolute;inset:0;display:grid;place-items:center;color:#64748b;">
                    <i class="fas fa-user fa-3x"></i>
                </div>

            <?php endif; ?>

            <span class="osis-candidate-badge">
                NOMOR <?= escape($item['nomorurut'] ?? '-') ?>
            </span>

        </div>

        <div class="osis-candidate-info">

            <h3><?= escape($item['nama'] ?? '-') ?></h3>

            <p>
                <?= escape($item['namakategori'] ?? 'Kandidat OSIS') ?>
            </p>

            <a class="osis-profile-link"
               href="<?= base_url('index.php?halaman=detailkandidat&id=' . (int)($item['idkandidat'] ?? 0)) ?>">
                Lihat Profil
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>

    </article>
    <?php
}
?>

<style>
/* =================================
   E-VOTING OSIS NURUL
   MODERN NAVY BLUE & SKY BLUE
================================= */

.osis-home {
    --navy:#102b50;
    --blue:#2563eb;
    --cyan:#55c5e5;
    --muted:#64748b;
    --light:#f3f7fd;
    background:var(--light);
    color:var(--navy);
    font-family:'Segoe UI',sans-serif;
    overflow:hidden;
}
.osis-home * {box-sizing:border-box;}
.osis-home a {text-decoration:none;}

/* HERO */
.osis-hero {
    min-height:590px;
    padding:65px 7%;
    display:grid;
    grid-template-columns:1.05fr .95fr;
    align-items:center;
    gap:55px;
    background:linear-gradient(125deg,#f7faff,#e9f2ff);
}
.osis-hero-content {max-width:620px;}
.osis-label {
    display:inline-block;
    padding:11px 17px;
    border-radius:30px;
    background:#e1edff;
    color:var(--blue);
    font-size:11px;
    font-weight:800;
    letter-spacing:2px;
}
.osis-hero h1 {
    margin:25px 0 20px;
    font-size:clamp(40px,5vw,64px);
    line-height:1.12;
    letter-spacing:-2px;
    font-weight:850;
}
.osis-hero h1 span {color:var(--blue);}
.osis-hero-content > p {
    color:var(--muted);
    font-size:15px;
    line-height:1.9;
}
.osis-actions {display:flex;flex-wrap:wrap;gap:13px;margin-top:28px;}
.osis-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:16px 22px;
    border-radius:12px;
    font-size:13px;
    font-weight:750;
    transition:.25s;
}
.osis-btn-primary {
    color:white!important;
    background:linear-gradient(120deg,#3478f6,#174bbd);
    box-shadow:0 8px 20px #2563eb35;
}
.osis-btn-secondary {
    color:var(--navy)!important;
    background:white;
    border:1px solid #d8e3f2;
}
.osis-btn:hover {transform:translateY(-3px);}
.osis-note {margin-top:23px;color:var(--muted);font-size:12px;}
.osis-note i {color:#16a36a;margin-right:7px;}

/* FOTO SEKOLAH */
.osis-school {
    position:relative;
    height:440px;
    overflow:hidden;
    border-radius:25px 75px 25px 75px;
    box-shadow:0 22px 50px #183b672b;
}
.osis-school img {
    width:100%;height:100%;
    object-fit:cover;
    display:block;
}
.osis-school::after {
    content:"";
    position:absolute;inset:0;
    background:linear-gradient(transparent 40%,#102b50d9);
}
.osis-school-caption {
    position:absolute;
    z-index:2;
    bottom:28px;left:30px;right:25px;
    color:white;
}
.osis-school-caption span {
    color:#9de7ff;
    font-size:10px;
    font-weight:800;
    letter-spacing:2px;
}
.osis-school-caption h3 {
    color:white;
    font-size:24px;
    margin:10px 0;
}
.osis-school-caption p {color:#e4efff;font-size:12px;}

/* STATISTIK */
.osis-stats {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    max-width:1100px;
    margin:-1px auto 0;
    padding:25px;
    background:white;
    border:1px solid #e3ebf5;
    border-radius:0 0 20px 20px;
}
.osis-stat {
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    border-right:1px solid #e5edf7;
}
.osis-stat:last-child {border:0;}
.osis-stat i {
    width:48px;height:48px;
    display:grid;place-items:center;
    background:#eaf2ff;
    color:var(--blue);
    border-radius:14px;
    font-size:19px;
}
.osis-stat strong {display:block;font-size:23px;font-weight:850;}
.osis-stat span {font-size:12px;color:var(--muted);}

/* JUDUL KANDIDAT */
.osis-candidates-section {padding:85px 7%;}
.osis-heading {text-align:center;margin-bottom:42px;}
.osis-heading span {
    color:var(--blue);
    font-size:11px;
    font-weight:850;
    letter-spacing:3px;
}
.osis-heading h2 {
    margin:13px 0;
    font-size:clamp(30px,4vw,43px);
    font-weight:850;
    letter-spacing:-1px;
}
.osis-heading p {color:var(--muted);font-size:14px;line-height:1.8;}

/* KELOMPOK KATEGORI (KETUA / WAKIL) */
.osis-category-group {
    max-width:1160px;
    margin:0 auto 48px;
}
.osis-category-group:last-of-type {
    margin-bottom:0;
}
.osis-category-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:20px;
    padding-bottom:10px;
    border-bottom:2px solid #dce7f7;
}
.osis-category-header h3 {
    margin:0;
    font-size:20px;
    font-weight:800;
    color:var(--navy);
}
.osis-category-count {
    font-size:12px;
    font-weight:700;
    color:var(--blue);
    background:#e8f1ff;
    padding:5px 12px;
    border-radius:999px;
}

/* GRID KANDIDAT */
.osis-candidate-grid {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:25px;
    max-width:1160px;
    margin:auto;
}

/* KARTU BARU - TIDAK MENGGUNAKAN CLASS LAMA */
.osis-candidate-card {
    min-width:0;
    overflow:hidden;
    background:#fff;
    border:1px solid #e4ebf5;
    border-radius:18px;
    box-shadow:0 8px 25px #17385f0c;
    transition:.3s;
}
.osis-candidate-card:hover {
    transform:translateY(-6px);
    box-shadow:0 17px 35px #17385f1c;
}

/* AREA FOTO */
.osis-candidate-image {
    all:initial;
    display:block;
    position:relative;
    width:100%;
    height:320px;
    overflow:hidden;
    background:#e7edf5;
    isolation:isolate;
}
.osis-candidate-image img {
    all:initial;
    display:block;
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;
    object-position:center 20%;
    opacity:1;
    filter:none;
    z-index:1;
}

/* NOMOR KANDIDAT */
.osis-candidate-badge {
    position:absolute;
    z-index:3;
    top:15px;
    left:15px;
    padding:9px 14px;
    border-radius:30px;
    background:#fff;
    color:#2563eb;
    font-family:'Segoe UI',sans-serif;
    font-size:11px;
    font-weight:850;
    box-shadow:0 3px 12px #00000015;
}

/* INFORMASI */
.osis-candidate-info {padding:21px;}
.osis-candidate-info h3 {
    margin:0 0 8px;
    font-size:18px;
    font-weight:800;
    color:var(--navy);
    text-transform:capitalize;
}
.osis-candidate-info p {
    margin:0 0 20px;
    color:var(--muted);
    font-size:12px;
}
.osis-profile-link {
    display:inline-flex;
    align-items:center;
    gap:9px;
    color:var(--blue);
    font-size:12px;
    font-weight:800;
}
.osis-profile-link:hover {gap:14px;}

.osis-empty {
    grid-column:1/-1;
    padding:35px;
    text-align:center;
    background:white;
    border-radius:15px;
    color:var(--muted);
}
.osis-all-candidates {text-align:center;margin-top:40px;}

/* CTA */
.osis-cta {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:25px;
    margin:0 7% 75px;
    padding:42px;
    border-radius:22px;
    background:linear-gradient(120deg,#102b50,#1e58b7,#2563eb);
}
.osis-cta-content {max-width:650px;}
.osis-cta-content span {
    color:#9de7ff;
    font-size:11px;
    font-weight:850;
    letter-spacing:2px;
}
.osis-cta h2 {color:white;font-size:25px;line-height:1.4;margin:12px 0;}
.osis-cta p {color:#d7e6ff;font-size:13px;line-height:1.8;}
.osis-cta .osis-btn {background:white;color:var(--blue)!important;flex-shrink:0;}

/* RESPONSIVE */
@media(max-width:950px) {
    .osis-hero {padding:55px 5%;gap:30px;}
    .osis-hero h1 {font-size:44px;}
    .osis-school {height:370px;}
    .osis-candidates-section {padding:70px 5%;}
    .osis-candidate-grid {gap:15px;}
    .osis-candidate-image {height:260px;}
}
@media(max-width:767px) {
    .osis-hero {grid-template-columns:1fr;padding:45px 22px;}
    .osis-hero h1 {font-size:43px;}
    .osis-school {height:320px;}
    .osis-stats {grid-template-columns:1fr;margin:0 15px;padding:15px;}
    .osis-stat {justify-content:flex-start;padding:13px;border-right:0;border-bottom:1px solid #e5edf7;}
    .osis-stat:last-child {border:0;}
    .osis-candidates-section {padding:65px 20px;}
    .osis-candidate-grid {grid-template-columns:1fr;max-width:420px;}
    .osis-candidate-image {height:330px;}
    .osis-cta {margin:0 18px 50px;padding:28px;flex-direction:column;align-items:flex-start;}
}
@media(max-width:420px) {
    .osis-actions {flex-direction:column;}
    .osis-btn {width:100%;}
    .osis-school {height:275px;}
}
</style>


<main class="osis-home">

    <!-- HERO -->
    <section class="osis-hero">

        <div class="osis-hero-content">

            <span class="osis-label">
                <i class="fas fa-bolt"></i>
                PEMILIHAN OSIS DIGITAL
            </span>

            <h1>
                Suara Hari Ini,
                <span>Masa Depan</span>
                Sekolah Kita.
            </h1>

            <p>
                Setiap suara memiliki arti. Kenali para kandidat,
                pelajari visi dan misi mereka, lalu tentukan pilihanmu
                untuk membawa organisasi sekolah menuju masa depan
                yang lebih baik.
            </p>

            <div class="osis-actions">
                <a href="<?= base_url('index.php?halaman=loginpemilih') ?>"
                   class="osis-btn osis-btn-primary">
                    Mulai Memilih <i class="fas fa-arrow-right"></i>
                </a>

                <a href="<?= base_url('index.php?halaman=kandidat') ?>"
                   class="osis-btn osis-btn-secondary">
                    Kenali Kandidat <i class="fas fa-users"></i>
                </a>
            </div>

            <div class="osis-note">
                <i class="fas fa-shield-alt"></i>
                Satu pemilih, satu kesempatan untuk memilih.
            </div>

        </div>

        <div class="osis-school">

            <img src="<?= base_url('assets/images/slider/sekola.jpeg') ?>"
                 alt="SMKN 1 Karang Baru">

            <div class="osis-school-caption">
                <span>OUR SCHOOL · OUR FUTURE</span>
                <h3>Bersama Membangun OSIS yang Lebih Baik.</h3>
                <p>SMKN 1 Karang Baru · Aceh Tamiang</p>
            </div>

        </div>

    </section>


    <!-- STATISTIK -->
    <section class="osis-stats">

        <div class="osis-stat">
            <i class="fas fa-user-graduate"></i>
            <div>
                <strong><?= count($kandidat ?? []) ?></strong>
                <span>Total Kandidat</span>
            </div>
        </div>

        <div class="osis-stat">
            <i class="fas fa-layer-group"></i>
            <div>
                <strong><?= count($kategori ?? []) ?></strong>
                <span>Kategori Pemilihan</span>
            </div>
        </div>

        <div class="osis-stat">
            <i class="fas fa-laptop"></i>
            <div>
                <strong>Digital</strong>
                <span>Sistem Pemilihan</span>
            </div>
        </div>

    </section>


    <!-- KANDIDAT -->
    <section class="osis-candidates-section">

        <div class="osis-heading">
            <span>MEET THE CANDIDATES</span>
            <h2>Kenali Calon Pemimpin Kita.</h2>
            <p>
                Pelajari profil, visi, dan misi setiap kandidat
                sebelum menentukan pilihan.
            </p>
        </div>

        <?php if (!empty($kandidat)): ?>

            <!-- BARIS ATAS: KETUA -->
            <div class="osis-category-group">
                <div class="osis-category-header">
                    <h3>Calon Ketua OSIS</h3>
                    <span class="osis-category-count"><?= count($kandidatKetua) ?> Kandidat</span>
                </div>

                <div class="osis-candidate-grid">
                    <?php if (!empty($kandidatKetua)): ?>
                        <?php foreach ($kandidatKetua as $item): ?>
                            <?php renderCandidateCard($item); ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="osis-empty">Belum ada data calon ketua.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- BARIS BAWAH: WAKIL KETUA -->
            <div class="osis-category-group">
                <div class="osis-category-header">
                    <h3>Calon Wakil Ketua OSIS</h3>
                    <span class="osis-category-count"><?= count($kandidatWakil) ?> Kandidat</span>
                </div>

                <div class="osis-candidate-grid">
                    <?php if (!empty($kandidatWakil)): ?>
                        <?php foreach ($kandidatWakil as $item): ?>
                            <?php renderCandidateCard($item); ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="osis-empty">Belum ada data calon wakil ketua.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- KATEGORI LAINNYA (JIKA ADA) -->
            <?php if (!empty($kandidatLainnya)): ?>
                <div class="osis-category-group">
                    <div class="osis-category-header">
                        <h3>Kategori Lainnya</h3>
                        <span class="osis-category-count"><?= count($kandidatLainnya) ?> Kandidat</span>
                    </div>

                    <div class="osis-candidate-grid">
                        <?php foreach ($kandidatLainnya as $item): ?>
                            <?php renderCandidateCard($item); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>

            <div class="osis-candidate-grid">
                <div class="osis-empty">
                    Belum ada data kandidat yang tersedia.
                </div>
            </div>

        <?php endif; ?>

        <div class="osis-all-candidates">
            <a href="<?= base_url('index.php?halaman=kandidat') ?>"
               class="osis-btn osis-btn-secondary">
                Lihat Semua Kandidat
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

    </section>


    <!-- CTA -->
    <section class="osis-cta">

        <div class="osis-cta-content">

            <span>YOUR VOICE MATTERS</span>

            <h2>
                Perubahan dimulai dari satu suara.
                Jadilah bagian dari masa depan OSIS kita.
            </h2>

            <p>
                Kenali kandidat dan gunakan hak pilihmu
                dengan penuh tanggung jawab.
            </p>

        </div>

        <a href="<?= base_url('index.php?halaman=loginpemilih') ?>"
           class="osis-btn">
            Masuk sebagai Pemilih
            <i class="fas fa-arrow-right"></i>
        </a>

    </section>

</main>

<?php
require __DIR__ . '/../component/landing/footer.php';
require __DIR__ . '/../component/footerjs.php';
?>