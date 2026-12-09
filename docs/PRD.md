# PRD — Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

> **Konteks:** Uji Kompetensi Tenaga Ahli Full Stack Developer 2026 — Diskominfo Kabupaten Lampung Utara.
> **Sifat:** Tugas individual. Prototipe end-to-end (Web → REST API → Database → Mobile).
> **Mulai:** Selasa, 8 Des 2026, 21.00 WIB · **Batas kumpul:** Kamis, 10 Des 2026, 23.59 WIB · **Sesi uji:** 11 Des 2026.
> **Prinsip penilaian:** prototipe yang berjalan utuh dari web sampai mobile lebih bernilai daripada fitur parsial yang sempurna tetapi terputus.

Dokumen ini adalah **sumber kebenaran fungsional**. Prioritas dokumen bila ada konflik: `PRD.md` > `DESIGN.md` > `AGENT.md`.

---

## 1. Ringkasan Masalah & Tujuan

**Kondisi saat ini:** Diskominfo kewalahan menangani permintaan aplikasi karena saluran terpecah (surat, telepon, pesan singkat). Status, prioritas, dan penanggung jawab sulit dilacak.

**Solusi:** Sistem satu pintu. Semua permintaan tercatat otomatis. Kepala bidang bisa memantau progres mutakhir langsung dari aplikasi ponsel.

**Tujuan produk**
1. Mencatat permintaan dari seluruh perangkat daerah dalam satu sistem.
2. Memverifikasi, memprioritaskan, dan menugaskan developer.
3. Melacak status dengan riwayat yang tidak bisa dihapus.
4. Memantau progres lewat web dan aplikasi Android.

## 2. Ruang Lingkup

**Termasuk (In Scope)**
- Web app (session auth) untuk 3 peran: Admin Diskominfo, Developer, Operator Perangkat Daerah.
- REST API (token Bearer) untuk mobile.
- Aplikasi mobile Android (Flutter): login + daftar permintaan (+ detail sebagai bonus).
- Migration, seeder, dokumentasi, koleksi Postman, APK.

**Di luar lingkup (Out of Scope)**
- Notifikasi push / email / WebSocket (real-time = data terbaru saat refresh/pull-to-refresh).
- Registrasi mandiri (akun dibuat Admin).
- Aplikasi iOS.
- Multi-tenant lanjutan, laporan PDF, SSO.

## 3. Peran Pengguna & Matriks Hak Akses (RBAC)

| Kemampuan | Admin Diskominfo | Developer | Operator Perangkat Daerah |
|---|---|---|---|
| Kelola pengguna & perangkat daerah & penugasan | ✅ Ya | ❌ | ❌ |
| Ajukan permintaan | ❌ | ❌ | ✅ (instansinya) |
| Verifikasi / Tolak / Setujui (+prioritas +developer) | ✅ | ❌ | ❌ |
| Ubah status Dikerjakan / Selesai | ❌ | ✅ (tugas miliknya) | ❌ |
| Cakupan data yang dilihat | Semua | Hanya tugasnya (`developer_id = dirinya`) | Hanya instansinya (`perangkat_daerah_id` sama) |
| Hapus riwayat status | ❌ mutlak | ❌ mutlak | ❌ mutlak |

**Aturan keras:** pembatasan ditegakkan di **backend** (route middleware, policy/gate, query scoping) — **bukan** sekadar menyembunyikan elemen UI. Mengakses ID objek milik pihak lain harus menghasilkan **403** (web: halaman 403; API: JSON 403).

## 4. Alur Bisnis

```
Operator: ajukan formulir (judul, jenis, deskripsi, target, lampiran)
   ↓
Admin: verifikasi kelayakan → atur prioritas → tugaskan developer (atau tolak + alasan)
   ↓
Developer: kerjakan → perbarui status + catatan progres
   ↓
Developer: selesai (catatan wajib) → tiket ditutup
```

### 4.1 State Machine

