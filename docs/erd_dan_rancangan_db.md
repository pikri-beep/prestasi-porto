# Dokumentasi ERD & Rancangan Database — PresPor

> **Nama Proyek:** PresPor (Portal Prestasi & Portofolio Siswa)  
> **DBMS:** MySQL / MariaDB (`utf8mb4_general_ci`, Engine `InnoDB`)  
> **Nama Database:** `prespor`  
> **Koneksi Backend:** PHP PDO (`config/database.php`)

---

## 1. Analisis Kebutuhan Sistem

**PresPor** adalah aplikasi web untuk mendata, mengelola, memvalidasi, dan mempublikasikan **prestasi** serta **portofolio karya siswa**.

### Aktor & Hak Akses
1. **Pengunjung / Publik (Tanpa Login):**
   - Melihat beranda (`index.php`), direktori prestasi terverifikasi (`prestasi.php`), galeri portofolio terverifikasi (`portofolio.php`), dan profil publik siswa (`profil.php?id=...`).
   - Melakukan pencarian dan filter data prestasi/portofolio.
2. **Siswa (`roles = 'user'`):**
   - Registrasi akun baru (`auth/register.php`) dan login (`auth/login.php`).
   - Mengelola profil pribadi (`siswa/edit_profil.php`).
   - CRUD (Tambah, Lihat, Ubah, Hapus) pengajuan **Prestasi** dan **Portofolio** (3 tipe bukti: gambar, link URL, atau teks ringkasan).
   - Memantau status kurasi (`pending`, `diterima`, `ditolak`).
3. **Administrator / Kurator (`roles = 'admin'`):**
   - Mengelola master data siswa (Tambah, Lihat Detail, Ubah, Hapus).
   - Melakukan **transaksi kurasi / validasi** terhadap prestasi dan portofolio siswa (Setujui → `diterima`, Tolak → `ditolak`, Reset → `pending`).
   - Menambahkan prestasi atau portofolio atas nama siswa langsung dari dashboard admin.

---

