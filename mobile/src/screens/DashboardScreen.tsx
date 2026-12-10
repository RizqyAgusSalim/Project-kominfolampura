import { Ionicons } from '@expo/vector-icons';
import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Platform,
  RefreshControl,
  SafeAreaView,
  ScrollView,
  StatusBar,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import { PermintaanItem, StatusPermintaan, User } from '../models/types';
import { PermintaanRepository } from '../repositories/permintaanRepository';
import { StatusChip } from '../widgets/StatusChip';

interface Props {
  user: User;
  onSelect: (item: PermintaanItem) => void;
  onGoToList: () => void;
  onCreateNew?: () => void;
}

const STAT_CARDS: Array<{
  key: 'total' | StatusPermintaan;
  label: string;
  color: string;
  bg: string;
}> = [
  { key: 'total', label: 'Total', color: '#0B1F44', bg: '#EFF6FF' },
  { key: 'diajukan', label: 'Diajukan', color: '#374151', bg: '#F3F4F6' },
  { key: 'diverifikasi', label: 'Diverifikasi', color: '#1E40AF', bg: '#DBEAFE' },
  { key: 'disetujui', label: 'Disetujui', color: '#3730A3', bg: '#E0E7FF' },
  { key: 'dikerjakan', label: 'Dikerjakan', color: '#92400E', bg: '#FEF3C7' },
  { key: 'selesai', label: 'Selesai', color: '#065F46', bg: '#D1FAE5' },
  { key: 'ditolak', label: 'Ditolak', color: '#991B1B', bg: '#FEE2E2' },
];

