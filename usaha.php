<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Usaha - Desa Wonosari</title>
    <meta name="description"
        content="Layanan mandiri permohonan Surat Keterangan Usaha (SKU) bagi pelaku UMKM Desa Wonosari.">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <link rel="stylesheet" href="style.css?v=1.2">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        .service-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-card {
            background: var(--color-white);
            padding: var(--spacing-xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            margin-bottom: var(--spacing-lg);
        }

        .form-section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: var(--spacing-lg);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 2px solid var(--color-gray-100);
            padding-bottom: var(--spacing-sm);
        }

        .form-group {
            margin-bottom: var(--spacing-md);
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-md);
            font-family: var(--font-main);
        }

        #pdfTemplate {
            display: none;
            background: white;
            color: black;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
        }

        #pdfTemplate .pdf-page {
            padding: 20mm 25mm;
            min-height: 257mm;
        }

        #pdfTemplate .pdf-kop {
            text-align: center;
            margin-bottom: 12px;
        }

        #pdfTemplate .pdf-kop p {
            font-size: 16pt;
            font-weight: bold;
            margin: 0;
            line-height: 1.4;
        }

        #pdfTemplate hr.pdf-line {
            border: none;
            border-top: 3px solid black;
            margin: 10px 0 20px 0;
        }

        #pdfTemplate .pdf-group {
            margin-bottom: 16px;
        }

        #pdfTemplate .pdf-group-title {
            font-weight: bold;
            margin-bottom: 4px;
        }

        #pdfTemplate .pdf-group ul {
            margin: 0;
            padding-left: 20px;
        }

        #pdfTemplate .pdf-group ul li {
            margin-bottom: 2px;
        }

        #pdfTemplate .pdf-footer {
            text-align: center;
            font-size: 10pt;
            border-top: 2px solid black;
            padding-top: 8px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <?php include 'components/navbar.php'; ?>

    <main style="padding-top: 120px; padding-bottom: 80px;">
        <div class="container">
            <div style="text-align: center; margin-bottom: var(--spacing-xl);">
                <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">Keterangan Usaha</h1>
                <p style="color: var(--color-gray-600);">Lengkapi data di bawah ini untuk mengunduh bukti permohonan
                    surat keterangan usaha.</p>
            </div>

            <div class="service-container">
                <div id="formSection" class="fade-in-up">
                    <div class="form-card">
                        <div class="form-section-title">Data Pemilik Usaha</div>
                        <div class="grid grid-cols-2" style="gap: 15px;">
                            <div class="form-group" style="grid-column: span 2;"><label>Nama Lengkap</label><input
                                    type="text" id="nama"></div>
                            <div class="form-group"><label>NIK</label><input type="text" id="nik" inputmode="numeric"
                                    maxlength="16" oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div>
                            <div class="form-group"><label>Umur</label><input type="number" id="umur"></div>
                            <div class="form-group" style="grid-column: span 2;"><label>Alamat Rumah</label><input
                                    type="text" id="alamat"></div>
                        </div>
                    </div>
                    <div class="form-card">
                        <div class="form-section-title">Informasi Usaha</div>
                        <div class="grid grid-cols-2" style="gap: 15px;">
                            <div class="form-group" style="grid-column: span 2;"><label>Nama Usaha</label><input
                                    type="text" id="nama_usaha"></div>
                            <div class="form-group" style="grid-column: span 2;"><label>Jenis / Bidang
                                    Usaha</label><input type="text" id="jenis_usaha"></div>
                            <div class="form-group" style="grid-column: span 2;"><label>Alamat Usaha</label><input
                                    type="text" id="alamat_usaha"></div>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <button onclick="downloadPDF()" class="btn btn-primary"
                            style="background: var(--color-primary); color: white;">Generate & Unduh PDF</button>
                    </div>
                </div>
            </div>
    </main>

    <div id="pdfTemplate">
        <div class="pdf-page">
            <div class="pdf-body">
                <div class="pdf-kop">
                    <p>LAYANAN MASYARAKAT BALAI DESA WONOSARI</p>
                    <p>SURAT KETERANGAN USAHA</p>
                </div>
                <hr class="pdf-line">
                <div class="pdf-group">
                    <div class="pdf-group-title">Data Pemilik Usaha</div>
                    <ul>
                        <li>Nama Lengkap: <span id="pdf_nama"></span></li>
                        <li>NIK: <span id="pdf_nik"></span></li>
                        <li>Umur: <span id="pdf_umur"></span> Tahun</li>
                        <li>Alamat Rumah: <span id="pdf_alamat"></span></li>
                    </ul>
                </div>
                <div class="pdf-group">
                    <div class="pdf-group-title">Informasi Usaha</div>
                    <ul>
                        <li>Nama Usaha: <span id="pdf_nama_usaha"></span></li>
                        <li>Bidang Usaha: <span id="pdf_jenis_usaha"></span></li>
                        <li>Alamat Usaha: <span id="pdf_alamat_usaha"></span></li>
                    </ul>
                </div>
            </div>
            <hr class="pdf-line">
            <div class="pdf-footer">Dokumen ini dibuat pada <span id="pdf_date"></span> WIB</div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        function downloadPDF() {
            const now = new Date();
            const jam = now.getHours().toString().padStart(2, '0') + '.' + now.getMinutes().toString().padStart(2, '0');
            const tglCetak = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
            document.getElementById('pdf_nama').innerText = document.getElementById('nama').value || '-';
            document.getElementById('pdf_nik').innerText = document.getElementById('nik').value || '-';
            document.getElementById('pdf_umur').innerText = document.getElementById('umur').value || '-';
            document.getElementById('pdf_alamat').innerText = document.getElementById('alamat').value || '-';
            document.getElementById('pdf_nama_usaha').innerText = document.getElementById('nama_usaha').value || '-';
            document.getElementById('pdf_jenis_usaha').innerText = document.getElementById('jenis_usaha').value || '-';
            document.getElementById('pdf_alamat_usaha').innerText = document.getElementById('alamat_usaha').value || '-';
            document.getElementById('pdf_date').innerText = tglCetak + ' pada pukul ' + jam;
            const element = document.getElementById('pdfTemplate');
            element.style.display = 'block';
            html2pdf().set({ margin: 0, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } })
                .from(element).toPdf().get('pdf').then(function (pdf) {
                    const blob = pdf.output('blob'); const url = URL.createObjectURL(blob);
                    const a = document.createElement('a'); a.href = url; a.download = 'Bukti_Permohonan_Surat_Usaha.pdf';
                    document.body.appendChild(a); a.click(); document.body.removeChild(a); URL.revokeObjectURL(url);
                }).then(() => { element.style.display = 'none'; });
        }
    </script>
</body>

</html>