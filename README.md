# PresPor - Sistem Informasi Portofolio & Prestasi Siswa

> **Peran:** Frontend Developer & Quality Assurance (QA)  
> **Branch:** `frontend`  
> **Output:** Antarmuka Aplikasi (HTML & CSS) dan Laporan Pengujian (QA)

---

## 1. Ringkasan Proyek

PresPor (Prestasi & Portofolio Siswa) adalah platform direktori dan pengelolaan rekam jejak prestasi akademik, non-akademik, serta portofolio karya inovasi kejuruan siswa di sekolah.

Repositori pada branch **`frontend`** ini berisi antarmuka pengguna (UI) lengkap berbasis **HTML5**, **CSS3 (Funimated Tactile Design System)**, dan **JavaScript Client-Side Store**, yang telah disinkronkan 100% dengan skema basis data MySQL (`database/prespor.sql`).

---

## 2. Inventaris Halaman Antarmuka (HTML & CSS)

| No | Berkas Halaman | Peran Pengguna | Deskripsi Fitur & Komponen UI |
|---|---|---|---|
| 1 | `index.html` | Publik / Tamu | **Landing Page & Direktori Prestasi Publik**: Maskot Admin Piksel interaktif, Konsol Pencarian Cepat NISN, Spreadsheet Prestasi Excel, Modal Pratinjau Kartu Siswa. |
| 2 | `prestasi.html` | Publik & Siswa | **Pusat Direktori Prestasi**: Bilah Pencarian Hardware-Slot, Filter Expandable (Kelas, Jurusan, Bidang), Tabel Spreadsheet Excel Terverifikasi, Modal Pratinjau Piagam. |
| 3 | `portofolio.html` | Publik & Siswa | **Katalog Portofolio Siswa**: Filter Kategori Multi-Format (Link, Gambar, Teks), Grid Kartu Portofolio 3 Kolom, Modal Detail Artefak Karya. |
| 4 | `dashboard.html` | Siswa (`role: siswa`) | **Portal Siswa Mandiri**: Kontainer README 3-Tab (Portofolio Saya, Riwayat & Status Kurasi Prestasi, Formulir Pengajuan Prestasi & Portofolio Baru). |
| 5 | `admin.html` | Administrator / Kurator | **Panel Kurator Sekolah**: Metrik KPI Sekolah, Tabel Validasi Berkas Pending (Aksi 1-Klik: ACC / Tolak + Catatan), Master Data Siswa (CRUD), Formulir Publikasi Berita. |
| 6 | `login.html` | Siswa & Admin | **Portal Autentikasi Pengguna**: Tab Beralih Masuk (Login) & Registrasi Siswa Baru, Tombol Uji Coba Cepat QA (*1-Click Autofill* Akun Siswa & Admin). |

---

## 3. Desain & Aset Pendukung

* **CSS Utama:** `assets/css/custom.css` & `style.css` (Menerapkan sistem desain taktil, animasi interaktif maskot piksel meja kerja, tabel spreadsheet border tajam, badge status semantik).
* **JavaScript Engine:** `assets/js/app.js` (Simulasi state reaktif di browser, manipulasi DOM, validasi form, pencarian instan NISN, paginasi spreadsheet, dan pengalih role simulasi).
* **Pemisahan Backend & Database:** Pengelolaan server PHP Native, pemrosesan kueri, dan basis data MySQL dikerjakan secara independen oleh Backend Developer pada branch `backend`.

---

## 4. Dokumen Pengujian & Integrasi Backend

Dokumentasi lengkap untuk rubrik penilaian pengujian sistem dan kontrak integrasi dengan tim Backend Developer tersedia pada berkas:
👉 **[`DOKUMENTASI_QA_FRONTEND.md`](./DOKUMENTASI_QA_FRONTEND.md)**

Isi dokumen meliputi:
1. **16 Skenario Blackbox Testing (TC-01 s/d TC-16)** mencakup autentikasi, validasi data unik NISN, pencarian, paginasi, pengajuan berkas, dan kurasi admin.
2. **Matriks Pengujian CRUD & Relasi Antar Tabel** (`users`, `prestasi`, `portofolio`).
3. **Panduan Spesifikasi Integrasi Frontend-Backend (`$_POST` & `$_FILES`)** untuk setiap ID form, atribut `name`, method, dan target kolom database.
4. **Cheatsheet Penilaian Wawancara Guru Penguji** (Ringkasan ERD, PK, FK, CASCADE, dan kueri `INNER JOIN`).

