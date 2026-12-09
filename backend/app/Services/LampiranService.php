<?php

namespace App\Services;

use App\Models\Lampiran;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LampiranService
{
    private const ALLOWED_MIMES = [
        'application/pdf',
        'image/jpeg',
        'image/png',
    ];

    public function storeMany(Permintaan $permintaan, User $user, array $files): void
    {
        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $this->storeOne($permintaan, $user, $file);
            }
        }
    }

    public function storeOne(Permintaan $permintaan, User $user, UploadedFile $file): Lampiran
    {
        $realMime = $file->getMimeType() ?? '';
        if (! in_array($realMime, self::ALLOWED_MIMES, true)) {
            throw ValidationException::withMessages([
                'lampiran' => ['Berkas harus berformat PDF, JPG, atau PNG dan maksimal 2 MB.'],
            ]);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $randomName = Str::uuid()->toString().'.'.$ext;
        $storedPath = $file->storeAs('lampiran/'.$permintaan->id, $randomName, 'local');

        return Lampiran::create([
            'permintaan_id' => $permintaan->id,
            'diunggah_oleh' => $user->id,
            'nama_asli' => $file->getClientOriginalName(),
            'path' => $storedPath,
            'mime' => $realMime,
            'ukuran' => (int) $file->getSize(),
        ]);
    }

    public function download(Lampiran $lampiran): StreamedResponse
    {
        if (! Storage::disk('local')->exists($lampiran->path)) {
            abort(404, 'Berkas lampiran tidak ditemukan.');
        }

        return Storage::disk('local')->download($lampiran->path, $lampiran->nama_asli);
    }
}
