<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockTransaction;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StockReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Product;

class ReportController extends Controller
{
    // =========================
    // HALAMAN INDEX
    // =========================
    public function index()
    {
        $categories = Category::all();
        return view('reports.index', compact('categories'));
    }

    // =========================
    // GENERATE REPORT
    // =========================
    public function generate(Request $request)
    {
        if ($request->type === 'incoming') {

            $query = StockTransaction::with('product.category')
                    ->where('type', 'Masuk');

            $title = 'Laporan Barang Masuk';
            $filename = 'laporan_barang_masuk';
            $view = 'reports.incoming';

        } elseif ($request->type === 'outgoing') {

            $query = StockTransaction::with('product.category')
                    ->where('type', 'Keluar');

            $title = 'Laporan Barang Keluar';
            $filename = 'laporan_barang_keluar';
            $view = 'reports.outgoing';

        } else {

            $query = Product::with('category');

            $title = 'Laporan Stok Barang';
            $filename = 'laporan_stok_barang';
            $view = 'reports.stock';
        }

        // FILTER KATEGORI (untuk product dan transaction)
        if ($request->category_id && $request->category_id != 'null') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('id', $request->category_id);
            });
        }

        $data = $query->get();

        // ✅ HANDLE PDF
        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView($view, [
                'data' => $data,
                'title' => $title,
            ]);

            return $pdf->download($filename . '.pdf');
        }

        // ✅ HANDLE EXCEL (TAMBAHKAN INI)
        if ($request->format === 'excel') {
            return Excel::download(
                new StockReportExport($data, $title),
                $filename . '.xlsx'
            );
        }

        // Jika format tidak valid
        return back()->with('error', 'Format tidak valid');
    }
}