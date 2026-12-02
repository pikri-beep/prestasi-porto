# PresPor - Website Prestasi & Portofolio Siswa

Halo Pak/Bu, ini adalah project aplikasi web **PresPor (Prestasi dan Portofolio Siswa)** yang dibuat oleh kelompok kami dari kelas **XI PPLG - SMKN 1 Kota Bengkulu** menggunakan **PHP (PDO)** dan **MySQL**.

Aplikasi ini dipakai untuk mendata prestasi dan karya portofolio siswa. Siswa bisa daftar akun, lalu mengunggah prestasi atau portofolio, kemudian Admin bisa memeriksa dan menyetujui (validasi) supaya tampil di halaman publik.

## Anggota Kelompok

| No | Nama Siswa | Peran |
| :-: | :--- | :--- |
| 1 | Bayu Havilah Dias | Analis Sistem & Database Developer |
| 2 | Muhammad Rafa Fadhillah | Backend Developer & Leader of Team |
| 3 | Ahmad Fikry Al Khair | Frontend Developer, Integrasi & QA |

---

## Cara Menjalankan Project di XAMPP

Ikuti langkah-langkah berikut untuk menjalankan aplikasinya di komputer lokal:

1. **Download / Clone Project**
   - Download ZIP dari GitHub ini lalu ekstrak, **atau** clone lewat Git.
   - **Penting:** Pastikan nama foldernya adalah **`prespor`** dan simpan di dalam folder `htdocs` XAMPP, misalnya:
     - `C:\xampp\htdocs\prespor` (atau `D:\xampp\htdocs\prespor`)
   - *(Nama folder perlu `prespor` supaya pengaturan redirect di file `.htaccess` berjalan normal).*

2. **Nyalakan XAMPP**
   - Buka **XAMPP Control Panel**.
   - Klik **Start** pada **Apache** dan **MySQL** sampai keduanya berwarna hijau.

3. **Import Database**
   - Buka browser lalu masuk ke `http://localhost/phpmyadmin`.
   - Klik **New / Baru**, buat database dengan nama **`prespor`**, lalu klik **Create / Buat**.
   - Pilih database `prespor` yang baru dibuat, lalu buka tab **Import**.
   - Pilih file database di dalam project ini: **`database/prespor.sql`**.
   - Scroll ke bawah lalu klik **Import / Go** sampai muncul pesan berhasil.
   - *(Di dalamnya sudah ada 3 tabel: `users`, `prestasi`, dan `portofolio` beserta data contohnya).*

4. **Buka Aplikasinya di Browser**
   - Akses: `http://localhost/prespor/`
   - Kalau mau cek koneksi database dulu, bisa buka: `http://localhost/prespor/config/test_koneksi.php`

---

## Akun untuk Mencoba Aplikasi

- **Login sebagai Admin:**
  - Email / NISN: `admin@gamil.com` (atau `1234567890`)
  - Password: `admin123`

- **Login sebagai Siswa:**
  - Bisa langsung membuat akun baru lewat menu **Daftar** (`http://localhost/prespor/auth/register.php`), isi NISN 10 digit (angka `0` di depan tetap aman tersimpan), lalu login pakai NISN atau Gmail yang didaftarkan.

---

## Fitur Utama yang Bisa Dicoba

1. **Halaman Publik (tanpa login):**
   - Melihat beranda (`index.php`), direktori prestasi yang sudah disetujui (`prestasi.php`), galeri portofolio (`portofolio.php`), dan profil siswa (`profil.php`).
   - Mencari nama siswa/prestasi dan memfilter data.
2. **Halaman Siswa (`siswa/dashboard.php`):**
   - Tambah, edit, dan hapus data prestasi (upload bukti gambar/PDF).
   - Tambah, edit, dan hapus portofolio (bisa pilih bukti berupa gambar, link URL, atau teks).
   - Edit profil dan foto profil.
   - Data yang baru diajukan otomatis berstatus **`pending`** menunggu pemeriksaan admin.
3. **Halaman Admin (`admin/dashboard.php`):**
   - Menyetujui (`diterima`), menolak (`ditolak`), atau mereset (`pending`) prestasi dan portofolio siswa. Data yang disetujui langsung muncul di halaman publik.
   - Melihat, menambah, mengedit, dan menghapus data siswa.
   - Menambahkan prestasi atau portofolio langsung untuk siswa tertentu.

---

## Pengaturan Koneksi Database (Jika Perlu Diubah)

Kalau di XAMPP Bapak/Ibu username atau password MySQL-nya berbeda, bisa disesuaikan di file `config/database.php`:
- Host: `localhost`
- Database: `prespor`
- Username: `root`
- Password: *(kosong)*

Terima kasih Pak/Bu!
