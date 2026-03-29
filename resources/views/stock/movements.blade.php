@extends('layouts.app')

@section('title', 'Movimentações de Estoque')

@push('scripts')
<script src="{{ asset('js/stock.js') }}"></script>
@endpush

@section('content')
<div class="stock-container">
    <!-- Cabeçalho -->
    <div class="stock-header">
        <div class="stock-header-content">
            <h1 class="stock-title">
                <i class="lucide-arrow-left-right me-2"></i>
                Movimentações de Estoque
            </h1>
            <p class="stock-subtitle">Controle de entradas, saídas e ajustes de estoque</p>
        </div>
        <div class="stock-header-actions">
            <a href="{{ route('stock.index') }}" class="stock-btn stock-btn-secondary">
                <i class="lucide-package me-2"></i>
                Estoque
            </a>
            <a href="{{ route('stock.adjustments') }}" class="stock-btn stock-btn-secondary">
                <i class="lucide-settings me-2"></i>
                Ajustes
            </a>
            <div class="dropdown">
                <button class="stock-btn stock-btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="lucide-plus me-2"></i>
                    Nova Movimentação
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('stock.movements.create', ['type' => 'entrada']) }}">
                        <i class="lucide-arrow-down-circle me-2"></i>Entrada de Estoque
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('stock.movements.create', ['type' => 'saida']) }}">
                        <i class="lucide-arrow-up-circle me-2"></i>Saída de Estoque
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Estatísticas Rápidas -->
    <div class="stock-stats-grid">
        <div class="stock-stat-card stock-stat-primary">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>{{ $totalMovements }}</h4>
                    <p>Total de Movimentações</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-arrow-left-right"></i>
                </div>
            </div>
        </div>
        <div class="stock-stat-card stock-stat-success">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>{{ $totalEntries }}</h4>
                    <p>Entradas</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-arrow-down-circle"></i>
                </div>
            </div>
        </div>
        <div class="stock-stat-card stock-stat-danger">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>{{ $totalExits }}</h4>
                    <p>Saídas</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-arrow-up-circle"></i>
                </div>
            </div>
        </div>
        <div class="stock-stat-card stock-stat-warning">
            <div class="stock-stat-content">
                <div class="stock-stat-info">
                    <h4>{{ $totalAdjustments }}</h4>
                    <p>Ajustes</p>
                </div>
                <div class="stock-stat-icon">
                    <i class="lucide-settings"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('stock.movements') }}">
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
                        <label for="type" class="form-label">Tipo</label>
                        <select class="form-select" id="type" name="type">
                            <option value="">Todos os tipos</option>
                            <option value="entrada" {{ request('type') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                            <option value="saida" {{ request('type') == 'saida' ? 'selected' : '' }}>Saída</option>
                            <option value="ajuste" {{ request('type') == 'ajuste' ? 'selected' : '' }}>Ajuste</option>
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
                    <div class="col-md-2">
                        <label for="per_page" class="form-label">Itens por página</label>
                        <select class="form-select" id="per_page" name="per_page">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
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

    <!-- Tabela de Movimentações -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Histórico de Movimentações</h5>
            @if($movements->count() > 0)
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-success" onclick="exportMovements('excel')">
                        <i class="bi bi-file-earmark-excel"></i> Excel
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="exportMovements('pdf')">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </button>
                </div>
            @endif
        </div>
        <div class="card-body">
            @if($movements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Data/Hora</th>
                                <th>Ingrediente</th>
                                <th>Tipo</th>
                                <th>Quantidade</th>
                                <th>Estoque Anterior</th>
                                <th>Estoque Atual</th>
                                <th>Motivo</th>
                                <th>Usuário</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($movements as $movement)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $movement->created_at->format('d/m/Y') }}</strong>
                                        <br><small class="text-muted">{{ $movement->created_at->format('H:i:s') }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($movement->ingredient->image)
                                            <img src="{{ asset('storage/' . $movement->ingredient->image) }}" 
                                             alt="{{ $movement->ingredient->name }}" 
                                             class="rounded me-2 img-small">
                                        @else
                                            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center img-small">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('ingredients.ingredients.show', $movement->ingredient) }}" class="text-decoration-none">
                                                {{ $movement->ingredient->name }}
                                            </a>
                                            <br><small class="text-muted">{{ $movement->ingredient->unit }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($movement->type == 'entrada')
                                        <span class="badge bg-success">
                                            <i class="bi bi-arrow-down-circle"></i> Entrada
                                        </span>
                                    @elseif($movement->type == 'saida')
                                        <span class="badge bg-danger">
                                            <i class="bi bi-arrow-up-circle"></i> Saída
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="bi bi-gear"></i> Ajuste
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($movement->type == 'entrada')
                                        <span class="text-success fw-bold">+{{ $movement->quantity }}</span>
                                    @elseif($movement->type == 'saida')
                                        <span class="text-danger fw-bold">-{{ $movement->quantity }}</span>
                                    @else
                                        @if($movement->quantity > 0)
                                            <span class="text-success fw-bold">+{{ $movement->quantity }}</span>
                                        @else
                                            <span class="text-danger fw-bold">{{ $movement->quantity }}</span>
                                        @endif
                                    @endif
                                </td>
                                <td>{{ $movement->previous_stock ?? '-' }}</td>
                                <td>{{ $movement->current_stock }}</td>
                                <td>
                                    @if($movement->reason)
                                        <span title="{{ $movement->reason }}">
                                            {{ Str::limit($movement->reason, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($movement->user)
                                        <div>
                                            <strong>{{ $movement->user->name }}</strong>
                                            <br><small class="text-muted">{{ $movement->user->email }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">Sistema</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="showMovementDetails({{ $movement->id }})" 
                                                title="Ver Detalhes">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        @if($movement->type != 'ajuste' && auth()->user()->can('reverse_stock_movements'))
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="reverseMovement({{ $movement->id }})" 
                                                    title="Reverter Movimentação">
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
                            Mostrando {{ $movements->firstItem() }} a {{ $movements->lastItem() }} 
                            de {{ $movements->total() }} movimentações
                        </small>
                    </div>
                    <div>
                        {{ $movements->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-arrow-left-right display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Nenhuma movimentação encontrada</h5>
                    <p class="text-muted">Não há movimentações de estoque registradas ou que atendam aos filtros selecionados.</p>
                    <div class="btn-group">
                        <a href="{{ route('stock.movements.create', ['type' => 'entrada']) }}" class="btn btn-success">
                            <i class="bi bi-arrow-down-circle"></i> Primeira Entrada
                        </a>
                        <a href="{{ route('stock.movements.create', ['type' => 'saida']) }}" class="btn btn-danger">
                            <i class="bi bi-arrow-up-circle"></i> Primeira Saída
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal para Detalhes da Movimentação -->
<div class="modal fade" id="movementDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalhes da Movimentação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="movementDetailsContent">
                <!-- Conteúdo carregado via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
function showMovementDetails(movementId) {
    const modal = new bootstrap.Modal(document.getElementById('movementDetailsModal'));
    const content = document.getElementById('movementDetailsContent');
    
    content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div></div>';
    modal.show();
    
    fetch(`/stock/movements/${movementId}/details`)
        .then(response => response.json())
        .then(data => {
            content.innerHTML = data.html;
        })
        .catch(error => {
            content.innerHTML = '<div class="alert alert-danger">Erro ao carregar detalhes da movimentação.</div>';
        });
}

function reverseMovement(movementId) {
    if (confirm('Tem certeza que deseja reverter esta movimentação? Esta ação não pode ser desfeita.')) {
        fetch(`/stock/movements/${movementId}/reverse`, {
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
                alert('Erro ao reverter movimentação: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao reverter movimentação.');
        });
    }
}

function exportMovements(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    
    window.open(`/stock/movements/export?${params.toString()}`, '_blank');
}
</script>
@endsection