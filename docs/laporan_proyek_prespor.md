# LAPORAN PROYEK PEMBUATAN APLIKASI WEB
## SISTEM INFORMASI PRESTASI DAN PORTOFOLIO SISWA (PRESPOR)

Diajukan sebagai salah satu syarat penilaian proyek mata pelajaran Pemrograman Web dan Basis Data

*(Sisipkan Logo SMKN 1 Kota Bengkulu di sini)*

**Disusun oleh:**

| No | Nama Siswa | NISN | Peran |
| :-: | :--- | :--- | :--- |
| 1 | `[Isi Nama Anggota 1]` | `[Isi NISN]` | Analis Sistem & Database Developer |
| 2 | `[Isi Nama Anggota 2]` | `[Isi NISN]` | Backend Developer |
| 3 | `[Isi Nama Anggota 3]` | `[Isi NISN]` | Frontend Developer, Integrasi & QA |

**KOMPETENSI KEAHLIAN PENGEMBANGAN PERANGKAT LUNAK DAN GIM (PPLG)**  
**SMK NEGERI 1 KOTA BENGKULU**  
**BENGKULU**  
**2026**

---

## LEMBAR PENGESAHAN

**LAPORAN PROYEK PEMBUATAN APLIKASI WEB**  
**SISTEM INFORMASI PRESTASI DAN PORTOFOLIO SISWA (PRESPOR)**

Disusun oleh: Kelompok `[Isi Nomor Kelompok]` — Kelas `XI PPLG`  
Telah diperiksa dan disahkan pada tanggal: `2 Desember 2026`

| Guru Pembimbing / Pengampu | Guru Penguji |
| :---: | :---: |
| | |
| `( ________________________ )` | `( ________________________ )` |
| NIP. `[Isi NIP]` | NIP. `[Isi NIP]` |

**Mengetahui,**  
**Ketua Program Keahlian PPLG**

`( ________________________ )`  
NIP. `[Isi NIP]`

---

## KATA PENGANTAR

*Assalamu'alaikum Wr. Wb.*

Puji syukur ke hadirat Allah SWT yang Maha Pengasih lagi Maha Penyayang, karena berkat rahmat dan hidayah-Nya penulis dapat menyelesaikan dan menyajikan Laporan Proyek Pembuatan Aplikasi Web yang berjudul **"SISTEM INFORMASI PRESTASI DAN PORTOFOLIO SISWA (PRESPOR)"** sebagai salah satu syarat penilaian praktik di SMK Negeri 1 Kota Bengkulu. Tidak lupa penulis mengucapkan terima kasih kepada guru pembimbing serta berbagai pihak yang telah memberikan bimbingan, dorongan, dan motivasi selama pengerjaan proyek ini.

Penulis menyadari bahwa dalam penyusunan laporan proyek ini masih terdapat kekurangan dan jauh dari kesempurnaan. Oleh karena itu, penulis mengharapkan kritik serta saran yang membangun guna menyempurnakan laporan maupun aplikasi yang telah dibuat.

Penulis juga memohon maaf apabila dalam penulisan laporan ini terdapat kesalahan pengetikan maupun kekeliruan yang kurang berkenan. Semoga laporan ini dapat bermanfaat bagi pembaca dan pengembangan sistem informasi di lingkungan sekolah.

*Wassalamu'alaikum Wr. Wb.*

Bengkulu, 2 Desember 2026  
**Penulis,**  
Kelompok `[Isi Nomor Kelompok]` — XI PPLG

---

## DAFTAR ISI

- COVER
- LEMBAR PENGESAHAN
- KATA PENGANTAR
- DAFTAR ISI
- DAFTAR GAMBAR
- DAFTAR TABEL
- **BAB I PENDAHULUAN**
  - 1.1 Latar Belakang
  - 1.2 Rumusan Masalah
  - 1.3 Batasan Masalah
  - 1.4 Tujuan Proyek
  - 1.5 Manfaat Proyek
- **BAB II GAMBARAN UMUM SEKOLAH DAN RUANG LINGKUP PROYEK**
  - 2.1 Gambaran Umum Instansi
  - 2.2 Ruang Lingkup Proyek
- **BAB III LAPORAN KEGIATAN**
  - 3.1 Hasil
    - 3.1.1 Analisis Kebutuhan Sistem
    - 3.1.2 Perancangan ERD dan Relasi Basis Data
    - 3.1.3 Perancangan Tabel Basis Data
  - 3.2 Pembahasan
    - 3.2.1 Halaman Utama dan Halaman Publik
    - 3.2.2 Halaman Dashboard Siswa
    - 3.2.3 Halaman Dashboard Admin
    - 3.2.4 Pengujian Aplikasi (Black-Box Testing)
