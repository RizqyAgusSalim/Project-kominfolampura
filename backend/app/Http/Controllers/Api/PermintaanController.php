<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatusPermintaan;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\PermintaanDetailResource;
use App\Http\Resources\PermintaanResource;
use App\Models\Permintaan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PermintaanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(StatusPermintaan::class)],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ], [
            'status.enum' => 'Filter status tidak valid.',
            'page.integer' => 'Nomor halaman harus berupa angka.',
            'page.min' => 'Nomor halaman minimal 1.',
            'per_page.integer' => 'Jumlah per halaman harus berupa angka.',
            'per_page.min' => 'Jumlah per halaman minimal 1.',
            'per_page.max' => 'Jumlah per halaman maksimal 100.',
        ]);

        $query = Permintaan::visibleTo($request->user())
            ->with(['perangkatDaerah', 'developer'])
            ->latest();

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $perPage = (int) ($validated['per_page'] ?? 15);
        $paginator = $query->paginate($perPage);

        return ApiResponse::paginated(
            $paginator,
            PermintaanResource::collection($paginator->items()),
            'Daftar permintaan berhasil dimuat.'
        );
    }

    public function show(Request $request, Permintaan $permintaan): JsonResponse
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load([
            'pemohon',
            'perangkatDaerah',
            'developer',
            'riwayatStatus.pengubah',
            'lampiran',
        ]);

        return ApiResponse::success(
            new PermintaanDetailResource($permintaan),
            'Detail permintaan berhasil dimuat.'
        );
    }
}
