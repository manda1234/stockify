<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|integer|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:999999',
            'date'       => 'required|date|date_format:Y-m-d',
            'notes'      => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Produk harus dipilih',
            'product_id.exists'   => 'Produk tidak ditemukan',
            'quantity.required'   => 'Jumlah harus diisi',
            'quantity.integer'    => 'Jumlah harus berupa angka bulat',
            'quantity.min'        => 'Jumlah minimal 1',
            'quantity.max'        => 'Jumlah tidak boleh lebih dari 999999',
            'date.required'       => 'Tanggal harus diisi',
            'date.date'           => 'Tanggal harus valid',
            'date.date_format'    => 'Format tanggal harus YYYY-MM-DD',
            'notes.string'        => 'Catatan harus berupa teks',
            'notes.max'           => 'Catatan tidak boleh lebih dari 1000 karakter',
        ];
    }
}
