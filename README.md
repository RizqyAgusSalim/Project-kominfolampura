# SIPAD — Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Uji Kompetensi Tenaga Ahli Full Stack Developer 2026 — Dinas Komunikasi dan Informatika, Pemerintah Kabupaten Lampung Utara.

---

## 1. Identitas Sistem

| Item | Nilai |
|---|---|
| Nama peserta | ‹Isi Nama Lengkap Peserta› |
| Nama sistem | SIPAD (Sistem Permintaan Aplikasi Perangkat Daerah) |
| Backend | Laravel 13.46.0 · PHP 8.3.37 |
| Autentikasi | Web: Session (`web`) · API: Laravel Sanctum 4.5.0 (Bearer) |
| Database | MySQL / MariaDB 10.11.19 (XAMPP) |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5.3.3, Tailwind CSS (CDN), DataTables 2.1.8, jQuery 3.7.1 |
| Mobile | React Native 0.76 (Expo 52, TypeScript) · Android 10+ (`minSdk 29`) |
| Timezone / Bahasa | Asia/Jakarta (WIB) · Indonesia |

## 2. Struktur Repositori

```
/backend      Source Laravel (Web + REST API)
/mobile       Source React Native (Expo) Android
/docs         ERD, koleksi Postman, pernyataan-ai.md, screenshots/
/release      File APK (sipad-v1.0.apk)
README.md     Dokumen ini
```

## 3. Prasyarat

- PHP ≥ 8.2 dengan ekstensi: `mbstring, xml, curl, pdo_mysql, fileinfo, openssl, tokenizer, ctype, json, bcmath, gd`
- Composer 2.x
- MySQL 8.x **atau** MariaDB 10.6+ (XAMPP MySQL)
- Node.js (untuk pengembangan/build `/mobile` React Native) & Android SDK (untuk build APK)

## 4. Instalasi Backend (dari nol)

```bash
git clone https://github.com/RizqyAgusSalim/Project-kominfolampura.git sipad && cd sipad/backend

# 1. Dependensi
composer install

# 2. Konfigurasi lingkungan
cp .env.example .env
php artisan key:generate
# Edit .env → sesuaikan DB_DATABASE=sipad, DB_USERNAME=root, DB_PASSWORD=

# 3. Buat database kosong (MySQL XAMPP)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS sipad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Migrasi + seeder (membangun ulang DB dari kosong)
php artisan migrate:fresh --seed

# 5. Jalankan (gunakan --host=0.0.0.0 agar dapat diakses dari HP/emulator)
php artisan serve --host=0.0.0.0 --port=8000
```

Buka: `http://localhost:8000` · API: `http://localhost:8000/api`

**Variabel `.env` penting**
| Kunci | Contoh |
|---|---|
| `APP_ENV` / `APP_DEBUG` | `local` / `true` (pada `.env.example` / produksi **false**) |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `APP_LOCALE` | `id` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` |
| `DB_DATABASE` | `sipad` |

## 5. Mobile (Android)

### 5.1 Menjalankan dari source
```bash
cd mobile
npm install
npm run typecheck
npx expo start
```

### 5.2 Build APK
```bash
cd mobile/android
./gradlew assembleRelease
# Salin app/build/outputs/apk/release/app-release.apk ke /release/sipad-v1.0.apk
```
APK siap pakai tersedia di: `release/sipad-v1.0.apk` (Android 10+, `minSdk 29`).

### 5.3 Mengatur Alamat Server API (tanpa kompilasi ulang)
1. Buka aplikasi → layar **Login** → ketuk **Pengaturan Alamat Server** (atau melalui tab **Akun** setelah masuk).
2. Isi alamat server backend, ketuk **Simpan**.

| Skenario | Contoh Alamat |
|---|---|
| Emulator Android → backend di komputer yang sama | `http://10.0.2.2:8000` |
| Perangkat fisik (Wi-Fi / hotspot yang sama) | `http://‹IP-LAN-komputer›:8000` (jalankan `php artisan serve --host=0.0.0.0 --port=8000`) |
| Tunnel publik (opsional) | `https://‹subdomain›.ngrok-free.app` |

> Catatan: HTTP cleartext diaktifkan pada `AndroidManifest.xml` untuk keperluan pengujian lokal.

## 6. Akun Uji (Seeder)

| Peran | Username | Password | Instansi |
|---|---|---|---|
| Admin Diskominfo | `admin` | `Admin#2026` | Diskominfo |
| Developer 1 | `dev1` | `Dev#2026` | Diskominfo |
| Developer 2 | `dev2` | `Dev#2026` | Diskominfo |
| Operator Dinas | `operator.dinas` | `Operator#2026` | Dinas Pendidikan |
| Operator Kecamatan | `operator.kecamatan` | `Operator#2026` | Kecamatan Kotabumi |

Seeder membuat 5 perangkat daerah fiktif dan 15 permintaan beserta 44 baris riwayat status yang konsisten. Seluruh data bersifat fiktif.

## 7. Siklus Hidup Permintaan

```
diajukan → diverifikasi → disetujui → dikerjakan → selesai
    └────→ ditolak (alasan wajib, oleh Admin)
```
| Transisi | Aktor | Syarat |
|---|---|---|
| diajukan → diverifikasi | Admin | — |
| diajukan → ditolak | Admin | Alasan wajib |
| diverifikasi → disetujui | Admin | Developer & prioritas diset |
| disetujui → dikerjakan | Developer (penanggung jawab) | — |
| dikerjakan → selesai | Developer (penanggung jawab) | Catatan wajib |

