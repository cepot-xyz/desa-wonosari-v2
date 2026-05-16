<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kependudukan - Desa Wonosari</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">
    
    <style>
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--color-white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            margin-bottom: var(--spacing-xl);
        }
        
        .data-table th, .data-table td {
            padding: var(--spacing-md);
            text-align: left;
            border-bottom: 1px solid var(--color-gray-100);
        }
        
        .data-table th {
            background-color: var(--color-primary);
            color: var(--color-white);
            font-weight: 600;
        }
        
        .stat-card {
            background: var(--color-white);
            padding: var(--spacing-lg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-gray-100);
            box-shadow: var(--shadow-sm);
            text-align: center;
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--color-primary);
            display: block;
        }
        
        .stat-label {
            color: var(--color-gray-600);
            font-weight: 500;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl);">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Statistik Kependudukan</h1>
            </div>

            
            <div class="grid grid-cols-4" style="margin-bottom: var(--spacing-xxl);">
                <div class="stat-card">
                    <span class="stat-value">3.739</span>
                    <span class="stat-label">Total Penduduk</span>
                </div>
                <div class="stat-card">
                    <span class="stat-value">1.924</span>
                    <span class="stat-label">Laki-Laki</span>
                </div>
                <div class="stat-card">
                    <span class="stat-value">1.812</span>
                    <span class="stat-label">Perempuan</span>
                </div>
                <div class="stat-card">
                    <span class="stat-value">1.286</span>
                    <span class="stat-label">Kepala Keluarga</span>
                </div>
            </div>

            
            <h2 style="margin-bottom: var(--spacing-lg);">Distribusi Kelompok Umur (Semester II 2022)</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kelompok Umur</th>
                        <th>Laki-Laki</th>
                        <th>Perempuan</th>
                        <th>Total</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data_umur = [
                        ["0 - 14 Tahun (Anak-anak)", 437, 421, 858, "22.95%"],
                        ["15 - 64 Tahun (Usia Produktif)", 1.280, 1.210, 2.490, "66.60%"],
                        ["65+ Tahun (Lansia)", 207, 181, 388, "10.38%"],
                        ["Total", 1.924, 1.812, 3.739, "100%"]
                    ];

                    foreach ($data_umur as $row) {
                        echo "<tr>
                            <td>$row[0]</td>
                            <td>$row[1]</td>
                            <td>$row[2]</td>
                            <td><strong>$row[3]</strong></td>
                            <td style='color: var(--color-secondary); font-weight: 600;'>$row[4]</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>

