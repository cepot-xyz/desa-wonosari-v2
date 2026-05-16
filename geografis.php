<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Geografis - Desa Wonosari</title>
    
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
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover {
            background-color: var(--color-gray-50);
        }
        
        .geo-card {
            background: var(--color-white);
            padding: var(--spacing-lg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-gray-200);
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }
        
        .geo-card i {
            font-size: 2rem;
            color: var(--color-secondary);
        }
    </style>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl);">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Data Geografis</h1>
            </div>

            <div class="grid grid-cols-2" style="margin-bottom: var(--spacing-xxl);">
                <div>
                    <h2 style="margin-bottom: var(--spacing-md);">Wilayah & Batas</h2>
                    <p style="margin-bottom: var(--spacing-lg);">
                        Desa Wonosari secara administratif terletak di Kecamatan Pegandon, Kabupaten Kendal. Memiliki luas wilayah sebesar <strong>226.389 hektare</strong> yang terbagi menjadi 2 dusun produktif.
                    </p>
                    
                    <div class="grid grid-cols-2" style="gap: var(--spacing-sm);">
                        <div class="geo-card">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--color-gray-600); text-transform: uppercase;">Utara</span>
                                <p style="font-weight: 700;">Pekuncen, Puguh</p>
                            </div>
                        </div>
                        <div class="geo-card">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--color-gray-600); text-transform: uppercase;">Timur</span>
                                <p style="font-weight: 700;">Winong, Jatirejo, Singorojo</p>
                            </div>
                        </div>
                        <div class="geo-card">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--color-gray-600); text-transform: uppercase;">Selatan</span>
                                <p style="font-weight: 700;">Sidodadi</p>
                            </div>
                        </div>
                        <div class="geo-card">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--color-gray-600); text-transform: uppercase;">Barat</span>
                                <p style="font-weight: 700;">Trihargo</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="text-align: center;">
                    <img src="assets/map.svg" alt="Peta Desa" style="max-height: 400px; margin: 0 auto;">
                </div>
            </div>

            
            <h2 style="margin-bottom: var(--spacing-lg);">Penggunaan Lahan</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Jenis Penggunaan Lahan</th>
                        <th>Luas (Ha)</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sawah (Pertanian Basah)</td>
                        <td>140.545</td>
                        <td>62.1%</td>
                    </tr>
                    <tr>
                        <td>Pemukiman</td>
                        <td>42.750</td>
                        <td>18.9%</td>
                    </tr>
                    <tr>
                        <td>Tegalan (Pertanian Kering)</td>
                        <td>31.544</td>
                        <td>13.9%</td>
                    </tr>
                    <tr>
                        <td>Lain-lain</td>
                        <td>11.550</td>
                        <td>5.1%</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr style="background: var(--color-gray-50); font-weight: 800;">
                        <td>TOTAL LUAS WILAYAH</td>
                        <td>226.389</td>
                        <td>100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>

