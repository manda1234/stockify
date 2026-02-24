<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use Illuminate\Http\Request;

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
        // Admin dan Manajer Gudang bisa mengakses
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

    public function store(StoreSupplierRequest $request)
    {
        $this->supplierService->createSupplier($request->validated());

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan');
    }

    public function show($id)
    {
        // Admin dan Manajer Gudang bisa mengakses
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

    public function update(UpdateSupplierRequest $request, $id)
    {
        $this->supplierService->updateSupplier($id, $request->validated());

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->supplierService->deleteSupplier($id);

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
