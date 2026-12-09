import React, { useEffect, useState } from 'react';
import {
  ActivityIndicator,
  SafeAreaView,
  ScrollView,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import { PermintaanDetail, STATUS_META } from '../models/types';
import { PermintaanRepository } from '../repositories/permintaanRepository';
import { StatusChip } from '../widgets/StatusChip';

interface Props {
  permintaanId: number;
  onBack: () => void;
}

export function PermintaanDetailScreen({ permintaanId, onBack }: Props) {
  const [detail, setDetail] = useState<PermintaanDetail | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const fetchDetail = async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await PermintaanRepository.detail(permintaanId);
      setDetail(data);
    } catch (err: any) {
      setError(err.message || 'Gagal memuat detail permintaan.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchDetail();
  }, [permintaanId]);

  return (
    <SafeAreaView style={styles.safe}>
      <View style={styles.header}>
        <TouchableOpacity style={styles.backBtn} onPress={onBack}>
          <Text style={styles.backText}>← Kembali</Text>
        </TouchableOpacity>
        <Text style={styles.headerTitle}>Detail Permintaan</Text>
        <View style={{ width: 64 }} />
      </View>

      {loading ? (
        <View style={styles.centerState}>
          <ActivityIndicator size="large" color="#1D4ED8" />
        </View>
      ) : error || !detail ? (
        <View style={styles.centerState}>
          <Text style={styles.errorText}>{error || 'Data tidak ditemukan.'}</Text>
          <TouchableOpacity style={styles.retryBtn} onPress={fetchDetail}>
            <Text style={styles.retryText}>Coba Lagi</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <ScrollView contentContainerStyle={styles.content}>
          <View style={styles.card}>
            <View style={styles.rowBetween}>
              <Text style={styles.kode}>{detail.kode_tiket}</Text>
              <StatusChip status={detail.status} />
            </View>
            <Text style={styles.judul}>{detail.judul}</Text>

            <View style={styles.infoRow}>
              <Text style={styles.infoLabel}>Instansi</Text>
              <Text style={styles.infoValue}>
                {detail.perangkat_daerah?.nama ?? '-'}
              </Text>
            </View>
            <View style={styles.infoRow}>
              <Text style={styles.infoLabel}>Pemohon</Text>
              <Text style={styles.infoValue}>{detail.pemohon?.name ?? '-'}</Text>
            </View>
            <View style={styles.infoRow}>
              <Text style={styles.infoLabel}>Developer</Text>
              <Text style={styles.infoValue}>
                {detail.developer?.name ?? 'Belum ditugaskan'}
              </Text>
            </View>
            <View style={styles.infoRow}>
              <Text style={styles.infoLabel}>Target Selesai</Text>
              <Text style={styles.infoValue}>{detail.target_selesai ?? '-'}</Text>
            </View>

            <Text style={styles.sectionTitle}>Deskripsi</Text>
            <Text style={styles.desc}>{detail.deskripsi}</Text>

            {detail.alasan_penolakan ? (
              <View style={styles.rejectBox}>
                <Text style={styles.rejectTitle}>Alasan Penolakan</Text>
                <Text style={styles.rejectText}>{detail.alasan_penolakan}</Text>
              </View>
            ) : null}
          </View>

          <View style={styles.card}>
            <Text style={styles.sectionTitle}>Timeline Riwayat Status</Text>
            {detail.riwayat.map((r, idx) => (
              <View key={idx} style={styles.timelineItem}>
                <View style={styles.rowBetween}>
                  <Text style={styles.timelineStatus}>
                    {r.dari_status
                      ? `${STATUS_META[r.dari_status]?.label ?? r.dari_status} → `
                      : ''}
                    {STATUS_META[r.ke_status]?.label ?? r.ke_status}
                  </Text>
                </View>
                <Text style={styles.timelineMeta}>
                  Oleh {r.diubah_oleh} · {r.created_at}
                </Text>
                {r.catatan ? (
                  <Text style={styles.timelineNote}>{r.catatan}</Text>
                ) : null}
              </View>
            ))}
          </View>
        </ScrollView>
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: '#F4F6FA' },
  header: {
    backgroundColor: '#0B1F44',
    paddingHorizontal: 14,
    paddingVertical: 14,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  backBtn: { paddingVertical: 4, paddingHorizontal: 6 },
  backText: { color: '#FFFFFF', fontSize: 13, fontWeight: '600' },
  headerTitle: { color: '#FFFFFF', fontSize: 16, fontWeight: '700' },
  centerState: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    padding: 24,
  },
  errorText: { color: '#DC2626', fontSize: 13, textAlign: 'center' },
  retryBtn: {
    marginTop: 14,
    backgroundColor: '#1D4ED8',
    paddingHorizontal: 16,
    paddingVertical: 10,
    borderRadius: 8,
  },
  retryText: { color: '#FFFFFF', fontWeight: '600' },
  content: { padding: 12, gap: 12 },
  card: {
    backgroundColor: '#FFFFFF',
    borderRadius: 12,
    padding: 16,
    borderWidth: 1,
    borderColor: '#E5E7EB',
  },
  rowBetween: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  kode: { fontSize: 12, fontWeight: '700', color: '#6B7280' },
  judul: { fontSize: 17, fontWeight: '700', color: '#1F2937', marginBottom: 12 },
  infoRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 6,
    borderBottomWidth: 1,
    borderBottomColor: '#F3F4F6',
  },
  infoLabel: { fontSize: 12, color: '#6B7280', fontWeight: '600' },
  infoValue: { fontSize: 12, color: '#1F2937', flexShrink: 1, textAlign: 'right' },
  sectionTitle: {
    fontSize: 14,
    fontWeight: '700',
    color: '#0B1F44',
    marginTop: 12,
    marginBottom: 6,
  },
  desc: { fontSize: 13, color: '#374151', lineHeight: 20 },
  rejectBox: {
    marginTop: 12,
    backgroundColor: '#FEE2E2',
    borderRadius: 8,
    padding: 10,
  },
  rejectTitle: { fontSize: 12, fontWeight: '700', color: '#991B1B' },
  rejectText: { fontSize: 12, color: '#7F1D1D', marginTop: 2 },
  timelineItem: {
    borderLeftWidth: 2,
    borderLeftColor: '#BFDBFE',
    paddingLeft: 12,
    marginBottom: 12,
  },
  timelineStatus: { fontSize: 13, fontWeight: '700', color: '#1E40AF' },
  timelineMeta: { fontSize: 11, color: '#6B7280', marginTop: 2 },
  timelineNote: {
    fontSize: 12,
    color: '#374151',
    backgroundColor: '#F9FAFB',
    padding: 8,
    borderRadius: 6,
    marginTop: 4,
  },
});
