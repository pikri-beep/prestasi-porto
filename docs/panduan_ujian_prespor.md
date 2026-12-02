# Panduan Ujian & Latihan Jawab Pertanyaan Guru — PresPor

Dokumen ini disusun khusus untuk membantu seluruh anggota kelompok **PresPor** lulus maksimal pada **Nilai Kelompok (50%)** dan **Nilai Individu (50%)**.

---

## 1. Contekan Wajib Hafal & Paham (Untuk Semua Anggota!)

Aturan ujian menyatakan:
> *"Setiap anggota wajib menjelaskan ERD, primary key, foreign key, dan minimal satu query JOIN jika proyek menggunakan relasi beberapa tabel."*

### A. Cara Menjelaskan ERD PresPor (30 Detik)
> *"Database `prespor` memiliki **3 tabel utama**, yaitu `users` sebagai tabel induk, serta `prestasi` dan `portofolio` sebagai tabel anak.*
> *Hubungannya adalah **One-to-Many (1:N)**:*
> - *Satu `users` (siswa) bisa memiliki banyak `prestasi`.*
> - *Satu `users` (siswa) bisa memiliki banyak `portofolio`.*
> *Relasinya dihubungkan melalui kolom `id_user` dengan aturan `ON DELETE CASCADE` dan `ON UPDATE CASCADE`, sehingga jika akun siswa dihapus, seluruh data prestasi dan portofolionya ikut terhapus otomatis agar tidak ada data yatim."*

### B. Primary Key (PK) & Foreign Key (FK)
- **Primary Key (PK)** = kolom identitas unik di setiap tabel (tidak boleh kosong & tidak boleh kembar, memakai `AUTO_INCREMENT`):
  - Tabel `users` → `id_user`
  - Tabel `prestasi` → `id_prestasi`
  - Tabel `portofolio` → `id_portofolio`
- **Unique Key (UK)** = kolom yang nilainya tidak boleh duplikat:
  - `users.nisn` dan `users.gmail`
- **Foreign Key (FK)** = kolom penghubung yang merujuk ke Primary Key tabel lain:
  - `prestasi.id_user` → merujuk ke `users.id_user` (`fk_prestasi_users`)
  - `portofolio.id_user` → merujuk ke `users.id_user` (`fk_portofolio_users`)

### C. Penjelasan 1 Query `JOIN` Asli dari PresPor (Wajib Lancar!)
Tunjukkan file `prestasi.php` baris 30–40 (atau `portofolio.php` baris 17–27):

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

**Cara menjelaskannya ke guru (poin per poin):**
1. **`FROM prestasi p`**: Mengambil data dari tabel `prestasi` dengan alias `p`.
2. **`LEFT JOIN users u ON p.id_user = u.id_user`**: Menggabungkan tabel `prestasi` dengan tabel `users` (alias `u`) berdasarkan kecocokan Foreign Key `p.id_user` dan Primary Key `u.id_user`.
3. **`COALESCE(u.nama, p.nama)`**: Mengutamakan data terbaru dari tabel `users` (`u.nama`), tapi kalau kosong akan otomatis jatuh ke data cadangan/snapshot di `prestasi` (`p.nama`).
4. **`WHERE p.status IN ('diterima', ...)`**: Memfilter agar halaman publik hanya menampilkan prestasi yang sudah disetujui oleh admin.
5. **`ORDER BY p.id_prestasi DESC`**: Mengurutkan dari prestasi yang paling baru diajukan.

---

## 2. Bank Pertanyaan Guru & Cara Menjawabnya (Q&A)

### Pertanyaan Umum (Hampir Pasti Keluar)

**1. Kenapa koneksi database pakai PDO, bukan `mysqli`?**
> *"Kami memakai PDO di `config/database.php` karena PDO mendukung Prepared Statements yang rapi, penanganan error berbasis `try-catch` (`PDO::ERRMODE_EXCEPTION`), dan lebih aman serta fleksibel jika suatu saat berpindah DBMS."*

