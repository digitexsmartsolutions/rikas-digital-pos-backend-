<?php

namespace App\Services;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function getDailySalesReport($branchId, $date = null): array
    {
        $date = $date ? Carbon::parse($date) : today();

        $sales = Sale::where('branch_id', $branchId)
            ->whereDate('created_at', $date)
            ->get();

        return [
            'total_sales' => $sales->count(),
            'total_revenue' => $sales->sum('total_amount'),
            'total_discount' => $sales->sum('discount_amount'),
            'total_tax' => $sales->sum('tax_amount'),
            'payment_breakdown' => $sales->groupBy('payment_method')
                ->map(fn ($group) => [
                    'count' => $group->count(),
                    'amount' => $group->sum('total_amount'),
                ]),
        ];
    }

    public function getMonthlySalesReport($branchId, $month = null, $year = null): array
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        $sales = Sale::where('branch_id', $branchId)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        return [
            'month' => $month,
            'year' => $year,
            'total_sales' => $sales->count(),
            'total_revenue' => $sales->sum('total_amount'),
            'average_transaction' => $sales->count() > 0 ? $sales->sum('total_amount') / $sales->count() : 0,
            'daily_breakdown' => $sales->groupByDay()->map(fn ($group) => [
                'date' => $group->first()->created_at->toDateString(),
                'sales' => $group->count(),
                'revenue' => $group->sum('total_amount'),
            ]),
        ];
    }

    public function getTopProducts($branchId, $limit = 10): Collection
    {
        return \App\Models\SaleItem::whereHas('sale', fn ($q) => $q->where('branch_id', $branchId))
            ->groupBy('product_id')
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(line_total) as total_revenue')
            ->orderByDesc('total_qty')
            ->limit($limit)
            ->with('product')
            ->get();
    }
}
