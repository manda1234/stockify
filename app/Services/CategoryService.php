<?php

namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService
{
    protected $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function getAllCategories($perPage = 15)
    {
        return $this->categoryRepository->getAll($perPage);
    }

    public function getCategoryById($id)
    {
        return $this->categoryRepository->getById($id);
    }

    public function createCategory(array $data)
    {
        $attributes = $data['attributes'] ?? [];
        unset($data['attributes']);

        $category = $this->categoryRepository->create($data);

        if (!empty($attributes)) {
            foreach ($attributes as $attrName) {
                if (!empty($attrName)) {
                    $category->attributes()->create([
                        'name' => $attrName,
                        'category_id' => $category->id,
                        'product_id' => null, // Sekarang sudah aman karena sudah nullable
                        'value' => null,
                    ]);
                }
            }
        }
        return $category;
    }

    public function updateCategory($id, array $data)
    {
        return $this->categoryRepository->update($id, $data);
    }

    public function deleteCategory($id)
    {
        return $this->categoryRepository->delete($id);
    }

    public function searchCategories(string $query)
    {
        return $this->categoryRepository->search($query);
    }
}
