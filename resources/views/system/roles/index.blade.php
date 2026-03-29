@extends('layouts.app')

@section('title', 'Papéis e permissões')

@section('content')
<div class="container-fluid page-shell">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">
                <i class="bi bi-shield-lock me-2"></i>
                Papéis e permissões
            </h4>
            <p class="text-muted small mb-0 mt-1">Defina o que cada tipo de usuário pode fazer no sistema.</p>
        </div>
        <a href="{{ route('system.roles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Novo papel
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('system.roles.index') }}" class="row g-3">
                <div class="col-md-5">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}"
                           placeholder="Nome interno ou nome de exibição...">
                </div>
                <div class="col-md-3">
                    <label for="active" class="form-label">Status</label>
                    <select class="form-select" id="active" name="active">
                        <option value="">Todos</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Ativo</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filtrar</button>
                    <a href="{{ route('system.roles.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Lista de papéis</h5>
        </div>
        <div class="card-body">
            @if($roles->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Exibição</th>
                                <th>Usuários</th>
                                <th>Status</th>
                                <th width="200">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                                <tr>
                                    <td><code>{{ $role->name }}</code></td>
                                    <td>{{ $role->display_name }}</td>
                                    <td><span class="badge bg-secondary">{{ $role->users_count }}</span></td>
                                    <td>
                                        @if($role->active)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-danger">Inativo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('system.roles.show', $role) }}" class="btn btn-outline-info" title="Ver">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('system.roles.edit', $role) }}" class="btn btn-outline-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if($role->name !== 'admin')
                                                <form action="{{ route('system.roles.toggle-status', $role) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline-{{ $role->active ? 'warning' : 'success' }}"
                                                            title="{{ $role->active ? 'Desativar' : 'Ativar' }}">
                                                        <i class="bi bi-{{ $role->active ? 'pause' : 'play' }}"></i>
                                                    </button>
                                                </form>
                                                @if($role->users_count === 0)
                                                    <form action="{{ route('system.roles.destroy', $role) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Excluir este papel?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Excluir">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $roles->links() }}</div>
            @else
                <p class="text-muted mb-0">Nenhum papel encontrado.</p>
            @endif
        </div>
    </div>
</div>
@endsection
