@extends('layouts.app')

@section('title', 'Fechamento de Caixa')

@section('content')
<div class="row">
    <!-- Status do Caixa -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lock me-2"></i>
                    Fechamento de Caixa
                </h5>
            </div>
            <div class="card-body">
                <div class="row" id="cashInfo">
                    <div class="col-md-2">
                        <div class="text-center">
                            <h6 class="text-muted">Status</h6>
                            <span class="badge bg-secondary fs-6" id="cashStatus">Verificando...</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="text-center">
                            <h6 class="text-muted">Abertura</h6>
                            <small id="openingTime">--:--</small>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="text-center">
                            <h6 class="text-muted">Saldo Inicial</h6>
                            <h6 class="mb-0" id="initialAmount">R$ 0,00</h6>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="text-center">
                            <h6 class="text-muted">Saldo Sistema</h6>
                            <h6 class="mb-0 text-primary" id="systemAmount">R$ 0,00</h6>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="text-center">
                            <h6 class="text-muted">Vendas</h6>
                            <h6 class="mb-0 text-success" id="salesCount">0</h6>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="text-center">
                            <h6 class="text-muted">Total Vendas</h6>
                            <h6 class="mb-0 text-success" id="salesAmount">R$ 0,00</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumo de Vendas por Forma de Pagamento -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-credit-card me-2"></i>
                    Vendas por Forma de Pagamento
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Forma de Pagamento</th>
                                <th class="text-end">Qtd</th>
                                <th class="text-end">Valor</th>
                            </tr>
                        </thead>
                        <tbody id="paymentMethodsSummary">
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

    <!-- Movimentações do Dia -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-arrow-left-right me-2"></i>
                    Movimentações do Dia
                </h5>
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
                        <tbody id="movementsSummary">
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

    <!-- Conferência de Caixa -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calculator me-2"></i>
                    Conferência de Caixa
                </h5>
            </div>
            <div class="card-body">
                <form id="closingForm">
                    <div class="row">
                        <!-- Contagem de Dinheiro -->
                        <div class="col-lg-6">
                            <h6 class="mb-3">
                                <i class="bi bi-cash me-2"></i>
                                Contagem de Dinheiro em Caixa
                            </h6>
                            
                            <div class="row g-2 mb-3">
                                <!-- Notas -->
                                <div class="col-12">
                                    <label class="form-label fw-bold">Notas</label>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes200" class="form-label">R$ 200,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="notes200" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="notes200Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes100" class="form-label">R$ 100,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="notes100" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="notes100Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes50" class="form-label">R$ 50,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="notes50" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="notes50Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes20" class="form-label">R$ 20,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="notes20" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="notes20Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes10" class="form-label">R$ 10,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="notes10" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="notes10Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes5" class="form-label">R$ 5,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="notes5" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="notes5Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes2" class="form-label">R$ 2,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="notes2" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="notes2Total">R$ 0,00</span>
                                    </div>
                                </div>
                                
                                <!-- Moedas -->
                                <div class="col-12 mt-3">
                                    <label class="form-label fw-bold">Moedas</label>
                                </div>
                                <div class="col-md-6">
                                    <label for="coins1" class="form-label">R$ 1,00</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="coins1" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="coins1Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="coins050" class="form-label">R$ 0,50</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="coins050" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="coins050Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="coins025" class="form-label">R$ 0,25</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="coins025" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="coins025Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="coins010" class="form-label">R$ 0,10</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="coins010" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="coins010Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="coins005" class="form-label">R$ 0,05</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="coins005" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="coins005Total">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="coins001" class="form-label">R$ 0,01</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" class="form-control" id="coins001" min="0" value="0" onchange="calculateCash()">
                                        <span class="input-group-text" id="coins001Total">R$ 0,00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Resumo da Conferência -->
                        <div class="col-lg-6">
                            <h6 class="mb-3">
                                <i class="bi bi-clipboard-check me-2"></i>
                                Resumo da Conferência
                            </h6>
                            
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Saldo Inicial:</span>
                                        <span id="summaryInitial">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Vendas em Dinheiro:</span>
                                        <span id="summaryCashSales">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Suprimentos:</span>
                                        <span class="text-success" id="summarySupplies">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sangrias:</span>
                                        <span class="text-danger" id="summaryWithdrawals">R$ 0,00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <strong>Saldo Esperado:</strong>
                                        <strong id="expectedAmount">R$ 0,00</strong>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong>Valor Contado:</strong>
                                        <strong class="text-primary" id="countedAmount">R$ 0,00</strong>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between mb-3">
                                        <strong>Diferença:</strong>
                                        <strong id="difference" class="text-muted">R$ 0,00</strong>
                                    </div>
                                    
                                    <div class="mb-3 hidden" id="differenceAlert">
                                        <div class="alert alert-warning mb-0">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            <strong>Atenção!</strong> Há diferença entre o valor esperado e contado.
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="observations" class="form-label">Observações</label>
                                        <textarea class="form-control" id="observations" rows="3" 
                                                  placeholder="Observações sobre o fechamento..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-outline-secondary me-md-2" onclick="window.location.href='/cash'">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    Voltar
                                </button>
                                <button type="submit" class="btn btn-danger" id="closeBtn">
                                    <i class="bi bi-lock me-2"></i>
                                    Fechar Caixa
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmação -->
<div class="modal fade" id="confirmCloseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-lock me-2"></i>
                    Confirmar Fechamento de Caixa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Atenção!</strong> Esta operação não pode ser desfeita.
                </div>
                
                <div id="closingSummary">
                    <!-- Resumo será inserido aqui -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmCloseBtn">
                    <i class="bi bi-lock me-2"></i>
                    Confirmar Fechamento
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentCashOpening = null;
let salesSummary = {};
let movementsSummary = {};

