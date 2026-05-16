<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Akta Kelahiran - Desa Wonosari</title>
    <meta name="description" content="Permohonan surat keterangan kelahiran warga Desa Wonosari secara mandiri.">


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

        #pdfTemplate .pdf-body {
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
                <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">Akta Kelahiran</h1>
                <p style="color: var(--color-gray-600);">Lengkapi data di bawah ini untuk mengunduh bukti permohonan
                    akta kelahiran.</p>
            </div>

            <div class="service-container">
                <div id="formSection" class="fade-in-up">
                    <div class="form-card">
                        <div class="form-section-title">Data Orang Tua</div>
                        <div class="grid grid-cols-2" style="gap: 15px;">
                            <div class="form-group"><label>Nama Ayah</label><input type="text" id="ayah_nama"></div>
                            <div class="form-group"><label>NIK Ayah</label><input type="text" id="ayah_nik"
                                    inputmode="numeric" maxlength="16"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div>
                            <div class="form-group"><label>Nama Ibu</label><input type="text" id="ibu_nama"></div>
                            <div class="form-group"><label>NIK Ibu</label><input type="text" id="ibu_nik"
                                    inputmode="numeric" maxlength="16"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div>
                        </div>
                    </div>
                    <div class="form-card">
                        <div class="form-section-title">Data Anak</div>
                        <div class="grid grid-cols-2" style="gap: 15px;">
                            <div class="form-group" style="grid-column: span 2;"><label>Nama Anak</label><input
                                    type="text" id="anak_nama"></div>
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select id="anak_jk">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group"><label>Tanggal Lahir</label><input type="date" id="anak_tgl"></div>
                            <div class="form-group"><label>Tempat Lahir</label><input type="text" id="anak_tempat"
                                    value="Kendal"></div>
                            <div class="form-group">
                                <label>Anak Ke-</label>
                                <input type="number" id="anak_ke" min="1">
                            </div>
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
                    <p>AKTA KELAHIRAN</p>
                </div>
                <hr class="pdf-line">
                <div class="pdf-group">
                    <div class="pdf-group-title">Data Orang Tua</div>
                    <ul>
                        <li>Nama Ayah: <span id="pdf_ayah_nama"></span></li>
                        <li>NIK Ayah: <span id="pdf_ayah_nik"></span></li>
                        <li>Nama Ibu: <span id="pdf_ibu_nama"></span></li>
                        <li>NIK Ibu: <span id="pdf_ibu_nik"></span></li>
                    </ul>
                </div>
                <div class="pdf-group">
                    <div class="pdf-group-title">Data Anak</div>
                    <ul>
                        <li>Nama Anak: <span id="pdf_anak_nama"></span></li>
                        <li>Jenis Kelamin: <span id="pdf_anak_jk"></span></li>
                        <li>Tanggal Lahir: <span id="pdf_anak_tgl"></span></li>
                        <li>Tempat Lahir: <span id="pdf_anak_tempat"></span></li>
                        <li>Anak Ke: <span id="pdf_anak_ke"></span></li>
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
            const tglLahirRaw = document.getElementById('anak_tgl').value;
            const tglLahir = tglLahirRaw
                ? new Date(tglLahirRaw).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
                : '-';
            const jam = now.getHours().toString().padStart(2, '0') + '.' + now.getMinutes().toString().padStart(2, '0');
            const tglCetak = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });

            document.getElementById('pdf_ayah_nama').innerText = document.getElementById('ayah_nama').value || '-';
            document.getElementById('pdf_ayah_nik').innerText = document.getElementById('ayah_nik').value || '-';
            document.getElementById('pdf_ibu_nama').innerText = document.getElementById('ibu_nama').value || '-';
            document.getElementById('pdf_ibu_nik').innerText = document.getElementById('ibu_nik').value || '-';
            document.getElementById('pdf_anak_nama').innerText = document.getElementById('anak_nama').value || '-';
            document.getElementById('pdf_anak_jk').innerText = document.getElementById('anak_jk').value || '-';
            document.getElementById('pdf_anak_tgl').innerText = tglLahir;
            document.getElementById('pdf_anak_tempat').innerText = document.getElementById('anak_tempat').value || '-';
            document.getElementById('pdf_anak_ke').innerText = document.getElementById('anak_ke').value || '-';
            document.getElementById('pdf_date').innerText = tglCetak + ' pada pukul ' + jam;

            const element = document.getElementById('pdfTemplate');
            element.style.display = 'block';
            html2pdf().set({
                margin: 0,
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            }).from(element).toPdf().get('pdf').then(function (pdf) {
                const blob = pdf.output('blob');
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'Bukti_Permohonan_Akta_Kelahiran.pdf';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }).then(() => { element.style.display = 'none'; });
        }
    </script>
</body>

</html>