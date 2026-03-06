<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\StockTransactionService;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockTransaction;
use Carbon\Carbon; // ✅ FIX DI SINI

class DashboardController extends Controller
{
    protected $productService;
    protected $transactionService;
    protected $userRepository;

    public function __construct(ProductService $productService, StockTransactionService $transactionService, UserRepository $userRepository)
    {
        $this->productService = $productService;
        $this->transactionService = $transactionService;
        $this->userRepository = $userRepository;
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $role = strtolower($user->role);

        if ($role === 'admin') {
            return $this->adminDashboard();
        }

        if ($role === 'manajer gudang') {
            return $this->manajerGudangDashboard();
        }

        if ($role === 'staff gudang') {
            return $this->staffGudangDashboard();
        }

        return redirect()->route('dashboard')->with('error', 'Role tidak dikenali.');
    }

 private function adminDashboard()
{
    $latestTransaction = StockTransaction::latest()->first();

    $selectedMonth = request('month', optional($latestTransaction)->created_at?->format('Y-m') ?? now()->format('Y-m'));
    $date = Carbon::parse($selectedMonth);

    Carbon::setLocale('id');

    $year = $date->year;
    $month = $date->month;
    $monthName = $date->translatedFormat('F Y');

    $totalProducts = Product::count();
    $totalCategories = Category::count();
    $totalUsers = User::count();
    $totalSuppliers = Supplier::count();

    $incomingToday = StockTransaction::where('type', 'Masuk')->whereDate('created_at', today())->count();

    $outgoingToday = StockTransaction::where('type', 'Keluar')->whereDate('created_at', today())->count();

    $transactionsPerDay = StockTransaction::selectRaw('DAY(created_at) as day, COUNT(*) as total')->whereYear('created_at', $year)->whereMonth('created_at', $month)->groupBy('day')->orderBy('day')->get();

    $days = $transactionsPerDay->pluck('day');
    $totals = $transactionsPerDay->pluck('total');

    $categories = Category::withCount([
        'products as total_stock' => function ($query) {
            $query->select(\DB::raw('SUM(current_stock)'));
        },
    ])->get();

    $products = Product::select('name', 'current_stock')->get();

    // ==============================
    // 📊 GROUPED BAR CHART DATA
    // ==============================

    $daysInMonth = $date->daysInMonth;

    $labels = collect(range(1, $daysInMonth))->map(function ($day) {
        return str_pad($day, 2, '0', STR_PAD_LEFT);
    });

    $incomingData = [];
    $outgoingData = [];

    foreach (range(1, $daysInMonth) as $day) {
        $incomingData[] = StockTransaction::where('type', 'Masuk')->whereYear('created_at', $year)->whereMonth('created_at', $month)->whereDay('created_at', $day)->count();

        $outgoingData[] = StockTransaction::where('type', 'Keluar')->whereYear('created_at', $year)->whereMonth('created_at', $month)->whereDay('created_at', $day)->count();
    }

    // ==============================
    // 📊 GET LOW STOCK PRODUCTS
    // ==============================
    $lowStockProducts = Product::whereColumn('current_stock', '<=', 'minimum_stock')
        ->with('category')
        ->get();

    return view('dashboard.admin', [
        'totalProducts' => $totalProducts,
        'totalCategories' => $totalCategories,
        'totalUsers' => $totalUsers,
        'totalSuppliers' => $totalSuppliers,
        'incomingToday' => $incomingToday,
        'outgoingToday' => $outgoingToday,
        'recentTransactions' => StockTransaction::with(['product', 'user'])
            ->latest()
            ->limit(5)
            ->get(),

        'days' => $days,
        'totals' => $totals,

        'pieLabels' => $categories->pluck('name'),
        'pieValues' => $categories->pluck('total_stock')->map(fn($v) => $v ?? 0),

        'productNames' => $products->pluck('name'),
        'productStock' => $products->pluck('current_stock'),

        'monthName' => $monthName,
        'labels' => $labels,
        'incomingData' => $incomingData,
        'outgoingData' => $outgoingData,
        'lowStockProducts' => $lowStockProducts,  // ← ADDED THIS LINE
    ]);
}

    private function manajerGudangDashboard()
    {
        $lowStockProducts = $this->productService->getLowStockProducts();

        $incomingToday = $this->transactionService->getIncomingToday();
        $outgoingToday = $this->transactionService->getOutgoingToday();
        $pendingTransactions = $this->transactionService->getPendingTransactions();

        $totalStock = Product::sum('current_stock');
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();

        $latestTransactions = StockTransaction::with(['product', 'user'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.manajer-gudang', compact('lowStockProducts', 'incomingToday', 'outgoingToday', 'pendingTransactions', 'totalStock', 'totalProducts', 'totalUsers', 'totalCategories', 'totalSuppliers', 'latestTransactions'));
    }

    private function staffGudangDashboard()
    {
        $today = \Carbon\Carbon::today();

        // STATISTIK (Khusus Hari Ini)
        $incomingToday = StockTransaction::where('type', 'Masuk')->whereDate('date', $today)->count();
        $outgoingToday = StockTransaction::where('type', 'Keluar')->whereDate('date', $today)->count();
        $completedToday = StockTransaction::where('status', 'Diterima')->whereDate('date', $today)->count();

        // LIST PENDING (Semua tanggal)
        $pendingIncoming = StockTransaction::where('type', 'Masuk')->where('status', 'Pending')->latest()->get();

        $pendingOutgoing = StockTransaction::where('type', 'Keluar')
            ->where('status', 'Pending')
            ->with(['user'])
            ->latest()
            ->get();

        $pending = $pendingIncoming->count() + $pendingOutgoing->count();

        return view('dashboard.staff-gudang', compact('incomingToday', 'outgoingToday', 'completedToday', 'pendingIncoming', 'pendingOutgoing', 'pending'));
    }
}
