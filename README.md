# Arena Wisata Mandiri — Custom WordPress Theme (Fresh Consultant)

Custom WordPress Theme yang dibangun 100% dari nol menggunakan **PHP, HTML5 semantik, CSS3 murni, dan Vanilla JavaScript** (tanpa Elementor / page builder maupun framework CSS/JS eksternal) sebagai solusi **Tes Teknis Tahap 1 Fullstack Website Developer — PT Arena Wisata Mandiri**.

---

## Fitur Utama

1. **Katalog Program Pelatihan (`front-page.php`)**
   - Hero banner dengan header transparan adaptif (*sticky glass effect* saat di-scroll).
   - Pencarian real-time, 5 filter dropdown (*Kategori, Metode, Sertifikasi, Lokasi, Urutan*), tombol reset filter, dan pagination interaktif.
   - Pemisahan section **Sertifikasi** & **Non Sertifikasi** menggunakan komponen kartu modular (`template-parts/card-pelatihan.php`).
2. **Custom Post Type `pelatihan` & Halaman Detail (`single-pelatihan.php`)**
   - Registrasi CPT `pelatihan` + Custom Meta Box di WP Admin (dengan verifikasi nonce & sanitasi PHP).
   - *One-time idempotent auto-seeder* agar 18 program pelatihan dan halaman navigasi langsung siap diuji reviewer begitu tema diaktifkan.
   - Hero 2 kolom, info strip metadata, *sticky anchor tabs*, accordion interaktif (*Modul yang Dipelajari*), daftar persyaratan/fasilitas/metode, tabel jadwal, *sticky sidebar registration form*, dan rekomendasi pelatihan terkait.
3. **Pendaftaran Pelatihan Multi-Step 3 Langkah (`page-pendaftaran.php`)**
   - Split card responsif dengan progress bar 3 segmen, validasi per langkah, pre-fill otomatis judul pelatihan dari parameter URL, pembatasan tanggal minimum (`min`), dan ringkasan otomatis sebelum kirim.
4. **Halaman Navigasi Lengkap (0 Dead Link)**
   - Dilengkapi halaman **Tentang Kami** (`/tentang-kami/`), **Artikel** (`/artikel/`), dan **Aktivitas** (`/aktivitas/` dengan filter kategori), seluruhnya terhubung dari Header, Dropdown Pelatihan, dan Footer.
5. **Backend WordPress AJAX, Validasi & Penyimpanan Database (`inc/ajax-handler.php`)**
   - Pemrosesan form asinkron lewat `admin-ajax.php` (`wp_ajax_` & `wp_ajax_nopriv_`) dengan proteksi CSRF (`check_ajax_referer`), sanitasi input, validasi server-side, dan notifikasi **Toast** kanan atas.
   - Data pendaftaran tersimpan nyata ke database WordPress sebagai Private CPT **Pendaftaran Masuk** dengan kolom tabel custom di WP Admin dan kode registrasi unik (`AWM-xxxx`).
6. **Responsif Mobile-First, Animasi, SEO & Keamanan (`inc/seo-security-audit.php`)**
   - Adaptif di Mobile (`375px`), Tablet (`768px`), dan Desktop (`1200px+`), termasuk mobile drawer menu, *staggered scroll-reveal* (double `requestAnimationFrame`), dukungan `prefers-reduced-motion`, *skip-to-content link*, dan `:focus-visible`.
   - Meta description dinamis, canonical beranda, `noindex, follow` untuk halaman form pendaftaran, JSON-LD Schema (`Organization` & `Course`), serta HTTP security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`).

---

## Struktur Direktori Tema

```text
arena-wisata-theme/
├── style.css                       # Identitas & metadata Custom WordPress Theme
├── functions.php                   # Theme setup, enqueue assets, localize AJAX, fallback menu
├── header.php                      # Header 2 mode (transparent & solid) + skip-link
├── footer.php                      # Footer Deep Navy 3 kolom + bottom bar
├── front-page.php                  # Halaman Katalog Pelatihan (Sertifikasi & Non Sertifikasi)
├── single-pelatihan.php            # Halaman Detail Pelatihan (CPT)
├── page-pendaftaran.php            # Halaman Pendaftaran Multi-Step 3 Langkah
├── page-tentang-kami.php           # Halaman Profil Perusahaan
├── page-artikel.php                # Halaman Artikel & Edukasi K3
├── page-aktivitas.php              # Halaman Dokumentasi & Filter Aktivitas
├── index.php                       # Template fallback wajib WordPress
├── screenshot.png                  # Thumbnail pratinjau tema di WP Admin
├── inc/
│   ├── training-data.php           # Data katalog awal (Sertifikasi & Non Sertifikasi)
│   ├── post-types.php              # Registrasi CPT pelatihan, Meta Box, & auto-seeder halaman
│   ├── ajax-handler.php            # Backend AJAX PHP + Private CPT Pendaftaran Masuk
│   └── seo-security-audit.php      # SEO meta, JSON-LD Schema, noindex form, security headers
├── template-parts/
│   └── card-pelatihan.php          # Komponen kartu pelatihan reusable
└── assets/
    ├── css/main.css                # Design tokens (:root), layout, responsif, & animasi
    └── js/main.js                  # Filter, pagination, accordion, multi-step, AJAX, & reveal
