<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Pengantar SKCK - Desa Wonosari</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="assets/Kendal_Lite.png">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--color-white);
            padding: var(--spacing-xxl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
        }

        .form-group {
            margin-bottom: var(--spacing-md);
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--color-gray-800);
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-md);
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition-normal);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 4px rgba(0, 82, 163, 0.1);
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

    <main style="padding-top: 120px; padding-bottom: 80px; background: var(--color-gray-50);">
        <div class="container">
            <div style="text-align: center; margin-bottom: var(--spacing-xl);">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Layanan Surat Pengantar SKCK</h1>
                <p style="color: var(--color-gray-600);">Lengkapi data di bawah ini untuk mengunduh surat pengantar
                    resmi.</p>
            </div>

            <div class="form-container">
                <form id="skckForm">
                    <div class="grid grid-cols-2">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" class="form-control" placeholder="Sesuai KTP" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">NIK (Nomor Induk Kependudukan)</label>
                            <input type="text" id="nik" class="form-control" placeholder="16 Digit NIK"
                                inputmode="numeric" maxlength="16" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2">
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" id="tempat_lahir" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" id="tgl_lahir" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" id="pekerjaan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea id="alamat" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Keperluan</label>
                        <input type="text" id="keperluan" class="form-control"
                            placeholder="Contoh: Melamar Pekerjaan / Mendaftar CPNS" required>
                    </div>

                    <div style="margin-top: var(--spacing-lg);">
                        <button type="button" onclick="downloadPDF()" class="btn btn-primary"
                            style="width: 100%; justify-content: center; padding: 1rem; background: var(--color-primary); color: white;">
                            Generate & Unduh PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>


    <div id="pdfTemplate">
        <div class="pdf-page">
            <div class="pdf-body">
                <div class="pdf-kop">
                    <p>LAYANAN MASYARAKAT BALAI DESA WONOSARI</p>
                    <p>SURAT PENGANTAR SKCK</p>
                </div>
                <hr class="pdf-line">
                <div class="pdf-group">
                    <div class="pdf-group-title">Data Pemohon</div>
                    <ul>
                        <li>Nama Lengkap: <span id="pdf_nama"></span></li>
                        <li>NIK: <span id="pdf_nik"></span></li>
                        <li>Tempat / Tanggal Lahir: <span id="pdf_ttl"></span></li>
                        <li>Pekerjaan: <span id="pdf_pekerjaan"></span></li>
                        <li>Alamat: <span id="pdf_alamat"></span></li>
                    </ul>
                </div>
                <div class="pdf-group">
                    <div class="pdf-group-title">Keperluan</div>
                    <ul>
                        <li><span id="pdf_keperluan"></span></li>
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
            const tglLahir = document.getElementById('tgl_lahir').value ? new Date(document.getElementById('tgl_lahir').value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
            document.getElementById('pdf_nama').innerText = document.getElementById('nama').value || '-';
            document.getElementById('pdf_nik').innerText = document.getElementById('nik').value || '-';
            document.getElementById('pdf_ttl').innerText = (document.getElementById('tempat_lahir').value || '-') + ', ' + tglLahir;
            document.getElementById('pdf_pekerjaan').innerText = document.getElementById('pekerjaan').value || '-';
            document.getElementById('pdf_alamat').innerText = document.getElementById('alamat').value || '-';
            document.getElementById('pdf_keperluan').innerText = document.getElementById('keperluan').value || '-';
            document.getElementById('pdf_date').innerText = tglCetak + ' pada pukul ' + jam;
            const element = document.getElementById('pdfTemplate');
            element.style.display = 'block';
            html2pdf().set({ margin: 0, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } })
                .from(element).toPdf().get('pdf').then(function (pdf) {
                    const blob = pdf.output('blob'); const url = URL.createObjectURL(blob);
                    const a = document.createElement('a'); a.href = url; a.download = 'Bukti_Permohonan_SKCK.pdf';
                    document.body.appendChild(a); a.click(); document.body.removeChild(a); URL.revokeObjectURL(url);
                }).then(() => { element.style.display = 'none'; });
        }
    </script>

</body>

</html>