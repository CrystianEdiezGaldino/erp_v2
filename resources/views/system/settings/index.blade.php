@extends('layouts.app')

@section('title', 'Configurações')

@section('content')
<div class="container-fluid page-shell">
    <div class="page-shell-header mb-4">
        <h4 class="mb-1">
            <i data-lucide="settings" class="w-5 h-5 me-2 align-text-bottom"></i>
            Configurações do sistema
        </h4>
        <p class="text-muted mb-0">Preferências gerais e atalhos administrativos.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Aplicação</h5>
                    <p class="text-muted small">Nome e ambiente vêm do arquivo <code>.env</code>.</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><strong>Nome:</strong> {{ config('app.name') }}</li>
                        <li class="mb-2"><strong>Ambiente:</strong> <span class="badge bg-secondary">{{ config('app.env') }}</span></li>
                        <li><strong>URL:</strong> {{ config('app.url') }}</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Administração</h5>
                    <p class="text-muted small">Gerencie usuários, papéis e permissões.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('system.users.index') }}" class="btn btn-outline-primary text-start">
                            <i data-lucide="users" class="w-4 h-4 me-2"></i> Usuários
                        </a>
                        <a href="{{ route('system.roles.index') }}" class="btn btn-outline-primary text-start">
                            <i data-lucide="shield" class="w-4 h-4 me-2"></i> Papéis e permissões
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
