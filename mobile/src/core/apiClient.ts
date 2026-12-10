import { ConfigStore } from './configStore';
import { TokenStore } from './secureStore';

export class ApiError extends Error {
  constructor(
    message: string,
    public readonly status: number,
    public readonly errors?: Record<string, string[]>
  ) {
    super(message);
  }
}

type UnauthorizedHandler = () => void;
let onUnauthorized: UnauthorizedHandler | null = null;

export function setUnauthorizedHandler(handler: UnauthorizedHandler | null): void {
  onUnauthorized = handler;
}

export async function apiRequest<T>(
  path: string,
  options: {
    method?: 'GET' | 'POST';
    body?: Record<string, unknown>;
    auth?: boolean;
  } = {}
): Promise<{ success: boolean; message: string; data: T; meta?: any }> {
  const { method = 'GET', body, auth = true } = options;
  const baseUrl = await ConfigStore.getBaseUrl();

  const headers: Record<string, string> = {
    Accept: 'application/json',
    'ngrok-skip-browser-warning': 'true',
  };

  if (body) {
    headers['Content-Type'] = 'application/json';
  }

  if (auth) {
    const token = await TokenStore.getToken();
    if (token) {
      headers['Authorization'] = `Bearer ${token}`;
    }
  }

  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), 45000);

  try {
    const res = await fetch(`${baseUrl}${path}`, {
      method,
      headers,
      body: body ? JSON.stringify(body) : undefined,
      signal: controller.signal,
    });

    const json = await res.json().catch(() => null);

    if (res.status === 401 && auth) {
      await TokenStore.clearToken();
      onUnauthorized?.();
    }

    if (!res.ok) {
      const msg =
        json?.message ||
        (res.status >= 500
          ? 'Terjadi kesalahan pada server. Silakan coba lagi.'
          : 'Permintaan gagal diproses.');
      throw new ApiError(msg, res.status, json?.errors);
    }

    return json;
  } catch (err: any) {
    if (err instanceof ApiError) {
      throw err;
    }
    throw new ApiError(
      'Tidak dapat terhubung ke server. Periksa koneksi atau alamat server.',
      0
    );
  } finally {
    clearTimeout(timer);
  }
}
