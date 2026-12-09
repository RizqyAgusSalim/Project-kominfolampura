<?php

namespace App\Http\Controllers\Web;

use App\Enums\StatusPermintaan;
use App\Http\Controllers\Controller;
use App\Http\Requests\TransisiRequest;
use App\Models\Permintaan;
use App\Services\StatusTransitionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class TransisiController extends Controller
{
    public function __construct(
        private readonly StatusTransitionService $transitionService,
    ) {}

    public function __invoke(TransisiRequest $request, Permintaan $permintaan): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $keStatus = StatusPermintaan::from($validated['ke_status']);

        $updated = $this->transitionService->transition(
            $permintaan,
            $keStatus,
            $request->user(),
            $validated
        );

        if (! $request->expectsJson()) {
            return redirect()
                ->route('permintaan.show', $updated)
                ->with('success', "Status berhasil diubah menjadi {$updated->status->label()}.");
        }

        return response()->json([
            'success' => true,
            'message' => "Status berhasil diubah menjadi {$updated->status->label()}.",
            'data' => [
                'id' => $updated->id,
                'status' => $updated->status->value,
                'status_label' => $updated->status->label(),
                'status_style' => $updated->status->badgeStyle(),
                'prioritas' => $updated->prioritas?->value,
                'prioritas_label' => $updated->prioritas?->label(),
                'prioritas_color' => $updated->prioritas?->color(),
                'developer' => $updated->developer ? [
                    'id' => $updated->developer->id,
                    'name' => $updated->developer->name,
                ] : null,
                'alasan_penolakan' => $updated->alasan_penolakan,
                'riwayat' => $updated->riwayatStatus->map(fn ($r) => [
                    'id' => $r->id,
                    'dari_status' => $r->dari_status?->value,
                    'dari_label' => $r->dari_status?->label(),
                    'ke_status' => $r->ke_status->value,
                    'ke_label' => $r->ke_status->label(),
                    'ke_style' => $r->ke_status->badgeStyle(),
                    'diubah_oleh' => $r->pengubah?->name ?? '-',
                    'catatan' => $r->catatan,
                    'waktu' => $r->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i').' WIB',
                ])->values(),
            ],
        ]);
    }
}
