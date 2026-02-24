<?php
namespace App\Repositories;

use App\Models\Product;
use App\Models\StockTransaction;

class ReportRepository
{
    public function getStockData($request)
    {
        $query = Product::with('category');

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        return $query->get();
    }

    public function getTransactionData($request, $type)
    {
        $query = StockTransaction::with('product', 'user')
            ->where('type', $type);

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        return $query->latest()->get();
    }

    public function generate(Request $request)
{
    $query = StockTransaction::query();

    if($request->type === 'incoming') $query->where('type','incoming');
    if($request->type === 'outgoing') $query->where('type','outgoing');
    if($request->category_id) $query->where('category_id', $request->category_id);
    if($request->start_date) $query->whereDate('created_at','>=',$request->start_date);
    if($request->end_date) $query->whereDate('created_at','<=',$request->end_date);

    $data = $query->get();

    if($request->format === 'pdf'){
        $pdf = Pdf::loadView('reports.pdf', ['data'=>$data]);
        return $pdf->download('laporan.pdf');
    }

    if($request->format === 'excel'){
        return Excel::download(new StockExport($data), 'laporan.xlsx');
    }
}
}
