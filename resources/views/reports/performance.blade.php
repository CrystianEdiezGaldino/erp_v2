@extends('layouts.app')

@section('title', 'Relatórios de Desempenho')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="bi bi-speedometer2 me-2"></i>
            Relatórios de Desempenho
        </h4>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="exportPerformanceReport('pdf')">
                <i class="bi bi-file-pdf"></i> PDF
            </button>
            <button class="btn btn-outline-success" onclick="exportPerformanceReport('excel')">
                <i class="bi bi-file-excel"></i> Excel
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.performance') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Data Inicial</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Data Final</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Métricas de Crescimento -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Crescimento de Receita</h6>
                            <h4 class="{{ $stats['growth_metrics']['revenue_growth'] >= 0 ? 'text-white' : 'text-warning' }}">
                                {{ $stats['growth_metrics']['revenue_growth'] >= 0 ? '+' : '' }}{{ number_format($stats['growth_metrics']['revenue_growth'], 1) }}%
                            </h4>
                        </div>
                        <i class="bi bi-trending-up fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-gradient-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Taxa de Conversão</h6>
                            <h4>{{ number_format($stats['conversion_metrics']['conversion_rate'], 1) }}%</h4>
                        </div>
                        <i class="bi bi-target fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-gradient-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Itens por Venda</h6>
                            <h4>{{ number_format($stats['conversion_metrics']['average_items_per_sale'], 1) }}</h4>
                        </div>
                        <i class="bi bi-basket fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desempenho de Vendas -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Desempenho por Horário</h5>
                </div>
                <div class="card-body">
                    <canvas id="hourlyPerformanceChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Resumo de Vendas</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-muted">Total de Vendas</h6>
                        <h4 class="text-primary">{{ $stats['sales_performance']['total_sales'] }}</h4>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted">Receita Total</h6>
                        <h4 class="text-success">R$ {{ number_format($stats['sales_performance']['total_revenue'], 2, ',', '.') }}</h4>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted">Ticket Médio</h6>
                        <h4 class="text-info">R$ {{ number_format($stats['sales_performance']['average_ticket'], 2, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desempenho por Usuário -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Top Vendedores</h5>
                </div>
                <div class="card-body">
                    @if($stats['user_performance']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Vendedor</th>
                                        <th>Vendas</th>
                                        <th>Receita</th>
                                        <th>Ticket Médio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['user_performance']->take(10) as $user)
                                    <tr>
                                        <td>{{ $user['name'] }}</td>
                                        <td>{{ $user['sales_count'] }}</td>
                                        <td>R$ {{ number_format($user['total_revenue'], 2, ',', '.') }}</td>
                                        <td>R$ {{ number_format($user['average_ticket'], 2, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-person-check fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Nenhum dado de vendedor encontrado.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Desempenho por Produto -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Top Produtos</h5>
                </div>
                <div class="card-body">
                    @if($stats['product_performance']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Produto</th>
                                        <th>Qtd</th>
                                        <th>Receita</th>
                                        <th>Margem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['product_performance']->take(10) as $product)
                                    <tr>
                                        <td>{{ Str::limit($product['name'], 20) }}</td>
                                        <td>{{ $product['quantity_sold'] }}</td>
                                        <td>R$ {{ number_format($product['revenue'], 2, ',', '.') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $product['profit_margin'] >= 30 ? 'success' : ($product['profit_margin'] >= 15 ? 'warning' : 'danger') }}">
                                                {{ number_format($product['profit_margin'], 1) }}%
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-box-seam fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Nenhum produto vendido no período.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Análise de Crescimento Detalhada -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Análise de Crescimento</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Período Atual</h6>
                            <h3 class="text-primary">R$ {{ number_format($stats['growth_metrics']['current_revenue'], 2, ',', '.') }}</h3>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Período Anterior</h6>
                            <h3 class="text-secondary">R$ {{ number_format($stats['growth_metrics']['previous_revenue'], 2, ',', '.') }}</h3>
                            <small class="text-muted">Período comparativo</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr>
            
            <div class="row">
                <div class="col-12">
                    <div class="text-center">
                        <h6 class="text-muted">Crescimento no Período</h6>
                        <h2 class="{{ $stats['growth_metrics']['revenue_growth'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $stats['growth_metrics']['revenue_growth'] >= 0 ? '+' : '' }}{{ number_format($stats['growth_metrics']['revenue_growth'], 2) }}%
                        </h2>
                        @if($stats['growth_metrics']['revenue_growth'] >= 0)
                            <p class="text-success">
                                <i class="bi bi-arrow-up-circle"></i>
                                Crescimento positivo em relação ao período anterior
                            </p>
                        @else
                            <p class="text-danger">
                                <i class="bi bi-arrow-down-circle"></i>
                                Queda em relação ao período anterior
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Desempenho por Horário
    const hourlyCtx = document.getElementById('hourlyPerformanceChart').getContext('2d');
    const hourlyData = @json($stats['hourly_performance']);
    
    // Preparar dados para todas as 24 horas
    const hours = Array.from({length: 24}, (_, i) => i);
    const salesData = hours.map(hour => {
        const found = hourlyData.find(item => item.hour == hour);
        return found ? found.sales_count : 0;
    });
    const revenueData = hours.map(hour => {
        const found = hourlyData.find(item => item.hour == hour);
        return found ? found.revenue : 0;
    });
    
    new Chart(hourlyCtx, {
        type: 'bar',
        data: {
            labels: hours.map(h => h.toString().padStart(2, '0') + ':00'),
            datasets: [{
                label: 'Vendas',
                data: salesData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                yAxisID: 'y'
            }, {
                label: 'Receita (R$)',
                data: revenueData,
                type: 'line',
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0.1)',
                tension: 0.1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Horário'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Número de Vendas'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Receita (R$)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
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
                            if (context.datasetIndex === 0) {
                                return 'Vendas: ' + context.parsed.y;
                            } else {
                                return 'Receita: R$ ' + context.parsed.y.toLocaleString('pt-BR', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                        }
                    }
                }
            }
        }
    });
});

function exportPerformanceReport(format) {
    const params = new URLSearchParams({
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value,
        format: format
    });
    
    window.open(`{{ route('reports.performance') }}/export?${params.toString()}`, '_blank');
}
</script>
@endpush
@endsection