// Inicializar página
document.addEventListener('DOMContentLoaded', function() {
    loadCashData();
    
    // Event listeners
    document.getElementById('closingForm').addEventListener('submit', handleClosing);
});

// Carregar dados do caixa
async function loadCashData() {
    try {
        const response = await axios.get('/cash/daily-report');
        const data = response.data.data;
        
        currentCashOpening = data.current_opening;
        
        if (!currentCashOpening) {
            showAlert('Caixa não está aberto!', 'warning');
            document.getElementById('closeBtn').disabled = true;
            return;
        }
        
        // Atualizar informações do caixa
        document.getElementById('cashStatus').textContent = 'Aberto';
        document.getElementById('cashStatus').className = 'badge bg-success fs-6';
        document.getElementById('openingTime').textContent = formatTime(currentCashOpening.created_at);
        document.getElementById('initialAmount').textContent = formatCurrency(currentCashOpening.initial_amount);
        document.getElementById('systemAmount').textContent = formatCurrency(currentCashOpening.current_amount);
        
        // Carregar resumos
        await loadSalesSummary();
        await loadMovementsSummary();
        
        // Atualizar resumo da conferência
        updateClosingSummary();
        
    } catch (error) {
        console.error('Erro ao carregar dados do caixa:', error);
        showAlert('Erro ao carregar informações do caixa', 'danger');
    }
}

