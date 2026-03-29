@extends('layouts.app')

@section('title', 'Ajustes de Estoque')

@push('scripts')
<script src="{{ asset('js/stock.js') }}"></script>
@endpush

@section('content')
<div class="stock-container">
    <!-- Cabeçalho -->
    <div class="stock-header">
        <div class="stock-header-content">
            <h1 class="stock-title">
                <i class="lucide-settings me-2"></i>
                Ajustes de Estoque
            </h1>
            <p class="stock-subtitle">Correções e ajustes de inventário</p>
        </div>
        <div class="stock-header-actions">
            <a href="{{ route('stock.index') }}" class="stock-btn stock-btn-secondary">
                <i class="lucide-package me-2"></i>
                Estoque
            </a>
            <a href="{{ route('stock.movements') }}" class="stock-btn stock-btn-secondary">
                <i class="lucide-arrow-left-right me-2"></i>
                Movimentações
            </a>
            <a href="{{ route('stock.adjustments.create') }}" class="stock-btn stock-btn-primary">
                <i class="lucide-plus me-2"></i>
                Novo Ajuste
            </a>
        </div>
    </div>

    <!-- Estatísticas Rápidas -->
    <div class="stock-stats-grid">
        <div class="stock-stat-card stock-stat-primary">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>{{ $totalAdjustments }}</h4>
                    <p>Total de Ajustes</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-settings"></i>
                </div>
            </div>
        </div>
        <div class="stock-stat-card stock-stat-success">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>{{ $positiveAdjustments }}</h4>
                    <p>Ajustes Positivos</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-trending-up"></i>
                </div>
            </div>
        </div>
        <div class="stock-stat-card stock-stat-danger">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>{{ $negativeAdjustments }}</h4>
                    <p>Ajustes Negativos</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-trending-down"></i>
                </div>
            </div>
        </div>
        <div class="stock-stat-card stock-stat-info">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>R$ {{ number_format($totalAdjustmentValue, 2, ',', '.') }}</h4>
                    <p>Valor Total Ajustado</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('stock.adjustments') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="ingredient" class="form-label">Ingrediente</label>
                        <select class="form-select" id="ingredient" name="ingredient">
                            <option value="">Todos os ingredientes</option>
                            @foreach($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}" {{ request('ingredient') == $ingredient->id ? 'selected' : '' }}>
                                    {{ $ingredient->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="adjustment_type" class="form-label">Tipo de Ajuste</label>
                        <select class="form-select" id="adjustment_type" name="adjustment_type">
                            <option value="">Todos os tipos</option>
                            <option value="positive" {{ request('adjustment_type') == 'positive' ? 'selected' : '' }}>Positivo</option>
                            <option value="negative" {{ request('adjustment_type') == 'negative' ? 'selected' : '' }}>Negativo</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="reason_type" class="form-label">Motivo</label>
                        <select class="form-select" id="reason_type" name="reason_type">
                            <option value="">Todos os motivos</option>
                            <option value="inventory" {{ request('reason_type') == 'inventory' ? 'selected' : '' }}>Inventário</option>
                            <option value="loss" {{ request('reason_type') == 'loss' ? 'selected' : '' }}>Perda</option>
                            <option value="damage" {{ request('reason_type') == 'damage' ? 'selected' : '' }}>Avaria</option>
                            <option value="expiry" {{ request('reason_type') == 'expiry' ? 'selected' : '' }}>Vencimento</option>
                            <option value="correction" {{ request('reason_type') == 'correction' ? 'selected' : '' }}>Correção</option>
                            <option value="other" {{ request('reason_type') == 'other' ? 'selected' : '' }}>Outros</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Data Inicial</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Data Final</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabela de Ajustes -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Histórico de Ajustes</h5>
            @if($adjustments->count() > 0)
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-success" onclick="exportAdjustments('excel')">
                        <i class="bi bi-file-earmark-excel"></i> Excel
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="exportAdjustments('pdf')">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </button>
                </div>
            @endif
        </div>
        <div class="card-body">
            @if($adjustments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Data/Hora</th>
                                <th>Ingrediente</th>
                                <th>Estoque Anterior</th>
                                <th>Ajuste</th>
                                <th>Estoque Atual</th>
                                <th>Valor do Ajuste</th>
                                <th>Motivo</th>
                                <th>Usuário</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($adjustments as $adjustment)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $adjustment->created_at->format('d/m/Y') }}</strong>
                                        <br><small class="text-muted">{{ $adjustment->created_at->format('H:i:s') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($adjustment->ingredient->image)
                                            <img src="{{ asset('storage/' . $adjustment->ingredient->image) }}" 
                                             alt="{{ $adjustment->ingredient->name }}" 
                                             class="rounded me-2 img-small">
                                        @else
                                            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center img-small">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('ingredients.ingredients.show', $adjustment->ingredient) }}" class="text-decoration-none">
                                                {{ $adjustment->ingredient->name }}
                                            </a>
                                            <br><small class="text-muted">{{ $adjustment->ingredient->unit }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $adjustment->previous_stock }}</td>
                                <td>
                                    @php
                                        $adjustmentValue = $adjustment->current_stock - $adjustment->previous_stock;
                                    @endphp
                                    @if($adjustmentValue > 0)
                                        <span class="badge bg-success fs-6">
                                            <i class="bi bi-plus-circle"></i> +{{ $adjustmentValue }}
                                        </span>
                                    @elseif($adjustmentValue < 0)
                                        <span class="badge bg-danger fs-6">
                                            <i class="bi bi-dash-circle"></i> {{ $adjustmentValue }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary fs-6">
                                            <i class="bi bi-circle"></i> 0
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $adjustment->current_stock }}</td>
                                <td>
                                    @php
                                        $valueAdjustment = ($adjustment->current_stock - $adjustment->previous_stock) * $adjustment->ingredient->cost_per_unit;
                                    @endphp
                                    @if($valueAdjustment > 0)
                                        <span class="text-success fw-bold">+R$ {{ number_format($valueAdjustment, 2, ',', '.') }}</span>
                                    @elseif($valueAdjustment < 0)
                                        <span class="text-danger fw-bold">-R$ {{ number_format(abs($valueAdjustment), 2, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">R$ 0,00</span>
                                    @endif
                                </td>
                                <td>
                                    @if($adjustment->reason)
                                        <div>
                                            @php
                                                $reasonTypes = [
                                                    'inventory' => 'Inventário',
                                                    'loss' => 'Perda',
                                                    'damage' => 'Avaria',
                                                    'expiry' => 'Vencimento',
                                                    'correction' => 'Correção',
                                                    'other' => 'Outros'
                                                ];
                                            @endphp
                                            
                                            @if(array_key_exists($adjustment->reason_type ?? 'other', $reasonTypes))
                                                <span class="badge bg-secondary">{{ $reasonTypes[$adjustment->reason_type ?? 'other'] }}</span>
                                            @endif
                                            
                                            @if($adjustment->reason)
                                                <br><small title="{{ $adjustment->reason }}">
                                                    {{ Str::limit($adjustment->reason, 30) }}
                                                </small>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($adjustment->user)
                                        <div>
                                            <strong>{{ $adjustment->user->name }}</strong>
                                            <br><small class="text-muted">{{ $adjustment->user->email }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">Sistema</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="showAdjustmentDetails({{ $adjustment->id }})" 
                                                title="Ver Detalhes">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        @if(auth()->user()->can('reverse_stock_adjustments'))
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="reverseAdjustment({{ $adjustment->id }})" 
                                                    title="Reverter Ajuste">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <small class="text-muted">
                            Mostrando {{ $adjustments->firstItem() }} a {{ $adjustments->lastItem() }} 
                            de {{ $adjustments->total() }} ajustes
                        </small>
                    </div>
                    <div>
                        {{ $adjustments->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-gear display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Nenhum ajuste encontrado</h5>
                    <p class="text-muted">Não há ajustes de estoque registrados ou que atendam aos filtros selecionados.</p>
                    <a href="{{ route('stock.adjustments.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Fazer Primeiro Ajuste
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal para Detalhes do Ajuste -->
<div class="modal fade" id="adjustmentDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalhes do Ajuste</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="adjustmentDetailsContent">
                <!-- Conteúdo carregado via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Modal para Ajuste em Lote -->
<div class="modal fade" id="batchAdjustmentModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajuste em Lote</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="batchAdjustmentForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="batch_reason_type" class="form-label">Tipo de Motivo</label>
                            <select class="form-select" id="batch_reason_type" name="reason_type" required>
                                <option value="">Selecione o motivo</option>
                                <option value="inventory">Inventário</option>
                                <option value="loss">Perda</option>
                                <option value="damage">Avaria</option>
                                <option value="expiry">Vencimento</option>
                                <option value="correction">Correção</option>
                                <option value="other">Outros</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="batch_reason" class="form-label">Descrição do Motivo</label>
                            <input type="text" class="form-control" id="batch_reason" name="reason" 
                                   placeholder="Descreva o motivo do ajuste">
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Ingrediente</th>
                                    <th>Estoque Atual</th>
                                    <th>Novo Estoque</th>
                                    <th>Ajuste</th>
                                    <th>Valor do Ajuste</th>
                                </tr>
                            </thead>
                            <tbody id="batchAdjustmentItems">
                                <!-- Itens carregados via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="saveBatchAdjustment()">
                    <i class="bi bi-check-lg"></i> Salvar Ajustes
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function showAdjustmentDetails(adjustmentId) {
    const modal = new bootstrap.Modal(document.getElementById('adjustmentDetailsModal'));
    const content = document.getElementById('adjustmentDetailsContent');
    
    content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div></div>';
    modal.show();
    
    fetch(`/stock/adjustments/${adjustmentId}/details`)
        .then(response => response.json())
        .then(data => {
            content.innerHTML = data.html;
        })
        .catch(error => {
            content.innerHTML = '<div class="alert alert-danger">Erro ao carregar detalhes do ajuste.</div>';
        });
}

function reverseAdjustment(adjustmentId) {
    if (confirm('Tem certeza que deseja reverter este ajuste? Esta ação não pode ser desfeita.')) {
        fetch(`/stock/adjustments/${adjustmentId}/reverse`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao reverter ajuste: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao reverter ajuste.');
        });
    }
}

function exportAdjustments(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    
    window.open(`/stock/adjustments/export?${params.toString()}`, '_blank');
}

function openBatchAdjustment() {
    const modal = new bootstrap.Modal(document.getElementById('batchAdjustmentModal'));
    
    // Carregar ingredientes para ajuste em lote
    fetch('/stock/adjustments/batch-items')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('batchAdjustmentItems');
            tbody.innerHTML = '';
            
            data.ingredients.forEach(ingredient => {
                const row = `
                    <tr>
                        <td>
                            <input type="hidden" name="ingredients[${ingredient.id}][id]" value="${ingredient.id}">
                            ${ingredient.name}
                            <br><small class="text-muted">${ingredient.unit}</small>
                        </td>
                        <td>${ingredient.current_stock}</td>
                        <td>
                            <input type="number" class="form-control" 
                                   name="ingredients[${ingredient.id}][new_stock]" 
                                   value="${ingredient.current_stock}"
                                   step="0.01" min="0"
                                   onchange="calculateAdjustment(${ingredient.id}, ${ingredient.current_stock}, ${ingredient.cost_per_unit})">
                        </td>
                        <td id="adjustment_${ingredient.id}">0</td>
                        <td id="value_${ingredient.id}">R$ 0,00</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
            
            modal.show();
        });
}

function calculateAdjustment(ingredientId, currentStock, costPerUnit) {
    const newStockInput = document.querySelector(`input[name="ingredients[${ingredientId}][new_stock]"]`);
    const newStock = parseFloat(newStockInput.value) || 0;
    const adjustment = newStock - currentStock;
    const value = adjustment * costPerUnit;
    
    document.getElementById(`adjustment_${ingredientId}`).textContent = adjustment;
    document.getElementById(`value_${ingredientId}`).textContent = 
        (value >= 0 ? '+' : '') + 'R$ ' + Math.abs(value).toFixed(2).replace('.', ',');
}

function saveBatchAdjustment() {
    const form = document.getElementById('batchAdjustmentForm');
    const formData = new FormData(form);
    
    fetch('/stock/adjustments/batch', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Erro ao salvar ajustes: ' + data.message);
        }
    })
    .catch(error => {
        alert('Erro ao salvar ajustes.');
    });
}
</script>
@endsection