- **BAB IV PENUTUP**
  - 4.1 Kesimpulan
  - 4.2 Rekomendasi
- **DAFTAR PUSTAKA**
- **LAMPIRAN**

---

## DAFTAR GAMBAR

- Gambar 3.1 Entity Relationship Diagram (ERD) Database `prespor`
- Gambar 3.2 Halaman Utama / Beranda (`index.php`)
- Gambar 3.3 Halaman Direktori Prestasi (`prestasi.php`)
- Gambar 3.4 Halaman Galeri Portofolio (`portofolio.php`)
- Gambar 3.5 Halaman Profil Publik Siswa (`profil.php`)
- Gambar 3.6 Halaman Login (`auth/login.php`) dan Registrasi (`auth/register.php`)
- Gambar 3.7 Halaman Dashboard Siswa (`siswa/dashboard.php`)
- Gambar 3.8 Halaman Dashboard Admin dan Kurasi (`admin/dashboard.php`)
- Gambar 4.1 Source Code Koneksi Database (`config/database.php`)
- Gambar 4.2 Source Code Proses Login (`proses/proses_login.php`)
- Gambar 4.3 Source Code Query `LEFT JOIN` Prestasi (`prestasi.php`)
- Gambar 4.4 Source Code Validasi Admin (`admin/proses_validasi.php`)

---

## DAFTAR TABEL

- Tabel 3.1 Tabel Users (`users`)
- Tabel 3.2 Tabel Prestasi (`prestasi`)
- Tabel 3.3 Tabel Portofolio (`portofolio`)
- Tabel 3.4 Hasil Pengujian Aplikasi (*Black-Box Testing*)

---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang
Menurut Murdick, R. G. (1991), sistem adalah seperangkat elemen yang membentuk kumpulan prosedur atau bagan pengolahan untuk mencapai tujuan tertentu dengan mengoperasikan data guna menghasilkan informasi. Informasi menurut McLeod dalam Yakub (2012) adalah data yang telah diolah menjadi bentuk yang lebih berguna dan berarti bagi penerimanya. Sistem yang mengolah data menjadi informasi yang mendukung operasional dan pengambilan keputusan disebut Sistem Informasi.

Di lingkungan sekolah, pencatatan prestasi akademik maupun non-akademik serta kumpulan portofolio karya siswa sering kali masih dilakukan secara manual atau tersebar di berbagai berkas terpisah. Hal ini menyulitkan pihak sekolah untuk memverifikasi keaslian bukti prestasi, memantau perkembangan karya siswa, serta mempublikasikan capaian siswa secara terstruktur.

Atas dasar permasalahan tersebut, penulis merancang dan membangun aplikasi web **Sistem Informasi Prestasi dan Portofolio Siswa (PresPor)** berbasis **PHP** dan basis data **MySQL**. Aplikasi ini dirancang agar pengelolaan data prestasi dan portofolio siswa lebih teratur, aman, tervalidasi oleh administrator, dan mudah diakses secara terbuka melalui direktori publik.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang yang telah diuraikan di atas, maka dapat dirumuskan permasalahan sebagai berikut:

Bagaimana merancang dan membangun aplikasi web **Sistem Informasi Prestasi dan Portofolio Siswa (PresPor)** menggunakan bahasa pemrograman **PHP** dan basis data **MySQL** yang mendukung fitur CRUD, relasi antartabel, serta proses kurasi/validasi data?

### 1.3 Batasan Masalah
Agar penyusunan proyek tidak keluar dari pokok permasalahan yang dirumuskan, maka ruang lingkup pembahasan dibatasi pada:
1. Aplikasi PresPor dibangun menggunakan bahasa pemrograman PHP (PDO) dan basis data MySQL.
2. Aplikasi dijalankan pada lingkungan server lokal (`localhost`) menggunakan XAMPP.
3. Sistem memiliki tiga kategori pengguna: **Administrator (`admin`)**, **Siswa (`user`)**, dan **Pengunjung Publik (tanpa login)**.
4. Pengunjung publik hanya dapat melihat, mencari, dan memfilter data prestasi serta portofolio yang telah berstatus `diterima`.
5. Siswa dapat melakukan registrasi, login, mengubah profil, serta menambah, mengubah, dan menghapus pengajuan prestasi dan portofolio miliknya sendiri.
6. Administrator memiliki wewenang mengelola data siswa, memvalidasi (menyetujui/menolak/mereset) pengajuan prestasi dan portofolio, serta menambahkan data atas nama siswa.

