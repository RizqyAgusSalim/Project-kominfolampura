# Pernyataan Penggunaan AI (Draft untuk Ditinjau Peserta)

> **Catatan:** Sesuai kebijakan panitia Uji Kompetensi Full Stack Developer 2026, dokumen ini disusun sebagai deklarasi jujur atas penggunaan instrumen AI selama pengerjaan proyek (di luar sesi tatap muka). Silakan tinjau dan sesuaikan bagian `Nama Peserta` sebelum pengumpulan.

- **Nama Peserta:** ‹Isi Nama Lengkap Anda›
- **Proyek:** SIPAD — Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

---

## 1. Instrumen AI yang Digunakan
- **Google Antigravity** (AI Coding Agent / pair-programmer) pada lingkungan lokal.

## 2. Area Berkas dan Kode yang Dibantu
- **Dokumentasi & Struktur Awal:** `.gitignore`, `docs/ASUMSI.md`, `docs/erd.md`, `docs/catatan-bela-diri.md`, `docs/kisi-wawancara.md`, `README.md`.
- **Database & Model (`/backend`):**
  - `app/Enums/{Role,StatusPermintaan,Prioritas,JenisPermintaan,JenisPerangkatDaerah}.php`
  - `database/migrations/*` dan `database/seeders/*`
  - `app/Models/{User,PerangkatDaerah,Permintaan,RiwayatStatus,Lampiran}.php`
- **Logika Bisnis, Keamanan & Web (`/backend`):**
  - `app/Services/{StatusTransitionService,PermintaanService,LampiranService}.php`
  - `app/Policies/PermintaanPolicy.php` & `app/Http/Middleware/EnsureRole.php`
  - `app/Http/Controllers/Web/*`, `app/Http/Requests/*`
  - `resources/views/**/*.blade.php`, `public/js/{dashboard,permintaan-detail}.js`
- **REST API & Pengujian (`/backend` & `/docs`):**
  - `app/Helpers/ApiResponse.php`, `app/Http/Resources/*`, `app/Http/Controllers/Api/*`
  - `bootstrap/app.php` (penangan exception JSON `api/*`), `routes/{web,api}.php`
  - `tests/Feature/{SipadWebTest,SipadApiTest,ExampleTest}.php`
  - `docs/sipad.postman_collection.json`

## 3. Metode dan Bentuk Bantuan
1. **Perencanaan & Struktur Kode:** Menyusun arsitektur MVC + Service layer + Policy agar sesuai dengan `PRD.md` dan `DESIGN.md` dengan pola konvensional yang mudah dipahami.
2. **Penulisan Kode & Refactoring:** Membantu menulis kode boilerplate Laravel (migration, model, resource, Blade Bootstrap 5, JS `fetch()`, dan feature test) menggunakan data dummy fiktif.
3. **Penjelasan & Persiapan Bela Diri:** Menyusun ringkasan alur request dan daftar tanya-jawab teknis (`docs/catatan-bela-diri.md`, `docs/kisi-wawancara.md`) untuk membantu peserta memahami setiap baris kode.

## 4. Strategi Verifikasi oleh Peserta
1. **Migrasi & Seeding Nyata:** Menjalankan `php artisan migrate:fresh --seed` pada database MySQL XAMPP (`sipad`) dan memeriksa isi tabel melalui phpMyAdmin (`5` perangkat daerah, `5` user, `15` permintaan, `44` riwayat status).
2. **Pengujian Otomatis (PHPUnit):** Menjalankan `php artisan test` (12 test, 80 assertions lulus) untuk menguji login 5 akun, akun nonaktif, alur end-to-end, penolakan transisi tidak sah (422), proteksi IDOR/RBAC (403), validasi upload, append-only `RiwayatStatus`, dan 5 endpoint REST API.
3. **Fresh Clone Test & Audit Keamanan:** Menguji clone repositori ke direktori baru (`composer install`, `.env`, `key:generate`, `php artisan test`) serta memeriksa ketiadaan raw SQL, `{!! !!}`, `innerHTML`, atau file `.env` yang ter-track Git.
4. **Uji Manual:** Menguji alur login dan interaksi antarmuka secara langsung melalui browser (`php artisan serve`).