export function DashboardScreen({ user, onSelect, onGoToList, onCreateNew }: Props) {
  const [items, setItems] = useState<PermintaanItem[]>([]);
  const [counts, setCounts] = useState<Record<string, number>>({ total: 0 });
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [updatedAt, setUpdatedAt] = useState<string>('');

  const loadDashboard = useCallback(async (isRefresh = false) => {
    if (isRefresh) setRefreshing(true);
    else setLoading(true);
    setError(null);

    try {
      const res = await PermintaanRepository.list({ page: 1, perPage: 100 });
      const list = res.items;
      const nextCounts: Record<string, number> = {
        total: res.meta?.total ?? list.length,
        diajukan: 0,
        diverifikasi: 0,
        disetujui: 0,
        dikerjakan: 0,
        selesai: 0,
        ditolak: 0,
      };
      list.forEach((item) => {
        if (nextCounts[item.status] !== undefined) {
          nextCounts[item.status] += 1;
        }
      });
      setCounts(nextCounts);
      setItems(list.slice(0, 5));

      const now = new Date();
      const pad = (n: number) => String(n).padStart(2, '0');
      setUpdatedAt(`${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`);
    } catch (err: any) {
      setError(err.message || 'Tidak dapat memuat dashboard.');
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  }, []);

  useEffect(() => {
    loadDashboard(false);
  }, [loadDashboard]);

  const roleLabel =
    user.role === 'admin'
      ? 'Admin Diskominfo'
      : user.role === 'developer'
      ? 'Developer'
      : 'Operator Perangkat Daerah';

  return (
    <SafeAreaView style={styles.safe}>
      <View style={styles.header}>
        <Text style={styles.headerTitle}>Dashboard SIPAD</Text>
        <Text style={styles.headerSub}>
          {user.name} · {user.perangkat_daerah?.nama ?? user.role}
        </Text>
      </View>

      {loading ? (
        <View style={styles.centerState}>
          <ActivityIndicator size="large" color="#1D4ED8" />
          <Text style={styles.stateText}>Memuat ringkasan...</Text>
        </View>
      ) : error ? (
        <View style={styles.centerState}>
          <Ionicons name="cloud-offline-outline" size={44} color="#6B7280" />
          <Text style={styles.errorTitle}>Gagal Memuat Dashboard</Text>
          <Text style={styles.stateText}>{error}</Text>
          <TouchableOpacity style={styles.retryBtn} onPress={() => loadDashboard(false)}>
            <Text style={styles.retryText}>Coba Lagi</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <ScrollView
          contentContainerStyle={styles.content}
          refreshControl={
            <RefreshControl
              refreshing={refreshing}
              onRefresh={() => loadDashboard(true)}
              colors={['#1D4ED8']}
            />
          }
        >
          <View style={styles.welcomeBanner}>
            <Text style={styles.welcomeMeta}>
              {roleLabel}
              {user.perangkat_daerah?.nama ? ` · ${user.perangkat_daerah.nama}` : ''}
            </Text>
            <Text style={styles.welcomeTitle}>Selamat Datang, {user.name}!</Text>
            <Text style={styles.welcomeSub}>
              Pantau progres dan kelola permintaan pengembangan aplikasi perangkat daerah secara terpadu.
            </Text>
          </View>
          <View style={styles.sectionHeader}>
            <View>
              <Text style={styles.sectionTitle}>Ringkasan Permintaan</Text>
              {updatedAt ? (
                <Text style={styles.updatedText}>Diperbarui {updatedAt}</Text>
              ) : null}
            </View>
            <TouchableOpacity style={styles.refreshPill} onPress={() => loadDashboard(true)}>
              <Ionicons name="refresh-outline" size={14} color="#1D4ED8" />
              <Text style={styles.refreshPillText}>Muat ulang</Text>
            </TouchableOpacity>
          </View>

          {user.role === 'operator' && onCreateNew ? (
            <TouchableOpacity style={styles.ctaCreate} onPress={onCreateNew}>
              <Ionicons name="add-circle" size={20} color="#FFFFFF" />
              <Text style={styles.ctaCreateText}>Ajukan Permintaan Baru</Text>
            </TouchableOpacity>
          ) : null}

          <View style={styles.grid}>
            {STAT_CARDS.map((card) => (
              <View key={card.key} style={styles.statCard}>
                <View style={[styles.statBadge, { backgroundColor: card.bg }]}>
                  <Text style={[styles.statLabel, { color: card.color }]}>{card.label}</Text>
                </View>
                <Text style={[styles.statValue, { color: card.color }]}>
                  {counts[card.key] ?? 0}
                </Text>
              </View>
            ))}
          </View>

          <View style={styles.recentCard}>
            <View style={styles.recentHeader}>
              <Text style={styles.sectionTitle}>5 Permintaan Terbaru</Text>
              <TouchableOpacity onPress={onGoToList}>
                <Text style={styles.linkText}>Lihat semua</Text>
              </TouchableOpacity>
            </View>

            {items.length === 0 ? (
              <Text style={styles.emptyRecent}>Belum ada permintaan.</Text>
            ) : (
              items.map((item) => (
                <TouchableOpacity
                  key={item.id}
                  style={styles.recentRow}
                  onPress={() => onSelect(item)}
                  activeOpacity={0.75}
                >
                  <View style={styles.recentRowTop}>
                    <Text style={styles.kodeTiket}>{item.kode_tiket}</Text>
                    <StatusChip status={item.status} />
                  </View>
                  <Text style={styles.recentJudul} numberOfLines={2}>
                    {item.judul}
                  </Text>
                  <Text style={styles.recentMeta} numberOfLines={1}>
                    {item.perangkat_daerah?.nama ?? '-'} · Target {item.target_selesai ?? '-'}
                  </Text>
                </TouchableOpacity>
              ))
            )}
          </View>
        </ScrollView>
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: '#F4F7FB' },
  header: {
    backgroundColor: '#0B1F44',
    paddingHorizontal: 16,
    paddingTop: Platform.OS === 'android' ? (StatusBar.currentHeight ?? 24) + 14 : 14,
    paddingBottom: 16,
  },
  headerTitle: { color: '#FFFFFF', fontSize: 18, fontWeight: '700' },
  headerSub: { color: '#CBD5E1', fontSize: 12, marginTop: 2 },
  centerState: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 24 },
  errorTitle: { fontSize: 16, fontWeight: '700', color: '#1F2937', marginTop: 10 },
  stateText: { fontSize: 13, color: '#6B7280', textAlign: 'center', marginTop: 8 },
  retryBtn: {
    marginTop: 16,
    backgroundColor: '#1D4ED8',
    paddingHorizontal: 18,
    paddingVertical: 10,
    borderRadius: 10,
  },
  retryText: { color: '#FFFFFF', fontWeight: '600' },
  content: { padding: 14, gap: 14 },
  welcomeBanner: {
    backgroundColor: '#1D4ED8',
    borderRadius: 16,
    padding: 16,
    elevation: 3,
  },
  welcomeMeta: {
    color: '#BFDBFE',
    fontSize: 11,
    fontWeight: '600',
    marginBottom: 4,
  },
  welcomeTitle: {
    color: '#FFFFFF',
    fontSize: 20,
    fontWeight: '800',
    marginBottom: 4,
  },
  welcomeSub: {
    color: '#E0EAFF',
    fontSize: 12,
    lineHeight: 17,
  },
  sectionHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  sectionTitle: { fontSize: 15, fontWeight: '700', color: '#0B1F44' },
  updatedText: { fontSize: 11, color: '#6B7280', marginTop: 2 },
  refreshPill: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    backgroundColor: '#E0EAFF',
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 999,
  },
  refreshPillText: { color: '#1D4ED8', fontSize: 12, fontWeight: '700' },
  ctaCreate: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    backgroundColor: '#1D4ED8',
    borderRadius: 12,
    paddingVertical: 13,
    elevation: 2,
  },
  ctaCreateText: { color: '#FFFFFF', fontSize: 14, fontWeight: '700' },
  grid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 10,
  },
  statCard: {
    width: '48%',
    backgroundColor: '#FFFFFF',
    borderRadius: 14,
    padding: 12,
    borderWidth: 1,
    borderColor: '#E5E7EB',
    elevation: 2,
  },
  statBadge: {
    alignSelf: 'flex-start',
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 999,
    marginBottom: 8,
  },
  statLabel: { fontSize: 11, fontWeight: '700' },
  statValue: { fontSize: 24, fontWeight: '800' },
  recentCard: {
    backgroundColor: '#FFFFFF',
    borderRadius: 14,
    padding: 14,
    borderWidth: 1,
    borderColor: '#E5E7EB',
    elevation: 2,
  },
  recentHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 10,
  },
  linkText: { color: '#1D4ED8', fontSize: 12, fontWeight: '700' },
  emptyRecent: { fontSize: 13, color: '#6B7280', textAlign: 'center', paddingVertical: 16 },
  recentRow: {
    paddingVertical: 10,
    borderTopWidth: 1,
    borderTopColor: '#F3F4F6',
  },
  recentRowTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 4,
  },
  kodeTiket: { fontSize: 11, fontWeight: '700', color: '#6B7280' },
  recentJudul: { fontSize: 14, fontWeight: '700', color: '#1F2937', marginBottom: 2 },
  recentMeta: { fontSize: 11, color: '#6B7280' },
});
