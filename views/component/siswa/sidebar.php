
<?php
$halamanAktif = $_GET['halaman'] ?? 'dashboardpemilih';
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4 election-sidebar">
    <a href="<?= base_url('index.php?halaman=dashboardpemilih') ?>" class="brand-link">
        <span class="brand-icon"><i class="fas fa-vote-yea"></i></span>
        <span class="brand-text">E-Voting <strong>Nurul</strong></span>
    </a>

    <div class="sidebar">
        <div class="sidebar-profile">
            <div class="profile-icon"><i class="fas fa-user-graduate"></i></div>
            <div>
                <div class="profile-name"><?= escape($_SESSION['namapemilih'] ?? 'Pemilih') ?></div>
                <small>Siswa</small>
            </div>
        </div>

        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column">
                <li class="nav-item">
                    <a href="<?= base_url('index.php?halaman=dashboardpemilih') ?>"
                       class="nav-link <?= $halamanAktif === 'dashboardpemilih' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('index.php?halaman=pemilihan') ?>"
                       class="nav-link <?= $halamanAktif === 'pemilihan' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-vote-yea"></i>
                        <p>Pilih Kandidat</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