| # | Dari | Ke | Aktor | Syarat wajib | Efek samping |
|---|---|---|---|---|---|
| T1 | *(baru)* | `diajukan` | Operator | Formulir valid | Buat tiket + 1 baris riwayat awal |
| T2 | `diajukan` | `diverifikasi` | Admin | — (catatan opsional) | Catat riwayat |
| T3 | `diajukan` | `ditolak` | Admin | **Alasan wajib** | Simpan `alasan_penolakan`, catat riwayat. Status akhir |
| T4 | `diverifikasi` | `disetujui` | Admin | **Developer & prioritas harus diset** | Set `developer_id`, `prioritas`, catat riwayat |
| T5 | `disetujui` | `dikerjakan` | Developer (yang ditugaskan) | Dia adalah `developer_id` | Catat riwayat |
| T6 | `dikerjakan` | `selesai` | Developer (yang ditugaskan) | **Catatan wajib** | Catat riwayat. Status akhir |

**Aturan kritis (wajib di server):**
- Hanya transisi T1–T6 yang sah. Selain itu → tolak dengan pesan jelas (web: flash error; API: **422** `"Transisi status dari 'X' ke 'Y' tidak diizinkan."`).
- Aktor yang salah peran → **403**.
- Developer yang bukan penanggung jawab → **403**.
- Setiap transisi + pembuatan tiket menulis **satu baris `riwayat_status`** dalam satu **DB transaction** dengan perubahan status.
- `riwayat_status` bersifat *append-only*: tidak ada route/aksi ubah/hapus; model melempar exception pada `updating`/`deleting`.
- `ditolak` dan `selesai` adalah status akhir.

> **Asumsi (konfirmasi ke panitia bila perlu):** penolakan hanya dari `diajukan` (sesuai diagram). Admin tidak dapat membatalkan tiket yang sudah `diverifikasi`.

### 4.2 Aturan Operator pada tiketnya sendiri
- Boleh **ubah** dan **hapus** (soft delete) hanya selama status `diajukan`.
- Boleh menambah lampiran hanya selama status `diajukan`.

## 5. Kebutuhan Fungsional

Prioritas: **P0** = backbone wajib · **P1** = wajib spek, setelah backbone · **P2** = bonus bila waktu tersisa.

### 5.1 Autentikasi & Pengguna
| ID | Kebutuhan | Prio |
|---|---|---|
| FR-A1 | Login web berbasis **session** memakai `username` + password; logout; proteksi CSRF | P0 |
| FR-A2 | Password di-hash **Bcrypt** (atau Argon2) | P0 |
| FR-A3 | Rate limit login (mis. 5 percobaan/menit) | P1 |
| FR-A4 | Admin: CRUD pengguna (username unik, role, perangkat daerah, status aktif, reset password) | P0 |
| FR-A5 | Admin: CRUD perangkat daerah (kode unik, nama, jenis) | P1 |
| FR-A6 | Akun nonaktif tidak bisa login (web maupun API) | P1 |

### 5.2 Permintaan
| ID | Kebutuhan | Prio |
|---|---|---|
| FR-P1 | Operator mengajukan: `judul`, `jenis`, `deskripsi`, `target_selesai`, lampiran (opsional, maks 5 berkas) | P0 |
| FR-P2 | Kode tiket otomatis unik: `REQ-{tahun}-{0001}` | P0 |
| FR-P3 | Validasi server penuh pada semua input (lihat 5.6) | P0 |
| FR-P4 | Daftar permintaan ber-scope role, tabel **DataTables** (cari, urut, paginasi) | P0 |
| FR-P5 | Detail: data lengkap, lampiran, **timeline riwayat status**, panel aksi sesuai peran + status | P0 |
| FR-P6 | Transisi status T2–T6 sesuai 4.1 | P0 |
| FR-P7 | Operator ubah/hapus tiket miliknya saat `diajukan` | P1 |
| FR-P8 | Unduh lampiran lewat route terotorisasi (bukan URL publik langsung) | P1 |
| FR-P9 | Filter status pada daftar | P1 |
| FR-P10 | Admin dapat ganti developer saat status `disetujui` (sebelum dikerjakan) | P2 |

