<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APBDes - Desa Wonosari</title>
    <meta name="description" content="Anggaran Pendapatan dan Belanja Desa Wonosari. Transparansi anggaran untuk kemajuan desa.">
    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    
    <link rel="stylesheet" href="style.css?v=1.2">
    
    
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">

    <style>
        .apbdes-card {
            background: var(--color-white);
            padding: var(--spacing-xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            margin-bottom: var(--spacing-xxl);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xxl);
        }

        .summary-item {
            padding: var(--spacing-lg);
            border-radius: var(--radius-lg);
            text-align: center;
            color: var(--color-white);
        }

        .summary-item.income { background: var(--color-primary); }
        .summary-item.expense { background: var(--color-secondary); }
        .summary-item.financing { background: var(--color-accent); }

        .summary-label {
            display: block;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .summary-value {
            display: block;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .budget-table {
            width: 100%;
            border-collapse: collapse;
        }

        .budget-table th, .budget-table td {
            padding: var(--spacing-md);
            text-align: left;
            border-bottom: 1px solid var(--color-gray-100);
        }

        .budget-table th {
            font-weight: 700;
            color: var(--color-primary);
            text-transform: uppercase;
            font-size: 0.875rem;
        }

        .budget-category {
            background: var(--color-gray-50);
            font-weight: 700;
            color: var(--color-secondary);
        }

        .budget-sub {
            padding-left: var(--spacing-xl) !important;
        }

        .amount-col {
            text-align: right !important;
            font-family: monospace;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .summary-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl);" class="fade-in-up">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Transparansi Anggaran (APBDes)</h1>
            </div>

            <p style="max-width: 800px; color: var(--color-gray-600); margin-bottom: var(--spacing-xxl);" class="fade-in-up">
                Pemerintah Desa Wonosari berkomitmen penuh pada transparansi tata kelola keuangan desa. Berikut adalah rincian Anggaran Pendapatan dan Belanja Desa (APBDes) Tahun Anggaran 2024.
            </p>

            
            <div class="summary-grid fade-in-up" style="animation-delay: 0.1s;">
                <div class="summary-item income">
                    <span class="summary-label">Total Pendapatan</span>
                    <span class="summary-value">Rp 1.952.276.541</span>
                </div>
                <div class="summary-item expense">
                    <span class="summary-label">Total Belanja</span>
                    <span class="summary-value">Rp 1.932.468.535</span>
                </div>
                <div class="summary-item financing">
                    <span class="summary-label">Pembiayaan Netto</span>
                    <span class="summary-value">Rp 9.808.006</span>
                </div>
            </div>

            
            <div class="apbdes-card fade-in-up" style="animation-delay: 0.2s;">
                <h2 style="margin-bottom: var(--spacing-lg);">Rincian Anggaran 2024</h2>
                <table class="budget-table">
                    <thead>
                        <tr>
                            <th>Uraian Pendapatan / Belanja</th>
                            <th class="amount-col">Anggaran (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <tr class="budget-category">
                            <td>1. PENDAPATAN</td>
                            <td class="amount-col">1.952.276.541</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Pendapatan Asli Desa (PAD)</td>
                            <td class="amount-col">236.392.000</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Pendapatan Transfer (Dana Desa, ADD, dll)</td>
                            <td class="amount-col">1.715.884.541</td>
                        </tr>

                        
                        <tr class="budget-category">
                            <td>2. BELANJA</td>
                            <td class="amount-col">1.932.468.535</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Bidang Penyelenggaraan Pemerintahan</td>
                            <td class="amount-col">674.656.535</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Bidang Pelaksanaan Pembangunan</td>
                            <td class="amount-col">778.035.000</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Bidang Pembinaan Kemasyarakatan</td>
                            <td class="amount-col">44.397.000</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Bidang Pemberdayaan Masyarakat</td>
                            <td class="amount-col">334.049.000</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Bidang Penanggulangan Bencana / Darurat</td>
                            <td class="amount-col">102.631.000</td>
                        </tr>

                        
                        <tr class="budget-category">
                            <td>3. PEMBIAYAAN</td>
                            <td class="amount-col">9.808.006</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Penerimaan Pembiayaan (SILPA)</td>
                            <td class="amount-col">34.808.006</td>
                        </tr>
                        <tr class="budget-sub">
                            <td>Pengeluaran Pembiayaan</td>
                            <td class="amount-col">25.000.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>

