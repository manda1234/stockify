<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ProductsExport;

class ProductExportController extends Controller
{
    // Tampilkan pilihan export
    public function index()
    {
        return view('products.export'); // view pilihan format
    }

    // Export Excel
    public function excel()
    {
        return Excel::download(new ProductsExport, 'produk.xlsx');
    }

    // Export PDF
    public function pdf()
    {
        $products = Product::all();
        $pdf = Pdf::loadView('pdf.products', compact('products'));
        return $pdf->stream('produk.pdf');
    }
}
