<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    protected $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        $this->supplierService = $supplierService;
        $this->middleware('auth');

        // Hanya Admin yang bisa tambah, edit, update, hapus
        $this->middleware('admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        if (!in_array(auth()->user()->role, ['Admin', 'Manajer Gudang'])) {
            abort(403, 'Hanya Admin dan Manajer Gudang yang dapat mengakses');
        }

        $suppliers = $this->supplierService->getAllSuppliers();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    // =========================
    // STORE
    // =========================
    public function store(StoreSupplierRequest $request)
    {
        $supplier = $this->supplierService->createSupplier($request->validated());

        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Tambah Supplier: ' . $supplier->name,
                'reference_type' => 'Supplier',
                'reference_id' => $supplier->id,
            ]);
        }

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan');
    }

    public function show($id)
    {
        if (!in_array(auth()->user()->role, ['Admin', 'Manajer Gudang'])) {
            abort(403, 'Hanya Admin dan Manajer Gudang yang dapat mengakses');
        }

        $supplier = $this->supplierService->getSupplierById($id);
        return view('suppliers.show', compact('supplier'));
    }

    public function edit($id)
    {
        return view('suppliers.edit', [
            'supplier' => $this->supplierService->getSupplierById($id)
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(UpdateSupplierRequest $request, $id)
    {
        $supplier = $this->supplierService->getSupplierById($id);

        if (!$supplier) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Supplier tidak ditemukan');
        }

        $supplierName = $supplier->name;

        $this->supplierService->updateSupplier($id, $request->validated());

        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Update Supplier: ' . $supplierName,
                'reference_type' => 'Supplier',
                'reference_id' => $id,
            ]);
        }

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui');
    }

    // =========================
    // DESTROY
    // =========================
    public function destroy($id)
    {
        $supplier = $this->supplierService->getSupplierById($id);

        if (!$supplier) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Supplier tidak ditemukan');
        }

        $supplierName = $supplier->name;

        $this->supplierService->deleteSupplier($id);

        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Hapus Supplier: ' . $supplierName,
                'reference_type' => 'Supplier',
                'reference_id' => $id,
            ]);
        }

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $suppliers = $this->supplierService->searchSuppliers($query);

        return view('suppliers.index', compact('suppliers'));
    }
}