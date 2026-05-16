<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi & Misi - Desa Wonosari</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">
    
    <style>
        .vision-card {
            background: var(--gradient-primary);
            color: var(--color-white);
            padding: var(--spacing-xxl);
            border-radius: var(--radius-xl);
            text-align: center;
            margin-bottom: var(--spacing-xxl);
            box-shadow: var(--shadow-xl);
        }
        
        .vision-text {
            font-size: 3rem;
            font-weight: 900;
            margin: var(--spacing-md) 0;
            letter-spacing: 0.1em;
            color: var(--color-accent);
        }
        
        .mission-item {
            display: flex;
            gap: var(--spacing-md);
            padding: var(--spacing-md);
            background: var(--color-white);
            border-radius: var(--radius-lg);
            border-left: 5px solid var(--color-secondary);
            box-shadow: var(--shadow-sm);
            transition: var(--transition-normal);
        }
        
        .mission-item:hover {
            transform: translateX(10px);
            box-shadow: var(--shadow-md);
        }
        
        .mission-number {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--color-secondary);
            min-width: 40px;
        }
    </style>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl);">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Visi & Misi</h1>
            </div>

            
            <div class="vision-card fade-in-up">
                <span style="text-transform: uppercase; letter-spacing: 0.2em; font-weight: 700; opacity: 0.8;">Visi Desa Wonosari 2020-2026</span>
                <h2 class="vision-text">"WONOSARI ASRI"</h2>
            </div>

            
            <div style="margin-bottom: var(--spacing-lg);">
                <h2 style="font-size: 2rem; margin-bottom: var(--spacing-lg); text-align: center;">Misi Pembangunan</h2>
                <div class="grid grid-cols-2" style="gap: var(--spacing-md);">
                    <?php
                    $misi = [
                        "Meningkatkan kualitas pelayanan aparatur desa kepada masyarakat.",
                        "Meningkatkan tata kelola pemerintahan desa yang bersih, transparan, dan akuntabel.",
                        "Mengembangkan ekonomi kerakyatan berbasis potensi lokal dan UMKM.",
                        "Membangun dan memelihara infrastruktur desa secara merata dan berkelanjutan.",
                        "Meningkatkan derajat kesehatan masyarakat melalui program kesehatan preventif.",
                        "Meningkatkan kualitas sumber daya manusia melalui pendidikan dan pelatihan.",
                        "Melestarikan lingkungan hidup dan pengelolaan sumber daya alam yang bijak.",
                        "Mewujudkan pemberdayaan perempuan, perlindungan anak, dan kaum difabel.",
                        "Melestarikan adat istiadat dan seni budaya lokal sebagai identitas desa.",
                        "Menciptakan kondisi desa yang aman, tertib, dan kondusif bagi seluruh warga.",
                        "Meningkatkan kesejahteraan sosial bagi masyarakat kurang mampu.",
                        "Mendorong transparansi publik dalam setiap tahapan pembangunan desa.",
                        "Meningkatkan partisipasi aktif masyarakat dalam musyawarah pembangunan."
                    ];

                    foreach ($misi as $index => $text) {
                        $isLast = ($index + 1 === 13);
                        $style = $isLast ? 'grid-column: 1 / -1; margin: 0 auto; max-width: 600px;' : '';
                        echo '
                        <div class="mission-item" style="' . $style . '">
                            <span class="mission-number">' . sprintf("%02d", $index + 1) . '</span>
                            <p style="font-weight: 500;">' . $text . '</p>
                        </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>

