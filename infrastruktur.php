<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infrastruktur & Prasarana - Desa Wonosari</title>
    <meta name="description" content="Informasi infrastruktur desa, prasarana umum, kesehatan, dan pendidikan di Desa Wonosari.">
    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    
    <link rel="stylesheet" href="style.css?v=1.2">
    
    
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">

    <style>
        .infra-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--spacing-xl);
        }

        .infra-section {
            background: var(--color-white);
            padding: var(--spacing-xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--color-gray-100);
        }

        .infra-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: var(--spacing-md);
        }

        .infra-table th, .infra-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--color-gray-100);
            font-size: 0.875rem;
        }

        .infra-table th {
            color: var(--color-primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
        }

        .count-badge {
            background: var(--color-gray-100);
            color: var(--color-primary);
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: 0.75rem;
        }

        @media (max-width: 1024px) {
            .infra-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl);" class="fade-in-up">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Infrastruktur & Prasarana</h1>
            </div>

            <div class="card fade-in-up" style="margin-bottom: var(--spacing-xl); background: var(--gradient-primary); color: white;">
                <h2 style="margin-bottom: var(--spacing-md);">Ringkasan Sarana & Prasarana</h2>
                <div class="grid grid-cols-4" style="gap: var(--spacing-lg);">
                    <div>
                        <span style="display: block; font-size: 0.875rem; opacity: 0.8;">Sarana Pendidikan</span>
                        <span style="font-size: 1.5rem; font-weight: 700;">11 Unit</span>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.875rem; opacity: 0.8;">Sarana Kesehatan</span>
                        <span style="font-size: 1.5rem; font-weight: 700;">7 Unit</span>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.875rem; opacity: 0.8;">Rumah Ibadah</span>
                        <span style="font-size: 1.5rem; font-weight: 700;">21 Unit</span>
                    </div>
                    <div>
                        <span style="display: block; font-size: 0.875rem; opacity: 0.8;">Sarana Olahraga</span>
                        <span style="font-size: 1.5rem; font-weight: 700;">5 Unit</span>
                    </div>
                </div>
            </div>

            <div class="infra-grid">
                
                <div class="infra-section fade-in-up" style="animation-delay: 0.1s;">
                    <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-md);">
                        <i class="bi bi-heart-pulse-fill" style="font-size: 2rem; color: var(--color-danger);"></i>
                        <h2 style="margin: 0;">Prasarana Kesehatan</h2>
                    </div>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600);">
                        Ketersediaan fasilitas kesehatan untuk menjamin pelayanan medis dasar bagi seluruh warga desa Wonosari.
                    </p>
                    <table class="infra-table">
                        <thead>
                            <tr>
                                <th>Jenis Prasarana</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Posyandu</td>
                                <td><span class="count-badge">6 Unit</span></td>
                            </tr>
                            <tr>
                                <td>Pos Kesehatan Desa (Poskesdes)</td>
                                <td><span class="count-badge">1 Unit</span></td>
                            </tr>
                            <tr>
                                <td>Bidan Desa</td>
                                <td><span class="count-badge">1 Orang</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                
                <div class="infra-section fade-in-up" style="animation-delay: 0.2s;">
                    <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-md);">
                        <i class="bi bi-mortarboard-fill" style="font-size: 2rem; color: var(--color-secondary);"></i>
                        <h2 style="margin: 0;">Prasarana Pendidikan</h2>
                    </div>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600);">
                        Akses pendidikan dari tingkat usia dini hingga sekolah menengah pertama tersedia di wilayah desa.
                    </p>
                    <table class="infra-table">
                        <thead>
                            <tr>
                                <th>Jenis Prasarana</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>TK / PAUD / Kelompok Bermain</td>
                                <td><span class="count-badge">3 Unit</span></td>
                            </tr>
                            <tr>
                                <td>SD Negeri</td>
                                <td><span class="count-badge">3 Unit</span></td>
                            </tr>
                            <tr>
                                <td>SMP Negeri</td>
                                <td><span class="count-badge">1 Unit</span></td>
                            </tr>
                            <tr>
                                <td>MDA / TPQ</td>
                                <td><span class="count-badge">4 Unit</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                
                <div class="infra-section fade-in-up" style="animation-delay: 0.3s;">
                    <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-md);">
                        <i class="bi bi-houses-fill" style="font-size: 2rem; color: var(--color-primary);"></i>
                        <h2 style="margin: 0;">Umum & Ibadah</h2>
                    </div>
                    <table class="infra-table">
                        <thead>
                            <tr>
                                <th>Jenis Prasarana</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Masjid</td>
                                <td><span class="count-badge">4 Unit</span></td>
                            </tr>
                            <tr>
                                <td>Mushola</td>
                                <td><span class="count-badge">16 Unit</span></td>
                            </tr>
                            <tr>
                                <td>Majelis Taklim</td>
                                <td><span class="count-badge">1 Unit</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                
                <div class="infra-section fade-in-up" style="animation-delay: 0.4s;">
                    <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-md);">
                        <i class="bi bi-trophy-fill" style="font-size: 2rem; color: var(--color-warning);"></i>
                        <h2 style="margin: 0;">Fasilitas Olahraga</h2>
                    </div>
                    <table class="infra-table">
                        <thead>
                            <tr>
                                <th>Jenis Fasilitas</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lapangan Sepak Bola</td>
                                <td><span class="count-badge">1 Unit</span></td>
                            </tr>
                            <tr>
                                <td>Lapangan Voli</td>
                                <td><span class="count-badge">3 Unit</span></td>
                            </tr>
                            <tr>
                                <td>Lapangan Futsal</td>
                                <td><span class="count-badge">1 Unit</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="card fade-in-up" style="margin-top: var(--spacing-xxl); animation-delay: 0.5s;">
                <div style="display: flex; align-items: center; gap: var(--spacing-xl);">
                    <div style="flex: 1;">
                        <h2 style="margin-bottom: var(--spacing-md);">Landmark Historis: Jembatan Kereta Api</h2>
                        <p style="color: var(--color-gray-600);">
                            Dusun Pidik memiliki sebuah landmark historis berupa jembatan kereta api peninggalan era kolonial Belanda. Dahulu digunakan untuk mengangkut kayu dari hasil hutan, kini menjadi penghubung penting dan objek wisata sejarah lokal bagi masyarakat.
                        </p>
                    </div>
                    <div class="card-icon" style="width: 120px; height: 120px; font-size: 3rem; background: var(--color-gray-50);">
                        <i class="bi bi-train-front"></i>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>

