import { Ionicons } from '@expo/vector-icons';
import React, { useState } from 'react';
import {
  Platform,
  SafeAreaView,
  ScrollView,
  StatusBar,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import { User } from '../models/types';
import { BaseUrlModal } from '../widgets/BaseUrlModal';

interface Props {
  user: User;
  onLogout: () => void;
}

export function ProfileScreen({ user, onLogout }: Props) {
  const [showServerModal, setShowServerModal] = useState(false);

  const roleLabel =
    user.role === 'admin'
      ? 'Admin Diskominfo'
      : user.role === 'developer'
      ? 'Developer'
      : 'Operator Perangkat Daerah';

  return (
    <SafeAreaView style={styles.safe}>
      <View style={styles.header}>
        <Text style={styles.headerTitle}>Akun &amp; Pengaturan</Text>
      </View>

      <ScrollView contentContainerStyle={styles.content}>
        <View style={styles.card}>
          <View style={styles.avatar}>
            <Text style={styles.avatarText}>
              {user.name.slice(0, 1).toUpperCase()}
            </Text>
          </View>
          <Text style={styles.name}>{user.name}</Text>
          <Text style={styles.username}>@{user.username}</Text>
          <View style={styles.rolePill}>
            <Text style={styles.roleText}>{roleLabel}</Text>
          </View>

          <View style={styles.infoRow}>
            <Text style={styles.infoLabel}>Perangkat Daerah</Text>
            <Text style={styles.infoValue}>
              {user.perangkat_daerah?.nama ?? 'Diskominfo / Lintas Instansi'}
            </Text>
          </View>
        </View>

        <View style={styles.card}>
          <Text style={styles.sectionTitle}>Koneksi Server</Text>
          <TouchableOpacity
            style={styles.actionBtn}
            onPress={() => setShowServerModal(true)}
          >
            <Ionicons name="settings-outline" size={18} color="#1F2937" />
            <Text style={styles.actionBtnText}>Ubah Alamat Server API</Text>
          </TouchableOpacity>
        </View>

        <TouchableOpacity style={styles.logoutBtn} onPress={onLogout}>
          <Ionicons name="log-out-outline" size={18} color="#FFFFFF" />
          <Text style={styles.logoutBtnText}>Keluar dari Akun</Text>
        </TouchableOpacity>
      </ScrollView>

      <BaseUrlModal
        visible={showServerModal}
        onClose={() => setShowServerModal(false)}
      />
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
  content: { padding: 16, gap: 14 },
  card: {
    backgroundColor: '#FFFFFF',
    borderRadius: 16,
    padding: 18,
    borderWidth: 1,
    borderColor: '#E5E7EB',
    elevation: 2,
  },
  avatar: {
    width: 60,
    height: 60,
    borderRadius: 999,
    backgroundColor: '#1D4ED8',
    justifyContent: 'center',
    alignItems: 'center',
    alignSelf: 'center',
    marginBottom: 10,
  },
  avatarText: { color: '#FFFFFF', fontSize: 24, fontWeight: '800' },
  name: { fontSize: 18, fontWeight: '700', color: '#0B1F44', textAlign: 'center' },
  username: { fontSize: 13, color: '#6B7280', textAlign: 'center', marginTop: 2 },
  rolePill: {
    alignSelf: 'center',
    backgroundColor: '#E0EAFF',
    paddingHorizontal: 12,
    paddingVertical: 4,
    borderRadius: 999,
    marginTop: 8,
    marginBottom: 14,
  },
  roleText: { color: '#1D4ED8', fontSize: 12, fontWeight: '700' },
  infoRow: {
    borderTopWidth: 1,
    borderTopColor: '#F3F4F6',
    paddingTop: 12,
    flexDirection: 'row',
    justifyContent: 'space-between',
    gap: 12,
  },
  infoLabel: { fontSize: 12, color: '#6B7280', fontWeight: '600' },
  infoValue: { fontSize: 12, color: '#1F2937', fontWeight: '600', flexShrink: 1, textAlign: 'right' },
  sectionTitle: { fontSize: 14, fontWeight: '700', color: '#0B1F44', marginBottom: 10 },
  actionBtn: {
    flexDirection: 'row',
    justifyContent: 'center',
    gap: 8,
    backgroundColor: '#F3F4F6',
    borderRadius: 10,
    paddingVertical: 13,
    alignItems: 'center',
  },
  actionBtnText: { color: '#1F2937', fontWeight: '600', fontSize: 14 },
  logoutBtn: {
    flexDirection: 'row',
    justifyContent: 'center',
    gap: 8,
    backgroundColor: '#DC2626',
    borderRadius: 12,
    paddingVertical: 14,
    alignItems: 'center',
    elevation: 2,
  },
  logoutBtnText: { color: '#FFFFFF', fontWeight: '700', fontSize: 15 },
});
