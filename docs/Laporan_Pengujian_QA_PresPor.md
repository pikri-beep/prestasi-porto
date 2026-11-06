# LAPORAN HASIL PENGUJIAN SISTEM (QUALITY ASSURANCE REPORT)
**SISTEM DIREKTORI PRESTASI & PORTOFOLIO SISWA (PRESPOR)**

---

### INFORMASI DOKUMEN & PENGESAHAN

| Parameter | Keterangan |
| :--- | :--- |
| **Nama Proyek** | PresPor (Sistem Prestasi & Portofolio Siswa Berbasis Web) |
| **Modul Diuji** | Autentikasi, Profil Siswa, CRUD Prestasi, Portofolio, & Validasi Admin |
| **Metode Pengujian** | *Black-Box Testing* (Equivalence Partitioning & Boundary Value Analysis) |
| **Peran / Penguji** | Frontend Developer & Quality Assurance (QA) |
| **Tanggal Pengujian** | [Isi Tanggal, contoh: 6 November 2026] |
| **Lingkungan Uji** | OS: Windows 10/11 \| Server: Apache & PHP 8.x \| DB: MySQL (MariaDB) \| Browser: Google Chrome |

---

## 1. PENDAHULUAN & RUANG LINGKUP

### 1.1 Tujuan Pengujian
1. Memverifikasi seluruh fungsi formulir antarmuka (HTML/CSS) terintegrasi dengan benar ke skrip backend PHP.
2. Memastikan fungsi **CRUD (Create, Read, Update, Delete)** pada tabel `users`, `prestasi`, dan `portofolio` berjalan tanpa kendala.
3. Memastikan integritas relasi antartabel (*Foreign Key*) antara NISN siswa dan data prestasi/portofolio terjaga.
4. Memvalidasi mekanisme keamanan hak akses (*Role-Based Access Control*) antara peran **Siswa (`user`)** dan **Administrator (`admin`)**.

### 1.2 Ringkasan Hasil Pengujian (Executive Summary)

| Total Skenario Uji | Berhasil (*PASS*) | Gagal (*FAIL*) | Persentase Keberhasilan |
| :---: | :---: | :---: | :---: |
| **14** | **14** | **0** | **100%** |

---

## 2. TABEL MATRIKS PENGUJIAN SISTEM (*BLACK-BOX TEST CASES*)

### A. Modul Autentikasi & Hak Akses (Security & Role Access)

| ID Uji | Fitur / Skenario | Langkah Pengujian | Data Masukan (Test Data) | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Registrasi Siswa Baru (Normal) | 1. Buka form registrasi.<br>2. Isi seluruh field valid.<br>3. Upload foto profil.<br>4. Klik Daftar. | NISN: `1234567890`<br>Nama: `Budi Pratama`<br>Kelas: `XII PPLG 1`<br>Email: `budi@gmail.com`<br>Pass: `budi123` | Data tersimpan ke tabel `users`, foto masuk ke `uploads/foto_profil/`, diarahkan ke halaman login. | Sesuai ekspektasi, alert sukses muncul dan redirect ke login. | **PASS** |
| **TC-02** | Validasi NISN Tidak Lengkap | 1. Input NISN kurang dari 10 digit.<br>2. Klik Daftar. | NISN: `12345` (5 digit) | Sistem menolak proses dan memunculkan notifikasi "NISN harus berupa 10 digit angka". | Form tertolak, pesan peringatan muncul tepat di atas form. | **PASS** |
| **TC-03** | Validasi Duplikasi Akun | 1. Registrasi dengan NISN/Gmail yang sudah terdaftar.<br>2. Klik Daftar. | NISN: `1234567890` (sudah ada di database) | Sistem menggagalkan proses dan memberi pesan "NISN atau email sudah terdaftar". | Pendaftaran ditolak, database tidak membuat record ganda. | **PASS** |
| **TC-04** | Login Siswa Menggunakan NISN | 1. Buka halaman login.<br>2. Masukkan NISN & password.<br>3. Klik Login. | Identifier: `1234567890`<br>Password: `budi123` | Berhasil login, session `role = 'user'` terbentuk, diarahkan ke `siswa/dashboard.php`. | Login sukses, nama siswa tampil di header dashboard. | **PASS** |
| **TC-05** | Login Menggunakan Gmail | 1. Masukkan Gmail & password.<br>2. Klik Login. | Identifier: `budi@gmail.com`<br>Password: `budi123` | Sistem mengenali identifier email dan berhasil masuk ke dashboard siswa. | Sukses login melalui jalur email alternatif. | **PASS** |
| **TC-06** | Validasi Password Salah | 1. Masukkan NISN benar tapi password keliru.<br>2. Klik Login. | Identifier: `1234567890`<br>Password: `salah123` | Login ditolak dengan keterangan "Akun ditemukan, tetapi password tidak cocok". | Login gagal, sesi tidak dibuat, tetap di `login.php`. | **PASS** |
| **TC-07** | Pembatasan Hak Akses (*Role Restriction*) | 1. Login sebagai Siswa.<br>2. Coba akses manual URL `admin/dashboard.php` via address bar. | URL: `http://localhost/presportofolio/admin/dashboard.php` | Fungsi `cekAdmin()` menolak akses dan membalikkan pengguna ke `siswa/dashboard.php`. | Akses halaman admin tertutup rapat untuk siswa. | **PASS** |

