# SIPAD — Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Uji Kompetensi Tenaga Ahli Full Stack Developer 2026 — Dinas Komunikasi dan Informatika, Pemerintah Kabupaten Lampung Utara.

---

## 1. Identitas Sistem

| Item | Nilai |
|---|---|
| Nama peserta | ‹ Rizqy Agus Salim › |
| Nama sistem | SIPAD (Sistem Permintaan Aplikasi Perangkat Daerah) |
| Backend | Laravel 13.46.0 · PHP 8.3.37 |
| Autentikasi | Web: Session (`web`) · API: Laravel Sanctum 4.5.0 (Bearer) |
| Database | MySQL / MariaDB 10.11.19 (XAMPP) |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5.3.3, DataTables 2.1.8, jQuery 3.7.1 (CDN) |
| Mobile | React Native 0.76 (Expo 52, TypeScript) · Android 10+ (`minSdk 29`) |
| Timezone / Bahasa | Asia/Jakarta (WIB) · Indonesia |

## 2. Struktur Repositori

```
/backend      Source Laravel (Web + REST API)
/mobile       Direktori aplikasi Flutter (belum diimplementasikan)
/docs         ERD, koleksi Postman, pernyataan-ai.md, kisi-wawancara.md, catatan-bela-diri.md
/release      File APK (belum tersedia)
README.md     Dokumen ini
```

## 3. Prasyarat

- PHP ≥ 8.2 dengan ekstensi: `mbstring, xml, curl, pdo_mysql, fileinfo, openssl, tokenizer, ctype, json, bcmath`
- Composer 2.x
- MySQL 8.x **atau** MariaDB 10.6+ (XAMPP MySQL)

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

# 5. Jalankan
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

## 5. Akun Uji (Seeder)

| Peran | Username | Password | Instansi |
|---|---|---|---|
| Admin Diskominfo | `admin` | `Admin#2026` | Diskominfo |
| Developer 1 | `dev1` | `Dev#2026` | Diskominfo |
| Developer 2 | `dev2` | `Dev#2026` | Diskominfo |
| Operator Dinas | `operator.dinas` | `Operator#2026` | Dinas Pendidikan |
| Operator Kecamatan | `operator.kecamatan` | `Operator#2026` | Kecamatan Kotabumi |

Seeder membuat 5 perangkat daerah fiktif dan 15 permintaan beserta 44 baris riwayat status yang konsisten. Seluruh data bersifat fiktif.

## 6. Siklus Hidup Permintaan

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

## 7. Daftar Endpoint API

Header: `Accept: application/json` · Auth: `Authorization: Bearer <token>`

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | `/api/login` | Tidak | Kembalikan token akses (masa berlaku 24 jam) |
| POST | `/api/logout` | Bearer | Cabut token aktif |
| GET | `/api/me` | Bearer | Profil user aktif |
| GET | `/api/permintaan` | Bearer | Query: `status`, `page`, `per_page` |
| GET | `/api/permintaan/{id}` | Bearer | Detail + riwayat + lampiran |

Format respons: `{ "success": bool, "message": str, "data": obj|array|null, "meta": paginasi }`
Kode HTTP: `200, 401, 403, 404, 422 (memuat errors), 500 (generik tanpa stack trace)`.

Koleksi Postman: [`docs/sipad.postman_collection.json`](docs/sipad.postman_collection.json) (variabel `{{base_url}}`, `{{token}}`).

## 8. Hak Akses (RBAC)

| Kemampuan | Admin | Developer | Operator |
|---|---|---|---|
| Kelola pengguna & perangkat daerah & penugasan | ✅ | ❌ | ❌ |
| Ubah status dikerjakan/selesai | ❌ | ✅ (tugasnya) | ❌ |
| Cakupan data | Semua | Hanya tugasnya | Hanya instansinya |
| Hapus riwayat status | ❌ | ❌ | ❌ |

Ditegakkan di backend (middleware `role`, `PermintaanPolicy`, dan query scope `Permintaan::visibleTo`).

