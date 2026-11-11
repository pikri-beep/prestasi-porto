# Checklist Pengujian Singkat (QA) PresPor

Panduan uji cepat untuk memastikan integrasi backend, UI modern, dan perapian struktur berjalan tanpa regresi.

---

## 1. Akses Publik & Smart Redirect (`.htaccess`)
- [x] **Halaman Utama & Direktori:** Buka `index.php`, `prestasi.php`, `portofolio.php`, dan `profil.php?id=...`. Pastikan tidak ada error PHP dan tampilan UI rapi.
- [ ] **Filter & Modal Direktori:** Uji filter tipe bukti di `portofolio.php` (Gambar / Link / Teks) dan klik tombol detail pada kartu/tabel.
- [x] **Redirect URL Alias Rekan:** Coba akses URL lama:
  - `profil_siswa.php?id=3` &rarr; otomatis teralih ke `profil.php?id=3`.
  - `detail_prestasi.php?id=1` &rarr; otomatis teralih ke `prestasi.php?id=1`.
  - `detail_portofolio.php?id=2` &rarr; otomatis teralih ke `portofolio.php?id=2`.

---

## 2. Autentikasi (`auth/`)
- [x] **Register (`auth/register.php`):** Daftar dengan NISN diawali angka `0` (10 digit). Pastikan angka `0` di depan tetap tersimpan utuh dan pesan sukses/gagal muncul lewat popup tactile (bukan teks polos).
- [x] **Login & Logout (`auth/login.php`):** Uji login dengan akun **Siswa** dan **Admin**, lalu cek fungsi logout.

---

## 3. Alur Siswa (`siswa/dashboard.php`)
- [x] **Tambah Portofolio 3 Moda:** Ajukan karya baru di `proses/proses_portofolio.php` dengan 3 tipe berbeda: unggah gambar/PDF, tautan URL, dan teks ringkasan.
- [x] **Edit & Retensi Bukti:** Edit karya di `siswa/edit_portofolio.php` tanpa mengunggah file baru; pastikan bukti lama tidak hilang dan status kembali ke `pending`.
- [x] **Hapus Portofolio & Prestasi:** Uji tombol **Hapus** di kartu portofolio (`proses/proses_hapus_portofolio.php`) dan tabel prestasi (`proses/proses_hapus_prestasi.php`). Pastikan muncul konfirmasi, popup sukses, dan file di `uploads/` ikut terhapus.
- [x] **Modal Bukti Universal:** Klik tombol lihat gambar/bukti di dashboard atau profil siswa; pastikan terbuka di dalam modal popup (tidak pindah tab halaman gambar mentah).
- [x] **Redirect URL Lama Siswa:** Coba buka `siswa/tambah_portofolio.php`, `siswa/tambah_prestasi.php`, `siswa/portofolio.php`, `siswa/prestasi.php`, dan `siswa/profil.php`; pastikan langsung mengarah ke tab & modal yang sesuai.

---

## 4. Alur Kurasi Admin (`admin/dashboard.php`)
- [x] **Validasi Instan (AJAX):** Uji tombol **Setujui**, **Tolak**, dan **Reset** pada baris tabel Tab Kurasi Prestasi dan Tab Kurasi Portofolio. Pastikan status berubah dan item tervalidasi langsung tampil di direktori publik.
- [x] **Lembar Periksa Detail:** Klik **Periksa** untuk membuka `admin/validasi_prestasi.php` dan `admin/validasi_portofolio.php`, lalu uji tombol keputusan dari halaman tersebut.
- [x] **Master Data Siswa:** Buka Tab Data Siswa, klik detail menuju `admin/detail_siswa.php`, dan uji tambah/edit siswa.
- [x] **Redirect URL Lama Admin:** Coba buka `admin/kelola_prestasi.php`, `admin/kelola_portofolio.php`, dan `admin/data_siswa.php`; pastikan langsung masuk ke tab masing-masing di `admin/dashboard.php`.

---

## 5. Database & API Endpoint
- [x] **Tes Koneksi:** Buka `config/test_koneksi.php` dan pastikan tampil pesan berhasil terhubung.
- [x] **JSON API:** Buka `api/get_data.php` dan pastikan mengembalikan respon JSON valid dengan `"success": true`.
- [x] **Nol Layar `die()`:** Coba input form kosong atau format berkas salah pada form siswa; pastikan muncul dialog popup `tampilkanPopup()` yang ramah pengguna, bukan layar putih `die()`.
