<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $categories = \App\Models\Category::withCount('products')
            ->with('products.productAttributes')
            ->paginate(9);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    // =========================
    // STORE
    // =========================
    public function store(StoreCategoryRequest $request)
    {
        $category = $this->categoryService->createCategory($request->validated());

        $this->logActivity(
            'Tambah Kategori: ' . $category->name,
            'Category',
            $category->id
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $category = $this->categoryService->getCategoryById($id);
        return view('categories.edit', compact('category'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        if (!$category) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak ditemukan');
        }

        $categoryName = $category->name;

        $this->categoryService->updateCategory($id, $request->validated());

        $this->logActivity(
            'Update Kategori: ' . $categoryName,
            'Category',
            $id
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    // =========================
    // DESTROY
    // =========================
    public function destroy($id)
    {
        $category = $this->categoryService->getCategoryById($id);

        if (!$category) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak ditemukan');
        }

        $categoryName = $category->name;

        $this->categoryService->deleteCategory($id);

        $this->logActivity(
            'Hapus Kategori: ' . $categoryName,
            'Category',
            $id
        );

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $categories = $this->categoryService->searchCategories($query);

        return view('categories.index', compact('categories'));
    }

    // =========================
    // HELPER LOG ACTIVITY
    // =========================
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