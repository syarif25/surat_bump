<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class StorePenggunaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_pengguna' => ['nullable', 'string', 'max:50', 'unique:users,id_pengguna'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:4'],
            'id_jabatan' => ['required', 'string', 'exists:jabatan,id_jabatan'],
            'name' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_pengguna.unique' => 'ID Pengguna sudah digunakan oleh pengguna lain.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah terdaftar. Silakan pilih username lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 4 karakter.',
            'id_jabatan.required' => 'Jabatan pengguna wajib dipilih.',
            'id_jabatan.exists' => 'Jabatan yang dipilih tidak valid di sistem.',
        ];
    }
}
