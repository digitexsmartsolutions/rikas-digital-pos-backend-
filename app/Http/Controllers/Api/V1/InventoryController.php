<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Inventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $inventory = Inventory::query()
            ->with(['product', 'branch'])
            ->where('branch_id', auth()->user()->branch_id)
            ->paginate($request->get('per_page', 50));

        return response()->json([
            'success' => true,
            'data' => $inventory,
        ]);
    }

    public function sync(Request $request)
    {
        $validated = $request->validate([
            'device_uuid' => 'required|string',
            'inventories' => 'required|array',
        ]);

        foreach ($validated['inventories'] as $inv) {
            Inventory::updateOrCreate(
                [
                    'product_id' => $inv['product_id'],
                    'branch_id' => auth()->user()->branch_id,
                ],
                [
                    'quantity' => $inv['quantity'],
                    'last_recount_at' => now(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Inventory synced successfully',
        ]);
    }
}
