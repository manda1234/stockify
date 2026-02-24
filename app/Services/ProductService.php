<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\DB;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts($perPage = 15)
    {
        return $this->productRepository->getWithRelations($perPage);
    }

    public function getProductById($id)
    {
        $product = $this->productRepository->getById($id);
        if ($product) {
            $product->load(['category', 'supplier', 'attributes']);
        }
        return $product;
    }

public function createProduct(array $data, array $attributes = [])
{
    return DB::transaction(function () use ($data, $attributes) {

        $product = $this->productRepository->create($data);

        $filteredAttributes = collect($attributes)
            ->filter(fn($attr) =>
                !empty($attr['name']) &&
                !empty($attr['value'])
            )
            ->values()
            ->toArray();

        if (!empty($filteredAttributes)) {
            $product->attributes()->createMany($filteredAttributes);
        }

        return $product->load(['category', 'supplier', 'attributes']);
    });
}


public function updateProduct($id, array $data, array $attributes = [])
{
    return DB::transaction(function () use ($id, $data, $attributes) {

        $product = $this->productRepository->update($id, $data);

        // Hapus lama
        $product->attributes()->delete();

        $filteredAttributes = collect($attributes)
            ->filter(fn($attr) =>
                !empty($attr['name']) &&
                !empty($attr['value'])
            )
            ->values()
            ->toArray();

        if (!empty($filteredAttributes)) {
            $product->attributes()->createMany($filteredAttributes);
        }

        return $product->load(['category', 'supplier', 'attributes']);
    });
}


    public function deleteProduct($id)
    {
        return $this->productRepository->delete($id);
    }

    public function searchProducts(string $query)
    {
        return $this->productRepository->search($query);
    }

    public function getProductBySku(string $sku)
    {
        return $this->productRepository->getBySku($sku);
    }

    public function getProductsByCategory($categoryId)
    {
        return $this->productRepository->getByCategory($categoryId);
    }

    public function getLowStockProducts()
    {
        return $this->productRepository->getLowStockProducts();
    }

    public function updateStock($productId, int $quantity, string $type)
    {
        $product = $this->getProductById($productId);

        if ($type === 'Masuk') {
            $product->current_stock += $quantity;
        } elseif ($type === 'Keluar') {
            if ($product->current_stock < $quantity) {
                throw new \Exception('Stok tidak mencukupi');
            }
            $product->current_stock -= $quantity;
        }

        $product->save();
        return $product;
    }
}