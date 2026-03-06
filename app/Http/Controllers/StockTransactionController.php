<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;

class StockTransactionController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index(Request $request)
    {
        $type = $request->get('type', 'Semua');

        $transactionsQuery = StockTransaction::with(['product', 'user']);

        // 🔍 SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $transactionsQuery->where(function ($q) use ($search) {
                $q->where('id', 'like', "%$search%")
                    ->orWhere('reference', 'like', "%$search%")
                    ->orWhereHas('product', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%$search%")->orWhere('sku', 'like', "%$search%");
                    });
            });
        }

        // 🎯 FILTER TYPE
        if ($type !== 'Semua') {
            $transactionsQuery->where('type', $type);
        }

        $transactions = $transactionsQuery->orderBy('date', 'desc')->paginate(10)->withQueryString();

        $products = Product::all();

        // =========================
        // 📊 STATISTIC BULAN INI
        // =========================
        $now = now();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        $previous = $now->copy()->subMonth();
        $previousMonth = $previous->month;
        $previousYear = $previous->year;

        // BULAN INI
        $incomingCount = StockTransaction::where('type', 'Masuk')->whereMonth('date', $currentMonth)->whereYear('date', $currentYear)->count();

        $outgoingCount = StockTransaction::where('type', 'Keluar')->whereMonth('date', $currentMonth)->whereYear('date', $currentYear)->count();

        $adjustmentCount = StockTransaction::where('type', 'Penyesuaian')->whereMonth('date', $currentMonth)->whereYear('date', $currentYear)->count();

        $totalCount = StockTransaction::whereMonth('date', $currentMonth)->whereYear('date', $currentYear)->count();

        // BULAN LALU
        $incomingLastMonth = StockTransaction::where('type', 'Masuk')->whereMonth('date', $previousMonth)->whereYear('date', $previousYear)->count();

        $outgoingLastMonth = StockTransaction::where('type', 'Keluar')->whereMonth('date', $previousMonth)->whereYear('date', $previousYear)->count();

        $adjustmentLastMonth = StockTransaction::where('type', 'Penyesuaian')->whereMonth('date', $previousMonth)->whereYear('date', $previousYear)->count();

        $totalLastMonth = StockTransaction::whereMonth('date', $previousMonth)->whereYear('date', $previousYear)->count();

        // =========================
        // 📈 PERCENTAGE CHANGE
        // =========================
        $incomingChange = $incomingLastMonth > 0 ? round((($incomingCount - $incomingLastMonth) / $incomingLastMonth) * 100, 1) . '%' : '0%';

        $outgoingChange = $outgoingLastMonth > 0 ? round((($outgoingCount - $outgoingLastMonth) / $outgoingLastMonth) * 100, 1) . '%' : '0%';

        $adjustmentChange = $adjustmentLastMonth > 0 ? round((($adjustmentCount - $adjustmentLastMonth) / $adjustmentLastMonth) * 100, 1) . '%' : '0%';

        $totalChange = $totalLastMonth > 0 ? round((($totalCount - $totalLastMonth) / $totalLastMonth) * 100, 1) . '%' : '0%';

        // =========================
        // 📊 DATA CHART (BULAN INI PER HARI)
        // =========================

        $daysInMonth = $now->daysInMonth;

        // Label tanggal (1 - 31)
        $labels = collect(range(1, $daysInMonth))->map(function ($day) {
            return str_pad($day, 2, '0', STR_PAD_LEFT);
        });

        // Data Masuk per hari
        $incomingData = [];
        $outgoingData = [];

        foreach (range(1, $daysInMonth) as $day) {
            $incomingData[] = StockTransaction::where('type', 'Masuk')->whereYear('date', $currentYear)->whereMonth('date', $currentMonth)->whereDay('date', $day)->count();

            $outgoingData[] = StockTransaction::where('type', 'Keluar')->whereYear('date', $currentYear)->whereMonth('date', $currentMonth)->whereDay('date', $day)->count();
        }

        return view('stock-transactions.index', compact('transactions', 'products', 'incomingCount', 'outgoingCount', 'adjustmentCount', 'totalCount', 'incomingChange', 'outgoingChange', 'adjustmentChange', 'totalChange', 'type', 'labels', 'incomingData', 'outgoingData'));
    }

    // =========================
    // ACCEPT TRANSACTION
    // =========================
    public function accept(StockTransaction $transaction)
    {
        // 1. Cek keberadaan produk & status
        if (!$transaction->product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        if ($transaction->status !== 'Pending') {
            return response()->json(['message' => 'Transaksi sudah diproses'], 400);
        }

        // 2. Gunakan DB Transaction agar konsisten
        return \DB::transaction(function () use ($transaction) {
            $product = $transaction->product;

            if ($transaction->type === 'Masuk') {
                // Gunakan 'current_stock' sesuai nama kolom di database Anda
                $product->increment('current_stock', $transaction->quantity);
            } else {
                // Cek stok untuk barang keluar menggunakan 'current_stock'
                if ($product->current_stock < $transaction->quantity) {
                    // Gunakan abort agar transaksi di-rollback otomatis
                    abort(400, 'Stok tidak mencukupi');
                }
                $product->decrement('current_stock', $transaction->quantity);
            }

            // 3. Update status transaksi
            $transaction->update(['status' => 'Diterima']);

            return response()->json(['message' => 'Berhasil dikonfirmasi']);
        });
    }
    // =========================
    // CREATE INCOMING
    // =========================
    public function createIncoming()
    {
        $products = Product::all();
        return view('stock-transactions.incoming.create', compact('products'));
    }
// =========================
// STORE INCOMING
// =========================
public function storeIncoming(Request $request)
{
    $request->validate([
        'product_id'  => 'required|exists:products,id',
        'supplier_id' => 'required|exists:suppliers,id',
        'quantity'    => 'required|integer|min:1',
        'date'        => 'required|date',
        'reference'   => 'nullable|string|max:255',
        'notes'       => 'nullable|string|max:255',
    ]);

    StockTransaction::create([
        'product_id'  => $request->product_id,
        'supplier_id' => $request->supplier_id,
        'user_id'     => auth()->id(),
        'type'        => 'Masuk',
        'quantity'    => $request->quantity,
        'date'        => $request->date,
        'reference'   => $request->reference,
        'notes'       => $request->notes, // <- notes tersimpan
        'status'      => 'Pending',
    ]);

    return redirect('/stock-transactions/incoming')
        ->with('success','Transaksi barang masuk berhasil dibuat');
}

    // =========================
    // CREATE OUTGOING
    // =========================
    public function createOutgoing()
    {
        $products = Product::all();
        return view('stock-transactions.outgoing.create', compact('products'));
    }

    // =========================
    // STORE OUTGOING
    // =========================
// =========================
// STORE OUTGOING
// =========================
public function storeOutgoing(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
        'date' => 'required|date',
        'reference' => 'nullable|string|max:255',
        'notes' => 'nullable|string|max:255', // <- tambahkan notes
    ]);

    StockTransaction::create([
        'product_id' => $request->product_id,
        'user_id' => auth()->id(),
        'type' => 'Keluar',
        'quantity' => $request->quantity,
        'date' => $request->date,
        'reference' => $request->reference,
        'notes' => $request->notes, // <- simpan catatan
        'status' => 'Pending',
    ]);

    return redirect()->route('stock-transactions.outgoing.index')
                     ->with('success', 'Transaksi barang keluar berhasil dibuat.');
}

    // =========================
    // EDIT
    // =========================
    public function edit(StockTransaction $transaction)
    {
        $products = Product::all();
        return view('stock-transactions.edit', compact('transaction', 'products'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, StockTransaction $transaction)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:255',
        ]);

        $transaction->update([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'date' => $request->date,
            'reference' => $request->reference,
        ]);

        return redirect()->route('stock-transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy(StockTransaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('stock-transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }

