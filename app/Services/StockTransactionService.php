<?php

namespace App\Services;

use App\Models\StockTransaction;
use App\Models\Product;
use Carbon\Carbon;

class StockTransactionService
{
    /**
     * Hitung total transaksi masuk hari ini
     */
    public function getIncomingToday(): int
    {
        return StockTransaction::where('type', 'Masuk')
            ->whereDate('date', today())
            ->count();
    }

    /**
     * Hitung total transaksi keluar hari ini
     */
    public function getOutgoingToday(): int
    {
        return StockTransaction::where('type', 'Keluar')
            ->whereDate('date', today())
            ->count();
    }

    /**
     * Ambil transaksi pending (status Pending) terbaru
     */
    public function getPendingTransactions()
    {
        return StockTransaction::where('status', 'Pending')
            ->with(['product', 'user'])
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Ambil produk dengan stok rendah (current_stock <= minimum_stock)
     */
    public function getLowStockProducts()
    {
        return Product::whereColumn('current_stock', '<=', 'minimum_stock')
            ->get();
    }

    /**
     * Ambil transaksi per hari untuk bulan tertentu
     */
    public function getTransactionsPerDay(int $year, int $month)
    {
        return StockTransaction::selectRaw('DAY(date) as day, COUNT(*) as total')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->groupBy('day')
            ->orderBy('day')
            ->get();
    }

    /**
     * Hitung total transaksi masuk bulan lalu
     */
    public function getIncomingLastMonth(): int
    {
        $previousMonth = Carbon::now()->subMonth()->month;
        return StockTransaction::where('type', 'Masuk')
            ->whereMonth('date', $previousMonth)
            ->count();
    }

    /**
     * Hitung total transaksi keluar bulan lalu
     */
    public function getOutgoingLastMonth(): int
    {
        $previousMonth = Carbon::now()->subMonth()->month;
        return StockTransaction::where('type', 'Keluar')
            ->whereMonth('date', $previousMonth)
            ->count();
    }

    /**
     * Hitung total transaksi penyesuaian bulan lalu
     */
    public function getAdjustmentLastMonth(): int
    {
        $previousMonth = Carbon::now()->subMonth()->month;
        return StockTransaction::where('type', 'Penyesuaian')
            ->whereMonth('date', $previousMonth)
            ->count();
    }
}