### 5.3 Dashboard
| ID | Kebutuhan | Prio |
|---|---|---|
| FR-D1 | Ringkasan jumlah permintaan per status (ber-scope role) | P1 |
| FR-D2 | Kartu ringkasan diperbarui via **AJAX/Fetch** (polling 30 dtk atau tombol refresh) tanpa reload halaman | P1 |

### 5.4 Interaktivitas AJAX wajib (minimal satu, tanpa reload halaman)
- **Pilihan utama:** Aksi **ubah status** di halaman detail via `fetch()` ke endpoint JSON web (dengan header CSRF) → badge status, panel aksi, dan timeline terbarui tanpa reload; error validasi tampil inline.
- **Tambahan:** pembaruan kartu dashboard (FR-D2).

### 5.5 Mobile (Flutter, Android 10+)
| ID | Kebutuhan | Prio |
|---|---|---|
| FR-M1 | Layar **Login** (username + password), validasi lokal, pesan galat dari API | P0 |
| FR-M2 | Token disimpan di **Secure Storage** (`flutter_secure_storage`) | P0 |
| FR-M3 | Layar **Daftar Permintaan**: kartu ber-status, paginasi/infinite scroll, filter status | P0 |
| FR-M4 | State layar lengkap: **loading, kosong, galat jaringan (+tombol coba lagi), pull-to-refresh** | P0 |
| FR-M5 | **Base URL dinamis**: dapat diubah dari layar login (ikon pengaturan), disimpan lokal, tanpa kompilasi ulang | P0 |
| FR-M6 | Logout (panggil `/api/logout`, hapus token) dan penanganan **401** → kembali ke login | P1 |
| FR-M7 | Layar **Detail** + riwayat status | P1 |
| FR-M8 | Keluaran: **satu APK** di `/release/` | P0 |

### 5.6 Aturan Validasi & Unggah
- `judul`: wajib, 5–150 karakter. `jenis`: wajib, salah satu enum. `deskripsi`: wajib, min 20 karakter. `target_selesai`: wajib, tanggal ≥ hari ini.
- Lampiran: **hanya PDF/JPG/PNG, maksimum 2 MB per berkas**. Validasi **MIME & ekstensi** di server. Nama berkas disimpan acak; nama asli disimpan di DB. Simpan di disk **private**.
- Pesan validasi dalam **Bahasa Indonesia**.

## 6. Spesifikasi REST API

Base: `/api`. Format selalu JSON. Header klien: `Accept: application/json`.

| Method | Path | Auth | Keterangan |
|---|---|---|---|
| POST | `/api/login` | Tidak | Mengembalikan token akses |
| POST | `/api/logout` | Bearer | Cabut (revoke) token aktif |
| GET | `/api/me` | Bearer | Profil user aktif |
| GET | `/api/permintaan` | Bearer | Query opsional: `status`, `page`, `per_page` |
| GET | `/api/permintaan/{id}` | Bearer | Detail lengkap + riwayat |

**Scope data:** sama seperti web (admin semua · developer hanya tugasnya · operator hanya instansinya).

### 6.1 Format Respons Baku
```json
{
  "success": true,
  "message": "string",
  "data": {},
  "meta": { "current_page": 1, "per_page": 15, "total": 15, "last_page": 1 }
}
```
- `meta` hanya ada pada endpoint list. `data` bernilai `null` pada galat tanpa data.
- Galat validasi (422) menambahkan `"errors": { "field": ["pesan"] }`.

