<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with('product', 'user')->latest()->get();
        return view('stock-opnames.index', compact('opnames'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stock-opnames.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock_after' => 'required|integer',
            'date' => 'required|date',
        ]);

        $product = Product::findOrFail($request->product_id);

        $stock_before = $product->current_stock;
        $stock_after = $request->stock_after;
        $difference = $stock_after - $stock_before;

        StockOpname::create([
            'product_id' => $request->product_id,
            'stock_before' => $stock_before,
            'stock_after' => $stock_after,
            'difference' => $difference,
            'date' => $request->date,
            'user_id' => Auth::id(),
        ]);

        // Update stok produk
        $product->current_stock = $stock_after;
        $product->save();

        return redirect()->route('stock-opnames.index')
            ->with('success', 'Stock opname berhasil disimpan');
    }
}
