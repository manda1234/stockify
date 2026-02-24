<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::select('id', 'name', 'selling_price', 'current_stock', 'created_at')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Harga Jual',
            'Stok Saat Ini',
            'Tanggal Dibuat'
        ];
    }
}
