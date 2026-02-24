<?php

namespace App\Services;

use App\Repositories\SupplierRepository;

class SupplierService
{
    protected $supplierRepository;

    public function __construct(SupplierRepository $supplierRepository)
    {
        $this->supplierRepository = $supplierRepository;
    }

    public function getAllSuppliers($perPage = 15)
    {
        return $this->supplierRepository->getAll($perPage);
    }

    public function getSupplierById($id)
    {
        return $this->supplierRepository->getById($id);
    }

    public function createSupplier(array $data)
    {
        return $this->supplierRepository->create($data);
    }

    public function updateSupplier($id, array $data)
    {
        return $this->supplierRepository->update($id, $data);
    }

    public function deleteSupplier($id)
    {
        return $this->supplierRepository->delete($id);
    }

    public function searchSuppliers(string $query)
    {
        return $this->supplierRepository->search($query);
    }
}