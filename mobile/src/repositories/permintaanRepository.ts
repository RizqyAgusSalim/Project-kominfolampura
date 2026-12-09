import { apiRequest } from '../core/apiClient';
import {
  PaginationMeta,
  PermintaanDetail,
  PermintaanItem,
  StatusPermintaan,
} from '../models/types';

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
};
