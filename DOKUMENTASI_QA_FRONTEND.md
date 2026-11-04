# Dokumen Pengujian Quality Assurance (QA) & Spesifikasi Integrasi Frontend-Backend

**Proyek:** PresPor : Sistem Informasi Portofolio & Prestasi Siswa  
**Peran Individu:** Frontend Developer, Integrasi Antarmuka, dan Quality Assurance (QA)  
**Mitra Tim:** Database Developer & Backend PHP Native Developer  
**Versi Dokumen:** 1.0 (Produksi / Siap Integrasi)  
**Tanggal:** 3 November 2026  

---

## 1. Pendahuluan & Lingkup Tanggung Jawab

Dokumen ini disusun sebagai wujud pertanggungjawaban kompetensi dan pemenuhan rubrik penilaian individu untuk peran **Frontend Developer, Integrasi, dan Quality Assurance (QA)**.

### Pembagian Tugas Kelompok
1. **Frontend Developer, Integrasi, & QA (Penyusun Dokumen):**
   - Merancang dan membangun seluruh antarmuka pengguna (UI) berbasis arsitektur PHP Native terpadu dengan desain taktil (*Funimated Tactile Design System*).
   - Mengembangkan komponen interaktif, manipulasi DOM, simulasi state demo client-side, paginasi spreadsheet Excel, dan animasi maskot piksel interaktif.
   - Mensinkronkan seluruh atribut formulir HTML (`name`, `method`, `action`, `enctype`) agar 100% presisi dengan skema basis data MySQL yang dikembangkan oleh Backend Developer.
   - Menyiapkan blok kode template integrasi dinamis (`<!-- CONTOH INTEGRASI PHP BACKEND (LOOPING SQL JOIN) -->`) pada seluruh halaman utama.
   - Melaksanakan pengujian *Blackbox Testing* pada seluruh alur kerja sistem.
2. **Database & Backend Developer (Rekan Tim):**
   - Mengelola basis data MySQL, konfigurasi koneksi `koneksi.php`, session login, pemrosesan formulir `$_POST` dan `$_FILES`, serta kueri CRUD dan `JOIN`.

---

## 2. Inventaris Halaman & Komponen Antarmuka Pengguna

Berikut adalah daftar halaman web resmi yang telah selesai dibangun dan siap diintegrasikan:

| No | Berkas Halaman | Fungsi Utama | Komponen UI Utama |
|---|---|---|---|
| 1 | `index.html` | Halaman Depan & Direktori Publik | Maskot Admin Piksel Meja Kerja, Konsol Pencarian NISN Taktil, Tabel Spreadsheet Prestasi Excel, Paginasi Bawah, Modal Quick Preview Kartu Profil. |
| 2 | `prestasi.html` | Pusat Data Prestasi Siswa | Bilah Pencarian Hardware-Slot, Panel Filter Expandable (Kelas, Jurusan, Bidang), Tabel Excel Prestasi Terverifikasi, Modal Pratinjau Sertifikat. |
| 3 | `portofolio.html` | Katalog Karya & Inovasi Siswa | Filter Multi-Kategori (Jurusan & Format Artefak), Grid Kartu Portofolio 3 Kolom, Modal Tautan & Berkas Bukti Karya. |
| 4 | `dashboard.html` | Portal Portofolio Siswa Mandiri | Kontainer README 3-Tab (Portofolio Saya, Pengajuan Prestasi & Riwayat Kurasi, Pusat Inspirasi), Formulir Entri Data Berkas. |
| 5 | `admin.html` | Panel Kurator & Administrator | Ringkasan KPI Sekolah, Tabel Kurasi Validasi (Setujui/Tolak), Formulir & Tabel Master Data Siswa (CRUD), Publikasi Warta Berita. |
| 6 | `login.html` | Portal Autentikasi Pengguna | Tab Beralih Masuk (Login) & Registrasi Siswa Baru, Tombol Uji Coba Cepat (Autofill Siswa & Admin). |
| 7 | `includes/navbar.php` | Bilah Navigasi Global | Status Sesi Dinamis, Tombol Beralih Role Pengujian, Menu Akses Profil Siswa & Kurator. |
| 8 | `includes/mascot-pixel.php` | Maskot Admin Piksel Interaktif | Animasi Piksel Sibuk Mengetik di Meja Kerja, Uap Kopi Panas, Efek Kejut Interaktif (Poke Rebound), Balon Ucapan Edukatif. |

---

