# Website Sistem Informasi & Pelayanan Desa

Website profil desa modern yang berfungsi sebagai media informasi publik sekaligus sistem pelayanan administrasi surat menyurat secara online. Dibangun menggunakan Framework Laravel 10 dan Tailwind CSS.

## 🚀 Fitur Utama

### 1. Informasi Publik Desa

-   **Profil Desa**: Sejarah, Visi & Misi, Struktur Organisasi Pemerintah Desa.
-   **Berita & Artikel**: Kabar terbaru seputar kegiatan desa.
-   **Galeri Foto**: Dokumentasi kegiatan desa.
-   **Potensi Desa**: Promosi produk unggulan atau pariwisata desa.
-   **Agenda Kegiatan**: Jadwal kegiatan mendatang.
-   **Statistik Desa**: Visualisasi data demografi penduduk.

### 2. Layanan Administrasi (Layanan Surat)

Fitur unggulan untuk mempermudah warga dalam mengurus administrasi:

-   **Pengajuan Surat Online**: Warga dapat mengajukan permohonan surat (misal: Surat Keterangan Usaha, Domisili, dll) tanpa harus antri.
-   **Lacak Permohonan**: Fitur tracking status surat menggunakan kode resi/nomor pengajuan.
-   **Cetak Mandiri**: (Opsional/Admin) Kemampuan cetak surat otomatis ke format PDF.

### 3. Dashboard Admin

-   Manajemen Konten (Berita, Galeri, Agenda, Potensi).
-   Verifikasi dan pemrosesan pengajuan surat warga.
-   Pengaturan pengguna dan profil instansi.

## 🛠️ Teknologi

-   **Backend**: Laravel 10.x (PHP 8.1+)
-   **Frontend**: Blade Templates + Tailwind CSS
-   **Database**: MySQL / MariaDB
-   **Authentication**: Laravel Breeze
-   **PDF Generation**: `barryvdh/laravel-dompdf` (untuk cetak surat)

## 🔧 Persyaratan Sistem

-   PHP >= 8.1
-   Composer
-   Node.js & NPM
-   Database Driver (MySQL)

## 📦 Instalasi

1. **Clone Repository**

    ```bash
    git clone https://github.com/username/website-desa.git
    cd website-desa
    ```

2. **Install Dependencies**

    ```bash
    composer install
    npm install
    ```

3. **Konfigurasi Environment**

    - Salin file `.env`:
        ```bash
        cp .env.example .env
        ```
    - Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, dll).

4. **Generate Key & Migrasi**

    ```bash
    php artisan key:generate
    php artisan migrate --seed
    ```

5. **Build Assets**

    ```bash
    npm run build
    # Untuk development: npm run dev
    ```

6. **Jalankan Server**
    ```bash
    php artisan serve
    ```
    Akses di `http://localhost:8000`.

## 📂 Struktur Penting

-   `routes/web.php`: Definisi rute untuk halaman depan dan layanan surat.
-   `app/Http/Controllers/LetterRequestController.php`: Logik pengajuan dan pelacakan surat.
-   `resources/views/`: Template tampilan (menggunakan Tailwind).

## 📄 Lisensi

[MIT License](https://opensource.org/licenses/MIT)
