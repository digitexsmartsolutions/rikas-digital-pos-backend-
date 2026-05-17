<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Inventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $purchases = Purchase::query()
            ->with(['items', 'supplier', 'creator'])
            ->where('branch_id', auth()->user()->branch_id)
            ->paginate($request->get('per_page', 50));

        return response()->json([
            'success' => true,
            'data' => $purchases,
        ]);
    }

    public function show($id)
    {
        $purchase = Purchase::findOrFail($id)
            ->load(['items.product', 'supplier', 'creator']);

        return response()->json([
            'success' => true,
            'data' => $purchase,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $subtotal = 0;
            $taxAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                $lineTotal = $item['quantity'] * $item['unit_cost'];
                $taxAmount += $lineTotal * ($product->tax_rate / 100);
                $subtotal += $lineTotal;
            }

            $purchase = Purchase::create([
                'purchase_number' => 'PO-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
                'branch_id' => auth()->user()->branch_id,
                'supplier_id' => $validated['supplier_id'],
                'created_by' => auth()->id(),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'purchase_date' => $validated['purchase_date'],
                'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'completed',
            ]);

            foreach ($validated['items'] as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'line_total' => $item['quantity'] * $item['unit_cost'],
                ]);

                // Update inventory
                Inventory::updateOrCreate(
                    [
                        'product_id' => $item['product_id'],
                        'branch_id' => auth()->user()->branch_id,
                    ],
                    ['quantity' => DB::raw('quantity + ' . $item['quantity'])]
                );
            }

            return response()->json([
                'success' => true,
                'data' => $purchase->load('items'),
                'message' => 'Purchase created successfully',
            ], 201);
        });
    }
}
