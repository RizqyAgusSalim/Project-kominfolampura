# Catatan Bela Diri — SIPAD

Dokumen ringkasan arsitektur, alur request, keputusan teknis, dan persiapan tanya-jawab lisan.

---

## Fase 0 — Setup Repositori
- **Struktur folder:**
  - `/backend`: Aplikasi Laravel (Web MVC + REST API).
  - `/mobile`: Aplikasi Flutter (Android 10+).
  - `/docs`: Dokumentasi (`PRD.md`, `DESIGN.md`, `erd.md`, `ASUMSI.md`, `ai-log.md`, koleksi Postman, screenshot).
  - `/release`: Berkas `.apk` hasil build.
- **Keamanan Git:** `.gitignore` dibuat sebelum commit pertama agar `.env`, kunci privat, `vendor/`, `local.properties`, dan file upload di `storage/app/private/` tidak masuk repositori.

---

## Fase 1 & 2 — Database, Core Web, RBAC, AJAX & Dashboard
- **File utama:**
  - `app/Enums/{Role,StatusPermintaan,Prioritas,JenisPermintaan,JenisPerangkatDaerah}.php`: daftar nilai baku dengan PHP Backed Enum agar type-safe.
  - `app/Services/StatusTransitionService.php`: satu pintu untuk transisi T2–T6 dalam `DB::transaction`, cek peran, syarat wajib (`alasan`, `catatan`, `developer_id`, `prioritas`), dan menulis `riwayat_status`.
  - `app/Policies/PermintaanPolicy.php` & `Permintaan::scopeVisibleTo()`: mencegah IDOR (Operator hanya instansinya, Developer hanya tugasnya, Admin semua).
  - `app/Models/RiwayatStatus.php`: melempar `LogicException` pada event `updating` dan `deleting` agar audit trail benar-benar *append-only*.
  - `public/js/permintaan-detail.js` & `public/js/dashboard.js`: AJAX `fetch()` dengan header `X-CSRF-TOKEN` dan rendering DOM menggunakan `textContent` (anti-XSS).
- **Alur 1 request penting (`POST /permintaan/{id}/transisi`):**
  1. Route web melewati middleware `auth` dan `role` (memastikan user aktif).
  2. `TransisiRequest` memvalidasi format `ke_status` dan tipe input.
  3. `TransisiController` memanggil `StatusTransitionService::transition(...)`.
  4. Service memeriksa tabel transisi sah (`InvalidTransitionException` -> 422 jika tidak sah), memeriksa peran & `developer_id` (`AuthorizationException` -> 403 jika salah), memvalidasi field wajib (`ValidationException` -> 422), lalu memperbarui `permintaan` + menyisipkan `riwayat_status` dalam `DB::transaction`.
  5. Mengembalikan JSON untuk diperbarui langsung di DOM tanpa reload halaman.
- **Keputusan teknis & alternatif yang ditolak:**
  - Auth ditulis manual (`AuthController` + `Auth::attempt`) daripada memakai Breeze/Jetstream agar alur login via `username` dan pengecekan `is_active` transparan dan mudah dijelaskan baris per baris.
  - Kolom enum di DB menggunakan `string` + cast PHP Enum (bukan tipe `ENUM` SQL) agar portabel antara MariaDB dan SQLite (untuk pengujian otomatis).
- **Pertanyaan yang mungkin diajukan penguji:**
  1. *Bagaimana mencegah Operator A melihat tiket Operator B jika ID URL diganti?* -> Di controller `PermintaanController@show` memanggil `Gate::authorize('view', $permintaan)` (`PermintaanPolicy::view`) yang membandingkan `perangkat_daerah_id` dan mengembalikan 403, serta di daftar memakai `Permintaan::visibleTo($user)`.
  2. *Kenapa `riwayat_status` tidak bisa dihapus?* -> Tidak ada route edit/delete untuk `riwayat_status`, FK `permintaan_id` memakai `restrictOnDelete`, `permintaan` memakai `SoftDeletes`, dan model `RiwayatStatus` melempar `LogicException` pada `updating`/`deleting`.
  3. *Bagaimana keamanan upload lampiran?* -> Validasi ekstensi (`pdf,jpg,jpeg,png`), ukuran maks 2048 KB, pengecekan MIME nyata (`$file->getMimeType()`), disimpan dengan nama UUID acak di disk `local` (`storage/app/private`), dan diunduh lewat `LampiranController@download` yang memeriksa `Gate::authorize('view', $lampiran->permintaan)`.

---

## Fase 3 — REST API (Sanctum)
- **File utama:**
  - `app/Helpers/ApiResponse.php`: membakukan seluruh respons sukses, paginasi (`meta`), dan galat (`errors` pada 422).
  - `app/Http/Resources/{UserResource,PermintaanResource,PermintaanDetailResource}.php`: menyaring field yang dikirim ke klien mobile dan memformat waktu ISO-8601 zona `Asia/Jakarta`.
  - `bootstrap/app.php`: memaksa `shouldRenderJsonWhen` untuk `api/*` serta menangani `AuthenticationException` (401), `AuthorizationException` (403), `ModelNotFoundException`/`NotFoundHttpException` (404), `ValidationException` (422), dan `Throwable` (500 generik tanpa stack trace).
- **Keamanan API:**
  - Token Sanctum berumur 24 jam (`now()->addHours(24)`), dicabut saat `/api/logout` (`currentAccessToken()->delete()`).
  - Akun nonaktif ditolak saat `/api/login` (403) dan saat mengakses endpoint terproteksi melalui middleware `role`.

---

## Fase 4 — Mobile (React Native / Expo)
- **File utama:**
  - `mobile/src/core/secureStore.ts`: menyimpan token Sanctum secara terenkripsi menggunakan `expo-secure-store` (pengganti `flutter_secure_storage`).
  - `mobile/src/core/configStore.ts`: menyimpan Base URL dinamis di `AsyncStorage` (pengganti `shared_preferences`), dibaca pada setiap request API.
  - `mobile/src/core/apiClient.ts`: wrapper `fetch()` dengan timeout 15 detik (`AbortController`), header `Authorization: Bearer` & `Accept: application/json`, dan callback otomatis saat menerima `401` untuk menghapus token & kembali ke Login.
  - `mobile/src/screens/{LoginScreen,PermintaanListScreen,PermintaanDetailScreen}.tsx`: implementasi layar Login (+ modal Alamat Server), Daftar Permintaan (4 state: loading, kosong, galat+coba lagi, data dengan `RefreshControl` & `onEndReached` paginasi), serta Detail + timeline riwayat.
- **Konfigurasi Android:** `minSdkVersion = 29` (Android 10+) di `mobile/android/build.gradle` dan `android:usesCleartextTraffic="true"` di `AndroidManifest.xml` untuk pengujian HTTP lokal (`10.0.2.2:8000` atau IP LAN).