### 6.2 Kode HTTP
| Kode | Kapan |
|---|---|
| 200 | Berhasil |
| 401 | Token tidak ada/kedaluwarsa/dicabut, atau **gagal login** |
| 403 | Pelanggaran akses / otorisasi gagal (role salah, bukan miliknya) |
| 404 | Data tidak ada |
| 422 | Validasi gagal (memuat objek `errors`), termasuk `status`/`per_page` tidak valid |
| 500 | Galat server — **pesan generik, tanpa stack trace** |

### 6.3 Contoh
**POST /api/login**
```json
// request
{ "username": "operator.dinas", "password": "Operator#2026" }
// 200
{ "success": true, "message": "Login berhasil.",
  "data": { "token": "1|abc...", "token_type": "Bearer",
            "user": { "id": 4, "name": "...", "username": "operator.dinas", "role": "operator",
                      "perangkat_daerah": { "id": 2, "nama": "Dinas Pendidikan" } } } }
// 401
{ "success": false, "message": "Username atau kata sandi salah.", "data": null }
```
**GET /api/permintaan?status=diajukan&page=1&per_page=10** → `data` berisi array ringkas: `id, kode_tiket, judul, jenis, status, prioritas, target_selesai, perangkat_daerah, developer, created_at`; `meta` berisi paginasi.

**GET /api/permintaan/{id}** → `data` memuat semua kolom + `pemohon`, `developer`, `lampiran[]` (nama, ukuran, mime), `riwayat[]` (`dari_status, ke_status, catatan, diubah_oleh, created_at` urut naik).

Token: Laravel Sanctum (kedaluwarsa dikonfigurasi, mis. 24 jam). Waktu keluaran ISO-8601 dengan zona Asia/Jakarta.

## 7. Model Data (ringkas — detail & ERD di `DESIGN.md`)

Tabel: `perangkat_daerah`, `users`, `permintaan`, `riwayat_status`, `lampiran` (+ tabel bawaan Sanctum & cache/session/jobs seperlunya).

Wajib: **Foreign Key constraints**, **indexing** pada kolom relasi & pencarian, **migration** bawaan framework, **seeder** yang dapat membangun ulang DB dari instalasi kosong (`php artisan migrate:fresh --seed`).

## 8. Seeder & Data Uji Wajib

| Peran | Username | Password |
|---|---|---|
| Admin Diskominfo | `admin` | `Admin#2026` |
| Developer 1 | `dev1` | `Dev#2026` |
| Developer 2 | `dev2` | `Dev#2026` |
| Operator Dinas | `operator.dinas` | `Operator#2026` |
| Operator Kecamatan | `operator.kecamatan` | `Operator#2026` |

- Minimal **5 perangkat daerah fiktif** dan **15 permintaan acak** (dengan riwayat status konsisten, tersebar di semua status, dengan dua developer & dua operator).
- Data dummy fiktif (boleh Faker `id_ID`). **Dilarang** memasukkan data/kredensial nyata.

## 9. Kebutuhan Non-Fungsional

**Keamanan minimum**
- Anti-SQL Injection: Eloquent/Query Builder berparameter; tanpa string concat ke SQL.
- Anti-XSS: output di-escape (Blade `{{ }}`); jangan `{!! !!}` untuk input pengguna. Di JS gunakan `textContent`, bukan `innerHTML` untuk data pengguna.
- CSRF aktif pada semua form dan request AJAX web.
- Hash password Bcrypt/Argon2.
- Proteksi akses-langsung URL & **pencegahan manipulasi ID objek (IDOR)** via Policy + scoping query.
- Produksi: `APP_DEBUG=false` pada `.env.example`, stack trace tersembunyi, log tidak boleh memuat kredensial/token/password.
- Cookie session `HttpOnly`, `SameSite=Lax`.

**Lingkungan**
- PHP 8.2+; MySQL 8.x atau MariaDB 10.6+; Timezone `Asia/Jakarta`; UI Bahasa Indonesia.
- Dapat dijalankan di Linux Ubuntu (Nginx/Apache) atau Docker.
- **Dilarang commit file konfigurasi asli** (`.env`). Hanya `backend/.env.example`.

