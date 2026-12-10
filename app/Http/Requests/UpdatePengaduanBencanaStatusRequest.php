<?php

namespace App\Http\Requests;

use App\Models\PengaduanBencana;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePengaduanBencanaStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(PengaduanBencana::STATUSES)],
        ];
    }
}