### 1.4 Tujuan Proyek
Berdasarkan latar belakang dan rumusan masalah tersebut, tujuan dilaksanakannya proyek ini adalah merancang, membangun, dan menguji **Sistem Informasi Prestasi dan Portofolio Siswa (PresPor)** di lingkungan SMK Negeri 1 Kota Bengkulu berbasis web PHP dan MySQL.

### 1.5 Manfaat Proyek
Diharapkan dari pelaksanaan proyek ini dapat membawa manfaat sebagai berikut:
1. Memberikan kemudahan bagi pihak sekolah dan administrator dalam mendata, memeriksa bukti, dan memvalidasi prestasi serta karya portofolio siswa secara terpusat.
2. Memberikan wadah digital bagi siswa untuk mendokumentasikan sertifikat prestasi dan portofolio proyek sebagai rekam jejak kompetensi.
3. Menyediakan direktori publik yang rapi dan informatif untuk menampilkan capaian siswa terverifikasi.

---

## BAB II — GAMBARAN UMUM SEKOLAH DAN RUANG LINGKUP PROYEK

### 2.1 Gambaran Umum Instansi
**SMK Negeri 1 Kota Bengkulu** merupakan Sekolah Menengah Kejuruan negeri berakreditasi A (*Unggul & Terpercaya*) yang berlokasi di Kota Bengkulu, Provinsi Bengkulu. Salah satu program keahlian yang diselenggarakan adalah **Pengembangan Perangkat Lunak dan Gim (PPLG)** yang membekali peserta didik dengan kompetensi pemrograman web, perancangan basis data relasional, serta rekayasa perangkat lunak.

### 2.2 Ruang Lingkup Proyek
Pengelolaan data prestasi dan portofolio siswa sebelumnya belum terintegrasi dalam satu portal digital yang memiliki alur verifikasi. Data sertifikat dan hasil proyek siswa rentan tercecer apabila hanya disimpan secara manual di masing-masing perangkat. Oleh karena itu, ruang lingkup proyek PresPor mencakup pembangunan sistem informasi berbasis web yang menangani autentikasi pengguna, pengajuan prestasi dan portofolio oleh siswa, proses kurasi oleh admin, hingga publikasi direktori resmi secara otomatis.

---

## BAB III — LAPORAN KEGIATAN

### 3.1 Hasil
Sistem Informasi Prestasi dan Portofolio Siswa (**PresPor**) memiliki tiga jenis hak akses pengguna: **Pengunjung Publik**, **Siswa (`user`)**, dan **Administrator (`admin`)**. Dari hasil analisis kebutuhan, dibentuk rancangan Entity Relationship Diagram (ERD), struktur tabel basis data, dan implementasi antarmuka aplikasi.

#### 3.1.1 Analisis Kebutuhan Sistem

##### 3.1.1.1 Kebutuhan Fungsional
1. Sistem mampu membedakan hak akses pengguna antara `admin`, `user` (siswa), dan pengunjung publik.
2. Kebutuhan fungsional **Administrator (`admin`)**:
   - Melihat, menambah, mengubah, dan menghapus data akun siswa.
   - Melihat detail dan memeriksa berkas bukti prestasi serta portofolio siswa.
   - Melakukan validasi/kurasi status (`pending`, `diterima`, `ditolak`) pada data prestasi dan portofolio.
   - Menambahkan prestasi atau portofolio atas nama siswa dari dashboard admin.
3. Kebutuhan fungsional **Siswa (`user`)**:
   - Melakukan registrasi akun baru dengan NISN, nama, kelas, alamat, Gmail, dan kata sandi.
   - Login menggunakan NISN atau Gmail serta mengelola profil dan foto pribadi.
   - Menambah, melihat, mengubah, dan menghapus data prestasi miliknya beserta unggahan bukti dokumen/gambar.
   - Menambah, melihat, mengubah, dan menghapus data portofolio miliknya dengan 3 mode bukti (gambar, tautan URL, atau teks ringkasan).
4. Kebutuhan fungsional **Pengunjung Publik**:
   - Melihat beranda, direktori prestasi terverifikasi, galeri portofolio terverifikasi, dan halaman profil publik siswa.
   - Melakukan pencarian kata kunci serta filter tahun prestasi dan tipe bukti portofolio.

