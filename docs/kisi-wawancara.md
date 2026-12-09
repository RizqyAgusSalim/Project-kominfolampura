# Kisi-Kisi Wawancara & Tanya-Jawab Teknis (30 Pertanyaan)

Disusun berdasarkan kode aktual pada repositori SIPAD untuk persiapan sesi uji tatap muka tanpa AI.

---

### A. Arsitektur & Database (1–8)
1. **Mengapa logika bisnis ditaruh di `Services/` (`StatusTransitionService`, `PermintaanService`) bukan langsung di Controller?**
   Agar controller tetap tipis dan logika yang sama (misalnya aturan transisi status & pembuatan tiket) bisa dipakai ulang oleh Web maupun API tanpa duplikasi.
2. **Bagaimana cara men-generate `kode_tiket` `REQ-YYYY-0001` agar tidak bentrok saat ada tiket yang dihapus?**
   Di `PermintaanService::generateKodeTiket()`, query memakai `Permintaan::withTrashed()` (menghitung termasuk yang di-soft delete) dan mengecek `exists()` dalam loop agar tetap unik terhadap constraint `UNIQUE` di DB.
3. **Mengapa `permintaan` memakai `SoftDeletes`?**
   Agar saat Operator menghapus tiket berstatus `diajukan`, barisnya tidak hilang permanen sehingga relasi `riwayat_status` (yang memakai `restrictOnDelete`) tetap utuh untuk jejak audit.
4. **Bagaimana cara memastikan `riwayat_status` bersifat append-only (tidak bisa diubah/dihapus)?**
   (1) Tidak ada route `PUT`/`PATCH`/`DELETE` untuk `riwayat_status`, (2) FK `permintaan_id` memakai `restrictOnDelete`, (3) di `RiwayatStatus::booted()`, event `updating` dan `deleting` melempar `LogicException`.
5. **Mengapa kolom enum di migration menggunakan `string` bukan tipe `ENUM` SQL?**
   Agar lebih portabel antara MySQL/MariaDB dan SQLite (yang dipakai PHPUnit in-memory), sementara validasi nilai tetap dijaga oleh PHP Backed Enum (`App\Enums\*`) dan `Rule::enum(...)`.
6. **Apa fungsi composite index `['perangkat_daerah_id', 'status']` dan `['developer_id', 'status']` pada tabel `permintaan`?**
   Mempercepat query daftar dan statistik dashboard yang hampir selalu memfilter berdasarkan instansi (untuk Operator) atau developer (untuk Developer) sekaligus status.
7. **Bagaimana urutan seeder dijalankan dan mengapa urutannya penting?**
   `PerangkatDaerahSeeder` → `UserSeeder` → `PermintaanSeeder`. Urutan ini wajib karena `users` membutuhkan `perangkat_daerah_id`, dan `permintaan` membutuhkan `pemohon_id` serta `developer_id`.
8. **Bagaimana `PermintaanSeeder` memastikan `riwayat_status` pada 15 data uji konsisten?**
   Seeder memanggil `StatusTransitionService::transition()` secara berurutan dari `diajukan` hingga status target masing-masing tiket.

### B. Autentikasi, RBAC & Keamanan (9–18)
9. **Bagaimana alur login web dengan `username`?**
   `AuthController@login` memvalidasi input, memeriksa apakah user aktif (`is_active`), lalu memanggil `Auth::attempt(['username' => ..., 'password' => ..., 'is_active' => true])` dan meregenerasi session ID (`$request->session()->regenerate()`).
10. **Bagaimana cara mencegah brute-force pada halaman login?**
    Route `POST /login` (web dan API) dilindungi middleware `throttle:login` yang dikonfigurasi di `AppServiceProvider` sebanyak maksimal 5 percobaan per menit per kombinasi `username` + IP.
11. **Apa yang terjadi jika akun dinonaktifkan (`is_active = false`) saat masih login?**
    Middleware `EnsureRole` memeriksa `$user->is_active` pada setiap request. Untuk web, user langsung di-logout dan diarahkan ke login; untuk API, mengembalikan JSON 403.
12. **Bagaimana mencegah IDOR (Operator A mengakses tiket Operator B lewat URL `/permintaan/{id}`)?**
    Di `PermintaanController@show` (dan `Api\PermintaanController@show`), server memanggil `Gate::authorize('view', $permintaan)` yang menjalankan `PermintaanPolicy::view()` untuk mencocokkan `perangkat_daerah_id`. Jika berbeda, server membalas **403**.
13. **Bagaimana Developer dibatasi agar hanya melihat tugas miliknya?**
    Query di daftar & dashboard menggunakan `Permintaan::visibleTo($user)` yang menambahkan `where('developer_id', $user->id)` untuk peran Developer, dan `PermintaanPolicy::view()` menolak akses 403 jika `developer_id` berbeda.
14. **Mengapa menyembunyikan tombol di UI saja tidak cukup untuk keamanan?**
    Pengguna tetap bisa mengirim HTTP request langsung lewat `curl`/Postman/DevTools. Karena itu `StatusTransitionService` dan `PermintaanPolicy` selalu memvalidasi peran dan kepemilikan di server.
15. **Bagaimana aplikasi mencegah SQL Injection?**
    Seluruh query memakai Eloquent ORM dan Query Builder berparameter (`where`, `create`, `update`), tanpa penggabungan string input pengguna ke dalam raw SQL.
