<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Role::query()->withCount('users');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('display_name', 'like', "%{$s}%");
            });
        }

        if ($request->has('active') && $request->active !== '' && $request->active !== null) {
            $query->where('active', $request->boolean('active'));
        }

        $roles = $query->orderBy('name')->paginate(15)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($roles);
        }

        return view('system.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissionsGrouped = Permission::active()
            ->orderBy('module')
            ->orderBy('name')
            ->get()
            ->groupBy('module');

        return view('system.roles.create', compact('permissionsGrouped'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name|regex:/^[a-z0-9_]+$/',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ], [
            'name.regex' => 'Use apenas letras minúsculas, números e underscore (ex.: gerente_loja).',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'display_name' => $validated['display_name'],
            'description' => $validated['description'] ?? null,
            'active' => $request->has('active'),
        ]);

        $this->syncPermissions($role, $request->input('permissions', []));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Papel criado.', 'role' => $role->load('permissions')], 201);
        }

        return redirect()->route('system.roles.index')
            ->with('success', 'Papel criado com sucesso.');
    }

    public function show(Role $role): View|JsonResponse
    {
        $role->load(['permissions' => function ($q) {
            $q->orderBy('module')->orderBy('name');
        }]);
        $role->loadCount('users');

        if (request()->expectsJson()) {
            return response()->json($role);
        }

        return view('system.roles.show', compact('role'));
    }

    public function edit(Role $role): View
    {
        $role->load('permissions');
        $selectedIds = $role->permissions->pluck('id')->all();

        $permissionsGrouped = Permission::active()
            ->orderBy('module')
            ->orderBy('name')
            ->get()
            ->groupBy('module');

        return view('system.roles.edit', compact('role', 'permissionsGrouped', 'selectedIds'));
    }

    public function update(Request $request, Role $role): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|regex:/^[a-z0-9_]+$/|unique:roles,name,'.$role->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ], [
            'name.regex' => 'Use apenas letras minúsculas, números e underscore (ex.: gerente_loja).',
        ]);

        $role->update([
            'name' => $validated['name'],
            'display_name' => $validated['display_name'],
            'description' => $validated['description'] ?? null,
            'active' => $request->has('active'),
        ]);

        $this->syncPermissions($role, $request->input('permissions', []));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Papel atualizado.', 'role' => $role->load('permissions')]);
        }

        return redirect()->route('system.roles.index')
            ->with('success', 'Papel atualizado com sucesso.');
    }

    public function destroy(Request $request, Role $role): RedirectResponse|JsonResponse
    {
        if ($role->name === 'admin') {
            $msg = 'O papel administrador não pode ser excluído.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return redirect()->route('system.roles.index')->with('error', $msg);
        }

        if ($role->users()->count() > 0) {
            $msg = 'Não é possível excluir um papel que possui usuários vinculados.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return redirect()->route('system.roles.index')->with('error', $msg);
        }

        $role->permissions()->detach();
        $role->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Papel excluído.']);
        }

        return redirect()->route('system.roles.index')
            ->with('success', 'Papel excluído com sucesso.');
    }

    public function toggleStatus(Role $role): JsonResponse|RedirectResponse
    {
        if ($role->name === 'admin') {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'O papel administrador não pode ser desativado.'], 422);
            }

            return redirect()->back()->with('error', 'O papel administrador não pode ser desativado.');
        }

        $role->update(['active' => ! $role->active]);

        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status do papel alterado.',
                'active' => $role->active,
            ]);
        }

        return redirect()->back()->with('success', 'Status do papel alterado.');
    }

    private function syncPermissions(Role $role, array $permissionIds): void
    {
        $permissionIds = array_unique(array_map('intval', $permissionIds));
        $sync = [];
        foreach ($permissionIds as $id) {
            $sync[$id] = [
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
                'active' => true,
            ];
        }
        $role->permissions()->sync($sync);
    }
}
