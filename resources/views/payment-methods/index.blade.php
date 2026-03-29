@extends('layouts.app')

@section('title', 'Formas de Pagamento')

@section('content')
<div class="row">
    <!-- Header com botões de ação -->
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-credit-card me-2"></i>
                Formas de Pagamento
            </h4>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentMethodModal">
                    <i class="bi bi-plus-lg me-2"></i>
                    Nova Forma de Pagamento
                </button>
                <button type="button" class="btn btn-outline-info" onclick="reorderMethods()">
                    <i class="bi bi-arrow-up-down me-2"></i>
                    Reordenar
                </button>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="filterStatus" class="form-label">Status</label>
                        <select class="form-select" id="filterStatus" onchange="loadPaymentMethods()">
                            <option value="">Todos</option>
                            <option value="1">Ativo</option>
                            <option value="0">Inativo</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="filterSearch" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="filterSearch" placeholder="Nome da forma de pagamento..." onkeyup="searchPaymentMethods()">
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">
                            <i class="bi bi-x-circle me-2"></i>
                            Limpar Filtros
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Formas de Pagamento -->
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="card-title mb-0">
                    <i class="bi bi-list me-2"></i>
                    Lista de Formas de Pagamento
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Nome</th>
                                <th>Tipo</th>
                                <th class="text-center">Taxa (%)</th>
                                <th class="text-center">Prazo (dias)</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Ordem</th>
                                <th class="text-end">Estatísticas</th>
                                <th width="150" class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="paymentMethodsTable">
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="spinner-border spinner-border-sm me-2"></div>
                                    Carregando formas de pagamento...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Forma de Pagamento -->
<div class="modal fade" id="paymentMethodModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-credit-card me-2"></i>
                    <span id="modalTitle">Nova Forma de Pagamento</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="paymentMethodForm">
                <div class="modal-body">
                    <input type="hidden" id="methodId">
                    <input type="hidden" id="methodInternalName" value="">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="methodName" class="form-label">Nome *</label>
                            <input type="text" class="form-control" id="methodName" required maxlength="100">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="methodType" class="form-label">Tipo *</label>
                            <select class="form-select" id="methodType" required>
                                <option value="">Selecione o tipo</option>
                                <option value="cash">Dinheiro</option>
                                <option value="debit_card">Cartão de Débito</option>
                                <option value="credit_card">Cartão de Crédito</option>
                                <option value="pix">PIX</option>
                                <option value="bank_transfer">Transferência Bancária</option>
                                <option value="check">Cheque</option>
                                <option value="voucher">Vale/Voucher</option>
                                <option value="other">Outros</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="methodFeePercentage" class="form-label">Taxa (%)</label>
                            <input type="number" class="form-control" id="methodFeePercentage" min="0" max="100" step="0.01" value="0">
                            <small class="form-text text-muted">Taxa cobrada sobre o valor da transação</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="methodDaysToReceive" class="form-label">Prazo (dias)</label>
                            <input type="number" class="form-control" id="methodDaysToReceive" min="0" max="365" value="0">
                            <small class="form-text text-muted">Dias para recebimento (0 = à vista)</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="methodSortOrder" class="form-label">Ordem de Exibição</label>
                            <input type="number" class="form-control" id="methodSortOrder" min="1" value="1">
                            <small class="form-text text-muted">Ordem na lista (menor número = primeiro)</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="methodIsActive" checked>
                                <label class="form-check-label" for="methodIsActive">
                                    Ativo
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="methodRequiresAuth">
                                <label class="form-check-label" for="methodRequiresAuth">
                                    Requer Autorização
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="methodDescription" class="form-label">Descrição</label>
                        <textarea class="form-control" id="methodDescription" rows="3" maxlength="500"></textarea>
                        <small class="form-text text-muted">Descrição opcional da forma de pagamento</small>
                    </div>

                    <!-- Configurações Avançadas -->
                    <div class="accordion" id="advancedSettings">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdvanced">
                                    <i class="bi bi-gear me-2"></i>
                                    Configurações Avançadas
                                </button>
                            </h2>
                            <div id="collapseAdvanced" class="accordion-collapse collapse" data-bs-parent="#advancedSettings">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="methodMinAmount" class="form-label">Valor Mínimo</label>
                                            <input type="number" class="form-control" id="methodMinAmount" min="0" step="0.01">
                                            <small class="form-text text-muted">Valor mínimo para usar esta forma de pagamento</small>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="methodMaxAmount" class="form-label">Valor Máximo</label>
                                            <input type="number" class="form-control" id="methodMaxAmount" min="0" step="0.01">
                                            <small class="form-text text-muted">Valor máximo para usar esta forma de pagamento</small>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="methodAllowsChange">
                                                <label class="form-check-label" for="methodAllowsChange">
                                                    Permite Troco
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="methodRequiresDocument">
                                                <label class="form-check-label" for="methodRequiresDocument">
                                                    Requer Documento
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de Estatísticas -->
<div class="modal fade" id="statisticsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-graph-up me-2"></i>
                    Estatísticas da Forma de Pagamento
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="statisticsContent">
                    <div class="text-center py-4">
                        <div class="spinner-border"></div>
                        <p class="mt-2">Carregando estatísticas...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Reordenação -->
