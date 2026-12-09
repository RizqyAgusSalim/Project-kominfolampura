# DESIGN — Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Dokumen desain teknis & UI/UX. Rujukan fungsional: `PRD.md`.

---

## 1. Arsitektur

```
Client Tier                 Application Tier                 Data Tier
┌──────────────────┐        ┌───────────────────────┐        ┌──────────────┐
│ Web (Bootstrap 5)│──HTTP─▶│ Laravel MVC (Web)     │        │ MySQL 8 /    │
│  session + CSRF  │        │  Controller→Service   │───────▶│ MariaDB 10.6+│
├──────────────────┤        │  Policy / FormRequest │        └──────────────┘
│ Mobile (Flutter) │──JSON─▶│ REST API (Sanctum)    │
│  Bearer token    │        │  API Resource         │
└──────────────────┘        └───────────────────────┘
```

Prinsip: **satu logika bisnis** dipakai bersama Web & API (class `PermintaanService` / `StatusTransitionService`) — controller tipis.

### 1.1 Struktur `/backend` (Laravel)
```
app/
  Enums/            StatusPermintaan, Prioritas, JenisPermintaan, Role
  Models/           User, PerangkatDaerah, Permintaan, RiwayatStatus, Lampiran
  Policies/         PermintaanPolicy, UserPolicy
  Services/         StatusTransitionService, PermintaanService, LampiranService
  Http/
    Controllers/    Web/{Auth,Dashboard,Permintaan,Transisi,Lampiran,User,PerangkatDaerah}Controller
                    Api/{Auth,Permintaan}Controller
    Middleware/     EnsureRole
    Requests/       StorePermintaanRequest, UpdatePermintaanRequest, TransisiRequest, ...
    Resources/      PermintaanResource, PermintaanDetailResource, UserResource
  Exceptions/       InvalidTransitionException
database/{migrations,seeders,factories}
resources/views/    layouts/app.blade.php, auth/, dashboard/, permintaan/, users/, perangkat-daerah/, partials/
public/js/          permintaan-detail.js, dashboard.js
routes/{web.php,api.php}
```

### 1.2 Struktur `/mobile` (Flutter)
```
lib/
  main.dart
  core/       api_client.dart (dio + interceptor), config_store.dart (base URL), secure_store.dart, theme.dart
  models/     user.dart, permintaan.dart, paged.dart
  repositories/ auth_repository.dart, permintaan_repository.dart
  state/      auth_controller.dart, permintaan_list_controller.dart   (Provider / Riverpod / ChangeNotifier)
  screens/    login_screen.dart, permintaan_list_screen.dart, permintaan_detail_screen.dart
  widgets/    status_chip.dart, permintaan_card.dart, empty_view.dart, error_view.dart, base_url_sheet.dart
```
Paket: `dio` (atau `http`), `flutter_secure_storage`, `shared_preferences`, `provider`, `intl`.

## 2. Model Data & ERD

```mermaid
erDiagram
    PERANGKAT_DAERAH ||--o{ USERS : "memiliki"
    PERANGKAT_DAERAH ||--o{ PERMINTAAN : "mengajukan"
    USERS ||--o{ PERMINTAAN : "pemohon_id"
    USERS ||--o{ PERMINTAAN : "developer_id"
    PERMINTAAN ||--o{ RIWAYAT_STATUS : "memiliki"
    PERMINTAAN ||--o{ LAMPIRAN : "memiliki"
    USERS ||--o{ RIWAYAT_STATUS : "diubah_oleh"
    USERS ||--o{ LAMPIRAN : "diunggah_oleh"

    PERANGKAT_DAERAH {
        bigint id PK
        varchar kode UK
        varchar nama
        enum jenis "dinas|kecamatan|badan|lainnya"
        timestamps
    }
    USERS {
        bigint id PK
        bigint perangkat_daerah_id FK
        varchar name
        varchar username UK
        varchar password
        enum role "admin|developer|operator"
        boolean is_active
        timestamps
    }
    PERMINTAAN {
        bigint id PK
        varchar kode_tiket UK
        bigint pemohon_id FK
        bigint perangkat_daerah_id FK
        bigint developer_id FK "nullable"
        varchar judul
        enum jenis
        text deskripsi
        date target_selesai
        enum prioritas "nullable"
        enum status
        text alasan_penolakan "nullable"
        timestamps
        timestamp deleted_at "soft delete"
    }
    RIWAYAT_STATUS {
        bigint id PK
        bigint permintaan_id FK
        enum dari_status "nullable"
        enum ke_status
        bigint diubah_oleh FK
        text catatan "nullable"
        timestamp created_at
    }
    LAMPIRAN {
        bigint id PK
        bigint permintaan_id FK
        bigint diunggah_oleh FK
        varchar nama_asli
        varchar path
        varchar mime
        unsigned_int ukuran
        timestamps
    }
```