16. **Bagaimana aplikasi mencegah XSS di Blade dan JavaScript?**
    Di Blade selalu memakai `{{ ... }}` (bukan `{!! !!}`). Di JavaScript (`permintaan-detail.js`, `dashboard.js`), pembaruan DOM hanya memakai `.textContent` dan `document.createElement()`, bukan `innerHTML`.
17. **Bagaimana proteksi CSRF diterapkan pada form dan AJAX?**
    Semua form Blade menyertakan `@csrf`, sedangkan request `fetch()` pada `permintaan-detail.js` membaca token dari `<meta name="csrf-token">` dan mengirimkannya di header `X-CSRF-TOKEN`.
18. **Bagaimana keamanan upload dan unduh berkas lampiran?**
    Validasi `StorePermintaanRequest` memeriksa ekstensi (`pdf,jpg,jpeg,png`) dan ukuran (`max:2048` KB). `LampiranService` memeriksa MIME nyata (`getMimeType()`), menyimpan berkas dengan nama UUID acak di disk `local` (`storage/app/private`, tidak dapat diakses langsung lewat URL publik), dan unduh hanya lewat `LampiranController@download` yang memeriksa `Gate::authorize('view', $lampiran->permintaan)`.

### C. State Machine & Transisi Status (19–22)
19. **Jelaskan alur `POST /permintaan/{id}/transisi` dari route sampai database.**
    Request melewati middleware `auth` & `role` → `TransisiRequest` memvalidasi format → `TransisiController` memanggil `StatusTransitionService::transition()` → service mengecek peta `ALLOWED_TRANSITIONS`, peran aktor, `developer_id`, dan field wajib (`alasan`/`catatan`/`developer_id`/`prioritas`) → `DB::transaction` menyimpan status baru dan membuat baris `riwayat_status` → controller membalas JSON.
20. **Apa yang terjadi jika Admin mencoba mengubah status menjadi `dikerjakan`?**
    `ALLOWED_TRANSITIONS['disetujui']['dikerjakan']` mensyaratkan role `developer`, sehingga `StatusTransitionService` melempar `AuthorizationException` (HTTP **403**).
21. **Apa yang terjadi jika tiket berstatus `diajukan` langsung dikirim ke `selesai`?**
    `'selesai'` tidak ada di `ALLOWED_TRANSITIONS['diajukan']`, sehingga service melempar `InvalidTransitionException` yang dirender menjadi HTTP **422** dengan pesan `"Transisi status dari 'diajukan' ke 'selesai' tidak diizinkan."`.
22. **Mengapa perubahan status dan penulisan `riwayat_status` dibungkus `DB::transaction`?**
    Agar bersifat atomik: jika salah satu gagal (misal penulisan riwayat error), perubahan status pada tabel `permintaan` ikut di-rollback sehingga data tidak pernah tidak sinkron.

### D. REST API & Sanctum (23–27)
23. **Apa perbedaan autentikasi Web dan REST API pada SIPAD?**
    Web menggunakan **session + cookie** (guard `web` + CSRF), sedangkan API menggunakan **Bearer Token** via Laravel Sanctum (`auth:sanctum`, tanpa state session).
24. **Bagaimana cara kerja `POST /api/logout`?**
    Memanggil `$request->user()->currentAccessToken()?->delete()` untuk mencabut token yang sedang dipakai dari tabel `personal_access_tokens`, sehingga token tersebut langsung tidak berlaku lagi (401).
25. **Bagaimana API memastikan selalu menjawab JSON meskipun klien lupa mengirim header `Accept: application/json`?**
    Di `bootstrap/app.php`, `$exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*') || $request->expectsJson())` memaksa seluruh error pada prefix `api/*` dirender sebagai JSON.
26. **Bagaimana format respons error 422 dan 500 pada API?**
    422 mengembalikan `{ success: false, message, data: null, errors: { field: [...] } }`. 500 mengembalikan pesan generik `{ success: false, message: "Terjadi kesalahan pada server...", data: null }` tanpa membocorkan stack trace.
27. **Mengapa pada `SipadApiTest` perlu memanggil `$this->app['auth']->forgetGuards()` saat berganti token dalam satu method test?**
    Karena dalam satu siklus proses PHPUnit, guard Sanctum men-cache user yang sudah terautentikasi pada request sebelumnya; `forgetGuards()` mereset cache tersebut agar request berikutnya benar-benar mengecek token baru.

### E. Frontend, Deployment & Uji (28–30)
28. **Bagaimana tampilan web dibuat responsif untuk layar 360px?**
    Sidebar desktop 240px disembunyikan di `<992px` dan digantikan `offcanvas` Bootstrap, grid kartu memakai `col-6` di ponsel, tombol memiliki `min-height: 44px`, dan tabel dibungkus `.table-responsive` + DataTables `responsive: true` sehingga `body` tidak scroll horizontal.
29. **Bagaimana fitur polling dashboard berjalan tanpa reload halaman?**
    `public/js/dashboard.js` memanggil `fetch('/dashboard/stats')` setiap 30 detik (dan saat tombol "Muat ulang" diklik), lalu memperbarui angka pada elemen `[data-stat-key]` memakai `textContent`.
30. **Apa langkah agar proyek berjalan setelah `git clone` di server baru?**
    Masuk `backend/`, jalankan `composer install`, salin `.env.example` ke `.env`, `php artisan key:generate`, atur kredensial DB di `.env`, buat database kosong, lalu jalankan `php artisan migrate:fresh --seed`.
