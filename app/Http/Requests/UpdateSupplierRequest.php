<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:20|regex:/^([0-9\s\-\+\(\)]*)$/',
            'email' => 'nullable|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama supplier harus diisi',
            'name.string' => 'Nama supplier harus berupa teks',
            'name.max' => 'Nama supplier tidak boleh lebih dari 255 karakter',
            'address.string' => 'Alamat harus berupa teks',
            'address.max' => 'Alamat tidak boleh lebih dari 1000 karakter',
            'phone.string' => 'Nomor telepon harus berupa teks',
            'phone.max' => 'Nomor telepon tidak boleh lebih dari 20 karakter',
            'phone.regex' => 'Nomor telepon tidak valid',
            'email.email' => 'Email harus valid',
            'email.max' => 'Email tidak boleh lebih dari 255 karakter',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'address' => $this->address ?? null,
            'phone' => $this->phone ?? null,
            'email' => $this->email ?? null,
        ]);
    }
}