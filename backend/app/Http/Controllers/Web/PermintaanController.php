<?php

namespace App\Http\Controllers\Web;

use App\Enums\JenisPermintaan;
use App\Enums\Prioritas;
use App\Enums\Role;
use App\Enums\StatusPermintaan;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermintaanRequest;
use App\Http\Requests\UpdatePermintaanRequest;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function __construct(
        private readonly PermintaanService $permintaanService,
    ) {}

    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $validStatus = $statusFilter ? StatusPermintaan::tryFrom((string) $statusFilter) : null;

        $query = Permintaan::visibleTo($request->user())
            ->with(['perangkatDaerah', 'developer'])
            ->latest();

        if ($validStatus) {
            $query->where('status', $validStatus->value);
        }

        return view('permintaan.index', [
            'items' => $query->get(),
            'statusFilter' => $validStatus?->value,
            'statuses' => StatusPermintaan::cases(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Permintaan::class);

        return view('permintaan.create', [
            'jenisList' => JenisPermintaan::cases(),
        ]);
    }

    public function store(StorePermintaanRequest $request): RedirectResponse
    {
        Gate::authorize('create', Permintaan::class);

        $permintaan = $this->permintaanService->create(
            $request->user(),
            $request->validated(),
            $request->file('lampiran', [])
        );

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('success', "Permintaan {$permintaan->kode_tiket} berhasil diajukan.");
    }

    public function show(Permintaan $permintaan): View
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load([
            'pemohon',
            'perangkatDaerah',
            'developer',
            'riwayatStatus.pengubah',
            'lampiran',
        ]);

        $developers = User::query()
            ->where('role', Role::Developer->value)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'username']);

        return view('permintaan.show', [
            'permintaan' => $permintaan,
            'developers' => $developers,
            'prioritasList' => Prioritas::cases(),
        ]);
    }

    public function cetak(Permintaan $permintaan): View
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load([
            'pemohon',
            'perangkatDaerah',
            'developer',
            'riwayatStatus.pengubah',
            'lampiran',
        ]);

        return view('permintaan.cetak', [
            'permintaan' => $permintaan,
        ]);
    }

    public function edit(Permintaan $permintaan): View
    {
        Gate::authorize('update', $permintaan);

        $permintaan->load('lampiran');

        return view('permintaan.edit', [
            'permintaan' => $permintaan,
            'jenisList' => JenisPermintaan::cases(),
        ]);
    }

    public function update(UpdatePermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        Gate::authorize('update', $permintaan);

        $newFiles = $request->file('lampiran', []);
        if (($permintaan->lampiran()->count() + count($newFiles)) > 5) {
            return back()
                ->withInput()
                ->withErrors(['lampiran' => 'Total berkas lampiran maksimal 5 berkas per permintaan.']);
        }

        $this->permintaanService->update(
            $permintaan,
            $request->user(),
            $request->validated(),
            $newFiles
        );

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('success', 'Permintaan berhasil diperbarui.');
    }

    public function destroy(Permintaan $permintaan): RedirectResponse
    {
        Gate::authorize('delete', $permintaan);

        $kode = $permintaan->kode_tiket;
        $permintaan->delete();

        return redirect()
            ->route('permintaan.index')
            ->with('success', "Permintaan {$kode} berhasil dihapus.");
    }
}
