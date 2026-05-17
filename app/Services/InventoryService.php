<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Support\Collection;

class InventoryService
{
    public function getLowStockProducts($branchId): Collection
    {
        return Inventory::where('branch_id', $branchId)
            ->lowStock()
            ->with('product')
            ->get();
    }

    public function getStockValuation($branchId): float
    {
        return Inventory::where('branch_id', $branchId)
            ->with('product')
            ->get()
            ->sum(fn ($inv) => $inv->quantity * $inv->product->purchase_price);
    }

    public function updateStock(int $productId, int $branchId, int $quantity, string $type = 'in')
    {
        $inventory = Inventory::firstOrCreate(
            ['product_id' => $productId, 'branch_id' => $branchId],
            ['quantity' => 0]
        );

        if ($type === 'in') {
            $inventory->increment('quantity', $quantity);
        } else {
            $inventory->decrement('quantity', $quantity);
        }

        return $inventory;
    }
}
