<?php

namespace App\Http\Requests;

use App\Enums\Prioritas;
use App\Enums\StatusPermintaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ke_status' => ['required', Rule::enum(StatusPermintaan::class)],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'alasan' => ['nullable', 'string', 'max:2000'],
            'developer_id' => ['nullable', 'integer'],
            'prioritas' => ['nullable', Rule::enum(Prioritas::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'ke_status.required' => 'Status tujuan wajib diisi.',
            'ke_status.enum' => 'Status tujuan tidak valid.',
            'prioritas.enum' => 'Prioritas tidak valid.',
        ];
    }
}
