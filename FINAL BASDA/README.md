# FINALBASDA — Rental Kamera (Sederhana)

Instruksi singkat untuk menjalankan project di XAMPP (Windows).

1) Import database
- Gunakan `database_rental_kamera_clean.sql` (file ini sudah mengatur FOREIGN KEY dengan ON DELETE CASCADE).
- Buka `phpMyAdmin` atau MySQL CLI dan impor file tersebut.

2) Lokasi project
- Letakkan folder `FINALBASDA` di `C:\xampp\htdocs\`.

3) Koneksi database
- File: `db_connect.php` menggunakan host `localhost`, user `root`, password `''`, database `rental_kamera`.
  Jika kredensial berbeda, sesuaikan file tersebut.

4) Jalankan aplikasi
- Akses di browser: `http://localhost/FINALBASDA/`

5) Fitur yang disediakan
- Daftar Pelanggan: lihat data, tambah, ubah, hapus.
- Hapus Pelanggan: karena FK `transaksi.id_pelanggan` memakai `ON DELETE CASCADE`, menghapus pelanggan akan otomatis menghapus transaksi terkait.

6) File penting
- `index.php` — halaman utama.
- `insert.php`, `edit.php`, `delete.php` — operasi CRUD sederhana.
- `db_connect.php` — koneksi DB dan session untuk flash message.
- `style.css` — styling minimal.
- `database_rental_kamera_clean.sql` — script import bersih.

7) Catatan keamanan
- Ini contoh sederhana untuk lingkungan lokal. Untuk produksi, tambahkan proteksi CSRF, validasi input lebih ketat, dan jangan gunakan `root` tanpa password.

Jika mau, saya bisa: (a) tambahkan konfirmasi visual setelah delete, (b) tambahkan halaman transaksi, atau (c) terapkan autentikasi dasar.
# 📷 Sistem Rental Kamera - Panduan Lengkap

Aplikasi web manajemen pelanggan, kamera, dan pegawai untuk rental kamera.

---

## 🚀 Setup Cepat

### 1. Import Database

1. Buka **phpMyAdmin**: http://localhost/phpmyadmin
2. Klik tab **Import**
3. Pilih file: **`database_rental_kamera_clean.sql`** (yang sudah diperbaiki)
4. Klik tombol **Upload**
5. Database akan dibuat otomatis dengan tabel dan data sampel

> **Catatan**: Jika ingin import ulang, file ini akan otomatis menghapus database lama terlebih dahulu.

### 2. Struktur File di `c:\xampp\htdocs\FINALBASDA\`

```
📁 FINALBASDA/
├── 📄 index.php                          (Halaman utama - daftar pelanggan & kamera)
├── 📄 insert.php                         (Form tambah pelanggan)
├── 📄 edit.php                           (Form edit pelanggan)
├── 📄 delete.php                         (Konfirmasi & proses hapus pelanggan)
├── 📄 db_connect.php                     (Koneksi database)
├── 📄 style.css                          (Gaya tampilan)
├── 📄 README.md                          (File ini)
├── 📄 database_rental_kamera_clean.sql   (Database SQL - GUNAKAN INI)
└── 📄 database final project.sql         (Versi lama - bisa dihapus)
```

### 3. Buka di Browser

```
http://localhost/FINALBASDA/index.php
```

---

## 📖 Fitur Aplikasi

| Halaman | Fungsi |
|---------|--------|
| **index.php** | Tampilkan daftar pelanggan & kamera, tombol Edit/Hapus |
| **insert.php** | Form untuk menambah pelanggan baru |
| **edit.php** | Form untuk mengubah data pelanggan |
| **delete.php** | Konfirmasi penghapusan + cek transaksi terkait |

---

## 🔐 Keamanan

- ✅ Menggunakan **Prepared Statement** untuk mencegah SQL Injection
- ✅ Input di-escape dengan `htmlspecialchars()` untuk XSS protection
- ✅ Database transaction untuk konsistensi data saat hapus
- ✅ Validasi input di sisi server

