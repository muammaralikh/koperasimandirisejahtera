<header id="header" class="header d-flex align-items-center sticky-top">
    <div
        class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-end">

        <a href="index.php" class="logo d-flex align-items-center me-auto">
            <h1 class="sitename">KMS</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="index.php"
                        class="<?php echo ($currentPageForNav === 'beranda') ? 'active' : ''; ?>">Beranda</a></li>
                <li class="dropdown"><a href="#"><span>Tentang Kami</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="profil.php">Profil</a></li>
                        <li><a href="struktur-organisasi.php">Struktur Organisasi</a></li>
                    </ul>
                </li>
                <li><a href="produk.php"
                        class="<?php echo ($currentPageForNav === 'produk') ? 'active' : ''; ?>">Produk</a></li>
                <li class="dropdown"><a href="#"><span>Publikasi</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="berita.php">Berita</a></li>
                        <li><a href="galeri.php">Galeri</a></li>
                    </ul>
                </li>
                <li><a href="kontak.php"
                        class="<?php echo ($currentPageForNav === 'kontak') ? 'active' : ''; ?>">Kontak</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

    </div>
</header>