**Frontend**
- Mobile-first, aman pada lebar **360px** tanpa scroll horizontal pada halaman.
- HTML5, CSS3, JavaScript, **Bootstrap 5**, DataTables.

## 10. Struktur Repositori & Berkas Wajib

```
/backend          Laravel (Web + API)
/mobile           Flutter
/docs             erd.*, koleksi Postman, pernyataan-ai.md, screenshots/
/release          *.apk (hanya APK)
README.md         titik masuk instalasi
```

| Berkas | Wajib |
|---|---|
| `/backend` source, `/backend/.env.example` | ✅ |
| `/mobile` source, `/release/*.apk` | ✅ |
| `README.md` (sesuai standar minimum) | ✅ |
| `/docs/erd.*`, koleksi Postman di `/docs/` | ✅ |
| `/docs/pernyataan-ai.md` (Pakta Integritas) | ✅ |
| `/docs/screenshots/` | ✅ |

Pengumpulan: arsip **.zip** tunggal ke `s.id/UjiKompetensi-FullstackDeveloper`; repo privat memberi akses kolaborator ke akun panitia. Tag `snapshot-10des`. Commit setelah 10 Des 23.59 WIB tidak dinilai.

## 11. Kriteria Penerimaan (Definition of Done)

**Backbone (P0) — harus lulus semuanya:**
- [ ] Fresh clone + langkah README → aplikasi menyala, DB terisi seeder.
- [ ] 5 akun seeder bisa login di web.
- [ ] Operator ajukan → Admin verifikasi + prioritas + tugaskan → Developer kerjakan → selesai (catatan). Riwayat tercatat.
- [ ] Transisi tidak sah ditolak server dengan pesan jelas.
- [ ] Operator A tidak dapat melihat/mengakses data operator B (web & API → 403).
- [ ] Developer hanya melihat tugasnya; hanya developer yang dapat set dikerjakan/selesai; admin tidak.
- [ ] 5 endpoint API sesuai format respons & kode HTTP.
- [ ] Mobile: login → daftar permintaan → logout, APK terpasang di Android 10+.
- [ ] Upload hanya PDF/JPG/PNG ≤ 2 MB.

**Lanjutan (P1):** DataTables lengkap, AJAX, dashboard, rate limit, detail mobile, koleksi Postman, dokumen lengkap.

## 12. Pemetaan Bobot Penilaian

| Komponen | Bobot | Fokus |
|---|---|---|
| Backend & REST API | 20% | Validasi, transisi, RBAC, format respons |
| Frontend web & UI/UX | 20% | Responsif 360px, DataTables, AJAX |
| Mobile | 20% | Secure storage, state layar, base URL dinamis, APK |
| Database & integrasi | 15% | FK, index, migration, seeder |
| Server & deployment | 10% | Fresh clone, README, env |
| Portofolio & wawancara | 10% | Pemahaman line-by-line |
| Keamanan | 5% | Lihat bagian 9 |

Kelulusan: **agregat ≥ 75**, dan **Backend, Frontend, Mobile masing-masing ≥ 60**. Wajib lolos verifikasi orisinalitas (mampu menjelaskan kode baris per baris).

## 13. Asumsi, Risiko, Pertanyaan Terbuka

| Item | Keputusan / Mitigasi |
|---|---|
| Framework | Laravel (versi stabil terbaru yang mendukung PHP 8.2+) |
| Mobile | Flutter (Dart) |
| Jadwal sesi praktik di dokumen tertulis 11 Des **dan** 14 Des | Ditetapkan 11 Des; **konfirmasi ke panitia** |
| "Real-time" | Diartikan data terbaru lewat refresh/polling, bukan WebSocket |
| Waktu sempit | Kerjakan backbone dulu; catat apa yang gagal di Defect Log README |
| Asset CDN (Bootstrap/DataTables) | Versi dipin; didokumentasikan di README. Bila memungkinkan salin ke `public/vendor` |