##### 3.1.1.2 Kebutuhan Non Fungsional
1. Sistem berjalan menggunakan web server Apache dan basis data MySQL/MariaDB pada XAMPP.
2. Sistem dibangun menggunakan bahasa pemrograman PHP 8.2 dengan PDO, HTML5, Tailwind CSS, dan JavaScript.
3. Sistem dapat diakses melalui peramban web modern (*Chrome, Edge, Firefox*) pada lingkungan `localhost`.
4. Keamanan input menerapkan PDO *Prepared Statements*, `password_hash()` / `password_verify()`, `htmlspecialchars()`, dan validasi tipe MIME berkas unggahan (maksimal 5 MB).

#### 3.1.2 Perancangan ERD dan Relasi Basis Data
Basis data `prespor` terdiri dari **3 tabel utama** dengan pola relasi **One-to-Many (1:N)**:
- **`users` (1) → `prestasi` (N):** Satu siswa dapat memiliki banyak data prestasi. Dihubungkan oleh Foreign Key `prestasi.id_user` ke `users.id_user` (`fk_prestasi_users`) dengan aturan `ON DELETE CASCADE ON UPDATE CASCADE`.
- **`users` (1) → `portofolio` (N):** Satu siswa dapat memiliki banyak karya portofolio. Dihubungkan oleh Foreign Key `portofolio.id_user` ke `users.id_user` (`fk_portofolio_users`) dengan aturan `ON DELETE CASCADE ON UPDATE CASCADE`.

*(Tempelkan Gambar 3.1 — Diagram ERD / Screenshot Designer phpMyAdmin di sini)*

#### 3.1.3 Perancangan Tabel Basis Data
Basis data `prespor` menggunakan engine `InnoDB` dengan charset `utf8mb4_general_ci`. Berikut adalah struktur masing-masing tabel:

**Tabel 3.1 Tabel Users (`users`)**

| No | Nama Field | Tipe Data | Keterangan |
| :-: | :--- | :--- | :--- |
| 1 | `id_user` | `int(11)` | Primary Key, `AUTO_INCREMENT` |
| 2 | `nisn` | `varchar(10)` | Unique Key, `NOT NULL` (menyimpan NISN agar angka `0` di depan utuh) |
| 3 | `nama` | `varchar(50)` | `NOT NULL` |
| 4 | `kelas` | `varchar(25)` | `NOT NULL` |
| 5 | `alamat` | `varchar(100)` | `NOT NULL` |
| 6 | `gmail` | `varchar(100)` | Unique Key, `NOT NULL` |
| 7 | `pas_foto` | `mediumblob` | Menyimpan path file foto profil (`uploads/foto_profil/...`) |
| 8 | `password` | `varchar(255)` | `NOT NULL` (terenkripsi `password_hash`) |
| 9 | `roles` | `enum('admin','user')` | Default `'user'` |

**Tabel 3.2 Tabel Prestasi (`prestasi`)**

| No | Nama Field | Tipe Data | Keterangan |
| :-: | :--- | :--- | :--- |
| 1 | `id_prestasi` | `int(11)` | Primary Key, `AUTO_INCREMENT` |
| 2 | `id_user` | `int(11)` | Foreign Key → `users(id_user)` (`ON DELETE/UPDATE CASCADE`) |
| 3 | `nisn` | `varchar(10)` | Snapshot NISN saat pengajuan |
| 4 | `nama` | `varchar(50)` | Snapshot nama siswa saat pengajuan |
| 5 | `kelas` | `varchar(25)` | Snapshot kelas siswa saat pengajuan |
| 6 | `pas_foto` | `mediumblob` | Snapshot foto profil |
| 7 | `prestasi` | `varchar(200)` | Judul / nama prestasi (`NOT NULL`) |
| 8 | `bukti_prestasi` | `varchar(255)` | Path file sertifikat/bukti di `uploads/bukti_prestasi/` |
| 9 | `tanggal` | `date` | Tanggal pelaksanaan prestasi (`NOT NULL`) |
| 10 | `status` | `enum('pending','diterima','ditolak')` | Default `'pending'` |

**Tabel 3.3 Tabel Portofolio (`portofolio`)**

