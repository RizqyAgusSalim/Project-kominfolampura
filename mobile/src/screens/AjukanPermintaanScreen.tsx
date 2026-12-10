import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  KeyboardAvoidingView,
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
import { PermintaanDetail } from '../models/types';
import { PermintaanRepository } from '../repositories/permintaanRepository';

interface Props {
  onBack: () => void;
  onCreated: (detail: PermintaanDetail) => void;
}

const JENIS_OPTIONS = [
  { value: 'aplikasi_baru', label: 'Aplikasi Baru' },
  { value: 'pengembangan_fitur', label: 'Pengembangan Fitur' },
  { value: 'perbaikan_bug', label: 'Perbaikan Bug' },
  { value: 'integrasi_data', label: 'Integrasi Data' },
  { value: 'lainnya', label: 'Lainnya' },
];

function defaultTargetDate(): string {
  const d = new Date();
  d.setDate(d.getDate() + 7);
  const pad = (n: number) => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
}

export function AjukanPermintaanScreen({ onBack, onCreated }: Props) {
  const [judul, setJudul] = useState('');
  const [jenis, setJenis] = useState('aplikasi_baru');
  const [deskripsi, setDeskripsi] = useState('');
  const [targetSelesai, setTargetSelesai] = useState(defaultTargetDate());
  const [submitting, setSubmitting] = useState(false);
  const [errors, setErrors] = useState<Record<string, string>>({});

  const handleSubmit = async () => {
    const nextErrors: Record<string, string> = {};
    if (judul.trim().length < 5) {
      nextErrors.judul = 'Judul minimal 5 karakter.';
    }
    if (deskripsi.trim().length < 20) {
      nextErrors.deskripsi = 'Deskripsi minimal 20 karakter.';
    }
    if (!/^\d{4}-\d{2}-\d{2}$/.test(targetSelesai.trim())) {
      nextErrors.target_selesai = 'Gunakan format tanggal YYYY-MM-DD.';
    }

    if (Object.keys(nextErrors).length > 0) {
      setErrors(nextErrors);
      return;
    }

    setErrors({});
    setSubmitting(true);
    try {
      const res = await PermintaanRepository.create({
        judul: judul.trim(),
        jenis,
        deskripsi: deskripsi.trim(),
        target_selesai: targetSelesai.trim(),
      });
      Alert.alert('Berhasil', res.message);
      onCreated(res.detail);
    } catch (err: any) {
      if (err.errors) {
        const mapped: Record<string, string> = {};
        Object.keys(err.errors).forEach((k) => {
          mapped[k] = err.errors[k][0];
        });
        setErrors(mapped);
      } else {
        Alert.alert('Gagal', err.message || 'Gagal mengajukan permintaan.');
      }
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <SafeAreaView style={styles.safe}>
      <View style={styles.header}>
        <TouchableOpacity style={styles.backBtn} onPress={onBack}>
          <Ionicons name="arrow-back" size={20} color="#FFFFFF" />
          <Text style={styles.backText}>Kembali</Text>
        </TouchableOpacity>
        <Text style={styles.headerTitle}>Ajukan Permintaan</Text>
        <View style={{ width: 72 }} />
      </View>

      <KeyboardAvoidingView
        style={{ flex: 1 }}
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
      >
        <ScrollView contentContainerStyle={styles.content}>
          <View style={styles.card}>
            <Text style={styles.label}>Judul Permintaan *</Text>
            <TextInput
              style={[styles.input, errors.judul && styles.inputError]}
              value={judul}
              onChangeText={setJudul}
              placeholder="Contoh: Portal Layanan Perizinan Online"
              editable={!submitting}
            />
            {errors.judul ? <Text style={styles.errText}>{errors.judul}</Text> : null}

            <Text style={styles.label}>Jenis Layanan *</Text>
            <View style={styles.chipWrap}>
              {JENIS_OPTIONS.map((opt) => {
                const active = jenis === opt.value;
                return (
                  <TouchableOpacity
                    key={opt.value}
                    style={[styles.chip, active && styles.chipActive]}
                    onPress={() => setJenis(opt.value)}
                    disabled={submitting}
                  >
                    <Text style={[styles.chipText, active && styles.chipTextActive]}>
                      {opt.label}
                    </Text>
                  </TouchableOpacity>
                );
              })}
            </View>

            <Text style={styles.label}>Deskripsi Kebutuhan *</Text>
            <TextInput
              style={[styles.textarea, errors.deskripsi && styles.inputError]}
              value={deskripsi}
              onChangeText={setDeskripsi}
              multiline
              placeholder="Jelaskan tujuan, pengguna, dan fitur yang dibutuhkan (min. 20 karakter)..."
              editable={!submitting}
            />
            {errors.deskripsi ? (
              <Text style={styles.errText}>{errors.deskripsi}</Text>
            ) : null}

            <Text style={styles.label}>Target Selesai (YYYY-MM-DD) *</Text>
            <TextInput
              style={[styles.input, errors.target_selesai && styles.inputError]}
              value={targetSelesai}
              onChangeText={setTargetSelesai}
              placeholder="2026-12-20"
              editable={!submitting}
            />
            {errors.target_selesai ? (
              <Text style={styles.errText}>{errors.target_selesai}</Text>
            ) : null}
          </View>
        </ScrollView>

        <View style={styles.bottomBar}>
          <TouchableOpacity
            style={[styles.submitBtn, submitting && { opacity: 0.7 }]}
            onPress={handleSubmit}
            disabled={submitting}
          >
            {submitting ? (
              <ActivityIndicator color="#FFFFFF" />
            ) : (
              <>
                <Ionicons name="send" size={18} color="#FFFFFF" />
                <Text style={styles.submitText}>Ajukan Permintaan</Text>
              </>
            )}
          </TouchableOpacity>
        </View>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: '#F4F7FB' },
  header: {
    backgroundColor: '#0B1F44',
    paddingHorizontal: 14,
    paddingTop: Platform.OS === 'android' ? (StatusBar.currentHeight ?? 24) + 14 : 14,
    paddingBottom: 16,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  backBtn: { flexDirection: 'row', alignItems: 'center', gap: 4, padding: 4 },
  backText: { color: '#FFFFFF', fontSize: 13, fontWeight: '600' },
  headerTitle: { color: '#FFFFFF', fontSize: 16, fontWeight: '700' },
  content: { padding: 14 },
  card: {
    backgroundColor: '#FFFFFF',
    borderRadius: 16,
    padding: 16,
    borderWidth: 1,
    borderColor: '#E5E7EB',
  },
  label: { fontSize: 13, fontWeight: '600', color: '#1F2937', marginBottom: 6, marginTop: 10 },
  input: {
    borderWidth: 1,
    borderColor: '#D1D5DB',
    borderRadius: 10,
    paddingHorizontal: 12,
    paddingVertical: 10,
    fontSize: 14,
    backgroundColor: '#FFFFFF',
  },
  textarea: {
    borderWidth: 1,
    borderColor: '#D1D5DB',
    borderRadius: 10,
    paddingHorizontal: 12,
    paddingVertical: 10,
    minHeight: 100,
    textAlignVertical: 'top',
    fontSize: 14,
    backgroundColor: '#FFFFFF',
  },
  inputError: { borderColor: '#DC2626' },
  errText: { color: '#DC2626', fontSize: 12, marginTop: 4 },
  chipWrap: { flexDirection: 'row', flexWrap: 'wrap', gap: 8, marginBottom: 4 },
  chip: {
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: 999,
    backgroundColor: '#F3F4F6',
  },
  chipActive: { backgroundColor: '#1D4ED8' },
  chipText: { fontSize: 12, fontWeight: '600', color: '#374151' },
  chipTextActive: { color: '#FFFFFF' },
  bottomBar: {
    backgroundColor: '#FFFFFF',
    borderTopWidth: 1,
    borderTopColor: '#E5E7EB',
    padding: 14,
  },
  submitBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    backgroundColor: '#1D4ED8',
    borderRadius: 12,
    paddingVertical: 14,
  },
  submitText: { color: '#FFFFFF', fontSize: 15, fontWeight: '700' },
});
