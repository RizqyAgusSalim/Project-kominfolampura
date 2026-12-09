import AsyncStorage from '@react-native-async-storage/async-storage';

const BASE_URL_KEY = 'sipad_base_url';
export const DEFAULT_BASE_URL = 'http://10.0.2.2:8000';

export const ConfigStore = {
  async getBaseUrl(): Promise<string> {
    const saved = await AsyncStorage.getItem(BASE_URL_KEY);
    return saved || DEFAULT_BASE_URL;
  },

  async setBaseUrl(rawUrl: string): Promise<string> {
    const normalized = rawUrl.trim().replace(/\/+$/, '');
    if (!/^https?:\/\/.+/i.test(normalized)) {
      throw new Error('Alamat server harus diawali http:// atau https://');
    }
    await AsyncStorage.setItem(BASE_URL_KEY, normalized);
    return normalized;
  },

  async resetBaseUrl(): Promise<string> {
    await AsyncStorage.setItem(BASE_URL_KEY, DEFAULT_BASE_URL);
    return DEFAULT_BASE_URL;
  },
};
