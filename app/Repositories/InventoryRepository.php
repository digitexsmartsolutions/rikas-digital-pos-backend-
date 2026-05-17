<?php

namespace App\Repositories;

use App\Models\Inventory;

class InventoryRepository
{
    public function getByBranch($branchId)
    {
        return Inventory::where('branch_id', $branchId)
            ->with(['product'])
            ->get();
    }

    public function getLowStock($branchId)
    {
        return Inventory::where('branch_id', $branchId)
            ->lowStock()
            ->with(['product'])
            ->get();
    }

    public function getProductQuantity($productId, $branchId): int
    {
        return Inventory::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->value('quantity') ?? 0;
    }

    public function updateQuantity($productId, $branchId, $quantity): Inventory
    {
        return Inventory::updateOrCreate(
            ['product_id' => $productId, 'branch_id' => $branchId],
            ['quantity' => $quantity]
        );
    }
}
