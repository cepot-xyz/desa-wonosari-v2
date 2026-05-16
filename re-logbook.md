# LOGBOOK PENGEMBANGAN - DESA WONOSARI V2

**Nama Proyek:** Website Portal Informasi dan Layanan Desa Wonosari
**Periode:** 22 Desember 2025 - 16 Mei 2026
**Lokasi:** Desa Wonosari, Kecamatan Pegandon, Kabupaten Kendal

---

## 1. RINGKASAN PROYEK

Website ini adalah portal resmi pemerintah desa yang berfungsi sebagai:
- **Website Profil Desa** dengan informasi visi-misi, sejarah, dan peta wilayah.
- **Pusat Informasi Publik** yang menampilkan data statistik desa (geografis, kependudukan, ekonomi, infrastruktur, sosial-budaya, APBDes).
- **Platform Layanan Administrasi** dengan 9 form mandiri untuk pemohon surat keterangan (kelahiran, kematian, SKTM, SKCK, usaha, kehilangan, datang, pindah, KK).
- **Manajemen Informasi** berupa publikasi SK serta Peraturan Desa.

**Teknologi yang Digunakan:**
- PHP Native, HTML5, CSS3 Vanilla, JavaScript Vanilla.
- **Aesthetics**: Palette Navy Blue (`#001f3f`), Secondary Blue (`#0052a3`), dan Figtree font.
- **Library**: `html2pdf.js` untuk generate PDF sisi klien, Bootstrap Icons (CDN).

**Struktur Folder:**
- `index.php`, `kk.php`, dll: File halaman di root direktori.
- `components/`: Berisi `navbar.php` dan `footer.php`.
- `assets/`: Berisi gambar, logo (`Kendal_Lite.png`), dan peta.
- `style.css`: Styling global dengan sistem variabel CSS.
- `script.js`: Logika interaksi navigasi dan UI.

---

## 2. LOG KEGIATAN

### Fase 1: Setup & Struktur Dasar (Desember 2025)
- Inisialisasi proyek dan struktur folder.
- Setup environment Laragon.
- Pembuatan desain sistem global di `style.css` (Navy & Glassmorphism).

### Fase 2: Input Data & Konten Statistik (Januari 2026)
- Migrasi data dari "sumber data" (PDF/Dokumen fisik) ke halaman statistik digital.
- Implementasi `geografis.php`, `kependudukan.php`, `apbdes.php`, dan profil desa lainnya.
- Penyesuaian responsivitas tabel data penduduk.

### Fase 3: Pengembangan Form Layanan V1 (Februari - April 2026)
- Pembuatan 9 form layanan mandiri.
- Integrasi awal `html2pdf.js` untuk konversi HTML ke PDF.
- Implementasi navigasi dropdown di `navbar.php`.

### Fase 4: Modernisasi & Standarisasi Final (Mei 2026)
*Tahap ini difokuskan pada pembersihan kode dan konsistensi UI tingkat tinggi.*

**Standarisasi UI & UX:**
- **Header Form**: Menghapus breadcrumb di seluruh halaman. Mengubah header form menjadi judul tebal, subjudul abu-abu, dan rata tengah.
- **Section Title**: Menghapus semua ikon Bootstrap dari judul seksi di dalam form agar lebih bersih/minimalis.
- **Button Styling**: Semua tombol aksi utama diseragamkan: background biru solid (`var(--color-primary)`), tanpa ikon, label "Generate & Unduh PDF".
- **Zero Comments**: Membersihkan seluruh komentar kode (`//`, `/* */`, `<!-- -->`) di file produksi untuk meningkatkan kebersihan kode.

**Validasi & Keamanan:**
- **NIK Validation**: Implementasi validasi ketat 16 digit angka menggunakan `inputmode="numeric"`, `maxlength="16"`, dan regex `oninput` di seluruh file form.
- **Blob URL Download**: Mengubah metode unduhan PDF menggunakan Blob URL + anchor `download` untuk menjamin file terunduh dengan ekstensi `.pdf` yang benar di semua browser.

### Fase 5: Final Clean-up (16 Mei 2026)
- **Penyederhanaan Fitur**: Menghapus halaman `kabar.php` (berita statis) dan seluruh link terkait di navbar serta beranda untuk fokus pada layanan dan data statis.
- **Update Dokumentasi**: Sinkronisasi logbook dan rencana pengembangan dengan kondisi terbaru.

---

## 3. DAFTAR HALAMAN FINAL (21 Halaman)

| No | File | Deskripsi |
|---|---|---|
| 1 | `index.php` | Beranda utama dengan statistik ringkas dan hero section |
| 2 | `visi-misi.php` | Profil Visi & Misi Desa Wonosari ASRI |
| 3 | `sejarah.php` | Narasi sejarah perkembangan desa |
| 4 | `peta.php` | Halaman peta wilayah administratif |
| 5 | `peraturan.php` | Dokumentasi SK dan Peraturan Desa |
| 6 | `data.php` | Hub utama untuk seluruh data statistik |
| 7 | `geografis.php` | Detail luas wilayah dan batas desa |
| 8 | `kependudukan.php` | Statistik penduduk (Total, L/P, Kelompok Usia) |
| 9 | `ekonomi.php` | Data potensi ekonomi dan UMKM |
| 10 | `infrastruktur.php` | Data fasilitas umum, kesehatan, dan pendidikan |
| 11 | `sosial-budaya.php` | Data organisasi masyarakat dan tradisi |
| 12 | `apbdes.php` | Transparansi Anggaran Pendapatan dan Belanja Desa |
| 13 | `kelahiran.php` | Form Permohonan Akta Kelahiran |
| 14 | `kematian.php` | Form Permohonan Surat Kematian |
| 15 | `sktm.php` | Form Permohonan SKTM |
| 16 | `skck.php` | Form Pengantar SKCK |
| 17 | `usaha.php` | Form Surat Keterangan Usaha |
| 18 | `kehilangan.php` | Form Surat Keterangan Kehilangan |
| 19 | `datang.php` | Form Surat Keterangan Datang |
| 20 | `pindah.php` | Form Surat Keterangan Pindah |
| 21 | `kk.php` | Form Permohonan Kartu Keluarga (Landscape PDF) |

---

## 4. STATUS & REKOMENDASI

- **Status Saat Ini**: **Selesai (Fase 4)**. Website sudah stabil dan memenuhi standar estetika premium.
- **Rekomendasi Berikutnya**:
  1. Migrasi angka-angka statistik ke satu file `config.php` untuk kemudahan update data tahunan.
  2. Penambahan fitur tracking permohonan jika nantinya diintegrasikan dengan database backend.

---