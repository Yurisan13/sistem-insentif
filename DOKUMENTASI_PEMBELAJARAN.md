# 📚 Dokumentasi Teknis & Pembelajaran SIPIKA
*(Sistem Pencairan Insentif Karyawan)*

Dokumen ini dibuat secara khusus sebagai **bahan pembelajaran** untuk memahami bagaimana sistem SIPIKA dibangun, arsitektur yang digunakan, serta **library apa saja yang digunakan** dan **apa saja yang harus dipelajari** untuk bisa menguasai atau mengembangkan sistem ini lebih lanjut.

---

## 🛠️ 1. Teknologi (Tech Stack) yang Digunakan

Sistem ini dibangun menggunakan ekosistem pengembangan web modern berbasis PHP. Berikut adalah rincian teknologinya:

*   **Bahasa Pemrograman:** PHP (Minimal versi 8.1)
*   **Framework Utama:** Laravel 10 (Framework backend terpopuler untuk PHP)
*   **Database:** MySQL / MariaDB (Relational Database)
*   **Frontend (Tampilan):** 
    *   **Blade Template Engine:** Mesin template bawaan Laravel.
    *   **Tailwind CSS:** Framework CSS *utility-first* untuk mendesain UI secara cepat dan modern.
    *   **Alpine.js:** Framework JavaScript sangat ringan (ringkas) untuk interaksi UI seperti modal, *dropdown*, dan *alert* tanpa perlu menulis jQuery atau vanilla JS yang panjang.

---

## 📦 2. Daftar Library (Package) yang Digunakan

Berikut adalah daftar library tambahan (di luar framework inti Laravel) yang digunakan dalam aplikasi ini beserta fungsinya:

### A. Library Backend (PHP / Composer)
1.  **`laravel/breeze`** (`^1.29`)
    *   **Fungsi:** Menyediakan sistem Autentikasi dasar yang sudah jadi secara otomatis. Termasuk fitur Login, Register, Forgot Password, dan Reset Password lengkap dengan tampilannya.
2.  **`maatwebsite/excel`** (`^3.1`)
    *   **Fungsi:** Memudahkan proses Import (baca file Excel) dan Export (unduh data menjadi file Excel). Dalam sistem ini, library ini dipakai untuk upload data absensi dari Excel dan mendownload laporan pencairan.
3.  **`laravel/sanctum`** (`^3.3`)
    *   **Fungsi:** Library bawaan Laravel untuk mengamankan API. (Pada aplikasi berbasis web ini, ini hadir sebagai standar bawaan Laravel untuk sistem otentikasi ringan).
4.  **`guzzlehttp/guzzle`** (`^7.2`)
    *   **Fungsi:** Library HTTP client untuk melakukan request ke API pihak ketiga (bawaan wajib dari ekosistem PHP).

### B. Library Frontend (NPM / JS / CSS)
1.  **`Tailwind CSS`**
    *   **Fungsi:** Memberikan gaya/styling (CSS) pada aplikasi dengan menggunakan class praktis (misal: `bg-blue-500`, `text-white`, `p-4`).
2.  **`Alpine.js`**
    *   **Fungsi:** Mengatur state di frontend secara mudah (misalnya untuk membuka/menutup modal, toggle sidebar).
3.  **`Vite`**
    *   **Fungsi:** Module bundler modern yang digunakan Laravel untuk melakukan proses compile (*build*) asset CSS dan JavaScript (Tailwind & Alpine) agar lebih cepat.

---

## 🎓 3. Kurikulum Pembelajaran (Apa Saja yang Harus Dipelajari?)

Jika Anda ingin bisa memodifikasi atau membuat aplikasi serupa, berikut adalah urutan materi yang **HARUS dipelajari (dari Dasar ke Lanjut):**

### 🟢 Tahap 1: Pemahaman Dasar (Wajib)
1.  **PHP Dasar & OOP (Object-Oriented Programming):**
    *   Pelajari tentang Class, Object, Method, Property, dan Inheritance (pewarisan). Laravel sangat bergantung pada konsep OOP.
2.  **Konsep MVC (Model-View-Controller):**
    *   Pahami bagaimana alur kerja MVC. *Model* (untuk database), *View* (untuk tampilan user), dan *Controller* (untuk logika pemrosesan).