**2. Bagaimana cara aplikasi mencegah SQL Injection?**
> *"Setiap query yang menerima input dari user (login, register, tambah/edit/hapus prestasi & portofolio, validasi admin) menggunakan **Prepared Statements** (`$pdo->prepare(...)` dengan placeholder `?` lalu `$stmt->execute([...])`). Jadi input user diperlakukan murni sebagai data, bukan perintah SQL."*

**3. Apa itu transaksi di aplikasi PresPor?**
> *"Transaksi utamanya adalah alur **pengajuan dan kurasi/validasi**: siswa mengajukan prestasi atau portofolio (status awal otomatis `pending`), lalu admin memeriksa bukti dan mengubah status menjadi `diterima` (tampil di halaman publik) atau `ditolak` (tidak tampil di publik), melalui `admin/proses_validasi.php`."*

**4. Bagaimana cara mengamankan password dan login?**
> *"Saat registrasi (`proses/proses_register.php`), password dienkripsi menggunakan `password_hash()`. Saat login (`proses/proses_login.php`), dicek memakai `password_verify()`, lalu memanggil `session_regenerate_id(true)` untuk mencegah pembajakan sesi (Session Fixation)."*

**5. Bagaimana cara mencegah XSS dan upload file berbahaya?**
> *"Untuk output HTML kami memakai `htmlspecialchars()` agar tag script tidak dieksekusi browser. Untuk upload file (`functions/upload.php`), kami validasi ukuran maksimal (5 MB), tipe MIME asli file menggunakan `finfo`, dan merename nama file dengan prefix unik (`prestasi_`, `porto_`, `foto_`)."*

**6. Kenapa NISN tipe datanya `VARCHAR(10)`, bukan `INT`?**
> *"Karena NISN bisa diawali angka `0` (contoh di data kami: `0203040506`). Jika pakai `INT`, angka `0` di depan akan otomatis hilang. Selain itu NISN adalah kode identitas, bukan angka untuk dihitung secara matematis."*

**7. Apa bedanya `INNER JOIN` dan `LEFT JOIN`? Kenapa di PresPor pakai `LEFT JOIN`?**
> *"`INNER JOIN` hanya menampilkan baris yang cocok di kedua tabel. `LEFT JOIN` menampilkan semua data dari tabel kiri (`prestasi`/`portofolio`) beserta data yang cocok dari tabel kanan (`users`). Kami pakai `LEFT JOIN` agar data prestasi tetap aman ditampilkan meskipun suatu saat ada anomali pada data relasi."*

---

### Pertanyaan "Jebakan" (Khusus Detail Teknis PresPor!)

**8. Di tabel `prestasi` dan `portofolio` kan sudah ada FK `id_user`, kenapa masih ada kolom `nisn`, `nama`, `kelas`, `pas_foto` lagi? Bukannya redundan?**
> *"Benar Pak/Bu, secara normalisasi murni cukup pakai `id_user` lalu di-`JOIN` ke `users`. Kolom tersebut awalnya kami simpan sebagai **snapshot historis** (misalnya siswa meraih prestasi saat masih kelas X, lalu naik ke kelas XI). Namun saat ditampilkan di halaman publik, query kami tetap pakai `LEFT JOIN users` dengan `COALESCE(u.nama, p.nama)` agar data profil terbaru dari tabel `users` tetap menjadi sumber utama."*
> *(Jawaban ini sangat cerdas karena menunjukkan kamu paham normalisasi sekaligus paham alasan desain di kode!)*

**9. Kenapa kolom `pas_foto` di database tipenya `MEDIUMBLOB`, padahal isinya teks path (`uploads/foto_profil/...`)?**
> *"Awalnya saat perancangan pertama kami siapkan `MEDIUMBLOB` untuk menyimpan binary gambar langsung ke database. Namun setelah pengembangan, kami optimalkan agar gambar disimpan sebagai file di folder `uploads/` dan database hanya menyimpan path-nya supaya ukuran database tetap ringan dan halaman lebih cepat dimuat."*

