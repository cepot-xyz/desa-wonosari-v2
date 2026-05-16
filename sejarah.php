<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah Desa - Desa Wonosari</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">
    
    <style>
        .timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            padding: var(--spacing-xl) 0;
        }
        
        .timeline::after {
            content: '';
            position: absolute;
            width: 4px;
            background-color: var(--color-gray-200);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -2px;
        }
        
        .timeline-item {
            padding: 10px 40px;
            position: relative;
            background-color: inherit;
            width: 50%;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            right: -10px;
            background-color: var(--color-white);
            border: 4px solid var(--color-secondary);
            top: 15px;
            border-radius: 50%;
            z-index: 1;
        }
        
        .left { left: 0; }
        .right { left: 50%; }
        
        .right::after { left: -10px; }
        
        .timeline-content {
            padding: var(--spacing-md);
            background-color: var(--color-white);
            position: relative;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
        }
        
        .timeline-year {
            font-weight: 800;
            color: var(--color-secondary);
            margin-bottom: 0.5rem;
            display: block;
        }
        
        @media screen and (max-width: 600px) {
            .timeline::after { left: 31px; }
            .timeline-item { width: 100%; padding-left: 70px; padding-right: 25px; }
            .timeline-item::after { left: 21px; }
            .right { left: 0%; }
        }
    </style>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl); text-align: center;">
                <h1 style="font-size: 3rem; margin-bottom: 1rem;">Jejak Sejarah</h1>
                <p style="color: var(--color-gray-600); max-width: 600px; margin: 0 auto;">Mengenal asal-usul dan perjalanan panjang Desa Wonosari dari masa ke masa.</p>
            </div>

            
            <div style="margin-bottom: var(--spacing-xxl); text-align: center; max-width: 800px; margin-left: auto; margin-right: auto;">
                <h2 style="margin-bottom: var(--spacing-md);">Awal Mula & Penyatuan</h2>
                <p style="margin-bottom: var(--spacing-md);">
                    Sebelum tahun 1938, wilayah yang kini kita kenal sebagai Desa Wonosari terdiri dari dua desa terpisah: <strong>Desa Mbelang</strong> dan <strong>Desa Tanjung</strong>.
                </p>
                <p style="margin-bottom: var(--spacing-md);">
                    Desa Mbelang saat itu dipimpin oleh H. Nurmin, sedangkan Desa Tanjung dipimpin oleh Bapak Sul/Serpin. Di masa kolonial Belanda, wilayah ini dikenal strategis karena hasil hutannya, terbukti dengan adanya peninggalan bersejarah berupa jembatan kereta api di Dusun Pidik yang dulunya digunakan untuk mengangkut kayu.
                </p>
                <div style="background: var(--color-gray-100); padding: var(--spacing-md); border-radius: var(--radius-md); border-left: 4px solid var(--color-primary);">
                    <p style="font-style: italic; font-weight: 500;">"Pada tahun 1938, kedua desa tersebut sepakat untuk bersatu demi kemajuan bersama, dan lahirlah nama <strong>Desa Wonosari</strong>."</p>
                </div>
            </div>

            
            <h2 style="text-align: center; margin-bottom: var(--spacing-xl);">Silsilah Kepemimpinan</h2>
            <div class="timeline">
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <span class="timeline-year">1938 - 1944</span>
                        <h3>Bapak Pawiro</h3>
                        <p>Kepala Desa Pertama setelah penyatuan desa.</p>
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-content">
                        <span class="timeline-year">1944 - 1961</span>
                        <h3>Bapak Mugiyo</h3>
                        <p>Sebelum menjabat sebagai Kades, beliau merupakan seorang Carik (Sekretaris Desa).</p>
                    </div>
                </div>
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <span class="timeline-year">1961 - 1976</span>
                        <h3>Bapak Hutomo</h3>
                        <p>Memimpin desa di masa awal kemerdekaan hingga era Orde Baru.</p>
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-content">
                        <span class="timeline-year">1976 - 1991</span>
                        <h3>Bapak Tomo</h3>
                        <p>Menjabat selama 15 tahun, sebelumnya juga menjabat sebagai Carik.</p>
                    </div>
                </div>
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <span class="timeline-year">1991 - 1997</span>
                        <h3>Bapak Parman</h3>
                        <p>Meneruskan estafet kepemimpinan desa selama 6 tahun.</p>
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-content">
                        <span class="timeline-year">2020 - Sekarang</span>
                        <h3>Bapak Mukalil</h3>
                        <p>Memimpin dengan visi "Wonosari ASRI" untuk periode kedua.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>

