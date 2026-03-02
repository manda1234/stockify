<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'name' => 'required|string|max:255',

            // FIX UNIQUE SKU UNTUK UPDATE
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($this->route('product'))
            ],

            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'attributes' => 'nullable|array'
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori produk harus dipilih',
            'name.required' => 'Nama produk harus diisi',
            'sku.required' => 'SKU produk harus diisi',
            'sku.unique' => 'SKU produk sudah terdaftar',
            'purchase_price.required' => 'Harga beli harus diisi',
            'selling_price.required' => 'Harga jual harus diisi',
            'minimum_stock.required' => 'Stok minimum harus diisi',
        ];
    }
}