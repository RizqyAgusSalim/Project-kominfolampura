<?php

namespace App\Http\Controllers\Api;

use App\Enums\Role;
use App\Enums\StatusPermintaan;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermintaanRequest;
use App\Http\Requests\TransisiRequest;
use App\Http\Resources\PermintaanDetailResource;
use App\Http\Resources\PermintaanResource;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanService;
use App\Services\StatusTransitionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PermintaanController extends Controller
{
    public function __construct(
        private readonly StatusTransitionService $transitionService,
        private readonly PermintaanService $permintaanService,
    ) {}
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

    public function store(StorePermintaanRequest $request): JsonResponse
    {
        Gate::authorize('create', Permintaan::class);

        $permintaan = $this->permintaanService->create(
            $request->user(),
            $request->validated(),
            $request->file('lampiran', [])
        );

        $permintaan->load([
            'pemohon',
            'perangkatDaerah',
            'developer',
            'riwayatStatus.pengubah',
            'lampiran',
        ]);

        return ApiResponse::success(
            new PermintaanDetailResource($permintaan),
            "Permintaan {$permintaan->kode_tiket} berhasil diajukan.",
            201
        );
    }

    public function transisi(TransisiRequest $request, Permintaan $permintaan): JsonResponse
    {
        $validated = $request->validated();
        $keStatus = StatusPermintaan::from($validated['ke_status']);

        $updated = $this->transitionService->transition(
            $permintaan,
            $keStatus,
            $request->user(),
            $validated
        );

        return ApiResponse::success(
            new PermintaanDetailResource($updated),
            "Status berhasil diubah menjadi {$updated->status->label()}."
        );
    }

    public function developers(Request $request): JsonResponse
    {
        if (! $request->user()->isAdmin()) {
            return ApiResponse::error('Anda tidak memiliki akses ke sumber daya ini.', 403);
        }

        $devs = User::query()
            ->where('role', Role::Developer->value)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'username']);

        return ApiResponse::success($devs, 'Daftar developer berhasil dimuat.');
    }
}
