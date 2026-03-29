@extends('layouts.app')

@section('title', 'Relatório de Movimentação Diária')

@section('content')
<div class="row">
    <!-- Filtros -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-funnel me-2"></i>
                    Filtros do Relatório
                </h5>
            </div>
            <div class="card-body">
                <form id="filterForm">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="startDate" class="form-label">Data Inicial</label>
                            <input type="date" class="form-control" id="startDate" required>
                        </div>
                        <div class="col-md-3">
                            <label for="endDate" class="form-label">Data Final</label>
                            <input type="date" class="form-control" id="endDate" required>
                        </div>
                        <div class="col-md-3">
                            <label for="cashRegister" class="form-label">Caixa</label>
                            <select class="form-select" id="cashRegister">
                                <option value="">Todos os Caixas</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="reportType" class="form-label">Tipo de Relatório</label>
                            <select class="form-select" id="reportType">
                                <option value="summary">Resumo</option>
                                <option value="detailed">Detalhado</option>
                                <option value="comparative">Comparativo</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-search me-2"></i>
                                Gerar Relatório
                            </button>
                            <button type="button" class="btn btn-outline-success" onclick="exportReport()">
                                <i class="bi bi-download me-2"></i>
                                Exportar PDF
                            </button>
                            <button type="button" class="btn btn-outline-info" onclick="exportExcel()">
                                <i class="bi bi-file-earmark-excel me-2"></i>
                                Exportar Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Indicadores Principais -->
    <div class="col-12 mb-4" id="mainIndicators" style="display: none;">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total de Vendas</h6>
                                <h4 class="mb-0" id="totalSales">R$ 0,00</h4>
                                <small id="salesCount">0 vendas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-cart-check fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Dinheiro</h6>
                                <h4 class="mb-0" id="cashAmount">R$ 0,00</h4>
                                <small id="cashPercentage">0% do total</small>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-cash fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Cartão</h6>
                                <h4 class="mb-0" id="cardAmount">R$ 0,00</h4>
                                <small id="cardPercentage">0% do total</small>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-credit-card fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Ticket Médio</h6>
                                <h4 class="mb-0" id="averageTicket">R$ 0,00</h4>
                                <small id="ticketComparison">--</small>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-graph-up fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="col-12 mb-4" id="chartsSection" style="display: none;">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-pie-chart me-2"></i>
                            Vendas por Forma de Pagamento
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="paymentMethodsChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-bar-chart me-2"></i>
                            Vendas por Hora
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="hourlyChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabelas Detalhadas -->
    <div class="col-12" id="tablesSection" style="display: none;">
        <div class="row">
            <!-- Resumo por Forma de Pagamento -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-credit-card me-2"></i>
                            Resumo por Forma de Pagamento
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Forma de Pagamento</th>
                                        <th class="text-end">Qtd</th>
                                        <th class="text-end">Valor</th>
                                        <th class="text-end">%</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentMethodsTable">
                                    <tr>
                                        <td colspan="4" class="text-center py-3">
                                            <div class="spinner-border spinner-border-sm me-2"></div>
                                            Carregando...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Movimentações de Caixa -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-arrow-left-right me-2"></i>
                            Movimentações de Caixa
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th class="text-end">Qtd</th>
                                        <th class="text-end">Valor</th>
                                    </tr>
                                </thead>
                                <tbody id="movementsTable">
                                    <tr>
                                        <td colspan="3" class="text-center py-3">
                                            <div class="spinner-border spinner-border-sm me-2"></div>
                                            Carregando...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vendas Detalhadas -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-list-ul me-2"></i>
                            Vendas Detalhadas
                        </h6>
                        <div>
                            <button type="button" class="btn btn-light btn-sm" onclick="toggleSalesDetails()">
                                <i class="bi bi-eye me-1"></i>
                                <span id="toggleSalesText">Mostrar Detalhes</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body" id="salesDetailsBody" style="display: none;">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nº Venda</th>
                                        <th>Data/Hora</th>
                                        <th>Itens</th>
                                        <th class="text-end">Subtotal</th>
                                        <th class="text-end">Desconto</th>
                                        <th class="text-end">Total</th>
                                        <th>Pagamento</th>
                                        <th>Usuário</th>
                                    </tr>
                                </thead>
                                <tbody id="salesDetailsTable">
                                    <!-- Dados serão carregados aqui -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginação -->
                        <nav aria-label="Paginação de vendas">
                            <ul class="pagination justify-content-center" id="salesPagination">
                                <!-- Paginação será inserida aqui -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Análise Comparativa -->
            <div class="col-12" id="comparativeSection" style="display: none;">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-graph-up-arrow me-2"></i>
                            Análise Comparativa
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <canvas id="comparativeChart" height="300"></canvas>
                            </div>
                            <div class="col-lg-6">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Período</th>
                                                <th class="text-end">Vendas</th>
                                                <th class="text-end">Valor</th>
                                                <th class="text-end">Variação</th>
                                            </tr>
                                        </thead>
                                        <tbody id="comparativeTable">
                                            <!-- Dados comparativos -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
     style="background: rgba(0,0,0,0.5); z-index: 9999; display: none !important;">
    <div class="text-center text-white">
        <div class="spinner-border mb-3" role="status"></div>
        <h5>Gerando Relatório...</h5>
        <p>Por favor, aguarde...</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let reportData = null;
