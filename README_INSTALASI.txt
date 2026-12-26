================================================================
PANDUAN INSTALASI INSTAN OVERLAY LARAVEL 13 (MODUL 1 - 5)
Aplikasi : SIM-PRAKTIKUM SI-6
Mahasiswa: Cathryne | NIM 0702241051 | Semester V / SI-6
Prodi    : Sistem Informasi - UIN Sumatera Utara Medan
================================================================

1. Pastikan file .env pada proyek Laravel 13 fresh Anda sudah
   terhubung ke database MySQL (DB_CONNECTION=mysql, DB_DATABASE=...,
   DB_USERNAME=..., DB_PASSWORD=...) serta database sudah dibuat.
   (Catatan: Pastikan juga SESSION_DRIVER=database sudah memiliki
   tabel sessions dari migrasi bawaan Laravel 13, atau ubah ke file.)

2. Ekstrak file ZIP ini (`laravel13-overlay-sim-praktikum-si6-cathryne.zip`).

3. Copy-paste seluruh folder (app, database, public, resources, routes)
   ke folder ROOT proyek Laravel 13 Anda. Pilih "Replace / Timpa"
   jika sistem meminta konfirmasi.

   Paket ini TIDAK menyertakan vendor/, node_modules/, .env,
   composer.json, storage/, atau artisan sehingga aman dan tidak
   merusak instalasi Laravel 13 asli Anda.

4. Buka terminal pada folder ROOT proyek Laravel 13 Anda, lalu jalankan:
   php artisan migrate:fresh --seed
   php artisan optimize:clear
   php artisan serve

   (Anti-Bentrok: Migrasi tabel `users` memakai Schema::table()
   dengan pengecekan Schema::hasColumn('users', 'username') sehingga
   tidak bentrok dengan migrasi bawaan 0001_01_01_000000_create_users_table.php.)

5. Akses aplikasi melalui browser di:
   - http://127.0.0.1:8000 (otomatis diarahkan ke /signin atau /main)
   - Atau virtual host Laragon sesuai laporan: http://sim-si6.test/signin

   Catatan CSS: Seluruh tampilan memakai CSS lokal murni di
   public/css/portal-praktikum.css (tanpa @vite), sehingga TIDAK
   perlu menjalankan `npm install` maupun `npm run build`.

6. Akun login default (dari DatabaseSeeder.php):
   - Username : cathryne_si6
   - Email    : cathryne@uinsu.ac.id
   - Password : password123

7. Ringkasan Rute Modul 1 - 5:
   - GET  /                    -> Smart redirect (/main atau /signin)
   - GET  /signin              -> Form Sign-In (name: login)
   - POST /signin              -> Proses Sign-In (name: signin.aksi)
   - GET  /signup              -> Form Registrasi (name: signup)
   - POST /signup              -> Simpan & Auto-Login (name: signup.simpan)
   - GET  /main                -> Beranda Sesi Aktif (name: main)
   - POST /signout             -> Sign-Out Aman (name: signout)
   - CRUD /inventori           -> Modul 3 (Kode otomatis KDB-0001 via Inventori::buatKodeInventori())
   - CRUD /mahasiswa           -> Modul 4 (?cari_mhs= via scopeFilterMahasiswa() + withQueryString())
   - CRUD /dosen               -> Modul 5 (Validasi NIDN 10 digit unik via AturanDosenRequest)

8. Data Awal Seeder:
   - 1 akun user: cathryne_si6 (cathryne@uinsu.ac.id)
   - 4 barang inventori: KDB-0001 s/d KDB-0004 (kode berikut otomatis: KDB-0005)
   - 4 mahasiswa kelas SI-6 (NIM 0702241034, 0702241051, 0702241062, 0702241078)
   - 4 dosen tetap Sistem Informasi (NIDN 2015048801, 2012068304, 2018099006, 2016048802)
================================================================
