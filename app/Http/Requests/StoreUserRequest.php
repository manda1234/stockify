<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Authorization
     */
    public function authorize(): bool
    {
        return true; // jangan false, nanti 403 lagi
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',

            // 🔥 SUDAH DIPERBAIKI (sesuai value di database & form)
            'role' => 'required|in:Admin,Staff Gudang,Manajer Gudang',
        ];
    }

    /**
     * Custom Messages
     */
    public function messages(): array
    {
        return [
            'name.required'=> 'Nama harus diisi',
            'name.string'=> 'Nama harus berupa teks',
            'name.max' =>'Nama tidak boleh lebih dari 255 karakter',

            'email.required' => 'Email harus diisi',
            'email.email'=> 'Email harus valid',
            'email.unique'=> 'Email sudah terdaftar',

            'password.required' => 'Password harus diisi',
            'password.string' =>'Password harus berupa teks',
            'password.min'=>'Password minimal 8 karakter',
            'password.confirmed'=>'Konfirmasi password tidak cocok',

            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
        ];
    }
}
