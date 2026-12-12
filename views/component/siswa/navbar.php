
<nav class="main-header navbar navbar-expand election-navbar">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item mr-3">
            <span class="navbar-welcome">
                <i class="fas fa-user-graduate"></i>
                <?= escape($_SESSION['namapemilih'] ?? 'Siswa') ?>
            </span>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('index.php?halaman=logout') ?>" class="btn btn-logout">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </li>
    </ul>
</nav>
