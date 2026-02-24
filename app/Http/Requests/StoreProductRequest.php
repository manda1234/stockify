<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'sku' => 'required|string|max:100|unique:products,sku',
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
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
            'category_id.exists' => 'Kategori produk tidak ditemukan',
            'name.required' => 'Nama produk harus diisi',
            'sku.required' => 'SKU produk harus diisi',
            'sku.unique' => 'SKU produk sudah terdaftar',
            'purchase_price.required' => 'Harga beli harus diisi',
            'purchase_price.numeric' => 'Harga beli harus berupa angka',
            'selling_price.required' => 'Harga jual harus diisi',
            'selling_price.numeric' => 'Harga jual harus berupa angka',
            'stock.required' => 'Stok awal harus diisi',
            'stock.integer' => 'Stok awal harus berupa angka bulat',
            'minimum_stock.required' => 'Stok minimum harus diisi',
            'image.image' => 'File harus berupa gambar',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}