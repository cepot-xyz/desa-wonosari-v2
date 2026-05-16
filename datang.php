<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Surat Datang - Desa Wonosari</title>
    <meta name="description" content="Permohonan surat keterangan datang warga baru di Desa Wonosari secara mandiri.">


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
                <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">Surat Datang</h1>
                <p style="color: var(--color-gray-600);">Lengkapi data di bawah ini untuk mengunduh bukti permohonan
                    surat keterangan datang.</p>
            </div>

            <div class="service-container">
                <div id="formSection" class="fade-in-up">
                    <div class="form-card">
                        <div class="form-section-title">Data Identitas Asal</div>
                        <div class="grid grid-cols-2" style="gap: 15px;">
                            <div class="form-group" style="grid-column: span 2;"><label>Nama Lengkap</label><input
                                    type="text" id="nama"></div>
                            <div class="form-group"><label>NIK</label><input type="text" id="nik" inputmode="numeric"
                                    maxlength="16" oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div>
                            <div class="form-group"><label>Nomor KK Asal</label><input type="text" id="no_kk"
                                    inputmode="numeric" maxlength="16"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div>
                            <div class="form-group" style="grid-column: span 2;"><label>Alamat Asal</label><input
                                    type="text" id="alamat_asal"></div>
                        </div>
                    </div>
                    <div class="form-card">
                        <div class="form-section-title">Data Tujuan Datang</div>
                        <div class="grid grid-cols-2" style="gap: 15px;">
                            <div class="form-group" style="grid-column: span 2;"><label>Alamat Baru di
                                    Wonosari</label><input type="text" id="alamat_baru"></div>
                            <div class="form-group"><label>Tanggal Kedatangan</label><input type="date" id="tgl_datang">
                            </div>
                            <div class="form-group">
                                <label>Alasan Datang</label>
                                <select id="alasan">
                                    <option value="Mengikuti Keluarga">Mengikuti Keluarga</option>
                                    <option value="Pekerjaan">Pekerjaan</option>
                                    <option value="Perumahan">Perumahan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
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
                    <p>SURAT KETERANGAN DATANG</p>
                </div>
                <hr class="pdf-line">
                <div class="pdf-group">
                    <div class="pdf-group-title">Data Identitas Asal</div>
                    <ul>
                        <li>Nama Lengkap: <span id="pdf_nama"></span></li>
                        <li>NIK: <span id="pdf_nik"></span></li>
                        <li>Nomor KK Asal: <span id="pdf_no_kk"></span></li>
                        <li>Alamat Asal: <span id="pdf_alamat_asal"></span></li>
                    </ul>
                </div>
                <div class="pdf-group">
                    <div class="pdf-group-title">Data Tujuan Datang</div>
                    <ul>
                        <li>Alamat Baru di Wonosari: <span id="pdf_alamat_baru"></span></li>
                        <li>Tanggal Kedatangan: <span id="pdf_tgl_datang"></span></li>
                        <li>Alasan Datang: <span id="pdf_alasan"></span></li>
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
            const tglDatang = document.getElementById('tgl_datang').value ? new Date(document.getElementById('tgl_datang').value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
            document.getElementById('pdf_nama').innerText = document.getElementById('nama').value || '-';
            document.getElementById('pdf_nik').innerText = document.getElementById('nik').value || '-';
            document.getElementById('pdf_no_kk').innerText = document.getElementById('no_kk').value || '-';
            document.getElementById('pdf_alamat_asal').innerText = document.getElementById('alamat_asal').value || '-';
            document.getElementById('pdf_alamat_baru').innerText = document.getElementById('alamat_baru').value || '-';
            document.getElementById('pdf_tgl_datang').innerText = tglDatang;
            document.getElementById('pdf_alasan').innerText = document.getElementById('alasan').value || '-';
            document.getElementById('pdf_date').innerText = tglCetak + ' pada pukul ' + jam;
            const element = document.getElementById('pdfTemplate');
            element.style.display = 'block';
            html2pdf().set({ margin: 0, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } })
                .from(element).toPdf().get('pdf').then(function (pdf) {
                    const blob = pdf.output('blob'); const url = URL.createObjectURL(blob);
                    const a = document.createElement('a'); a.href = url; a.download = 'Bukti_Permohonan_Surat_Datang.pdf';
                    document.body.appendChild(a); a.click(); document.body.removeChild(a); URL.revokeObjectURL(url);
                }).then(() => { element.style.display = 'none'; });
        }
    </script>
</body>

</html>