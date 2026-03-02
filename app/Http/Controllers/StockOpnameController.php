<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with(['product', 'user'])
            ->latest()
            ->paginate(10);

        $products = Product::all();

        return view('stock-opnames.index', compact('opnames', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock_after' => 'required|integer|min:0',
            'date' => 'required|date',
            'note' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($request->product_id);

        $stock_before = $product->current_stock;
        $stock_after = $request->stock_after;
        $difference = $stock_after - $stock_before;

        // Simpan stock opname
        StockOpname::create([
            'product_id' => $request->product_id,
            'stock_before' => $stock_before,
            'stock_after' => $stock_after,
            'difference' => $difference,
            'date' => $request->date,
            'note' => $request->note,
            'user_id' => Auth::id(),
        ]);

        // Update stok produk
        $product->update([
            'current_stock' => $stock_after
        ]);

        // ==========================
        // LOG ACTIVITY
        // ==========================
        $this->logActivity(
            'Stock Opname Produk: ' . $product->name .
            ' (' . $stock_before . ' → ' . $stock_after . ')',
            'StockOpname',
            $product->id
        );

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Stock opname berhasil disimpan');
    }

    // ==========================
    // HELPER LOG
    // ==========================
    private function logActivity($action, $type = null, $id = null)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'reference_type' => $type,
                'reference_id' => $id,
            ]);
        }
    }
}