3.  **SQL & Relasi Database (MySQL):**
    *   Pahami tabel, kolom, Primary Key, Foreign Key, dan konsep relasi `One-to-One`, `One-to-Many` (misal: 1 User memiliki 1 data Karyawan, 1 Karyawan memiliki banyak data Absensi).

### 🟡 Tahap 2: Menguasai Framework Laravel (Core)
Inilah yang paling penting dipelajari di dokumentasi Laravel:
1.  **Routing (`routes/web.php`):**
    *   Bagaimana membuat URL dan mengarahkannya ke Controller tertentu. (Pelajari juga *Route Grouping* dan *Middleware*).
2.  **Controllers:**
    *   Cara membuat Controller dan menangani Request (input dari user) serta meresponnya.
3.  **Views & Blade Templating:**
    *   Cara menampilkan variabel PHP di HTML menggunakan Blade (misal: `{{ $karyawan->nama }}`).
    *   Cara menggunakan directive Blade seperti `@if`, `@foreach`, `@extends`, dan `@section`.
4.  **Eloquent ORM & Migrations:**
    *   *Migrations:* Cara membuat struktur tabel menggunakan kode PHP tanpa buka PhpMyAdmin.
    *   *Eloquent:* Cara mengambil, menambah, mengubah, dan menghapus data tanpa menulis syntax SQL murni (misal: `User::create(...)` atau `Karyawan::with('absensi')->get()`).
5.  **Middleware & Authentication:**
    *   Cara membatasi halaman. Contoh: Memastikan hanya user dengan role "Owner" yang bisa membuka halaman persetujuan.

### 🟠 Tahap 3: Mempelajari Library Pendukung
Setelah menguasai dasar Laravel, pelajari library yang digunakan di project ini:
1.  **Laravel Breeze:**
    *   Pelajari cara instalasinya (sangat cepat) dan bagaimana memodifikasi tampilan halamannya.
2.  **Laravel Excel (Maatwebsite):**
    *   Baca dokumentasi tentang cara membuat **Export Class** (untuk cetak laporan) dan **Import Class** (untuk membaca baris excel ke dalam database).
3.  **Tailwind CSS Dasar:**
    *   Tidak perlu menghafal, cukup pelajari konsep dasar seperti Spacing (`m`, `p`), Typography (`text-lg`, `font-bold`), Flexbox (`flex`, `justify-center`), dan Grid.
4.  **Alpine.js Dasar:**
    *   Pelajari `x-data`, `x-show`, `x-on:click` (sering dipakai untuk *dropdown/modal* bawaan Breeze).

---

## 🏗️ 4. Arsitektur Database (Model & Relasi) di Aplikasi Ini

Sebagai panduan membaca kode, ini adalah struktur data aplikasi SIPIKA:

1.  **User (`users` table)**
    *   Menyimpan data autentikasi (email, password, dan `role`). Role: `owner`, `accounting`, dan `karyawan`.
2.  **Karyawan (`karyawans` table)**
    *   Menyimpan data biodata pekerja (NIP, Jabatan). Berelasi `BelongsTo` (Dimiliki oleh) `User`.
3.  **Absensi (`absensis` table)**
    *   Menyimpan kehadiran bulanan. Berelasi `BelongsTo` (Dimiliki oleh) `Karyawan`. 
4.  **KalkulasiInsentif (`kalkulasi_insentifs` table)**
    *   Menyimpan hasil hitungan insentif dan potongan (sementara).
5.  **PengajuanPencairan (`pengajuan_pencairans` table)**
    *   Keranjang pengajuan insentif per bulan (Status: *Pending*, *Approved*, *Rejected*).
6.  **PencairanInsentif (`pencairan_insentifs` table)**
    *   Data uang final yang cair ke karyawan.

---

## 📂 5. Memahami Struktur Folder (Bagi Pemula)

Buka folder-folder berikut di editor (VS Code) untuk mulai mempelajari proyek ini:

*   **`routes/web.php`** : Pintu gerbang. Lihat URL apa saja yang tersedia.
*   **`app/Models/`** : Tempat mendefinisikan relasi database.
*   **`app/Http/Controllers/`** : Tempat otak aplikasi (proses hitung, upload, dll).
*   **`resources/views/`** : Tempat file desain antarmuka (UI).
*   **`database/migrations/`** : Cetak biru kolom-kolom database.

---
*Semoga dokumen ini memandu Anda langkah demi langkah (Step-by-Step) untuk memahami pemrograman sistem ini!*