## 9. Keamanan yang Diterapkan
- [x] Eloquent/Query Builder berparameter (anti SQL Injection)
- [x] Escape output Blade `{{ }}` (anti XSS), `textContent` di JS, + CSRF pada form & AJAX
- [x] Password Bcrypt (`hashed` cast)
- [x] Policy + query scoping (`visibleTo`) untuk mencegah IDOR
- [x] Validasi upload PDF/JPG/PNG ≤ 2 MB + cek MIME nyata, disimpan di disk `local` (private)
- [x] `APP_DEBUG=false` di `.env.example`; stack trace tersembunyi di API 500
- [x] Rate limit login (`throttle:login`, 5 percobaan/menit) + blokir akun nonaktif (`is_active=false`)
- [x] `.env` tidak di-commit (`git ls-files` diverifikasi bersih)

## 10. Dokumentasi Lain
- ERD: [`docs/erd.md`](docs/erd.md)
- Koleksi Postman: [`docs/sipad.postman_collection.json`](docs/sipad.postman_collection.json)
- Pernyataan Penggunaan AI: [`docs/pernyataan-ai.md`](docs/pernyataan-ai.md)
- Kisi-kisi Wawancara (30 Q&A): [`docs/kisi-wawancara.md`](docs/kisi-wawancara.md)
- Catatan Bela Diri: [`docs/catatan-bela-diri.md`](docs/catatan-bela-diri.md)
- Catatan teknis & asumsi: [`docs/ASUMSI.md`](docs/ASUMSI.md)

## 11. Log Kejujuran

> Diisi **berdasarkan hasil uji nyata**. ✅ = diuji & berfungsi · ⚠️ = sebagian / belum diuji di browser · ❌ = belum dikerjakan.

| Fungsionalitas | Status | Catatan |
|---|---|---|
| Fresh clone + `composer install` + `php artisan test` | ✅ | Diuji pada folder clone baru + `migrate:fresh --seed` ke MySQL XAMPP `sipad` (5 instansi, 5 akun, 15 tiket, 44 riwayat) |
| Login web (session) 5 akun + blokir nonaktif | ✅ | Teruji via `SipadWebTest` |
| Pengajuan permintaan + lampiran private | ✅ | Teruji via `SipadWebTest` (PDF valid lolos; `.exe` & >2 MB ditolak 422) |
| Verifikasi/Tolak/Setujui (Admin) | ✅ | Teruji via `SipadWebTest` |
| Dikerjakan/Selesai (Developer) | ✅ | Teruji via `SipadWebTest` |
| Penolakan transisi tidak sah (422) | ✅ | Teruji via `SipadWebTest` |
| Pembatasan lintas-instansi & salah peran (403) | ✅ | Teruji via `SipadWebTest` & `SipadApiTest` |
| DataTables (cari/urut/paginasi) | ✅ | Diuji langsung di browser pada peran Admin, Developer, dan Operator |
| AJAX/Fetch tanpa reload (detail & dashboard) | ✅ | Diuji langsung di browser & PHPUnit (`SipadWebTest`) |
| Tampilan 360px | ✅ | Diuji langsung di browser mobile/handphone (lihat `docs/screenshots/`) |
| REST API 5 endpoint + handler JSON | ✅ | Teruji via `SipadApiTest` (12 test, 80 assertions lulus) |
| Mobile: login, daftar 4 state, base URL, APK | ⚠️ | Kode & APK (`release/sipad-v1.0.apk`, ~76.5 MB) selesai dibangun (`tsc --noEmit` & `assembleRelease` sukses); menunggu uji pasang langsung di perangkat/emulator Android |

**Defect / keterbatasan yang diketahui**
1. Aplikasi mobile dibangun menggunakan **React Native (Expo)** (bukan Flutter) sesuai keputusan peserta yang dicatat di `docs/ASUMSI.md`, dan APK rilis perlu diuji pasang langsung pada emulator/perangkat Android 10+.

## 12. Lisensi & Integritas
Karya individual peserta untuk keperluan uji kompetensi. Penggunaan AI dideklarasikan secara jujur pada [`docs/pernyataan-ai.md`](docs/pernyataan-ai.md).