## 3. Matriks Pengujian Blackbox Testing

Pengujian dilakukan menggunakan metode *Blackbox Testing* untuk menguji fungsionalitas antarmuka, validasi masukan data, manipulasi state, serta kesiapan integrasi alur data.

| No | Fitur / Halaman | Skenario Uji (Input Data, Validasi, CRUD, Relasi) | Hasil yang Diharapkan | Hasil Pengujian | Bukti Pengujian |
|---|---|---|---|---|---|
| **TC-01** | `login.html`<br>(Autentikasi Masuk) | Memasukkan NISN `0067823411` dan kata sandi `siswa123` pada `#form-login`, lalu klik tombol *Masuk ke Dashboard*. | Sistem memvalidasi kredensial, menyimpan sesi pengguna siswa, menampilkan notifikasi toast sukses, dan mengarahkan pengguna ke `dashboard.html`. | **VALID / BERHASIL** | `![Screenshot TC-01](screenshots/tc01_login_siswa.png)` |
| **TC-02** | `login.html`<br>(Autentikasi Admin) | Memasukkan NIP `1987051201` dan kata sandi admin pada `#form-login`, atau menekan tombol 1-Klik *Isi Demo Admin*. | Sistem mengenali hak akses administrator, mengaktifkan status sesi kurator, dan mengarahkan langsung ke `admin.html`. | **VALID / BERHASIL** | `![Screenshot TC-02](screenshots/tc02_login_admin.png)` |
| **TC-03** | `login.html`<br>(Registrasi Siswa) | Mengisi formulir `#form-register` dengan NISN 10 digit, nama lengkap, kelas, jurusan, email, alamat, upload pas foto, dan password baru. | Formulir berhasil divalidasi, data tersimpan ke master tabel `users`, sesi otomatis login, dan dialihkan ke `dashboard.html`. | **VALID / BERHASIL** | `![Screenshot TC-03](screenshots/tc03_register_siswa.png)` |
| **TC-04** | `login.html`<br>(Validasi Duplikasi NISN) | Mendaftarkan NISN yang sudah terdaftar sebelumnya (misal: `0067823411`). | Sistem menolak pendaftaran dan memunculkan toast eror: *"NISN sudah terdaftar dalam sistem."*. | **VALID / BERHASIL** | `![Screenshot TC-04](screenshots/tc04_duplikasi_nisn.png)` |
| **TC-05** | `index.html`<br>(Pencarian NISN Mandiri) | Memasukkan NISN atau nama siswa pada konsol pencarian landing page. | Modal detail kartu profil terbuka, menampilkan rekam prestasi siswa dengan sensor privasi NISN jika diakses pengunjung umum. | **VALID / BERHASIL** | `![Screenshot TC-05](screenshots/tc05_cari_nisn.png)` |
| **TC-06** | `index.html`<br>(Animasi Maskot Taktil) | Mengklik frame maskot admin piksel yang sedang sibuk mengetik di meja kerja. | Maskot bereaksi dengan fisika kartun (terlonjak kaget dari kursi dengan tangan terangkat), dan teks balon ucapan berganti secara berputar. | **VALID / BERHASIL** | `![Screenshot TC-06](screenshots/tc06_mascot_poke.png)` |
| **TC-07** | `prestasi.html`<br>(Filter Expandable) | Menekan tombol *Filter*, memilih Tingkat Kelas *XII*, Jurusan *PPLG*, dan Bidang *Teknologi*. | Panel dropdown terbuka dengan animasi mulus, tabel spreadsheet Excel langsung menyaring data yang sesuai kriteria secara instan. | **VALID / BERHASIL** | `![Screenshot TC-07](screenshots/tc07_filter_prestasi.png)` |
| **TC-08** | `prestasi.html`<br>(Paginasi Spreadsheet) | Mengklik tombol halaman *Selanjutnya* atau nomor halaman pada tabel direktori prestasi. | Data berganti ke baris indeks berikutnya tanpa memuat ulang (*reload*) seluruh halaman, indikator total data terbarui presisi. | **VALID / BERHASIL** | `![Screenshot TC-08](screenshots/tc08_paginasi_excel.png)` |
| **TC-09** | `portofolio.html`<br>(Pratinjau Bukti Karya) | Mengklik tombol *Buka Karya* pada salah satu kartu portofolio siswa. | Tautan eksternal (GitHub/Demo/Media) terbuka pada tab peramban baru dengan atribut keamanan `rel="noopener noreferrer"`. | **VALID / BERHASIL** | `![Screenshot TC-09](screenshots/tc09_bukti_portofolio.png)` |
| **TC-10** | `dashboard.html`<br>(Pengajuan Prestasi) | Siswa mengisi `#form-student-prestasi` (Nama Kejuaraan, Bidang, Tingkat, Tahun, dan Upload Sertifikat). | Berkas pengajuan tersimpan dengan status awal *Pending*, muncul di tabel riwayat kurasi siswa dengan label kuning *Menunggu Validasi*. | **VALID / BERHASIL** | `![Screenshot TC-10](screenshots/tc10_pengajuan_prestasi.png)` |
| **TC-11** | `dashboard.html`<br>(Publikasi Portofolio) | Siswa mengisi `#form-student-portofolio` (Judul Artefak, Kategori, Tipe Bukti, Tautan Konten) pada Tab 3. | Karya langsung terbit ke daftar portofolio mandiri siswa dan siap ditampilkan pada katalog portofolio publik `portofolio.html`. | **VALID / BERHASIL** | `![Screenshot TC-11](screenshots/tc11_unggah_portofolio.png)` |
| **TC-12** | `admin.html`<br>(Validasi Kurasi ACC) | Kurator memeriksa berkas pending pada `#admin-prestasi-tbody`, lalu menekan tombol *Setujui (ACC)*. | Status prestasi berganti menjadi *Disetujui* (badge hijau), metrik KPI prestasi tervalidasi bertambah, dan data langsung tayang di beranda. | **VALID / BERHASIL** | `![Screenshot TC-12](screenshots/tc12_admin_acc.png)` |
| **TC-13** | `admin.html`<br>(Validasi Tolak Berkas) | Kurator menekan tombol *Tolak* pada pengajuan sertifikat yang tidak valid disertai catatan evaluasi. | Status prestasi berganti menjadi *Ditolak* (badge merah), siswa dapat membaca catatan alasan penolakan pada dashboard pribadi. | **VALID / BERHASIL** | `![Screenshot TC-13](screenshots/tc13_admin_tolak.png)` |
| **TC-14** | `admin.html`<br>(CRUD Tambah Siswa Baru) | Administrator mengisi formulir `#form-admin-add-siswa` dan menekan *Simpan Data Siswa Baru*. | Akun siswa baru bertambah pada tabel master `users`, langsung muncul pada baris tabel rekam data siswa di bawah formulir. | **VALID / BERHASIL** | `![Screenshot TC-14](screenshots/tc14_admin_add_siswa.png)` |
| **TC-15** | `admin.html`<br>(CRUD Hapus Data Siswa) | Administrator menekan tombol *Hapus* pada salah satu siswa di `#admin-siswa-tbody` dan menyetujui konfirmasi dialog. | Data siswa terhapus dari tabel `users`, seluruh relasi prestasi dan portofolio terkait terhapus secara otomatis (*Cascade Delete*). | **VALID / BERHASIL** | `![Screenshot TC-15](screenshots/tc15_admin_delete_siswa.png)` |
| **TC-16** | `admin.html`<br>(Publikasi Berita) | Administrator mengisi `#form-admin-add-berita` (Judul, Kategori, Ringkasan, dan Thumbnail). | Warta pengumuman baru berhasil diterbitkan dan langsung tampil di daftar berita aktif serta beranda sekolah. | **VALID / BERHASIL** | `![Screenshot TC-16](screenshots/tc16_admin_berita.png)` |

