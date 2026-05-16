<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekonomi & Potensi - Desa Wonosari</title>
    <meta name="description" content="Informasi ekonomi, mata pencaharian, dan potensi usaha di Desa Wonosari.">
    
    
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
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Ekonomi & Potensi Desa</h1>
            </div>

            <div class="grid grid-cols-1" style="margin-bottom: var(--spacing-xxl);">
                <div class="fade-in-up">
                    <h2 style="margin-bottom: var(--spacing-md);">Mata Pencaharian Utama</h2>
                    <p style="color: var(--color-gray-600); margin-bottom: var(--spacing-lg);">
                        Sebagai desa yang agraris, mayoritas penduduk Wonosari mengandalkan sektor pertanian dan perkebunan sebagai sumber penghasilan utama. Namun, diversifikasi ekonomi mulai terlihat melalui sektor konstruksi dan industri kreatif.
                    </p>
                    
                    <div class="grid grid-cols-3" style="gap: var(--spacing-md); margin-bottom: var(--spacing-xxl);">
                        <div class="card" style="display: flex; align-items: center; gap: var(--spacing-md); padding: var(--spacing-md);">
                            <div class="card-icon" style="margin: 0;"><i class="bi bi-flower1"></i></div>
                            <div>
                                <h4 style="margin: 0;">Petani & Pekebun</h4>
                                <p style="font-size: 0.875rem; color: var(--color-gray-600); margin: 0;">Sektor tulang punggung desa.</p>
                            </div>
                        </div>
                        <div class="card" style="display: flex; align-items: center; gap: var(--spacing-md); padding: var(--spacing-md);">
                            <div class="card-icon" style="margin: 0;"><i class="bi bi-hammer"></i></div>
                            <div>
                                <h4 style="margin: 0;">Buruh Bangunan</h4>
                                <p style="font-size: 0.875rem; color: var(--color-gray-600); margin: 0;">Sektor konstruksi dan jasa fisik.</p>
                            </div>
                        </div>
                        <div class="card" style="display: flex; align-items: center; gap: var(--spacing-md); padding: var(--spacing-md);">
                            <div class="card-icon" style="margin: 0;"><i class="bi bi-shop"></i></div>
                            <div>
                                <h4 style="margin: 0;">Peternak</h4>
                                <p style="font-size: 0.875rem; color: var(--color-gray-600); margin: 0;">Peternakan ayam, itik, dan kambing.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="fade-in-up" style="animation-delay: 0.1s;">
                    <h2 style="margin-bottom: var(--spacing-md);">Industri Kreatif & UMKM</h2>
                    <p style="color: var(--color-gray-600); margin-bottom: var(--spacing-lg);">
                        Warga Wonosari juga aktif dalam industri pengolahan makanan skala rumah tangga yang menjadi produk unggulan desa.
                    </p>
                    
                    <div class="grid grid-cols-4" style="gap: var(--spacing-sm);">
                        <div class="card" style="padding: var(--spacing-md); border-left: 4px solid var(--color-secondary);">
                            <h4 style="margin-bottom: 0.25rem;">Emping Pisang</h4>
                            <p style="font-size: 0.8125rem; color: var(--color-gray-600);">Produk olahan pisang khas Wonosari.</p>
                        </div>
                        <div class="card" style="padding: var(--spacing-md); border-left: 4px solid var(--color-secondary);">
                            <h4 style="margin-bottom: 0.25rem;">Kacang Kletik</h4>
                            <p style="font-size: 0.8125rem; color: var(--color-gray-600);">Camilan tradisional renyah.</p>
                        </div>
                        <div class="card" style="padding: var(--spacing-md); border-left: 4px solid var(--color-secondary);">
                            <h4 style="margin-bottom: 0.25rem;">Panggang Ayam</h4>
                            <p style="font-size: 0.8125rem; color: var(--color-gray-600);">Kuliner unggulan warga Dusun Pidik.</p>
                        </div>
                        <div class="card" style="padding: var(--spacing-md); border-left: 4px solid var(--color-secondary);">
                            <h4 style="margin-bottom: 0.25rem;">Padi & Jagung</h4>
                            <p style="font-size: 0.8125rem; color: var(--color-gray-600);">Hasil bumi utama pertanian desa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>

