<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Wonosari - Portal Resmi Pemerintah Desa</title>
    <meta name="description" content="Portal Resmi Pemerintah Desa Wonosari, Kecamatan Pegandon, Kabupaten Kendal. Informasi publik, layanan kependudukan, dan transparansi anggaran.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="style.css?v=1.0">
    
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content fade-in-up">
                    <h1 class="hero-title">Mewujudkan Desa <br><strong>Wonosari ASRI</strong></h1>
                    <p class="hero-desc">
                        Adil, Sejahtera, Religius, dan Indah. Kami berkomitmen memberikan pelayanan terbaik bagi seluruh masyarakat Desa Wonosari.
                    </p>
                    <div class="hero-btns">
                        <a href="#layanan" class="btn btn-primary">Layanan Publik <i class="bi bi-arrow-right"></i></a>
                        <a href="visi-misi.php" class="btn btn-outline">Visi & Misi</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" style="background: var(--color-white);">
            <div class="container">
                <div class="grid grid-cols-4">
                    <div class="card" style="text-align: center;">
                        <div class="card-icon" style="margin: 0 auto var(--spacing-md); background: #e0f2fe; color: #0369a1;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">1.458 Jiwa</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600);">Total Penduduk</p>
                    </div>
                    <div class="card" style="text-align: center;">
                        <div class="card-icon" style="margin: 0 auto var(--spacing-md); background: #fef3c7; color: #b45309;">
                            <i class="bi bi-map-fill"></i>
                        </div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">226,389 Ha</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600);">Luas Wilayah</p>
                    </div>
                    <div class="card" style="text-align: center;">
                        <div class="card-icon" style="margin: 0 auto var(--spacing-md); background: #dcfce7; color: #15803d;">
                            <i class="bi bi-houses-fill"></i>
                        </div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">2 Dusun</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600);">Wilayah Administratif</p>
                    </div>
                    <div class="card" style="text-align: center;">
                        <div class="card-icon" style="margin: 0 auto var(--spacing-md); background: #f3e8ff; color: #7e22ce;">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">UMKM</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600);">Potensi Ekonomi</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="section">
            <div class="container">
                <div style="text-align: center; max-width: 700px; margin: 0 auto var(--spacing-xxl);">
                    <h2 style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">Layanan Mandiri</h2>
                    <p style="color: var(--color-gray-600);">Ajukan permohonan surat dan dokumen kependudukan secara online dengan mudah, cepat, dan transparan.</p>
                </div>

                <div class="service-grid">
                    <a href="kk.php" class="card">
                        <div class="card-icon"><i class="bi bi-card-checklist"></i></div>
                        <h3 style="margin-bottom: 0.5rem;">Kartu Keluarga</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Permohonan pembuatan atau pembaruan Kartu Keluarga.</p>
                        <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">BUAT SEKARANG <i class="bi bi-arrow-right"></i></span>
                    </a>

                    <a href="kelahiran.php" class="card">
                        <div class="card-icon"><i class="bi bi-baby"></i></div>
                        <h3 style="margin-bottom: 0.5rem;">Akta Kelahiran</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Pengurusan surat keterangan kelahiran penduduk baru.</p>
                        <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">BUAT SEKARANG <i class="bi bi-arrow-right"></i></span>
                    </a>

                    <a href="skck.php" class="card">
                        <div class="card-icon"><i class="bi bi-shield-check"></i></div>
                        <h3 style="margin-bottom: 0.5rem;">Pengantar SKCK</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Surat pengantar untuk pengurusan SKCK di Polsek/Polres.</p>
                        <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">BUAT SEKARANG <i class="bi bi-arrow-right"></i></span>
                    </a>

                    <a href="usaha.php" class="card">
                        <div class="card-icon"><i class="bi bi-shop"></i></div>
                        <h3 style="margin-bottom: 0.5rem;">Keterangan Usaha</h3>
                        <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Surat keterangan izin usaha untuk keperluan perbankan/legal.</p>
                        <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">BUAT SEKARANG <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </section>

        <section class="section" style="background: var(--color-gray-50);">
            <div class="container">
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: var(--spacing-xxl);">
                    <div style="max-width: 600px;">
                        <h2 style="font-size: 2.5rem; margin-bottom: var(--spacing-sm);">Kabar Terbaru</h2>
                        <p style="color: var(--color-gray-600);">Ikuti perkembangan terkini mengenai agenda desa, pembangunan, dan pengumuman resmi.</p>
                    </div>

                </div>

                <div class="news-grid">
                    <article class="news-card">
                        <div class="news-content">
                            <div class="news-date"><i class="bi bi-calendar3"></i> 29 Des 2025</div>
                            <h3>Rapat Koordinasi Pembangunan Desa</h3>
                            <p>Pembahasan rencana pembangunan infrastruktur tahun 2026 yang fokus pada penguatan ekonomi lokal.</p>
                            <div class="news-footer">
                                <a href="contoh-kabar.php" class="btn-link">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                    <article class="news-card">
                        <div class="news-content">
                            <div class="news-date"><i class="bi bi-calendar3"></i> 25 Des 2025</div>
                            <h3>Program Posyandu Lansia Rutin</h3>
                            <p>Pemeriksaan kesehatan rutin bagi warga lansia di Balai Desa untuk menjaga kualitas hidup warga.</p>
                            <div class="news-footer">
                                <a href="contoh-kabar.php" class="btn-link">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                    <article class="news-card">
                        <div class="news-content">
                            <div class="news-date"><i class="bi bi-calendar3"></i> 20 Des 2025</div>
                            <h3>Penyaluran Bantuan Sosial Akhir Tahun</h3>
                            <p>Jadwal dan persyaratan pengambilan bantuan sosial bagi warga terdaftar periode akhir tahun.</p>
                            <div class="news-footer">
                                <a href="contoh-kabar.php" class="btn-link">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" style="background: var(--color-gray-900); color: var(--color-white); overflow: hidden; position: relative; text-align: center;">
            <div class="container" style="position: relative; z-index: 1; max-width: 700px;">
                <h2 style="color: var(--color-white); font-size: 2.5rem; margin-bottom: var(--spacing-md);">Sampaikan Aspirasi Anda</h2>
                <p style="opacity: 0.8; margin-bottom: var(--spacing-lg); font-size: 1.125rem;">
                    Kami senantiasa mendengarkan setiap masukan dari warga demi pembangunan Desa Wonosari yang lebih baik.
                </p>
                <a href="https://wa.me/628123456789" class="btn btn-primary" style="padding: 1rem 2rem;">Hubungi Kami Via WhatsApp <i class="bi bi-whatsapp"></i></a>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>