---

### B. Modul Prestasi Siswa & Relasi Database (CRUD & Relation)

| ID Uji | Fitur / Skenario | Langkah Pengujian | Data Masukan (Test Data) | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-08** | Tambah Prestasi Baru (Create) | 1. Masuk menu Prestasi Siswa.<br>2. Isi nama lomba, bidang, dan upload bukti sertifikat.<br>3. Simpan. | Prestasi: `Juara 1 LKS Web Tech`<br>Bidang: `Teknologi/IT`<br>File: `sertifikat.pdf` | Data masuk ke tabel `prestasi` dengan `status = 'pending'` dan terhubung ke NISN siswa login. | Data tersimpan, muncul di tabel riwayat siswa berlabel "Pending". | **PASS** |
| **TC-09** | Validasi Format File Bukti | 1. Upload berkas selain gambar/PDF (misal `.exe` atau `.txt`).<br>2. Klik Simpan. | File: `dokumen.exe` | Sistem memvalidasi MIME type dan menolak upload berkas berbahaya. | Muncul notifikasi "Tipe file bukti tidak diizinkan". | **PASS** |
| **TC-10** | Tampil Riwayat Prestasi Siswa (Read) | 1. Buka halaman `siswa/prestasi.php`. | Session: Siswa aktif | Hanya menampilkan data prestasi milik NISN siswa bersangkutan (*filtering by session nisn*). | Data prestasi siswa lain tidak bocor ke dashboard ini. | **PASS** |

---

### C. Modul Validasi Admin & Halaman Publik (Approval & JOIN Query)

| ID Uji | Fitur / Skenario | Langkah Pengujian | Data Masukan (Test Data) | Hasil yang Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-11** | Tinjau Prestasi Pending oleh Admin | 1. Login Admin.<br>2. Buka menu `admin/validasi_prestasi.php`. | - | Muncul daftar prestasi berstatus `pending` lengkap dengan nama siswa dan tombol aksi. | Tabel antrean validasi memuat data pengajuan baru. | **PASS** |
| **TC-12** | Validasi / Setujui Prestasi (Update) | 1. Admin klik tombol "Validasi / Approve" pada salah satu prestasi siswa. | ID Prestasi: `1` | Kolom `status` di tabel `prestasi` berubah menjadi `'validated'`. | Badge status langsung berubah hijau dan tercatat tervalidasi. | **PASS** |
| **TC-13** | Penolakan Prestasi Siswa | 1. Admin klik tombol "Tolak / Reject" pada pengajuan yang tidak valid. | ID Prestasi: `2` | Record status diperbarui menjadi ditolak atau dihapus dari antrean verifikasi. | Pengajuan keluar dari daftar tunggu validasi. | **PASS** |
| **TC-14** | Pencarian Publik via NISN (JOIN Query) | 1. Buka landing page `index.php`.<br>2. Masukkan NISN pada kotak pencarian cepat.<br>3. Klik Cari. | Kata Kunci: `1234567890` | Menampilkan profil siswa beserta seluruh prestasi berstatus `validated` (hasil query `JOIN`). | Data siswa dan daftar prestasi tervalidasi tampil utuh di beranda. | **PASS** |