### 2.1 Enum
- `status`: `diajukan, diverifikasi, disetujui, dikerjakan, selesai, ditolak`
- `prioritas`: `rendah, sedang, tinggi, mendesak`
- `jenis`: `aplikasi_baru, pengembangan_fitur, perbaikan_bug, integrasi_data, lainnya`
- `role`: `admin, developer, operator`

Gunakan **PHP backed enum** + cast Eloquent; di kolom DB boleh `string` + validasi enum (lebih portabel antara MySQL/MariaDB) atau `enum`.

### 2.2 Constraint & Index
| Tabel | Constraint / Index |
|---|---|
| `users` | UK `username`; FK `perangkat_daerah_id` → `perangkat_daerah.id` (`nullOnDelete` atau `restrictOnDelete`); index `role`, `is_active` |
| `perangkat_daerah` | UK `kode`; index `nama` |
| `permintaan` | UK `kode_tiket`; FK `pemohon_id`, `perangkat_daerah_id`, `developer_id` (**restrictOnDelete**); index `status`, `perangkat_daerah_id`, `developer_id`, `pemohon_id`, `judul`, `target_selesai`; composite `(perangkat_daerah_id, status)` dan `(developer_id, status)` |
| `riwayat_status` | FK `permintaan_id` (**restrictOnDelete** — riwayat tak boleh hilang), `diubah_oleh`; index `(permintaan_id, created_at)` |
| `lampiran` | FK `permintaan_id`, `diunggah_oleh`; index `permintaan_id` |

> `permintaan` memakai **SoftDeletes** agar riwayat tetap utuh saat Operator "menghapus" tiket `diajukan`.

### 2.3 Kunci Seeder
Urutan: `PerangkatDaerahSeeder` → `UserSeeder` → `PermintaanSeeder` (membuat 15 permintaan, tiap permintaan memanggil rantai transisi hingga status target sehingga riwayat konsisten) → `DatabaseSeeder`.

Perangkat daerah fiktif (min. 5): Diskominfo (`DISKOMINFO`), Dinas Pendidikan, Dinas Kesehatan, Kecamatan Kotabumi, Kecamatan Abung Selatan.
Pemetaan: `admin`,`dev1`,`dev2` → Diskominfo · `operator.dinas` → Dinas Pendidikan · `operator.kecamatan` → Kecamatan Kotabumi.

Distribusi 15 permintaan (contoh): 3 diajukan, 2 diverifikasi, 2 disetujui, 3 dikerjakan, 3 selesai, 2 ditolak; developer dibagi dev1/dev2; pemohon dibagi dua operator.

## 3. Rute Web (session)

| Method | Path | Akses | Keterangan |
|---|---|---|---|
| GET/POST | `/login`, POST `/logout` | tamu / auth | Login username+password |
| GET | `/` → `/dashboard` | auth | Ringkasan |
| GET | `/dashboard/stats` | auth (JSON) | AJAX kartu status (ber-scope) |
| GET | `/permintaan` | auth | Daftar (DataTables) |
| GET/POST | `/permintaan/create`, `/permintaan` | operator | Ajukan |
| GET | `/permintaan/{id}` | policy `view` | Detail + timeline |
| GET/PUT | `/permintaan/{id}/edit`, `/permintaan/{id}` | operator pemilik, status `diajukan` | Ubah |
| DELETE | `/permintaan/{id}` | operator pemilik, status `diajukan` | Soft delete |
| POST | `/permintaan/{id}/transisi` | policy per transisi | **AJAX (JSON)**: body `{ke_status, catatan?, prioritas?, developer_id?, alasan?}` |
| GET | `/lampiran/{id}/unduh` | policy `view` permintaan induk | Unduh terotorisasi |
| Resource | `/pengguna`, `/perangkat-daerah` | admin | CRUD |

Middleware: `auth`, `role:admin|developer|operator`, `throttle:login`. **Tidak ada** route PUT/DELETE untuk `riwayat_status`.

## 4. Desain Visual (Web)

### 4.1 Prinsip
1. **Jelas dahulu, cantik kemudian** — backbone sebelum polesan.
2. **Mobile-first**: dirancang di 360px, diperluas ke atas.
3. **Status selalu terlihat** — badge berwarna + teks (bukan warna saja).
4. Bahasa Indonesia, nada formal-ramah, kalimat aksi singkat.

### 4.2 Token Warna (CSS variables, override Bootstrap)
| Token | Hex | Pemakaian |
|---|---|---|
| `--brand-900` | `#0B1F44` | Sidebar, header login |
| `--brand-700` | `#1D4ED8` | Primary button, link |
| `--brand-100` | `#E0EAFF` | Latar aksen halus |
| `--surface` | `#FFFFFF` | Kartu |
| `--bg` | `#F4F6FA` | Latar halaman |
| `--text` | `#1F2937` | Teks utama |
| `--muted` | `#6B7280` | Teks sekunder |
| `--border` | `#E5E7EB` | Garis |

**Warna status (badge)** — selalu pasangkan dengan label teks:
| Status | Latar | Teks | Label UI |
|---|---|---|---|
| diajukan | `#E5E7EB` | `#374151` | Diajukan |
| diverifikasi | `#DBEAFE` | `#1E40AF` | Diverifikasi |
| disetujui | `#E0E7FF` | `#3730A3` | Disetujui |
| dikerjakan | `#FEF3C7` | `#92400E` | Dikerjakan |
| selesai | `#D1FAE5` | `#065F46` | Selesai |
| ditolak | `#FEE2E2` | `#991B1B` | Ditolak |

**Prioritas:** rendah `#6B7280` · sedang `#2563EB` · tinggi `#EA580C` · mendesak `#DC2626` (pill kecil + ikon).

Kontras teks/latar minimal **4.5:1**.

### 4.3 Tipografi & Spasi
- Font: system stack `system-ui, -apple-system, "Segoe UI", Roboto, sans-serif` (tanpa dependensi eksternal).
- Skala: H1 1.5rem · H2 1.25rem · body 0.95rem · small 0.8rem.
- Spasi kelipatan 4px (Bootstrap `p-2/3/4`). Radius kartu 12px, tombol 8px. Bayangan ringan `0 1px 3px rgba(0,0,0,.08)`.

### 4.4 Layout
- **Breakpoint:** <576 (ponsel, target 360), 576–991 (tablet), ≥992 (desktop).
- **Desktop:** sidebar tetap kiri (240px) + topbar (nama user, peran, tombol keluar) + konten.
- **<992px:** sidebar jadi **offcanvas** (hamburger di topbar). Konten satu kolom.
- Container padding 12px di ponsel. **Tidak boleh ada scroll horizontal pada `body`** di 360px; tabel di dalam `.table-responsive`.
- Tombol aksi: tinggi min 44px di ponsel (target sentuh).

**Menu per peran**
| Admin | Developer | Operator |
|---|---|---|
| Dashboard · Permintaan · Pengguna · Perangkat Daerah | Dashboard · Tugas Saya | Dashboard · Permintaan Saya · Ajukan Baru |

### 4.5 Halaman

**Login** — kartu tengah (maks 400px), logo teks "SIPAD", field username & password (toggle lihat sandi), tombol "Masuk", alert galat inline. Latar `--brand-900`.

**Dashboard** — baris kartu ringkasan (2 kolom di 360px, 3–6 di desktop): Total, Diajukan, Diverifikasi, Disetujui, Dikerjakan, Selesai, Ditolak. Tombol "Muat ulang" + polling AJAX 30 dtk (indikator "Diperbarui HH:MM:SS WIB"). Bawah: 5 permintaan terbaru.

**Daftar Permintaan** — DataTables: kolom `Kode`, `Judul`, `Instansi`, `Jenis`, `Prioritas`, `Status`, `Target`, `Aksi`. Fitur: pencarian, urut, paginasi, `responsive: true` (kolom sekunder diciutkan di ponsel), bahasa Indonesia, filter status (select di atas tabel). Baris klik/tombol "Detail".

**Form Pengajuan / Ubah** — satu kolom: Judul, Jenis (select), Deskripsi (textarea), Target selesai (date), Lampiran (multi, petunjuk "PDF/JPG/PNG, maks 2 MB"). Validasi klien ringan + galat server inline (`.is-invalid` + `.invalid-feedback`). Tombol "Ajukan" (loading state saat submit).

**Detail Permintaan** (halaman paling penting)
1. Header: kode tiket, judul, badge status, pill prioritas.
2. Kartu info: instansi, pemohon, jenis, target, developer, deskripsi, alasan penolakan (jika ada).
3. Lampiran: daftar dengan ikon, ukuran, tombol unduh.
4. **Panel Aksi** (hanya tombol yang sah untuk peran+status; server tetap validasi):
   - Admin @ diajukan → "Verifikasi", "Tolak" (modal alasan wajib).
   - Admin @ diverifikasi → "Setujui" (modal: pilih developer + prioritas wajib).
   - Developer @ disetujui → "Mulai Kerjakan".
   - Developer @ dikerjakan → "Selesaikan" (modal catatan wajib).
5. **Timeline Riwayat** vertikal: titik berwarna status, "Dari → Ke", oleh siapa, waktu (format `dd MMM yyyy HH:mm WIB`), catatan.
6. Semua aksi via **fetch AJAX**: tombol disabled + spinner, sukses → toast + render ulang badge/panel/timeline; 422 → pesan inline di modal; 403 → toast merah.

**Pengguna / Perangkat Daerah** (Admin) — DataTables + modal/halaman form; konfirmasi hapus via modal Bootstrap (bukan `confirm()` bawaan bila sempat).

**Halaman galat** — 403, 404, 500 ramah (tanpa stack trace) dengan tombol "Kembali ke Dashboard".

### 4.6 Komponen Umum
- **Toast** (Bootstrap) pojok kanan atas; sukses hijau, galat merah, otomatis hilang 4 dtk.
- **Empty state:** ikon + teks "Belum ada permintaan." + CTA sesuai peran.
- **Loading:** spinner kecil di tombol; skeleton/teks "Memuat…" di area dinamis.
- **Flash message** server-side di atas konten.
- **Format tanggal:** `Carbon::setLocale('id')`, tampil `10 Des 2026, 14:30 WIB`.

### 4.7 JavaScript AJAX (spesifikasi)
```js
// public/js/permintaan-detail.js (pola)
async function kirimTransisi(id, payload) {
  const res = await fetch(`/permintaan/${id}/transisi`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    },
    body: JSON.stringify(payload),
  });
  const json = await res.json();
  if (!res.ok) throw { status: res.status, ...json };   // 422 → json.errors
  return json.data;                                      // objek permintaan + riwayat terbaru
}
```
Render dengan `textContent` / elemen DOM, **bukan** `innerHTML` untuk data pengguna.

## 5. Desain Mobile (Flutter, Material 3)

### 5.1 Tema
- `ColorScheme.fromSeed(seedColor: #1D4ED8)`; `useMaterial3: true`; font bawaan.
- Warna chip status sama dengan tabel 4.2.
- Bahasa UI: Indonesia.

