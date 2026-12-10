# Log Penggunaan AI (`docs/ai-log.md`)

> Catatan append-only untuk transparansi penggunaan AI selama proyek Uji Kompetensi Full Stack Developer 2026.

## 2026-12-09 19:41 WIB — Fase 0: Inisialisasi Struktur & Dokumentasi Awal
- **Area/berkas:** `.gitignore`, `docs/ASUMSI.md`, `docs/ai-log.md`, `docs/catatan-bela-diri.md`, penyalinan dokumen referensi ke root & `docs/`.
- **Bentuk bantuan:** Menyiapkan struktur folder (`/backend`, `/mobile`, `/docs`, `/release`), aturan `.gitignore` untuk Laravel & Flutter, dan mencatat asumsi teknis awal.
- **Verifikasi peserta:** Memeriksa daftar file dan isi `.gitignore` memastikan `.env`, `vendor/`, dan file sensitif tidak di-track Git.

## 2026-12-09 20:02 WIB — Fase 1 & 2: Database, Core Web, RBAC, AJAX & Dashboard
- **Area/berkas:** `backend/app/Enums/*`, `backend/database/migrations/*`, `backend/app/Models/*`, `backend/database/seeders/*`, `backend/app/Services/{StatusTransitionService,PermintaanService,LampiranService}.php`, `backend/app/Policies/PermintaanPolicy.php`, `backend/app/Http/Middleware/EnsureRole.php`, `backend/app/Http/Controllers/Web/*`, `backend/resources/views/*`, `backend/public/js/{dashboard,permintaan-detail}.js`, `backend/tests/Feature/SipadWebTest.php`, `docs/erd.md`.
- **Bentuk bantuan:** Menulis skema DB, seeder konsisten, state machine `StatusTransitionService`, Policy + query scope `visibleTo`, UI Bootstrap 5 responsif 360px, DataTables, AJAX transisi & polling dashboard, serta feature test.
- **Verifikasi peserta:** Menjalankan `php artisan migrate:fresh --seed` dan `php artisan test` (seluruh test suite lulus).

## 2026-12-09 20:47 WIB — Fase 3: REST API (Sanctum) & Koleksi Postman
- **Area/berkas:** `backend/routes/api.php`, `backend/bootstrap/app.php`, `backend/app/Helpers/ApiResponse.php`, `backend/app/Http/Resources/{UserResource,PermintaanResource,PermintaanDetailResource}.php`, `backend/app/Http/Controllers/Api/{AuthController,PermintaanController}.php`, `backend/tests/Feature/SipadApiTest.php`, `docs/sipad.postman_collection.json`.
- **Bentuk bantuan:** Menginstal Sanctum, membuat 5 endpoint API sesuai PRD §6, menyeragamkan respons JSON `{success,message,data,meta}` + exception handler JSON (401/403/404/422/500), koleksi Postman, dan feature test API.
- **Verifikasi peserta:** Menjalankan `php artisan route:list --path=api` (5 route) dan `php artisan test` (seluruh test Web & API lulus).

## 2026-12-09 21:05 WIB — Fase 5: Audit Akhir, Fresh Clone Test & Dokumentasi
- **Area/berkas:** `backend/storage/**/.gitignore`, `README.md`, `docs/pernyataan-ai.md`, `docs/kisi-wawancara.md`.
- **Bentuk bantuan:** Menjalankan audit keamanan kode & Git, memperbaiki kelengkapan kerangka `backend/storage/` yang terungkap saat *fresh clone test*, mengisi `README.md` dengan hasil nyata, serta menyusun draft `pernyataan-ai.md` dan 30 Q&A `kisi-wawancara.md`.
- **Verifikasi peserta:** Menjalankan *fresh clone test* (`git clone` ke folder baru, `composer install`, `cp .env.example .env`, `key:generate`, `php artisan test` → 12/12 lulus, 80 assertions).

## 2026-12-09 21:42 WIB — Peningkatan UI Soft & Animasi 3D UX
- **Area/berkas:** `backend/resources/views/layouts/app.blade.php`, `backend/resources/views/auth/login.blade.php`, `backend/resources/views/dashboard/index.blade.php`, `backend/resources/views/permintaan/{index,show}.blade.php`.
- **Bentuk bantuan:** Menambahkan Tailwind CSS CDN (`preflight: false` agar tetap kompatibel dengan Bootstrap 5 & DataTables), efek glassmorphism topbar/login, kartu 3D tilt & animasi masuk 3D (`enter3D`) yang menghormati `prefers-reduced-motion`.
- **Verifikasi peserta:** Menjalankan `php artisan test` (12 passed, 0 failed).

## 2026-12-09 22:00 WIB — Perapihan Detail, Lupa Password, Notifikasi Toast, Pagination & Cetak Surat PDF
- **Area/berkas:** `backend/app/Http/Controllers/Web/{AuthController,PermintaanController}.php`, `backend/routes/web.php`, `backend/resources/views/auth/login.blade.php`, `backend/resources/views/layouts/app.blade.php`, `backend/resources/views/permintaan/{show,cetak}.blade.php`, `backend/public/js/permintaan-detail.js`, `backend/tests/Feature/SipadWebTest.php`.
- **Bentuk bantuan:** Menambahkan modal lupa kata sandi & responsivitas mobile pada login, menyelaraskan pagination DataTables di mobile/tablet/desktop, menambahkan notifikasi flash + auto-toast login/logout/CRUD, merapikan detail permintaan & kotak penolakan, serta menambahkan halaman cetak surat permohonan (PDF via `window.print()`).
- **Verifikasi peserta:** Menjalankan `php artisan test` (13 passed, 0 failed).

