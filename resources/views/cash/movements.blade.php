@extends('layouts.app')

@section('title', 'Movimentações de Caixa')

@section('content')
<div class="row">
    <!-- Informações do Caixa Atual -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-cash-stack me-2"></i>
                    Status do Caixa
                </h5>
            </div>
            <div class="card-body">
                <div class="row" id="cashStatusInfo">
                    <div class="col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted">Status</h6>
                            <span class="badge bg-secondary fs-6" id="cashStatus">Verificando...</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted">Saldo Inicial</h6>
                            <h5 class="mb-0" id="initialAmount">R$ 0,00</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted">Saldo Atual</h6>
                            <h5 class="mb-0 text-primary" id="currentAmount">R$ 0,00</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted">Movimentações</h6>
                            <h5 class="mb-0" id="movementsCount">0</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ações de Movimentação -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    Suprimento de Caixa
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Adicionar dinheiro ao caixa</p>
                
                <form id="supplyForm">
                    <div class="mb-3">
                        <label for="supplyAmount" class="form-label">Valor do Suprimento</label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" class="form-control" id="supplyAmount" 
                                   step="0.01" min="0.01" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="supplyReason" class="form-label">Motivo</label>
                        <select class="form-select" id="supplyReason" required>
                            <option value="">Selecione o motivo...</option>
                            <option value="troco">Troco</option>
                            <option value="reposicao">Reposição</option>
                            <option value="ajuste">Ajuste</option>
                            <option value="outros">Outros</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="supplyOtherReason" style="display: none;">
                        <label for="supplyDescription" class="form-label">Descrição</label>
                        <textarea class="form-control" id="supplyDescription" rows="2" 
                                  placeholder="Descreva o motivo do suprimento..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-plus-circle me-2"></i>
                        Realizar Suprimento
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="bi bi-dash-circle me-2"></i>
                    Sangria de Caixa
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Retirar dinheiro do caixa</p>
                
                <form id="withdrawalForm">
                    <div class="mb-3">
                        <label for="withdrawalAmount" class="form-label">Valor da Sangria</label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" class="form-control" id="withdrawalAmount" 
                                   step="0.01" min="0.01" required>
                        </div>
                        <div class="form-text">
                            Saldo disponível: <span id="availableBalance">R$ 0,00</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="withdrawalReason" class="form-label">Motivo</label>
                        <select class="form-select" id="withdrawalReason" required>
                            <option value="">Selecione o motivo...</option>
                            <option value="deposito">Depósito Bancário</option>
                            <option value="pagamento">Pagamento</option>
                            <option value="despesa">Despesa</option>
                            <option value="ajuste">Ajuste</option>
                            <option value="outros">Outros</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="withdrawalOtherReason" style="display: none;">
                        <label for="withdrawalDescription" class="form-label">Descrição</label>
                        <textarea class="form-control" id="withdrawalDescription" rows="2" 
                                  placeholder="Descreva o motivo da sangria..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-dash-circle me-2"></i>
                        Realizar Sangria
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Histórico de Movimentações -->
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Histórico de Movimentações
                </h5>
                <div>
                    <button type="button" class="btn btn-light btn-sm" onclick="loadMovements()">
                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Atualizar
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="filterType" class="form-label">Tipo</label>
                        <select class="form-select form-select-sm" id="filterType" onchange="loadMovements()">
                            <option value="">Todos</option>
                            <option value="supply">Suprimento</option>
                            <option value="withdrawal">Sangria</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filterDate" class="form-label">Data</label>
                        <input type="date" class="form-control form-control-sm" id="filterDate" 
                               onchange="loadMovements()">
                    </div>
                    <div class="col-md-6">
                        <label for="filterReason" class="form-label">Motivo</label>
                        <input type="text" class="form-control form-control-sm" id="filterReason" 
                               placeholder="Buscar por motivo..." onkeyup="loadMovements()">
                    </div>
                </div>

                <!-- Tabela de Movimentações -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Data/Hora</th>
                                <th>Tipo</th>
                                <th>Valor</th>
                                <th>Motivo</th>
                                <th>Descrição</th>
                                <th>Usuário</th>
                                <th>Saldo Após</th>
                            </tr>
                        </thead>
                        <tbody id="movementsTable">
                            <tr id="loadingMovements">
                                <td colspan="7" class="text-center py-4">
                                    <div class="spinner-border spinner-border-sm me-2"></div>
                                    Carregando movimentações...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                <nav aria-label="Paginação de movimentações">
                    <ul class="pagination justify-content-center" id="movementsPagination">
                        <!-- Paginação será inserida aqui -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmação -->
<div class="modal fade" id="confirmationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationTitle">Confirmar Operação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmationBody">
                <!-- Conteúdo será inserido dinamicamente -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmButton">Confirmar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentCashOpening = null;

// Inicializar página
document.addEventListener('DOMContentLoaded', function() {
    loadCashStatus();
    loadMovements();
    
    // Event listeners
    document.getElementById('supplyForm').addEventListener('submit', handleSupply);
    document.getElementById('withdrawalForm').addEventListener('submit', handleWithdrawal);
    document.getElementById('supplyReason').addEventListener('change', toggleOtherReason);
    document.getElementById('withdrawalReason').addEventListener('change', toggleOtherReason);
    
    // Definir data atual como padrão
    document.getElementById('filterDate').value = new Date().toISOString().split('T')[0];
});

// Carregar status do caixa
async function loadCashStatus() {
    try {
        const response = await axios.get('/cash/daily-report');
        const data = response.data.data;
        
        currentCashOpening = data.current_opening;
        
        if (currentCashOpening) {
            document.getElementById('cashStatus').textContent = 'Aberto';
            document.getElementById('cashStatus').className = 'badge bg-success fs-6';
            
            document.getElementById('initialAmount').textContent = formatCurrency(currentCashOpening.initial_amount);
            document.getElementById('currentAmount').textContent = formatCurrency(currentCashOpening.current_amount);
            document.getElementById('availableBalance').textContent = formatCurrency(currentCashOpening.current_amount);
            
            // Habilitar formulários
            document.getElementById('supplyForm').style.display = 'block';
            document.getElementById('withdrawalForm').style.display = 'block';
        } else {
            document.getElementById('cashStatus').textContent = 'Fechado';
            document.getElementById('cashStatus').className = 'badge bg-danger fs-6';
            
            // Desabilitar formulários
            showAlert('Caixa fechado! Abra o caixa para realizar movimentações.', 'warning');
        }
        
        document.getElementById('movementsCount').textContent = data.movements_count || 0;
        
    } catch (error) {
        console.error('Erro ao carregar status do caixa:', error);
        showAlert('Erro ao carregar informações do caixa', 'danger');
    }
}

// Alternar campo "outros"
function toggleOtherReason(e) {
    const reasonSelect = e.target;
    const isSupply = reasonSelect.id === 'supplyReason';
    const otherField = document.getElementById(isSupply ? 'supplyOtherReason' : 'withdrawalOtherReason');
    
    if (reasonSelect.value === 'outros') {
        otherField.style.display = 'block';
        const textarea = otherField.querySelector('textarea');
        textarea.required = true;
    } else {
        otherField.style.display = 'none';
        const textarea = otherField.querySelector('textarea');
        textarea.required = false;
        textarea.value = '';
    }
}

// Realizar suprimento
function handleSupply(e) {
    e.preventDefault();
    
    if (!currentCashOpening) {
        showAlert('Caixa não está aberto!', 'danger');
        return;
    }
    
    const amount = parseFloat(document.getElementById('supplyAmount').value);
    const reason = document.getElementById('supplyReason').value;
    const description = document.getElementById('supplyDescription').value;
    
    const movementData = {
        type: 'supply',
        amount: amount,
        reason: reason,
        description: reason === 'outros' ? description : reason
    };
    
    showConfirmation(
        'Confirmar Suprimento',
        `Deseja adicionar <strong>${formatCurrency(amount)}</strong> ao caixa?<br>
         Motivo: <strong>${reason}</strong><br>
         ${description ? `Descrição: <strong>${description}</strong>` : ''}`,
        () => performMovement(movementData)
    );
}

// Realizar sangria
function handleWithdrawal(e) {
    e.preventDefault();
    
    if (!currentCashOpening) {
        showAlert('Caixa não está aberto!', 'danger');
        return;
    }
    
    const amount = parseFloat(document.getElementById('withdrawalAmount').value);
    const reason = document.getElementById('withdrawalReason').value;
    const description = document.getElementById('withdrawalDescription').value;
    
    if (amount > currentCashOpening.current_amount) {
        showAlert('Valor da sangria não pode ser maior que o saldo disponível!', 'danger');
        return;
    }
    
    const movementData = {
        type: 'withdrawal',
        amount: amount,
        reason: reason,
        description: reason === 'outros' ? description : reason
    };
    
    showConfirmation(
        'Confirmar Sangria',
        `Deseja retirar <strong>${formatCurrency(amount)}</strong> do caixa?<br>
         Motivo: <strong>${reason}</strong><br>
         ${description ? `Descrição: <strong>${description}</strong>` : ''}<br>
         <small class="text-muted">Saldo após operação: ${formatCurrency(currentCashOpening.current_amount - amount)}</small>`,
        () => performMovement(movementData)
    );
}

