@extends('layouts.app')

@section('title', 'Relatórios Financeiros')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            <i class="bi bi-graph-up-arrow me-2"></i>
            Relatórios Financeiros
        </h4>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="exportFinancialReport('pdf')">
                <i class="bi bi-file-pdf"></i> PDF
            </button>
            <button class="btn btn-outline-success" onclick="exportFinancialReport('excel')">
                <i class="bi bi-file-excel"></i> Excel
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.financial') }}" class="row g-3">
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

    <!-- Métricas Principais -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Receita Total</h6>
                            <h4>R$ {{ number_format($stats['total_revenue'], 2, ',', '.') }}</h4>
                        </div>
                        <i class="bi bi-currency-dollar fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Custo dos Produtos</h6>
                            <h4>R$ {{ number_format($stats['cost_of_goods_sold'], 2, ',', '.') }}</h4>
                        </div>
                        <i class="bi bi-box-seam fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Lucro Bruto</h6>
                            <h4>R$ {{ number_format($stats['gross_profit'], 2, ',', '.') }}</h4>
                        </div>
                        <i class="bi bi-graph-up fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Margem Bruta</h6>
                            <h4>{{ number_format($stats['gross_margin'], 1) }}%</h4>
                        </div>
                        <i class="bi bi-percent fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos e Análises -->
    <div class="row mb-4">
        <!-- Receita Diária -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Receita Diária</h5>
                </div>
                <div class="card-body">
                    <canvas id="dailyRevenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Análise por Forma de Pagamento -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Formas de Pagamento</h5>
                </div>
                <div class="card-body">
                    <canvas id="paymentMethodChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Comparação Mensal -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Comparação Mensal</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h6 class="text-muted">Mês Atual</h6>
                            <h4 class="text-primary">R$ {{ number_format($stats['monthly_comparison']['current'], 2, ',', '.') }}</h4>
                        </div>
                        <div class="col-6">
                            <h6 class="text-muted">Mês Anterior</h6>
                            <h4 class="text-secondary">R$ {{ number_format($stats['monthly_comparison']['previous'], 2, ',', '.') }}</h4>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <h6 class="text-muted">Crescimento</h6>
                        <h3 class="{{ $stats['monthly_comparison']['growth'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $stats['monthly_comparison']['growth'] >= 0 ? '+' : '' }}{{ number_format($stats['monthly_comparison']['growth'], 1) }}%
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Movimentações de Caixa -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Resumo de Caixa</h5>
                </div>
                <div class="card-body">
                    @if($stats['cash_movements']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Abertura</th>
                                        <th>Vendas</th>
                                        <th>Fechamento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stats['cash_movements']->take(5) as $movement)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($movement['date'])->format('d/m') }}</td>
                                        <td>R$ {{ number_format($movement['opening_amount'], 2, ',', '.') }}</td>
                                        <td>R$ {{ number_format($movement['total_sales'], 2, ',', '.') }}</td>
                                        <td>R$ {{ number_format($movement['closing_amount'] ?? 0, 2, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-cash-stack fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Nenhuma movimentação de caixa no período.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Análise Detalhada por Forma de Pagamento -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Análise Detalhada por Forma de Pagamento</h5>
        </div>
        <div class="card-body">
            @if($stats['payment_analysis']->count() > 0)
                @php
                    $totalPayments = $stats['payment_analysis']->sum('total');
                @endphp
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Forma de Pagamento</th>
                                <th>Quantidade</th>
                                <th>Valor Total</th>
                                <th>Percentual</th>
                                <th>Valor Médio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats['payment_analysis'] as $payment)
                            <tr>
                                <td>{{ $payment['method'] }}</td>
                                <td>{{ $payment['count'] }}</td>
                                <td>R$ {{ number_format($payment['total'], 2, ',', '.') }}</td>
                                <td>
                                    @php
                                        $percentage = $totalPayments > 0 ? ($payment['total'] / $totalPayments) * 100 : 0;
                                    @endphp
                                    <div class="d-flex align-items-center">
                                        <span class="me-2">{{ number_format($percentage, 1) }}%</span>
                                        <div class="progress flex-grow-1" style="height: 8px;">
                                            <div class="progress-bar" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>R$ {{ number_format($payment['count'] > 0 ? $payment['total'] / $payment['count'] : 0, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-credit-card fs-1 text-muted"></i>
                    <p class="text-muted mt-2">Nenhum pagamento encontrado no período selecionado.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Receita Diária
    const dailyRevenueCtx = document.getElementById('dailyRevenueChart').getContext('2d');
    const dailyRevenueData = @json($stats['daily_revenue']);
    
    new Chart(dailyRevenueCtx, {
        type: 'line',
        data: {
            labels: dailyRevenueData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' });
            }),
            datasets: [{
                label: 'Receita Diária',
                data: dailyRevenueData.map(item => item.revenue),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.1,
                fill: true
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
                            return 'Receita: R$ ' + context.parsed.y.toLocaleString('pt-BR', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            }
        }
    });

    // Gráfico de Formas de Pagamento
    const paymentMethodCtx = document.getElementById('paymentMethodChart').getContext('2d');
    const paymentData = @json($stats['payment_analysis']);
    
    new Chart(paymentMethodCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(paymentData).map(key => paymentData[key].method),
            datasets: [{
                data: Object.keys(paymentData).map(key => paymentData[key].total),
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF',
                    '#FF9F40'
                ]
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
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': R$ ' + context.parsed.toLocaleString('pt-BR', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
});

function exportFinancialReport(format) {
    const params = new URLSearchParams({
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value,
        format: format
    });
    
    window.open(`{{ route('reports.financial') }}/export?${params.toString()}`, '_blank');
}
</script>
@endpush
@endsection