
<?php
$halamanAktif = $_GET['halaman'] ?? 'dashboardpemilih';
$namaGuru = $_SESSION['namapemilih']
    ?? $_SESSION['namaguru']
    ?? 'Guru';

$namaTampilan = htmlspecialchars($namaGuru, ENT_QUOTES, 'UTF-8');
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="index.php?halaman=dashboardpemilih"
       class="brand-link text-center">
        <i class="fas fa-vote-yea mr-2"></i>
        <span class="brand-text font-weight-light">
            E-Voting OSIS Nurul
        </span>
    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>

            <div class="info">
                <span class="d-block text-white">
                    <?= $namaTampilan ?>
                </span>
                <small class="text-light">Guru</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                <li class="nav-item">
                    <a href="index.php?halaman=dashboardpemilih"
                       class="nav-link <?= $halamanAktif === 'dashboardpemilih' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard Pemilih</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=kandidat"
                       class="nav-link <?= in_array($halamanAktif, ['kandidat', 'detailkandidat'], true) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Data Kandidat</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=tentang"
                       class="nav-link <?= $halamanAktif === 'tentang' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-info-circle"></i>
                        <p>Tentang</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=logout"
                       class="nav-link text-danger"
                       onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Keluar</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
</aside>
