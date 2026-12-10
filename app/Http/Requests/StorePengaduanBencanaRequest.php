<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengaduanBencanaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pelapor' => ['required', 'string', 'max:255'],
            'kontak_pelapor' => ['required', 'string', 'max:20', 'regex:/^(?:\+?62|0)8[1-9][0-9]{6,11}$/'],
            'kabupaten' => ['required', 'string', Rule::exists('kecamatans', 'kabupaten')],
            'kecamatan' => [
                'required',
                'string',
                Rule::exists('kecamatans', 'nama_kecamatan')->where('kabupaten', $this->input('kabupaten')),
            ],
            'kelurahan' => ['required', 'string', 'max:255'],
            'laporan_kerusakan' => ['required', 'string', 'max:10000'],
            'waktu_kejadian' => ['required', 'date_format:Y-m-d\TH:i', 'before_or_equal:now'],
            'nama_objek' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'foto' => ['required', 'array', 'min:1', 'max:5'],
            'foto.*' => ['required', 'image', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png', 'max:40960'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'kontak_pelapor.regex' => 'Kontak harus berupa nomor ponsel Indonesia, misalnya 081234567890 atau +6281234567890.',
            'kabupaten.exists' => 'Kabupaten yang dipilih tidak tersedia.',
            'kecamatan.exists' => 'Kecamatan tidak sesuai dengan kabupaten yang dipilih.',
            'waktu_kejadian.before_or_equal' => 'Waktu kejadian tidak boleh di masa depan.',
            'foto.required' => 'Foto bukti bencana wajib diunggah, minimal 1 foto.',
            'foto.min' => 'Foto bukti bencana wajib diunggah, minimal 1 foto.',
            'foto.max' => 'Maksimal 5 foto dapat diunggah.',
            'foto.*.required' => 'Setiap foto wajib diunggah.',
            'foto.*.image' => 'Setiap file harus berupa gambar JPG, JPEG, atau PNG.',
            'foto.*.mimes' => 'Setiap foto harus berformat JPG, JPEG, atau PNG.',
            'foto.*.mimetypes' => 'Isi file harus berupa gambar JPG/JPEG atau PNG.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 40 MB.',
            'foto.*.uploaded' => 'Foto gagal diunggah. Silakan pilih ulang foto dan coba kembali.',
            'website.prohibited' => 'Pengaduan tidak dapat diproses. Silakan coba kembali.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_pelapor' => 'nama pelapor',
            'kontak_pelapor' => 'kontak pelapor',
            'kabupaten' => 'kabupaten',
            'kecamatan' => 'kecamatan',
            'kelurahan' => 'kelurahan/desa',
            'laporan_kerusakan' => 'laporan kerusakan',
            'waktu_kejadian' => 'waktu kejadian',
        ];
    }
}
