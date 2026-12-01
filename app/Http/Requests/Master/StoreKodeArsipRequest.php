<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class StoreKodeArsipRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan untuk membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk tambah kode arsip.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kode_arsip' => ['required', 'string', 'max:20', 'unique:kode_arsip,kode_arsip'],
            'nama_arsip' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'in:Masuk,Keluar'],
            'status' => ['required', 'string', 'in:Aktif,Nonaktif'],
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
            'kode_arsip.required' => 'Kode arsip wajib diisi.',
            'kode_arsip.unique' => 'Kode arsip sudah terdaftar di sistem.',
            'nama_arsip.required' => 'Nama klasifikasi arsip wajib diisi.',
            'nama_arsip.max' => 'Nama arsip maksimal 255 karakter.',
            'jenis.required' => 'Jenis surat wajib dipilih.',
            'jenis.in' => 'Jenis surat harus berupa Masuk atau Keluar.',
            'status.required' => 'Status kode arsip wajib dipilih.',
            'status.in' => 'Status harus berupa Aktif atau Nonaktif.',
        ];
    }
}
