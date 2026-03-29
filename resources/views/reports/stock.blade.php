@extends('layouts.app')

@section('title', 'Relatório de Estoque')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="bi bi-boxes me-2"></i>
            Relatório de Estoque
        </h4>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="exportStockReport('pdf')">
                <i class="bi bi-file-pdf"></i> PDF
            </button>
            <button class="btn btn-outline-success" onclick="exportStockReport('excel')">
                <i class="bi bi-file-excel"></i> Excel
            </button>
        </div>
    </div>

    <!-- Estatísticas Resumidas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total de Itens</h6>
                            <h4>{{ $stats['total_items'] }}</h4>
                        </div>
                        <i class="bi bi-box-seam fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-gradient-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Valor Total</h6>
                            <h4>R$ {{ number_format($stats['total_value'], 2, ',', '.') }}</h4>
                        </div>
                        <i class="bi bi-currency-dollar fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-gradient-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Estoque Baixo</h6>
                            <h4>{{ $stats['low_stock'] }}</h4>
                        </div>
                        <i class="bi bi-exclamation-triangle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-gradient-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Sem Estoque</h6>
                            <h4>{{ $stats['out_of_stock'] }}</h4>
                        </div>
                        <i class="bi bi-x-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.stock') }}" class="row g-3">
                <div class="col-md-3">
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
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Todos</option>
                        <option value="low" {{ request('status') == 'low' ? 'selected' : '' }}>Estoque Baixo</option>
                        <option value="out" {{ request('status') == 'out' ? 'selected' : '' }}>Sem Estoque</option>
                        <option value="normal" {{ request('status') == 'normal' ? 'selected' : '' }}>Normal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nome do ingrediente">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                    <a href="{{ route('reports.stock') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Limpar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabela de Produtos -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Situação do Estoque</h5>
        </div>
        <div class="card-body">
            @if($ingredients->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Ingrediente</th>
                                <th>Fornecedor</th>
                                <th>Estoque Atual</th>
                                <th>Estoque Mínimo</th>
                                <th>Unidade</th>
                                <th>Status</th>
                                <th>Valor Unitário</th>
                                <th>Valor Total</th>
                                <th>Última Movimentação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ingredients as $ingredient)
                                <tr>
                                    <td>
                                        <strong>{{ $ingredient->name }}</strong>
                                        @if($ingredient->description)
                                            <br><small class="text-muted">{{ Str::limit($ingredient->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($ingredient->supplier)
                                            <span class="badge bg-secondary">{{ $ingredient->supplier->name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold {{ $ingredient->current_stock <= 0 ? 'text-danger' : ($ingredient->current_stock <= $ingredient->minimum_stock ? 'text-warning' : 'text-success') }}">
                                            {{ number_format($ingredient->current_stock, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($ingredient->minimum_stock, 2, ',', '.') }}</td>
                                    <td>{{ $ingredient->unit }}</td>
                                    <td>
                                        @if($ingredient->current_stock <= 0)
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle"></i> Sem Estoque
                                            </span>
                                        @elseif($ingredient->current_stock <= $ingredient->minimum_stock)
                                            <span class="badge bg-warning">
                                                <i class="bi bi-exclamation-triangle"></i> Estoque Baixo
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Normal
                                            </span>
                                        @endif
                                    </td>
                                    <td>R$ {{ number_format($ingredient->cost_per_unit, 2, ',', '.') }}</td>
                                    <td>
                                        <strong>R$ {{ number_format($ingredient->current_stock * $ingredient->cost_per_unit, 2, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($ingredient->stock_movements_max_created_at)
                                            {{ \Carbon\Carbon::parse($ingredient->stock_movements_max_created_at)->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginação -->
                @if($ingredients->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $ingredients->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Nenhum ingrediente encontrado com os filtros selecionados.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Gráfico de Distribuição de Status -->
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Distribuição por Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="stockStatusChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Valor por Fornecedor</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryValueChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Status do Estoque
    const statusCtx = document.getElementById('stockStatusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Normal', 'Estoque Baixo', 'Sem Estoque'],
            datasets: [{
                data: [
                    {{ $stats['total_items'] - $stats['low_stock'] - $stats['out_of_stock'] }},
                    {{ $stats['low_stock'] }},
                    {{ $stats['out_of_stock'] }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#ffc107',
                    '#dc3545'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed * 100) / total).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Gráfico de Valor por Fornecedor
    const categoryCtx = document.getElementById('categoryValueChart').getContext('2d');
    const supplierData = @json($supplierStats ?? []);
    
    new Chart(categoryCtx, {
        type: 'bar',
        data: {
            labels: supplierData.map(item => item.name),
            datasets: [{
                label: 'Valor (R$)',
                data: supplierData.map(item => item.total_value),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Valor: R$ ' + context.parsed.y.toLocaleString('pt-BR', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            }
        }
    });
});

function exportStockReport(format) {
    const params = new URLSearchParams({
        supplier: document.getElementById('supplier').value,
        status: document.getElementById('status').value,
        search: document.getElementById('search').value,
        format: format
    });
    
    window.open(`{{ route('exports.stock') }}?${params.toString()}`, '_blank');
}
</script>
@endpush
@endsection