// Executar movimentação
async function performMovement(movementData) {
    try {
        const response = await axios.post('/cash/movement', movementData);
        
        if (response.data.success) {
            showAlert(`${movementData.type === 'supply' ? 'Suprimento' : 'Sangria'} realizada com sucesso!`, 'success');
            
            // Limpar formulários
            document.getElementById('supplyForm').reset();
            document.getElementById('withdrawalForm').reset();
            document.getElementById('supplyOtherReason').style.display = 'none';
            document.getElementById('withdrawalOtherReason').style.display = 'none';
            
            // Recarregar dados
            loadCashStatus();
            loadMovements();
        }
    } catch (error) {
        console.error('Erro ao realizar movimentação:', error);
        showAlert(error.response?.data?.message || 'Erro ao realizar movimentação', 'danger');
    }
}

// Carregar movimentações
async function loadMovements() {
    const tbody = document.getElementById('movementsTable');
    const loadingRow = document.getElementById('loadingMovements');
    
    // Mostrar loading
    loadingRow.style.display = 'table-row';
    
    // Remover linhas existentes
    const existingRows = tbody.querySelectorAll('tr:not(#loadingMovements)');
    existingRows.forEach(row => row.remove());
    
    try {
        const params = new URLSearchParams();
        
        const filterType = document.getElementById('filterType').value;
        const filterDate = document.getElementById('filterDate').value;
        const filterReason = document.getElementById('filterReason').value;
        
        if (filterType) params.append('type', filterType);
        if (filterDate) params.append('date', filterDate);
        if (filterReason) params.append('reason', filterReason);
        
        const response = await axios.get(`/cash/movements?${params.toString()}`);
        const movements = response.data.data;
        
        loadingRow.style.display = 'none';
        
        if (movements.length === 0) {
            const emptyRow = document.createElement('tr');
            emptyRow.innerHTML = `
                <td colspan="7" class="text-center py-4">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mb-0">Nenhuma movimentação encontrada</p>
                </td>
            `;
            tbody.appendChild(emptyRow);
            return;
        }
        
        movements.forEach(movement => {
            const row = document.createElement('tr');
            const typeClass = movement.type === 'supply' ? 'success' : 'warning';
            const typeIcon = movement.type === 'supply' ? 'plus-circle' : 'dash-circle';
            const typeText = movement.type === 'supply' ? 'Suprimento' : 'Sangria';
            
            row.innerHTML = `
                <td>${formatDateTime(movement.created_at)}</td>
                <td>
                    <span class="badge bg-${typeClass}">
                        <i class="bi bi-${typeIcon} me-1"></i>
                        ${typeText}
                    </span>
                </td>
                <td class="fw-bold">${formatCurrency(movement.amount)}</td>
                <td>${movement.reason}</td>
                <td>${movement.description || '-'}</td>
                <td>${movement.user?.name || 'Sistema'}</td>
                <td>${formatCurrency(movement.balance_after)}</td>
            `;
            tbody.appendChild(row);
        });
        
    } catch (error) {
        console.error('Erro ao carregar movimentações:', error);
        loadingRow.style.display = 'none';
        
        const errorRow = document.createElement('tr');
        errorRow.innerHTML = `
            <td colspan="7" class="text-center py-4 text-danger">
                <i class="bi bi-exclamation-triangle fs-1"></i>
                <p class="mb-0">Erro ao carregar movimentações</p>
            </td>
        `;
        tbody.appendChild(errorRow);
    }
}

// Mostrar modal de confirmação
function showConfirmation(title, body, callback) {
    document.getElementById('confirmationTitle').textContent = title;
    document.getElementById('confirmationBody').innerHTML = body;
    
    const confirmButton = document.getElementById('confirmButton');
    confirmButton.onclick = () => {
        callback();
        bootstrap.Modal.getInstance(document.getElementById('confirmationModal')).hide();
    };
    
    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    modal.show();
}
</script>
@endpush