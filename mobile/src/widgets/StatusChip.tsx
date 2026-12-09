import React from 'react';
import { StyleSheet, Text, View } from 'react-native';
import { STATUS_META, StatusPermintaan } from '../models/types';

export function StatusChip({ status }: { status: StatusPermintaan }) {
  const meta = STATUS_META[status] ?? {
    label: status,
    bg: '#E5E7EB',
    text: '#374151',
  };

  return (
    <View style={[styles.chip, { backgroundColor: meta.bg }]}>
      <Text style={[styles.text, { color: meta.text }]}>{meta.label}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  chip: {
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 999,
    alignSelf: 'flex-start',
  },
  text: {
    fontSize: 12,
    fontWeight: '600',
  },
});
