import React, { useEffect, useState } from 'react';
import {
  Modal,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from 'react-native';
import { ConfigStore, DEFAULT_BASE_URL } from '../core/configStore';

interface Props {
  visible: boolean;
  onClose: () => void;
}

export function BaseUrlModal({ visible, onClose }: Props) {
  const [url, setUrl] = useState(DEFAULT_BASE_URL);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    if (visible) {
      setError(null);
      ConfigStore.getBaseUrl().then(setUrl);
    }
  }, [visible]);

  const handleSave = async () => {
    try {
      await ConfigStore.setBaseUrl(url);
      onClose();
    } catch (err: any) {
      setError(err.message || 'Alamat server tidak valid.');
    }
  };

  const handleReset = async () => {
    const resetVal = await ConfigStore.resetBaseUrl();
    setUrl(resetVal);
    setError(null);
  };

  return (
    <Modal visible={visible} transparent animationType="slide" onRequestClose={onClose}>
      <View style={styles.backdrop}>
        <View style={styles.sheet}>
          <Text style={styles.title}>Alamat Server API</Text>
          <Text style={styles.hint}>
            Emulator Android: http://10.0.2.2:8000{'\n'}
            Perangkat fisik (Wi-Fi sama): http://IP-LAN:8000
          </Text>

          <TextInput
            style={styles.input}
            value={url}
            onChangeText={setUrl}
            autoCapitalize="none"
            autoCorrect={false}
            keyboardType="url"
            placeholder="http://10.0.2.2:8000"
          />

          {error ? <Text style={styles.error}>{error}</Text> : null}

          <View style={styles.actions}>
            <TouchableOpacity style={styles.btnSecondary} onPress={handleReset}>
              <Text style={styles.btnSecondaryText}>Bawaan</Text>
            </TouchableOpacity>
            <TouchableOpacity style={styles.btnSecondary} onPress={onClose}>
              <Text style={styles.btnSecondaryText}>Batal</Text>
            </TouchableOpacity>
            <TouchableOpacity style={styles.btnPrimary} onPress={handleSave}>
              <Text style={styles.btnPrimaryText}>Simpan</Text>
            </TouchableOpacity>
          </View>
        </View>
      </View>
    </Modal>
  );
}

const styles = StyleSheet.create({
  backdrop: {
    flex: 1,
    backgroundColor: 'rgba(11, 31, 68, 0.45)',
    justifyContent: 'flex-end',
  },
  sheet: {
    backgroundColor: '#FFFFFF',
    borderTopLeftRadius: 20,
    borderTopRightRadius: 20,
    padding: 20,
  },
  title: {
    fontSize: 18,
    fontWeight: '700',
    color: '#0B1F44',
    marginBottom: 6,
  },
  hint: {
    fontSize: 12,
    color: '#6B7280',
    marginBottom: 12,
    lineHeight: 18,
  },
  input: {
    borderWidth: 1,
    borderColor: '#D1D5DB',
    borderRadius: 10,
    paddingHorizontal: 12,
    paddingVertical: 10,
    fontSize: 14,
    marginBottom: 8,
  },
  error: {
    color: '#DC2626',
    fontSize: 12,
    marginBottom: 8,
  },
  actions: {
    flexDirection: 'row',
    justifyContent: 'flex-end',
    gap: 8,
    marginTop: 8,
  },
  btnSecondary: {
    paddingHorizontal: 14,
    paddingVertical: 10,
    borderRadius: 8,
    backgroundColor: '#F3F4F6',
  },
  btnSecondaryText: {
    color: '#374151',
    fontWeight: '600',
  },
  btnPrimary: {
    paddingHorizontal: 16,
    paddingVertical: 10,
    borderRadius: 8,
    backgroundColor: '#1D4ED8',
  },
  btnPrimaryText: {
    color: '#FFFFFF',
    fontWeight: '600',
  },
});
