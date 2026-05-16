# LAPORAN KOMPREHENSIF PENGEMBANGAN PROYEK WEBSITE PORTAL DESA WONOSARI V2

**Disusun Oleh:**
- **Nama:** Affandi Rahman Hakim
- **NIM:** 23080960114
- **Program Studi:** Teknologi Informasi / Sistem Informasi [Sesuaikan]
- **Instansi:** Universitas Walisongo [Atau Instansi Terkait]
- **Tanggal Selesai:** 16 Mei 2026

---

## 1. PENDAHULUAN

Pemerintahan desa merupakan garda terdepan dalam pelayanan publik di Indonesia. Di era transformasi digital yang masif, efisiensi dan transparansi di tingkat desa tidak lagi menjadi pilihan, melainkan sebuah kewajiban. Desa Wonosari, yang berlokasi di Kecamatan Pegandon, Kabupaten Kendal, memiliki visi untuk mewujudkan "Desa Wonosari ASRI" (Adil, Sejahtera, Religius, dan Indah). Untuk mendukung visi tersebut, diperlukan infrastruktur digital yang mampu menjembatani kebutuhan informasi masyarakat dengan kebijakan pemerintah desa secara cepat dan akurat.

Website Portal Desa Wonosari V2 hadir sebagai solusi integratif untuk mengatasi berbagai kendala administratif dan informatif. Berbeda dengan website desa pada umumnya yang hanya berfungsi sebagai mading digital statis, versi kedua ini dikembangkan dengan filosofi *User-Centered Design*, di mana setiap elemen visual dan fungsionalitasnya dirancang untuk memudahkan warga dari berbagai latar belakang usia dan tingkat literasi digital. Laporan ini disusun untuk memberikan gambaran mendalam mengenai proses rekayasa sistem yang dilakukan, mulai dari tahap observasi hingga tahap pembersihan kode final.

## 2. LATAR BELAKANG

Kesenjangan digital di wilayah pedesaan seringkali disebabkan oleh kurangnya infrastruktur yang ramah pengguna. Website Desa Wonosari V1 sebelumnya mengalami stagnasi fungsional yang cukup signifikan. Beberapa alasan mendasar yang melatarbelakangi pengembangan total V2 adalah:

1.  **Inefisiensi Alur Birokrasi**: Sebelum adanya sistem V2, warga yang membutuhkan surat keterangan (seperti SKCK atau SKTM) harus menempuh perjalanan ke Balai Desa hanya untuk menanyakan persyaratan atau meminta formulir kosong. Hal ini membuang waktu warga dan meningkatkan beban kerja staf perangkat desa untuk hal-hal administratif yang repetitif.
2.  **Identitas Visual yang Kurang Representatif**: Website lama menggunakan template standar yang terlihat kaku dan tertinggal zaman. Dalam upaya membangun kepercayaan publik, website pemerintah harus memiliki tampilan yang "terpercaya" (trustworthy) dan premium. Kurangnya sentuhan desain modern membuat portal desa seringkali diabaikan oleh generasi muda.
3.  **Masalah Aksesibilitas Mobile**: Data statistik menunjukkan bahwa lebih dari 80% warga mengakses internet melalui smartphone. Website V1 tidak memiliki responsivitas yang baik, menyebabkan teks saling bertumpuk dan menu navigasi sulit diklik pada layar kecil.
4.  **Kebutuhan akan Data Terpusat**: Informasi mengenai APBDes (Anggaran Pendapatan dan Belanja Desa) dan data kependudukan seringkali hanya tersedia dalam bentuk papan pengumuman fisik di depan kantor desa. Hal ini membatasi hak warga untuk mengetahui perkembangan desa secara transparan dari mana saja dan kapan saja.

## 3. RUMUSAN MASALAH

Berdasarkan analisis situasi di lapangan, proyek ini difokuskan untuk menjawab beberapa rumusan masalah teknis dan fungsional berikut:

1.  **Standardisasi UI/UX**: Bagaimana merancang antarmuka (interface) yang menggunakan palet warna Navy Blue dan konsep Glassmorphism tanpa mengorbankan performa kecepatan *loading* website?
2.  **Digitalisasi Dokumen (Paperless-Ready)**: Bagaimana mengimplementasikan sistem pengisian formulir mandiri yang mampu menghasilkan dokumen PDF secara otomatis dengan format yang presisi sesuai standar administrasi kependudukan?
3.  **Validasi Integritas Data**: Bagaimana memastikan input data sensitif seperti Nomor Induk Kependudukan (NIK) dan Nomor Kartu Keluarga (KK) tervalidasi secara *real-time* di sisi klien (client-side) untuk mengurangi kesalahan entri data?
4.  **Efisien Kode (Maintainability)**: Bagaimana membangun sistem menggunakan PHP Native dan Vanilla JavaScript agar mudah dikelola di masa depan tanpa harus bergantung pada *third-party framework* yang berat?

## 4. ALTERNATIF PEMECAHAN

Dalam tahap perencanaan, terdapat beberapa alternatif teknologi yang sempat dipertimbangkan untuk membangun portal ini:

-   **Opsi A (CMS seperti WordPress)**: Kelebihan dalam kemudahan input data bagi admin, namun memiliki kelemahan dalam fleksibilitas desain custom dan beban performa server yang lebih tinggi.
-   **Opsi B (Framework modern seperti Laravel/React)**: Sangat kuat untuk skala besar, namun dirasa terlalu berlebihan (overkill) untuk portal desa yang mengutamakan kecepatan akses di jaringan internet pedesaan yang terkadang tidak stabil.
-   **Opsi C (PHP Native & Vanilla CSS/JS)**: Dipilih sebagai solusi final karena memberikan kontrol penuh terhadap setiap piksel desain, memiliki waktu muat (loading time) yang sangat instan, serta memastikan kode yang dihasilkan benar-benar bersih dan efisien.

Selain teknologi, pemecahan masalah visual dilakukan dengan menerapkan **Sistem Desain Desa V2**:
-   **Palet Warna**: Menggunakan Navy Blue (`#001f3f`) untuk kesan formalitas, dikombinasikan dengan putih bersih untuk keterbacaan tinggi.
-   **Tipografi**: Menggunakan font *Figtree* dari Google Fonts untuk memberikan kesan modern, ramah, namun tetap profesional.
-   **Micro-interactions**: Menambahkan efek transisi halus pada menu dropdown dan tombol untuk meningkatkan pengalaman pengguna.

## 5. METODOLOGI (OBSERVASI)

Metodologi penelitian dan pengembangan menggunakan pendekatan **Observasi Partisipatif**. Tahapan detailnya meliputi:

1.  **Observasi Alur Pelayanan (3 Hari)**: Penulis melakukan pengamatan langsung di meja pelayanan Balai Desa Wonosari. Ditemukan bahwa mayoritas waktu staf habis untuk mengetik ulang data warga dari KTP ke template surat di Microsoft Word. Hal ini menjadi dasar kuat untuk pembuatan fitur "Generate PDF" otomatis.
2.  **Observasi Dokumen (Audit Dokumen)**: Mengumpulkan sampel 9 jenis surat yang paling sering diminta (Kelahiran, Kematian, SKTM, SKCK, Usaha, Kehilangan, Datang, Pindah, dan KK). Penulis mencatat setiap kolom input yang diperlukan agar form digital yang dibuat benar-benar lengkap.
3.  **Observasi Infrastruktur Jaringan**: Menguji kecepatan akses internet di beberapa titik di Desa Wonosari menggunakan perangkat seluler kelas menengah. Hasilnya menunjukkan bahwa website harus sangat ringan (low latency) untuk dapat diakses secara lancar.
4.  **Wawancara Singkat (Informal)**: Berdiskusi dengan perangkat desa bagian administrasi mengenai kendala utama mereka. Masalah utama yang ditemukan adalah seringnya warga salah menuliskan NIK (kurang atau kelebihan digit), yang kemudian diatasi dengan validasi 16 digit pada sistem V2.

## 6. PENJELASAN WORKFLOW PROJEK

Workflow pengembangan proyek ini dilakukan secara iteratif dalam lima fase pengembangan yang intensif:

### Fase 1: Perancangan Fondasi & Sistem Desain
Langkah awal dimulai dengan pembuatan file `style.css` yang sangat terstruktur. Semua nilai warna, jarak (spacing), dan ukuran font didefinisikan dalam variabel CSS (`:root`). Hal ini dilakukan agar perubahan desain di masa depan dapat dilakukan hanya melalui satu file. Arsitektur komponen (Navbar, Footer) dibuat terpisah untuk memudahkan pemeliharaan.

### Fase 2: Implementasi Data Statistik & Profil
Fase ini berfokus pada halaman informasi statis. Data geografis, ekonomi, dan kependudukan yang sebelumnya terkunci dalam dokumen fisik dikonversi ke dalam bentuk HTML semantik. Penggunaan elemen `<section>` dan kartu (cards) dengan bayangan halus (soft shadows) diterapkan untuk memisahkan informasi agar tidak membosankan.

### Fase 3: Pengembangan Engine Form & PDF
Ini adalah fase yang paling kompleks secara teknis. Setiap form layanan dibuat dengan validasi JavaScript khusus. Integrasi library `html2pdf.js` dilakukan dengan metode:
-   Membuat template HTML tersembunyi yang sudah memiliki kop surat resmi desa.
-   Memetakan input dari form ke dalam template tersebut secara *real-time*.
-   Melakukan rendering dari HTML ke PDF di sisi klien untuk menghemat sumber daya server.

### Fase 4: Standardisasi UX & Standar "Clean Code"
Setelah fungsionalitas berjalan, dilakukan audit UX menyeluruh. Sesuai instruksi pengembangan, beberapa elemen disederhanakan:
-   **Breadcrumb Removal**: Menghapus navigasi breadcrumb untuk memberikan ruang lebih luas pada judul utama.
-   **Icon Striping**: Menghapus ikon dari judul seksi di dalam form untuk mencapai tampilan "Minimalist Premium".
-   **NIK Validation**: Menerapkan regex dan `inputmode="numeric"` untuk memastikan pengguna hanya bisa memasukkan 16 digit angka.
-   **Blob URL Integration**: Mengoptimalkan proses unduhan file PDF menggunakan Blob URL untuk menjamin kompatibilitas nama file di berbagai perangkat.

### Fase 5: Finalisasi & Pembersihan Produksi (Final Clean-up)
Langkah terakhir adalah memastikan website siap rilis dengan standar tertinggi:
-   **Zero Comments**: Menghapus seluruh komentar kode untuk mengurangi ukuran file dan menjaga kerahasiaan logika internal.
-   **Fitur Pruning**: Menghapus fitur yang belum siap secara dinamis (seperti kabar desa statis) agar tidak memberikan pengalaman pengguna yang setengah-setengah.
-   **Documentation Sync**: Memperbarui Logbook dan Plan pengembangan agar sesuai dengan *final state* dari aplikasi.

## 7. PENUTUP

Proyek Pengembangan Website Portal Desa Wonosari V2 bukan sekadar proyek pembuatan kode, melainkan sebuah upaya rekayasa sosial-teknikal untuk meningkatkan martabat pelayanan desa. Dengan antarmuka yang modern dan sistem layanan mandiri yang tangguh, Desa Wonosari kini selangkah lebih maju dalam mewujudkan tata kelola desa digital di Kabupaten Kendal.

Kesimpulan utama dari proyek ini adalah bahwa teknologi yang sederhana (PHP Native) jika dikelola dengan standar estetika yang tinggi dan perhatian detail terhadap kebutuhan pengguna (UX), mampu menghasilkan produk kelas dunia yang bermanfaat bagi masyarakat luas. Harapan ke depan, portal ini dapat terus dikembangkan menjadi ekosistem digital yang lebih luas, mencakup marketplace UMKM desa hingga sistem pemungutan suara digital (e-voting) tingkat RT/RW.
