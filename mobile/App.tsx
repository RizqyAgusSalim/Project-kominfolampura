import { StatusBar } from 'expo-status-bar';
import React, { useEffect, useState } from 'react';
import { ActivityIndicator, SafeAreaView, StyleSheet, View } from 'react-native';
import { setUnauthorizedHandler } from './src/core/apiClient';
import { TokenStore } from './src/core/secureStore';
import { PermintaanItem, User } from './src/models/types';
import { AuthRepository } from './src/repositories/authRepository';
import { AjukanPermintaanScreen } from './src/screens/AjukanPermintaanScreen';
import { DashboardScreen } from './src/screens/DashboardScreen';
import { LoginScreen } from './src/screens/LoginScreen';
import { PermintaanDetailScreen } from './src/screens/PermintaanDetailScreen';
import { PermintaanListScreen } from './src/screens/PermintaanListScreen';
import { ProfileScreen } from './src/screens/ProfileScreen';
import { BottomTabBar, TabKey } from './src/widgets/BottomTabBar';

export default function App() {
  const [booting, setBooting] = useState(true);
  const [user, setUser] = useState<User | null>(null);
  const [activeTab, setActiveTab] = useState<TabKey>('dashboard');
  const [selectedItem, setSelectedItem] = useState<PermintaanItem | null>(null);
  const [showCreate, setShowCreate] = useState(false);
  const [sessionNotice, setSessionNotice] = useState<string | null>(null);

  useEffect(() => {
    setUnauthorizedHandler(() => {
      setUser(null);
      setSelectedItem(null);
      setShowCreate(false);
      setActiveTab('dashboard');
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
    setShowCreate(false);
    setActiveTab('dashboard');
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
            setActiveTab('dashboard');
            setUser(loggedUser);
          }}
        />
      </View>
    );
  }

  if (showCreate) {
    return (
      <View style={{ flex: 1 }}>
        <StatusBar style="light" />
        <AjukanPermintaanScreen
          onBack={() => setShowCreate(false)}
          onCreated={(detail) => {
            setShowCreate(false);
            setSelectedItem(detail);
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
          user={user}
          onBack={() => setSelectedItem(null)}
        />
      </View>
    );
  }

  const permintaanLabel = user.role === 'developer' ? 'Tugas Saya' : 'Permintaan';

  return (
    <View style={{ flex: 1, backgroundColor: '#F4F7FB' }}>
      <StatusBar style="light" />
      <View style={{ flex: 1 }}>
        {activeTab === 'dashboard' ? (
          <DashboardScreen
            user={user}
            onSelect={(item) => setSelectedItem(item)}
            onGoToList={() => setActiveTab('permintaan')}
            onCreateNew={() => setShowCreate(true)}
          />
        ) : activeTab === 'permintaan' ? (
          <PermintaanListScreen
            user={user}
            onSelect={(item) => setSelectedItem(item)}
            onCreateNew={() => setShowCreate(true)}
          />
        ) : (
          <ProfileScreen user={user} onLogout={handleLogout} />
        )}
      </View>

      <BottomTabBar
        activeTab={activeTab}
        permintaanLabel={permintaanLabel}
        onChange={(tab) => setActiveTab(tab)}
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
