import { apiRequest } from '../core/apiClient';
import { TokenStore } from '../core/secureStore';
import { User } from '../models/types';

export const AuthRepository = {
  async login(username: string, password: string): Promise<User> {
    const res = await apiRequest<{ token: string; token_type: string; user: User }>(
      '/api/login',
      {
        method: 'POST',
        body: { username: username.trim(), password },
        auth: false,
      }
    );
    await TokenStore.setToken(res.data.token);
    return res.data.user;
  },

  async me(): Promise<User> {
    const res = await apiRequest<User>('/api/me', { auth: true });
    return res.data;
  },

  async logout(): Promise<void> {
    try {
      await apiRequest('/api/logout', { method: 'POST', auth: true });
    } finally {
      await TokenStore.clearToken();
    }
  },
};