<div class="modal fade" id="reorderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-arrow-up-down me-2"></i>
                    Reordenar Formas de Pagamento
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Arraste os itens para reordenar:</p>
                <div id="sortableList" class="list-group">
                    <!-- Lista será preenchida dinamicamente -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="saveOrder()">
                    <i class="bi bi-check-lg me-2"></i>
                    Salvar Ordem
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
let paymentMethods = [];
let sortable = null;

/** Mapeia nome interno da API (ex.: money) para o "tipo" usado na UI */
function inferTypeFromInternalName(name) {
    const map = {
        money: 'cash',
        debit_card: 'debit_card',
        credit_card: 'credit_card',
        pix: 'pix',
        bank_transfer: 'bank_transfer',
        check: 'check',
        voucher: 'voucher',
    };
    return map[name] || 'other';
}

/** Normaliza registro da API para o formato esperado pela tabela/modal */
function normalizePaymentMethod(m) {
    const type = inferTypeFromInternalName(m.name);
    return {
        ...m,
        internal_name: m.name,
        label: m.display_name || m.name,
        type,
        is_active: !!m.active,
        days_to_receive: 0,
    };
}

// Inicializar página
document.addEventListener('DOMContentLoaded', function() {
    loadPaymentMethods();
    
    // Event listeners
    document.getElementById('paymentMethodForm').addEventListener('submit', savePaymentMethod);
    
    // Limpar formulário ao fechar modal
    document.getElementById('paymentMethodModal').addEventListener('hidden.bs.modal', function() {
        clearForm();
    });
});

