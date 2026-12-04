<?php

namespace App\Http\Requests\Transaksi;

use Illuminate\Foundation\Http\FormRequest;

class RevisiPengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nomor_surat' => ['nullable', 'string', 'max:150'],
            'jenis_surat' => ['nullable', 'string', 'max:150'],
            'perihal' => ['nullable', 'string', 'max:255'],
            'tujuan' => ['nullable', 'string', 'max:150'],
            'file1' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'file2' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'file1.mimes' => 'File Pengesahan harus berupa dokumen PDF (.pdf).',
            'file1.max' => 'Ukuran File Pengesahan maksimal 20MB.',
            'file2.mimes' => 'File Lampiran harus berupa PDF, JPG, atau PNG.',
            'file2.max' => 'Ukuran File Lampiran maksimal 20MB.',
        ];
    }
}
