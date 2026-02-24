<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\SupplierService;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;


class ProductController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $supplierService;

    public function __construct(
        ProductService $productService,
        CategoryService $categoryService,
        SupplierService $supplierService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->supplierService = $supplierService;

        $this->middleware('auth');
       $this->middleware('manajer_gudang')->except(['index']);
    }

    /**
     * Tampilkan daftar produk
     */
public function index()
{
    // Data yang dibutuhkan tetap sama
    $products = Product::with(['category', 'supplier'])->paginate(10);
    $categories = Category::all();
    $suppliers = Supplier::all();
    
    // Statistik untuk dashboard (Hanya hitung jika perlu)
    $stats = [
        'total_item' => Product::count(),
        'stok_kritis' => Product::whereColumn('current_stock', '<=', 'minimum_stock')->count(),
        'stok_rendah' => Product::whereColumn('current_stock', '>', 'minimum_stock')
                                ->where('current_stock', '<=', 20)->count(),
        'total_kategori' => Category::count(),
    ];

    // LOGIKA PEMBEDA VIEW
    $role = auth()->user()->role;

    if ($role === 'Admin' || $role === 'Manajer Gudang') {
        // Mengarah ke folder: resources/views/products/index.blade.php
        return view('products.index', compact('products', 'categories', 'suppliers', 'stats'));
    } 
    
    if ($role === 'Staff Gudang') {
        // Mengarah ke folder: resources/views/inventory/stok.blade.php
        return view('inventory.stok', compact('products', 'stats'));
    }

    // Default jika role tidak dikenal
    abort(403, 'Role tidak memiliki akses ke halaman ini.');
}
    /**
     * Form tambah produk
     */
    public function create()
    {
        $categories = $this->categoryService->getAllCategories(100);
        $suppliers = $this->supplierService->getAllSuppliers(100);

        return view('products.create', compact('categories', 'suppliers'));
    }

    /**
     * Simpan produk baru
     */
   public function store(StoreProductRequest $request)
{
    $data = $request->validated();

    $attributes = $data['attributes'] ?? [];
    unset($data['attributes']);

    // Peta stok awal ke current_stock
    $data['current_stock'] = $data['stock'] ?? 0;

    $product = $this->productService->createProduct($data, $attributes);

    // Opsional: buat transaksi stok masuk otomatis
    if(!empty($data['stock']) && $data['stock'] > 0) {
        \App\Models\StockTransaction::create([
            'product_id' => $product->id,
            'type' => 'Masuk',
            'quantity' => $data['stock'],
            'status' => 'Diterima',
            'user_id' => auth()->id(),
            'date' => now(),
        ]);
    }

    return redirect()->route('products.index')
        ->with('success', 'Produk berhasil ditambahkan');
}

    /**
     * Detail produk
     */
    public function show($id)
    {
        $product = $this->productService->getProductById($id);

        return view('products.show', compact('product'));
    }

    /**
     * Form edit produk
     */
    public function edit($id)
    {
        $product = $this->productService->getProductById($id);
        $categories = $this->categoryService->getAllCategories(100);
        $suppliers = $this->supplierService->getAllSuppliers(100);

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    /**
     * Update produk
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $data = $request->validated();

        $attributes = $data['attributes'] ?? [];
        unset($data['attributes']);

        $this->productService->updateProduct($id, $data, $attributes);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $this->productService->deleteProduct($id);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Pencarian produk
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $products = $this->productService->searchProducts($query);
        $categories = $this->categoryService->getAllCategories(100);

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Produk stok menipis
     */
    public function lowStock()
    {
        $products = $this->productService->getLowStockProducts();
        $categories = $this->categoryService->getAllCategories(100);

        return view(
            'products.low-stock', compact('products', 'categories'));
    }

    public function attributes(Product $product)
{
    $product->load('attributes');

    return view('products.attributes.index', compact('product'));
}

}
