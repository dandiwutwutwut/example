# Panduan Instalasi NStore

Halo! Terima kasih telah mengapresiasi karya saya, NStore.
Berikut adalah panduan instalasi yang lebih lengkap agar Anda dapat memasang NStore dengan lancar.

---

## 1. Prasyarat

Sebelum memulai, pastikan server atau komputer lokal Anda memenuhi persyaratan berikut:

- **PHP**: Versi 8.1 atau yang lebih baru.
- **Composer**: Versi 2.x.
- **Web Server**: Apache, Nginx, atau server development bawaan CodeIgniter 4.
- **Database**: MySQL atau MariaDB.
- **Ekstensi PHP**: `intl`, `mbstring`, `json`, dan driver database (`mysqlnd`).

---

## 2. Opsi Instalasi

Pilih salah satu metode instalasi yang paling sesuai dengan lingkungan Anda.

### Opsi A: Instalasi di Komputer Lokal (Development)

Ini adalah cara yang **paling direkomendasikan** untuk mencoba NStore atau untuk pengembangan.

1.  **Unduh & Ekstrak**: Unduh atau kloning repositori NStore ke komputer Anda.
2.  **Buka Terminal**: Buka terminal atau command prompt dan arahkan ke folder root proyek NStore.
3.  **Salin File Environment**: Salin file `env.example` dan ubah namanya menjadi `.env`.
4.  **Install Dependencies**: Jalankan perintah `composer install` untuk mengunduh semua library yang dibutuhkan.
5.  **Konfigurasi `.env`**:
    - Atur `CI_ENVIRONMENT = development` untuk menampilkan pesan error saat pengembangan.
    - Atur `app.baseURL = 'http://localhost:8080/'`.
    - Atur konfigurasi database Anda (host, nama database, user, password).
6.  **Buat Database**: Buat sebuah database kosong melalui phpMyAdmin atau tools sejenis.
7.  **Jalankan Migrasi**: Untuk membuat semua tabel yang dibutuhkan, jalankan perintah:
    ```bash
    php spark migrate
    ```
8.  **Jalankan Seeder**: Untuk membuat data awal seperti akun admin, jalankan:
    ```bash
    php spark db:seed CreateSetting
    php spark db:seed CreateAdmin
    ```
9.  **Jalankan Server**: Terakhir, jalankan server development bawaan CodeIgniter:
    ```bash
    php spark serve
    ```
10. **Selesai!** Buka browser dan akses NStore di `http://localhost:8080`.

---

### Opsi B: Instalasi di Shared Hosting (cPanel)

Metode ini memerlukan penyesuaian struktur folder untuk keamanan yang lebih baik.

1.  **Upload file `/public`**: Upload **semua isi** dari folder `public` ke dalam `public_html` di hosting Anda.
2.  **Buat Folder Aplikasi**: Buat sebuah folder baru di luar `public_html`, misalnya `nstore_app`.
3.  **Upload Sisa File**: Upload semua file dan folder **selain** folder `public` ke dalam folder `nstore_app` yang baru Anda buat.
4.  **Sesuaikan Path**: Edit file `index.php` yang ada di `public_html`. Ubah baris ke-34 untuk menyesuaikan path ke folder aplikasi Anda.
    ```php
    // Ganti baris ini:
    $pathsPath = FCPATH . '../app/Config/Paths.php';

    // Menjadi seperti ini (sesuaikan 'nama_user_hosting' dan 'nstore_app'):
    $pathsPath = '/home/nama_user_hosting/nstore_app/app/Config/Paths.php';
    ```
5.  **Buat Database & Konfigurasi `.env`**: Buat database melalui cPanel. Kemudian, buat file `.env` di dalam folder `nstore_app` dari `env.example`. Sesuaikan `app.baseURL` dengan URL domain Anda dan isi detail koneksi database. Set `CI_ENVIRONMENT = production`.
6.  **Jalankan Migrasi & Seeder**:
    - **Jika ada akses Terminal/SSH**: Jalankan `php spark migrate` dan `php spark db:seed CreateAdmin`.
    - **Jika tidak ada**: Anda perlu mengimpor tabel secara manual **database.sql** ke database melalui phpMyAdmin. Ini lebih mudah, cari saja file .sql disini.

---

### Opsi C: Instalasi di VPS atau Server Pribadi

1.  **Upload/Clone Proyek**: Letakkan semua file proyek di direktori server Anda (misal: `/var/www/nstore`).
2.  **Install Dependencies**: Jalankan `composer install --no-dev` untuk menginstall library versi production.
3.  **Konfigurasi `.env`**: Buat file `.env` dari `env.example`. Set `CI_ENVIRONMENT = production`, sesuaikan `app.baseURL` dan detail database.
4.  **Buat Database**: Buat database di server Anda.
5.  **Migrasi & Seeder**: Jalankan `php spark migrate` dan `php spark db:seed CreateAdmin`.
6.  **Konfigurasi Web Server**: Arahkan *Document Root* web server Anda ke folder `public`.
    - **Contoh Konfigurasi Nginx**:
      ```nginx
      server {
          server_name example.com;
          root /var/www/nstore/public;
          # ... sisa konfigurasi
      }
      ```
7.  **Atur Permission**: Pastikan folder `writable` dapat ditulis oleh web server.
    ```bash
    sudo chown -R www-data:www-data /var/www/nstore/writable
    sudo chmod -R 755 /var/www/nstore/writable
    ```

---

## 3. Akun Default

Setelah instalasi berhasil, Anda bisa login menggunakan akun bawaan:

-   **Email**: `siapa@skiff.com`
-   **Password**: `siapakira`

**Sangat disarankan untuk segera mengganti password setelah login pertama kali.**

---

## 4. Catatan Penting

-   File `.env` berisi informasi sensitif. Pastikan file ini tidak dapat diakses secara publik. Konfigurasi web server yang benar (mengarahkan root ke `/public`) sudah membantu mencegah ini.
-   Tutorial di atas mengasumsikan Anda memiliki pemahaman dasar tentang lingkungan server yang Anda gunakan.

---

Sekali lagi saya ucapkan terima kasih sudah mengapresiasi. Semoga berhasil!

**Kontak**: `fb.me/tsykiw`

------------------------------------------------------------