public function incomingIndex()
{
    date_default_timezone_set('Asia/Jakarta');

    // Ambil transaksi barang masuk
    $transactions = StockTransaction::with(['product', 'product.supplier', 'user'])
        ->where('type', 'Masuk')
        ->orderBy('date', 'desc')
        ->paginate(10);

    // Ambil semua produk & supplier
    $products = Product::with(['stockTransactions' => function($q){
        $q->where('type', 'Masuk')->latest()->limit(1);
    }])->get();

    $suppliers = Supplier::all();

    return view('stock-transactions.incoming', compact('transactions', 'products', 'suppliers'));
}

// =========================
public function outgoingIndex()
{
    date_default_timezone_set('Asia/Jakarta');

    $transactions = StockTransaction::with('product')
                                    ->where('type', 'Keluar')
                                    ->orderBy('date', 'desc')
                                    ->paginate(10);

    $products = Product::all();

    return view('stock-transactions.outgoing', compact('transactions', 'products'));
}

    public function showDetail(StockTransaction $transaction)
    {
        $transaction->load('product.supplier');
        return view('stock-transactions.detail', compact('transaction'));
    }

public function confirmIncoming(Request $request, StockTransaction $transaction)
{
    return \DB::transaction(function () use ($transaction) {
        $product = $transaction->product;

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        $product->increment('current_stock', $transaction->quantity);

        $transaction->update([
            'status' => 'Diterima',
        ]);

        return redirect()
            ->route('stock-transactions.incoming.index')
            ->with('success', 'Barang berhasil dikonfirmasi dan stok bertambah');
    });
}

// =========================
// CONFIRM OUTGOING
// =========================
public function confirmOutgoing(Request $request, StockTransaction $transaction)
{
    return \DB::transaction(function () use ($transaction) {

        $product = $transaction->product;

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        if ($product->current_stock < $transaction->quantity) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi');
        }

        // Kurangi stok
        $product->decrement('current_stock', $transaction->quantity);

        // Update status transaksi + notes tetap ada
        $transaction->update([
            'status' => 'Diterima'
        ]);

        return redirect()
            ->route('stock-transactions.outgoing.index')
            ->with('success', 'Barang keluar berhasil dikonfirmasi dan stok berkurang');
    });
}

}