@extends('layouts.app')

@section('title', 'Visualizar Usuário')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="bi bi-person me-2"></i>
            Visualizar Usuário
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('system.users.edit', $user) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="{{ route('system.users.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informações Pessoais</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Nome Completo</label>
                            <p class="fw-bold">{{ $user->name }}</p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Email</label>
                            <p class="fw-bold">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">CPF</label>
                            <p class="fw-bold">{{ $user->cpf ?? 'Não informado' }}</p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Telefone</label>
                            <p class="fw-bold">{{ $user->phone ?? 'Não informado' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Data de Nascimento</label>
                            <p class="fw-bold">
                                {{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : 'Não informado' }}
                            </p>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Data de Contratação</label>
                            <p class="fw-bold">
                                {{ $user->hire_date ? \Carbon\Carbon::parse($user->hire_date)->format('d/m/Y') : 'Não informado' }}
                            </p>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Salário</label>
                            <p class="fw-bold">
                                {{ $user->salary ? 'R$ ' . number_format($user->salary, 2, ',', '.') : 'Não informado' }}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Status</label>
                            <p>
                                @if($user->active)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Ativo
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i> Inativo
                                    </span>
                                @endif
                            </p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Data de Cadastro</label>
                            <p class="fw-bold">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Papéis e Permissões</h5>
                </div>
                <div class="card-body">
                    @if($user->roles->count() > 0)
                        <div class="row">
                            @foreach($user->roles as $role)
                                <div class="col-md-6 mb-3">
                                    <div class="card border-primary">
                                        <div class="card-body p-3">
                                            <h6 class="card-title mb-2">
                                                <i class="bi bi-shield-check text-primary"></i>
                                                {{ $role->display_name }}
                                            </h6>
                                            <p class="card-text text-muted small mb-2">{{ $role->description }}</p>
                                            
                                            @if($role->permissions->count() > 0)
                                                <div class="mt-2">
                                                    <small class="text-muted">Permissões:</small>
                                                    <div class="mt-1">
                                                        @foreach($role->permissions as $permission)
                                                            <span class="badge bg-light text-dark me-1 mb-1">
                                                                {{ $permission->display_name }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Este usuário não possui papéis atribuídos.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Ações</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('system.users.edit', $user) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Editar Usuário
                        </a>
                        
                        @if($user->active)
                            <form method="POST" action="{{ route('system.users.destroy', $user) }}" 
                                  onsubmit="return confirm('Tem certeza que deseja desativar este usuário?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-person-x"></i> Desativar Usuário
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('system.users.activate', $user) }}">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-person-check"></i> Ativar Usuário
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Informações do Sistema</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small">ID do Usuário</label>
                        <p class="mb-0">{{ $user->id }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small">Criado em</label>
                        <p class="mb-0">{{ $user->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    
                    <div class="mb-0">
                        <label class="form-label text-muted small">Última atualização</label>
                        <p class="mb-0">{{ $user->updated_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection