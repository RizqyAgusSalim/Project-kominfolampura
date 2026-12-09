# Asumsi Teknis & Fungsional (SIPAD)

Dokumen ini mencatat asumsi yang diambil untuk menyelesaikan ambiguitas kecil pada spesifikasi agar pengembangan tetap berjalan cepat dan konsisten.

1. **Penolakan tiket (`ditolak`):** Sesuai `PRD.md §4.1`, penolakan hanya dapat dilakukan oleh Admin pada status `diajukan` dengan alasan penolakan wajib. Tiket yang sudah `diverifikasi` tidak dapat dibatalkan/ditolak.
2. **Alasan / catatan wajib:**
   - Transisi `diajukan -> ditolak`: alasan penolakan wajib diisi.
   - Transisi `dikerjakan -> selesai`: catatan penyelesaian wajib diisi.
   - Transisi `diverifikasi -> disetujui`: `developer_id` (user dengan role `developer` aktif) dan `prioritas` wajib ditetapkan.
3. **Kode tiket:** Format `REQ-{TAHUN}-{0001}` di-generate otomatis berdasarkan urutan nomor urut pada tahun berjalan (menggunakan query max/count termasuk soft-deleted agar tidak bentrok dengan constraint `UNIQUE` `kode_tiket`).
4. **Database lokal:** Menggunakan MariaDB 10.11.19 (XAMPP) dengan nama database `sipad`.
5. **Prioritas pengerjaan:** Website (Laravel MVC + Session Auth + RBAC + DataTables + AJAX + Dashboard) diselesaikan terlebih dahulu secara utuh sebelum bagian Mobile/REST API lanjutan.
6. **Stack Mobile (`/mobile`):** Atas keputusan peserta, aplikasi mobile Android dibangun menggunakan **React Native (Expo)** dengan `expo-secure-store` (pengganti `flutter_secure_storage`) dan `@react-native-async-storage/async-storage` (pengganti `shared_preferences`), tetap memenuhi target Android 10+ (`minSdkVersion 29`), 4 state layar, pull-to-refresh, dan Base URL dinamis.
