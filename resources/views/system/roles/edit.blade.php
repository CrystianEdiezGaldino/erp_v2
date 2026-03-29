@extends('layouts.app')

@section('title', 'Editar '.$role->display_name)

@section('content')
<div class="container-fluid page-shell">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i> Editar papel</h4>
        <a href="{{ route('system.roles.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </div>

    <form method="POST" action="{{ route('system.roles.update', $role) }}">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Dados do papel</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome interno <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                   value="{{ old('name', $role->name) }}" required pattern="[a-z0-9_]+"
                                   {{ $role->name === 'admin' ? 'readonly' : '' }}>
                            @if($role->name === 'admin')
                                <div class="form-text">O identificador do administrador não pode ser alterado.</div>
                            @else
                                <div class="form-text">Apenas minúsculas, números e underscore.</div>
                            @endif
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="display_name" class="form-label">Nome de exibição <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('display_name') is-invalid @enderror" id="display_name" name="display_name"
                                   value="{{ old('display_name', $role->display_name) }}" required>
                            @error('display_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Descrição</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $role->description) }}</textarea>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="active" id="active" value="1"
                                   {{ old('active', $role->active) ? 'checked' : '' }}
                                   {{ $role->name === 'admin' ? 'disabled' : '' }}>
                            <label class="form-check-label" for="active">Papel ativo</label>
                            @if($role->name === 'admin')
                                <input type="hidden" name="active" value="1">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">Permissões</div>
                    <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
                        @include('system.roles._permission_fields', [
                            'permissionsGrouped' => $permissionsGrouped,
                            'selectedIds' => old('permissions', $selectedIds),
                        ])
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Atualizar papel</button>
            <a href="{{ route('system.roles.show', $role) }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
