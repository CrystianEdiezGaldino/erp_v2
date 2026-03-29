@extends('layouts.app')

@section('title', 'Ingrediente: ' . $ingredient->name)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="bi bi-basket me-2"></i>
            {{ $ingredient->name }}
            <span class="badge bg-{{ $ingredient->is_active ? 'success' : 'danger' }} ms-2">
                {{ $ingredient->is_active ? 'Ativo' : 'Inativo' }}
            </span>
        </h4>
        <div>
            <a href="{{ route('ingredients.ingredients.edit', $ingredient) }}" class="btn btn-primary me-2">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="{{ route('ingredients.ingredients.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informações Principais -->
        <div class="col-lg-8">
            <!-- Detalhes Básicos -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informações Básicas</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Nome</h6>
                            <p class="mb-3">{{ $ingredient->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Fornecedor</h6>
                            <p class="mb-3">
                                @if($ingredient->supplier)
                                    <a href="{{ route('suppliers.suppliers.show', $ingredient->supplier) }}" class="text-decoration-none">
                                        {{ $ingredient->supplier->name }}
                                    </a>
                                @else
                                    <span class="text-muted">Não informado</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($ingredient->description)
                    <div class="mb-3">
                        <h6 class="text-muted">Descrição</h6>
                        <p class="mb-0">{{ $ingredient->description }}</p>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-3">
                            <h6 class="text-muted">Unidade</h6>
                            <p class="mb-3">{{ $ingredient->unit }}</p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Custo por Unidade</h6>
                            <p class="mb-3">R$ {{ number_format($ingredient->cost_per_unit, 2, ',', '.') }}</p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Ordem de Exibição</h6>
                            <p class="mb-3">{{ $ingredient->sort_order }}</p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Status</h6>
                            <p class="mb-3">
                                <span class="badge bg-{{ $ingredient->is_active ? 'success' : 'danger' }}">
                                    {{ $ingredient->is_active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Criado em</h6>
                            <p class="mb-3">{{ $ingredient->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Última atualização</h6>
                            <p class="mb-3">{{ $ingredient->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações de Estoque -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Controle de Estoque</h5>
                    <a href="{{ route('stock.movements.create', ['ingredient_id' => $ingredient->id]) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus"></i> Nova Movimentação
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-muted mb-1">Estoque Atual</h6>
                                <h4 class="mb-0 text-{{ $ingredient->current_stock <= 0 ? 'danger' : ($ingredient->current_stock <= $ingredient->minimum_stock ? 'warning' : 'success') }}">
                                    {{ number_format($ingredient->current_stock, 3, ',', '.') }}
                                </h4>
                                <small class="text-muted">{{ $ingredient->unit }}</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-muted mb-1">Estoque Mínimo</h6>
                                <h4 class="mb-0">{{ number_format($ingredient->minimum_stock, 3, ',', '.') }}</h4>
                                <small class="text-muted">{{ $ingredient->unit }}</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-muted mb-1">Valor Total</h6>
                                <h4 class="mb-0">R$ {{ number_format($ingredient->current_stock * $ingredient->cost_per_unit, 2, ',', '.') }}</h4>
                                <small class="text-muted">em estoque</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-muted mb-1">Validade</h6>
                                @if($ingredient->expiry_date)
                                    @php
                                        $expiryDate = \Carbon\Carbon::parse($ingredient->expiry_date);
                                        $daysToExpiry = $expiryDate->diffInDays(now(), false);
                                    @endphp
                                    <h5 class="mb-0 text-{{ $daysToExpiry > 0 ? 'danger' : ($daysToExpiry > -7 ? 'warning' : 'success') }}">
                                        {{ $expiryDate->format('d/m/Y') }}
                                    </h5>
                                    <small class="text-muted">
                                        @if($daysToExpiry > 0)
                                            Vencido há {{ $daysToExpiry }} dias
                                        @elseif($daysToExpiry > -7)
                                            Vence em {{ abs($daysToExpiry) }} dias
                                        @else
                                            {{ abs($daysToExpiry) }} dias restantes
                                        @endif
                                    </small>
                                @else
                                    <h5 class="mb-0 text-muted">-</h5>
                                    <small class="text-muted">Não informado</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Alertas de Estoque -->
                    @if($ingredient->current_stock <= 0)
                        <div class="alert alert-danger mt-3">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Estoque Zerado!</strong> Este ingrediente está sem estoque.
                        </div>
                    @elseif($ingredient->current_stock <= $ingredient->minimum_stock)
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Estoque Baixo!</strong> Este ingrediente está abaixo do estoque mínimo.
                        </div>
                    @endif

                    @if($ingredient->expiry_date)
                        @php
                            $daysToExpiry = \Carbon\Carbon::parse($ingredient->expiry_date)->diffInDays(now(), false);
                        @endphp
                        @if($daysToExpiry > 0)
                            <div class="alert alert-danger mt-3">
                                <i class="bi bi-calendar-x me-2"></i>
                                <strong>Produto Vencido!</strong> Este ingrediente venceu há {{ $daysToExpiry }} dias.
                            </div>
                        @elseif($daysToExpiry > -7)
                            <div class="alert alert-warning mt-3">
                                <i class="bi bi-calendar-event me-2"></i>
                                <strong>Vencimento Próximo!</strong> Este ingrediente vence em {{ abs($daysToExpiry) }} dias.
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Produtos que Utilizam este Ingrediente -->
            @if($ingredient->productCompositions && $ingredient->productCompositions->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Produtos que Utilizam este Ingrediente ({{ $ingredient->productCompositions->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Quantidade</th>
                                    <th>Custo por Produto</th>
                                    <th>Pode Produzir</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ingredient->productCompositions->take(10) as $composition)
                                    @php
                                        $canProduce = $ingredient->current_stock >= $composition->quantity;
                                        $maxProduction = $ingredient->current_stock > 0 ? floor($ingredient->current_stock / $composition->quantity) : 0;
                                        $costPerProduct = $composition->quantity * $ingredient->cost_per_unit;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $composition->product->name }}</strong>
                                                <br><small class="text-muted">{{ $composition->product->category->name ?? 'Sem categoria' }}</small>
                                            </div>
                                        </td>
                                        <td>{{ number_format($composition->quantity, 3, ',', '.') }} {{ $ingredient->unit }}</td>
                                        <td>R$ {{ number_format($costPerProduct, 2, ',', '.') }}</td>
                                        <td>
                                            @if($canProduce)
                                                <span class="badge bg-success">{{ $maxProduction }}x</span>
                                            @else
                                                <span class="badge bg-danger">Não</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('products.products.show', $composition->product) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($ingredient->productCompositions->count() > 10)
                        <div class="text-center mt-3">
                            <small class="text-muted">Mostrando 10 de {{ $ingredient->productCompositions->count() }} produtos</small>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Histórico de Movimentações -->
            @if($ingredient->stockMovements && $ingredient->stockMovements->count() > 0)
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Últimas Movimentações</h5>
                    <a href="{{ route('stock.movements', ['ingredient_id' => $ingredient->id]) }}" class="btn btn-sm btn-outline-primary">
                        Ver Todas
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                    <th>Quantidade</th>
                                    <th>Saldo</th>
                                    <th>Motivo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ingredient->stockMovements->take(10) as $movement)
                                <tr>
                                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $movement->type === 'in' ? 'success' : 'danger' }}">
                                            {{ $movement->type === 'in' ? 'Entrada' : 'Saída' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $movement->type === 'in' ? '+' : '-' }}{{ number_format($movement->quantity, 3, ',', '.') }} {{ $ingredient->unit }}
                                    </td>
                                    <td>{{ number_format($movement->balance_after, 3, ',', '.') }} {{ $ingredient->unit }}</td>
                                    <td>{{ $movement->reason ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Imagem -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Imagem</h5>
                </div>
                <div class="card-body text-center">
                    @if($ingredient->image)
                        <img src="{{ asset('storage/' . $ingredient->image) }}" class="img-fluid rounded" style="max-height: 300px;">
                    @else
                        <div class="p-5 bg-light rounded">
                            <i class="bi bi-image display-1 text-muted"></i>
                            <p class="text-muted mt-2">Nenhuma imagem</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ações Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('ingredients.ingredients.edit', $ingredient) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Editar Ingrediente
                        </a>
                        <button type="button" class="btn btn-outline-{{ $ingredient->is_active ? 'warning' : 'success' }}" 
                                onclick="toggleStatus('{{ route('ingredients.ingredients.toggle-status', $ingredient) }}')">
                            <i class="bi bi-{{ $ingredient->is_active ? 'pause' : 'play' }}"></i> 
                            {{ $ingredient->is_active ? 'Desativar' : 'Ativar' }}
                        </button>
                        <a href="{{ route('stock.movements.create', ['ingredient_id' => $ingredient->id]) }}" class="btn btn-outline-info">
                            <i class="bi bi-arrow-up-down"></i> Movimentar Estoque
                        </a>
                        <button type="button" class="btn btn-outline-danger" 
                                onclick="deleteIngredient('{{ route('ingredients.ingredients.destroy', $ingredient) }}', '{{ $ingredient->name }}')">
                            <i class="bi bi-trash"></i> Excluir
                        </button>
                    </div>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Estatísticas</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <h6 class="text-muted mb-1">Produtos Utilizando</h6>
                            <h3 class="mb-0 text-primary">{{ $ingredient->productCompositions->count() }}</h3>
                        </div>
                        <div class="col-6">
                            <div class="border-end">
                                <h6 class="text-muted mb-1">Movimentações</h6>
                                <h4 class="mb-0">{{ $ingredient->stockMovements->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="text-muted mb-1">Valor Estoque</h6>
                            <h4 class="mb-0">R$ {{ number_format($ingredient->current_stock * $ingredient->cost_per_unit, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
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
    if (confirm(`Tem certeza que deseja excluir o ingrediente "${name}"? Esta ação não pode ser desfeita e pode afetar produtos que utilizam este ingrediente.`)) {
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