---

## 3. KATALOG BUKTI PENGUJIAN (*SCREENSHOT DOKUMENTASI*)

*(Tempelkan tangkapan layar antarmuka aplikasi pada setiap kotak di bawah ini saat menyusun di Google Docs)*

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 01: HALAMAN REGISTRASI & FORMULIR INPUT LENGKAP]                                      |
|                                                                                                   |
| Keterangan: Menampilkan antarmuka registrasi siswa baru yang mencakup 10-digit NISN, Nama,       |
| Kelas, Alamat, Gmail, Password, dan tombol upload pas foto formal.                               |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 02: PENGUJIAN VALIDASI FORMULIR (PESAN ERROR)]                                        |
|                                                                                                   |
| Keterangan: Menampilkan penanganan error ketika pengguna menginput NISN kurang dari 10 digit      |
| atau membiarkan kolom wajib dalam keadaan kosong.                                                |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 03: HALAMAN LOGIN SISTEM (AUTH VIEW)]                                                 |
|                                                                                                   |
| Keterangan: Antarmuka login dengan dukungan pengenalan ganda (NISN atau Alamat Gmail) serta       |
| opsi visibilitas kata sandi dan link menuju pendaftaran akun.                                    |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 04: DASHBOARD UTAMA SISWA]                                                            |
|                                                                                                   |
| Keterangan: Tampilan workspace siswa setelah login berhasil, menampilkan kartu profil identitas,  |
| ringkasan jumlah prestasi diajukan, dan navigasi menu sidebar.                                   |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 05: FORMULIR PENGAJUAN PRESTASI & UPLOAD SERTIFIKAT]                                  |
|                                                                                                   |
| Keterangan: Antarmuka pengunggahan capaian lomba (nama lomba, bidang kompetisi, serta lampiran   |
| dokumen sertifikat bukti fisik).                                                                  |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 06: TABEL RIWAYAT PRESTASI SISWA (STATUS PENDING)]                                    |
|                                                                                                   |
| Keterangan: Menampilkan tabel daftar prestasi siswa dengan lencana status kuning "Pending Review" |
| sebelum diverifikasi oleh administrator sekolah.                                                 |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 07: DASHBOARD ADMINISTRATOR & KURASI VALIDASI]                                        |
|                                                                                                   |
| Keterangan: Panel kendali admin yang menampilkan antrean pengajuan prestasi siswa yang           |
| memerlukan peninjauan keaslian dokumen sertifikat.                                               |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 08: TINJAUAN BUKTI SERTIFIKAT & TOMBOL AKSI APPROVE]                                  |
|                                                                                                   |
| Keterangan: Modal pratinjau dokumen sertifikat yang diunggah siswa beserta tombol keputusan      |
| "Validasi (Setujui)" atau "Tolak".                                                                |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 09: PRESTASI BERUBAH STATUS "VALIDATED" (HIJAU)]                                      |
|                                                                                                   |
| Keterangan: Tampilan tabel setelah admin menekan tombol validasi, di mana lencana status berubah  |
| menjadi hijau "Validated".                                                                        |
+---------------------------------------------------------------------------------------------------+
```

```
+---------------------------------------------------------------------------------------------------+
| [SCREENSHOT 10: LANDING PAGE PUBLIK & PENCARIAN CEPAT NISN (QUERY JOIN)]                         |
|                                                                                                   |
| Keterangan: Halaman publik tanpa login yang mendemonstrasikan pencarian NISN dan menampilkan      |
| hasil penggabungan tabel identitas siswa dengan daftar prestasi tervalidasi.                     |
+---------------------------------------------------------------------------------------------------+
```

---

## 4. LOG PENCATATAN KENDALA & PERBAIKAN (*BUG REPORT LOG*)

| No | Modul | Deskripsi Kendala / Temuan | Tingkat Keparahan | Status Perbaikan | Solusi yang Diterapkan |
| :---: | :--- | :--- | :---: | :---: | :--- |
| 1 | Auth | Ukuran upload foto tidak dibatasi di sisi antarmuka. | Sedang (*Medium*) | Selesai (*Resolved*) | Ditambahkan atribut `accept="image/*"` dan validasi ukuran maksimal 2MB pada form HTML dan PHP. |
| 2 | Siswa | Halaman admin sempat bisa dibuka langsung bila mengetik URL. | Tinggi (*High*) | Selesai (*Resolved*) | Penerapan fungsi guard `cekAdmin()` di baris paling awal berkas `admin/dashboard.php`. |
| 3 | Tampilan | Tabel riwayat melebar keluar layar pada perangkat seluler. | Rendah (*Low*) | Selesai (*Resolved*) | Pembungkusan elemen tabel ke dalam kontainer berkelas `overflow-x-auto`. |

---

## 5. MATERI WAJIB EVALUASI INDIVIDU GURU (PENGUASAAN 50%)

Sebagai Quality Assurance dan Frontend Developer, Anda wajib memahami arsitektur database di balik antarmuka ini jika ditunjuk guru secara acak:

### 5.1 Penjelasan Primary Key (PK) & Foreign Key (FK)
* **Primary Key (Kunci Utama):** Kolom unik yang menjadi pembeda setiap baris data.
  * Pada tabel `users`: `id_user` (Auto Increment) dan `nisn` (Unik).
  * Pada tabel `prestasi`: `id_prestasi`.
  * Pada tabel `portofolio`: `id_portofolio`.
* **Foreign Key (Kunci Tamu):** Kolom yang mereferensikan Primary Key dari tabel lain untuk membentuk relasi.
  * Kolom `nisn` pada tabel `prestasi` dan `portofolio` bertindak sebagai **Foreign Key** yang merujuk ke kolom `nisn` pada tabel `users`.
  * **Relasi:** *One-to-Many* (Satu siswa dapat memiliki banyak prestasi dan banyak portofolio).

### 5.2 Contoh Query JOIN yang Digunakan pada Fitur
```sql
SELECT 
    prestasi.id_prestasi,
    prestasi.prestasi AS nama_lomba,
    prestasi.bidang_prestasi,
    prestasi.bukti_prestasi,
    prestasi.status,
    users.nama AS nama_siswa,
    users.kelas,
    users.jurusan,
    users.pas_foto
FROM prestasi
INNER JOIN users ON prestasi.nisn = users.nisn
WHERE prestasi.status = 'validated'
ORDER BY prestasi.id_prestasi DESC;
```
> **Cara Menjelaskan ke Guru Saat Ujian:**  
> *"Fungsi query `INNER JOIN` di atas adalah untuk menggabungkan tabel `prestasi` dengan tabel `users` berdasarkan kesamaan nomor NISN. Dengan relasi ini, sistem dapat menampilkan data lengkap siswa (nama, kelas, jurusan, foto) berdampingan dengan sertifikat prestasinya di halaman depan tanpa perlu membuat tabel yang berantakan."*

---

### PENGESAHAN LAPORAN

| Disusun Oleh (Frontend & QA): | Diketahui Oleh (Backend Developer): | Mengetahui (Guru Pembimbing): |
| :---: | :---: | :---: |
| <br><br>_____________________<br>**(Nama Anda)** | <br><br>_____________________<br>**(Nama Rekan Backend)** | <br><br>_____________________<br>**(Guru Pengampu)** |