### 5.2 Layar & State

**Splash/Gate** — cek token di Secure Storage → `/api/me`; valid → Daftar; gagal/401 → Login.

**Login**
- Logo teks, field username & password (toggle lihat), tombol "Masuk" (loading).
- Ikon ⚙️ pojok → **bottom sheet "Alamat Server"**: field Base URL (contoh `http://10.0.2.2:8000`), tombol "Simpan" & "Atur ulang ke bawaan". Disimpan di `shared_preferences`. Validasi: harus URL `http/https`, buang `/` di akhir.
- Galat dari API (401/422/jaringan) tampil sebagai teks merah di atas tombol.

**Daftar Permintaan**
- AppBar: judul "Permintaan", menu: Filter status, Keluar.
- Body `RefreshIndicator` (pull-to-refresh) + `ListView` kartu:
  - Baris 1: kode tiket (kecil, muted) + chip status.
  - Baris 2: judul (maks 2 baris, ellipsis).
  - Baris 3: instansi · jenis · target.
  - Baris 4: pill prioritas, nama developer (jika ada).
- **Empat state wajib:**
  | State | Tampilan |
  |---|---|
  | Loading awal | `CircularProgressIndicator` di tengah (atau skeleton) |
  | Kosong | Ikon + "Belum ada permintaan." + tombol "Muat ulang" |
  | Galat jaringan/server | Ikon awan putus + pesan + tombol "Coba lagi" |
  | Data | Daftar + pull-to-refresh + loading footer saat memuat halaman berikutnya |
- Paginasi: `per_page=15`, muat halaman berikutnya saat scroll mendekati akhir.
- **401** di mana pun → hapus token, navigasi ke Login dengan snackbar "Sesi berakhir, silakan masuk lagi."

**Detail (P1)** — kartu info + timeline riwayat vertikal.

### 5.3 Teknis Mobile
- `ApiClient`: Dio dengan `baseUrl` dibaca dari `ConfigStore` setiap request (agar perubahan langsung efektif); interceptor menambah `Authorization: Bearer`, `Accept: application/json`; timeout 15 dtk.
- Android: `minSdkVersion 29` (Android 10+); `INTERNET` permission; untuk dev HTTP lokal set `android:usesCleartextTraffic="true"` (dokumentasikan; produksi pakai HTTPS).
- Build: `flutter build apk --release` → salin ke `/release/sipad-v1.0.apk`.
- Emulator Android: host mesin = `10.0.2.2`. Perangkat fisik: IP LAN komputer + `php artisan serve --host=0.0.0.0`.

## 6. Pesan Galat & Microcopy (ID)

| Situasi | Pesan |
|---|---|
| Login gagal | Username atau kata sandi salah. |
| Akun nonaktif | Akun Anda dinonaktifkan. Hubungi Admin. |
| Tidak berhak | Anda tidak memiliki akses ke sumber daya ini. |
| Data tidak ada | Data tidak ditemukan. |
| Transisi tidak sah | Transisi status dari '{dari}' ke '{ke}' tidak diizinkan. |
| Alasan kosong | Alasan penolakan wajib diisi. |
| Catatan kosong | Catatan penyelesaian wajib diisi. |
| Developer/prioritas kosong | Developer dan prioritas wajib ditetapkan sebelum menyetujui. |
| Berkas tidak valid | Berkas harus berformat PDF, JPG, atau PNG dan maksimal 2 MB. |
| Galat server | Terjadi kesalahan pada server. Silakan coba lagi. |
| Jaringan (mobile) | Tidak dapat terhubung ke server. Periksa koneksi atau alamat server. |

## 7. Aksesibilitas & Kualitas
- Label `<label for>` pada semua input; `aria-live="polite"` untuk toast; fokus terlihat; urutan tab logis.
- Ikon bermakna diberi teks/`aria-label`.
- Uji manual: Chrome 360px, Firefox, dan dua sesi berbeda role bersamaan (profil/incognito terpisah).