---

## ⚠️ Catatan Penting

### Menghapus Pelanggan dengan Transaksi Terkait

Jika pelanggan memiliki transaksi di tabel `transaksi`, Anda akan diminta untuk:
- **Pilihan 1**: Hapus pelanggan beserta semua transaksi terkaitnya
- **Pilihan 2**: Batal (kembali ke daftar)

Sistem akan **otomatis menghapus transaksi terlebih dahulu**, lalu pelanggan, dalam satu transaksi database agar data tetap konsisten.

---

## 🗄️ Struktur Database

### Tabel: `pelanggan`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id_pelanggan` | INT, PK, AI | ID unik pelanggan |
| `nama_pelanggan` | VARCHAR(100) | Nama pelanggan (wajib) |
| `no_hp` | VARCHAR(20) | Nomor HP |
| `kota` | VARCHAR(50) | Kota asal |

### Tabel: `kamera`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id_kamera` | INT, PK, AI | ID unik kamera |
| `nama_kamera` | VARCHAR(100) | Nama kamera (wajib) |
| `jenis` | VARCHAR(50) | Jenis (DSLR, Mirrorless, dll) |
| `harga_sewa` | INT | Harga sewa per hari |

### Tabel: `pegawai`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id_pegawai` | INT, PK, AI | ID unik pegawai |
| `nama_pegawai` | VARCHAR(100) | Nama pegawai (wajib) |
| `jabatan` | VARCHAR(50) | Jabatan (Admin, Kasir, dll) |
| `no_hp` | VARCHAR(20) | Nomor HP |

### Tabel: `transaksi`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id_transaksi` | INT, PK, AI | ID unik transaksi |
| `id_pelanggan` | INT, FK | Referensi ke `pelanggan` |
| `id_kamera` | INT, FK | Referensi ke `kamera` |
| `id_pegawai` | INT, FK | Referensi ke `pegawai` |

---

## 🔧 Konfigurasi Database

Jika MySQL Anda menggunakan password atau host berbeda, edit file `db_connect.php`:

```php
$host = 'localhost';     // host MySQL
$user = 'root';          // user MySQL
$pass = '';              // password MySQL (kosong = default XAMPP)
$dbname = 'rental_kamera'; // nama database
```

---

## 💡 Opsional: Aktifkan ON DELETE CASCADE

Jika Anda ingin penghapusan pelanggan **otomatis menghapus transaksi terkait** tanpa konfirmasi, buka phpMyAdmin dan jalankan SQL ini:

```sql
ALTER TABLE transaksi DROP FOREIGN KEY fk_tr_pelanggan;
ALTER TABLE transaksi
  ADD CONSTRAINT fk_tr_pelanggan
  FOREIGN KEY (id_pelanggan)
  REFERENCES pelanggan(id_pelanggan)
  ON DELETE CASCADE;
```

> **Catatan**: Ini mengubah perilaku database permanen. Gunakan hanya jika Anda paham konsekuensinya.

---

## 🆘 Troubleshooting

| Masalah | Solusi |
|---------|--------|
| `Cannot delete or update a parent row` | Pelanggan memiliki transaksi. Gunakan halaman Delete untuk hapus beserta transaksi. |
| `Gagal terhubung ke database` | Cek username/password/hostname di `db_connect.php`. Pastikan MySQL running. |
| `Table already exists` | Database sudah ada. Gunakan file `database_rental_kamera_clean.sql` yang akan auto-drop database lama. |
| Halaman error/blank | Cek browser console (F12) atau error log XAMPP di `C:\xampp\apache\logs\` |

---

## 📝 Lisensi & Catatan

Aplikasi ini dibuat sebagai contoh pembelajaran CRUD (Create, Read, Update, Delete) dengan PHP & MySQL.

**Dibuat**: Desember 2025  
**Stack**: PHP 7.x, MySQL 5.7+, HTML5, CSS3

---

Selamat menggunakan! 🎉
