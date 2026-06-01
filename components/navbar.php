<?php
?>
<nav class="navbar">
    <div class="container">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <img src="assets/Kendal.png" alt="Logo Kabupaten Kendal">
                <div class="brand-text">
                    <span class="brand-name">Desa Wonosari</span>
                    <span class="brand-sub">Pegandon, Kendal</span>
                </div>
            </a>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">Beranda</a>
                </li>
                
                <li class="nav-item">
                    <a href="#" class="nav-link">Profil <i class="bi bi-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="visi-misi.php" class="dropdown-link">
                            <span>Visi & Misi</span>
                        </a>
                        <a href="sejarah.php" class="dropdown-link">
                            <span>Sejarah Desa</span>
                        </a>
                        <a href="peta.php" class="dropdown-link">
                            <span>Peta Wilayah</span>
                        </a>
                        <a href="peraturan.php" class="dropdown-link">
                            <span>Peraturan Desa</span>
                        </a>

                    </div>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">Data Desa <i class="bi bi-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="geografis.php" class="dropdown-link">
                            <span>Geografis</span>
                        </a>
                        <a href="kependudukan.php" class="dropdown-link">
                            <span>Kependudukan (Data Penduduk)</span>
                        </a>
                        <a href="ekonomi.php" class="dropdown-link">
                            <span>Ekonomi</span>
                        </a>
                        <a href="infrastruktur.php" class="dropdown-link">
                            <span>Infrastruktur</span>
                        </a>
                        <a href="sosial-budaya.php" class="dropdown-link">
                            <span>Sosial Budaya</span>
                        </a>
                        <a href="apbdes.php" class="dropdown-link">
                            <span>APBDes (Transparansi)</span>
                        </a>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">Layanan <i class="bi bi-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; width: 300px; gap: 5px; padding: 10px;">
                            <div>
                                <a href="kk.php" class="dropdown-link"><span>KK</span></a>
                                <a href="kelahiran.php" class="dropdown-link"><span>Akta Lahir</span></a>
                                <a href="kematian.php" class="dropdown-link"><span>Akta Mati</span></a>
                                <a href="pindah.php" class="dropdown-link"><span>Surat Pindah</span></a>
                                <a href="datang.php" class="dropdown-link"><span>Surat Datang</span></a>
                            </div>
                            <div>
                                <a href="skck.php" class="dropdown-link"><span>Pengantar SKCK</span></a>
                                <a href="sktm.php" class="dropdown-link"><span>SKTM</span></a>
                                <a href="usaha.php" class="dropdown-link"><span>Ket. Usaha</span></a>
                                <a href="kehilangan.php" class="dropdown-link"><span>Kehilangan</span></a>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>

            <button class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</nav>

<div class="mobile-nav" id="mobileNav">
    <div class="container">
        <ul class="mobile-menu">
            <li><a href="index.php" class="nav-link">Beranda</a></li>
            
            <li class="mobile-group-title">Profil</li>
            <li><a href="visi-misi.php" class="nav-link">Visi & Misi</a></li>
            <li><a href="sejarah.php" class="nav-link">Sejarah Desa</a></li>
            <li><a href="peta.php" class="nav-link">Peta Wilayah</a></li>
            <li><a href="peraturan.php" class="nav-link">Peraturan Desa</a></li>


            <li class="mobile-group-title">Data Desa</li>
            <li><a href="geografis.php" class="nav-link">Geografis</a></li>
            <li><a href="kependudukan.php" class="nav-link">Kependudukan</a></li>
            <li><a href="ekonomi.php" class="nav-link">Ekonomi</a></li>
            <li><a href="infrastruktur.php" class="nav-link">Infrastruktur</a></li>
            <li><a href="sosial-budaya.php" class="nav-link">Sosial Budaya</a></li>
            <li><a href="apbdes.php" class="nav-link">APBDes</a></li>

            <li class="mobile-group-title">Layanan Mandiri</li>
            <li><a href="kk.php" class="nav-link">Kartu Keluarga</a></li>
            <li><a href="kelahiran.php" class="nav-link">Akta Kelahiran</a></li>
            <li><a href="kematian.php" class="nav-link">Akta Kematian</a></li>
            <li><a href="pindah.php" class="nav-link">Surat Pindah</a></li>
            <li><a href="datang.php" class="nav-link">Surat Datang</a></li>
            <li><a href="skck.php" class="nav-link">Pengantar SKCK</a></li>
            <li><a href="sktm.php" class="nav-link">SKTM</a></li>
            <li><a href="usaha.php" class="nav-link">Keterangan Usaha</a></li>
            <li><a href="kehilangan.php" class="nav-link">Surat Kehilangan</a></li>
        </ul>
    </div>
</div>

