import { Ionicons } from '@expo/vector-icons';
import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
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
import {
  PRIORITAS_COLOR,
  PermintaanItem,
  StatusPermintaan,
  User,
} from '../models/types';
import { PermintaanRepository } from '../repositories/permintaanRepository';
import { StatusChip } from '../widgets/StatusChip';

interface Props {
  user: User;
  onSelect: (item: PermintaanItem) => void;
  onCreateNew?: () => void;
}

const FILTER_OPTIONS: Array<{ value: StatusPermintaan | ''; label: string }> = [
  { value: '', label: 'Semua' },
  { value: 'diajukan', label: 'Diajukan' },
  { value: 'diverifikasi', label: 'Diverifikasi' },
  { value: 'disetujui', label: 'Disetujui' },
  { value: 'dikerjakan', label: 'Dikerjakan' },
  { value: 'selesai', label: 'Selesai' },
  { value: 'ditolak', label: 'Ditolak' },
];

export function PermintaanListScreen({ user, onSelect, onCreateNew }: Props) {
  const [items, setItems] = useState<PermintaanItem[]>([]);
  const [statusFilter, setStatusFilter] = useState<StatusPermintaan | ''>('');
  const [page, setPage] = useState(1);
  const [lastPage, setLastPage] = useState(1);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [loadingMore, setLoadingMore] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const loadData = useCallback(
    async (targetPage: number, mode: 'initial' | 'refresh' | 'more') => {
      if (mode === 'initial') setLoading(true);
      if (mode === 'refresh') setRefreshing(true);
      if (mode === 'more') setLoadingMore(true);
      if (mode !== 'more') setError(null);

      try {
        const res = await PermintaanRepository.list({
          page: targetPage,
          perPage: 15,
          status: statusFilter,
        });
        setPage(res.meta.current_page);
        setLastPage(res.meta.last_page);
        setItems((prev) =>
          targetPage === 1 ? res.items : [...prev, ...res.items]
        );
      } catch (err: any) {
        if (mode !== 'more') {
          setError(
            err.message ||
              'Tidak dapat terhubung ke server. Periksa koneksi atau alamat server.'
          );
        }
      } finally {
        setLoading(false);
        setRefreshing(false);
        setLoadingMore(false);
      }
    },
    [statusFilter]
  );

  useEffect(() => {
    loadData(1, 'initial');
  }, [loadData]);

  const handleLoadMore = () => {
    if (!loading && !refreshing && !loadingMore && page < lastPage) {
      loadData(page + 1, 'more');
    }
  };

  return (
    <SafeAreaView style={styles.safe}>
      <View style={styles.header}>
        <Text style={styles.headerTitle}>
          {user.role === 'developer' ? 'Tugas Saya' : 'Daftar Permintaan'}
        </Text>
        <Text style={styles.headerSub}>
          {user.name} ({user.role})
        </Text>
      </View>

      <View style={styles.filterBar}>
        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.filterContent}
        >
          {FILTER_OPTIONS.map((opt) => {
            const active = statusFilter === opt.value;
            return (
              <TouchableOpacity
                key={opt.label}
                style={[styles.filterChip, active && styles.filterChipActive]}
                onPress={() => setStatusFilter(opt.value)}
              >
                <Text
                  style={[
                    styles.filterText,
                    active && styles.filterTextActive,
                  ]}
                >
                  {opt.label}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>
      </View>

      {loading ? (
        <View style={styles.centerState}>
          <ActivityIndicator size="large" color="#1D4ED8" />
          <Text style={styles.stateText}>Memuat data permintaan...</Text>
        </View>
      ) : error ? (
        <View style={styles.centerState}>
          <Ionicons name="cloud-offline-outline" size={44} color="#6B7280" />
          <Text style={styles.errorTitle}>Gagal Memuat Data</Text>
          <Text style={styles.stateText}>{error}</Text>
          <TouchableOpacity
            style={styles.retryBtn}
            onPress={() => loadData(1, 'initial')}
          >
            <Text style={styles.retryText}>Coba Lagi</Text>
          </TouchableOpacity>
        </View>
      ) : items.length === 0 ? (
        <View style={styles.centerState}>
          <Ionicons name="file-tray-outline" size={44} color="#6B7280" />
          <Text style={styles.stateText}>Belum ada permintaan.</Text>
          <TouchableOpacity
            style={styles.retryBtn}
            onPress={() => loadData(1, 'initial')}
          >
            <Text style={styles.retryText}>Muat Ulang</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={styles.listContent}
          refreshControl={
            <RefreshControl
              refreshing={refreshing}
              onRefresh={() => loadData(1, 'refresh')}
              colors={['#1D4ED8']}
            />
          }
          onEndReached={handleLoadMore}
          onEndReachedThreshold={0.3}
          ListFooterComponent={
            loadingMore ? (
              <View style={styles.footerLoader}>
                <ActivityIndicator size="small" color="#1D4ED8" />
              </View>
            ) : null
          }
          renderItem={({ item }) => (
            <TouchableOpacity
              style={styles.card}
              onPress={() => onSelect(item)}
              activeOpacity={0.8}
            >
              <View style={styles.cardRowTop}>
                <Text style={styles.kodeTiket}>{item.kode_tiket}</Text>
                <StatusChip status={item.status} />
              </View>
              <Text style={styles.judul} numberOfLines={2}>
                {item.judul}
              </Text>
              <Text style={styles.metaText} numberOfLines={1}>
                {item.perangkat_daerah?.nama ?? '-'} · {item.jenis} · Target{' '}
                {item.target_selesai ?? '-'}
              </Text>
              <View style={styles.cardRowBottom}>
                {item.prioritas ? (
                  <View
                    style={[
                      styles.prioPill,
                      {
                        backgroundColor:
                          PRIORITAS_COLOR[item.prioritas] ?? '#6B7280',
                      },
                    ]}
                  >
                    <Text style={styles.prioText}>{item.prioritas}</Text>
                  </View>
                ) : (
                  <View />
                )}
                {item.developer ? (
                  <Text style={styles.devText}>Dev: {item.developer.name}</Text>
                ) : null}
              </View>
            </TouchableOpacity>
          )}
        />
      )}

      {user.role === 'operator' && onCreateNew ? (
        <TouchableOpacity style={styles.fab} onPress={onCreateNew} activeOpacity={0.85}>
          <Ionicons name="add" size={22} color="#FFFFFF" />
          <Text style={styles.fabText}>Ajukan</Text>
        </TouchableOpacity>
      ) : null}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: '#F4F6FA' },
  header: {
    backgroundColor: '#0B1F44',
    paddingHorizontal: 16,
    paddingTop: Platform.OS === 'android' ? (StatusBar.currentHeight ?? 24) + 14 : 14,
    paddingBottom: 16,
  },
  headerTitle: { color: '#FFFFFF', fontSize: 18, fontWeight: '700' },
  headerSub: { color: '#CBD5E1', fontSize: 12, marginTop: 2 },
  filterBar: {
    backgroundColor: '#FFFFFF',
    borderBottomWidth: 1,
    borderBottomColor: '#E5E7EB',
  },
  filterContent: { paddingHorizontal: 12, paddingVertical: 10, gap: 8 },
  filterChip: {
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: 999,
    backgroundColor: '#F3F4F6',
  },
  filterChipActive: { backgroundColor: '#1D4ED8' },
  filterText: { fontSize: 12, fontWeight: '600', color: '#374151' },
  filterTextActive: { color: '#FFFFFF' },
  centerState: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    padding: 24,
  },
  errorTitle: {
    fontSize: 16,
    fontWeight: '700',
    color: '#1F2937',
    marginTop: 10,
    marginBottom: 4,
  },
  stateText: {
    fontSize: 13,
    color: '#6B7280',
    textAlign: 'center',
    marginTop: 8,
  },
  retryBtn: {
    marginTop: 16,
    backgroundColor: '#1D4ED8',
    paddingHorizontal: 18,
    paddingVertical: 10,
    borderRadius: 8,
  },
  retryText: { color: '#FFFFFF', fontWeight: '600', fontSize: 13 },
  listContent: { padding: 12, gap: 10 },
  card: {
    backgroundColor: '#FFFFFF',
    borderRadius: 12,
    padding: 14,
    borderWidth: 1,
    borderColor: '#E5E7EB',
    elevation: 1,
  },
  cardRowTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 6,
  },
  kodeTiket: { fontSize: 12, fontWeight: '700', color: '#6B7280' },
  judul: {
    fontSize: 15,
    fontWeight: '700',
    color: '#1F2937',
    marginBottom: 4,
  },
  metaText: { fontSize: 12, color: '#6B7280', marginBottom: 8 },
  cardRowBottom: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  prioPill: {
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 999,
  },
  prioText: {
    color: '#FFFFFF',
    fontSize: 11,
    fontWeight: '600',
    textTransform: 'capitalize',
  },
  devText: { fontSize: 12, color: '#1D4ED8', fontWeight: '600' },
  footerLoader: { paddingVertical: 14 },
  fab: {
    position: 'absolute',
    right: 16,
    bottom: 16,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    backgroundColor: '#1D4ED8',
    paddingHorizontal: 18,
    paddingVertical: 13,
    borderRadius: 999,
    elevation: 6,
  },
  fabText: { color: '#FFFFFF', fontSize: 14, fontWeight: '700' },
});
