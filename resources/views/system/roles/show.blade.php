@extends('layouts.app')

@section('title', $role->display_name)

@section('content')
<div class="container-fluid page-shell">
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-1">{{ $role->display_name }}</h4>
            <p class="text-muted mb-0"><code>{{ $role->name }}</code>
                @if($role->active)
                    <span class="badge bg-success ms-2">Ativo</span>
                @else
                    <span class="badge bg-danger ms-2">Inativo</span>
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('system.roles.index') }}" class="btn btn-outline-secondary">Voltar</a>
            <a href="{{ route('system.roles.edit', $role) }}" class="btn btn-primary">Editar</a>
        </div>
    </div>

    @if($role->description)
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small">Descrição</h6>
                <p class="mb-0">{{ $role->description }}</p>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small">Usuários com este papel</h6>
                    <p class="display-6 mb-0">{{ $role->users_count }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Permissões ({{ $role->permissions->count() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($role->permissions->groupBy('module') as $module => $perms)
                        <h6 class="text-primary {{ $loop->first ? 'mt-0' : 'mt-3' }}">{{ $module }}</h6>
                        <ul class="list-unstyled small mb-0">
                            @foreach($perms as $perm)
                                <li class="mb-1"><i class="bi bi-check2 text-success me-1"></i> {{ $perm->display_name }}</li>
                            @endforeach
                        </ul>
                    @empty
                        <p class="text-muted mb-0">Nenhuma permissão atribuída.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
