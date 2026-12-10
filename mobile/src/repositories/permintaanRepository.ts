import { apiRequest } from '../core/apiClient';
import {
  PaginationMeta,
  PermintaanDetail,
  PermintaanItem,
  StatusPermintaan,
} from '../models/types';

export interface DeveloperOption {
  id: number;
  name: string;
  username: string;
}

export const PermintaanRepository = {
  async list(params: {
    page?: number;
    perPage?: number;
    status?: StatusPermintaan | '';
  }): Promise<{ items: PermintaanItem[]; meta: PaginationMeta }> {
    const qs = new URLSearchParams();
    qs.set('page', String(params.page ?? 1));
    qs.set('per_page', String(params.perPage ?? 15));
    if (params.status) {
      qs.set('status', params.status);
    }

    const res = await apiRequest<PermintaanItem[]>(
      `/api/permintaan?${qs.toString()}`,
      { auth: true }
    );
    return {
      items: res.data,
      meta: res.meta,
    };
  },

  async detail(id: number): Promise<PermintaanDetail> {
    const res = await apiRequest<PermintaanDetail>(`/api/permintaan/${id}`, {
      auth: true,
    });
    return res.data;
  },

  async create(payload: {
    judul: string;
    jenis: string;
    deskripsi: string;
    target_selesai: string;
  }): Promise<{ detail: PermintaanDetail; message: string }> {
    const res = await apiRequest<PermintaanDetail>('/api/permintaan', {
      method: 'POST',
      body: payload,
      auth: true,
    });
    return { detail: res.data, message: res.message };
  },

  async developers(): Promise<DeveloperOption[]> {
    const res = await apiRequest<DeveloperOption[]>('/api/developers', {
      auth: true,
    });
    return res.data;
  },

  async transition(
    id: number,
    payload: {
      ke_status: StatusPermintaan;
      catatan?: string;
      alasan?: string;
      developer_id?: number;
      prioritas?: string;
    }
  ): Promise<{ detail: PermintaanDetail; message: string }> {
    const res = await apiRequest<PermintaanDetail>(
      `/api/permintaan/${id}/transisi`,
      {
        method: 'POST',
        body: payload,
        auth: true,
      }
    );
    return { detail: res.data, message: res.message };
  },
};
