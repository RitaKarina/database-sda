<?php

namespace App\Http\Requests;

use App\Models\PermintaanData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermintaanDataStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(PermintaanData::STATUSES)],
            'data_diberikan' => ['required_if:status,selesai', 'nullable', 'string', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'data_diberikan.required_if' => 'Data yang diberikan wajib diisi sebelum status diubah menjadi selesai.',
        ];
    }
}