// Carregar resumo de vendas
async function loadSalesSummary() {
    try {
        const response = await axios.get('/sales/summary', {
            params: {
                date: new Date().toISOString().split('T')[0]
            }
        });
        
        salesSummary = response.data.data;
        
        // Atualizar contadores
        document.getElementById('salesCount').textContent = salesSummary.total_sales || 0;
        document.getElementById('salesAmount').textContent = formatCurrency(salesSummary.total_amount || 0);
        
        // Atualizar tabela de formas de pagamento
        const tbody = document.getElementById('paymentMethodsSummary');
        tbody.innerHTML = '';
        
        if (salesSummary.payment_methods && salesSummary.payment_methods.length > 0) {
            salesSummary.payment_methods.forEach(method => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${method.name}</td>
                    <td class="text-end">${method.count}</td>
                    <td class="text-end">${formatCurrency(method.amount)}</td>
                `;
                tbody.appendChild(row);
            });
        } else {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center py-3 text-muted">
                        Nenhuma venda registrada
                    </td>
                </tr>
            `;
        }
        
    } catch (error) {
        console.error('Erro ao carregar resumo de vendas:', error);
    }
}

// Carregar resumo de movimentações
async function loadMovementsSummary() {
    try {
        const response = await axios.get('/cash/movements', {
            params: {
                date: new Date().toISOString().split('T')[0],
                summary: true
            }
        });
        
        movementsSummary = response.data.data;
        
        // Atualizar tabela de movimentações
        const tbody = document.getElementById('movementsSummary');
        tbody.innerHTML = '';
        
        const movements = [
            { type: 'Suprimentos', data: movementsSummary.supplies || { count: 0, amount: 0 } },
            { type: 'Sangrias', data: movementsSummary.withdrawals || { count: 0, amount: 0 } }
        ];
        
        movements.forEach(movement => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${movement.type}</td>
                <td class="text-end">${movement.data.count}</td>
                <td class="text-end">${formatCurrency(movement.data.amount)}</td>
            `;
            tbody.appendChild(row);
        });
        
    } catch (error) {
        console.error('Erro ao carregar resumo de movimentações:', error);
    }
}

// Calcular valores de dinheiro
function calculateCash() {
    const denominations = [
        { id: 'notes200', value: 200 },
        { id: 'notes100', value: 100 },
        { id: 'notes50', value: 50 },
        { id: 'notes20', value: 20 },
        { id: 'notes10', value: 10 },
        { id: 'notes5', value: 5 },
        { id: 'notes2', value: 2 },
        { id: 'coins1', value: 1 },
        { id: 'coins050', value: 0.5 },
        { id: 'coins025', value: 0.25 },
        { id: 'coins010', value: 0.10 },
        { id: 'coins005', value: 0.05 },
        { id: 'coins001', value: 0.01 }
    ];
    
    let total = 0;
    
    denominations.forEach(denom => {
        const quantity = parseInt(document.getElementById(denom.id).value) || 0;
        const subtotal = quantity * denom.value;
        total += subtotal;
        
        document.getElementById(denom.id + 'Total').textContent = formatCurrency(subtotal);
    });
    
    document.getElementById('countedAmount').textContent = formatCurrency(total);
    
    // Calcular diferença
    const expected = parseFloat(document.getElementById('expectedAmount').textContent.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    const difference = total - expected;
    
    const differenceElement = document.getElementById('difference');
    const differenceAlert = document.getElementById('differenceAlert');
    
    differenceElement.textContent = formatCurrency(Math.abs(difference));
    
    if (difference > 0) {
        differenceElement.className = 'text-success';
        differenceElement.textContent = '+' + differenceElement.textContent;
        differenceAlert.style.display = 'block';
    } else if (difference < 0) {
        differenceElement.className = 'text-danger';
        differenceElement.textContent = '-' + differenceElement.textContent;
        differenceAlert.style.display = 'block';
    } else {
        differenceElement.className = 'text-success';
        differenceAlert.style.display = 'none';
    }
}

// Atualizar resumo do fechamento
function updateClosingSummary() {
    if (!currentCashOpening || !salesSummary || !movementsSummary) return;
    
    const initial = currentCashOpening.initial_amount;
    const cashSales = salesSummary.payment_methods?.find(p => p.name === 'Dinheiro')?.amount || 0;
    const supplies = movementsSummary.supplies?.amount || 0;
    const withdrawals = movementsSummary.withdrawals?.amount || 0;
    
    const expected = initial + cashSales + supplies - withdrawals;
    
    document.getElementById('summaryInitial').textContent = formatCurrency(initial);
    document.getElementById('summaryCashSales').textContent = formatCurrency(cashSales);
    document.getElementById('summarySupplies').textContent = formatCurrency(supplies);
    document.getElementById('summaryWithdrawals').textContent = formatCurrency(withdrawals);
    document.getElementById('expectedAmount').textContent = formatCurrency(expected);
    
    calculateCash();
}

// Processar fechamento
function handleClosing(e) {
    e.preventDefault();
    
    const countedAmount = parseFloat(document.getElementById('countedAmount').textContent.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    const expectedAmount = parseFloat(document.getElementById('expectedAmount').textContent.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    const difference = countedAmount - expectedAmount;
    
    // Preparar resumo para o modal
    const summaryHtml = `
        <div class="row">
            <div class="col-md-6">
                <h6>Valores do Sistema</h6>
                <ul class="list-unstyled">
                    <li>Saldo Inicial: <strong>${formatCurrency(currentCashOpening.initial_amount)}</strong></li>
                    <li>Vendas em Dinheiro: <strong>${document.getElementById('summaryCashSales').textContent}</strong></li>
                    <li>Suprimentos: <strong class="text-success">${document.getElementById('summarySupplies').textContent}</strong></li>
                    <li>Sangrias: <strong class="text-danger">${document.getElementById('summaryWithdrawals').textContent}</strong></li>
                    <li class="border-top pt-2 mt-2">Saldo Esperado: <strong>${formatCurrency(expectedAmount)}</strong></li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Conferência Física</h6>
                <ul class="list-unstyled">
                    <li>Valor Contado: <strong>${formatCurrency(countedAmount)}</strong></li>
                    <li>Diferença: <strong class="${difference >= 0 ? 'text-success' : 'text-danger'}">${formatCurrency(Math.abs(difference))} ${difference >= 0 ? '(sobra)' : '(falta)'}</strong></li>
                </ul>
                
                ${document.getElementById('observations').value ? `
                <h6>Observações</h6>
                <p class="text-muted">${document.getElementById('observations').value}</p>
                ` : ''}
            </div>
        </div>
    `;
    
    document.getElementById('closingSummary').innerHTML = summaryHtml;
    
    // Configurar botão de confirmação
    document.getElementById('confirmCloseBtn').onclick = performClosing;
    
    // Mostrar modal
    const modal = new bootstrap.Modal(document.getElementById('confirmCloseModal'));
    modal.show();
}

// Executar fechamento
async function performClosing() {
    const countedAmount = parseFloat(document.getElementById('countedAmount').textContent.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    const expectedAmount = parseFloat(document.getElementById('expectedAmount').textContent.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    
    // Coletar contagem de dinheiro
    const cashCount = {};
    const denominations = ['notes200', 'notes100', 'notes50', 'notes20', 'notes10', 'notes5', 'notes2', 'coins1', 'coins050', 'coins025', 'coins010', 'coins005', 'coins001'];
    
    denominations.forEach(denom => {
        cashCount[denom] = parseInt(document.getElementById(denom).value) || 0;
    });
    
    const closingData = {
        counted_amount: countedAmount,
        expected_amount: expectedAmount,
        difference_amount: countedAmount - expectedAmount,
        cash_count: cashCount,
        observations: document.getElementById('observations').value
    };
    
    try {
        const response = await axios.post('/cash/close', closingData);
        
        if (response.data.success) {
            showAlert('Caixa fechado com sucesso!', 'success');
            
            // Fechar modal
            bootstrap.Modal.getInstance(document.getElementById('confirmCloseModal')).hide();
            
            // Redirecionar para página principal
            setTimeout(() => {
                window.location.href = '/cash';
            }, 2000);
        }
    } catch (error) {
        console.error('Erro ao fechar caixa:', error);
        showAlert(error.response?.data?.message || 'Erro ao fechar caixa', 'danger');
    }
}
</script>
@endpush