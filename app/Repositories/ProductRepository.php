<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function getBySku(string $sku)
    {
        return $this->model->where('sku', $sku)->first();
    }

    public function getByCategory($categoryId)
    {
        return $this->model->where('category_id', $categoryId)->get();
    }

    public function getLowStockProducts()
    {
        return $this->model
            ->whereRaw('current_stock <= minimum_stock')
            ->get();
    }

    public function getWithRelations($perPage = 15)
    {
        return $this->model
            ->with(['category', 'supplier'])
            ->paginate($perPage);
    }

    protected function getSearchableColumns(): array
    {
        return ['name', 'sku', 'description'];
    }
}