| No | Nama Field | Tipe Data | Keterangan |
| :-: | :--- | :--- | :--- |
| 1 | `id_portofolio` | `int(11)` | Primary Key, `AUTO_INCREMENT` |
| 2 | `id_user` | `int(11)` | Foreign Key → `users(id_user)` (`ON DELETE/UPDATE CASCADE`) |
| 3 | `nisn` | `varchar(10)` | Snapshot NISN saat pengajuan |
| 4 | `nama` | `varchar(50)` | Snapshot nama siswa saat pengajuan |
| 5 | `kelas` | `varchar(25)` | Snapshot kelas siswa saat pengajuan |
| 6 | `pas_foto` | `mediumblob` | Snapshot foto profil |
| 7 | `portofolio` | `text` | Judul karya / proyek (`NOT NULL`) |
| 8 | `bukti_portofolio` | `text` | Path gambar, tautan URL, atau teks ringkasan bukti |
| 9 | `status` | `enum('pending','diterima','ditolak')` | Default `'pending'` |
| 10 | `deskripsi` | `text` | Penjelasan detail karya |

---

### 3.2 Pembahasan

#### 3.2.1 Halaman Utama dan Halaman Publik
Halaman publik terdiri dari `index.php` (beranda), `prestasi.php` (direktori prestasi terverifikasi), `portofolio.php` (galeri portofolio), dan `profil.php` (profil publik siswa). Data ditampilkan dengan menggabungkan tabel `prestasi`/`portofolio` dan `users` menggunakan `LEFT JOIN` dengan filter `WHERE status = 'diterima'`. Halaman ini juga menyediakan tautan menuju `auth/login.php` dan `auth/register.php`.

*(Tempelkan Gambar 3.2 sampai Gambar 3.6 — Screenshot Halaman Publik, Login & Register di sini)*

#### 3.2.2 Halaman Dashboard Siswa
Setelah login sebagai siswa (`roles = 'user'`), pengguna diarahkan ke `siswa/dashboard.php`. Siswa dapat mengajukan prestasi baru (`proses/proses_prestasi.php`), mengajukan portofolio baru (`proses/proses_portofolio.php`), mengedit data (`proses_edit_prestasi.php` / `proses_edit_portofolio.php`), menghapus data miliknya (`proses_hapus_prestasi.php` / `proses_hapus_portofolio.php`), serta memperbarui profil (`proses/proses_profil.php`). Setiap pengajuan baru atau perubahan otomatis berstatus `pending` untuk dikurasi admin.

*(Tempelkan Gambar 3.7 — Screenshot Halaman Dashboard Siswa di sini)*

#### 3.2.3 Halaman Dashboard Admin
Halaman `admin/dashboard.php` hanya dapat diakses oleh pengguna dengan `roles = 'admin'`. Seluruh transaksi kurasi dan manajemen siswa diproses melalui `admin/proses_validasi.php`. Admin dapat menyetujui (`diterima`), menolak (`ditolak`), atau mereset (`pending`) pengajuan prestasi dan portofolio secara langsung, mengelola data master siswa, serta menambahkan prestasi/portofolio untuk siswa tertentu.

*(Tempelkan Gambar 3.8 — Screenshot Halaman Dashboard Admin dan Kurasi di sini)*

#### 3.2.4 Pengujian Aplikasi (*Black-Box Testing*)

**Tabel 3.4 Hasil Pengujian Aplikasi PresPor**

| No | Fitur yang Diuji | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :-: | :--- | :--- | :--- | :-: |
| 1 | Koneksi Database | Membuka `config/test_koneksi.php` | Terhubung ke database `prespor` tanpa error | Berhasil |
| 2 | Registrasi Siswa | Daftar menggunakan NISN berawalan angka `0` (10 digit) | Data tersimpan, angka `0` di depan utuh, muncul popup sukses | Berhasil |
| 3 | Login Multi-Peran | Login dengan akun Admin dan akun Siswa | Admin masuk `admin/dashboard.php`, Siswa masuk `siswa/dashboard.php` | Berhasil |
| 4 | Tambah Prestasi | Siswa mengisi form dan mengunggah bukti gambar/PDF | Tersimpan di tabel `prestasi` dengan status `pending` | Berhasil |
| 5 | Tambah Portofolio | Siswa menambah karya dengan bukti gambar, URL, dan teks | Tersimpan sesuai mode bukti dengan status `pending` | Berhasil |
| 6 | Edit & Hapus Data | Siswa mengedit dan menghapus prestasi/portofolio miliknya | Data terbarui/terhapus di database dan file di `uploads/` ikut terhapus | Berhasil |
| 7 | Validasi Admin | Admin klik Setujui / Tolak / Reset pada kurasi | Status berubah di DB; data `diterima` langsung tampil di publik | Berhasil |
| 8 | Pencarian & Filter | Mencari nama siswa dan filter tahun / tipe bukti | Daftar tersaring akurat tanpa error | Berhasil |
| 9 | Validasi Input | Mengirim form kosong atau format file salah | Muncul popup notifikasi error yang ramah pengguna | Berhasil |

