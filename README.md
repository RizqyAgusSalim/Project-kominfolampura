# SIPAD — Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

> **Template README.** Nilai bertanda `‹…›` dan kotak `[ ]` **harus diisi/diperbarui dengan hasil nyata** setelah aplikasi benar-benar dijalankan. Jangan klaim fitur berfungsi bila belum diuji.

Uji Kompetensi Tenaga Ahli Full Stack Developer 2026 — Dinas Komunikasi dan Informatika, Pemerintah Kabupaten Lampung Utara.

---

## 1. Identitas Sistem

| Item | Nilai |
|---|---|
| Nama peserta | ‹nama asli› |
| Nama sistem | SIPAD (Sistem Permintaan Aplikasi Perangkat Daerah) |
| Backend | Laravel ‹versi, mis. 12.x› · PHP ‹8.2+› |
| Autentikasi | Web: Session · API: Laravel Sanctum (Bearer) |
| Database | ‹MySQL 8.x / MariaDB 10.6+› |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap ‹5.3.x›, DataTables ‹versi› (CDN) |
| Mobile | Flutter ‹versi› (Dart) · Android 10+ |
| Timezone / Bahasa | Asia/Jakarta (WIB) · Indonesia |

## 2. Struktur Repositori

```
/backend      Source Laravel (Web + REST API)
/mobile       Source Flutter
/docs         ERD, koleksi Postman, pernyataan-ai.md, screenshots/
/release      File APK
README.md     Dokumen ini
```

## 3. Prasyarat

- PHP ≥ 8.2 dengan ekstensi: `mbstring, xml, curl, mysql(pdo_mysql), fileinfo, openssl, tokenizer, ctype, json, bcmath`
- Composer 2.x
- MySQL 8.x **atau** MariaDB 10.6+
- (Mobile) Flutter SDK ‹versi›, Android SDK/emulator atau perangkat Android 10+

## 4. Instalasi Backend (dari nol)

```bash
git clone ‹url-repo› sipad && cd sipad/backend

# 1. Dependensi
composer install

# 2. Konfigurasi lingkungan
cp .env.example .env
php artisan key:generate
# Edit .env → DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 3. Buat database kosong (contoh MySQL)
mysql -u root -p -e "CREATE DATABASE sipad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Migrasi + seeder (membangun ulang DB dari kosong)
php artisan migrate:fresh --seed

# 5. Jalankan
php artisan serve --host=0.0.0.0 --port=8000
```

Buka: `http://localhost:8000` · API: `http://localhost:8000/api`

**Variabel `.env` penting**
| Kunci | Contoh |
|---|---|
| `APP_ENV` / `APP_DEBUG` | `local` / `true` (pada produksi **false**) |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `APP_LOCALE` | `id` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` |
| `SANCTUM_TOKEN_EXPIRATION` (jika dipakai) | `1440` (menit) |

### Alternatif: Docker (opsional)
‹Isi bila `docker-compose.yml` disediakan, atau hapus bagian ini.›

### Nginx/Apache
‹Isi contoh vhost dengan root ke `backend/public` bila relevan.›

## 5. Mobile

### 5.1 Menjalankan dari source
```bash
cd mobile
flutter pub get
flutter run            # emulator/perangkat tersambung
```

### 5.2 Build APK
```bash
flutter build apk --release
cp build/app/outputs/flutter-apk/app-release.apk ../release/sipad-v1.0.apk
```
APK siap pakai: `release/sipad-v1.0.apk` (Android 10+).

### 5.3 Mengatur ulang BASE_URL server (tanpa kompilasi ulang)
1. Buka aplikasi → layar **Login**.
2. Ketuk ikon ⚙️ **Alamat Server** (pojok kanan atas).
3. Isi alamat, simpan, lalu login.

| Skenario | Alamat |
|---|---|
| Emulator Android → backend di komputer yang sama | `http://10.0.2.2:8000` |
| Perangkat fisik (satu Wi-Fi) | `http://‹IP-LAN-komputer›:8000` (jalankan `php artisan serve --host=0.0.0.0`) |
| Server produksi | `https://‹domain›` |

> Catatan: HTTP (non-HTTPS) hanya untuk pengujian lokal (cleartext diaktifkan di Android manifest).

## 6. Akun Uji (Seeder)

