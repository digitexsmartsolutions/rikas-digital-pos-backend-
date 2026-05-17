<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::query()
            ->with(['category', 'creator', 'approver'])
            ->where('branch_id', auth()->user()->branch_id)
            ->paginate($request->get('per_page', 50));

        return response()->json([
            'success' => true,
            'data' => $expenses,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
            'expense_date' => 'required|date',
        ]);

        $expense = Expense::create([
            'expense_number' => 'EXP-' . Str::upper(Str::random(10)),
            'branch_id' => auth()->user()->branch_id,
            'category_id' => $validated['category_id'],
            'created_by' => auth()->id(),
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'expense_date' => $validated['expense_date'],
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'data' => $expense,
            'message' => 'Expense created successfully',
        ], 201);
    }
}
