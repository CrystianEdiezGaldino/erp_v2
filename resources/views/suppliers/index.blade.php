@extends('layouts.app')

@section('title', 'Fornecedores')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="bi bi-truck me-2"></i>
            Fornecedores
        </h4>
        <a href="{{ route('suppliers.suppliers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Novo Fornecedor
        </a>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('suppliers.suppliers.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nome, email ou telefone...">
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Todos</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Ativo</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="city" class="form-label">Cidade</label>
                    <select class="form-select" id="city" name="city">
                        <option value="">Todas</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="state" class="form-label">Estado</label>
                    <select class="form-select" id="state" name="state">
                        <option value="">Todos</option>
                        @foreach($states as $state)
                            <option value="{{ $state }}" {{ request('state') === $state ? 'selected' : '' }}>
                                {{ $state }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <label for="per_page" class="form-label">Por página</label>
                    <select class="form-select" id="per_page" name="per_page">
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Fornecedores -->
    <div class="card">
        <div class="card-body">
            @if($suppliers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Fornecedor</th>
                                <th>Contato</th>
                                <th>Localização</th>
                                <th>Ingredientes</th>
                                <th>Status</th>
                                <th width="150">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suppliers as $supplier)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $supplier->name }}</strong>
                                            @if($supplier->company_name && $supplier->company_name !== $supplier->name)
                                                <br><small class="text-muted">{{ $supplier->company_name }}</small>
                                            @endif
                                            @if($supplier->cnpj)
                                                <br><small class="text-muted">CNPJ: {{ $supplier->cnpj }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            @if($supplier->email)
                                                <div><i class="bi bi-envelope me-1"></i> {{ $supplier->email }}</div>
                                            @endif
                                            @if($supplier->phone)
                                                <div><i class="bi bi-telephone me-1"></i> {{ $supplier->phone }}</div>
                                            @endif
                                            @if($supplier->whatsapp && $supplier->whatsapp !== $supplier->phone)
                                                <div><i class="bi bi-whatsapp me-1"></i> {{ $supplier->whatsapp }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($supplier->city || $supplier->state)
                                            <div>
                                                @if($supplier->city){{ $supplier->city }}@endif
                                                @if($supplier->city && $supplier->state), @endif
                                                @if($supplier->state){{ $supplier->state }}@endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $supplier->ingredients_count ?? 0 }} ingrediente(s)
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $supplier->is_active ? 'success' : 'danger' }}">
                                            {{ $supplier->is_active ? 'Ativo' : 'Inativo' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('suppliers.suppliers.show', $supplier) }}" 
                                               class="btn btn-outline-info" title="Visualizar">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('suppliers.suppliers.edit', $supplier) }}" 
                                               class="btn btn-outline-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if($supplier->phone || $supplier->whatsapp)
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $supplier->whatsapp ?: $supplier->phone) }}" 
                                                   target="_blank" class="btn btn-outline-success" title="WhatsApp">
                                                    <i class="bi bi-whatsapp"></i>
                                                </a>
                                            @endif
                                            <button type="button" 
                                                    class="btn btn-outline-{{ $supplier->is_active ? 'warning' : 'success' }}" 
                                                    title="{{ $supplier->is_active ? 'Desativar' : 'Ativar' }}"
                                                    onclick="toggleStatus('{{ route('suppliers.suppliers.toggle-status', $supplier) }}')">
                                                <i class="bi bi-{{ $supplier->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    title="Excluir"
                                                    onclick="deleteSupplier('{{ route('suppliers.suppliers.destroy', $supplier) }}', '{{ $supplier->name }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Mostrando {{ $suppliers->firstItem() }} a {{ $suppliers->lastItem() }} 
                        de {{ $suppliers->total() }} fornecedores
                    </div>
                    {{ $suppliers->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-truck display-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">Nenhum fornecedor encontrado</h5>
                    <p class="text-muted">Comece criando seu primeiro fornecedor.</p>
                    <a href="{{ route('suppliers.suppliers.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Criar Primeiro Fornecedor
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Estatísticas Rápidas -->
@if($suppliers->count() > 0)
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary">{{ $totalSuppliers }}</h5>
                <p class="card-text text-muted">Total de Fornecedores</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">{{ $activeSuppliers }}</h5>
                <p class="card-text text-muted">Fornecedores Ativos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-info">{{ $suppliersWithIngredients }}</h5>
                <p class="card-text text-muted">Com Ingredientes</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-warning">{{ $totalIngredients }}</h5>
                <p class="card-text text-muted">Total de Ingredientes</p>
            </div>
        </div>
    </div>
</div>
@endif

<script>
function toggleStatus(url) {
    if (confirm('Tem certeza que deseja alterar o status deste fornecedor?')) {
        fetch(url, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao alterar status do fornecedor');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao alterar status do fornecedor');
        });
    }
}

function deleteSupplier(url, name) {
    if (confirm(`Tem certeza que deseja excluir o fornecedor "${name}"? Esta ação não pode ser desfeita.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection