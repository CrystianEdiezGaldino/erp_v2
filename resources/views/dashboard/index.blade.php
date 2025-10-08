@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header com Saudação -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Olá, {{ Auth::user()->name }}! 👋</h1>
                    <p class="text-muted mb-0">Aqui está um resumo do seu negócio hoje</p>
                </div>
                <div class="text-end">
                    <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas Importantes -->
    @if(count($alerts) > 0)
    <div class="row mb-4">
        <div class="col-12">
            @foreach($alerts as $alert)
            <div class="alert alert-{{ $alert['type'] }} alert-dismissible fade show" role="alert">
                <i class="{{ $alert['icon'] }} me-2"></i>
                <strong>{{ $alert['title'] }}:</strong> {{ $alert['message'] }}
                @if(isset($alert['action']))
                    <a href="{{ $alert['action'] }}" class="alert-link ms-2">Ver detalhes</a>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Cards de Estatísticas -->
    <div class="row mb-4">
        <!-- Vendas Hoje -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-gradient rounded-3 p-3">
                                <i class="fas fa-shopping-cart text-white fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Vendas Hoje</h6>
                            <h4 class="mb-0">R$ {{ number_format($stats['sales']['today'], 2, ',', '.') }}</h4>
                            <small class="text-muted">{{ $stats['sales']['count_today'] }} vendas</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vendas do Mês -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-gradient rounded-3 p-3">
                                <i class="fas fa-chart-line text-white fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Vendas do Mês</h6>
                            <h4 class="mb-0">R$ {{ number_format($stats['sales']['month'], 2, ',', '.') }}</h4>
                            <small class="text-muted">{{ $stats['sales']['count_month'] }} vendas</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produtos Ativos -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-gradient rounded-3 p-3">
                                <i class="fas fa-box text-white fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Produtos</h6>
                            <h4 class="mb-0">{{ $stats['products']['active'] }}</h4>
                            <small class="text-muted">{{ $stats['products']['total'] }} total</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Caixas Abertos -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-gradient rounded-3 p-3">
                                <i class="fas fa-cash-register text-white fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Caixas Abertos</h6>
                            <h4 class="mb-0">{{ $stats['cash']['open_registers'] }}</h4>
                            <small class="text-muted">registros</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos e Informações -->
    <div class="row mb-4">
        <!-- Gráfico de Vendas -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-area me-2 text-primary"></i>
                        Vendas dos Últimos 7 Dias
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Produtos -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2 text-warning"></i>
                        Top Produtos (30 dias)
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($chartData['top_products']) > 0)
                        @foreach($chartData['top_products'] as $index => $product)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-pill">{{ $index + 1 }}</span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">{{ $product->name }}</h6>
                                <small class="text-muted">{{ $product->total_sold }} vendidos</small>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box-open text-muted fs-1 mb-3"></i>
                            <p class="text-muted">Nenhum produto vendido ainda</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas de Estoque e Atividades -->
    <div class="row mb-4">
        <!-- Alertas de Estoque -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                        Alertas de Estoque
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="border-end">
                                <h4 class="text-danger mb-1">{{ $stats['ingredients']['low_stock'] }}</h4>
                                <small class="text-muted">Estoque Baixo</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-end">
                                <h4 class="text-warning mb-1">{{ $stats['ingredients']['expiring_soon'] }}</h4>
                                <small class="text-muted">Vencendo</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <h4 class="text-dark mb-1">{{ $stats['ingredients']['expired'] }}</h4>
                            <small class="text-muted">Vencidos</small>
                        </div>
                    </div>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="{{ route('stock.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-boxes me-1"></i>
                            Gerenciar Estoque
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Atividades Recentes -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock me-2 text-info"></i>
                        Atividades Recentes
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($recentActivities) > 0)
                        <div class="timeline">
                            @foreach(array_slice($recentActivities, 0, 5) as $activity)
                            <div class="timeline-item">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $activity['title'] }}</h6>
                                    <p class="mb-1 small">{{ $activity['description'] }}</p>
                                    <small class="text-muted">
                                        {{ $activity['user'] }} • {{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-history text-muted fs-1 mb-3"></i>
                            <p class="text-muted">Nenhuma atividade recente</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Menu de Ações Rápidas -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2 text-success"></i>
                        Ações Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @can('create', App\Models\Sale::class)
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="{{ route('sales.create') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <i class="fas fa-plus-circle fs-2 mb-2"></i>
                                <span>Nova Venda</span>
                            </a>
                        </div>
                        @endcan

                        @can('viewAny', App\Models\Product::class)
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="{{ route('products.products.index') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <i class="fas fa-box fs-2 mb-2"></i>
                                <span>Produtos</span>
                            </a>
                        </div>
                        @endcan

                        @can('viewAny', App\Models\Ingredient::class)
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="{{ route('ingredients.ingredients.index') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <i class="fas fa-leaf fs-2 mb-2"></i>
                                <span>Ingredientes</span>
                            </a>
                        </div>
                        @endcan

                        @can('viewAny', App\Models\Supplier::class)
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="{{ route('suppliers.suppliers.index') }}" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <i class="fas fa-truck fs-2 mb-2"></i>
                                <span>Fornecedores</span>
                            </a>
                        </div>
                        @endcan

                        @can('manage-cash')
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="{{ route('cash.index') }}" class="btn btn-outline-danger w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <i class="fas fa-cash-register fs-2 mb-2"></i>
                                <span>Caixa</span>
                            </a>
                        </div>
                        @endcan

                        @can('view-reports')
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="{{ route('reports.daily') }}" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                                <i class="fas fa-chart-bar fs-2 mb-2"></i>
                                <span>Relatórios</span>
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Vendas
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesData = @json($chartData['sales']);
    
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: salesData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' });
            }),
            datasets: [{
                label: 'Vendas (R$)',
                data: salesData.map(item => item.total),
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            },
            elements: {
                point: {
                    radius: 4,
                    hoverRadius: 6
                }
            }
        }
    });

    // Auto-refresh a cada 5 minutos
    setInterval(function() {
        location.reload();
    }, 300000);
});
</script>
@endpush