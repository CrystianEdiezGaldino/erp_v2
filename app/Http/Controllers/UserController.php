<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with(['roles']);

        // Filtro por status ativo
        if ($request->has('active')) {
            $query->where('active', $request->boolean('active'));
        }

        // Filtro por papel
        if ($request->has('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        // Busca por nome ou email
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15);
        $roles = Role::all();

        // Se for uma requisição AJAX, retorna JSON
        if ($request->expectsJson()) {
            return response()->json($users);
        }

        // Caso contrário, retorna a view
        return view('system.users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('system.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'cpf' => 'nullable|string|max:14|unique:users',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'active' => 'boolean',
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'cpf' => $request->cpf,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'hire_date' => $request->hire_date,
            'salary' => $request->salary,
            'active' => $request->boolean('active', true),
        ]);

        // Atribuir papéis
        if ($request->has('roles')) {
            $user->roles()->attach($request->roles, [
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
                'active' => true,
            ]);
        }

        // Se for requisição AJAX, retorna JSON
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Usuário criado com sucesso',
                'user' => $user->load('roles')
            ], 201);
        }

        // Caso contrário, redireciona com mensagem
        return redirect()->route('system.users.index')
            ->with('success', '✅ Usuário criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('roles.permissions');
        return view('system.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('system.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'cpf' => ['nullable', 'string', 'max:14', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'active' => 'boolean',
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'cpf' => $request->cpf,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'hire_date' => $request->hire_date,
            'salary' => $request->salary,
            'active' => $request->boolean('active', true),
        ]);

        // Atualizar papéis
        if ($request->has('roles')) {
            $user->roles()->sync(collect($request->roles)->mapWithKeys(function ($roleId) {
                return [$roleId => [
                    'assigned_at' => now(),
                    'assigned_by' => auth()->id(),
                    'active' => true,
                ]];
            }));
        }

        // Se for requisição AJAX, retorna JSON
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Usuário atualizado com sucesso',
                'user' => $user->load('roles')
            ]);
        }

        // Caso contrário, redireciona com mensagem
        return redirect()->route('system.users.index')
            ->with('success', '✅ Usuário atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        // Desativar ao invés de deletar
        $user->update(['active' => false]);

        // Se for requisição AJAX, retorna JSON
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Usuário desativado com sucesso'
            ]);
        }

        // Caso contrário, redireciona com mensagem
        return redirect()->route('system.users.index')
            ->with('success', '✅ Usuário desativado com sucesso!');
    }

    /**
     * Reativar usuário
     */
    public function activate(Request $request, User $user)
    {
        $user->update(['active' => true]);

        // Se for requisição AJAX, retorna JSON
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Usuário reativado com sucesso'
            ]);
        }

        // Caso contrário, redireciona com mensagem
        return redirect()->route('system.users.index')
            ->with('success', '✅ Usuário reativado com sucesso!');
    }
}
