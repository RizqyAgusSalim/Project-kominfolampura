import { StatusBar } from 'expo-status-bar';
import React, { useEffect, useState } from 'react';
import { ActivityIndicator, SafeAreaView, StyleSheet, View } from 'react-native';
import { setUnauthorizedHandler } from './src/core/apiClient';
import { TokenStore } from './src/core/secureStore';
import { PermintaanItem, User } from './src/models/types';
import { AuthRepository } from './src/repositories/authRepository';
import { LoginScreen } from './src/screens/LoginScreen';
import { PermintaanDetailScreen } from './src/screens/PermintaanDetailScreen';
import { PermintaanListScreen } from './src/screens/PermintaanListScreen';

export default function App() {
  const [booting, setBooting] = useState(true);
  const [user, setUser] = useState<User | null>(null);
  const [selectedItem, setSelectedItem] = useState<PermintaanItem | null>(null);
  const [sessionNotice, setSessionNotice] = useState<string | null>(null);

  useEffect(() => {
    setUnauthorizedHandler(() => {
      setUser(null);
      setSelectedItem(null);
      setSessionNotice('Sesi berakhir, silakan masuk lagi.');
    });

    (async () => {
      try {
        const token = await TokenStore.getToken();
        if (token) {
          const me = await AuthRepository.me();
          setUser(me);
        }
      } catch {
        await TokenStore.clearToken();
      } finally {
        setBooting(false);
      }
    })();

    return () => setUnauthorizedHandler(null);
  }, []);

  const handleLogout = async () => {
    await AuthRepository.logout();
    setSelectedItem(null);
    setUser(null);
    setSessionNotice(null);
  };

  if (booting) {
    return (
      <SafeAreaView style={styles.boot}>
        <StatusBar style="light" />
        <ActivityIndicator size="large" color="#FFFFFF" />
      </SafeAreaView>
    );
  }

  if (!user) {
    return (
      <View style={{ flex: 1 }}>
        <StatusBar style="light" />
        <LoginScreen
          sessionNotice={sessionNotice}
          onLoginSuccess={(loggedUser) => {
            setSessionNotice(null);
            setUser(loggedUser);
          }}
        />
      </View>
    );
  }

  if (selectedItem) {
    return (
      <View style={{ flex: 1 }}>
        <StatusBar style="light" />
        <PermintaanDetailScreen
          permintaanId={selectedItem.id}
          onBack={() => setSelectedItem(null)}
        />
      </View>
    );
  }

  return (
    <View style={{ flex: 1 }}>
      <StatusBar style="light" />
      <PermintaanListScreen
        user={user}
        onSelect={(item) => setSelectedItem(item)}
        onLogout={handleLogout}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  boot: {
    flex: 1,
    backgroundColor: '#0B1F44',
    justifyContent: 'center',
    alignItems: 'center',
  },
});
