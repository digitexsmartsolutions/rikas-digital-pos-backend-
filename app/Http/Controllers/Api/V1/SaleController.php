<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Inventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::query()
            ->with(['items', 'cashier', 'customer'])
            ->where('cashier_id', auth()->id())
            ->orWhere('branch_id', auth()->user()->branch_id)
            ->paginate($request->get('per_page', 50));

        return response()->json([
            'success' => true,
            'data' => $sales,
        ]);
    }

    public function show($id)
    {
        $sale = Sale::findOrFail($id)
            ->load(['items.product', 'cashier', 'customer']);

        return response()->json([
            'success' => true,
            'data' => $sale,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,mpesa,card,bank_transfer',
            'customer_id' => 'nullable|exists:customers,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $subtotal = 0;
            $taxAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $taxAmount += $lineTotal * ($product->tax_rate / 100);
                $subtotal += $lineTotal;
            }

            $discountAmount = $validated['discount_amount'] ?? 0;
            $totalAmount = $subtotal + $taxAmount - $discountAmount;

            $sale = Sale::create([
                'sale_number' => 'SALE-' . Str::upper(Str::random(10)),
                'branch_id' => auth()->user()->branch_id,
                'cashier_id' => auth()->id(),
                'customer_id' => $validated['customer_id'] ?? null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
                'device_uuid' => $request->get('device_uuid'),
            ]);

            foreach ($validated['items'] as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['quantity'] * $item['unit_price'],
                ]);

                // Update inventory
                Inventory::where('product_id', $item['product_id'])
                    ->decrement('quantity', $item['quantity']);
            }

            return response()->json([
                'success' => true,
                'data' => $sale->load('items'),
                'message' => 'Sale created successfully',
            ], 201);
        });
    }

    public function refund($id)
    {
        $sale = Sale::findOrFail($id);

        DB::transaction(function () use ($sale) {
            $sale->update(['status' => 'refunded']);

            foreach ($sale->items as $item) {
                Inventory::where('product_id', $item->product_id)
                    ->increment('quantity', $item->quantity);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Sale refunded successfully',
        ]);
    }

    public function print($id)
    {
        $sale = Sale::findOrFail($id)->load('items.product', 'cashier');

        // Generate receipt format (ESC/POS compatible)
        $receipt = $this->generateReceipt($sale);

        return response()->json([
            'success' => true,
            'data' => [
                'receipt' => $receipt,
                'sale_id' => $sale->id,
            ],
        ]);
    }

    private function generateReceipt(Sale $sale)
    {
        return [
            'header' => 'RIKAS DIGITAL POS',
            'sale_number' => $sale->sale_number,
            'date' => $sale->created_at->format('Y-m-d H:i:s'),
            'items' => $sale->items->map(fn ($item) => [
                'product' => $item->product->name,
                'qty' => $item->quantity,
                'price' => $item->unit_price,
                'total' => $item->line_total,
            ]),
            'subtotal' => $sale->subtotal,
            'tax' => $sale->tax_amount,
            'discount' => $sale->discount_amount,
            'total' => $sale->total_amount,
            'payment_method' => $sale->payment_method,
            'cashier' => $sale->cashier->name,
        ];
    }
}
