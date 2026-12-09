<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lampiran;
use App\Services\LampiranService;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LampiranController extends Controller
{
    public function __construct(
        private readonly LampiranService $lampiranService,
    ) {}

    public function download(Lampiran $lampiran): StreamedResponse
    {
        Gate::authorize('view', $lampiran->permintaan);

        return $this->lampiranService->download($lampiran);
    }
}
