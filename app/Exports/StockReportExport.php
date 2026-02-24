<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StockReportExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                'Produk' => $item->product->name ?? '-',
                'Tipe' => $item->type ?? '-',
                'Jumlah' => $item->quantity ?? '-',
                'Tanggal' => $item->date->format('d-m-Y') ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return ['Produk', 'Tipe', 'Jumlah', 'Tanggal'];
    }
}