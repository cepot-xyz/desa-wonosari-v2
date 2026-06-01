<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sosial Budaya - Desa Wonosari</title>
    <meta name="description" content="Kehidupan sosial budaya, organisasi kemasyarakatan, dan kearifan lokal Desa Wonosari.">
    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    
    <link rel="stylesheet" href="style.css?v=1.2">
    
    
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">

    <style>
        .ormas-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--spacing-lg);
        }

        .ormas-card {
            background: var(--color-white);
            padding: var(--spacing-lg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-gray-100);
            display: flex;
            gap: var(--spacing-md);
            transition: var(--transition-normal);
        }

        .ormas-card:hover {
            border-color: var(--color-secondary);
            transform: translateX(5px);
        }

        .ormas-number {
            width: 32px;
            height: 32px;
            background: var(--color-gray-50);
            color: var(--color-secondary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        @media (max-width: 1024px) {
            .ormas-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .ormas-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            
            <div style="margin-bottom: var(--spacing-xl);" class="fade-in-up">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Sosial Budaya</h1>
            </div>

            <div class="grid grid-cols-2" style="margin-bottom: var(--spacing-xxl);">
                <div class="fade-in-up">
                    <h2 style="margin-bottom: var(--spacing-md);">Kehidupan Bermasyarakat</h2>
                    <p style="color: var(--color-gray-600); margin-bottom: var(--spacing-lg);">
                        Masyarakat Desa Wonosari dikenal memiliki semangat gotong royong yang tinggi. Kehidupan sosial yang harmonis antar dusun menjadi modal utama dalam pelaksanaan pembangunan desa yang berkelanjutan.
                    </p>
                    <div class="card" style="border-left: 4px solid var(--color-success); background: #f0fdf4;">
                        <h4 style="color: #166534; margin-bottom: 0.5rem;">Status Desa Berkembang</h4>
                        <p style="font-size: 0.875rem; color: #166534; margin: 0;">
                            Wonosari saat ini menyandang predikat Desa Berkembang dengan tingkat kemiskinan yang terus menurun secara konsisten setiap tahunnya.
                        </p>
                    </div>
                </div>
                <div class="fade-in-up" style="animation-delay: 0.1s;">
                    <h2 style="margin-bottom: var(--spacing-md);">Strategi Pembangunan</h2>
                    <div class="grid grid-cols-2" style="gap: var(--spacing-sm);">
                        <div style="padding: var(--spacing-md); background: var(--color-gray-50); border-radius: var(--radius-md);">
                            <i class="bi bi-cash-coin" style="font-size: 1.5rem; color: var(--color-primary);"></i>
                            <h4 style="margin: 0.5rem 0 0.25rem 0;">Penguatan Modal</h4>
                            <p style="font-size: 0.75rem; color: var(--color-gray-600);">Fasilitasi modal untuk UMKM produktif.</p>
                        </div>
                        <div style="padding: var(--spacing-md); background: var(--color-gray-50); border-radius: var(--radius-md);">
                            <i class="bi bi-people" style="font-size: 1.5rem; color: var(--color-primary);"></i>
                            <h4 style="margin: 0.5rem 0 0.25rem 0;">Peluang Kerja</h4>
                            <p style="font-size: 0.75rem; color: var(--color-gray-600);">Perluasan lapangan kerja di komunitas.</p>
                        </div>
                        <div style="padding: var(--spacing-md); background: var(--color-gray-50); border-radius: var(--radius-md);">
                            <i class="bi bi-mortarboard" style="font-size: 1.5rem; color: var(--color-primary);"></i>
                            <h4 style="margin: 0.5rem 0 0.25rem 0;">Edukasi Warga</h4>
                            <p style="font-size: 0.75rem; color: var(--color-gray-600);">Peningkatan SDM melalui pelatihan.</p>
                        </div>
                        <div style="padding: var(--spacing-md); background: var(--color-gray-50); border-radius: var(--radius-md);">
                            <i class="bi bi-shield-check" style="font-size: 1.5rem; color: var(--color-primary);"></i>
                            <h4 style="margin: 0.5rem 0 0.25rem 0;">Kemandirian</h4>
                            <p style="font-size: 0.75rem; color: var(--color-gray-600);">Membangun desa dari swadaya lokal.</p>
                        </div>
                    </div>
                </div>
            </div>

            <h2 style="margin-bottom: var(--spacing-lg);" class="fade-in-up">Organisasi Kemasyarakatan (ORMAS)</h2>
            <div class="ormas-grid fade-in-up" style="animation-delay: 0.2s;">
                <div class="ormas-card">
                    <div class="ormas-number">1</div>
                    <div>
                        <h4 style="margin: 0;">LPM</h4>
                        <p style="font-size: 0.75rem; color: var(--color-gray-600); margin: 0;">Lembaga Pemberdayaan Masyarakat Desa Wonosari.</p>
                    </div>
                </div>
                <div class="ormas-card">
                    <div class="ormas-number">2</div>
                    <div>
                        <h4 style="margin: 0;">PKK</h4>
                        <p style="font-size: 0.75rem; color: var(--color-gray-600); margin: 0;">Pemberdayaan dan Kesejahteraan Keluarga.</p>
                    </div>
                </div>
                <div class="ormas-card">
                    <div class="ormas-number">3</div>
                    <div>
                        <h4 style="margin: 0;">Karang Taruna</h4>
                        <p style="font-size: 0.75rem; color: var(--color-gray-600); margin: 0;">Wadah kreativitas dan kepemudaan desa.</p>
                    </div>
                </div>
                <div class="ormas-card">
                    <div class="ormas-number">4</div>
                    <div>
                        <h4 style="margin: 0;">Kelompok Tani & Ternak</h4>
                        <p style="font-size: 0.75rem; color: var(--color-gray-600); margin: 0;">Koordinasi dan pemberdayaan sektor agraris.</p>
                    </div>
                </div>
                <div class="ormas-card">
                    <div class="ormas-number">5</div>
                    <div>
                        <h4 style="margin: 0;">Gapoktan</h4>
                        <p style="font-size: 0.75rem; color: var(--color-gray-600); margin: 0;">Gabungan kelompok tani tingkat desa.</p>
                    </div>
                </div>
                <div class="ormas-card">
                    <div class="ormas-number">6</div>
                    <div>
                        <h4 style="margin: 0;">LMDH Wana Lestari</h4>
                        <p style="font-size: 0.75rem; color: var(--color-gray-600); margin: 0;">Lembaga Masyarakat Desa Hutan pengelola kawasan hutan.</p>
                    </div>
                </div>
                <div class="ormas-card">
                    <div class="ormas-number">7</div>
                    <div>
                        <h4 style="margin: 0;">Pokja Desa Sehat</h4>
                        <p style="font-size: 0.75rem; color: var(--color-gray-600); margin: 0;">Kelompok kerja pemberdayaan kesehatan warga.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2" style="margin-top: var(--spacing-xxl); gap: var(--spacing-xl);">
                <div class="fade-in-up">
                    <h2 style="margin-bottom: var(--spacing-md);">Tradisi & Budaya</h2>
                    <div class="card" style="border-left: 4px solid var(--color-primary);">
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.75rem;"><i class="bi bi-check2-circle" style="color: var(--color-secondary);"></i> <strong>Sedekah Bumi:</strong> Ritual syukur tahunan atas hasil bumi yang dilaksanakan bersama seluruh warga desa.</li>
                            <li style="margin-bottom: 0.75rem;"><i class="bi bi-check2-circle" style="color: var(--color-secondary);"></i> <strong>Selamatan Kliwonan:</strong> Kenduri doa setiap Jumat Kliwon oleh perangkat desa secara bergilir, sebagai permohonan keselamatan desa.</li>
                            <li><i class="bi bi-check2-circle" style="color: var(--color-secondary);"></i> <strong>Barikan:</strong> Tradisi malam 1 Suro, warga berkumpul di perempatan membawa nasi urap untuk kenduri dan doa bersama menyambut Tahun Baru Hijriyah.</li>
                        </ul>
                    </div>
                </div>
                <div class="fade-in-up" style="animation-delay: 0.1s;">
                    <h2 style="margin-bottom: var(--spacing-md);">Kesenian Lokal</h2>
                    <div class="card" style="border-left: 4px solid var(--color-primary);">
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.75rem;"><i class="bi bi-music-note-beamed" style="color: var(--color-secondary);"></i> <strong>Barongan:</strong> Kesenian tradisional khas wilayah Pegandon yang sering ditampilkan pada acara hajatan dan hari besar, memiliki nilai historis sebagai media dakwah Islam.</li>
                            <li><i class="bi bi-music-note-beamed" style="color: var(--color-secondary);"></i> <strong>Rebana:</strong> Kesenian musik religi bernuansa Islami yang aktif dipertunjukkan dalam peringatan hari besar keagamaan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>

