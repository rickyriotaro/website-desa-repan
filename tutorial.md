# Tutorial Instalasi dan Penggunaan Website Desa Laravel

Dokumen ini akan memandu Anda melalui proses instalasi dan penggunaan project Website Desa berbasis Laravel.

## 🚀 **Persyaratan Sistem**

Pastikan sistem Anda memenuhi persyaratan berikut:

-   **PHP:** Versi 8.1 atau lebih tinggi
-   **Composer:** Tool manajemen dependensi PHP
-   **Node.js & npm/yarn:** Untuk mengelola aset frontend (Tailwind CSS)
-   **Database:** MySQL (direkomendasikan) atau SQLite

## 📦 **Langkah-langkah Instalasi**

Ikuti langkah-langkah di bawah ini untuk menginstal dan menjalankan project:

1.  **Ekstrak File Project:**
    Ekstrak file `website-desa.zip` ke lokasi yang Anda inginkan. Anda akan mendapatkan folder `website-desa`.

2.  **Navigasi ke Direktori Project:**
    Buka terminal atau command prompt, lalu navigasikan ke direktori project:
    ```bash
    cd website-desa
    ```

3.  **Instal Dependensi PHP:**
    Jalankan Composer untuk menginstal semua dependensi PHP yang diperlukan:
    ```bash
    composer install
    ```

4.  **Instal Dependensi JavaScript:**
    Instal dependensi Node.js (untuk Tailwind CSS) menggunakan npm atau yarn:
    ```bash
    npm install
    # atau
    yarn install
    ```

5.  **Konfigurasi Environment:**
    Salin file `.env.example` menjadi `.env`:
    ```bash
    cp .env.example .env
    ```

6.  **Generate Application Key:**
    Buat kunci aplikasi Laravel:
    ```bash
    php artisan key:generate
    ```

7.  **Konfigurasi Database:**
    Buka file `.env` dan sesuaikan konfigurasi database Anda. Jika Anda menggunakan MySQL, pastikan Anda telah membuat database kosong dan masukkan kredensialnya:

    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nama_database_anda
    DB_USERNAME=username_database_anda
    DB_PASSWORD=password_database_anda
    ```

    Jika Anda ingin menggunakan SQLite (untuk pengembangan cepat), ubah `DB_CONNECTION` menjadi `sqlite` dan pastikan ada file `database.sqlite` di folder `database/`:

    ```dotenv
    DB_CONNECTION=sqlite
    # Hapus atau komentari baris DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
    ```

8.  **Jalankan Migrasi Database dan Seeder:**
    Jalankan migrasi untuk membuat tabel database dan seed data awal (termasuk user admin):
    ```bash
    php artisan migrate --seed
    ```
    *Catatan: File `database_export.sql` juga disediakan jika Anda ingin mengimpor database secara manual ke MySQL.* 

9.  **Buat Symlink Storage:**
    Buat symlink untuk folder `storage/public` agar file yang diupload dapat diakses publik:
    ```bash
    php artisan storage:link
    ```

10. **Build Aset Frontend:**
    Kompilasi aset CSS dan JavaScript:
    ```bash
    npm run build
    # atau
    yarn build
    ```

11. **Jalankan Server Laravel:**
    Mulai server pengembangan Laravel:
    ```bash
    php artisan serve
    ```

    Aplikasi akan tersedia di `http://127.0.0.1:8000` (atau port lain jika 8000 sudah digunakan).

## 🔒 **Akses Admin Panel**

Setelah aplikasi berjalan, Anda dapat mengakses admin panel melalui:

-   **URL:** `http://127.0.0.1:8000/login` (sesuaikan port jika berbeda)
-   **Email:** `admin@desa.com`
-   **Password:** `password`

## 💡 **Fitur Utama**

### **Frontend (Publik):**

-   **Beranda:** Sambutan kepala desa, slider kegiatan, ringkasan profil, kegiatan terbaru.
-   **Profil Desa:** Sejarah, visi-misi, struktur organisasi, peta desa (Google Maps embed).
-   **Statistik Desa:** Jumlah penduduk, data usia, pekerjaan, agama, dll.
-   **Berita & Pengumuman:** Daftar berita, detail berita, kategori berita.
-   **Galeri:** Album kegiatan (foto/video).
-   **Potensi Desa:** Kategori (Alam, Budaya, Ekonomi, SDM, Wisata), deskripsi, gambar.
-   **Layanan Surat:** Form pengajuan surat (domisili, usaha, dll), validasi, status pengajuan, cetak PDF.
-   **Agenda:** Daftar kegiatan desa mendatang.
-   **Kontak & Pengaduan:** Form warga, simpan ke DB, tampilkan info kontak desa.

### **Backend (Admin Panel):**

-   **Login Admin:** Menggunakan Laravel Breeze.
-   **Dashboard:** Total data surat, berita, potensi, pengunjung, dsb.
-   **CRUD Profil Desa:** Mengelola informasi profil desa.
-   **CRUD Statistik Desa:** Mengelola data statistik desa.
-   **CRUD Berita & Pengumuman:** Mengelola berita dan pengumuman.
-   **CRUD Galeri:** Mengelola album foto/video.
-   **CRUD Potensi Desa + Kategori:** Mengelola potensi desa dan kategorinya.
-   **Kelola Pengajuan Surat:** Mengubah status pengajuan surat, mencetak PDF.
-   **CRUD Agenda:** Mengelola agenda kegiatan.
-   **Lihat Pesan Kontak/Pengaduan:** Melihat pesan yang dikirim warga.
-   **CRUD Admin User:** Mengelola user admin.

## 🛠️ **Teknologi yang Digunakan**

-   **Framework:** Laravel (versi terbaru)
-   **Frontend:** Tailwind CSS atau Bootstrap (tergantung implementasi)
-   **PDF Generation:** DOMPDF (atau Barryvdh DomPDF)
-   **Authentication:** Laravel Breeze
-   **Database:** MySQL / SQLite

## 📂 **Struktur Project**

Project ini mengikuti struktur standar Laravel dengan beberapa penyesuaian untuk fitur desa:

-   `app/Http/Controllers/Admin`: Controller untuk admin panel.
-   `app/Http/Controllers`: Controller untuk frontend publik.
-   `app/Models`: Model Eloquent untuk setiap tabel database.
-   `database/migrations`: Skema database.
-   `database/seeders`: Data awal untuk database.
-   `resources/views`: File Blade template untuk tampilan frontend dan backend.
-   `routes/web.php`: Rute untuk frontend publik.
-   `routes/admin.php`: Rute untuk admin panel.
-   `public/storage`: Symlink ke `storage/app/public` untuk file yang diupload.

Semoga tutorial ini membantu Anda dalam menggunakan project Website Desa ini. Jika ada pertanyaan lebih lanjut, jangan ragu untuk bertanya.

