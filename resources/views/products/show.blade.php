@extends('layouts.app')

@section('title', 'Visualizar Produto')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-eye me-2"></i>
                        {{ $product->name }}
                    </h5>
                    <div>
                        <a href="{{ route('products.products.edit', $product) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <button type="button" class="btn btn-outline-{{ $product->is_active ? 'warning' : 'success' }} btn-sm" 
                                onclick="toggleStatus('{{ route('products.products.toggle-status', $product) }}')">
                            <i class="bi bi-{{ $product->is_active ? 'pause' : 'play' }}"></i>
                            {{ $product->is_active ? 'Desativar' : 'Ativar' }}
                        </button>
                        <button type="button" class="btn btn-outline-{{ $product->is_available ? 'secondary' : 'info' }} btn-sm" 
                                onclick="toggleAvailability('{{ route('products.products.toggle-availability', $product) }}')">
                            <i class="bi bi-{{ $product->is_available ? 'eye-slash' : 'eye' }}"></i>
                            {{ $product->is_available ? 'Indisponível' : 'Disponível' }}
                        </button>
                        <a href="{{ route('products.products.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Informações Básicas -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Informações Básicas</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td class="fw-bold" width="40%">Nome:</td>
                                    <td>{{ $product->name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Categoria:</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $product->category->name }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">SKU:</td>
                                    <td>{{ $product->sku ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Código de Barras:</td>
                                    <td>{{ $product->barcode ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tempo de Preparo:</td>
                                    <td>{{ $product->preparation_time ? $product->preparation_time . ' min' : '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Status e Configurações</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td class="fw-bold" width="40%">Status:</td>
                                    <td>
                                        <span class="badge bg-{{ $product->is_active ? 'success' : 'danger' }}">
                                            {{ $product->is_active ? 'Ativo' : 'Inativo' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Disponibilidade:</td>
                                    <td>
                                        <span class="badge bg-{{ $product->is_available ? 'info' : 'secondary' }}">
                                            {{ $product->is_available ? 'Disponível' : 'Indisponível' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Ordem de Exibição:</td>
                                    <td>{{ $product->sort_order ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Criado em:</td>
                                    <td>{{ $product->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Atualizado em:</td>
                                    <td>{{ $product->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Descrição -->
                    @if($product->description)
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Descrição</h6>
                        <p class="text-muted">{{ $product->description }}</p>
                    </div>
                    @endif

                    <!-- Preços e Custos -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-muted mb-3">Informações Financeiras</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="text-success mb-1">R$ {{ number_format($product->sale_price, 2, ',', '.') }}</h5>
                                            <small class="text-muted">Preço de Venda</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="text-warning mb-1">R$ {{ number_format($product->cost_price ?: 0, 2, ',', '.') }}</h5>
                                            <small class="text-muted">Preço de Custo</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="text-info mb-1">{{ number_format($product->profit_margin ?: 0, 2, ',', '.') }}%</h5>
                                            <small class="text-muted">Margem de Lucro</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5 class="text-primary mb-1">R$ {{ number_format(($product->sale_price - ($product->cost_price ?: 0)), 2, ',', '.') }}</h5>
                                            <small class="text-muted">Lucro Unitário</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ingredientes/Composição -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="text-muted mb-0">Composição do Produto</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="calculateCost()">
                                <i class="bi bi-calculator"></i> Recalcular Custo
                            </button>
                        </div>
                        
                        @if($product->compositions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Ingrediente</th>
                                            <th>Quantidade</th>
                                            <th>Unidade</th>
                                            <th>Custo Unit.</th>
                                            <th>Custo Total</th>
                                            <th>Estoque</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $totalCost = 0; @endphp
                                        @foreach($product->compositions as $composition)
                                            @php 
                                                $itemCost = $composition->quantity * $composition->cost;
                                                $totalCost += $itemCost;
                                            @endphp
                                            <tr>
                                                <td>
                                                    <strong>{{ $composition->ingredient->name }}</strong>
                                                    @if($composition->ingredient->description)
                                                        <br><small class="text-muted">{{ $composition->ingredient->description }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ number_format($composition->quantity, 3, ',', '.') }}</td>
                                                <td>{{ $composition->ingredient->unit }}</td>
                                                <td>R$ {{ number_format($composition->cost, 2, ',', '.') }}</td>
                                                <td>R$ {{ number_format($itemCost, 2, ',', '.') }}</td>
                                                <td>
                                                    @if($composition->ingredient->current_stock <= $composition->ingredient->minimum_stock)
                                                        <span class="badge bg-danger">
                                                            {{ number_format($composition->ingredient->current_stock, 3, ',', '.') }}
                                                        </span>
                                                    @elseif($composition->ingredient->current_stock <= ($composition->ingredient->minimum_stock * 1.5))
                                                        <span class="badge bg-warning">
                                                            {{ number_format($composition->ingredient->current_stock, 3, ',', '.') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            {{ number_format($composition->ingredient->current_stock, 3, ',', '.') }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="4">Total do Custo:</th>
                                            <th>R$ {{ number_format($totalCost, 2, ',', '.') }}</th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                Este produto não possui ingredientes cadastrados.
                                <a href="{{ route('products.products.edit', $product) }}" class="alert-link">Clique aqui para adicionar ingredientes</a>.
                            </div>
                        @endif
                    </div>

                    <!-- Análise de Produção -->
                    @if($product->compositions->count() > 0)
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Análise de Produção</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <h6 class="card-title text-info">
                                            <i class="bi bi-check-circle me-2"></i>
                                            Pode Produzir
                                        </h6>
                                        @php
                                            $canProduce = true;
                                            $minProduction = PHP_INT_MAX;
                                            foreach($product->compositions as $composition) {
                                                if($composition->ingredient->current_stock < $composition->quantity) {
                                                    $canProduce = false;
                                                    break;
                                                }
                                                $possibleUnits = floor($composition->ingredient->current_stock / $composition->quantity);
                                                $minProduction = min($minProduction, $possibleUnits);
                                            }
                                        @endphp
                                        @if($canProduce && $minProduction > 0)
                                            <p class="text-success mb-0">
                                                <strong>Sim</strong> - Até {{ $minProduction }} unidades
                                            </p>
                                        @else
                                            <p class="text-danger mb-0">
                                                <strong>Não</strong> - Ingredientes insuficientes
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-body">
                                        <h6 class="card-title text-warning">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            Ingredientes em Falta
                                        </h6>
                                        @php
                                            $missingIngredients = $product->compositions->filter(function($composition) {
                                                return $composition->ingredient->current_stock < $composition->quantity;
                                            });
                                        @endphp
                                        @if($missingIngredients->count() > 0)
                                            <ul class="list-unstyled mb-0">
                                                @foreach($missingIngredients as $composition)
                                                    <li class="text-danger">
                                                        <small>{{ $composition->ingredient->name }}</small>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="text-success mb-0">Todos os ingredientes disponíveis</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Imagem do Produto -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-image me-2"></i>
                        Imagem do Produto
                    </h6>
                </div>
                <div class="card-body text-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="img-fluid rounded mb-3" 
                             style="max-height: 300px;">
                        <div>
                            <a href="{{ asset('storage/' . $product->image) }}" 
                               target="_blank" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-arrows-fullscreen"></i> Ver em Tamanho Real
                            </a>
                        </div>
                    @else
                        <img src="https://via.placeholder.com/300x300?text=Sem+Imagem" 
                             alt="Sem imagem" 
                             class="img-fluid rounded mb-3">
                        <p class="text-muted">Nenhuma imagem cadastrada</p>
                        <a href="{{ route('products.products.edit', $product) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-plus"></i> Adicionar Imagem
                        </a>
                    @endif
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-lightning me-2"></i>
                        Ações Rápidas
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('products.products.edit', $product) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i> Editar Produto
                        </a>
                        <button type="button" class="btn btn-outline-info" onclick="duplicateProduct()">
                            <i class="bi bi-files"></i> Duplicar Produto
                        </button>
                        <button type="button" class="btn btn-outline-success" onclick="calculateCost()">
                            <i class="bi bi-calculator"></i> Recalcular Custo
                        </button>
                        <hr>
                        <button type="button" class="btn btn-outline-danger" onclick="deleteProduct()">
                            <i class="bi bi-trash"></i> Excluir Produto
                        </button>
                    </div>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i>
                        Estatísticas
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="text-primary">0</h5>
                            <small class="text-muted">Vendas (Mês)</small>
                        </div>
                        <div class="col-6">
                            <h5 class="text-success">R$ 0,00</h5>
                            <small class="text-muted">Receita (Mês)</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="text-info">0</h5>
                            <small class="text-muted">Total Vendas</small>
                        </div>
                        <div class="col-6">
                            <h5 class="text-warning">R$ 0,00</h5>
                            <small class="text-muted">Total Receita</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(url) {
    if (confirm('Tem certeza que deseja alterar o status deste produto?')) {
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao alterar status do produto');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao alterar status do produto');
        });
    }
}

function toggleAvailability(url) {
    if (confirm('Tem certeza que deseja alterar a disponibilidade deste produto?')) {
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao alterar disponibilidade do produto');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao alterar disponibilidade do produto');
        });
    }
}

function calculateCost() {
    if (confirm('Tem certeza que deseja recalcular o custo deste produto?')) {
        fetch('{{ route("products.products.calculate-cost", $product) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Custo recalculado com sucesso!');
                location.reload();
            } else {
                alert('Erro ao recalcular custo do produto');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao recalcular custo do produto');
        });
    }
}

function duplicateProduct() {
    if (confirm('Tem certeza que deseja duplicar este produto?')) {
        // Implementar duplicação via AJAX ou redirecionamento
        alert('Funcionalidade de duplicação será implementada em breve');
    }
}

function deleteProduct() {
    if (confirm('Tem certeza que deseja excluir este produto? Esta ação não pode ser desfeita.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("products.products.destroy", $product) }}';
        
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