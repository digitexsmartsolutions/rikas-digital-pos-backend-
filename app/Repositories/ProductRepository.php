<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Pagination\Paginator;

class ProductRepository
{
    public function getAll($perPage = 50): Paginator
    {
        return Product::active()
            ->with(['category', 'brand', 'inventory'])
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function getById($id): ?Product
    {
        return Product::with(['category', 'brand', 'inventory'])->findOrFail($id);
    }

    public function getByBarcode(string $barcode): ?Product
    {
        return Product::active()
            ->byBarcode($barcode)
            ->with(['category', 'brand', 'inventory'])
            ->first();
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update($id, array $data): bool
    {
        return Product::findOrFail($id)->update($data);
    }

    public function getByCategory($categoryId, $perPage = 50): Paginator
    {
        return Product::active()
            ->byCategory($categoryId)
            ->with(['brand', 'inventory'])
            ->paginate($perPage);
    }
}