Transisi divalidasi di **server** melalui `StatusTransitionService`; transisi tidak sah ditolak dengan HTTP 422 / pesan error jelas.

## 8. Daftar Endpoint API

Header: `Accept: application/json` · Auth: `Authorization: Bearer <token>`

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | `/api/login` | Tidak | Kembalikan token akses (masa berlaku 24 jam) |
| POST | `/api/logout` | Bearer | Cabut token aktif |
| GET | `/api/me` | Bearer | Profil user aktif |
| GET | `/api/developers` | Bearer (Admin) | Daftar developer aktif untuk penugasan |
| GET | `/api/permintaan` | Bearer | Daftar ber-scope peran (`status`, `page`, `per_page`) |
| POST | `/api/permintaan` | Bearer (Operator) | Ajukan permintaan baru |
| GET | `/api/permintaan/{id}` | Bearer | Detail + riwayat + lampiran |
| POST | `/api/permintaan/{id}/transisi` | Bearer | Jalankan transisi status sesuai peran |

Format respons: `{ "success": bool, "message": str, "data": obj|array|null, "meta": paginasi }`
Kode HTTP: `200, 201, 401, 403, 404, 422 (memuat errors), 500 (generik tanpa stack trace)`.

Koleksi Postman: [`docs/sipad.postman_collection.json`](docs/sipad.postman_collection.json) (variabel `{{base_url}}`, `{{token}}`).

## 9. Hak Akses (RBAC)

| Kemampuan | Admin | Developer | Operator |
|---|---|---|---|
| Kelola pengguna & perangkat daerah & penugasan | ✅ | ❌ | ❌ |
| Ajukan permintaan baru | ❌ | ❌ | ✅ (instansinya) |
| Ubah status dikerjakan/selesai | ❌ | ✅ (tugasnya) | ❌ |
| Cakupan data | Semua | Hanya tugasnya | Hanya instansinya |
| Hapus riwayat status | ❌ | ❌ | ❌ |

Ditegakkan di backend (middleware `role`, `PermintaanPolicy`, dan query scope `Permintaan::visibleTo`).

## 10. Keamanan yang Diterapkan
- [x] Eloquent/Query Builder berparameter (anti SQL Injection)
- [x] Escape output Blade `{{ }}` (anti XSS), `textContent` di JS, + CSRF pada form & AJAX
- [x] Password Bcrypt (`hashed` cast)
- [x] Policy + query scoping (`visibleTo`) untuk mencegah IDOR
- [x] Validasi upload PDF/JPG/PNG ≤ 2 MB + cek MIME nyata (klien & server), disimpan di disk `local` (private)
- [x] Rate limit login (`throttle:login`, 5/menit) & unduh lampiran (`throttle:download`, 10/menit) + blokir akun nonaktif
- [x] `APP_DEBUG=false` di `.env.example`; stack trace tersembunyi di API 500
- [x] `.env` dan `local.properties` tidak di-commit

## 11. Dokumentasi Lain
- ERD: [`docs/erd.md`](docs/erd.md)
- Koleksi Postman: [`docs/sipad.postman_collection.json`](docs/sipad.postman_collection.json)
- Pernyataan Penggunaan AI: [`docs/pernyataan-ai.md`](docs/pernyataan-ai.md)
- Screenshots: [`docs/screenshots/`](docs/screenshots/)

## 12. Log Kejujuran

> Diisi **berdasarkan hasil uji nyata**. ✅ = diuji & berfungsi · ⚠️ = sebagian · ❌ = belum.

| Fungsionalitas | Status | Catatan |
|---|---|---|
| Fresh clone + `composer install` + `php artisan test` | ✅ | Diuji pada folder clone baru + `migrate:fresh --seed` ke MySQL XAMPP `sipad` |
| Login web (session) 5 akun + blokir nonaktif | ✅ | Teruji via `SipadWebTest` & browser |
| Pengajuan permintaan + lampiran private + antrean hapus | ✅ | Teruji via `SipadWebTest` & browser |
| Verifikasi/Tolak/Setujui (Admin) & Dikerjakan/Selesai (Developer) | ✅ | Teruji via `SipadWebTest`, `SipadApiTest`, web & mobile |
| Penolakan transisi tidak sah (422) & lintas-instansi (403) | ✅ | Teruji via `SipadWebTest` & `SipadApiTest` (15 test, 102 assertions lulus) |
| DataTables, AJAX tanpa reload, cetak PDF & tampilan 360px | ✅ | Diuji di browser (lihat `docs/screenshots/`) |
| REST API (Auth, Daftar, Detail, Ajukan, Transisi) | ✅ | Teruji via `SipadApiTest` & aplikasi mobile |
| Mobile (React Native Expo): login, secure storage, dashboard, daftar 4 state, ajukan, aksi detail, base URL dinamis | ✅ | `tsc --noEmit` 0 error; teruji konektivitas ke backend lokal |
| APK release di Android 10+ | ✅ | `release/sipad-v1.0.apk` (`assembleRelease` sukses) |

**Catatan / keterbatasan yang diketahui**
1. Aplikasi mobile dibangun menggunakan **React Native (Expo)** sebagai alternatif Flutter sesuai keputusan peserta, tetap memenuhi seluruh kebutuhan fungsional dan menghasilkan APK Android 10+ (`minSdk 29`).

## 13. Lisensi & Integritas
Karya individual peserta untuk keperluan uji kompetensi. Penggunaan AI dideklarasikan secara jujur pada [`docs/pernyataan-ai.md`](docs/pernyataan-ai.md).
