@extends('layouts.app')

@section('title', 'Controle de Estoque')

@push('scripts')
<script src="{{ asset('js/stock.js') }}"></script>
@endpush

@section('content')
<div class="stock-container">
    <!-- Header -->
    <div class="stock-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-2">
                    <i class="bi bi-boxes me-2"></i>
                    Controle de Estoque
                </h2>
                <p class="mb-0 opacity-90">Gerencie seu estoque de forma inteligente</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('stock.movements') }}" class="btn btn-light">
                    <i class="bi bi-arrow-left-right"></i> Movimentações
                </a>
                <a href="{{ route('stock.adjustments') }}" class="btn btn-light">
                    <i class="bi bi-gear"></i> Ajustes
                </a>
                <div class="btn-group">
                    <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-plus-lg"></i> Nova Movimentação
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('stock.movements.create', ['type' => 'entrada']) }}">
                            <i class="bi bi-arrow-down-circle text-success"></i> Entrada de Estoque
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('stock.movements.create', ['type' => 'saida']) }}">
                            <i class="bi bi-arrow-up-circle text-danger"></i> Saída de Estoque
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('stock.adjustments.create') }}">
                            <i class="bi bi-gear text-warning"></i> Ajuste de Estoque
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas de Estoque -->
    @if($lowStockIngredients->count() > 0 || $expiredIngredients->count() > 0 || $expiringIngredients->count() > 0)
    <div class="row mb-4">
        @if($lowStockIngredients->count() > 0)
        <div class="col-md-4">
            <div class="stock-alert warning">
                <div class="stock-alert-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="stock-alert-content">
                    <h6>Estoque Baixo</h6>
                    <p>{{ $lowStockIngredients->count() }} ingredientes com estoque baixo</p>
                    <a href="{{ route('ingredients.ingredients.index', ['stock_status' => 'low']) }}" class="btn btn-sm btn-outline-warning">
                        Ver ingredientes
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if($expiredIngredients->count() > 0)
        <div class="col-md-4">
            <div class="stock-alert danger">
                <div class="stock-alert-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div class="stock-alert-content">
                    <h6>Ingredientes Vencidos</h6>
                    <p>{{ $expiredIngredients->count() }} ingredientes vencidos</p>
                    <a href="{{ route('ingredients.ingredients.index', ['stock_status' => 'expired']) }}" class="btn btn-sm btn-outline-danger">
                        Ver ingredientes
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if($expiringIngredients->count() > 0)
        <div class="col-md-4">
            <div class="stock-alert info">
                <div class="stock-alert-icon">
                    <i class="bi bi-clock"></i>
                </div>
                <div class="stock-alert-content">
                    <h6>Próximos ao Vencimento</h6>
                    <p>{{ $expiringIngredients->count() }} ingredientes vencendo em 7 dias</p>
                    <a href="{{ route('ingredients.ingredients.index', ['stock_status' => 'expiring']) }}" class="btn btn-sm btn-outline-info">
                        Ver ingredientes
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Estatísticas Rápidas -->
    <div class="stock-stats-grid">
        <div class="stock-stat-card">
            <div class="stock-stat-header">
                <div>
                    <div class="stock-stat-value">{{ $totalIngredients }}</div>
                    <div class="stock-stat-label">Total de Ingredientes</div>
                </div>
                <div class="stock-stat-icon blue">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
        
        <div class="stock-stat-card success">
            <div class="stock-stat-header">
                <div>
                    <div class="stock-stat-value">{{ $activeIngredients }}</div>
                    <div class="stock-stat-label">Ingredientes Ativos</div>
                </div>
                <div class="stock-stat-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
        
        <div class="stock-stat-card warning">
            <div class="stock-stat-header">
                <div>
                    <div class="stock-stat-value">{{ $lowStockIngredients->count() }}</div>
                    <div class="stock-stat-label">Estoque Baixo</div>
                </div>
                <div class="stock-stat-icon yellow">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
        
        <div class="stock-stat-card info">
            <div class="stock-stat-header">
                <div>
                    <div class="stock-stat-value">R$ {{ number_format($totalStockValue, 2, ',', '.') }}</div>
                    <div class="stock-stat-label">Valor Total do Estoque</div>
                </div>
                <div class="stock-stat-icon blue">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="stock-filter-card">
        <div class="stock-filter-header">
            <h6 class="mb-0">
                <i class="lucide-filter me-2"></i>
                Filtros de Pesquisa
            </h6>
        </div>
        <div class="stock-filter-body">
            <form method="GET" action="{{ route('stock.index') }}">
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
                        <label for="supplier" class="form-label">Fornecedor</label>
                        <select class="form-select" id="supplier" name="supplier">
                            <option value="">Todos os fornecedores</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="stock_status" class="form-label">Status do Estoque</label>
                        <select class="form-select" id="stock_status" name="stock_status">
                            <option value="">Todos</option>
                            <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Estoque Baixo</option>
                            <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Sem Estoque</option>
                            <option value="expired" {{ request('stock_status') == 'expired' ? 'selected' : '' }}>Vencidos</option>
                            <option value="expiring" {{ request('stock_status') == 'expiring' ? 'selected' : '' }}>Vencendo</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Todos</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativo</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inativo</option>
                        </select>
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
                            <button type="submit" class="stock-btn stock-btn-primary">
                                <i class="lucide-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabela de Ingredientes -->
    <div class="stock-table-card">
        <div class="stock-table-header">
            <h5 class="mb-0">
                <i class="lucide-package me-2"></i>
                Ingredientes em Estoque
            </h5>
        </div>
        <div class="stock-table-body">
            @if($paginatedIngredients->count() > 0)
                <div class="stock-table-responsive">
                    <table class="stock-table">
                        <thead>
                            <tr>
                                <th>Ingrediente</th>
                                <th>Fornecedor</th>
                                <th>Unidade</th>
                                <th>Estoque Atual</th>
                                <th>Estoque Mínimo</th>
                                <th>Custo Unitário</th>
                                <th>Valor Total</th>
                                <th>Validade</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paginatedIngredients as $ingredient)
                            <tr>
                                <td>
                                    <div class="stock-ingredient-info">
                                        @if($ingredient->image)
                                            <img src="{{ asset('storage/' . $ingredient->image) }}" 
                                                 alt="{{ $ingredient->name }}" 
                                                 class="stock-ingredient-image">
                                        @else
                                            <div class="stock-ingredient-placeholder">
                                                <i class="lucide-image"></i>
                                            </div>
                                        @endif
                                        <div class="stock-ingredient-details">
                                            <strong>{{ $ingredient->name }}</strong>
                                            @if($ingredient->description)
                                                <small class="stock-ingredient-description">{{ Str::limit($ingredient->description, 30) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($ingredient->supplier)
                                        <a href="{{ route('suppliers.suppliers.show', $ingredient->supplier) }}" class="stock-supplier-link">
                                            {{ $ingredient->supplier->name }}
                                        </a>
                                    @else
                                        <span class="stock-text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $ingredient->unit }}</td>
                                <td>
                                    @if($ingredient->current_stock <= 0)
                                        <span class="stock-badge stock-badge-danger">{{ $ingredient->current_stock }}</span>
                                    @elseif($ingredient->current_stock <= $ingredient->minimum_stock)
                                        <span class="stock-badge stock-badge-warning">{{ $ingredient->current_stock }}</span>
                                    @elseif($ingredient->current_stock <= ($ingredient->minimum_stock * 1.5))
                                        <span class="stock-badge stock-badge-info">{{ $ingredient->current_stock }}</span>
                                    @else
                                        <span class="stock-badge stock-badge-success">{{ $ingredient->current_stock }}</span>
                                    @endif
                                </td>
                                <td>{{ $ingredient->minimum_stock }}</td>
                                <td>R$ {{ number_format($ingredient->cost_per_unit, 2, ',', '.') }}</td>
                                <td>R$ {{ number_format($ingredient->current_stock * $ingredient->cost_per_unit, 2, ',', '.') }}</td>
                                <td>
                                    @if($ingredient->expiry_date)
                                        @php
                                            $expiryDate = \Carbon\Carbon::parse($ingredient->expiry_date);
                                            $today = \Carbon\Carbon::today();
                                            $daysToExpiry = $today->diffInDays($expiryDate, false);
                                        @endphp
                                        
                                        @if($daysToExpiry < 0)
                                            <span class="stock-badge stock-badge-danger">Vencido</span>
                                            <small class="stock-expiry-date">{{ $expiryDate->format('d/m/Y') }}</small>
                                        @elseif($daysToExpiry <= 7)
                                            <span class="stock-badge stock-badge-warning">{{ $daysToExpiry }} dias</span>
                                            <small class="stock-expiry-date">{{ $expiryDate->format('d/m/Y') }}</small>
                                        @else
                                            <span class="stock-badge stock-badge-success">{{ $daysToExpiry }} dias</span>
                                            <small class="stock-expiry-date">{{ $expiryDate->format('d/m/Y') }}</small>
                                        @endif
                                    @else
                                        <span class="stock-text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($ingredient->is_active)
                                        <span class="stock-badge stock-badge-success">Ativo</span>
                                    @else
                                        <span class="stock-badge stock-badge-secondary">Inativo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="stock-action-group">
                                        <a href="{{ route('ingredients.ingredients.show', $ingredient) }}" 
                                           class="stock-action-btn stock-action-info" title="Visualizar">
                                            <i class="lucide-eye"></i>
                                        </a>
                                        <a href="{{ route('stock.movements.create', ['ingredient' => $ingredient->id, 'type' => 'entrada']) }}" 
                                           class="stock-action-btn stock-action-success" title="Entrada">
                                            <i class="lucide-arrow-down-circle"></i>
                                        </a>
                                        <a href="{{ route('stock.movements.create', ['ingredient' => $ingredient->id, 'type' => 'saida']) }}" 
                                           class="stock-action-btn stock-action-danger" title="Saída">
                                            <i class="lucide-arrow-up-circle"></i>
                                        </a>
                                        <a href="{{ route('stock.adjustments.create', ['ingredient' => $ingredient->id]) }}" 
                                           class="stock-action-btn stock-action-warning" title="Ajustar">
                                            <i class="lucide-settings"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                <div class="stock-pagination">
                    <div class="stock-pagination-info">
                        <small>
                            Mostrando {{ $paginatedIngredients->firstItem() }} a {{ $paginatedIngredients->lastItem() }} 
                            de {{ $paginatedIngredients->total() }} ingredientes
                        </small>
                    </div>
                    <div class="stock-pagination-links">
                        {{ $paginatedIngredients->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="stock-empty-state">
                    <i class="lucide-package-x"></i>
                    <h5>Nenhum ingrediente encontrado</h5>
                    <p>Não há ingredientes cadastrados ou que atendam aos filtros selecionados.</p>
                    <a href="{{ route('ingredients.ingredients.create') }}" class="stock-btn stock-btn-primary">
                        <i class="lucide-plus"></i> Cadastrar Primeiro Ingrediente
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection