# 🌊 SIM-BANSUNGAI
**Sistem Informasi Mitigasi & Sempadan Banjir Sungai (Koridor Kali Boyong – Kali Code, Yogyakarta)**

SIM-BANSUNGAI adalah aplikasi WebGIS interaktif berbasis **PHP, MySQL, Leaflet JS, dan GeoServer WMS** yang dirancang untuk memvisualisasikan zona kerawanan banjir/sempadan sungai serta mengelola sebaran titik mitigasi di sepanjang koridor Kali Boyong hingga Kali Code, Yogyakarta.

### 1. Halaman Beranda (`index.php`)
Halaman utama (*landing page*) yang berfungsi sebagai gerbang informasi awal mengenai sistem mitigasi banjir koridor **Kali Boyong – Kali Code, Yogyakarta**. Dirancang menggunakan tema **Dark Tactical Hydro** (`#0B1120` dan `#131C2E`) dengan aksen warna oranye (`#F97316`) dan cyan (`#06B6D4`) agar tampil kontras, modern, dan informatif.

**Komponen & Fungsi Utama:**
- **Floating Pill Navbar:** Navigasi melayang yang konsisten di seluruh halaman untuk berpindah cepat antara Beranda (`index.php`), Peta Interaktif (`peta.php`), Tabel Data (`tabel.php`), dan Kelola Data (`kelola.php`).
- **Hero Section & Call-to-Action:** Menampilkan judul sistem, ringkasan tujuan aplikasi dalam pemetaan kerawanan banjir dan sempadan sungai, serta tombol pintasan langsung menuju peta interaktif dan manajemen data.
- **Ringkasan Klasifikasi Zona Sempadan:** Menyajikan informasi edukatif mengenai pembagian jarak *multi-ring buffer* hasil analisis spasial QGIS, yaitu:
  - **Zona Inti (0–25 m):** Kerawanan tinggi / area sempadan sungai.
  - **Zona Siaga (25–75 m):** Kerawanan sedang / kawasan bantaran sungai.
  - **Zona Waspada (75–150 m):** Zona penyangga dan jalur evakuasi.
- **Ringkasan Koridor Kajian:** Penjelasan singkat mengenai cakupan wilayah studi yang dibagi menjadi segmen **Hulu (Boyong)**, **Tengah (Transisi)**, dan **Hilir (Code)**.

<img width="1897" height="1075" alt="Screenshot 2026-12-21 235251" src="https://github.com/user-attachments/assets/2d73e02f-decb-459f-b6ed-d4aaf9e41f02" />

---

### 2. Halaman Peta Interaktif (`peta.php`)
Halaman inti WebGIS yang dibangun menggunakan pustaka **Leaflet JS** dan terhubung langsung ke **GeoServer WMS** serta database **MySQL**. Mengusung perpaduan panel UI bertema gelap dengan kanvas peta **OpenStreetMap terang** agar detail jaringan jalan, permukiman, dan alur sungai tetap tajam serta bebas kendala API key.

**Komponen & Fungsi Utama:**
- **Integrasi Layer Spasial (GeoServer WMS):** Menampilkan layer vektor alur sungai dan zona *multi-ring buffer* sempadan (**25 m, 75 m, dan 150 m**) secara dinamis di atas peta dasar.
- **Sebaran Titik Mitigasi (MySQL → Leaflet):** Memuat dan memetakan seluruh koordinat titik pantau/mitigasi banjir dari tabel `titik_mitigasi_sungai` lengkap dengan *popup* informasi detail (kode titik, lokasi, kategori, segmen, dan Tinggi Muka Air/TMA) saat marker diklik.
- **Navigasi Fokus Segmen:** Tombol pintasan otomatis (*fly-to* / *zoom*) yang memudahkan pengguna berpindah fokus pengamatan antara wilayah **Hulu (Kali Boyong)**, **Tengah (Transisi)**, dan **Hilir (Kali Code)**.
- **Kontrol Layer & Legenda Interaktif:** Panel kontrol untuk mengaktifkan atau menonaktifkan layer WMS dan marker sesuai kebutuhan analisis, dilengkapi keterangan legenda warna zona kerawanan.

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/ead33b61-8ac1-4e6a-b7a2-d3213ca60d0f" />

---

### 3. Halaman Tabel Data (`tabel.php`)
Halaman rekapitulasi tabular yang mengambil data secara langsung (*real-time*) dari database MySQL (`titik_mitigasi_sungai`). Dirancang untuk mempermudah pembacaan, penelusuran, dan pengecekan atribut spasial maupun non-spasial tanpa harus membuka peta.

**Komponen & Fungsi Utama:**
- **Daftar Lengkap Atribut Mitigasi:** Menampilkan data terstruktur dalam bentuk tabel responsif berbasis Bootstrap 5 yang mencakup informasi kode titik, nama/lokasi, kategori mitigasi, segmen sungai, data pendukung (seperti TMA/status), serta koordinat geografis (*latitude* dan *longitude*).
- **Filter Data Dinamis:** Fitur penyaringan data berdasarkan **kategori titik mitigasi** maupun **segmen sungai** (Hulu, Tengah, Hilir) agar pengguna dapat dengan cepat menemukan data spesifik.
- **Akses Cepat ke Manajemen Data:** Terintegrasi dengan navigasi menuju halaman kelola data apabila terdapat atribut yang perlu diperbarui atau ditambahkan.

<img width="1892" height="883" alt="image" src="https://github.com/user-attachments/assets/165c9289-37f4-4a4c-a375-ff166b03417c" />

---

### 4. Halaman Kelola Data / CRUD (`kelola.php`)
Halaman manajemen data berbasis **PHP & MySQL** yang memungkinkan pengguna memperbarui basis data titik mitigasi banjir secara dinamis langsung dari antarmuka web tanpa perlu mengakses phpMyAdmin.

**Komponen & Fungsi Utama:**
- **Create (Tambah Data Baru):** Formulir input terstruktur untuk menambahkan titik mitigasi atau pos pantau baru ke dalam tabel `titik_mitigasi_sungai`.
- **Update (Edit Data):** Kemampuan memilih dan memperbarui rincian atribut maupun posisi koordinat dari titik mitigasi yang sudah tersimpan.
- **Delete (Hapus Data):** Fitur penghapusan data titik yang sudah tidak relevan atau duplikat dari database.
- **Coordinate Picker Interaktif (Leaflet JS):** Dilengkapi peta mini berbasis OpenStreetMap yang terhubung dengan kolom input *latitude* dan *longitude*. Pengguna cukup mengklik lokasi langsung pada peta untuk mengisi atau menggeser koordinat secara akurat tanpa harus mengetik angka koordinat secara manual.

<img width="1895" height="855" alt="image" src="https://github.com/user-attachments/assets/572775e1-0766-4514-b472-a08f7625d053" />
