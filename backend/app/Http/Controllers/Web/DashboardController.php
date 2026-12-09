<?php

namespace App\Http\Controllers\Web;

use App\Enums\StatusPermintaan;
use App\Http\Controllers\Controller;
use App\Models\Permintaan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $counts = $this->getCounts($user);
        $terbaru = Permintaan::visibleTo($user)
            ->with(['perangkatDaerah', 'developer'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'counts' => $counts,
            'terbaru' => $terbaru,
            'updatedAt' => now()->format('H:i:s').' WIB',
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Statistik dashboard berhasil dimuat.',
            'data' => [
                'counts' => $this->getCounts($request->user()),
                'updated_at' => now()->format('H:i:s').' WIB',
            ],
        ]);
    }

    private function getCounts($user): array
    {
        $grouped = Permintaan::visibleTo($user)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'total' => 0,
        ];

        foreach (StatusPermintaan::cases() as $status) {
            $jumlah = (int) ($grouped[$status->value] ?? 0);
            $counts[$status->value] = $jumlah;
            $counts['total'] += $jumlah;
        }

        return $counts;
    }
}
