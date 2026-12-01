<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class StoreLembagaRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan untuk membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk tambah lembaga.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_lembaga' => ['nullable', 'string', 'max:20', 'unique:lembaga,id_lembaga'],
            'nama_lembaga' => ['required', 'string', 'max:255'],
            'bidang' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * Pesan kesalahan khusus untuk validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_lembaga.unique' => 'ID Lembaga sudah terdaftar di sistem.',
            'nama_lembaga.required' => 'Nama lembaga wajib diisi.',
            'nama_lembaga.max' => 'Nama lembaga maksimal 255 karakter.',
            'bidang.required' => 'Bidang lembaga wajib diisi.',
            'bidang.max' => 'Bidang maksimal 100 karakter.',
        ];
    }
}