let charts = {};

// Inicializar página
document.addEventListener('DOMContentLoaded', function() {
    initializeDates();
    loadCashRegisters();
    
    // Event listeners
    document.getElementById('filterForm').addEventListener('submit', generateReport);
});

// Inicializar datas
function initializeDates() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('startDate').value = today;
    document.getElementById('endDate').value = today;
}

// Carregar caixas
async function loadCashRegisters() {
    try {
        const response = await axios.get('/cash');
        const registers = response.data.data;
        
        const select = document.getElementById('cashRegister');
        select.innerHTML = '<option value="">Todos os Caixas</option>';
        
        registers.forEach(register => {
            const option = document.createElement('option');
            option.value = register.id;
            option.textContent = register.name;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Erro ao carregar caixas:', error);
    }
}

// Gerar relatório
async function generateReport(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const params = new URLSearchParams();
    
    params.append('start_date', formData.get('startDate') || document.getElementById('startDate').value);
    params.append('end_date', formData.get('endDate') || document.getElementById('endDate').value);
    
    if (document.getElementById('cashRegister').value) {
        params.append('cash_register_id', document.getElementById('cashRegister').value);
    }
    
    params.append('type', document.getElementById('reportType').value);
    
    showLoading(true);
    
    try {
        const response = await axios.get(`/reports/daily?${params.toString()}`);
        reportData = response.data.data;
        
        displayReport();
        
    } catch (error) {
        console.error('Erro ao gerar relatório:', error);
        showAlert('Erro ao gerar relatório', 'danger');
    } finally {
        showLoading(false);
    }
}

// Exibir relatório
function displayReport() {
    if (!reportData) return;
    
    // Mostrar seções
    document.getElementById('mainIndicators').style.display = 'block';
    document.getElementById('chartsSection').style.display = 'block';
    document.getElementById('tablesSection').style.display = 'block';
    
    // Atualizar indicadores principais
    updateMainIndicators();
    
    // Atualizar gráficos
    updateCharts();
    
    // Atualizar tabelas
    updateTables();
    
    // Mostrar seção comparativa se necessário
    if (document.getElementById('reportType').value === 'comparative') {
        document.getElementById('comparativeSection').style.display = 'block';
        updateComparative();
    } else {
        document.getElementById('comparativeSection').style.display = 'none';
    }
}

// Atualizar indicadores principais
function updateMainIndicators() {
    const summary = reportData.summary;
    
    document.getElementById('totalSales').textContent = formatCurrency(summary.total_amount);
    document.getElementById('salesCount').textContent = `${summary.total_sales} vendas`;
    
    // Dinheiro
    const cashData = summary.payment_methods.find(p => p.name === 'Dinheiro') || { amount: 0 };
    const cashPercentage = summary.total_amount > 0 ? (cashData.amount / summary.total_amount * 100).toFixed(1) : 0;
    document.getElementById('cashAmount').textContent = formatCurrency(cashData.amount);
    document.getElementById('cashPercentage').textContent = `${cashPercentage}% do total`;
    
    // Cartão (soma de todos os cartões)
    const cardData = summary.payment_methods.filter(p => p.name.includes('Cartão'));
    const cardAmount = cardData.reduce((sum, card) => sum + card.amount, 0);
    const cardPercentage = summary.total_amount > 0 ? (cardAmount / summary.total_amount * 100).toFixed(1) : 0;
    document.getElementById('cardAmount').textContent = formatCurrency(cardAmount);
    document.getElementById('cardPercentage').textContent = `${cardPercentage}% do total`;
    
    // Ticket médio
    const averageTicket = summary.total_sales > 0 ? summary.total_amount / summary.total_sales : 0;
    document.getElementById('averageTicket').textContent = formatCurrency(averageTicket);
    document.getElementById('ticketComparison').textContent = `${summary.total_sales} vendas`;
}

// Atualizar gráficos
function updateCharts() {
    // Destruir gráficos existentes
    Object.values(charts).forEach(chart => chart.destroy());
    charts = {};
    
    // Gráfico de formas de pagamento
    createPaymentMethodsChart();
    
    // Gráfico por hora
    createHourlyChart();
}

// Criar gráfico de formas de pagamento
function createPaymentMethodsChart() {
    const ctx = document.getElementById('paymentMethodsChart').getContext('2d');
    const data = reportData.summary.payment_methods;
    
    charts.paymentMethods = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: data.map(item => item.name),
            datasets: [{
                data: data.map(item => item.amount),
                backgroundColor: [
                    '#28a745', '#007bff', '#ffc107', '#dc3545', 
                    '#6f42c1', '#fd7e14', '#20c997', '#6c757d'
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
                            const value = formatCurrency(context.raw);
                            const percentage = ((context.raw / reportData.summary.total_amount) * 100).toFixed(1);
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// Criar gráfico por hora
function createHourlyChart() {
    const ctx = document.getElementById('hourlyChart').getContext('2d');
    const hourlyData = reportData.hourly_sales || [];
    
    // Preparar dados para todas as horas (0-23)
    const hours = Array.from({length: 24}, (_, i) => i);
    const salesByHour = hours.map(hour => {
        const hourData = hourlyData.find(h => h.hour === hour);
        return hourData ? hourData.amount : 0;
    });
    
    charts.hourly = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: hours.map(h => `${h.toString().padStart(2, '0')}:00`),
            datasets: [{
                label: 'Vendas por Hora',
                data: salesByHour,
                backgroundColor: '#007bff',
                borderColor: '#0056b3',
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
                            return formatCurrency(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Vendas: ${formatCurrency(context.raw)}`;
                        }
                    }
                }
            }
        }
    });
}

// Atualizar tabelas
function updateTables() {
    updatePaymentMethodsTable();
    updateMovementsTable();
    updateSalesDetailsTable();
}

// Atualizar tabela de formas de pagamento
function updatePaymentMethodsTable() {
    const tbody = document.getElementById('paymentMethodsTable');
    const data = reportData.summary.payment_methods;
    const total = reportData.summary.total_amount;
    
    tbody.innerHTML = '';
    
    data.forEach(method => {
        const percentage = total > 0 ? (method.amount / total * 100).toFixed(1) : 0;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${method.name}</td>
            <td class="text-end">${method.count}</td>
            <td class="text-end">${formatCurrency(method.amount)}</td>
            <td class="text-end">${percentage}%</td>
        `;
        tbody.appendChild(row);
    });
}

// Atualizar tabela de movimentações
function updateMovementsTable() {
    const tbody = document.getElementById('movementsTable');
    const movements = reportData.movements || {};
    
    tbody.innerHTML = '';
    
    const movementTypes = [
        { key: 'supplies', name: 'Suprimentos', class: 'text-success' },
        { key: 'withdrawals', name: 'Sangrias', class: 'text-danger' }
    ];
    
    movementTypes.forEach(type => {
        const data = movements[type.key] || { count: 0, amount: 0 };
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${type.name}</td>
            <td class="text-end">${data.count}</td>
            <td class="text-end ${type.class}">${formatCurrency(data.amount)}</td>
        `;
        tbody.appendChild(row);
    });
}

// Atualizar tabela de vendas detalhadas
function updateSalesDetailsTable() {
    const tbody = document.getElementById('salesDetailsTable');
    const sales = reportData.sales || [];
    
    tbody.innerHTML = '';
    
    if (sales.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-4 text-muted">
                    Nenhuma venda encontrada no período
                </td>
            </tr>
        `;
        return;
    }
    
    sales.forEach(sale => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${sale.sale_number}</td>
            <td>${formatDateTime(sale.created_at)}</td>
            <td>${sale.items_count} itens</td>
            <td class="text-end">${formatCurrency(sale.subtotal_amount)}</td>
            <td class="text-end">${formatCurrency(sale.discount_amount)}</td>
            <td class="text-end fw-bold">${formatCurrency(sale.total_amount)}</td>
            <td>
                ${sale.payments.map(p => `
                    <small class="badge bg-secondary me-1">${p.method_name}: ${formatCurrency(p.amount)}</small>
                `).join('')}
            </td>
            <td>${sale.user?.name || 'Sistema'}</td>
        `;
        tbody.appendChild(row);
    });
}

// Alternar detalhes das vendas
function toggleSalesDetails() {
    const body = document.getElementById('salesDetailsBody');
    const text = document.getElementById('toggleSalesText');
    
    if (body.style.display === 'none') {
        body.style.display = 'block';
        text.textContent = 'Ocultar Detalhes';
    } else {
        body.style.display = 'none';
        text.textContent = 'Mostrar Detalhes';
    }
}

// Atualizar análise comparativa
function updateComparative() {
    // Implementar gráfico e tabela comparativa
    console.log('Análise comparativa:', reportData.comparative);
}

// Exportar relatório em PDF
function exportReport() {
    if (!reportData) {
        showAlert('Gere um relatório primeiro!', 'warning');
        return;
    }
    
    const params = new URLSearchParams({
        start_date: document.getElementById('startDate').value,
        end_date: document.getElementById('endDate').value,
        format: 'pdf'
    });
    
    if (document.getElementById('cashRegister').value) {
        params.append('cash_register_id', document.getElementById('cashRegister').value);
    }
    
    window.open(`{{ route('reports.daily.export') }}?${params.toString()}`, '_blank');
}

// Exportar relatório em Excel
function exportExcel() {
    if (!reportData) {
        showAlert('Gere um relatório primeiro!', 'warning');
        return;
    }
    
    const params = new URLSearchParams({
        start_date: document.getElementById('startDate').value,
        end_date: document.getElementById('endDate').value,
        format: 'excel'
    });
    
    if (document.getElementById('cashRegister').value) {
        params.append('cash_register_id', document.getElementById('cashRegister').value);
    }
    
    window.open(`{{ route('reports.daily.export') }}?${params.toString()}`, '_blank');
}

// Mostrar/ocultar loading
function showLoading(show) {
    const overlay = document.getElementById('loadingOverlay');
    overlay.style.display = show ? 'flex' : 'none';
}
</script>
@endpush