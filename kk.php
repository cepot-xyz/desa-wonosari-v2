<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Pembuatan KK - Desa Wonosari</title>
    <meta name="description" content="Layanan mandiri permohonan pembuatan Kartu Keluarga Desa Wonosari secara online.">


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
            border: 1px solid var(--color-gray-100);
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
            color: var(--color-gray-800);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-md);
            font-family: var(--font-main);
            font-size: 1rem;
            transition: var(--transition-fast);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 3px rgba(0, 82, 163, 0.1);
        }

        .member-item {
            background: var(--color-gray-50);
            padding: var(--spacing-lg);
            border-radius: var(--radius-lg);
            margin-bottom: var(--spacing-md);
            position: relative;
            border: 1px dashed var(--color-gray-300);
        }

        .btn-remove {
            position: absolute;
            top: var(--spacing-sm);
            right: var(--spacing-sm);
            background: #fee2e2;
            color: #ef4444;
            border: none;
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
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

        #pdfTemplate .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        #pdfTemplate .data-table th,
        #pdfTemplate .data-table td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
            font-size: 10pt;
        }

        #pdfTemplate .data-table th {
            background: #f0f0f0;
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
                <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">Permohonan Kartu Keluarga</h1>
                <p style="color: var(--color-gray-600);">Lengkapi data di bawah ini untuk mengunduh bukti permohonan
                    kartu keluarga.</p>
            </div>

            <div class="service-container">

                <div id="formSection" class="fade-in-up">
                    <div class="form-card">
                        <div class="form-section-title">
                            Data Utama Keluarga
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="form-group">
                                <label for="no_kk">Nomor KK Lama (Jika Ada)</label>
                                <input type="text" id="no_kk" placeholder="16 Digit Nomor KK" inputmode="numeric"
                                    maxlength="16" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat Lengkap</label>
                                <input type="text" id="alamat" placeholder="Contoh: RT 01 RW 02 Dusun Mijen">
                            </div>
                        </div>
                    </div>

                    <div class="form-card">
                        <div class="form-section-title">
                            Anggota Keluarga
                        </div>
                        <div id="memberContainer">

                        </div>
                        <button type="button" onclick="addMember()" class="btn btn-primary"
                            style="width: 100%; background: var(--color-primary); color: white;">Tambah Anggota
                            Keluarga</button>
                    </div>

                    <div
                        style="display: flex; justify-content: flex-end; gap: var(--spacing-md); margin-top: var(--spacing-lg);">
                        <button type="button" onclick="window.location.href='index.php#layanan'"
                            class="btn btn-outline">Batal</button>
                        <button type="button" onclick="generatePDF()" class="btn btn-primary"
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
                    <p>KARTU KELUARGA</p>
                </div>
                <hr class="pdf-line">
                <div class="pdf-group">
                    <div class="pdf-group-title">Data Utama Keluarga</div>
                    <ul>
                        <li>Alamat: <span id="pdf_alamat"></span></li>
                    </ul>
                </div>
                <div class="pdf-group">
                    <div class="pdf-group-title">Daftar Anggota Keluarga</div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>NIK</th>
                                <th>JK</th>
                                <th>Tempat, Tgl Lahir</th>
                                <th>Pekerjaan</th>
                            </tr>
                        </thead>
                        <tbody id="pdf_body"></tbody>
                    </table>
                </div>
            </div>
            <hr class="pdf-line">
            <div class="pdf-footer">Dokumen ini dibuat pada <span id="pdf_date"></span> WIB</div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        let memberCount = 0;

        function addMember() {
            memberCount++;
            const container = document.getElementById('memberContainer');
            const div = document.createElement('div');
            div.className = 'member-item';
            div.id = `member_${memberCount}`;
            div.innerHTML = `
                ${memberCount > 1 ? '<button onclick="removeMember(' + memberCount + ')" style="background:#ef4444;color:white;border:none;padding:5px 14px;border-radius:6px;cursor:pointer;font-size:0.85rem;margin-bottom:10px;">Hapus</button>' : ''}
                <div class="grid grid-cols-2" style="gap: 15px;">
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Nama Lengkap</label>
                        <input type="text" class="m-nama" placeholder="Sesuai KTP/Ijazah">
                    </div>
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="text" class="m-nik" placeholder="16 Digit NIK" inputmode="numeric" maxlength="16" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select class="m-jk">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" class="m-tempat" placeholder="Kota/Kabupaten">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" class="m-tgl">
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Pekerjaan</label>
                        <input type="text" class="m-kerja" placeholder="Contoh: Petani, Karyawan, Belum Bekerja">
                    </div>
                </div>
            `;
            container.appendChild(div);
        }

        function removeMember(id) {
            document.getElementById(`member_${id}`).remove();
        }

        function generatePDF() {
            const alamat = document.getElementById('alamat').value;
            const pdfBody = document.getElementById('pdf_body');
            const now = new Date();
            const jam = now.getHours().toString().padStart(2, '0') + '.' + now.getMinutes().toString().padStart(2, '0');
            const tglCetak = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
            document.getElementById('pdf_alamat').innerText = alamat || '-';
            document.getElementById('pdf_date').innerText = tglCetak + ' pada pukul ' + jam;
            pdfBody.innerHTML = '';
            document.querySelectorAll('.member-item').forEach((item, index) => {
                const nama = item.querySelector('.m-nama').value;
                const nik = item.querySelector('.m-nik').value;
                const jk = item.querySelector('.m-jk').value;
                const tempat = item.querySelector('.m-tempat').value;
                const tgl = item.querySelector('.m-tgl').value ? new Date(item.querySelector('.m-tgl').value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
                const kerja = item.querySelector('.m-kerja').value;
                pdfBody.innerHTML += `<tr><td>${index + 1}</td><td style="text-align:left">${nama}</td><td>${nik}</td><td>${jk}</td><td>${tempat}, ${tgl}</td><td>${kerja}</td></tr>`;
            });
            const element = document.getElementById('pdfTemplate');
            element.style.display = 'block';
            setTimeout(function () {
                const opt = {
                    margin: 0,
                    html2canvas: {
                        scale: 2,
                        useCORS: true,
                        scrollX: 0,
                        scrollY: 0,
                        windowWidth: 1123
                    },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
                };
                html2pdf().set(opt).from(element).toPdf().get('pdf').then(function (pdf) {
                    const blob = pdf.output('blob');
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'Bukti_Permohonan_KK.pdf';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                    element.style.display = 'none';
                });
            }, 100);
        }

        addMember();
    </script>
</body>

</html>