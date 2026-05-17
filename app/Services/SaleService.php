<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Inventory;
use Illuminate\Support\Str;
use DB;

class SaleService
{
    public function createSale(array $data)
    {
        return DB::transaction(function () use ($data) {
            $subtotal = 0;
            $taxAmount = 0;

            foreach ($data['items'] as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $taxAmount += $lineTotal * ($product->tax_rate / 100);
                $subtotal += $lineTotal;
            }

            $discountAmount = $data['discount_amount'] ?? 0;
            $totalAmount = $subtotal + $taxAmount - $discountAmount;

            $sale = Sale::create([
                'sale_number' => $this->generateSaleNumber(),
                'branch_id' => $data['branch_id'],
                'cashier_id' => $data['cashier_id'],
                'customer_id' => $data['customer_id'] ?? null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $data['payment_method'],
                'status' => 'completed',
                'notes' => $data['notes'] ?? null,
                'device_uuid' => $data['device_uuid'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['quantity'] * $item['unit_price'],
                ]);

                Inventory::where('product_id', $item['product_id'])
                    ->decrement('quantity', $item['quantity']);
            }

            return $sale->load('items', 'payments');
        });
    }

    public function refundSale(Sale $sale)
    {
        return DB::transaction(function () use ($sale) {
            $sale->update(['status' => 'refunded']);

            foreach ($sale->items as $item) {
                Inventory::where('product_id', $item->product_id)
                    ->increment('quantity', $item->quantity);
            }

            return $sale;
        });
    }

    private function generateSaleNumber(): string
    {
        return 'SALE-' . date('Ymd') . '-' . Str::padLeft(Sale::whereDate('created_at', today())->count() + 1, 5, '0');
    }
}
