<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePermintaanDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pemohon_data' => ['required', 'string', 'max:255'],
            'permintaan_data' => ['required', 'string', 'max:10000'],
            'data_diberikan' => ['nullable', 'string', 'max:10000'],
            'keterangan' => ['nullable', 'string', 'max:10000'],
            'pengelola_data' => ['required', 'string', 'max:255', Rule::exists('users', 'name')],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'lampiran' => [
                'nullable',
                'file',
                'mimes:pdf,xls,xlsx',
                'mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'max:51200',
            ],
            'lampiran_data_diberikan' => [
                'nullable',
                'file',
                'mimes:pdf,xls,xlsx',
                'mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'max:51200',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'lampiran.mimes' => 'Lampiran harus berupa file PDF, XLS, atau XLSX.',
            'lampiran.mimetypes' => 'Isi lampiran tidak sesuai. Unggah file PDF atau Excel yang valid.',
            'lampiran.max' => 'Ukuran lampiran maksimal 50 MB.',
            'lampiran.uploaded' => 'Lampiran tidak dapat diunggah. Pastikan ukuran maksimal 50 MB dan coba kembali.',
            'lampiran_data_diberikan.mimes' => 'Data yang diberikan harus berupa file PDF, XLS, atau XLSX.',
            'lampiran_data_diberikan.mimetypes' => 'Isi data yang diberikan tidak sesuai.',
            'lampiran_data_diberikan.max' => 'Ukuran data yang diberikan maksimal 50 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'pemohon_data' => 'pemohon data',
            'kebutuhan_data' => 'kebutuhan data',
            'permintaan_data' => 'permintaan data',
            'data_diberikan' => 'data yang diberikan',
            'pengelola_data' => 'pengelola data',
            'tanggal' => 'tanggal permintaan',
            'lampiran' => 'lampiran',
            'lampiran_data_diberikan' => 'data yang diberikan',
            'keterangan' => 'keterangan',
        ];
    }
}