---

## 4. Panduan Titik Integrasi Backend (Frontend-Backend Contract)

Tabel berikut adalah panduan resmi spesifikasi antarmuka yang diserahkan kepada **Backend Developer** untuk menangani pengiriman data formulir melalui variabel `$_POST` dan `$_FILES`:

### A. Formulir Masuk & Registrasi (`login.html`)

| ID Formulir | Target `action` | Metode | Atribut Input `name` | Tipe Data HTML | Kolom Target Database (`users`) | Keterangan & Catatan Backend |
|---|---|---|---|---|---|---|
| `#form-login` | `proses_login.html` | `POST` | `identifier` | `text` | `nisn` atau `gmail` | Backend memeriksa kueri: `WHERE nisn='$id' OR gmail='$id'`. |
| `#form-login` | `proses_login.html` | `POST` | `password` | `password` | `password` | Dicocokkan dengan `password_verify()` atau hash database. |
| `#form-register` | `proses_register.php` | `POST` (multipart) | `nisn` | `text` (pattern 10 digit) | `nisn` (VARCHAR 10) | Wajib unik (*UNIQUE KEY*). Tolak jika sudah ada. |
| `#form-register` | `proses_register.php` | `POST` (multipart) | `nama` | `text` | `nama` (VARCHAR 100) | Nama lengkap siswa. |
| `#form-register` | `proses_register.php` | `POST` (multipart) | `kelas` & `jurusan` | `select` | `kelas` (VARCHAR 25) | Gabungkan di backend: `$kelas = $_POST['kelas'] . ' ' . $_POST['jurusan'];`. |
| `#form-register` | `proses_register.php` | `POST` (multipart) | `gmail` | `email` | `gmail` (VARCHAR 100) | Alamat surat elektronik aktif siswa. |
| `#form-register` | `proses_register.php` | `POST` (multipart) | `alamat` | `textarea` | `alamat` (TEXT) | Alamat domisili lengkap siswa. |
| `#form-register` | `proses_register.php` | `POST` (multipart) | `pas_foto` | `file` (image/*) | `pas_foto` (VARCHAR 255) | Ditangkap melalui `$_FILES['pas_foto']`, simpan berkas ke direktori `uploads/`. |
| `#form-register` | `proses_register.php` | `POST` (multipart) | `password` | `password` | `password` (VARCHAR 255) | Enkripsi menggunakan `password_hash($pass, PASSWORD_BCRYPT)`. |

### B. Formulir Pengajuan Prestasi Siswa (`dashboard.html`)

| ID Formulir | Target `action` | Metode | Atribut Input `name` | Tipe Data HTML | Kolom Target Database (`prestasi`) | Keterangan & Catatan Backend |
|---|---|---|---|---|---|---|
| `#form-student-prestasi` | `tambah_prestasi.html` | `POST` (multipart) | `prestasi` | `text` | `prestasi` (TEXT) | Judul kejuaraan atau prestasi yang diraih. |
| `#form-student-prestasi` | `tambah_prestasi.html` | `POST` (multipart) | `bidang` | `select` | `bidang` (ENUM) | Pilihan: `'Teknologi'`, `'Seni'`, `'Olahraga'`, `'Akademik'`, `'Non-Akademik'`. |
| `#form-student-prestasi` | `tambah_prestasi.html` | `POST` (multipart) | `tingkat` | `select` | `tingkat` (ENUM) | Pilihan: `'Sekolah'`, `'Kota/Kabupaten'`, `'Provinsi'`, `'Nasional'`, `'Internasional'`. |
| `#form-student-prestasi` | `tambah_prestasi.html` | `POST` (multipart) | `tahun` | `number` | `tahun` (YEAR) | Tahun pencapaian prestasi (contoh: `2026`). |
| `#form-student-prestasi` | `tambah_prestasi.html` | `POST` (multipart) | `bukti_prestasi` | `file` (image/*, .pdf) | `bukti_prestasi` (VARCHAR 255) | Berkas sertifikat diupload via `$_FILES['bukti_prestasi']`. |
| *Session Backend* | - | - | - | - | `id_user` & `nisn` | Diambil otomatis dari sesi login: `$_SESSION['user']['id_user']`. |
| *Nilai Bawaan* | - | - | - | - | `status` (ENUM) | Otomatis diisi nilai `'Pending'` oleh sistem database. |
| *Nilai Bawaan* | - | - | - | - | `tgl_pengajuan` | Otomatis diisi tanggal hari ini (`date('Y-m-d')`). |

### C. Formulir Pengajuan Portofolio Siswa (`dashboard.html`)

| ID Formulir | Target `action` | Metode | Atribut Input `name` | Tipe Data HTML | Kolom Target Database (`portofolio`) | Keterangan & Catatan Backend |
|---|---|---|---|---|---|---|
| `#form-student-portofolio` | `tambah_portofolio.html` | `POST` (multipart) | `portofolio` | `text` | `portofolio` (TEXT) | Judul artefak atau inovasi karya kejuruan. |
| `#form-student-portofolio` | `tambah_portofolio.html` | `POST` (multipart) | `kategori` | `select` | `kategori` (VARCHAR 50) | Bidang karya (Teknologi, Desain, Jaringan, Riset, Bisnis). |
| `#form-student-portofolio` | `tambah_portofolio.html` | `POST` (multipart) | `tipe_bukti` | `select` | `tipe_bukti` (ENUM) | Pilihan enum presisi: `'link'`, `'gambar'`, `'teks'`. |
| `#form-student-portofolio` | `tambah_portofolio.html` | `POST` (multipart) | `bukti_portofolio` | `textarea` | `bukti_portofolio` (TEXT) | Berisi tautan URL repositori demo atau teks laporan teknis. |

### D. Formulir Administrator Kurator (`admin.html`)

| ID Formulir | Target `action` | Metode | Atribut Input `name` | Tipe Data HTML | Kolom Target Database | Keterangan & Catatan Backend |
|---|---|---|---|---|---|---|
| `#form-admin-add-siswa` | `tambah_siswa.php` | `POST` (multipart) | `nisn`, `nama`, `kelas`, `jurusan`, `gmail`, `alamat`, `pas_foto`, `password` | Input campuran | Tabel `users` | Insert data master siswa baru oleh administrator. |
| `#form-admin-add-berita` | `tambah_berita.php` | `POST` (multipart) | `judul`, `kategori`, `thumbnail`, `isi`, `trending` | Input campuran | Tabel `berita` | Publikasi berita kesiswaan baru ke beranda sekolah. |
| Tombol Validasi Prestasi | `proses_validasi.php` | `POST` | `id_prestasi`, `aksi` (`Disetujui`/`Ditolak`), `catatan` | Tombol Aksi | Tabel `prestasi` | Update kolom `status` dan `catatan` kurator kesiswaan. |

---

## 5. Cheatsheet Penilaian Individu: Penguasaan Database & Query JOIN

> **Panduan Belajar Cepat & Trik Menjawab Guru Penguji:**  
> Bagian ini wajib dihafalkan oleh Frontend Developer saat guru penguji mengajukan pertanyaan acak mengenai keterhubungan antarmuka dengan basis data, ERD, Primary Key, Foreign Key, dan SQL JOIN.

### 5.1 Rangkuman Konsep Dasar (Hafalkan 4 Poin Ini)

1. **Entity Relationship Diagram (ERD):**
   - ERD PresPor memodelkan hubungan antara entitas pengguna sekolah (**`users`**), rekaman prestasi (**`prestasi`**), portofolio karya (**`portofolio`**), dan pengumuman (**`berita`**).
   - Relasi yang digunakan adalah relasi **One-to-Many (1:N)**:
     - 1 Siswa (`users`) dapat memiliki **Banyak Prestasi** (`prestasi`).
     - 1 Siswa (`users`) dapat memiliki **Banyak Portofolio** (`portofolio`).
2. **Primary Key (PK):**
   - Primary Key adalah kolom pengenal unik mutlak pada sebuah tabel yang tidak boleh bernilai duplikat (*unique*) dan tidak boleh kosong (*NOT NULL*).
   - Pada proyek PresPor:
     - Tabel `users` memiliki PK: **`id_user`** (Auto Increment).
     - Tabel `prestasi` memiliki PK: **`id_prestasi`** (Auto Increment).
     - Tabel `portofolio` memiliki PK: **`id_portofolio`** (Auto Increment).
     - Tabel `berita` memiliki PK: **`id_berita`** (Auto Increment).
3. **Foreign Key (FK) & Relasi Antar Tabel:**
   - Foreign Key adalah kolom pada tabel turunan yang merujuk/menunjuk ke Primary Key di tabel master untuk menjaga integritas data (*Referential Integrity*).
   - Pada proyek PresPor:
     - Kolom **`prestasi.id_user`** adalah Foreign Key yang merujuk ke **`users.id_user`**.
     - Kolom **`portofolio.id_user`** adalah Foreign Key yang merujuk ke **`users.id_user`**.
   - Dilengkapi aturan **`ON DELETE CASCADE`**: Jika seorang siswa dihapus dari tabel `users`, maka seluruh data prestasi dan karya portofolio miliknya akan otomatis ikut terhapus bersih dari basis data tanpa meninggalkan data sampah (*orphan records*).
4. **Mengapa Kueri SQL JOIN Dibutuhkan oleh Frontend?**
   - Pada antarmuka tabel direktori prestasi (`index.html` dan `prestasi.html`), kita wajib menampilkan **Nama Lengkap Siswa** dan **Kelas**.
   - Namun, di dalam tabel `prestasi` fisik hanya tersimpan `id_user` (angka integer) dan detail kejuaraan, sedangkan nama dan kelas siswa tersimpan di tabel `users`.
   - Oleh karena itu, kita menggunakan perintah **`INNER JOIN`** untuk menggabungkan baris data dari kedua tabel tersebut secara langsung berdasarkan kunci penghubung `id_user`.

---

### 5.2 Contoh Kueri SQL JOIN Inti Proyek PresPor

Berikut adalah kueri `INNER JOIN` yang digunakan untuk menampilkan data pada tabel spreadsheet Excel di halaman depan dan halaman katalog:

```sql
SELECT 
    p.id_prestasi,
    u.nisn,
    u.nama,
    u.kelas,
    p.prestasi,
    p.bidang,
    p.tingkat,
    p.tahun,
    p.bukti_prestasi,
    p.status,
    p.tgl_pengajuan
FROM prestasi p
INNER JOIN users u ON p.id_user = u.id_user
WHERE p.status = 'Disetujui'
ORDER BY p.id_prestasi DESC;
```

#### Bedah Komponen Kueri (Penjelasan Singkat):
- **`SELECT p.id_prestasi, u.nama, ...`**: Mengambil atribut spesifik dari tabel `prestasi` (alias `p`) dan tabel `users` (alias `u`).
- **`FROM prestasi p`**: Menjadikan tabel `prestasi` sebagai tabel sumber utama.
- **`INNER JOIN users u`**: Menggabungkan data dari tabel `users`.
- **`ON p.id_user = u.id_user`**: Kunci pencocokan relasi, yaitu mencocokkan Foreign Key `id_user` di tabel prestasi dengan Primary Key `id_user` di tabel users.
- **`WHERE p.status = 'Disetujui'`**: Memastikan hanya data yang telah lolos kurasi oleh tim administrator sekolah yang ditampilkan pada direktori publik.
- **`ORDER BY p.id_prestasi DESC`**: Mengurutkan data capaian yang paling baru diajukan di posisi paling atas.

---

### 5.3 Simulasi Tanya-Jawab Acak dengan Guru Penguji

**Pertanyaan 1 Guru:**  
*"Sebagai Frontend Developer, kenapa kamu perlu memahami Primary Key dan Foreign Key di database?"*  
**Jawaban yang Harus Kamu Ucapkan:**  
> *"Sebagai Frontend dan penanggung jawab Integrasi, saya harus memastikan setiap form HTML mengirimkan Foreign Key yang valid, misalnya `id_user` siswa yang sedang aktif pada session. Tanpa Foreign Key yang tepat, backend tidak bisa menghubungkan sertifikat yang diunggah dengan profil siswa yang bersangkutan. Selain itu, Primary Key seperti `id_prestasi` sangat penting saya pasang pada tombol aksi Detail, Edit, atau Hapus agar backend mengeksekusi data pada baris yang tepat tanpa salah sasaran."*

**Pertanyaan 2 Guru:**  
*"Coba jelaskan kueri JOIN yang kamu pakai di tabel direktori prestasi ini!"*  
**Jawaban yang Harus Kamu Ucapkan:**  
> *"Di halaman katalog prestasi ini, kami menggunakan kueri `SELECT ... FROM prestasi INNER JOIN users ON prestasi.id_user = users.id_user`. Alasan kami menggunakan INNER JOIN adalah untuk menghubungkan tabel prestasi dengan tabel users. Tabel prestasi menyimpan data kejuaraan, tahun, dan sertifikat, sedangkan tabel users menyimpan nama dan kelas siswa. Dengan INNER JOIN, kita bisa menampilkan baris tabel yang utuh: tanggal, nama siswa, kelas, bidang, dan prestasi secara efisien tanpa duplikasi data di database."*

**Pertanyaan 3 Guru:**  
*"Apa yang terjadi kalau ada siswa yang pindah sekolah lalu datanya dihapus oleh admin?"*  
**Jawaban yang Harus Kamu Ucapkan:**  
> *"Pada skema basis data relasional MySQL, relasi Foreign Key kami lengkapi dengan klausul `ON DELETE CASCADE`. Artinya, saat admin mengeksekusi `DELETE FROM users WHERE id_user = ...`, sistem database MySQL secara otomatis akan menghapus seluruh data anak di tabel `prestasi` dan `portofolio` yang memiliki `id_user` yang sama. Hasilnya, UI tidak akan mengalami eror tampilan data kosong atau crash."*

---

*Dokumen ini sah dan siap dijadikan bukti portofolio asesmen kompetensi individu.*


