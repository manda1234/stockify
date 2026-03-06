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
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $supplierService;

    public function __construct(ProductService $productService, CategoryService $categoryService, SupplierService $supplierService)
    {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->supplierService = $supplierService;

        $this->middleware('auth');
        $this->middleware('manajer_gudang')->except(['index']);
    }

    /**
     * Tampilkan daftar produk
     */
  public function index(Request $request)
{
    date_default_timezone_set('Asia/Jakarta');
    // Ambil semua kategori & supplier untuk dropdown filter
    $categories = Category::all();
    $suppliers = Supplier::all();

    // Query dasar produk
    $query = Product::with(['category', 'supplier']);

    // Filter berdasarkan kategori jika ada
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // Filter berdasarkan supplier jika ada (opsional)
    if ($request->filled('supplier_id')) {
        $query->where('supplier_id', $request->supplier_id);
    }

    // Paginate & pertahankan query string agar pagination tetap filter
    $products = $query->paginate(10)->withQueryString();

    // Statistik untuk dashboard
    $stats = [
        'total_item' => Product::count(),
        'stok_kritis' => Product::whereColumn('current_stock', '<=', 'minimum_stock')->count(),
        'stok_rendah' => Product::whereColumn('current_stock', '>', 'minimum_stock')->where('current_stock', '<=', 20)->count(),
        'total_kategori' => Category::count(),
    ];

    // Tentukan view berdasarkan role
    $role = auth()->user()->role;

    if ($role === 'Admin' || $role === 'Manajer Gudang') {
        return view('products.index', compact('products', 'categories', 'suppliers', 'stats'));
    }

    if ($role === 'Staff Gudang') {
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

        //  UPLOAD GAMBAR
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // Map stok awal
        $data['current_stock'] = $data['stock'] ?? 0;

        $product = $this->productService->createProduct($data, $attributes);

        if (auth()->check()) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'Create Produk: ' . $product->name,
                'reference_type' => 'Product',
                'reference_id' => $product->id,
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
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
    date_default_timezone_set('Asia/Jakarta');
    $data = $request->validated();

    $attributes = $data['attributes'] ?? [];
    unset($data['attributes']);

    $product = $this->productService->updateProduct($id, $data, $attributes);

    if (auth()->check()) {
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Update Produk: ' . $product->name,
            'reference_type' => 'Product',
            'reference_id' => $product->id,
        ]);
    }

    return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil diperbarui');
}

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();

        if (auth()->check()) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'Delete Produk: ' . $product->name,
                'reference_type' => 'Product',
                'reference_id' => $product->id,
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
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

        return view('products.low-stock', compact('products', 'categories'));
    }

    public function attributes(Product $product)
    {
        $product->load('attributes');

        return view('products.attributes.index', compact('product'));
    }
}