**10. Bagaimana cara memastikan siswa A tidak bisa menghapus atau mengedit prestasi milik siswa B?**
> *"Di file seperti `proses/proses_hapus_prestasi.php` dan `proses/proses_edit_prestasi.php`, kami selalu menyertakan `AND id_user = ?` yang diambil langsung dari `$_SESSION['id_user']`, bukan dari input form. Jadi meskipun URL/ID dimanipulasi, query tidak akan mengubah data milik orang lain."*

---

## 3. Skenario Demo Aplikasi 5 Menit (Urutan Anti-Gagal)

Sebelum masuk ruang ujian, pastikan **Apache & MySQL di XAMPP sudah Start (hijau)**.

1. **Halaman Publik (`http://localhost/prespor/index.php`):**
   - Tunjukkan beranda, lalu buka **Direktori Prestasi** (`prestasi.php`) dan **Galeri Portofolio** (`portofolio.php`).
   - Demo fitur **pencarian / filter** dan klik salah satu **Profil Siswa** (`profil.php?id=3`).
2. **Alur Siswa (CRUD):**
   - Buka **Login** (`auth/login.php`), masuk sebagai siswa (atau daftar akun baru dulu untuk demo **Register**).
   - Di Dashboard Siswa (`siswa/dashboard.php`), demo **Tambah Prestasi** (upload gambar bukti) → tunjukkan statusnya otomatis **`pending`**.
   - Demo **Edit** atau **Hapus** salah satu data untuk membuktikan CRUD lengkap.
3. **Alur Admin (Transaksi Validasi):**
   - Logout, lalu login sebagai **Admin**:
     - Email / NISN: `admin@gamil.com` (atau `1234567890`)
     - Password: `admin123`
   - Di Dashboard Admin (`admin/dashboard.php`), buka tab **Kurasi Prestasi**, klik **Setujui** pada pengajuan tadi → status berubah jadi **`diterima`**.
4. **Pembuktian Hasil Integrasi:**
   - Kembali ke halaman publik `prestasi.php` → prestasi yang baru disetujui admin langsung muncul di direktori publik!
5. **Tunjukkan Bukti Database & Kode (jika diminta guru):**
   - Buka phpMyAdmin (`http://localhost/phpmyadmin`) → database `prespor` → tab **Designer** (untuk lihat relasi PK/FK secara visual).
   - Buka VS Code: `config/database.php` (koneksi PDO), `prestasi.php` baris 30–40 (query `LEFT JOIN`), `proses/proses_prestasi.php` (Prepared Statement `INSERT`).

---

## 4. Checklist Pembagian Bukti Kerja per Peran

| Peran | File Bukti yang Wajib Disiapkan / Ditunjukkan |
| :--- | :--- |
| **1. Analis & Database Developer** | `docs/erd_dan_rancangan_db.md`, file export `.sql` terbaru (berisi struktur + data uji), tampilan **Designer** di phpMyAdmin, dan contoh hasil eksekusi query `JOIN`. |
| **2. Backend Developer** | `config/database.php`, `functions/auth.php`, `functions/upload.php`, folder `proses/` (CRUD + Prepared Statements), `admin/proses_validasi.php` (transaksi validasi), `prestasi.php` & `portofolio.php` (query `LEFT JOIN`), `api/get_data.php`. |
| **3. Frontend, Integrasi & QA** | Halaman antarmuka (`index.php`, `prestasi.php`, `portofolio.php`, `siswa/dashboard.php`, `admin/dashboard.php`), `assets/css/custom.css`, `docs/qa_checklist.md`, `docs/bugreport.md`, dan screenshot hasil pengujian fitur. |