| Peran | Username | Password | Instansi |
|---|---|---|---|
| Admin Diskominfo | `admin` | `Admin#2026` | Diskominfo |
| Developer 1 | `dev1` | `Dev#2026` | Diskominfo |
| Developer 2 | `dev2` | `Dev#2026` | Diskominfo |
| Operator Dinas | `operator.dinas` | `Operator#2026` | Dinas Pendidikan |
| Operator Kecamatan | `operator.kecamatan` | `Operator#2026` | Kecamatan Kotabumi |

Seeder membuat ≥ 5 perangkat daerah fiktif dan 15 permintaan acak beserta riwayat statusnya. Seluruh data bersifat fiktif.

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

Transisi divalidasi di **server**; transisi tidak sah ditolak dengan pesan jelas.

## 8. Daftar Endpoint API

Header: `Accept: application/json` · Auth: `Authorization: Bearer <token>`

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | `/api/login` | Tidak | Kembalikan token akses |
| POST | `/api/logout` | Bearer | Cabut token aktif |
| GET | `/api/me` | Bearer | Profil user aktif |
| GET | `/api/permintaan` | Bearer | Query: `status`, `page`, `per_page` |
| GET | `/api/permintaan/{id}` | Bearer | Detail + riwayat |

Format respons: `{ "success": bool, "message": str, "data": obj|array, "meta": paginasi }`
Kode: `200, 401, 403, 404, 422 (memuat errors), 500 (tanpa stack trace)`.

Koleksi Postman: `docs/‹nama›.postman_collection.json` (variabel `{{base_url}}`, `{{token}}`).

## 9. Hak Akses (RBAC)

| Kemampuan | Admin | Developer | Operator |
|---|---|---|---|
| Kelola pengguna & penugasan | ✅ | ❌ | ❌ |
| Ubah status dikerjakan/selesai | ❌ | ✅ (tugasnya) | ❌ |
| Cakupan data | Semua | Hanya tugasnya | Hanya instansinya |
| Hapus riwayat status | ❌ | ❌ | ❌ |

Ditegakkan di backend (middleware + Policy + query scope).

## 10. Keamanan yang Diterapkan
- [ ] Eloquent/Query Builder berparameter (anti SQL Injection)
- [ ] Escape output Blade (anti XSS) + CSRF pada form & AJAX
- [ ] Password Bcrypt
- [ ] Policy + scoping untuk mencegah IDOR
- [ ] Validasi upload PDF/JPG/PNG ≤ 2 MB, disimpan di disk private
- [ ] `APP_DEBUG=false` di `.env.example`; stack trace tersembunyi; log tanpa kredensial
- [ ] Rate limit login
- [ ] `.env` tidak di-commit

## 11. Dokumentasi Lain
- ERD: `docs/erd.md`
- Pernyataan Penggunaan AI: `docs/pernyataan-ai.md`
- Screenshots: `docs/screenshots/`
- Catatan teknis & asumsi: `docs/ASUMSI.md`

## 12. Log Kejujuran

> Isi **berdasarkan hasil uji nyata**. ✅ = diuji & berfungsi · ⚠️ = sebagian · ❌ = belum/gagal.

| Fungsionalitas | Status | Catatan |
|---|---|---|
| Fresh clone + `migrate:fresh --seed` | ‹ › | |
| Login web (session) 5 akun | ‹ › | |
| Pengajuan permintaan + lampiran | ‹ › | |
| Verifikasi/Tolak/Setujui (Admin) | ‹ › | |
| Dikerjakan/Selesai (Developer) | ‹ › | |
| Penolakan transisi tidak sah | ‹ › | |
| Pembatasan lintas-instansi (403) | ‹ › | |
| DataTables (cari/urut/paginasi) | ‹ › | |
| AJAX/Fetch tanpa reload | ‹ › | |
| Tampilan 360px | ‹ › | |
| REST API 5 endpoint | ‹ › | |
| Mobile: login & secure storage | ‹ › | |
| Mobile: daftar + 4 state + pull-to-refresh | ‹ › | |
| Mobile: base URL dinamis | ‹ › | |
| APK release di Android 10+ | ‹ › | |

**Defect / keterbatasan yang diketahui**
1. ‹contoh: Pagination mobile belum infinite scroll — penyebab … — rencana perbaikan …›

## 13. Lisensi & Integritas
Karya individual peserta untuk keperluan uji kompetensi. Penggunaan AI dideklarasikan pada `docs/pernyataan-ai.md`.
