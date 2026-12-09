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
