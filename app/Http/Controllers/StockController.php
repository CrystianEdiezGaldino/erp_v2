<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockMovement;
use App\Models\InventoryAdjustment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Ingredient::with(['supplier']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('low_stock')) {
            $query->lowStock();
        }

        $ingredients = $query->paginate(15);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $ingredients->items(),
                'pagination' => [
                    'current_page' => $ingredients->currentPage(),
                    'last_page' => $ingredients->lastPage(),
                    'per_page' => $ingredients->perPage(),
                    'total' => $ingredients->total(),
                ]
            ]);
        }

        return view('stock.index', compact('ingredients'));
    }

    public function movements(Request $request): View|JsonResponse
    {
        $query = StockMovement::with(['ingredient', 'user']);

        if ($request->filled('ingredient_id')) {
            $query->where('ingredient_id', $request->ingredient_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $movements->items(),
                'pagination' => [
                    'current_page' => $movements->currentPage(),
                    'last_page' => $movements->lastPage(),
                    'per_page' => $movements->perPage(),
                    'total' => $movements->total(),
                ]
            ]);
        }

        $ingredients = Ingredient::active()->get(['id', 'name']);
        return view('stock.movements', compact('movements', 'ingredients'));
    }

    public function adjustments(Request $request): View|JsonResponse
    {
        $query = InventoryAdjustment::with(['ingredient', 'user']);

        if ($request->filled('ingredient_id')) {
            $query->where('ingredient_id', $request->ingredient_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $adjustments = $query->orderBy('created_at', 'desc')->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $adjustments->items(),
                'pagination' => [
                    'current_page' => $adjustments->currentPage(),
                    'last_page' => $adjustments->lastPage(),
                    'per_page' => $adjustments->perPage(),
                    'total' => $adjustments->total(),
                ]
            ]);
        }

        $ingredients = Ingredient::active()->get(['id', 'name']);
        return view('stock.adjustments', compact('adjustments', 'ingredients'));
    }

    public function addStock(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|numeric|min:0.001',
            'unit_cost' => 'required|numeric|min:0',
            'reason' => 'required|string|in:' . implode(',', array_keys(StockMovement::getReasons())),
            'notes' => 'nullable|string|max:500'
        ]);

        DB::transaction(function () use ($validated) {
            $ingredient = Ingredient::findOrFail($validated['ingredient_id']);
            $stockBefore = $ingredient->current_stock;
            $stockAfter = $stockBefore + $validated['quantity'];
            $totalCost = $validated['quantity'] * $validated['unit_cost'];

            // Criar movimento de estoque
            StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => StockMovement::TYPE_IN,
                'reason' => $validated['reason'],
                'quantity' => $validated['quantity'],
                'unit_cost' => $validated['unit_cost'],
                'total_cost' => $totalCost,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'user_id' => Auth::id(),
                'notes' => $validated['notes'] ?? null
            ]);

            // Atualizar estoque do ingrediente
            $ingredient->update([
                'current_stock' => $stockAfter,
                'cost_per_unit' => $validated['unit_cost']
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Estoque adicionado com sucesso!']);
        }

        return redirect()->back()->with('success', 'Estoque adicionado com sucesso!');
    }

    public function removeStock(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|numeric|min:0.001',
            'reason' => 'required|string|in:' . implode(',', array_keys(StockMovement::getReasons())),
            'notes' => 'nullable|string|max:500'
        ]);

        $ingredient = Ingredient::findOrFail($validated['ingredient_id']);

        if ($ingredient->current_stock < $validated['quantity']) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Quantidade insuficiente em estoque.'
                ], 422);
            }

            return redirect()->back()
                ->with('error', 'Quantidade insuficiente em estoque.')
                ->withInput();
        }

        DB::transaction(function () use ($validated, $ingredient) {
            $stockBefore = $ingredient->current_stock;
            $stockAfter = $stockBefore - $validated['quantity'];
            $totalCost = $validated['quantity'] * $ingredient->cost_per_unit;

            // Criar movimento de estoque
            StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => StockMovement::TYPE_OUT,
                'reason' => $validated['reason'],
                'quantity' => $validated['quantity'],
                'unit_cost' => $ingredient->cost_per_unit,
                'total_cost' => $totalCost,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'user_id' => Auth::id(),
                'notes' => $validated['notes'] ?? null
            ]);

            // Atualizar estoque do ingrediente
            $ingredient->update(['current_stock' => $stockAfter]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Estoque removido com sucesso!']);
        }

        return redirect()->back()->with('success', 'Estoque removido com sucesso!');
    }

    public function adjustStock(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'new_quantity' => 'required|numeric|min:0',
            'reason' => 'required|string|in:' . implode(',', array_keys(InventoryAdjustment::getReasons())),
            'notes' => 'nullable|string|max:500'
        ]);

        DB::transaction(function () use ($validated) {
            $ingredient = Ingredient::findOrFail($validated['ingredient_id']);
            $quantityBefore = $ingredient->current_stock;
            $quantityAfter = $validated['new_quantity'];
            $difference = $quantityAfter - $quantityBefore;
            $type = $difference >= 0 ? InventoryAdjustment::TYPE_INCREASE : InventoryAdjustment::TYPE_DECREASE;
            $totalImpact = abs($difference) * $ingredient->cost_per_unit;

            // Criar ajuste de inventário
            InventoryAdjustment::create([
                'ingredient_id' => $ingredient->id,
                'type' => $type,
                'reason' => $validated['reason'],
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'difference' => $difference,
                'unit_cost' => $ingredient->cost_per_unit,
                'total_impact' => $totalImpact,
                'user_id' => Auth::id(),
                'notes' => $validated['notes'] ?? null
            ]);

            // Atualizar estoque do ingrediente
            $ingredient->update(['current_stock' => $quantityAfter]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Ajuste de estoque realizado com sucesso!']);
        }

        return redirect()->back()->with('success', 'Ajuste de estoque realizado com sucesso!');
    }

    public function lowStock(): JsonResponse
    {
        $ingredients = Ingredient::lowStock()->with('supplier')->get();

        return response()->json([
            'data' => $ingredients,
            'count' => $ingredients->count()
        ]);
    }

    public function stockReport(Request $request): JsonResponse
    {
        $query = Ingredient::with(['supplier']);

        if ($request->filled('category_id')) {
            // Se implementar categorias para ingredientes
            $query->where('category_id', $request->category_id);
        }

        $ingredients = $query->get()->map(function ($ingredient) {
            return [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'current_stock' => $ingredient->current_stock,
                'minimum_stock' => $ingredient->minimum_stock,
                'unit' => $ingredient->unit,
                'cost_per_unit' => $ingredient->cost_per_unit,
                'stock_value' => $ingredient->stock_value,
                'is_low_stock' => $ingredient->is_low_stock,
                'supplier' => $ingredient->supplier ? $ingredient->supplier->name : null
            ];
        });

        $totalValue = $ingredients->sum('stock_value');
        $lowStockCount = $ingredients->where('is_low_stock', true)->count();

        return response()->json([
            'data' => $ingredients,
            'summary' => [
                'total_items' => $ingredients->count(),
                'total_value' => $totalValue,
                'low_stock_count' => $lowStockCount
            ]
        ]);
    }
}
