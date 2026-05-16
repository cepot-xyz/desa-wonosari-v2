# Desa Wonosari V2 - Handover & Development Plan

## 1. Konteks Proyek

Proyek ini adalah modernisasi total website Desa Wonosari dari V1 ke V2. Tujuannya membangun **Portal Informasi & Layanan Desa** yang terlihat premium, modern, dan profesional. Website dikembangkan dengan PHP Native, CSS Vanilla, dan JavaScript tanpa framework berat.

---

## 2. Standar & Aturan Wajib

AI dan developer selanjutnya **harus** mengikuti aturan berikut tanpa pengecualian:

- **Zero Comments**: Tidak ada komentar kode (`//`, `/* */`, `<!-- -->`) di file produksi.
- **No Emojis**: Dilarang menggunakan emoji atau karakter dekoratif teks.
- **No Icons in Forms**: Semua section title di halaman form tidak menggunakan ikon Bootstrap Icons, cukup teks saja (konsisten dengan kk.php sebagai referensi).
- **Premium Aesthetics**: Palette Navy Blue (`--color-primary`), font Figtree, smooth gradient, glassmorphism.
- **Clean Assets**: Gunakan `assets/Kendal_Lite.png` untuk logo. Jangan gunakan file berasal spasi pada namanya.
- **Button Standard**: Semua tombol aksi utama di form menggunakan latar biru (`var(--color-primary)`), teks putih, tanpa ikon, berlabel "Generate & Unduh PDF".

---

## 3. Arsitektur Teknis

- **Template**: PHP Native. Header dan footer di folder `components/`.
- **Styling**: `style.css` global dengan CSS Variables. Breakpoint responsif: `640px` dan `1024px`.
- **PDF Generation**: Menggunakan `html2pdf.js` (CDN). Template PDF tersembunyi di `#pdfTemplate`. Download menggunakan Blob URL + anchor `download` agar ekstensi `.pdf` selalu muncul.
- **NIK Validation**: Semua input NIK dan Nomor KK wajib: `type="text"`, `inputmode="numeric"`, `maxlength="16"`, `oninput` strip non-angka.

---

## 4. Status Fitur (Per Mei 2026)

### Halaman Informasi (Selesai)
- [x] `index.php` - Beranda dengan statistik, hero, layanan
- [x] `visi-misi.php`, `sejarah.php`, `peta.php` - Profil desa

- [x] `peraturan.php` - SK dan Perdes
- [x] `data.php` - Hub data desa
- [x] `geografis.php`, `kependudukan.php`, `ekonomi.php`, `infrastruktur.php`, `sosial-budaya.php`, `apbdes.php` - Data statistik riil

### Halaman Layanan / Form (Selesai)
Semua form telah distandarisasi dengan:
- Header: judul tebal, subjudul, rata tengah (mengikuti `skck.php`)
- Tanpa breadcrumb navigasi
- Tanpa ikon di section title form
- Validasi NIK: angka saja, maksimal 16 digit
- Tombol tunggal "Generate & Unduh PDF" (biru, teks putih, tanpa ikon)
- PDF langsung diunduh tanpa layar pratinjau
- Download via Blob URL (ekstensi `.pdf` terjamin)

| File | Layanan | PDF Output |
|---|---|---|
| `kelahiran.php` | Akta Kelahiran | `Bukti_Permohonan_Akta_Kelahiran.pdf` |
| `kematian.php` | Surat Kematian | `Bukti_Permohonan_Kematian.pdf` |
| `sktm.php` | SKTM | `Bukti_Permohonan_SKTM.pdf` |
| `skck.php` | Pengantar SKCK | `Bukti_Permohonan_SKCK.pdf` |
| `usaha.php` | Surat Usaha | `Bukti_Permohonan_Surat_Usaha.pdf` |
| `kehilangan.php` | Surat Kehilangan | `Bukti_Permohonan_Kehilangan.pdf` |
| `datang.php` | Surat Datang | `Bukti_Permohonan_Surat_Datang.pdf` |
| `pindah.php` | Surat Pindah | `Bukti_Permohonan_Surat_Pindah.pdf` |
| `kk.php` | Kartu Keluarga | `Bukti_Permohonan_KK.pdf` (landscape) |

---

## 5. Roadmap Selanjutnya

### A. Konfigurasi Data Statis (Prioritas Tinggi)
- Buat `config.php` untuk menyimpan angka-angka penting (jumlah penduduk, KK, luas wilayah).
- Tujuan: update data di masa depan cukup dari satu file, tidak perlu mencari di dalam HTML.

### B. Halaman FAQ Layanan (Prioritas Rendah)
- Tambahkan halaman penjelasan prosedur masing-masing layanan (dokumen yang perlu dibawa, estimasi waktu, dll).

---

> **Catatan untuk AI**: USER sangat detail soal kerapian tampilan mobile. Selalu pastikan Hero Section tidak jebol di layar kecil. Untuk setiap perubahan besar, cek juga apakah ada duplikasi tag HTML (terutama `</div>` yang tersisa dari penghapusan blok lama).
