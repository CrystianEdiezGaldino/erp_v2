<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class IngredientController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Ingredient::with(['supplier']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('low_stock')) {
            $query->lowStock();
        }

        if ($request->filled('perishable')) {
            $query->where('perishable', $request->boolean('perishable'));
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

        $suppliers = Supplier::active()->get();
        return view('ingredients.index', compact('ingredients', 'suppliers'));
    }

    public function create(): View
    {
        $suppliers = Supplier::active()->get();
        return view('ingredients.create', compact('suppliers'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'current_stock' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date|after:today',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'barcode' => 'nullable|string|max:255|unique:ingredients',
            'perishable' => 'boolean',
            'active' => 'boolean'
        ]);

        $ingredient = Ingredient::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Ingrediente criado com sucesso!',
                'data' => $ingredient->load('supplier')
            ], 201);
        }

        return redirect()->route('ingredients.ingredients.index')
            ->with('success', 'Ingrediente criado com sucesso!');
    }

    public function show(Ingredient $ingredient): View|JsonResponse
    {
        $ingredient->load(['supplier', 'stockMovements' => function ($query) {
            $query->recent()->take(10);
        }]);

        if (request()->expectsJson()) {
            return response()->json(['data' => $ingredient]);
        }

        return view('ingredients.show', compact('ingredient'));
    }

    public function edit(Ingredient $ingredient): View
    {
        $suppliers = Supplier::active()->get();
        return view('ingredients.edit', compact('ingredient', 'suppliers'));
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:20',
            'current_stock' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date|after:today',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'barcode' => 'nullable|string|max:255|unique:ingredients,barcode,' . $ingredient->id,
            'perishable' => 'boolean',
            'active' => 'boolean'
        ]);

        $ingredient->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Ingrediente atualizado com sucesso!',
                'data' => $ingredient->load('supplier')
            ]);
        }

        return redirect()->route('ingredients.ingredients.index')
            ->with('success', 'Ingrediente atualizado com sucesso!');
    }

    public function toggleStatus(Ingredient $ingredient): JsonResponse|RedirectResponse
    {
        $ingredient->update(['active' => ! $ingredient->active]);

        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status do ingrediente alterado com sucesso!',
                'active' => $ingredient->active,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Status do ingrediente alterado com sucesso!');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse|JsonResponse
    {
        // Verificar se há composições de produtos associadas
        if ($ingredient->productCompositions()->count() > 0) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Não é possível excluir um ingrediente que está sendo usado em produtos.'
                ], 422);
            }

            return redirect()->route('ingredients.ingredients.index')
                ->with('error', 'Não é possível excluir um ingrediente que está sendo usado em produtos.');
        }

        $ingredient->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Ingrediente excluído com sucesso!']);
        }

        return redirect()->route('ingredients.ingredients.index')
            ->with('success', 'Ingrediente excluído com sucesso!');
    }

    public function lowStock(): JsonResponse
    {
        $ingredients = Ingredient::lowStock()->with('supplier')->get();

        return response()->json([
            'data' => $ingredients,
            'count' => $ingredients->count()
        ]);
    }

    public function expiringSoon(Request $request): JsonResponse
    {
        $days = $request->get('days', 7);
        $ingredients = Ingredient::expiringSoon($days)->with('supplier')->get();

        return response()->json([
            'data' => $ingredients,
            'count' => $ingredients->count()
        ]);
    }

    public function options(): JsonResponse
    {
        $ingredients = Ingredient::active()->get(['id', 'name', 'unit', 'current_stock']);

        return response()->json(['data' => $ingredients]);
    }
}
