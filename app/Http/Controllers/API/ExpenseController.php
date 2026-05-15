<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExpenseController extends Controller
{
    /**
     * List all expenses for the authenticated user.
     * Supports optional filters: ?category=Food
     *                            ?start_date=2026-05-01&end_date=2026-05-31
     *
     * GET /api/expenses
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = $request->user()
                         ->expenses()
                         ->orderBy('expense_date', 'desc');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }

        return ExpenseResource::collection($query->get());
    }

    /**
     * Create a new expense for the authenticated user.
     *
     * POST /api/expenses
     */
    public function store(StoreExpenseRequest $request): JsonResponse
    {
        $expense = $request->user()->expenses()->create($request->validated());

        return response()->json([
            'message' => 'Expense created successfully.',
            'expense' => new ExpenseResource($expense),
        ], 201);
    }

    /**
     * Update an existing expense (only if it belongs to the authenticated user).
     *
     * PUT /api/expenses/{id}
     */
    public function update(UpdateExpenseRequest $request, int $id): JsonResponse
    {
        $expense = $request->user()->expenses()->findOrFail($id);

        $expense->update($request->validated());

        return response()->json([
            'message' => 'Expense updated successfully.',
            'expense' => new ExpenseResource($expense),
        ]);
    }

    /**
     * Delete an expense (only if it belongs to the authenticated user).
     *
     * DELETE /api/expenses/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $expense = $request->user()->expenses()->findOrFail($id);

        $expense->delete();

        return response()->json([
            'message' => 'Expense deleted successfully.',
        ]);
    }

    /**
     * Return total spending for the current month.
     *
     * GET /api/monthly-total
     */
    public function monthlyTotal(Request $request): JsonResponse
    {
        $now   = now();
        $total = $request->user()
                         ->expenses()
                         ->whereYear('expense_date', $now->year)
                         ->whereMonth('expense_date', $now->month)
                         ->sum('amount');

        return response()->json([
            'month'          => $now->format('F'),   // e.g. "May"
            'year'           => $now->year,
            'total_spending' => (float) $total,
        ]);
    }
}