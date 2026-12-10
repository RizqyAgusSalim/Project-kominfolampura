import { Ionicons } from '@expo/vector-icons';
import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  Modal,
  Platform,
  SafeAreaView,
  ScrollView,
  StatusBar,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from 'react-native';
import {
  PRIORITAS_COLOR,
  PermintaanDetail,
  STATUS_META,
  StatusPermintaan,
  User,
} from '../models/types';
import {
  DeveloperOption,
  PermintaanRepository,
} from '../repositories/permintaanRepository';
import { StatusChip } from '../widgets/StatusChip';

interface Props {
  permintaanId: number;
  user: User;
  onBack: () => void;
}

const PRIORITAS_OPTIONS = [
  { value: 'rendah', label: 'Rendah' },
  { value: 'sedang', label: 'Sedang' },
  { value: 'tinggi', label: 'Tinggi' },
  { value: 'mendesak', label: 'Mendesak' },
];

export function PermintaanDetailScreen({ permintaanId, user, onBack }: Props) {
  const [detail, setDetail] = useState<PermintaanDetail | null>(null);
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const [developers, setDevelopers] = useState<DeveloperOption[]>([]);
  const [showTolakModal, setShowTolakModal] = useState(false);
  const [alasanTolak, setAlasanTolak] = useState('');
  const [showSetujuiModal, setShowSetujuiModal] = useState(false);
  const [selectedDevId, setSelectedDevId] = useState<number | null>(null);
  const [selectedPrioritas, setSelectedPrioritas] = useState<string>('sedang');
  const [catatanSetujui, setCatatanSetujui] = useState('');
  const [showSelesaiModal, setShowSelesaiModal] = useState(false);
  const [catatanSelesai, setCatatanSelesai] = useState('');

  const fetchDetail = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const data = await PermintaanRepository.detail(permintaanId);
      setDetail(data);
      if (user.role === 'admin' && data.status === 'diverifikasi') {
        const devs = await PermintaanRepository.developers();
        setDevelopers(devs);
        if (devs.length > 0) {
          setSelectedDevId((prev) => prev ?? devs[0].id);
        }
      }
    } catch (err: any) {
      setError(err.message || 'Gagal memuat detail permintaan.');
    } finally {
      setLoading(false);
    }
  }, [permintaanId, user.role]);

  useEffect(() => {
    fetchDetail();
  }, [fetchDetail]);

  const runTransition = async (payload: {
    ke_status: StatusPermintaan;
    catatan?: string;
    alasan?: string;
    developer_id?: number;
    prioritas?: string;
  }) => {
    setSubmitting(true);
    try {
      const res = await PermintaanRepository.transition(permintaanId, payload);
      setDetail(res.detail);
      setShowTolakModal(false);
      setShowSetujuiModal(false);
      setShowSelesaiModal(false);
      setAlasanTolak('');
      setCatatanSetujui('');
      setCatatanSelesai('');
      Alert.alert('Berhasil', res.message);

      if (user.role === 'admin' && res.detail.status === 'diverifikasi') {
        const devs = await PermintaanRepository.developers();
        setDevelopers(devs);
        if (devs.length > 0) setSelectedDevId(devs[0].id);
      }
    } catch (err: any) {
      Alert.alert('Gagal', err.message || 'Transisi status gagal.');
    } finally {
      setSubmitting(false);
    }
  };

  const isAssignedDev =
    user.role === 'developer' &&
    detail?.developer?.id !== undefined &&
    Number(detail.developer.id) === Number(user.id);

  return (
    <SafeAreaView style={styles.safe}>
      <View style={styles.header}>
        <TouchableOpacity style={styles.backBtn} onPress={onBack}>
          <Ionicons name="arrow-back" size={20} color="#FFFFFF" />
          <Text style={styles.backText}>Kembali</Text>
        </TouchableOpacity>
        <Text style={styles.headerTitle}>Detail Permintaan</Text>
        <View style={{ width: 72 }} />
      </View>

      {loading ? (
        <View style={styles.centerState}>
          <ActivityIndicator size="large" color="#1D4ED8" />
        </View>
      ) : error || !detail ? (
        <View style={styles.centerState}>
          <Ionicons name="alert-circle-outline" size={40} color="#DC2626" />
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
              <View style={{ flexDirection: 'row', gap: 6, alignItems: 'center' }}>
                {detail.prioritas ? (
                  <View
                    style={[
                      styles.prioPill,
                      { backgroundColor: PRIORITAS_COLOR[detail.prioritas] ?? '#6B7280' },
                    ]}
                  >
                    <Text style={styles.prioText}>{detail.prioritas}</Text>
                  </View>
                ) : null}
                <StatusChip status={detail.status} />
              </View>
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
                <View style={{ flexDirection: 'row', alignItems: 'center', gap: 6 }}>
                  <Ionicons name="close-circle" size={16} color="#991B1B" />
                  <Text style={styles.rejectTitle}>Alasan Penolakan</Text>
                </View>
                <Text style={styles.rejectText}>{detail.alasan_penolakan}</Text>
              </View>
            ) : null}
          </View>

          {/* Panel Aksi sesuai Role & Status */}
          {((user.role === 'admin' && (detail.status === 'diajukan' || detail.status === 'diverifikasi')) ||
            (isAssignedDev && (detail.status === 'disetujui' || detail.status === 'dikerjakan'))) ? (
            <View style={styles.card}>
              <Text style={styles.sectionTitleTop}>Panel Aksi</Text>
              <View style={styles.actionRow}>
                {user.role === 'admin' && detail.status === 'diajukan' ? (
                  <>
                    <TouchableOpacity
                      style={[styles.btnAction, styles.btnPrimary]}
                      disabled={submitting}
                      onPress={() => runTransition({ ke_status: 'diverifikasi' })}
                    >
                      <Ionicons name="checkmark-circle-outline" size={18} color="#FFFFFF" />
                      <Text style={styles.btnActionText}>Verifikasi</Text>
                    </TouchableOpacity>
                    <TouchableOpacity
                      style={[styles.btnAction, styles.btnDanger]}
                      disabled={submitting}
                      onPress={() => setShowTolakModal(true)}
                    >
                      <Ionicons name="close-circle-outline" size={18} color="#FFFFFF" />
                      <Text style={styles.btnActionText}>Tolak</Text>
                    </TouchableOpacity>
                  </>
                ) : null}

                {user.role === 'admin' && detail.status === 'diverifikasi' ? (
                  <TouchableOpacity
                    style={[styles.btnAction, styles.btnPrimary]}
                    disabled={submitting}
                    onPress={() => setShowSetujuiModal(true)}
                  >
                    <Ionicons name="person-add-outline" size={18} color="#FFFFFF" />
                    <Text style={styles.btnActionText}>Setujui &amp; Tugaskan</Text>
                  </TouchableOpacity>
                ) : null}

                {isAssignedDev && detail.status === 'disetujui' ? (
                  <TouchableOpacity
                    style={[styles.btnAction, styles.btnWarning]}
                    disabled={submitting}
                    onPress={() => runTransition({ ke_status: 'dikerjakan' })}
                  >
                    <Ionicons name="play-circle-outline" size={18} color="#FFFFFF" />
                    <Text style={styles.btnActionText}>Mulai Kerjakan</Text>
                  </TouchableOpacity>
                ) : null}

                {isAssignedDev && detail.status === 'dikerjakan' ? (
                  <TouchableOpacity
                    style={[styles.btnAction, styles.btnSuccess]}
                    disabled={submitting}
                    onPress={() => setShowSelesaiModal(true)}
                  >
                    <Ionicons name="checkmark-done-outline" size={18} color="#FFFFFF" />
                    <Text style={styles.btnActionText}>Selesaikan</Text>
                  </TouchableOpacity>
                ) : null}
              </View>
            </View>
          ) : null}

          <View style={styles.card}>
            <Text style={styles.sectionTitleTop}>Timeline Riwayat Status</Text>
            {detail.riwayat.map((r, idx) => (
              <View key={idx} style={styles.timelineItem}>
                <Text style={styles.timelineStatus}>
                  {r.dari_status
                    ? `${STATUS_META[r.dari_status]?.label ?? r.dari_status} → `
                    : ''}
                  {STATUS_META[r.ke_status]?.label ?? r.ke_status}
                </Text>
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

      {/* Modal Tolak */}
      <Modal visible={showTolakModal} transparent animationType="slide">
        <View style={styles.modalBackdrop}>
          <View style={styles.modalSheet}>
            <Text style={styles.modalTitle}>Tolak Permintaan</Text>
            <Text style={styles.modalLabel}>Alasan Penolakan *</Text>
            <TextInput
              style={styles.modalTextarea}
              value={alasanTolak}
              onChangeText={setAlasanTolak}
              multiline
              placeholder="Tuliskan alasan penolakan..."
            />
            <View style={styles.modalActions}>
              <TouchableOpacity
                style={styles.modalCancel}
                onPress={() => setShowTolakModal(false)}
              >
                <Text style={styles.modalCancelText}>Batal</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={[styles.modalSubmit, styles.btnDanger]}
                disabled={submitting || !alasanTolak.trim()}
                onPress={() =>
                  runTransition({ ke_status: 'ditolak', alasan: alasanTolak })
                }
              >
                <Text style={styles.btnActionText}>Tolak</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* Modal Setujui */}
      <Modal visible={showSetujuiModal} transparent animationType="slide">
        <View style={styles.modalBackdrop}>
          <View style={styles.modalSheet}>
            <Text style={styles.modalTitle}>Setujui &amp; Tugaskan</Text>
            <Text style={styles.modalLabel}>Pilih Developer *</Text>
            <View style={styles.chipWrap}>
              {developers.map((dev) => {
                const active = selectedDevId === dev.id;
                return (
                  <TouchableOpacity
                    key={dev.id}
                    style={[styles.selectChip, active && styles.selectChipActive]}
                    onPress={() => setSelectedDevId(dev.id)}
                  >
                    <Text style={[styles.selectChipText, active && styles.selectChipTextActive]}>
                      {dev.name}
                    </Text>
                  </TouchableOpacity>
                );
              })}
            </View>

            <Text style={styles.modalLabel}>Pilih Prioritas *</Text>
            <View style={styles.chipWrap}>
              {PRIORITAS_OPTIONS.map((p) => {
                const active = selectedPrioritas === p.value;
                return (
                  <TouchableOpacity
                    key={p.value}
                    style={[styles.selectChip, active && styles.selectChipActive]}
                    onPress={() => setSelectedPrioritas(p.value)}
                  >
                    <Text style={[styles.selectChipText, active && styles.selectChipTextActive]}>
                      {p.label}
                    </Text>
                  </TouchableOpacity>
                );
              })}
            </View>

            <Text style={styles.modalLabel}>Catatan (Opsional)</Text>
            <TextInput
              style={styles.modalTextarea}
              value={catatanSetujui}
              onChangeText={setCatatanSetujui}
              multiline
              placeholder="Catatan penugasan..."
            />

            <View style={styles.modalActions}>
              <TouchableOpacity
                style={styles.modalCancel}
                onPress={() => setShowSetujuiModal(false)}
              >
                <Text style={styles.modalCancelText}>Batal</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={[styles.modalSubmit, styles.btnPrimary]}
                disabled={submitting || !selectedDevId}
                onPress={() =>
                  runTransition({
                    ke_status: 'disetujui',
                    developer_id: selectedDevId ?? undefined,
                    prioritas: selectedPrioritas,
                    catatan: catatanSetujui,
                  })
                }
              >
                <Text style={styles.btnActionText}>Setujui</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* Modal Selesai */}
      <Modal visible={showSelesaiModal} transparent animationType="slide">
        <View style={styles.modalBackdrop}>
          <View style={styles.modalSheet}>
            <Text style={styles.modalTitle}>Selesaikan Permintaan</Text>
            <Text style={styles.modalLabel}>Catatan Penyelesaian *</Text>
            <TextInput
              style={styles.modalTextarea}
              value={catatanSelesai}
              onChangeText={setCatatanSelesai}
              multiline
              placeholder="Tuliskan ringkasan hasil pengerjaan..."
            />
            <View style={styles.modalActions}>
              <TouchableOpacity
                style={styles.modalCancel}
                onPress={() => setShowSelesaiModal(false)}
              >
                <Text style={styles.modalCancelText}>Batal</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={[styles.modalSubmit, styles.btnSuccess]}
                disabled={submitting || !catatanSelesai.trim()}
                onPress={() =>
                  runTransition({ ke_status: 'selesai', catatan: catatanSelesai })
                }
              >
                <Text style={styles.btnActionText}>Selesaikan</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: '#F4F6FA' },
  header: {
    backgroundColor: '#0B1F44',
    paddingHorizontal: 14,
    paddingTop: Platform.OS === 'android' ? (StatusBar.currentHeight ?? 24) + 14 : 14,
    paddingBottom: 16,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  backBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    paddingVertical: 4,
    paddingHorizontal: 6,
  },
  backText: { color: '#FFFFFF', fontSize: 13, fontWeight: '600' },
  headerTitle: { color: '#FFFFFF', fontSize: 16, fontWeight: '700' },
  centerState: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    padding: 24,
  },
  errorText: { color: '#DC2626', fontSize: 13, textAlign: 'center', marginTop: 8 },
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
    borderRadius: 14,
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
  prioPill: { paddingHorizontal: 8, paddingVertical: 2, borderRadius: 999 },
  prioText: { color: '#FFFFFF', fontSize: 11, fontWeight: '600', textTransform: 'capitalize' },
  judul: { fontSize: 17, fontWeight: '700', color: '#1F2937', marginBottom: 12 },
  infoRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 7,
    borderBottomWidth: 1,
    borderBottomColor: '#F3F4F6',
  },
  infoLabel: { fontSize: 12, color: '#6B7280', fontWeight: '600' },
  infoValue: { fontSize: 12, color: '#1F2937', flexShrink: 1, textAlign: 'right' },
  sectionTitleTop: {
    fontSize: 14,
    fontWeight: '700',
    color: '#0B1F44',
    marginBottom: 10,
  },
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
    borderRadius: 10,
    padding: 12,
  },
  rejectTitle: { fontSize: 12, fontWeight: '700', color: '#991B1B' },
  rejectText: { fontSize: 12, color: '#7F1D1D', marginTop: 4 },
  actionRow: { flexDirection: 'row', flexWrap: 'wrap', gap: 10 },
  btnAction: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
    paddingHorizontal: 16,
    paddingVertical: 12,
    borderRadius: 10,
    flex: 1,
    minWidth: 130,
  },
  btnPrimary: { backgroundColor: '#1D4ED8' },
  btnDanger: { backgroundColor: '#DC2626' },
  btnWarning: { backgroundColor: '#D97706' },
  btnSuccess: { backgroundColor: '#059669' },
  btnActionText: { color: '#FFFFFF', fontWeight: '700', fontSize: 13 },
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
  modalBackdrop: {
    flex: 1,
    backgroundColor: 'rgba(11, 31, 68, 0.5)',
    justifyContent: 'flex-end',
  },
  modalSheet: {
    backgroundColor: '#FFFFFF',
    borderTopLeftRadius: 20,
    borderTopRightRadius: 20,
    padding: 20,
  },
  modalTitle: { fontSize: 17, fontWeight: '700', color: '#0B1F44', marginBottom: 12 },
  modalLabel: { fontSize: 12, fontWeight: '600', color: '#374151', marginBottom: 6, marginTop: 8 },
  modalTextarea: {
    borderWidth: 1,
    borderColor: '#D1D5DB',
    borderRadius: 10,
    padding: 10,
    minHeight: 76,
    textAlignVertical: 'top',
    fontSize: 13,
  },
  chipWrap: { flexDirection: 'row', flexWrap: 'wrap', gap: 8, marginBottom: 6 },
  selectChip: {
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: 999,
    backgroundColor: '#F3F4F6',
  },
  selectChipActive: { backgroundColor: '#1D4ED8' },
  selectChipText: { fontSize: 12, fontWeight: '600', color: '#374151' },
  selectChipTextActive: { color: '#FFFFFF' },
  modalActions: {
    flexDirection: 'row',
    justifyContent: 'flex-end',
    gap: 10,
    marginTop: 14,
  },
  modalCancel: {
    backgroundColor: '#F3F4F6',
    paddingHorizontal: 16,
    paddingVertical: 11,
    borderRadius: 10,
  },
  modalCancelText: { color: '#374151', fontWeight: '600' },
  modalSubmit: {
    paddingHorizontal: 18,
    paddingVertical: 11,
    borderRadius: 10,
  },
});
