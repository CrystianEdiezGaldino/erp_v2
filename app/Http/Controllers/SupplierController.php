<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('company_name', 'like', '%' . $request->search . '%')
                  ->orWhere('cnpj', 'like', '%' . $request->search . '%')
                  ->orWhere('cpf', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }

        $suppliers = $query->paginate(15);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $suppliers->items(),
                'pagination' => [
                    'current_page' => $suppliers->currentPage(),
                    'last_page' => $suppliers->lastPage(),
                    'per_page' => $suppliers->perPage(),
                    'total' => $suppliers->total(),
                ]
            ]);
        }

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        return view('suppliers.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'cnpj' => 'nullable|string|max:18|unique:suppliers',
            'cpf' => 'nullable|string|max:14|unique:suppliers',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:2',
            'zip_code' => 'nullable|string|max:10',
            'notes' => 'nullable|string',
            'active' => 'boolean'
        ]);

        // Validação customizada para CNPJ ou CPF
        if (empty($validated['cnpj']) && empty($validated['cpf'])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'É necessário informar CNPJ ou CPF.',
                    'errors' => ['cnpj' => ['É necessário informar CNPJ ou CPF.']]
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['cnpj' => 'É necessário informar CNPJ ou CPF.'])
                ->withInput();
        }

        $supplier = Supplier::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Fornecedor criado com sucesso!',
                'data' => $supplier
            ], 201);
        }

        return redirect()->route('suppliers.suppliers.index')
            ->with('success', 'Fornecedor criado com sucesso!');
    }

    public function show(Supplier $supplier): View|JsonResponse
    {
        $supplier->load(['ingredients' => function ($query) {
            $query->active()->take(10);
        }]);

        if (request()->expectsJson()) {
            return response()->json(['data' => $supplier]);
        }

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'cnpj' => 'nullable|string|max:18|unique:suppliers,cnpj,' . $supplier->id,
            'cpf' => 'nullable|string|max:14|unique:suppliers,cpf,' . $supplier->id,
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:2',
            'zip_code' => 'nullable|string|max:10',
            'notes' => 'nullable|string',
            'active' => 'boolean'
        ]);

        // Validação customizada para CNPJ ou CPF
        if (empty($validated['cnpj']) && empty($validated['cpf'])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'É necessário informar CNPJ ou CPF.',
                    'errors' => ['cnpj' => ['É necessário informar CNPJ ou CPF.']]
                ], 422);
            }

            return redirect()->back()
                ->withErrors(['cnpj' => 'É necessário informar CNPJ ou CPF.'])
                ->withInput();
        }

        $supplier->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Fornecedor atualizado com sucesso!',
                'data' => $supplier
            ]);
        }

        return redirect()->route('suppliers.suppliers.index')
            ->with('success', 'Fornecedor atualizado com sucesso!');
    }

    public function destroy(Supplier $supplier): RedirectResponse|JsonResponse
    {
        // Verificar se há ingredientes associados
        if ($supplier->ingredients()->count() > 0) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Não é possível excluir um fornecedor que possui ingredientes cadastrados.'
                ], 422);
            }

            return redirect()->route('suppliers.suppliers.index')
                ->with('error', 'Não é possível excluir um fornecedor que possui ingredientes cadastrados.');
        }

        $supplier->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Fornecedor excluído com sucesso!']);
        }

        return redirect()->route('suppliers.suppliers.index')
            ->with('success', 'Fornecedor excluído com sucesso!');
    }

    public function toggleStatus(Supplier $supplier): JsonResponse
    {
        $supplier->update(['active' => !$supplier->active]);

        return response()->json([
            'success' => true,
            'message' => 'Status do fornecedor alterado com sucesso!',
            'active' => $supplier->active,
        ]);
    }

    public function options(): JsonResponse
    {
        $suppliers = Supplier::active()->get(['id', 'name', 'company_name']);

        return response()->json(['data' => $suppliers]);
    }
}