```

---

## Cara Instalasi & Pengujian (Untuk Reviewer)

1. Clone repository ini langsung ke folder tema WordPress lokal Anda:
   ```bash
   cd wp-content/themes
   git clone https://github.com/Heri2803/arena-wisata-theme.git
   ```
2. Masuk ke **WP Admin → Tampilan → Tema**, lalu klik **Aktifkan** pada tema **Arena Wisata Mandiri**.
3. Kunjungi halaman utama situs (refresh 1× agar *auto-seeder* otomatis membuat data CPT **Pelatihan** dan halaman **Pendaftaran**, **Tentang Kami**, **Artikel**, **Aktivitas**).
   *(Jika terjadi 404 pada permalink, masuk ke **Pengaturan → Permalink**, pilih **Nama tulisan**, lalu klik **Simpan Perubahan**.)*
4. **Skenario Pengujian:**
   - Uji search bar, 5 dropdown filter, dan pagination di Halaman Utama.
   - Klik salah satu kartu pelatihan untuk membuka Halaman Detail (uji sticky tabs, accordion modul, dan sidebar form).
   - Klik tombol **Hubungi Kami** untuk menguji Form Pendaftaran 3 Langkah.
   - Setelah submit salah satu form, cek **WP Admin → Pendaftaran Masuk** untuk melihat data yang tersimpan di database.

---

## Penjelasan Penggunaan AI & Perbaikan Sendiri

Selama pengerjaan proyek ini, saya menggunakan AI asisten (mode *Senior Mentor / Pair Programming* bertahap) untuk mempercepat eksplorasi arsitektur WordPress, menyusun kerangka awal per komponen, dan menjalankan audit SEO/UX/Keamanan. Seluruh setup lokal, pengujian manual, debugging, serta penyempurnaan berikut saya lakukan dan verifikasi sendiri:

1. **Isolasi Repository Git & Setup Lokal:** Mengisolasi repository Git khusus pada folder `wp-content/themes/arena-wisata-theme` (tanpa core WordPress & `wp-config.php`), mengaktifkan `WP_DEBUG = true` selama pengembangan, dan mengonfigurasi Laragon virtual host (`wp-web.test`).
2. **Debugging PHP & Integrasi Template:**
   - Memperbaiki error *undefined function* pada `front-page.php` dengan melengkapi `require_once` modul `inc/` di `functions.php`.
   - Menemukan dan memperbaiki bug 404 pada `/pendaftaran/` akibat posisi kurung tutup fungsi (`}`) di `inc/post-types.php` yang membuat hook `add_action('init', ...)` tidak tereksekusi.
3. **Perbaikan UX & Responsif Berdasarkan Pengujian Langsung:**
   - Memindahkan posisi notifikasi Toast dari kanan bawah ke kanan atas dan menambahkan penyesuaian offset `body.admin-bar` (`top: 128px`) setelah menemukan toast menumpuk tombol *Hubungi Kami* saat login WP Admin.
   - Memperbaiki typo dari mockup (`"Lengkapi date"` → `"Lengkapi data"`) serta melengkapi halaman *Tentang Kami*, *Artikel*, dan *Aktivitas* agar seluruh link navigasi aktif (0 *dead link*).
   - Memperbaiki kendala animasi *scroll-reveal* yang sempat tidak terlihat saat muat awal dengan menerapkan teknik *double `requestAnimationFrame`* sebelum `IntersectionObserver.observe()`.
4. **Audit Keamanan & SEO Pasca-Implementasi:**
   - Menutup potensi celah **DOM XSS** pada ringkasan multi-step dan komponen Toast di `assets/js/main.js` dengan mengganti `innerHTML` menjadi manipulasi DOM berbasis `textContent`.
   - Menambahkan `noindex, follow` pada halaman form transaksional `/pendaftaran/`, spasi semantik pada `<h1>Pendaftaran <br>Pelatihan</h1>`, pembatasan tanggal minimum input (`min`), JSON-LD Schema (`Organization` & `Course`), dan HTTP security headers, lalu memverifikasi seluruh 6 URL menghasilkan status `200 OK` bebas PHP warning.

---

**Author:** Muhammad Heriyanto  
**Repository:** https://github.com/Heri2803/arena-wisata-theme