@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="dashboard-welcome">
        <div class="welcome-content">
            <h1 class="welcome-title">Olá, {{ auth()->user()->name ?? 'Administrador' }}! 👋</h1>
            <p class="welcome-subtitle">Aqui está um resumo do seu negócio hoje</p>
            <p class="welcome-time">{{ now()->format('d/m/Y H:i') }}</p>
        </div>
        <div class="welcome-actions">
            <button class="btn-primary">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Nova Venda
            </button>
        </div>
    </div>

<!-- Seção de Cartões de Estatísticas -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Card: Vendas Hoje -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Vendas Hoje</p>
                <p class="text-2xl font-bold text-gray-900" id="todaySales">R$ 0,00</p>
                <p class="text-xs text-gray-500 mt-1" id="todaySalesCount">0 vendas realizadas</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i data-lucide="shopping-cart" class="w-6 h-6 text-blue-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-sm font-medium" id="salesGrowth">+0%</span>
            <span class="text-gray-500 text-sm ml-2">vs ontem</span>
        </div>
    </div>

    <!-- Card: Ticket Médio -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Ticket Médio</p>
                <p class="text-2xl font-bold text-gray-900" id="averageTicket">R$ 0,00</p>
                <p class="text-xs text-gray-500 mt-1" id="ticketComparison">vs ontem</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i data-lucide="trending-up" class="w-6 h-6 text-purple-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-sm font-medium" id="ticketGrowth">+0%</span>
            <span class="text-gray-500 text-sm ml-2">crescimento</span>
        </div>
    </div>

    <!-- Card: Meta do Mês -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Meta do Mês</p>
                <p class="text-2xl font-bold text-gray-900" id="monthlyGoal">0%</p>
                <p class="text-xs text-gray-500 mt-1" id="monthlyProgress">R$ 0 / R$ 0</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <i data-lucide="target" class="w-6 h-6 text-yellow-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-yellow-500 h-2 rounded-full progress-bar-dynamic" id="monthlyProgressBar" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <!-- Card: Valor do Estoque -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Valor do Estoque</p>
                <p class="text-2xl font-bold text-gray-900" id="stockValue">R$ 0,00</p>
                <p class="text-xs text-gray-500 mt-1" id="stockItems">0 itens ativos</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i data-lucide="package" class="w-6 h-6 text-green-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-blue-500 text-sm font-medium" id="lowStockCount">0 baixo</span>
            <span class="text-gray-500 text-sm ml-2">estoque</span>
        </div>
    </div>
</div>

<!-- Seção de KPIs Avançados -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card: Caixas Abertos -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Caixas Abertos</p>
                <p class="text-2xl font-bold text-gray-900" id="openCashRegisters">0</p>
                <p class="text-xs text-gray-500 mt-1" id="totalCashRegisters">de 0 caixas</p>
            </div>
            <div class="bg-emerald-100 p-3 rounded-full">
                <i data-lucide="cash-register" class="w-6 h-6 text-emerald-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-emerald-500 text-sm font-medium" id="cashFlow">R$ 0,00</span>
            <span class="text-gray-500 text-sm ml-2">fluxo hoje</span>
        </div>
    </div>

    <!-- Card: Conversão -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Taxa de Conversão</p>
                <p class="text-2xl font-bold text-gray-900" id="conversionRate">0%</p>
                <p class="text-xs text-gray-500 mt-1">vendas/visitas</p>
            </div>
            <div class="bg-indigo-100 p-3 rounded-full">
                <i data-lucide="percent" class="w-6 h-6 text-indigo-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-indigo-500 text-sm font-medium">Boa</span>
            <span class="text-gray-500 text-sm ml-2">performance</span>
        </div>
    </div>

    <!-- Card: Produto Top -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Produto Top</p>
                <p class="text-lg font-bold text-gray-900" id="bestProduct">-</p>
                <p class="text-xs text-gray-500 mt-1">mais vendido (30d)</p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i data-lucide="award" class="w-6 h-6 text-orange-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-orange-500 text-sm font-medium">Top</span>
            <span class="text-gray-500 text-sm ml-2">vendas</span>
        </div>
    </div>

    <!-- Card: Satisfação -->
    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Satisfação</p>
                <p class="text-2xl font-bold text-gray-900" id="customerSatisfaction">0.0</p>
                <p class="text-xs text-gray-500 mt-1">avaliação média</p>
            </div>
            <div class="bg-pink-100 p-3 rounded-full">
                <i data-lucide="heart" class="w-6 h-6 text-pink-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <div class="flex text-yellow-400">
                <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                <i data-lucide="star" class="w-3 h-3"></i>
            </div>
        </div>
    </div>
</div>

