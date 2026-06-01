<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Wilayah - Desa Wonosari</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl); text-align: center;">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Pemetaan Wilayah</h1>
                <p style="color: var(--color-gray-600); max-width: 600px; margin: 0 auto;">Visualisasi administratif dan geografis Desa Wonosari yang mencakup 5 dusun utama.</p>
            </div>

            <div class="card" style="padding: var(--spacing-xxl); background: var(--color-white); text-align: center; margin-bottom: var(--spacing-xl);">
                <img src="assets/map.svg" alt="Peta Desa Wonosari" style="width: 100%; max-width: 800px; margin: 0 auto; filter: drop-shadow(0 10px 30px rgba(0,0,0,0.1));">
            </div>

            <div class="grid grid-cols-2">
                <div class="card">
                    <h3 style="margin-bottom: var(--spacing-md); display: flex; align-items: center; gap: 0.5rem;">
                        <i class="bi bi-geo-fill" style="color: var(--color-secondary);"></i> Titik Koordinat
                    </h3>
                    <p style="margin-bottom: var(--spacing-sm);">Desa Wonosari terletak pada titik koordinat strategis yang menghubungkan beberapa desa di Kecamatan Pegandon.</p>
                    <ul style="color: var(--color-gray-600); font-size: 0.875rem;">
                        <li><i class="bi bi-check2"></i> Lintang: -6.9xxxxx</li>
                        <li><i class="bi bi-check2"></i> Bujur: 110.1xxxxx</li>
                    </ul>
                </div>
                <div class="card">
                    <h3 style="margin-bottom: var(--spacing-md); display: flex; align-items: center; gap: 0.5rem;">
                        <i class="bi bi-info-square-fill" style="color: var(--color-secondary);"></i> Landmark Penting
                    </h3>
                    <p style="margin-bottom: var(--spacing-sm);">Terdapat beberapa objek vital dan bersejarah di wilayah Wonosari:</p>
                    <ul style="color: var(--color-gray-600); font-size: 0.875rem;">
                        <li><i class="bi bi-check2"></i> Kantor Kepala Desa (Dusun Mijen)</li>
                        <li><i class="bi bi-check2"></i> Jembatan Kereta Api Peninggalan Belanda (Dusun Pidik)</li>
                        <li><i class="bi bi-check2"></i> Area Persawahan Irigasi Teknis</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>

