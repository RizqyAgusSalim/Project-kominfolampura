<?php

namespace App\Http\Requests;

use App\Enums\JenisPermintaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermintaanRequest extends FormRequest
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
        return (new StorePermintaanRequest())->messages();
    }
}