<!-- Seção de Gráficos e Tabelas -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Vendas dos Últimos 7 Dias -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Vendas dos Últimos 7 Dias</h3>
            <button type="button" class="text-gray-400 hover:text-gray-600 transition-colors" onclick="refreshSalesChart()">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
        </div>
        <div id="salesChartContainer">
            <canvas id="salesChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Alertas de Estoque -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Alertas de Estoque</h3>
            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                <span id="stockAlertsCount">0</span> alertas
            </span>
        </div>
        <div id="stockAlertsContainer">
            <div class="space-y-3">
                <!-- Estoque Baixo -->
                <div class="flex items-center p-3 bg-red-50 rounded-lg border border-red-200">
                    <div class="bg-red-100 p-2 rounded-full mr-3">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-red-900">Estoque Baixo</p>
                        <p class="text-xs text-red-700">5 produtos abaixo do mínimo</p>
                    </div>
                    <span class="text-red-600 font-bold">0</span>
                </div>

                <!-- Vencimento -->
                <div class="flex items-center p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                    <div class="bg-yellow-100 p-2 rounded-full mr-3">
                        <i data-lucide="clock" class="w-4 h-4 text-yellow-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-yellow-900">Vencimento</p>
                        <p class="text-xs text-yellow-700">3 produtos próximos ao vencimento</p>
                    </div>
                    <span class="text-yellow-600 font-bold">0</span>
                </div>

                <!-- Esgotados -->
                <div class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="bg-gray-100 p-2 rounded-full mr-3">
                        <i data-lucide="package-x" class="w-4 h-4 text-gray-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Esgotados</p>
                        <p class="text-xs text-gray-700">2 produtos sem estoque</p>
                    </div>
                    <span class="text-gray-600 font-bold">0</span>
                </div>
            </div>

            <button class="w-full mt-4 bg-primary-blue text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                Gerenciar Estoque
            </button>
        </div>
    </div>
</div>

<!-- Seção de Atividades Recentes e Ações Rápidas -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Top Produtos (30 dias) -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Produtos (30 dias)</h3>
        <div id="topProductsContainer">
            <div class="text-center py-8 text-gray-500">
                <i data-lucide="package" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>
                <p class="text-sm">Nenhum produto vendido ainda</p>
            </div>
        </div>
    </div>

    <!-- Atividades Recentes -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Atividades Recentes</h3>
        <div id="recentActivitiesContainer">
            <div class="text-center py-8 text-gray-500">
                <i data-lucide="activity" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>
                <p class="text-sm">Nenhuma atividade recente</p>
            </div>
        </div>
    </div>

    <!-- Ações Rápidas -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ações Rápidas</h3>
        <div class="space-y-3">
            <button class="w-full flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
                <div class="bg-blue-100 group-hover:bg-blue-200 p-2 rounded-full mr-3">
                    <i data-lucide="plus" class="w-4 h-4 text-blue-600"></i>
                </div>
                <span class="text-blue-900 font-medium">Nova Venda</span>
            </button>

            <button class="w-full flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group">
                <div class="bg-green-100 group-hover:bg-green-200 p-2 rounded-full mr-3">
                    <i data-lucide="package-plus" class="w-4 h-4 text-green-600"></i>
                </div>
                <span class="text-green-900 font-medium">Novo Produto</span>
            </button>

            <button class="w-full flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors group">
                <div class="bg-purple-100 group-hover:bg-purple-200 p-2 rounded-full mr-3">
                    <i data-lucide="file-text" class="w-4 h-4 text-purple-600"></i>
                </div>
                <span class="text-purple-900 font-medium">Novo Relatório</span>
            </button>

            <button class="w-full flex items-center p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-colors group">
                <div class="bg-yellow-100 group-hover:bg-yellow-200 p-2 rounded-full mr-3">
                    <i data-lucide="settings" class="w-4 h-4 text-yellow-600"></i>
                </div>
                <span class="text-yellow-900 font-medium">Configurações</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar ícones Lucide
    lucide.createIcons();
    
    // Carregar dados do dashboard
    loadDashboardData();
    
    // Inicializar gráfico de vendas
    initSalesChart();
});

// Função para carregar dados do dashboard
async function loadDashboardData() {
    try {
        const response = await axios.get('/dashboard-data');
        const data = response.data;
        
        // Atualizar cards de estatísticas
        updateStatsCards(data);
        
        // Atualizar alertas de estoque
        updateStockAlerts(data.stockAlerts || []);
        
        // Atualizar top produtos
        updateTopProducts(data.topProducts || []);
        
        // Atualizar atividades recentes
        updateRecentActivities(data.recentActivities || []);
        
    } catch (error) {
        console.error('Erro ao carregar dados do dashboard:', error);
        showAlert('Erro ao carregar dados do dashboard', 'error');
    }
}

