import { Ionicons } from '@expo/vector-icons';
import React from 'react';
import { StyleSheet, Text, TouchableOpacity, View } from 'react-native';

export type TabKey = 'dashboard' | 'permintaan' | 'profil';

interface Props {
  activeTab: TabKey;
  permintaanLabel: string;
  onChange: (tab: TabKey) => void;
}

export function BottomTabBar({ activeTab, permintaanLabel, onChange }: Props) {
  const tabs: Array<{
    key: TabKey;
    label: string;
    icon: keyof typeof Ionicons.glyphMap;
    iconActive: keyof typeof Ionicons.glyphMap;
  }> = [
    {
      key: 'dashboard',
      label: 'Dashboard',
      icon: 'speedometer-outline',
      iconActive: 'speedometer',
    },
    {
      key: 'permintaan',
      label: permintaanLabel,
      icon: 'document-text-outline',
      iconActive: 'document-text',
    },
    {
      key: 'profil',
      label: 'Akun',
      icon: 'person-outline',
      iconActive: 'person',
    },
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
            <Ionicons
              name={active ? tab.iconActive : tab.icon}
              size={22}
              color={active ? '#1D4ED8' : '#6B7280'}
            />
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
    paddingVertical: 8,
    paddingHorizontal: 10,
    elevation: 10,
  },
  tabItem: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    minHeight: 52,
    borderRadius: 12,
    gap: 3,
  },
  tabItemActive: {
    backgroundColor: '#EFF6FF',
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
