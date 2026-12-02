# BoBook 

**BoBook** adalah aplikasi web reservasi *homestay* atau *penginapan* yang dibangun menggunakan PHP murni tanpa *framework*. Aplikasi ini memudahkan pengguna untuk mencari, melihat detail penginapan, dan melakukan pemesanan kamar, serta dilengkapi halaman pengelolaan untuk pemilik atau admin *homestay*.

<img src="assets/img/logo.png" alt="Tampilan Beranda BoBook" width="400" />

## ✨ Fitur Utama

### Pengunjung / Tamu
* **Pencarian & Filter Homestay:** Mencari penginapan berdasarkan lokasi/nama, tanggal *check-in*/*check-out*, dan jumlah tamu.
* **Detail Penginapan:** Melihat foto penginapan, fasilitas, harga per malam, serta ketersediaan kamar, ulasan.
* **Reservasi Online:** Form pemesanan langsung dengan kalkulasi total biaya menginap.
* **Riwayat & Status Pemesanan:** Memantau status reservasi (Menunggu Konfirmasi, Dikonfirmasi, Dibatalkan).

### Admin / Pemilik Homestay
* **Dashboard Ringkasan:** Melihat data homestay, reservasi, user, status.
* **Manajemen (CRUD):** Menambah, mengubah, dan menghapus data homestay, reservasi, ulasan.
* **Konfirmasi Reservasi:** Memverifikasi pembayaran dan mengubah status pesanan tamu.

## 🛠️ Teknologi yang Digunakan

Proyek ini dikembangkan murni tanpa *framework* pihak ketiga:
* **Backend:** PHP Murni
* **Frontend Markup:** XHTML
* **Styling:** CSS Murni
* **Interaktivitas:** JavaScript
* **Database:** MySQL 
* **Web Server:** Apache (XAMPP)

## 📁 Struktur Direktori

```text
TubesPWD_D_6/
├── admin/                 # folder untuk bagian admin (dashboard.php, homestay_form.php, dll)
├── assets/                # folder untuk aset aset seperti (css, js, img)
│   ├── css/               # folder untuk css
│   │   └──  admin/        # untuk css bagian admin
│   ├── img/               # untuk menyimpan aset gambar        
│   └── js/                # untuk menyimpan file js
├── auth/                  # autentikasi (register, login, logout) php
├── database/              # koneksi ke database
├── includes/              # fungsi fungsi untuk mempermudah
├── uploads/               # folder menyimpan gambar dari browser
├── user/                  # folder untuk bagian user
|   ├── reservasi/         # folder untuk bagian reservasi user (bayar, bukti, reservasi, ulasan, dll)
|   └── profil.php         # profil page
├── homestay_detail.php    # detail homestay        
├── index.php              # main page (home)       
└── reservasi_proses.php   # proses untuk reservasi         
```

## 🚀 Cara Menjalankan Proyek (Lokal)

Ikuti langkah-langkah berikut untuk menjalankan **BoBook** di komputer lokal Anda:

### Prasyarat
* Web server lokal seperti **XAMPP** atau **Laragon** (PHP & MySQL).
* Web browser modern (Chrome, Firefox, Edge).

### Langkah Instalasi

1. **Clone atau unduh repositori ini:**
   ```bash
   git clone https://github.com/Set1awanBoby/TubesPWD_D_6.git
   ```
   *(Atau ekstrak file ZIP ke dalam folder `htdocs/` pada XAMPP atau `www/` pada Laragon).*

2. **Buat dan impor database:**
   * Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
   * copy teks pada file **database.sql** tempel pada sql di phpMyAdmin.

3. **Jalankan di browser:**
   Nyalakan modul **Apache** dan **MySQL**, lalu buka browser dan akses:
   ```text
   http://localhost/TubesPWD_D_6
   ```

## 🔐 Akun Demo

* **Admin:** `admin` | Password: `admin123`

## 📄 Lisensi

Proyek ini dibuat untuk tujuan penilaian UAS Pada matakuliah Pemrograman Web Dasar. Bebas digunakan dan dimodifikasi sesuai kebutuhan.
