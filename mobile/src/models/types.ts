export type StatusPermintaan =
  | 'diajukan'
  | 'diverifikasi'
  | 'disetujui'
  | 'dikerjakan'
  | 'selesai'
  | 'ditolak';

export interface PerangkatDaerahRef {
  id: number;
  nama: string;
}

export interface User {
  id: number;
  name: string;
  username: string;
  role: 'admin' | 'developer' | 'operator';
  perangkat_daerah: PerangkatDaerahRef | null;
}

export interface PermintaanItem {
  id: number;
  kode_tiket: string;
  judul: string;
  jenis: string;
  status: StatusPermintaan;
  prioritas: string | null;
  target_selesai: string | null;
  perangkat_daerah: PerangkatDaerahRef | null;
  developer: { id: number; name: string } | null;
  created_at: string;
}

export interface RiwayatItem {
  dari_status: StatusPermintaan | null;
  ke_status: StatusPermintaan;
  catatan: string | null;
  diubah_oleh: string;
  created_at: string;
}

export interface LampiranItem {
  id: number;
  nama: string;
  ukuran: number;
  mime: string;
}

export interface PermintaanDetail extends PermintaanItem {
  deskripsi: string;
  alasan_penolakan: string | null;
  pemohon: { id: number; name: string; username: string } | null;
  lampiran: LampiranItem[];
  riwayat: RiwayatItem[];
  updated_at: string;
}

export interface PaginationMeta {
  current_page: number;
  per_page: number;
  total: number;
  last_page: number;
}

export const STATUS_META: Record<
  StatusPermintaan,
  { label: string; bg: string; text: string }
> = {
  diajukan: { label: 'Diajukan', bg: '#E5E7EB', text: '#374151' },
  diverifikasi: { label: 'Diverifikasi', bg: '#DBEAFE', text: '#1E40AF' },
  disetujui: { label: 'Disetujui', bg: '#E0E7FF', text: '#3730A3' },
  dikerjakan: { label: 'Dikerjakan', bg: '#FEF3C7', text: '#92400E' },
  selesai: { label: 'Selesai', bg: '#D1FAE5', text: '#065F46' },
  ditolak: { label: 'Ditolak', bg: '#FEE2E2', text: '#991B1B' },
};

export const PRIORITAS_COLOR: Record<string, string> = {
  rendah: '#6B7280',
  sedang: '#2563EB',
  tinggi: '#EA580C',
  mendesak: '#DC2626',
};
