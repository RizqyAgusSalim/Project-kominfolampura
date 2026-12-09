<?php

namespace App\Http\Requests;

use App\Enums\JenisPermintaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'min:5', 'max:150'],
            'jenis' => ['required', Rule::enum(JenisPermintaan::class)],
            'deskripsi' => ['required', 'string', 'min:20'],
            'target_selesai' => ['required', 'date', 'after_or_equal:today'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul permintaan wajib diisi.',
            'judul.min' => 'Judul minimal 5 karakter.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'jenis.required' => 'Jenis permintaan wajib dipilih.',
            'jenis.enum' => 'Jenis permintaan tidak valid.',
            'deskripsi.required' => 'Deskripsi permintaan wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 20 karakter.',
            'target_selesai.required' => 'Target selesai wajib diisi.',
            'target_selesai.date' => 'Format tanggal target selesai tidak valid.',
            'target_selesai.after_or_equal' => 'Target selesai minimal hari ini.',
            'lampiran.max' => 'Maksimal 5 berkas lampiran.',
            'lampiran.*.file' => 'Lampiran harus berupa berkas yang valid.',
            'lampiran.*.mimes' => 'Berkas harus berformat PDF, JPG, atau PNG dan maksimal 2 MB.',
            'lampiran.*.max' => 'Berkas harus berformat PDF, JPG, atau PNG dan maksimal 2 MB.',
        ];
    }
}