## 2. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ PRESTASI : "memiliki (1:N)"
    USERS ||--o{ PORTOFOLIO : "memiliki (1:N)"

    USERS {
        int id_user PK "AUTO_INCREMENT"
        varchar(10) nisn UK "NOT NULL, UNIQUE"
        varchar(50) nama "NOT NULL"
        varchar(25) kelas "NOT NULL"
        varchar(100) alamat "NOT NULL"
        varchar(100) gmail UK "NOT NULL, UNIQUE"
        mediumblob pas_foto "NULL (path file foto)"
        varchar(255) password "NOT NULL (hashed)"
        enum roles "admin | user (DEFAULT user)"
    }

    PRESTASI {
        int id_prestasi PK "AUTO_INCREMENT"
        int id_user FK "NOT NULL -> users.id_user"
        varchar(10) nisn "NULL (snapshot)"
        varchar(50) nama "NULL (snapshot)"
        varchar(25) kelas "NULL (snapshot)"
        mediumblob pas_foto "NULL (snapshot)"
        varchar(200) prestasi "NOT NULL"
        varchar(255) bukti_prestasi "NOT NULL (path file)"
        date tanggal "NOT NULL"
        enum status "pending | diterima | ditolak"
    }

    PORTOFOLIO {
        int id_portofolio PK "AUTO_INCREMENT"
        int id_user FK "NOT NULL -> users.id_user"
        varchar(10) nisn "NULL (snapshot)"
        varchar(50) nama "NULL (snapshot)"
        varchar(25) kelas "NULL (snapshot)"
        mediumblob pas_foto "NULL (snapshot)"
        text portofolio "NOT NULL (judul karya)"
        text bukti_portofolio "NOT NULL (path/URL/teks)"
        enum status "pending | diterima | ditolak"
        text deskripsi "NULL"
    }
```

### Penjelasan Relasi Antartabel
| Relasi | Kardinalitas | Foreign Key | Aturan Integritas (`Referential Action`) | Makna Bisnis |
| :--- | :---: | :--- | :--- | :--- |
| `users` → `prestasi` | **1 : N** (One-to-Many) | `prestasi.id_user` → `users.id_user` (`fk_prestasi_users`) | `ON DELETE CASCADE ON UPDATE CASCADE` | Satu siswa dapat memiliki nol, satu, atau banyak prestasi. Jika akun siswa dihapus, seluruh data prestasinya ikut terhapus otomatis agar tidak ada data yatim (*orphan data*). |
| `users` → `portofolio` | **1 : N** (One-to-Many) | `portofolio.id_user` → `users.id_user` (`fk_portofolio_users`) | `ON DELETE CASCADE ON UPDATE CASCADE` | Satu siswa dapat memiliki nol, satu, atau banyak karya portofolio. Jika `id_user` berubah atau dihapus, data portofolio terkait ikut menyesuaikan secara otomatis. |

---

## 3. Kamus Data (Struktur Tabel, Tipe Data, & Constraint)

### A. Tabel `users` (Entitas Induk / Parent)
Menyimpan data akun seluruh pengguna sistem, baik siswa (`user`) maupun administrator (`admin`).

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| :--- | :--- | :---: | :--- | :---: | :--- |
| `id_user` | `INT(11)` | NO | **PRIMARY KEY**, `AUTO_INCREMENT` | - | ID unik pengguna |
| `nisn` | `VARCHAR(10)` | NO | **UNIQUE** | - | Nomor Induk Siswa Nasional (disimpan `VARCHAR` agar angka `0` di depan tidak hilang) |
| `nama` | `VARCHAR(50)` | NO | - | - | Nama lengkap pengguna |
| `kelas` | `VARCHAR(25)` | NO | - | - | Kelas siswa (misal: `XI PPLG`, `XI TJKT`) atau `admin` |
| `alamat` | `VARCHAR(100)` | NO | - | - | Alamat tempat tinggal |
| `gmail` | `VARCHAR(100)` | NO | **UNIQUE** | - | Email unik untuk login dan identitas akun |
| `pas_foto` | `MEDIUMBLOB` | YES | - | `NULL` | Menyimpan path file foto profil (contoh: `uploads/foto_profil/foto_xxx.jpg`) |
| `password` | `VARCHAR(255)` | NO | - | - | Kata sandi terenkripsi (`password_hash`) |
| `roles` | `ENUM('admin','user')` | NO | - | `'user'` | Hak akses pengguna |

### B. Tabel `prestasi` (Entitas Anak / Child)
Menyimpan data pengajuan dan catatan prestasi siswa beserta status validasinya.

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| :--- | :--- | :---: | :--- | :---: | :--- |
| `id_prestasi` | `INT(11)` | NO | **PRIMARY KEY**, `AUTO_INCREMENT` | - | ID unik prestasi |
| `id_user` | `INT(11)` | NO | **FOREIGN KEY** → `users(id_user)` | - | Relasi ke pemilik prestasi (`ON DELETE/UPDATE CASCADE`) |
| `nisn` | `VARCHAR(10)` | YES | - | `NULL` | Snapshot NISN saat pengajuan |
| `nama` | `VARCHAR(50)` | YES | - | `NULL` | Snapshot nama siswa saat pengajuan |
| `kelas` | `VARCHAR(25)` | YES | - | `NULL` | Snapshot kelas siswa saat pengajuan |
| `pas_foto` | `MEDIUMBLOB` | YES | - | `NULL` | Snapshot path foto profil |
| `prestasi` | `VARCHAR(200)` | NO | - | - | Judul / nama prestasi yang diraih |
| `bukti_prestasi` | `VARCHAR(255)` | NO | - | - | Path file dokumen/sertifikat bukti di folder `uploads/bukti_prestasi/` |
| `tanggal` | `DATE` | NO | - | - | Tanggal pelaksanaan / diraihnya prestasi (`YYYY-MM-DD`) |
| `status` | `ENUM('pending','diterima','ditolak')` | NO | - | `'pending'` | Status kurasi oleh admin |

### C. Tabel `portofolio` (Entitas Anak / Child)
Menyimpan karya/proyek digital siswa dengan 3 mode bukti (gambar, tautan URL, atau teks).

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| :--- | :--- | :---: | :--- | :---: | :--- |
| `id_portofolio` | `INT(11)` | NO | **PRIMARY KEY**, `AUTO_INCREMENT` | - | ID unik portofolio |
| `id_user` | `INT(11)` | NO | **FOREIGN KEY** → `users(id_user)` | - | Relasi ke pemilik portofolio (`ON DELETE/UPDATE CASCADE`) |
| `nisn` | `VARCHAR(10)` | YES | - | `NULL` | Snapshot NISN saat pengajuan |
| `nama` | `VARCHAR(50)` | YES | - | `NULL` | Snapshot nama siswa saat pengajuan |
| `kelas` | `VARCHAR(25)` | YES | - | `NULL` | Snapshot kelas siswa saat pengajuan |
| `pas_foto` | `MEDIUMBLOB` | YES | - | `NULL` | Snapshot path foto profil |
| `portofolio` | `TEXT` | NO | - | - | Judul karya / proyek portofolio |
| `bukti_portofolio` | `TEXT` | NO | - | - | Bukti karya: path gambar (`uploads/portofolio/...`), link URL (`https://...`), atau teks ringkasan |
| `status` | `ENUM('pending','diterima','ditolak')` | NO | - | `'pending'` | Status kurasi oleh admin |
| `deskripsi` | `TEXT` | YES | - | `NULL` | Penjelasan detail tentang karya |

---

## 4. Contoh Query SQL Utama di Aplikasi PresPor

### 1. Query `SELECT` + `LEFT JOIN` (Wajib Dikuasai untuk Ujian!)
Digunakan di `prestasi.php` (baris 30–40) untuk menampilkan daftar prestasi yang sudah tervalidasi beserta data terbaru siswa dari tabel `users`:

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

### 2. Query `INSERT` (Prepared Statement)
Digunakan di `proses/proses_prestasi.php` (baris 67–71) saat siswa mengajukan prestasi baru:

```sql
INSERT INTO prestasi
    (id_user, nisn, nama, kelas, pas_foto, prestasi, bukti_prestasi, tanggal, status)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending');
```

### 3. Query `UPDATE` (Transaksi Validasi Admin)
Digunakan di `admin/proses_validasi.php` (baris 54–55) saat admin menyetujui/menolak prestasi:

```sql
UPDATE prestasi SET status = ? WHERE id_prestasi = ?;
```

### 4. Query `DELETE` (Hapus Data)
Digunakan di `proses/proses_hapus_prestasi.php` saat siswa menghapus pengajuan miliknya (dengan cek kepemilikan `id_user`):

```sql
DELETE FROM prestasi WHERE id_prestasi = ? AND id_user = ?;
```
