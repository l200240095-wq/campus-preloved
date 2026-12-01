# Campus Preloved

Campus Preloved adalah platform marketplace internal kampus yang mempertemukan mahasiswa yang ingin menjual barang preloved dengan mahasiswa lain yang membutuhkan barang tersebut dengan harga terjangkau.

## Fitur Utama

- Registrasi dan login mahasiswa.
- Dashboard marketplace.
- Menampilkan dan mencari produk.
- Kategori produk.
- Menambahkan produk untuk dijual.
- Detail produk dan informasi penjual.
- Login dan dashboard admin.
- Pengelolaan produk dan pengguna oleh admin.

## Teknologi

- Laravel 13
- PHP 8.3
- MySQL
- HTML, CSS, JavaScript

## Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/l200240095-wq/campus-preloved.git
   ```

2. Masuk ke folder project:

   ```bash
   cd campus-preloved
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Salin `.env.example` menjadi `.env`:

   ```bash
   copy .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL bernama `campus_preloved`, lalu sesuaikan konfigurasi database di `.env`.

7. Jalankan migrasi:

   ```bash
   php artisan migrate
   ```

8. Jalankan server:

   ```bash
   php artisan serve
   ```


## Tim Pengembang

Project ini dikembangkan sebagai tugas kelompok mata kuliah Pemrograman Web Berbasis Framework.

### Anggota Kelompok
- Alama Brizky 
- Zahrah Nur Rahmah 
- Fidella Aliza Azahra