// Carregar formas de pagamento
async function loadPaymentMethods() {
    try {
        const params = new URLSearchParams();
        
        const status = document.getElementById('filterStatus').value;
        if (status !== '') {
            params.append('active', status);
        }
        
        const response = await axios.get(`/payment-methods?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const body = response.data;
        const raw = Array.isArray(body?.data) ? body.data : [];
        paymentMethods = raw.map(normalizePaymentMethod);
        
        displayPaymentMethods();
        
    } catch (error) {
        console.error('Erro ao carregar formas de pagamento:', error);
        paymentMethods = [];
        displayPaymentMethods();
        showAlert('Erro ao carregar formas de pagamento', 'danger');
    }
}

// Exibir formas de pagamento
function displayPaymentMethods() {
    const tbody = document.getElementById('paymentMethodsTable');
    
    if (!Array.isArray(paymentMethods) || paymentMethods.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center py-4 text-muted">
                    <i class="bi bi-credit-card fs-1 d-block mb-2"></i>
                    Nenhuma forma de pagamento encontrada
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = '';
    
    paymentMethods.forEach((method, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${method.id}</td>
            <td>
                <div class="d-flex align-items-center">
                    <i class="bi ${getPaymentIcon(method.type)} me-2 text-primary"></i>
                    <div>
                        <div class="fw-bold">${method.label}</div>
                        ${method.description ? `<small class="text-muted">${method.description}</small>` : ''}
                    </div>
                </div>
            </td>
            <td>
                <span class="badge bg-secondary">${getPaymentTypeLabel(method.type)}</span>
            </td>
            <td class="text-center">
                ${method.fee_percentage > 0 ? `${method.fee_percentage}%` : '-'}
            </td>
            <td class="text-center">
                ${method.days_to_receive > 0 ? `${method.days_to_receive} dias` : 'À vista'}
            </td>
            <td class="text-center">
                <span class="badge ${method.is_active ? 'bg-success' : 'bg-danger'}">
                    ${method.is_active ? 'Ativo' : 'Inativo'}
                </span>
            </td>
            <td class="text-center">
                <span class="badge bg-info">${method.sort_order}</span>
            </td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-info" onclick="showStatistics(${method.id})">
                    <i class="bi bi-graph-up"></i>
                </button>
            </td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-primary" onclick="editPaymentMethod(${method.id})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-outline-${method.is_active ? 'warning' : 'success'}" 
                            onclick="toggleActive(${method.id})" title="${method.is_active ? 'Desativar' : 'Ativar'}">
                        <i class="bi bi-${method.is_active ? 'eye-slash' : 'eye'}"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="deletePaymentMethod(${method.id})" title="Excluir">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Buscar formas de pagamento
function searchPaymentMethods() {
    const search = document.getElementById('filterSearch').value.toLowerCase();
    
    if (search === '') {
        loadPaymentMethods();
        return;
    }
    
    const filtered = paymentMethods.filter(method => 
        (method.label || '').toLowerCase().includes(search) ||
        (method.internal_name || '').toLowerCase().includes(search) ||
        method.description?.toLowerCase().includes(search)
    );
    
    const originalMethods = paymentMethods;
    paymentMethods = filtered;
    displayPaymentMethods();
    paymentMethods = originalMethods;
}

// Limpar filtros
function clearFilters() {
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterSearch').value = '';
    loadPaymentMethods();
}

// Editar forma de pagamento
function editPaymentMethod(id) {
    const method = paymentMethods.find(m => m.id === id);
    if (!method) return;
    
    // Preencher formulário
    document.getElementById('methodId').value = method.id;
    document.getElementById('methodInternalName').value = method.internal_name || '';
    document.getElementById('methodName').value = method.display_name || method.label || '';
    document.getElementById('methodType').value = method.type;
    document.getElementById('methodFeePercentage').value = method.fee_percentage || 0;
    document.getElementById('methodDaysToReceive').value = method.days_to_receive || 0;
    document.getElementById('methodSortOrder').value = method.sort_order || 1;
    document.getElementById('methodIsActive').checked = method.is_active ?? method.active;
    document.getElementById('methodRequiresAuth').checked = method.requires_authorization || false;
    document.getElementById('methodDescription').value = method.description || '';
    
    // Configurações avançadas
    document.getElementById('methodMinAmount').value = method.min_amount || '';
    document.getElementById('methodMaxAmount').value = method.max_amount || '';
    document.getElementById('methodAllowsChange').checked = method.allows_change || false;
    document.getElementById('methodRequiresDocument').checked = method.requires_document || false;
    
    // Atualizar título do modal
    document.getElementById('modalTitle').textContent = 'Editar Forma de Pagamento';
    
    // Mostrar modal
    new bootstrap.Modal(document.getElementById('paymentMethodModal')).show();
}

// Salvar forma de pagamento
async function savePaymentMethod(e) {
    e.preventDefault();
    
    const type = document.getElementById('methodType').value;
    const displayName = document.getElementById('methodName').value.trim();
    const methodId = document.getElementById('methodId').value;
    const internalExisting = document.getElementById('methodInternalName').value.trim();
    const internalName = methodId ? internalExisting : `${type}_${Date.now()}`;

    const formData = {
        name: internalName,
        display_name: displayName,
        description: document.getElementById('methodDescription').value || null,
        requires_change: document.getElementById('methodAllowsChange').checked,
        requires_authorization: document.getElementById('methodRequiresAuth').checked,
        fee_percentage: parseFloat(document.getElementById('methodFeePercentage').value) || 0,
        fee_fixed: 0,
        active: document.getElementById('methodIsActive').checked,
        sort_order: parseInt(document.getElementById('methodSortOrder').value) || 1,
    };
    
    try {
        if (methodId) {
            // Atualizar
            await axios.put(`/payment-methods/${methodId}`, formData);
            showAlert('Forma de pagamento atualizada com sucesso!', 'success');
        } else {
            // Criar
            await axios.post('/payment-methods', formData);
            showAlert('Forma de pagamento criada com sucesso!', 'success');
        }
        
        // Fechar modal e recarregar lista
        bootstrap.Modal.getInstance(document.getElementById('paymentMethodModal')).hide();
        loadPaymentMethods();
        
    } catch (error) {
        console.error('Erro ao salvar forma de pagamento:', error);
        
        if (error.response?.data?.errors) {
            displayValidationErrors(error.response.data.errors);
        } else {
            showAlert('Erro ao salvar forma de pagamento', 'danger');
        }
    }
}

// Alternar status ativo/inativo
async function toggleActive(id) {
    try {
        await axios.post(`/payment-methods/${id}/toggle-active`);
        showAlert('Status alterado com sucesso!', 'success');
        loadPaymentMethods();
    } catch (error) {
        console.error('Erro ao alterar status:', error);
        showAlert('Erro ao alterar status', 'danger');
    }
}

// Excluir forma de pagamento
async function deletePaymentMethod(id) {
    const method = paymentMethods.find(m => m.id === id);
    if (!method) return;
    
    if (!confirm(`Tem certeza que deseja excluir a forma de pagamento "${method.label}"?`)) {
        return;
    }
    
    try {
        await axios.delete(`/payment-methods/${id}`);
        showAlert('Forma de pagamento excluída com sucesso!', 'success');
        loadPaymentMethods();
    } catch (error) {
        console.error('Erro ao excluir forma de pagamento:', error);
        
        if (error.response?.status === 409) {
            showAlert('Não é possível excluir esta forma de pagamento pois existem transações associadas', 'warning');
        } else {
            showAlert('Erro ao excluir forma de pagamento', 'danger');
        }
    }
}

// Mostrar estatísticas
async function showStatistics(id) {
    const modal = new bootstrap.Modal(document.getElementById('statisticsModal'));
    modal.show();
    
    try {
        const response = await axios.get(`/payment-methods/${id}/statistics`);
        const stats = response.data?.data;
        if (!stats) {
            throw new Error('Resposta inválida');
        }
        
        const content = document.getElementById('statisticsContent');
        content.innerHTML = `
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h4>${stats.total_transactions}</h4>
                            <p class="mb-0">Total de Transações</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h4>${formatCurrency(stats.total_amount)}</h4>
                            <p class="mb-0">Valor Total</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h4>${formatCurrency(stats.average_amount)}</h4>
                            <p class="mb-0">Valor Médio</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h4>${stats.usage_percentage}%</h4>
                            <p class="mb-0">% de Uso</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <h6 class="mt-4 mb-3">Últimas Transações</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Venda</th>
                            <th class="text-end">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${(stats.recent_transactions || []).map(transaction => `
                            <tr>
                                <td>${formatDateTime(transaction.created_at)}</td>
                                <td>${transaction.sale_number}</td>
                                <td class="text-end">${formatCurrency(transaction.amount)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
        
    } catch (error) {
        console.error('Erro ao carregar estatísticas:', error);
        document.getElementById('statisticsContent').innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Erro ao carregar estatísticas
            </div>
        `;
    }
}

// Reordenar formas de pagamento
function reorderMethods() {
    const modal = new bootstrap.Modal(document.getElementById('reorderModal'));
    
    // Preencher lista ordenável
    const list = document.getElementById('sortableList');
    list.innerHTML = '';
    
    // Ordenar por sort_order atual
    const sortedMethods = [...paymentMethods].sort((a, b) => a.sort_order - b.sort_order);
    
    sortedMethods.forEach(method => {
        const item = document.createElement('div');
        item.className = 'list-group-item d-flex align-items-center';
        item.dataset.id = method.id;
        item.innerHTML = `
            <i class="bi bi-grip-vertical me-3 text-muted"></i>
            <i class="bi ${getPaymentIcon(method.type)} me-2 text-primary"></i>
            <span>${method.label}</span>
            <span class="badge bg-secondary ms-auto">${method.sort_order}</span>
        `;
        list.appendChild(item);
    });
    
    // Inicializar Sortable
    if (sortable) {
        sortable.destroy();
    }
    
    sortable = Sortable.create(list, {
        handle: '.bi-grip-vertical',
        animation: 150,
        ghostClass: 'sortable-ghost'
    });
    
    modal.show();
}

// Salvar nova ordem
async function saveOrder() {
    const items = document.querySelectorAll('#sortableList .list-group-item');
    const order = Array.from(items).map((item, index) => ({
        id: parseInt(item.dataset.id),
        sort_order: index + 1
    }));
    
    try {
        await axios.post('/payment-methods/reorder', {
            payment_methods: order.map(o => ({ id: o.id, sort_order: o.sort_order })),
        });
        showAlert('Ordem atualizada com sucesso!', 'success');
        
        bootstrap.Modal.getInstance(document.getElementById('reorderModal')).hide();
        loadPaymentMethods();
        
    } catch (error) {
        console.error('Erro ao salvar ordem:', error);
        showAlert('Erro ao salvar ordem', 'danger');
    }
}

// Limpar formulário
function clearForm() {
    document.getElementById('paymentMethodForm').reset();
    document.getElementById('methodId').value = '';
    document.getElementById('methodInternalName').value = '';
    document.getElementById('modalTitle').textContent = 'Nova Forma de Pagamento';
    
    // Limpar erros de validação
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
}

// Exibir erros de validação
function displayValidationErrors(errors) {
    // Limpar erros anteriores
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
    
    // Mapear campos
    const fieldMap = {
        name: 'methodName',
        display_name: 'methodName',
        type: 'methodType',
        fee_percentage: 'methodFeePercentage',
        days_to_receive: 'methodDaysToReceive',
        sort_order: 'methodSortOrder',
        description: 'methodDescription',
        min_amount: 'methodMinAmount',
        max_amount: 'methodMaxAmount'
    };
    
    // Exibir erros
    Object.keys(errors).forEach(field => {
        const elementId = fieldMap[field];
        if (elementId) {
            const element = document.getElementById(elementId);
            const feedback = element.parentNode.querySelector('.invalid-feedback');
            
            element.classList.add('is-invalid');
            if (feedback) {
                feedback.textContent = errors[field][0];
            }
        }
    });
}

// Obter ícone da forma de pagamento
function getPaymentIcon(type) {
    const icons = {
        cash: 'bi-cash',
        debit_card: 'bi-credit-card',
        credit_card: 'bi-credit-card-2-front',
        pix: 'bi-qr-code',
        bank_transfer: 'bi-bank',
        check: 'bi-receipt',
        voucher: 'bi-ticket',
        other: 'bi-question-circle'
    };
    
    return icons[type] || 'bi-question-circle';
}

// Obter label do tipo de pagamento
function getPaymentTypeLabel(type) {
    const labels = {
        cash: 'Dinheiro',
        debit_card: 'Cartão de Débito',
        credit_card: 'Cartão de Crédito',
        pix: 'PIX',
        bank_transfer: 'Transferência',
        check: 'Cheque',
        voucher: 'Vale/Voucher',
        other: 'Outros'
    };
    
    return labels[type] || 'Desconhecido';
}
</script>

<style>
.sortable-ghost {
    opacity: 0.4;
}

.list-group-item {
    cursor: move;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}
</style>
@endpush