---

## BAB IV — PENUTUP

### 4.1 Kesimpulan
Dari hasil perancangan, implementasi, dan pengujian pada bab sebelumnya, dapat disimpulkan bahwa **Sistem Informasi Prestasi dan Portofolio Siswa (PresPor)** berhasil dibangun menggunakan bahasa pemrograman PHP (PDO) dan basis data MySQL. Fitur relasi antartabel (`users`, `prestasi`, `portofolio`), operasi CRUD, query `LEFT JOIN`, transaksi kurasi admin, validasi input, dan tampilan antarmuka telah berjalan dengan baik sesuai tujuan proyek.

### 4.2 Rekomendasi
Rekomendasi untuk pengembangan sistem ini selanjutnya adalah:
1. Mengembangkan aplikasi agar dapat di-hosting secara daring (*online*) sehingga dapat diakses kapan saja oleh siswa dan guru.
2. Menambahkan fitur notifikasi alasan penolakan apabila pengajuan prestasi atau portofolio siswa ditolak oleh admin.
3. Menambahkan fitur ekspor rekapitulasi data prestasi dan portofolio siswa ke format PDF atau Excel.

---

## DAFTAR PUSTAKA

- Murdick, R. G. (1991). *Sistem Informasi untuk Manajemen Modern*. Jakarta: Erlangga.
- PHP Group. (2026). *PHP Data Objects (PDO) Manual*. Diakses dari https://www.php.net/manual/en/book.pdo.php
- MySQL Documentation. (2026). *MySQL Reference Manual — Foreign Key Constraints & JOIN Clause*. Diakses dari https://dev.mysql.com/doc/
- Yakub. (2012). *Pengantar Sistem Informasi*. Yogyakarta: Graha Ilmu.

---

## LAMPIRAN

### A. Lampiran Hak Akses
Berikut adalah akun uji untuk mengakses aplikasi PresPor pada lingkungan lokal (`http://localhost/prespor`):

- **Hak Akses Administrator (`admin`):**
  - Email / NISN: `admin@gamil.com` (atau `1234567890`)
  - Password: `admin123`
- **Hak Akses Siswa (`user`):**
  - Dapat langsung mendaftar akun baru melalui halaman `auth/register.php` atau menggunakan akun siswa yang terdaftar di tabel `users`.

### B. Lampiran Source Code dan Query SQL Utama

**1. Koneksi Database (`config/database.php`)**
```php
<?php
$host = "localhost";
$dbname = "prespor";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
```

**2. Query `LEFT JOIN` Menampilkan Prestasi Terverifikasi (`prestasi.php`)**
```sql
SELECT p.*,
       COALESCE(u.nisn, p.nisn) AS nisn,
       COALESCE(u.nama, p.nama) AS nama,
       COALESCE(u.kelas, p.kelas) AS kelas,
       COALESCE(u.pas_foto, p.pas_foto, '') AS pas_foto
FROM prestasi p
LEFT JOIN users u ON p.id_user = u.id_user
WHERE p.status IN ('diterima', 'valid', 'validated')
ORDER BY p.id_prestasi DESC;
```

**3. Query `INSERT`, `UPDATE`, dan `DELETE` dengan Prepared Statements**
```sql
-- Tambah Prestasi (proses/proses_prestasi.php)
INSERT INTO prestasi (id_user, nisn, nama, kelas, pas_foto, prestasi, bukti_prestasi, tanggal, status)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending');

-- Validasi Admin (admin/proses_validasi.php)
UPDATE prestasi SET status = ? WHERE id_prestasi = ?;

-- Hapus Prestasi Milik Sendiri (proses/proses_hapus_prestasi.php)
DELETE FROM prestasi WHERE id_prestasi = ? AND id_user = ?;
```

### C. Tautan Repository GitHub

Seluruh kode sumber aplikasi, dokumentasi, dan file database (`database/prespor.sql`) dapat diakses melalui tautan berikut:

https://github.com/pikri-beep/prestasi-porto
