<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AturanDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validasi tepat 10 digit NIDN numerik unik untuk tambah maupun ubah.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $idDosen = $this->route('dosen')?->id;

        return [
            'nidn' => ['required', 'digits:10', Rule::unique('dosens', 'nidn')->ignore($idDosen)],
            'nama' => ['required', 'string', 'max:120'],
            'prodi' => ['required', 'string', 'max:80'],
            'alamat' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Pesan kesalahan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.digits' => 'NIDN harus tepat 10 digit angka numerik.',
            'nidn.unique' => 'NIDN tersebut sudah terdaftar pada data dosen lain.',
            'nama.required' => 'Nama lengkap dosen wajib diisi.',
            'nama.max' => 'Nama lengkap dosen maksimal 120 karakter.',
            'prodi.required' => 'Program studi wajib diisi.',
            'prodi.max' => 'Program studi maksimal 80 karakter.',
            'alamat.required' => 'Alamat tempat tinggal wajib diisi.',
            'alamat.max' => 'Alamat tempat tinggal maksimal 255 karakter.',
        ];
    }
}
