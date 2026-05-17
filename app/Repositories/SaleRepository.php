<?php

namespace App\Repositories;

use App\Models\Sale;
use Illuminate\Pagination\Paginator;

class SaleRepository
{
    public function getAll($branchId, $perPage = 50): Paginator
    {
        return Sale::where('branch_id', $branchId)
            ->with(['items', 'cashier', 'customer'])
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function getById($id): ?Sale
    {
        return Sale::with(['items.product', 'cashier', 'customer'])->findOrFail($id);
    }

    public function create(array $data): Sale
    {
        return Sale::create($data);
    }

    public function update($id, array $data): bool
    {
        return Sale::findOrFail($id)->update($data);
    }

    public function getBySaleNumber(string $saleNumber): ?Sale
    {
        return Sale::where('sale_number', $saleNumber)->first();
    }
}
