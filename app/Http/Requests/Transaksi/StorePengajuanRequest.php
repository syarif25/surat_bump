<?php

namespace App\Http\Requests\Transaksi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengajuanRequest extends FormRequest
{
    /**
     * Tentukan apakah user diizinkan membuat pengajuan.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi penyimpanan pengajuan surat baru.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nomor_surat' => ['required', 'string', 'max:150'],
            'perihal' => ['required', 'string', 'max:500'],
            'tujuan' => ['required', 'string', Rule::in(['Pengasuh', 'Ketua Yayasan', 'BPK2M', 'Bendahara'])],
            'jenis_surat' => ['required', 'string', 'max:255'],
            'file1' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'file2' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ];
    }

    /**
     * Pesan kesalahan khusus validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'tujuan.required' => 'Tujuan surat wajib dipilih.',
            'tujuan.in' => 'Tujuan surat harus salah satu dari: Pengasuh, Ketua Yayasan, BPK2M, atau Bendahara.',
            'jenis_surat.required' => 'Jenis surat wajib dipilih.',
            'file1.required' => 'File 1 (Naskah Surat) wajib diunggah.',
            'file1.file' => 'File 1 harus berupa berkas dokumen valid.',
            'file1.mimes' => 'File 1 hanya boleh berupa dokumen PDF (.pdf).',
            'file1.max' => 'Ukuran File 1 maksimal adalah 20MB.',
            'file2.file' => 'File 2 harus berupa berkas dokumen valid.',
            'file2.mimes' => 'File 2 hanya boleh berupa dokumen PDF (.pdf).',
            'file2.max' => 'Ukuran File 2 maksimal adalah 20MB.',
        ];
    }
}
