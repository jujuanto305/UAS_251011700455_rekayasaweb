# UAS_251011700455 - Jadwal Kereta Api

Butuh PHP 8.2+ (ekstensi gd, pdo_mysql, pdo_sqlite), Composer, MySQL.

1. Buat project, lalu pasang PDF:

       composer create-project laravel/laravel UAS_251011700455
       cd UAS_251011700455
       composer require barryvdh/laravel-dompdf

2. Salin folder app, database, resources, routes, tests dari ZIP ke project (timpa file lama).
3. Buat database:  CREATE DATABASE db_uas_251011700455;
4. Atur .env (hapus tanda # pada baris DB):

       DB_CONNECTION=mysql
       DB_HOST=127.0.0.1
       DB_PORT=3306
       DB_DATABASE=db_uas_251011700455
       DB_USERNAME=root
       DB_PASSWORD=

5. Jalankan:

       php artisan migrate:fresh --seed
       php artisan storage:link
       php artisan serve

Buka http://127.0.0.1:8000. Login: admin / admin12345.
Catatan: migrate:fresh menghapus semua tabel di database tersebut.

## Testing
Otomatis (memakai SQLite di memori):  php artisan test --filter=JadwalKeretaTest

Manual:
| Uji | Hasil yang diharapkan |
|---|---|
| Buka /jadwal tanpa login | Diarahkan ke /login |
| Simpan form kosong | Pesan "wajib diisi" muncul |
| Tiba sebelum berangkat | Ditolak |
| Stasiun awal = tujuan | Ditolak |
| Tambah, lihat, edit, hapus | Berhasil, kembali ke daftar |
| Export PDF | File laporan terunduh |
