# 🎬 CinePaws Tix - Aplikasi Tiket Bioskop & Review Terintegrasi
> **Tugas Project Akhir - UAS Pemrograman Berbasis Web (PBW)**

CinePaws Tix adalah aplikasi berbasis web yang dirancang untuk mensimulasikan platform pemesanan tiket bioskop (katalog film) beserta sistem manajemen ulasan (review) film. Aplikasi ini memisahkan hak akses antara **Pembeli (User)** dan **Administrator (Admin)** demi menjaga keamanan data dan alur bisnis.

---

## 👥 Informasi Pengembang
* **Nama:** Zanna Zikraana
* **NPM :** 2408107010094  
* **Repository:** [project-web-zannazikraana](https://github.com/ZANNA-cyber/project-web-zannazikraana)  

---

## 🚀 Fitur Utama Aplikasi

### 🔑 Auth System & Hak Akses (Laravel Breeze)
* **Guest / Publik:** Hanya dapat mengakses halaman utama (*Welcome Page*).
* **Role User (Pembeli):** Setelah login, user dapat melihat katalog film aktif, melihat detail informasi tiket, melakukan pemesanan kursi, mengirim ulasan/komentar, serta melihat riwayat pembelian tiket mereka.
* **Role Admin:** Panel khusus terproteksi middleware untuk mengelola operasional katalog film.

### 💻 Fitur Panel Admin (CRUD)
* **Create (Tambah Film):** Menayangkan jadwal film baru lengkap dengan validasi tipe data (seperti harga tiket wajib berupa angka bulat/integer dan sinopsis wajib diisi).
* **Read (Monitoring):** Dashboard pemantauan real-time untuk melihat seluruh film yang sedang aktif ditayangkan.
* **Update & Delete (Kelola):** Memperbarui detail informasi film atau menghapus film dari daftar katalog dengan aman.

---

## 🛠️ Tech Stack & Library
* **Framework Utama:** Laravel
* **Autentikasi:** Laravel Breeze
* **Database:** MySQL
* **Frontend Styling:** Tailwind CSS & Blade Templating

---

## 📁 Struktur Dump Database (.sql)
File database proyek ini sudah disertakan di dalam root folder repository ini.

Tabel utama yang digunakan meliputi:
1. `users` - Menyimpan kredensial akun user dan admin.
2. `movies` - Menyimpan data katalog film (Judul, Genre, Jam Tayang, Harga, Poster, dan Sinopsis).
3. `reviews` - Menyimpan data ulasan, komentar, dan pemesanan tiket yang terikat dengan user.

---

## ⚙️ Panduan Instalasi & Konfigurasi Lokal

1. **Clone Repository**
   ```bash
   git clone [https://github.com/ZANNA-cyber/project-web-zannazikraana.git](https://github.com/ZANNA-cyber/project-web-zannazikraana.git)
   cd review-film
