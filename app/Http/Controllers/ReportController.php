<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockTransaction;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StockReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Halaman index
    public function index()
    {
        $categories = Category::all();
        return view('reports.index', compact('categories'));
    }

    // Generate PDF / Excel
    public function generate(Request $request)
    {
        $query = StockTransaction::with('product'); // pastikan relation product ada di model

        // Filter type
        if ($request->type === 'incoming') {
            $query->where('type', 'Masuk');
        } elseif ($request->type === 'outgoing') {
            $query->where('type', 'Keluar');
        }

        // Filter kategori
        if ($request->category_id && $request->category_id != 'null') {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Filter tanggal
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $data = $query->get();

        // Generate PDF
        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('reports.pdf', ['reports' => $data]);
            return $pdf->download('laporan_stok.pdf');
        }

        // Generate Excel
        if ($request->format === 'excel') {
            return Excel::download(new StockReportExport($data), 'laporan_stok.xlsx');
        }

        return back()->with('error', 'Format tidak valid');
    }
}