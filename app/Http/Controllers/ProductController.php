<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Product::with(['category']);

        // Filtros
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }

        if ($request->filled('available')) {
            $query->where('available', $request->boolean('available'));
        }

        $products = $query->ordered()->paginate(15);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ]
            ]);
        }

        $categories = Category::active()->ordered()->get();
        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::active()->ordered()->get();
        $ingredients = Ingredient::active()->get();
        return view('products.create', compact('categories', 'ingredients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'sale_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'profit_margin' => 'nullable|numeric',
            'barcode' => 'nullable|string|max:255|unique:products',
            'sku' => 'nullable|string|max:255|unique:products',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'preparation_time' => 'nullable|integer|min:0',
            'available' => 'boolean',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'ingredients' => 'nullable|array',
            'ingredients.*.id' => 'required_with:ingredients|exists:ingredients,id',
            'ingredients.*.quantity' => 'required_with:ingredients|numeric|min:0'
        ]);

        // Upload da imagem
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);

        // Adicionar ingredientes se fornecidos
        if ($request->has('ingredients')) {
            foreach ($request->ingredients as $ingredient) {
                $product->compositions()->create([
                    'ingredient_id' => $ingredient['id'],
                    'quantity' => $ingredient['quantity'],
                    'cost' => 0 // Será calculado automaticamente
                ]);
            }
            $product->calculateCostPrice();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Produto criado com sucesso!',
                'data' => $product->load(['category', 'compositions.ingredient'])
            ], 201);
        }

        return redirect()->route('products.products.index')
            ->with('success', 'Produto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View|JsonResponse
    {
        $product->load(['category', 'compositions.ingredient']);

        if (request()->expectsJson()) {
            return response()->json([
                'data' => $product
            ]);
        }

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $categories = Category::active()->ordered()->get();
        $ingredients = Ingredient::active()->get();
        $product->load(['compositions.ingredient']);
        
        return view('products.edit', compact('product', 'categories', 'ingredients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'sale_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'profit_margin' => 'nullable|numeric',
            'barcode' => 'nullable|string|max:255|unique:products,barcode,' . $product->id,
            'sku' => 'nullable|string|max:255|unique:products,sku,' . $product->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'preparation_time' => 'nullable|integer|min:0',
            'available' => 'boolean',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'ingredients' => 'nullable|array',
            'ingredients.*.id' => 'required_with:ingredients|exists:ingredients,id',
            'ingredients.*.quantity' => 'required_with:ingredients|numeric|min:0'
        ]);

        // Upload da imagem
        if ($request->hasFile('image')) {
            // Deletar imagem anterior se existir
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        // Atualizar ingredientes se fornecidos
        if ($request->has('ingredients')) {
            $product->compositions()->delete();
            foreach ($request->ingredients as $ingredient) {
                $product->compositions()->create([
                    'ingredient_id' => $ingredient['id'],
                    'quantity' => $ingredient['quantity'],
                    'cost' => 0
                ]);
            }
            $product->calculateCostPrice();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Produto atualizado com sucesso!',
                'data' => $product->load(['category', 'compositions.ingredient'])
            ]);
        }

        return redirect()->route('products.products.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse|JsonResponse
    {
        // Deletar imagem se existir
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Deletar composições
        $product->compositions()->delete();
        
        $product->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Produto excluído com sucesso!'
            ]);
        }

        return redirect()->route('products.products.index')
            ->with('success', 'Produto excluído com sucesso!');
    }

    /**
     * Toggle product status
     */
    public function toggleStatus(Product $product): JsonResponse|RedirectResponse
    {
        $product->update(['active' => ! $product->active]);

        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json([
                'message' => 'Status do produto alterado com sucesso!',
                'active' => $product->active,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Status do produto alterado com sucesso!');
    }

    /**
     * Toggle product availability
     */
    public function toggleAvailability(Product $product): JsonResponse|RedirectResponse
    {
        $product->update(['available' => ! $product->available]);

        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json([
                'message' => 'Disponibilidade do produto alterada com sucesso!',
                'available' => $product->available,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Disponibilidade do produto alterada com sucesso!');
    }

    /**
     * Calculate product cost based on ingredients
     */
    public function calculateCost(Product $product): JsonResponse
    {
        $cost = $product->calculateCostPrice();

        return response()->json([
            'message' => 'Custo calculado com sucesso!',
            'cost_price' => $cost,
            'formatted_cost' => 'R$ ' . number_format($cost, 2, ',', '.')
        ]);
    }

    /**
     * Get products for select options
     */
    public function options(): JsonResponse
    {
        $products = Product::active()->available()->ordered()->get(['id', 'name', 'sale_price']);

        return response()->json([
            'data' => $products
        ]);
    }
}
