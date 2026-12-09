import React from 'react';
import { StyleSheet, Text, TouchableOpacity, View } from 'react-native';

export type TabKey = 'dashboard' | 'permintaan' | 'profil';

interface Props {
  activeTab: TabKey;
  permintaanLabel: string;
  onChange: (tab: TabKey) => void;
}

export function BottomTabBar({ activeTab, permintaanLabel, onChange }: Props) {
  const tabs: Array<{ key: TabKey; label: string; icon: string }> = [
    { key: 'dashboard', label: 'Dashboard', icon: '📊' },
    { key: 'permintaan', label: permintaanLabel, icon: '📋' },
    { key: 'profil', label: 'Akun', icon: '👤' },
  ];

  return (
    <View style={styles.bar}>
      {tabs.map((tab) => {
        const active = activeTab === tab.key;
        return (
          <TouchableOpacity
            key={tab.key}
            style={[styles.tabItem, active && styles.tabItemActive]}
            onPress={() => onChange(tab.key)}
            activeOpacity={0.8}
          >
            <Text style={styles.tabIcon}>{tab.icon}</Text>
            <Text style={[styles.tabLabel, active && styles.tabLabelActive]}>
              {tab.label}
            </Text>
          </TouchableOpacity>
        );
      })}
    </View>
  );
}

const styles = StyleSheet.create({
  bar: {
    flexDirection: 'row',
    backgroundColor: '#FFFFFF',
    borderTopWidth: 1,
    borderTopColor: '#E5E7EB',
    paddingVertical: 6,
    paddingHorizontal: 10,
    elevation: 10,
  },
  tabItem: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    minHeight: 50,
    borderRadius: 12,
    gap: 2,
  },
  tabItemActive: {
    backgroundColor: '#EFF6FF',
  },
  tabIcon: {
    fontSize: 18,
  },
  tabLabel: {
    fontSize: 11,
    fontWeight: '600',
    color: '#6B7280',
  },
  tabLabelActive: {
    color: '#1D4ED8',
    fontWeight: '700',
  },
});
