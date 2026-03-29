<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Category::query();

        // Filtros
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }

        $categories = $query->ordered()->paginate(15);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $categories->items(),
                'pagination' => [
                    'current_page' => $categories->currentPage(),
                    'last_page' => $categories->lastPage(),
                    'per_page' => $categories->perPage(),
                    'total' => $categories->total(),
                ]
            ]);
        }

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $category = Category::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Categoria criada com sucesso!',
                'data' => $category
            ], 201);
        }

        return redirect()->route('products.categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): View|JsonResponse
    {
        $category->load(['products' => function ($query) {
            $query->active()->take(10);
        }]);

        if (request()->expectsJson()) {
            return response()->json([
                'data' => $category
            ]);
        }

        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $category->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Categoria atualizada com sucesso!',
                'data' => $category
            ]);
        }

        return redirect()->route('products.categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse|JsonResponse
    {
        // Verificar se há produtos associados
        if ($category->products()->count() > 0) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Não é possível excluir uma categoria que possui produtos associados.'
                ], 422);
            }

            return redirect()->route('products.categories.index')
                ->with('error', 'Não é possível excluir uma categoria que possui produtos associados.');
        }

        $category->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Categoria excluída com sucesso!'
            ]);
        }

        return redirect()->route('products.categories.index')
            ->with('success', 'Categoria excluída com sucesso!');
    }

    /**
     * Toggle category status
     */
    public function toggleStatus(Category $category): JsonResponse|RedirectResponse
    {
        $category->update(['active' => ! $category->active]);

        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json([
                'message' => 'Status da categoria alterado com sucesso!',
                'active' => $category->active,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Status da categoria alterado com sucesso!');
    }

    /**
     * Get categories for select options
     */
    public function options(): JsonResponse
    {
        $categories = Category::active()->ordered()->get(['id', 'name', 'color']);

        return response()->json([
            'data' => $categories
        ]);
    }
}
