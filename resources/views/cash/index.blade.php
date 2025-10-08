@extends('layouts.app')

@section('title', 'Gerenciamento de Caixa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="bi bi-cash-stack me-2 text-primary"></i>
            Gerenciamento de Caixa
        </h1>
        <p class="text-muted mb-0">Controle de abertura, fechamento e movimentações do caixa</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#openCashModal">
            <i class="bi bi-plus-circle me-2"></i>
            Abrir Caixa
        </button>
    </div>
</div>

<!-- Status Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-0 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Caixa Atual</h6>
                        <h4 class="mb-0" id="currentCashStatus">Fechado</h4>
                    </div>
                    <i class="bi bi-cash-coin fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Saldo Inicial</h6>
                        <h4 class="mb-0" id="initialBalance">R$ 0,00</h4>
                    </div>
                    <i class="bi bi-wallet2 fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Vendas do Dia</h6>
                        <h4 class="mb-0" id="dailySales">R$ 0,00</h4>
                    </div>
                    <i class="bi bi-graph-up fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Saldo Atual</h6>
                        <h4 class="mb-0" id="currentBalance">R$ 0,00</h4>
                    </div>
                    <i class="bi bi-piggy-bank fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cash Operations -->
<div class="row mb-4 hidden" id="cashOperations">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-arrow-down-circle text-danger me-2"></i>
                    Sangria
                </h5>
            </div>
            <div class="card-body">
                <form id="withdrawalForm">
                    <div class="mb-3">
                        <label for="withdrawalAmount" class="form-label">Valor da Sangria</label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" class="form-control" id="withdrawalAmount" step="0.01" min="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="withdrawalReason" class="form-label">Motivo</label>
                        <textarea class="form-control" id="withdrawalReason" rows="2" placeholder="Descreva o motivo da sangria..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-arrow-down-circle me-2"></i>
                        Realizar Sangria
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-arrow-up-circle text-success me-2"></i>
                    Suprimento
                </h5>
            </div>
            <div class="card-body">
                <form id="supplyForm">
                    <div class="mb-3">
                        <label for="supplyAmount" class="form-label">Valor do Suprimento</label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" class="form-control" id="supplyAmount" step="0.01" min="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="supplyReason" class="form-label">Motivo</label>
                        <textarea class="form-control" id="supplyReason" rows="2" placeholder="Descreva o motivo do suprimento..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-arrow-up-circle me-2"></i>
                        Realizar Suprimento
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Cash History -->
<div class="card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="bi bi-clock-history me-2"></i>
            Histórico de Caixas
        </h5>
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadCashHistory()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Atualizar
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Data/Hora Abertura</th>
                        <th>Usuário</th>
                        <th class="text-end">Saldo Inicial</th>
                        <th class="text-end">Vendas</th>
                        <th class="text-end">Movimentações</th>
                        <th class="text-end">Saldo Final</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody id="cashHistoryTable">
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="loading">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Carregando...</span>
                                </div>
                            </div>
                            <p class="text-muted mb-0">Carregando histórico...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Open Cash -->
<div class="modal fade" id="openCashModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-cash-stack me-2"></i>
                    Abrir Caixa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="openCashForm">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Informe o valor inicial do caixa para começar as operações do dia.
                    </div>
                    
                    <div class="mb-3">
                        <label for="cashRegisterId" class="form-label">Caixa</label>
                        <select class="form-select" id="cashRegisterId" required>
                            <option value="">Selecione um caixa...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="initialAmount" class="form-label">Valor Inicial</label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" class="form-control" id="initialAmount" step="0.01" min="0" value="100.00" required>
                        </div>
                        <div class="form-text">Valor em dinheiro disponível no caixa para troco</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="openingNotes" class="form-label">Observações</label>
                        <textarea class="form-control" id="openingNotes" rows="3" placeholder="Observações sobre a abertura do caixa..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>
                        Abrir Caixa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Close Cash -->
<div class="modal fade" id="closeCashModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-lock me-2"></i>
                    Fechar Caixa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="closeCashForm">
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Confira os valores antes de fechar o caixa. Esta ação não pode ser desfeita.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Resumo do Caixa</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td>Saldo Inicial:</td>
                                    <td class="text-end" id="closingInitialBalance">R$ 0,00</td>
                                </tr>
                                <tr>
                                    <td>Total de Vendas:</td>
                                    <td class="text-end" id="closingTotalSales">R$ 0,00</td>
                                </tr>
                                <tr>
                                    <td>Sangrias:</td>
                                    <td class="text-end text-danger" id="closingWithdrawals">R$ 0,00</td>
                                </tr>
                                <tr>
                                    <td>Suprimentos:</td>
                                    <td class="text-end text-success" id="closingSupplies">R$ 0,00</td>
                                </tr>
                                <tr class="table-primary">
                                    <td><strong>Saldo Esperado:</strong></td>
                                    <td class="text-end"><strong id="expectedBalance">R$ 0,00</strong></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="actualAmount" class="form-label">Valor Real no Caixa</label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" class="form-control" id="actualAmount" step="0.01" min="0" required>
                                </div>
                                <div class="form-text">Conte o dinheiro físico no caixa</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Diferença</label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="text" class="form-control" id="difference" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="closingNotes" class="form-label">Observações do Fechamento</label>
                        <textarea class="form-control" id="closingNotes" rows="3" placeholder="Observações sobre o fechamento do caixa..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-lock me-2"></i>
                        Fechar Caixa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentCashOpening = null;

// Inicializar página
document.addEventListener('DOMContentLoaded', function() {
    loadCashRegisters();
    loadCurrentCashStatus();
    loadCashHistory();
    
    // Event listeners
    document.getElementById('openCashForm').addEventListener('submit', handleOpenCash);
    document.getElementById('closeCashForm').addEventListener('submit', handleCloseCash);
    document.getElementById('withdrawalForm').addEventListener('submit', handleWithdrawal);
    document.getElementById('supplyForm').addEventListener('submit', handleSupply);
    document.getElementById('actualAmount').addEventListener('input', calculateDifference);
});

// Carregar caixas disponíveis
async function loadCashRegisters() {
    try {
        const response = await axios.get('/cash');
        const cashRegisters = response.data.data;
        
        const select = document.getElementById('cashRegisterId');
        select.innerHTML = '<option value="">Selecione um caixa...</option>';
        
        cashRegisters.forEach(register => {
            const option = document.createElement('option');
            option.value = register.id;
            option.textContent = `${register.name} - ${register.location}`;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Erro ao carregar caixas:', error);
        showAlert('Erro ao carregar lista de caixas', 'danger');
    }
}

// Carregar status atual do caixa
async function loadCurrentCashStatus() {
    try {
        const response = await axios.get('/cash/daily-report');
        const data = response.data.data;
        
        if (data.current_opening) {
            currentCashOpening = data.current_opening;
            document.getElementById('currentCashStatus').textContent = 'Aberto';
            document.getElementById('initialBalance').textContent = formatCurrency(data.current_opening.initial_amount);
            document.getElementById('dailySales').textContent = formatCurrency(data.total_sales);
            document.getElementById('currentBalance').textContent = formatCurrency(data.current_balance);
            
            // Atualizar card de vendas com contador
            const salesCard = document.getElementById('dailySales');
            if (salesCard && data.sales_count > 0) {
                salesCard.parentElement.querySelector('h6').innerHTML = `Vendas do Dia <span class="badge bg-white text-info ms-1">${data.sales_count}</span>`;
            }
            
            // Mostrar operações de caixa
            document.getElementById('cashOperations').style.display = 'block';
            
            // Adicionar botão de fechar caixa
            const headerDiv = document.querySelector('.d-flex.justify-content-between.align-items-center.mb-4 > div:last-child');
            if (!document.getElementById('closeCashBtn')) {
                const closeCashBtn = document.createElement('button');
                closeCashBtn.id = 'closeCashBtn';
                closeCashBtn.className = 'btn btn-danger ms-2';
                closeCashBtn.innerHTML = '<i class="bi bi-lock me-2"></i>Fechar Caixa';
                closeCashBtn.onclick = () => openCloseCashModal();
                headerDiv.appendChild(closeCashBtn);
            }
        } else {
            document.getElementById('currentCashStatus').textContent = 'Fechado';
            document.getElementById('dailySales').textContent = 'R$ 0,00';
            document.getElementById('currentBalance').textContent = 'R$ 0,00';
            document.getElementById('cashOperations').style.display = 'none';
            
            // Remover botão de fechar caixa se existir
            const closeCashBtn = document.getElementById('closeCashBtn');
            if (closeCashBtn) {
                closeCashBtn.remove();
            }
        }
    } catch (error) {
        console.error('Erro ao carregar status do caixa:', error);
    }
}

// Carregar histórico de caixas
async function loadCashHistory() {
    try {
        const response = await axios.get('/cash/history');
        const cashOpenings = response.data.data;
        
        const tbody = document.getElementById('cashHistoryTable');
        tbody.innerHTML = '';
        
        if (cashOpenings.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mb-0">Nenhum histórico de caixa encontrado</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        cashOpenings.forEach(opening => {
            const row = document.createElement('tr');
            const salesInfo = opening.sales_count > 0 
                ? `<span class="badge bg-success">${opening.sales_count} venda(s)</span><br>${formatCurrency(opening.total_sales || 0)}` 
                : '<span class="text-muted">Nenhuma venda</span>';
            
            row.innerHTML = `
                <td>${formatDate(opening.opened_at)}</td>
                <td>
                    <strong>${opening.user.name}</strong>
                </td>
                <td class="text-end">${formatCurrency(opening.initial_amount)}</td>
                <td class="text-end">${salesInfo}</td>
                <td class="text-end">
                    ${opening.total_withdrawals > 0 ? `<span class="text-danger d-block">-${formatCurrency(opening.total_withdrawals)}</span>` : ''}
                    ${opening.total_supplies > 0 ? `<span class="text-success d-block">+${formatCurrency(opening.total_supplies)}</span>` : ''}
                    ${opening.total_withdrawals === 0 && opening.total_supplies === 0 ? '<span class="text-muted">-</span>' : ''}
                </td>
                <td class="text-end fw-bold">${opening.final_amount ? formatCurrency(opening.final_amount) : '<span class="text-muted">-</span>'}</td>
                <td>
                    <span class="badge bg-${opening.status === 'open' ? 'success' : 'secondary'}">
                        ${opening.status === 'open' ? 'Aberto' : 'Fechado'}
                    </span>
                </td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewCashDetails(${opening.id})" title="Ver Detalhes">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
    } catch (error) {
        console.error('Erro ao carregar histórico:', error);
        showAlert('Erro ao carregar histórico de caixas', 'danger');
    }
}

// Abrir caixa
async function handleOpenCash(e) {
    e.preventDefault();
    
    const formData = {
        cash_register_id: document.getElementById('cashRegisterId').value,
        initial_amount: parseFloat(document.getElementById('initialAmount').value),
        notes: document.getElementById('openingNotes').value
    };
    
    try {
        const response = await axios.post('/cash/open', formData);
        
        if (response.data.success) {
            showAlert('Caixa aberto com sucesso!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('openCashModal')).hide();
            loadCurrentCashStatus();
            loadCashHistory();
            document.getElementById('openCashForm').reset();
        }
    } catch (error) {
        console.error('Erro ao abrir caixa:', error);
        showAlert(error.response?.data?.message || 'Erro ao abrir caixa', 'danger');
    }
}

// Abrir modal de fechamento
async function openCloseCashModal() {
    if (!currentCashOpening) return;
    
    try {
        // Buscar dados atualizados do caixa
        const response = await axios.get('/cash/daily-report');
        const data = response.data.data;
        
        // Preencher dados do resumo
        document.getElementById('closingInitialBalance').textContent = formatCurrency(data.current_opening.initial_amount);
        document.getElementById('closingTotalSales').textContent = formatCurrency(data.total_sales);
        document.getElementById('closingWithdrawals').textContent = formatCurrency(data.total_withdrawals);
        document.getElementById('closingSupplies').textContent = formatCurrency(data.total_supplies);
        
        const expectedAmount = data.current_opening.initial_amount + data.total_sales - data.total_withdrawals + data.total_supplies;
        document.getElementById('expectedBalance').textContent = formatCurrency(expectedAmount);
        
        // Pré-preencher valor real com o esperado
        document.getElementById('actualAmount').value = expectedAmount.toFixed(2);
        calculateDifference();
        
        const modal = new bootstrap.Modal(document.getElementById('closeCashModal'));
        modal.show();
    } catch (error) {
        console.error('Erro ao carregar dados para fechamento:', error);
        showAlert('Erro ao carregar dados do caixa', 'danger');
    }
}

// Calcular diferença no fechamento
function calculateDifference() {
    const expected = parseFloat(document.getElementById('expectedBalance').textContent.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    const actual = parseFloat(document.getElementById('actualAmount').value) || 0;
    const difference = actual - expected;
    
    const diffInput = document.getElementById('difference');
    diffInput.value = formatCurrency(difference);
    diffInput.className = `form-control ${difference === 0 ? 'border-success' : difference > 0 ? 'border-warning' : 'border-danger'}`;
}

// Fechar caixa
async function handleCloseCash(e) {
    e.preventDefault();
    
    if (!currentCashOpening) return;
    
    const formData = {
        final_amount: parseFloat(document.getElementById('actualAmount').value),
        notes: document.getElementById('closingNotes').value
    };
    
    try {
        const response = await axios.post(`/cash/${currentCashOpening.id}/close`, formData);
        
        if (response.data.success) {
            showAlert('Caixa fechado com sucesso!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('closeCashModal')).hide();
            loadCurrentCashStatus();
            loadCashHistory();
            document.getElementById('closeCashForm').reset();
        }
    } catch (error) {
        console.error('Erro ao fechar caixa:', error);
        showAlert(error.response?.data?.message || 'Erro ao fechar caixa', 'danger');
    }
}

// Realizar sangria
async function handleWithdrawal(e) {
    e.preventDefault();
    
    if (!currentCashOpening) return;
    
    const formData = {
        type: 'withdrawal',
        amount: parseFloat(document.getElementById('withdrawalAmount').value),
        description: document.getElementById('withdrawalReason').value
    };
    
    try {
        const response = await axios.post(`/cash/${currentCashOpening.id}/movement`, formData);
        
        if (response.data.success) {
            showAlert('Sangria realizada com sucesso!', 'success');
            loadCurrentCashStatus();
            document.getElementById('withdrawalForm').reset();
        }
    } catch (error) {
        console.error('Erro ao realizar sangria:', error);
        showAlert(error.response?.data?.message || 'Erro ao realizar sangria', 'danger');
    }
}

// Realizar suprimento
async function handleSupply(e) {
    e.preventDefault();
    
    if (!currentCashOpening) return;
    
    const formData = {
        type: 'supply',
        amount: parseFloat(document.getElementById('supplyAmount').value),
        description: document.getElementById('supplyReason').value
    };
    
    try {
        const response = await axios.post(`/cash/${currentCashOpening.id}/movement`, formData);
        
        if (response.data.success) {
            showAlert('Suprimento realizado com sucesso!', 'success');
            loadCurrentCashStatus();
            document.getElementById('supplyForm').reset();
        }
    } catch (error) {
        console.error('Erro ao realizar suprimento:', error);
        showAlert(error.response?.data?.message || 'Erro ao realizar suprimento', 'danger');
    }
}

// Ver detalhes do caixa
function viewCashDetails(id) {
    // Implementar modal de detalhes
    console.log('Ver detalhes do caixa:', id);
}
</script>
@endpush