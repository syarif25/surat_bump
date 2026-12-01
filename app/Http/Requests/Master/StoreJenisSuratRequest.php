<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class StoreJenisSuratRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan untuk membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk tambah jenis surat.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kode_jenis_surat' => ['nullable', 'string', 'max:20', 'unique:jenis_surat,kode_jenis_surat'],
            'jenis_surat' => ['required', 'string', 'max:255'],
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
            'kode_jenis_surat.unique' => 'Kode jenis surat sudah terdaftar di sistem.',
            'jenis_surat.required' => 'Nama jenis surat wajib diisi.',
            'jenis_surat.max' => 'Nama jenis surat maksimal 255 karakter.',
        ];
    }
}