// Função para atualizar cards de estatísticas
function updateStatsCards(data) {
    // Vendas hoje
    document.getElementById('todaySales').textContent = formatCurrency(data.sales?.today || 0);
    document.getElementById('todaySalesCount').textContent = `${data.sales?.count_today || 0} vendas realizadas`;
    
    // Crescimento de vendas
    const salesGrowth = data.sales?.growth_percentage || 0;
    const salesGrowthElement = document.getElementById('salesGrowth');
    salesGrowthElement.textContent = `${salesGrowth >= 0 ? '+' : ''}${salesGrowth}%`;
    salesGrowthElement.className = `text-sm font-medium ${salesGrowth >= 0 ? 'text-green-500' : 'text-red-500'}`;
    
    // Ticket médio
    document.getElementById('averageTicket').textContent = formatCurrency(data.sales?.average_ticket_today || 0);
    
    // Crescimento do ticket médio
    const ticketGrowth = data.sales?.ticket_growth_percentage || 0;
    const ticketGrowthElement = document.getElementById('ticketGrowth');
    ticketGrowthElement.textContent = `${ticketGrowth >= 0 ? '+' : ''}${ticketGrowth}%`;
    ticketGrowthElement.className = `text-sm font-medium ${ticketGrowth >= 0 ? 'text-green-500' : 'text-red-500'}`;
    
    // Meta do mês
    const monthlyPercentage = data.monthly_goal?.percentage || 0;
    document.getElementById('monthlyGoal').textContent = `${monthlyPercentage}%`;
    document.getElementById('monthlyProgress').textContent = 
        `${formatCurrency(data.monthly_goal?.current || 0)} / ${formatCurrency(data.monthly_goal?.target || 0)}`;
    document.getElementById('monthlyProgressBar').style.width = `${Math.min(monthlyPercentage, 100)}%`;
    
    // Valor do estoque
    document.getElementById('stockValue').textContent = formatCurrency(data.ingredients?.total_value || 0);
    document.getElementById('stockItems').textContent = `${data.ingredients?.active || 0} itens ativos`;
    document.getElementById('lowStockCount').textContent = `${data.ingredients?.low_stock || 0} baixo`;
    
    // Caixas abertos
    document.getElementById('openCashRegisters').textContent = data.cash?.open_registers || 0;
    document.getElementById('totalCashRegisters').textContent = `de ${data.cash?.total_registers || 0} caixas`;
    document.getElementById('cashFlow').textContent = formatCurrency(data.cash?.total_cash_flow || 0);
    
    // Taxa de conversão
    document.getElementById('conversionRate').textContent = `${data.performance?.conversion_rate || 0}%`;
    
    // Produto top
    document.getElementById('bestProduct').textContent = data.performance?.best_selling_product || '-';
    
    // Satisfação do cliente
    document.getElementById('customerSatisfaction').textContent = (data.performance?.customer_satisfaction || 0).toFixed(1);
}

// Função para atualizar alertas de estoque
function updateStockAlerts(alerts) {
    document.getElementById('stockAlertsCount').textContent = alerts.length;
}

// Função para atualizar top produtos
function updateTopProducts(products) {
    const container = document.getElementById('topProductsContainer');
    
    if (products.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i data-lucide="package" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>
                <p class="text-sm">Nenhum produto vendido ainda</p>
            </div>
        `;
        lucide.createIcons();
        return;
    }
    
    const html = products.slice(0, 5).map((product, index) => `
        <div class="flex items-center justify-between py-2 ${index < products.length - 1 ? 'border-b border-gray-100' : ''}">
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-900">${product.name}</p>
                <p class="text-xs text-gray-500">${product.quantity} vendidos</p>
            </div>
            <span class="text-sm font-bold text-gray-900">${formatCurrency(product.total)}</span>
        </div>
    `).join('');
    
    container.innerHTML = html;
}

// Função para atualizar atividades recentes
function updateRecentActivities(activities) {
    const container = document.getElementById('recentActivitiesContainer');
    
    if (activities.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i data-lucide="activity" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>
                <p class="text-sm">Nenhuma atividade recente</p>
            </div>
        `;
        lucide.createIcons();
        return;
    }
    
    const html = activities.slice(0, 5).map((activity, index) => `
        <div class="flex items-start py-2 ${index < activities.length - 1 ? 'border-b border-gray-100' : ''}">
            <div class="bg-blue-100 p-1 rounded-full mr-3 mt-1">
                <i data-lucide="circle" class="w-2 h-2 text-blue-600"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-900">${activity.description}</p>
                <p class="text-xs text-gray-500">${formatDate(activity.created_at)}</p>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = html;
    lucide.createIcons();
}

// Função para inicializar gráfico de vendas
function initSalesChart() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'],
            datasets: [{
                label: 'Vendas',
                data: [0, 0, 0, 0, 0, 0, 0],
                borderColor: '#1D4ED8',
                backgroundColor: 'rgba(29, 78, 216, 0.1)',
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
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Função para atualizar gráfico de vendas
function refreshSalesChart() {
    // Implementar lógica para atualizar dados do gráfico
    showAlert('Gráfico atualizado com sucesso!');
}
</script>
@endpush