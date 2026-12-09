<?php

namespace App\Http\Controllers\Web;

use App\Enums\JenisPerangkatDaerah;
use App\Http\Controllers\Controller;
use App\Models\PerangkatDaerah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerangkatDaerahController extends Controller
{
    public function index(): View
    {
        $items = PerangkatDaerah::orderBy('nama')->get();

        return view('perangkat-daerah.index', [
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        return view('perangkat-daerah.form', [
            'instansi' => new PerangkatDaerah(),
            'jenisList' => JenisPerangkatDaerah::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'unique:perangkat_daerah,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::enum(JenisPerangkatDaerah::class)],
        ], [
            'kode.required' => 'Kode instansi wajib diisi.',
            'kode.unique' => 'Kode instansi sudah digunakan.',
            'nama.required' => 'Nama instansi wajib diisi.',
            'jenis.required' => 'Jenis instansi wajib dipilih.',
        ]);

        PerangkatDaerah::create([
            'kode' => strtoupper($validated['kode']),
            'nama' => $validated['nama'],
            'jenis' => $validated['jenis'],
        ]);

        return redirect()
            ->route('perangkat-daerah.index')
            ->with('success', 'Perangkat daerah berhasil ditambahkan.');
    }

    public function edit(PerangkatDaerah $perangkatDaerah): View
    {
        return view('perangkat-daerah.form', [
            'instansi' => $perangkatDaerah,
            'jenisList' => JenisPerangkatDaerah::cases(),
        ]);
    }

    public function update(Request $request, PerangkatDaerah $perangkatDaerah): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('perangkat_daerah', 'kode')->ignore($perangkatDaerah->id)],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::enum(JenisPerangkatDaerah::class)],
        ], [
            'kode.required' => 'Kode instansi wajib diisi.',
            'kode.unique' => 'Kode instansi sudah digunakan.',
            'nama.required' => 'Nama instansi wajib diisi.',
            'jenis.required' => 'Jenis instansi wajib dipilih.',
        ]);

        $perangkatDaerah->update([
            'kode' => strtoupper($validated['kode']),
            'nama' => $validated['nama'],
            'jenis' => $validated['jenis'],
        ]);

        return redirect()
            ->route('perangkat-daerah.index')
            ->with('success', 'Perangkat daerah berhasil diperbarui.');
    }

    public function destroy(PerangkatDaerah $perangkatDaerah): RedirectResponse
    {
        if ($perangkatDaerah->users()->exists() || $perangkatDaerah->permintaan()->exists()) {
            return back()->with('error', 'Perangkat daerah tidak dapat dihapus karena masih memiliki pengguna atau permintaan terkait.');
        }

        $perangkatDaerah->delete();

        return redirect()
            ->route('perangkat-daerah.index')
            ->with('success', 'Perangkat daerah berhasil dihapus.');
    }
}