## 2026-12-10 00:35 WIB — Fase 4: Mobile (React Native Expo) & Build APK
- **Area/berkas:** `mobile/package.json`, `mobile/app.json`, `mobile/App.tsx`, `mobile/src/{core,models,repositories,screens,widgets}/*`, `mobile/android/app/src/main/AndroidManifest.xml`, `mobile/android/build.gradle`, `release/sipad-v1.0.apk`, `docs/ASUMSI.md`, `README.md`.
- **Bentuk bantuan:** Membangun aplikasi Android React Native (Expo 52, TypeScript) dengan `expo-secure-store`, `@react-native-async-storage/async-storage` untuk Base URL dinamis, layar Login, Daftar Permintaan (4 state + pull-to-refresh + paginasi + filter status), Detail Permintaan, dan mem-build APK rilis (`minSdk 29`, `usesCleartextTraffic="true"`).
- **Verifikasi peserta:** Menjalankan `npm.cmd run typecheck` (`tsc --noEmit`, 0 error) dan `.\gradlew.bat assembleRelease` (BUILD SUCCESSFUL, output di `release/sipad-v1.0.apk`).

## 2026-12-10 01:58 WIB — Penambahan Dashboard & Bottom Tab Bar (Thumb Zone) di Mobile
- **Area/berkas:** `mobile/App.tsx`, `mobile/src/screens/{DashboardScreen,ProfileScreen,PermintaanListScreen}.tsx`, `mobile/src/widgets/BottomTabBar.tsx`, `release/sipad-v1.0.apk`.
- **Bentuk bantuan:** Menambahkan layar Dashboard (kartu ringkasan per status + 5 permintaan terbaru + pull-to-refresh), layar Akun/Profil (pengaturan Alamat Server & tombol Keluar), dan `BottomTabBar` di area *thumb zone* bawah layar.
- **Verifikasi peserta:** Menjalankan `npm.cmd run typecheck` (0 error) dan `.\gradlew.bat assembleRelease` (`BUILD SUCCESSFUL`, `release/sipad-v1.0.apk`).

## 2026-12-10 08:46 WIB — Perbaikan Print Hover, Welcome Banner, Rate Limit Unduh, & Upload Queue UI
- **Area/berkas:** `backend/resources/views/permintaan/{cetak,show,create,edit}.blade.php`, `backend/resources/views/layouts/app.blade.php`, `backend/resources/views/dashboard/index.blade.php`, `backend/app/Http/Controllers/Web/AuthController.php`, `backend/app/Providers/AppServiceProvider.php`, `backend/routes/web.php`, `backend/public/js/lampiran-upload.js`.
- **Bentuk bantuan:** Memperbaiki kontras tombol hover pada halaman cetak PDF, menghilangkan duplikasi notifikasi flash dengan satu banner Selamat Datang besar di Dashboard + Toast, menambahkan rate limit `throttle:download` (10/menit) & cooldown tombol unduh, serta membuat UI antrean unggah berkas (`lampiran-upload.js`) dengan validasi format/ukuran instan (menolak `.mp4`/video), state membaca berkas (disable tombol submit), dan tombol hapus per berkas.
- **Verifikasi peserta:** Menjalankan `php artisan test` (13 passed, 0 failed).

## 2026-12-10 09:18 WIB — Koreksi Mobile: Ionicons, Logo APK, Padding Android & Aksi Detail per Role
- **Area/berkas:** `backend/app/Http/Controllers/Api/PermintaanController.php`, `backend/routes/api.php`, `backend/tests/Feature/SipadApiTest.php`, `mobile/app.json`, `mobile/assets/{icon,adaptive-icon}.png`, `mobile/android/app/src/main/res/mipmap-*/*.png`, `mobile/src/{repositories,screens,widgets}/*`, `release/sipad-v1.0.apk`.
- **Bentuk bantuan:** Mengganti seluruh emoji dengan ikon vektor `Ionicons`, membuat logo SIPAD 1024x1024 & mipmap launcher Android, memperbaiki padding atas status bar Android (`StatusBar.currentHeight`), memindahkan tombol Alamat Server ke bawah kartu login, serta menambahkan Panel Aksi per role pada detail mobile + endpoint `POST /api/permintaan/{id}/transisi` & `GET /api/developers`.
- **Verifikasi peserta:** `php artisan test` (14 passed, 98 assertions), `npm.cmd run typecheck` (0 error), `.\gradlew.bat assembleRelease` (`BUILD SUCCESSFUL`).

## 2026-12-10 12:55 WIB — Pengajuan Permintaan Baru oleh Operator di Mobile App
- **Area/berkas:** `backend/app/Http/Controllers/Api/PermintaanController.php`, `backend/routes/api.php`, `backend/bootstrap/app.php`, `backend/tests/Feature/SipadApiTest.php`, `mobile/App.tsx`, `mobile/src/repositories/permintaanRepository.ts`, `mobile/src/screens/{AjukanPermintaanScreen,DashboardScreen,PermintaanListScreen}.tsx`, `release/sipad-v1.0.apk`.
- **Bentuk bantuan:** Menambahkan endpoint `POST /api/permintaan` (khusus peran `operator`), memperbaiki handler `HttpExceptionInterface` di `bootstrap/app.php` agar `abort(403)` di middleware `role:` mengembalikan JSON 403 pada API, serta membuat layar `AjukanPermintaanScreen` dan tombol pengajuan untuk Operator di Dashboard & Daftar Permintaan mobile.
- **Verifikasi peserta:** `php artisan test` (15 passed, 102 assertions), `npm.cmd run typecheck` (0 error), `.\gradlew.bat assembleRelease` (`BUILD SUCCESSFUL`).
