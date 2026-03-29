@extends('layouts.app')

@section('title', 'Ingredientes')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="bi bi-basket me-2"></i>
            Ingredientes
        </h4>
        <a href="{{ route('ingredients.ingredients.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Novo Ingrediente
        </a>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('ingredients.ingredients.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nome ou descrição...">
                </div>
                <div class="col-md-2">
                    <label for="supplier_id" class="form-label">Fornecedor</label>
                    <select class="form-select" id="supplier_id" name="supplier_id">
                        <option value="">Todos</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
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
                    <label for="stock_status" class="form-label">Estoque</label>
                    <select class="form-select" id="stock_status" name="stock_status">
                        <option value="">Todos</option>
                        <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Estoque Baixo</option>
                        <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Sem Estoque</option>
                        <option value="expiring" {{ request('stock_status') === 'expiring' ? 'selected' : '' }}>Vencendo</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">Por página</label>
                    <select class="form-select" id="per_page" name="per_page">
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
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

    <!-- Alertas de Estoque -->
    @if($lowStockCount > 0 || $expiringCount > 0)
    <div class="row mb-4">
        @if($lowStockCount > 0)
        <div class="col-md-6">
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>{{ $lowStockCount }}</strong> ingrediente(s) com estoque baixo.
                <a href="{{ route('ingredients.ingredients.index', ['stock_status' => 'low']) }}" class="alert-link">Ver todos</a>
            </div>
        </div>
        @endif
        @if($expiringCount > 0)
        <div class="col-md-6">
            <div class="alert alert-danger">
                <i class="bi bi-calendar-x me-2"></i>
                <strong>{{ $expiringCount }}</strong> ingrediente(s) vencendo em breve.
                <a href="{{ route('ingredients.ingredients.index', ['stock_status' => 'expiring']) }}" class="alert-link">Ver todos</a>
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Lista de Ingredientes -->
    <div class="card">
        <div class="card-body">
            @if($ingredients->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Fornecedor</th>
                                <th>Unidade</th>
                                <th>Estoque Atual</th>
                                <th>Estoque Mín.</th>
                                <th>Custo Unit.</th>
                                <th>Validade</th>
                                <th>Status</th>
                                <th width="150">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ingredients as $ingredient)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $ingredient->name }}</strong>
                                            @if($ingredient->description)
                                                <br><small class="text-muted">{{ Str::limit($ingredient->description, 50) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($ingredient->supplier)
                                            <span class="badge bg-secondary">{{ $ingredient->supplier->name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $ingredient->unit }}</td>
                                    <td>
                                        @if($ingredient->current_stock <= 0)
                                            <span class="badge bg-danger">{{ number_format($ingredient->current_stock, 3, ',', '.') }}</span>
                                        @elseif($ingredient->current_stock <= $ingredient->minimum_stock)
                                            <span class="badge bg-warning text-dark">{{ number_format($ingredient->current_stock, 3, ',', '.') }}</span>
                                        @else
                                            <span class="badge bg-success">{{ number_format($ingredient->current_stock, 3, ',', '.') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($ingredient->minimum_stock, 3, ',', '.') }}</td>
                                    <td>R$ {{ number_format($ingredient->cost_per_unit, 2, ',', '.') }}</td>
                                    <td>
                                        @if($ingredient->expiry_date)
                                            @php
                                                $expiryDate = \Carbon\Carbon::parse($ingredient->expiry_date);
                                                $daysToExpiry = $expiryDate->diffInDays(now(), false);
                                            @endphp
                                            @if($daysToExpiry > 0)
                                                <span class="badge bg-danger">Vencido</span>
                                            @elseif($daysToExpiry > -7)
                                                <span class="badge bg-warning text-dark">{{ $expiryDate->format('d/m/Y') }}</span>
                                            @else
                                                <span class="text-muted">{{ $expiryDate->format('d/m/Y') }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $ingredient->is_active ? 'success' : 'danger' }}">
                                            {{ $ingredient->is_active ? 'Ativo' : 'Inativo' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('ingredients.ingredients.show', $ingredient) }}" 
                                               class="btn btn-outline-info" title="Visualizar">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('ingredients.ingredients.edit', $ingredient) }}" 
                                               class="btn btn-outline-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-{{ $ingredient->is_active ? 'warning' : 'success' }}" 
                                                    title="{{ $ingredient->is_active ? 'Desativar' : 'Ativar' }}"
                                                    onclick="toggleStatus('{{ route('ingredients.ingredients.toggle-status', $ingredient) }}')">
                                                <i class="bi bi-{{ $ingredient->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    title="Excluir"
                                                    onclick="deleteIngredient('{{ route('ingredients.ingredients.destroy', $ingredient) }}', '{{ $ingredient->name }}')">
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
                        Mostrando {{ $ingredients->firstItem() }} a {{ $ingredients->lastItem() }} 
                        de {{ $ingredients->total() }} ingredientes
                    </div>
                    {{ $ingredients->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-basket display-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">Nenhum ingrediente encontrado</h5>
                    <p class="text-muted">Comece criando seu primeiro ingrediente.</p>
                    <a href="{{ route('ingredients.ingredients.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Criar Primeiro Ingrediente
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleStatus(url) {
    if (confirm('Tem certeza que deseja alterar o status deste ingrediente?')) {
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
                alert('Erro ao alterar status do ingrediente');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao alterar status do ingrediente');
        });
    }
}

function deleteIngredient(url, name) {
    if (confirm(`Tem certeza que deseja excluir o ingrediente "${name}"? Esta ação não pode ser desfeita.`)) {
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