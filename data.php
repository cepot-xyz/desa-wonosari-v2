<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Data - Desa Wonosari</title>
    <meta name="description" content="Pusat data dan informasi terpadu Desa Wonosari. Akses informasi geografis, kependudukan, ekonomi, dan infrastruktur.">
    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    
    <link rel="stylesheet" href="style.css?v=1.2">
    
    
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl);" class="fade-in-up">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Pusat Data Desa</h1>
            </div>

            <p style="max-width: 800px; color: var(--color-gray-600); margin-bottom: var(--spacing-xxl);" class="fade-in-up">
                Selamat datang di portal informasi satu pintu Desa Wonosari. Temukan data komprehensif mengenai kondisi geografis, sosial, ekonomi, hingga statistik kependudukan terbaru.
            </p>

            <div class="service-grid">
                
                <a href="geografis.php" class="card fade-in-up" style="animation-delay: 0.1s;">
                    <div class="card-icon"><i class="bi bi-geo-alt"></i></div>
                    <h3 style="margin-bottom: 0.5rem;">Data Geografis</h3>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Informasi lokasi, batas wilayah, luas lahan, dan peta administratif desa.</p>
                    <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">LIHAT DATA <i class="bi bi-arrow-right"></i></span>
                </a>

                
                <a href="kependudukan.php" class="card fade-in-up" style="animation-delay: 0.2s;">
                    <div class="card-icon"><i class="bi bi-people"></i></div>
                    <h3 style="margin-bottom: 0.5rem;">Kependudukan</h3>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Statistik jumlah penduduk, distribusi usia, gender, dan tingkat pendidikan.</p>
                    <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">LIHAT DATA <i class="bi bi-arrow-right"></i></span>
                </a>

                
                <a href="ekonomi.php" class="card fade-in-up" style="animation-delay: 0.3s;">
                    <div class="card-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <h3 style="margin-bottom: 0.5rem;">Ekonomi & UMKM</h3>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Potensi ekonomi, mata pencaharian utama, dan perkembangan usaha warga.</p>
                    <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">LIHAT DATA <i class="bi bi-arrow-right"></i></span>
                </a>

                
                <a href="infrastruktur.php" class="card fade-in-up" style="animation-delay: 0.4s;">
                    <div class="card-icon"><i class="bi bi-building"></i></div>
                    <h3 style="margin-bottom: 0.5rem;">Infrastruktur</h3>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Data fasilitas pendidikan, kesehatan, jalan, dan sarana umum lainnya.</p>
                    <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">LIHAT DATA <i class="bi bi-arrow-right"></i></span>
                </a>

                
                <a href="sosial-budaya.php" class="card fade-in-up" style="animation-delay: 0.5s;">
                    <div class="card-icon"><i class="bi bi-palette"></i></div>
                    <h3 style="margin-bottom: 0.5rem;">Sosial Budaya</h3>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Kehidupan bermasyarakat, organisasi desa, dan kearifan lokal Wonosari.</p>
                    <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">LIHAT DATA <i class="bi bi-arrow-right"></i></span>
                </a>

                
                <a href="apbdes.php" class="card fade-in-up" style="animation-delay: 0.6s;">
                    <div class="card-icon"><i class="bi bi-bank"></i></div>
                    <h3 style="margin-bottom: 0.5rem;">APBDes</h3>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600); margin-bottom: 1.5rem;">Laporan transparansi anggaran, pendapatan, dan belanja desa.</p>
                    <span style="color: var(--color-secondary); font-weight: 700; font-size: 0.875rem;">LIHAT DATA <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>

