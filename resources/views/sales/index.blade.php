@extends('layouts.app')

@section('title', 'PDV - Ponto de Venda')

@section('content')
<div class="pdv-wrapper">
    <div class="pdv-layout">
        <!-- COLUNA ESQUERDA: 70% - Busca e Carrinho -->
        <div class="pdv-main">
            <!-- Header Minimalista -->
            <div class="pdv-header">
                <div class="pdv-header-left">
                    <h2 class="pdv-title">Ponto de Venda</h2>
                    <span class="pdv-subtitle">Venda rápida e intuitiva</span>
                </div>
                <div class="pdv-header-right">
                    <span class="pdv-cash-status" id="cashStatusBadge">
                        <i class="fas fa-circle-notch fa-spin"></i> Verificando...
                    </span>
                    <span class="pdv-time">{{ now()->format('H:i') }}</span>
                </div>
            </div>

            <!-- Busca de Produtos -->
            <div class="pdv-search-wrapper">
                <div class="row g-3">
                    <div class="col-lg-9">
                        <div class="pdv-search-box">
                            <i class="fas fa-search pdv-search-icon"></i>
                            <input type="text" 
                                   class="pdv-search-input" 
                                   id="productSearch" 
                                   placeholder="Buscar produto por nome ou código de barras..."
                                   autocomplete="off">
                            <button type="button" class="pdv-search-clear" onclick="clearSearch()" style="display: none;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <button type="button" class="pdv-btn-list-products" onclick="openProductListModal()">
                            <i class="fas fa-list me-2"></i>
                            Ver Todos
                        </button>
                    </div>
                </div>
                
                <!-- Sugestões -->
                <div id="productSuggestions" class="pdv-suggestions" style="display: none;">
                    <div class="list-group pdv-suggestions-list">
                        <!-- Sugestões aqui -->
                    </div>
                </div>
            </div>

            <!-- Carrinho -->
            <div class="pdv-cart">
                <div class="pdv-cart-header">
                    <h3 class="pdv-cart-title">
                        Itens <span id="itemCount" class="pdv-cart-count">0</span>
                    </h3>
                    <button type="button" class="pdv-btn-text text-danger" onclick="clearCart()">
                        <i class="fas fa-trash-alt me-1"></i> Limpar tudo
                    </button>
                </div>
                
                <div class="pdv-cart-items" id="cartItemsContainer">
                    <!-- Empty State -->
                    <div class="pdv-empty-state" id="emptyCartState">
                        <i class="fas fa-shopping-cart pdv-empty-icon"></i>
                        <p class="pdv-empty-text">Nenhum item adicionado</p>
                        <p class="pdv-empty-hint">Busque produtos acima para começar</p>
                    </div>
                    
                    <!-- Items List -->
                    <div id="cartItemsList" style="display: none;">
                        <!-- Itens do carrinho aqui -->
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUNA DIREITA: 30% - Resumo e Ações (Sticky) -->
        <div class="pdv-sidebar">
            <div class="pdv-sidebar-sticky">
                <!-- Total -->
                <div class="pdv-total-card">
                    <span class="pdv-total-label">Total</span>
                    <h1 class="pdv-total-value" id="totalDisplay">R$ 0,00</h1>
                    <span class="pdv-subtotal-info">
                        Subtotal: <strong id="subtotalDisplay">R$ 0,00</strong>
                    </span>
                </div>

                <!-- Desconto -->
                <div class="pdv-section">
                    <label class="pdv-label">
                        <i class="fas fa-tag"></i> Desconto
                    </label>
                    <div class="pdv-input-group">
                        <span class="pdv-input-prefix">R$</span>
                        <input type="number" 
                               class="pdv-input" 
                               id="discountInput" 
                               step="0.01" 
                               min="0" 
                               value="0" 
                               placeholder="0,00">
                    </div>
                </div>

                <!-- Cliente -->
                <div class="pdv-section">
                    <label class="pdv-label">
                        <i class="fas fa-user"></i> Cliente
                    </label>
                    <input type="text" 
                           class="pdv-input mb-2" 
                           id="customerName" 
                           placeholder="Nome (opcional)">
                    <input type="text" 
                           class="pdv-input" 
                           id="customerDocument" 
                           placeholder="CPF/CNPJ (opcional)">
                </div>

                <div class="pdv-divider"></div>

                <!-- Pagamentos Adicionados -->
                <div id="paymentsSection" style="display: none;">
                    <div class="pdv-section">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="pdv-label mb-0">
                                <i class="fas fa-money-bill-wave"></i> Pagamentos
                            </label>
                            <button class="pdv-btn-text text-danger" onclick="clearPayments()">
                                Limpar
                            </button>
                        </div>
                        <div id="paymentsContainer" class="pdv-payments-list">
                            <!-- Pagamentos aqui -->
                        </div>
                    </div>
                    <div class="pdv-divider"></div>
                </div>

                <!-- Status de Pagamento -->
                <div class="pdv-payment-status">
                    <div class="pdv-status-row">
                        <span>Restante</span>
                        <strong id="remainingDisplay" class="text-warning">R$ 0,00</strong>
                    </div>
                    <div class="pdv-status-row">
                        <span>Pago</span>
                        <strong id="totalPaidDisplay" class="text-success">R$ 0,00</strong>
                    </div>
                    <div class="pdv-status-row">
                        <span>Troco</span>
                        <strong id="changeDisplay" class="text-info">R$ 0,00</strong>
                    </div>
                </div>

                <div class="pdv-divider"></div>

                <!-- Botões de Pagamento -->
                <div class="pdv-section">
                    <label class="pdv-label mb-3">
                        Adicionar Pagamento
                        <small class="text-muted d-block fw-normal mt-1" style="font-size: 0.75rem;">
                            💡 Clique para adicionar. Pode usar múltiplos métodos!
                        </small>
                    </label>
                    <div id="paymentMethodsButtons" class="pdv-payment-buttons">
                        <div class="text-center py-3">
                            <div class="spinner-border spinner-border-sm" role="status"></div>
                        </div>
                    </div>
                </div>

                <!-- Botão Finalizar -->
                <button type="button" 
                        class="pdv-btn-primary" 
                        id="finalizeSaleBtn" 
                        onclick="finalizeSale()" 
                        disabled>
                    <i class="fas fa-check-circle me-2"></i>
                    Finalizar Venda
                    <span class="pdv-btn-subtitle">Pressione F2</span>
                </button>

                <!-- Ação Secundária -->
                <button type="button" class="pdv-btn-secondary" onclick="viewHistory()">
                    <i class="fas fa-history me-2"></i>
                    Histórico de Vendas
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Adicionar Pagamento -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pdv-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-money-bill-wave me-2 text-success"></i>
                    Adicionar Pagamento
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="paymentForm">
                <div class="modal-body">
                    <div class="alert alert-info border-0 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Restante a pagar:</strong>
                                <br>
                                <small class="text-muted">Você pode pagar o valor total ou parcial</small>
                            </div>
                            <span id="remainingToPay" class="fs-3 fw-bold">R$ 0,00</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="paymentMethod" class="form-label fw-bold">Método de Pagamento *</label>
                        <select class="form-select form-select-lg" id="paymentMethod" required>
                            <option value="">Selecione...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="paymentAmount" class="form-label fw-bold">
                            Valor do Pagamento *
                            <small class="text-muted fw-normal">(pode ser parcial)</small>
                        </label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-success text-white fw-bold">R$</span>
                            <input type="number" class="form-control text-end fw-bold" id="paymentAmount" 
                                   step="0.01" min="0.01" placeholder="0,00" required>
                        </div>
                        <small class="text-muted">
                            💡 Dica: Pode pagar menos que o restante e adicionar outro pagamento depois
                        </small>
                    </div>
                    
                    <!-- Campos para Dinheiro -->
                    <div id="cashPaymentFields" style="display: none;">
                        <div class="card bg-light border-0 mb-3">
                            <div class="card-body">
                                <label for="receivedAmount" class="form-label fw-bold">Valor Recebido</label>
                                <div class="input-group input-group-lg mb-3">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" class="form-control text-end" id="receivedAmount" 
                                           step="0.01" min="0" placeholder="0,00">
                                </div>
                                
                                <div class="alert alert-success border-0 mb-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong>Troco:</strong>
                                        <span class="fs-4 fw-bold" id="changeAmount">R$ 0,00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Campos para Cartão -->
                    <div id="cardPaymentFields" style="display: none;">
                        <div class="mb-3">
                            <label for="authorizationCode" class="form-label">Código de Autorização (NSU)</label>
                            <input type="text" class="form-control" id="authorizationCode" 
                                   placeholder="Digite o código">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success btn-lg px-4">
                        <i class="fas fa-plus-circle me-2"></i>
                        Adicionar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Lista de Produtos -->
<div class="modal fade" id="productListModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content pdv-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-boxes me-2 text-primary"></i>
                    Todos os Produtos
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <input type="text" 
                           class="form-control form-control-lg" 
                           id="modalProductSearch" 
                           placeholder="Filtrar produtos...">
                </div>
                <div id="productListContainer" class="row g-3">
                    <div class="col-12 text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="text-muted mt-3 mb-0">Carregando produtos...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Confirmação de Venda -->
<div class="modal fade" id="confirmSaleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pdv-modal">
            <div class="modal-body text-center p-5">
                <div class="pdv-success-icon mb-4">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="fw-bold mb-2">Venda Finalizada!</h3>
                <p class="text-muted mb-4">Venda #<span id="completedSaleNumber"></span> registrada com sucesso</p>
                
                <div class="row text-center mb-4">
                    <div class="col-4">
                        <div class="pdv-summary-item">
                            <span class="pdv-summary-label">Total</span>
                            <span id="completedTotal" class="pdv-summary-value">R$ 0,00</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="pdv-summary-item">
                            <span class="pdv-summary-label">Pago</span>
                            <span id="completedPaid" class="pdv-summary-value text-success">R$ 0,00</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="pdv-summary-item">
                            <span class="pdv-summary-label">Troco</span>
                            <span id="completedChange" class="pdv-summary-value text-info">R$ 0,00</span>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-dark btn-lg" onclick="printReceipt()">
                        <i class="fas fa-print me-2"></i> Imprimir Cupom
                    </button>
                    <button type="button" class="btn btn-danger" onclick="downloadReceiptPdf()">
                        <i class="fas fa-file-pdf me-2"></i> Baixar PDF
                    </button>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-success btn-lg w-100" onclick="closeModalAndNewSale()">
                    <i class="fas fa-plus-circle me-2"></i> Nova Venda
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Histórico -->
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-history me-2"></i>
                    Histórico de Vendas
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nº Venda</th>
                                <th>Data/Hora</th>
                                <th>Cliente</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="historyTableBody">
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status"></div>
                                    <p class="text-muted mt-2 mb-0">Carregando...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ===== VARIÁVEIS GLOBAIS =====
let cart = [];
let payments = [];
let paymentMethods = [];
let currentSaleId = null;
let cashOpening = null;

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function() {
    initializePOS();
    setupEventListeners();
    setupKeyboardShortcuts();
});

async function initializePOS() {
    await checkCashStatus();
    await loadPaymentMethods();
    document.getElementById('productSearch').focus();
}

function setupEventListeners() {
    const searchInput = document.getElementById('productSearch');
    searchInput.addEventListener('input', handleProductSearchInput);
    searchInput.addEventListener('keypress', handleProductSearchKeypress);
    searchInput.addEventListener('focus', () => {
        if (searchInput.value.length >= 2) {
            document.getElementById('productSuggestions').style.display = 'block';
        }
    });
    
    document.getElementById('discountInput').addEventListener('input', updateTotals);
    document.getElementById('paymentForm').addEventListener('submit', handleAddPayment);
    document.getElementById('paymentMethod').addEventListener('change', handlePaymentMethodChange);
    document.getElementById('receivedAmount').addEventListener('input', calculateChange);
    document.getElementById('paymentAmount').addEventListener('input', updateRemainingDisplay);
    
    // Click fora fecha sugestões
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.pdv-search-wrapper')) {
            document.getElementById('productSuggestions').style.display = 'none';
        }
    });
}

function setupKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F2') {
            e.preventDefault();
            if (!document.getElementById('finalizeSaleBtn').disabled) {
                finalizeSale();
            }
        }
        
        if (e.key === 'F4') {
            e.preventDefault();
            document.getElementById('productSearch').focus();
        }
        
        if (e.key === 'Escape') {
            document.getElementById('productSearch').value = '';
            document.getElementById('productSuggestions').style.display = 'none';
            document.querySelector('.pdv-search-clear').style.display = 'none';
        }
    });
}

function clearSearch() {
    document.getElementById('productSearch').value = '';
    document.getElementById('productSuggestions').style.display = 'none';
    document.querySelector('.pdv-search-clear').style.display = 'none';
    document.getElementById('productSearch').focus();
}

// ===== VERIFICAÇÃO DE CAIXA =====
async function checkCashStatus() {
    try {
        const response = await axios.get('/cash/daily-report');
        const data = response.data.data;
        
        const statusElement = document.getElementById('cashStatusBadge');
        
        if (data.current_opening) {
            cashOpening = data.current_opening;
            statusElement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Caixa Aberto';
            statusElement.className = 'pdv-cash-status open';
        } else {
            statusElement.innerHTML = '<i class="fas fa-times-circle me-1"></i> Caixa Fechado';
            statusElement.className = 'pdv-cash-status closed';
            showAlert('⚠️ Nenhum caixa está aberto. Abra um caixa para realizar vendas.', 'warning');
            document.getElementById('finalizeSaleBtn').disabled = true;
        }
    } catch (error) {
        console.error('Erro ao verificar caixa:', error);
    }
}

// ===== BUSCA DE PRODUTOS =====
let searchTimeout;

function handleProductSearchInput(e) {
    const query = e.target.value.trim();
    const clearBtn = document.querySelector('.pdv-search-clear');
    
    clearBtn.style.display = query.length > 0 ? 'block' : 'none';
    
    clearTimeout(searchTimeout);
    
    if (query.length >= 2) {
        searchTimeout = setTimeout(() => searchProducts(query), 300);
    } else {
        document.getElementById('productSuggestions').style.display = 'none';
    }
}

function handleProductSearchKeypress(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const query = e.target.value.trim();
        if (query) {
            searchProducts(query, true);
        }
    }
}

async function searchProducts(query, addFirst = false) {
    try {
        const response = await axios.get('/sales/search-products', {
            params: { query }
        });
        
        const products = response.data.data;
        
        if (products.length === 0) {
            showAlert('Nenhum produto encontrado', 'warning');
            return;
        }
        
        if (addFirst && products.length === 1) {
            addToCart(products[0]);
            clearSearch();
        } else {
            showProductSuggestions(products);
        }
    } catch (error) {
        console.error('Erro ao buscar produtos:', error);
        showAlert('Erro ao buscar produtos', 'danger');
    }
}

function showProductSuggestions(products) {
    const container = document.getElementById('productSuggestions');
    const listGroup = container.querySelector('.pdv-suggestions-list');
    
    listGroup.innerHTML = '';
    
    products.forEach(product => {
        const item = document.createElement('a');
        item.href = '#';
        item.className = 'list-group-item';
        item.onclick = (e) => {
            e.preventDefault();
            addToCart(product);
            clearSearch();
        };
        item.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong class="d-block">${product.name}</strong>
                    <small class="text-muted">
                        ${product.code || 'Sem código'} • ${product.category}
                    </small>
                </div>
                <div class="text-end">
                    <div class="fs-5 fw-bold text-success">${formatCurrency(product.price)}</div>
                    <small class="text-muted">${product.stock}</small>
                </div>
            </div>
        `;
        listGroup.appendChild(item);
    });
    
    container.style.display = 'block';
}

function openProductListModal() {
    const modal = new bootstrap.Modal(document.getElementById('productListModal'));
    modal.show();
    loadAllProducts();
}

async function loadAllProducts() {
    try {
        const response = await axios.get('/sales/search-products', {
            params: { query: '' }
        });
        
        const products = response.data.data;
        const container = document.getElementById('productListContainer');
        container.innerHTML = '';
        
        if (products.length === 0) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Nenhum produto cadastrado</p>
                </div>
            `;
            return;
        }
        
        products.forEach(product => {
            const col = document.createElement('div');
            col.className = 'col-lg-3 col-md-4 col-sm-6';
            col.innerHTML = `
                <div class="pdv-product-card" onclick="addToCartAndCloseModal(${JSON.stringify(product).replace(/"/g, '&quot;')})">
                    <div class="pdv-product-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h6 class="pdv-product-name">${product.name}</h6>
                    <p class="pdv-product-code">${product.code || 'Sem código'}</p>
                    <div class="pdv-product-price">${formatCurrency(product.price)}</div>
                    <small class="pdv-product-stock">
                        <i class="fas fa-check-circle text-success me-1"></i>${product.stock}
                    </small>
                </div>
            `;
            container.appendChild(col);
        });
        
        // Setup filtro do modal
        document.getElementById('modalProductSearch').oninput = (e) => {
            const query = e.target.value.toLowerCase();
            const cards = container.querySelectorAll('.col-lg-3');
            
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(query) ? 'block' : 'none';
            });
        };
    } catch (error) {
        console.error('Erro ao carregar produtos:', error);
        const container = document.getElementById('productListContainer');
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <p class="text-danger">Erro ao carregar produtos</p>
            </div>
        `;
    }
}

function addToCartAndCloseModal(product) {
    addToCart(product);
    const modal = bootstrap.Modal.getInstance(document.getElementById('productListModal'));
    if (modal) {
        modal.hide();
    }
}

// ===== CARRINHO =====
function addToCart(product, quantity = 1) {
    const existingItem = cart.find(item => item.code === product.code);
    
    if (existingItem) {
        existingItem.quantity += quantity;
        existingItem.subtotal = existingItem.quantity * existingItem.price;
    } else {
        cart.push({
            id: product.id || null,
            name: product.name,
            code: product.code,
            price: parseFloat(product.price),
            quantity: quantity,
            subtotal: parseFloat(product.price) * quantity,
            stock: product.stock || 'N/A'
        });
    }
    
    updateCartDisplay();
    updateTotals();
    showAlert(`✅ ${product.name} adicionado`, 'success');
}

function updateCartDisplay() {
    const emptyState = document.getElementById('emptyCartState');
    const itemsList = document.getElementById('cartItemsList');
    const itemCount = document.getElementById('itemCount');
    
    itemCount.textContent = cart.length;
    
    if (cart.length === 0) {
        emptyState.style.display = 'block';
        itemsList.style.display = 'none';
        return;
    }
    
    emptyState.style.display = 'none';
    itemsList.style.display = 'block';
    itemsList.innerHTML = '';
    
    cart.forEach((item, index) => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'pdv-cart-item';
        itemDiv.innerHTML = `
            <div class="pdv-item-header">
                <div>
                    <div class="pdv-item-name">${item.name}</div>
                    <div class="pdv-item-code">${item.code || 'N/A'}</div>
                </div>
                <button class="pdv-item-remove" onclick="removeFromCart(${index})">
                    <i class="fas fa-times fa-lg"></i>
                </button>
            </div>
            <div class="pdv-item-footer">
                <div class="pdv-quantity-control">
                    <button class="pdv-qty-btn" onclick="updateQuantity(${index}, -1)">
                        <i class="fas fa-minus"></i>
                    </button>
                    <input type="number" 
                           class="pdv-qty-input" 
                           value="${item.quantity}" 
                           onchange="setQuantity(${index}, this.value)" 
                           min="0.01" 
                           step="0.01">
                    <button class="pdv-qty-btn" onclick="updateQuantity(${index}, 1)">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="pdv-item-price">
                    <span class="pdv-item-unit-price">${formatCurrency(item.price)}/un</span>
                    <div class="pdv-item-total">${formatCurrency(item.subtotal)}</div>
                </div>
            </div>
        `;
        itemsList.appendChild(itemDiv);
    });
}

function updateQuantity(index, change) {
    cart[index].quantity += change;
    
    if (cart[index].quantity <= 0) {
        removeFromCart(index);
        return;
    }
    
    cart[index].subtotal = cart[index].quantity * cart[index].price;
    updateCartDisplay();
    updateTotals();
}

function setQuantity(index, value) {
    const quantity = parseFloat(value);
    
    if (quantity <= 0 || isNaN(quantity)) {
        removeFromCart(index);
        return;
    }
    
    cart[index].quantity = quantity;
    cart[index].subtotal = cart[index].quantity * cart[index].price;
    updateCartDisplay();
    updateTotals();
}

function removeFromCart(index) {
    const itemName = cart[index].name;
    cart.splice(index, 1);
    updateCartDisplay();
    updateTotals();
    showAlert(`${itemName} removido`, 'info');
}

function clearCart() {
    if (cart.length === 0) return;
    
    if (confirm('❌ Deseja limpar todo o carrinho?')) {
        cart = [];
        payments = [];
        document.getElementById('discountInput').value = '0';
        updateCartDisplay();
        updateTotals();
        updatePaymentDisplay();
        showAlert('Carrinho limpo', 'info');
    }
}

// ===== CÁLCULOS =====
function updateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + item.subtotal, 0);
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const total = Math.max(0, subtotal - discount);
    
    // Atualizar displays
    document.getElementById('subtotalDisplay').textContent = formatCurrency(subtotal);
    document.getElementById('totalDisplay').textContent = formatCurrency(total);
    
    // Atualizar pagamentos
    updatePaymentTotals();
    
    console.log('Totais atualizados:', { subtotal, discount, total });
}

function getTotal() {
    const subtotal = cart.reduce((sum, item) => sum + item.subtotal, 0);
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    return Math.max(0, subtotal - discount);
}

function updatePaymentTotals() {
    const total = getTotal();
    const totalPaid = payments.reduce((sum, p) => sum + p.amount, 0);
    const totalChange = payments.reduce((sum, p) => sum + (p.change_amount || 0), 0);
    const remaining = Math.max(0, total - totalPaid);
    
    document.getElementById('totalPaidDisplay').textContent = formatCurrency(totalPaid);
    document.getElementById('remainingDisplay').textContent = formatCurrency(remaining);
    document.getElementById('changeDisplay').textContent = formatCurrency(totalChange);
    
    const canFinalize = cart.length > 0 && totalPaid >= total && cashOpening !== null;
    document.getElementById('finalizeSaleBtn').disabled = !canFinalize;
}

// ===== MÉTODOS DE PAGAMENTO =====
async function loadPaymentMethods() {
    try {
        const response = await axios.get('/sales/payment-methods');
        paymentMethods = response.data.data;
        renderPaymentButtons();
        populatePaymentMethodSelect();
    } catch (error) {
        console.error('Erro ao carregar métodos:', error);
    }
}

function renderPaymentButtons() {
    const container = document.getElementById('paymentMethodsButtons');
    container.innerHTML = '';
    
    if (paymentMethods.length === 0) {
        container.innerHTML = '<div class="alert alert-warning">Nenhum método cadastrado</div>';
        return;
    }
    
    paymentMethods.forEach(method => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn';
        button.innerHTML = `<i class="fas fa-${getMethodIcon(method.name)} me-2"></i>${method.display_name}`;
        button.onclick = () => quickPayment(method);
        container.appendChild(button);
    });
}

function populatePaymentMethodSelect() {
    const select = document.getElementById('paymentMethod');
    select.innerHTML = '<option value="">Selecione...</option>';
    
    paymentMethods.forEach(method => {
        const option = document.createElement('option');
        option.value = method.id;
        option.textContent = method.display_name;
        option.dataset.requiresChange = method.requires_change;
        option.dataset.requiresAuthorization = method.requires_authorization;
        select.appendChild(option);
    });
}

function getMethodIcon(methodName) {
    const icons = {
        'money': 'money-bill-wave',
        'pix': 'qrcode',
        'credit_card': 'credit-card',
        'debit_card': 'credit-card',
        'voucher': 'ticket-alt',
        'bank_transfer': 'exchange-alt'
    };
    return icons[methodName] || 'dollar-sign';
}

function quickPayment(method) {
    const total = getTotal();
    const totalPaid = payments.reduce((sum, p) => sum + p.amount, 0);
    const remaining = Math.max(0, total - totalPaid);
    
    if (cart.length === 0) {
        showAlert('Adicione produtos ao carrinho primeiro', 'warning');
        return;
    }
    
    if (total <= 0) {
        showAlert('Valor total deve ser maior que zero', 'warning');
        return;
    }
    
    if (remaining <= 0) {
        showAlert('Venda já foi totalmente paga! Total: ' + formatCurrency(total), 'info');
        return;
    }
    
    // Para dinheiro, sempre abrir modal para informar valor recebido e calcular troco
    if (method.requires_change) {
        openPaymentModal(method.id, remaining);
    } else {
        // Para outros métodos, pode pagar o valor restante OU abrir modal para valor customizado
        // Vamos abrir o modal para permitir pagamento parcial
        openPaymentModal(method.id, remaining);
    }
}

function openPaymentModal(methodId = null, amount = null) {
    const total = getTotal();
    const totalPaid = payments.reduce((sum, p) => sum + p.amount, 0);
    const remaining = Math.max(0, total - totalPaid);
    
    if (remaining <= 0) {
        showAlert('Venda já foi totalmente paga! Total: ' + formatCurrency(total), 'info');
        return;
    }
    
    // Limpar campos do modal
    document.getElementById('paymentForm').reset();
    document.getElementById('cashPaymentFields').style.display = 'none';
    document.getElementById('cardPaymentFields').style.display = 'none';
    
    document.getElementById('remainingToPay').textContent = formatCurrency(remaining);
    
    if (methodId) {
        document.getElementById('paymentMethod').value = methodId;
        handlePaymentMethodChange();
    }
    
    if (amount) {
        // Pré-preencher com valor restante, mas usuário pode alterar para pagamento parcial
        document.getElementById('paymentAmount').value = amount.toFixed(2);
        if (document.getElementById('receivedAmount').offsetParent !== null) {
            document.getElementById('receivedAmount').value = amount.toFixed(2);
            calculateChange();
        }
    }
    
    const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
    modal.show();
    
    // Focar no campo de valor após abrir
    setTimeout(() => {
        if (!methodId) {
            document.getElementById('paymentMethod').focus();
        } else {
            document.getElementById('paymentAmount').focus();
            document.getElementById('paymentAmount').select();
        }
    }, 300);
}

function handlePaymentMethodChange() {
    const select = document.getElementById('paymentMethod');
    const selectedOption = select.options[select.selectedIndex];
    
    if (!selectedOption.value) {
        document.getElementById('cashPaymentFields').style.display = 'none';
        document.getElementById('cardPaymentFields').style.display = 'none';
        return;
    }
    
    const requiresChange = selectedOption.dataset.requiresChange === 'true';
    const requiresAuthorization = selectedOption.dataset.requiresAuthorization === 'true';
    
    document.getElementById('cashPaymentFields').style.display = requiresChange ? 'block' : 'none';
    document.getElementById('cardPaymentFields').style.display = requiresAuthorization ? 'block' : 'none';
    
    if (requiresChange) {
        const amount = parseFloat(document.getElementById('paymentAmount').value) || 0;
        document.getElementById('receivedAmount').value = amount.toFixed(2);
        calculateChange();
    }
}

function calculateChange() {
    const amount = parseFloat(document.getElementById('paymentAmount').value) || 0;
    const received = parseFloat(document.getElementById('receivedAmount').value) || 0;
    const change = Math.max(0, received - amount);
    document.getElementById('changeAmount').textContent = formatCurrency(change);
}

function updateRemainingDisplay() {
    const total = getTotal();
    const totalPaid = payments.reduce((sum, p) => sum + p.amount, 0);
    document.getElementById('remainingToPay').textContent = formatCurrency(Math.max(0, total - totalPaid));
}

function handleAddPayment(e) {
    e.preventDefault();
    
    const methodSelect = document.getElementById('paymentMethod');
    const selectedOption = methodSelect.options[methodSelect.selectedIndex];
    
    if (!selectedOption.value) {
        showAlert('Selecione um método de pagamento', 'warning');
        return;
    }
    
    const amount = parseFloat(document.getElementById('paymentAmount').value);
    const requiresChange = selectedOption.dataset.requiresChange === 'true';
    
    const payment = {
        method_id: selectedOption.value,
        method_name: selectedOption.textContent,
        amount: amount,
        received_amount: amount,
        change_amount: 0,
        authorization_code: null
    };
    
    if (requiresChange) {
        const received = parseFloat(document.getElementById('receivedAmount').value) || 0;
        
        if (received < amount) {
            showAlert('Valor recebido menor que o pagamento', 'danger');
            return;
        }
        
        payment.received_amount = received;
        payment.change_amount = received - amount;
    }
    
    if (selectedOption.dataset.requiresAuthorization === 'true') {
        payment.authorization_code = document.getElementById('authorizationCode').value;
    }
    
    addPayment(payment);
    
    bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();
    document.getElementById('paymentForm').reset();
}

function addPayment(payment) {
    payments.push(payment);
    updatePaymentDisplay();
    updatePaymentTotals();
    
    const total = getTotal();
    const totalPaid = payments.reduce((sum, p) => sum + p.amount, 0);
    const remaining = Math.max(0, total - totalPaid);
    
    // Mostrar mensagem de feedback
    if (remaining > 0) {
        showAlert(`✅ Pagamento adicionado! Ainda faltam ${formatCurrency(remaining)}`, 'success');
    } else {
        showAlert(`✅ Pagamento completo! Total pago: ${formatCurrency(totalPaid)}`, 'success');
    }
}

function updatePaymentDisplay() {
    const container = document.getElementById('paymentsContainer');
    const section = document.getElementById('paymentsSection');
    
    if (payments.length === 0) {
        section.style.display = 'none';
        return;
    }
    
    section.style.display = 'block';
    container.innerHTML = '';
    
    payments.forEach((payment, index) => {
        const item = document.createElement('div');
        item.className = 'pdv-payment-item';
        item.innerHTML = `
            <div>
                <strong>${payment.method_name}</strong>
                ${payment.change_amount > 0 ? 
                    `<small class="d-block text-muted">Troco: ${formatCurrency(payment.change_amount)}</small>` : 
                    ''}
            </div>
            <div class="d-flex align-items-center gap-2">
                <strong class="fs-5 text-success">${formatCurrency(payment.amount)}</strong>
                <button class="pdv-item-remove" onclick="removePayment(${index})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        container.appendChild(item);
    });
}

function removePayment(index) {
    payments.splice(index, 1);
    updatePaymentDisplay();
    updatePaymentTotals();
}

function clearPayments() {
    if (payments.length === 0) return;
    
    if (confirm('Limpar todos os pagamentos?')) {
        payments = [];
        updatePaymentDisplay();
        updatePaymentTotals();
    }
}

// ===== FINALIZAÇÃO =====
async function finalizeSale() {
    if (cart.length === 0) {
        showAlert('Adicione produtos ao carrinho', 'warning');
        return;
    }
    
    if (!cashOpening) {
        showAlert('Caixa não está aberto', 'danger');
        return;
    }
    
    const total = getTotal();
    const totalPaid = payments.reduce((sum, p) => sum + p.amount, 0);
    
    if (totalPaid < total) {
        showAlert(`Faltam ${formatCurrency(total - totalPaid)} para completar o pagamento. Adicione mais formas de pagamento.`, 'warning');
        return;
    }
    
    const saleData = {
        items: cart.map(item => ({
            id: item.id,
            product_name: item.name,
            product_code: item.code,
            unit_price: item.price,
            quantity: item.quantity,
            subtotal: item.subtotal
        })),
        payments: payments,
        discount_amount: parseFloat(document.getElementById('discountInput').value) || 0,
        total_amount: total,
        customer_name: document.getElementById('customerName').value || null,
        customer_document: document.getElementById('customerDocument').value || null
    };
    
    const btn = document.getElementById('finalizeSaleBtn');
    const originalBtnContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processando...';
    
    try {
        const response = await axios.post('/sales', saleData);
        
        console.log('Resposta da API:', response.data);
        
        if (response.data.success) {
            // Definir ID da venda
            currentSaleId = response.data.data.sale.id;
            console.log('Venda criada com ID:', currentSaleId);
            
            // Mostrar modal de confirmação (NÃO limpar ainda)
            showSaleCompletedModal(response.data.data);
            
            // Restaurar botão
            btn.innerHTML = originalBtnContent;
            
            // NÃO chamar newSale() aqui - deixar para o botão "Nova Venda" no modal
        }
    } catch (error) {
        console.error('Erro ao finalizar venda:', error);
        console.error('Detalhes:', error.response);
        showAlert(error.response?.data?.message || 'Erro ao finalizar venda', 'danger');
        
        // Restaurar botão
        btn.disabled = false;
        btn.innerHTML = originalBtnContent;
    }
}

function showSaleCompletedModal(data) {
    console.log('Modal de confirmação - Dados recebidos:', data);
    
    document.getElementById('completedSaleNumber').textContent = data.sale_number;
    document.getElementById('completedTotal').textContent = formatCurrency(data.total_amount);
    document.getElementById('completedPaid').textContent = formatCurrency(data.total_paid);
    document.getElementById('completedChange').textContent = formatCurrency(data.total_change);
    
    // Garantir que currentSaleId está definido
    currentSaleId = data.sale?.id || data.sale_id || currentSaleId;
    console.log('currentSaleId definido como:', currentSaleId);
    
    const modal = new bootstrap.Modal(document.getElementById('confirmSaleModal'));
    modal.show();
}

function newSale() {
    console.log('Iniciando nova venda. SaleId anterior:', currentSaleId);
    
    cart = [];
    payments = [];
    // NÃO limpar currentSaleId aqui - manter para impressão/download
    document.getElementById('discountInput').value = '0';
    document.getElementById('customerName').value = '';
    document.getElementById('customerDocument').value = '';
    updateCartDisplay();
    updateTotals();
    updatePaymentDisplay();
    
    // Restaurar botão de finalizar
    const btn = document.getElementById('finalizeSaleBtn');
    btn.innerHTML = '<i class="fas fa-check-circle me-2"></i> Finalizar Venda <span class="pdv-btn-subtitle">Pressione F2</span>';
    btn.disabled = true;
    
    document.getElementById('productSearch').focus();
}

function closeModalAndNewSale() {
    // Fechar modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('confirmSaleModal'));
    if (modal) {
        modal.hide();
    }
    
    // Limpar ID da venda anterior AGORA
    currentSaleId = null;
    
    // Iniciar nova venda
    newSale();
}

function printReceipt() {
    if (!currentSaleId) {
        showAlert('Erro: Nenhuma venda selecionada', 'danger');
        console.error('currentSaleId não definido:', currentSaleId);
        return;
    }
    
    console.log('Imprimindo cupom da venda:', currentSaleId);
    window.open(`/sales/${currentSaleId}/receipt`, '_blank');
}

function printReceiptFromHistory(saleId) {
    if (!saleId) {
        showAlert('Erro: ID da venda não encontrado', 'danger');
        return;
    }
    
    console.log('Imprimindo cupom da venda (histórico):', saleId);
    window.open(`/sales/${saleId}/receipt`, '_blank');
}

function downloadReceiptPdf() {
    if (!currentSaleId) {
        showAlert('Erro: ID da venda não encontrado. currentSaleId = ' + currentSaleId, 'danger');
        console.error('currentSaleId não definido:', currentSaleId);
        return;
    }
    
    console.log('Baixando PDF da venda ID:', currentSaleId);
    console.log('URL:', `/sales/${currentSaleId}/receipt/pdf`);
    
    try {
        // Tentar download direto
        const link = document.createElement('a');
        link.href = `/sales/${currentSaleId}/receipt/pdf`;
        link.download = `cupom-venda-${currentSaleId}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showAlert('✅ Download do PDF iniciado!', 'success');
    } catch (error) {
        console.error('Erro ao baixar PDF:', error);
        showAlert('Erro ao gerar PDF. Tente usar "Imprimir Cupom".', 'danger');
    }
}

function downloadReceiptPdfFromHistory(saleId) {
    if (!saleId) {
        showAlert('Erro: ID da venda não encontrado', 'danger');
        console.error('saleId não definido:', saleId);
        return;
    }
    
    console.log('Baixando PDF da venda (histórico) ID:', saleId);
    console.log('URL:', `/sales/${saleId}/receipt/pdf`);
    
    try {
        // Tentar download direto
        const link = document.createElement('a');
        link.href = `/sales/${saleId}/receipt/pdf`;
        link.download = `cupom-venda-${saleId}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showAlert('✅ Download do PDF iniciado!', 'success');
    } catch (error) {
        console.error('Erro ao baixar PDF:', error);
        showAlert('Erro ao gerar PDF. Tente usar "Imprimir".', 'danger');
    }
}

async function viewHistory() {
    const modal = new bootstrap.Modal(document.getElementById('historyModal'));
    modal.show();
    
    try {
        const response = await axios.get('/sales/history', {
            params: { date_from: new Date().toISOString().split('T')[0], per_page: 20 }
        });
        
        const sales = response.data.data.data;
        const tbody = document.getElementById('historyTableBody');
        tbody.innerHTML = '';
        
        if (sales.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Nenhuma venda hoje</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        sales.forEach(sale => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>#${sale.sale_number}</strong></td>
                <td>${formatDateTime(sale.sale_date)}</td>
                <td>${sale.customer_name || '<small class="text-muted">Sem nome</small>'}</td>
                <td class="text-end fw-bold text-success">${formatCurrency(sale.total_amount)}</td>
                <td class="text-center">
                    <span class="badge bg-${sale.status === 'completed' ? 'success' : 'danger'}">
                        ${sale.status === 'completed' ? 'Concluída' : 'Cancelada'}
                    </span>
                </td>
                <td class="text-center">
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-primary" onclick="printReceiptFromHistory(${sale.id})" title="Imprimir">
                            <i class="fas fa-print"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="downloadReceiptPdfFromHistory(${sale.id})" title="Baixar PDF">
                            <i class="fas fa-file-pdf"></i>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    } catch (error) {
        console.error('Erro:', error);
    }
}

// ===== UTILITÁRIOS =====
function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(value || 0);
}

function formatDateTime(dateStr) {
    return new Date(dateStr).toLocaleString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'danger' ? 'error' : type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' || type === 'error' ? 'times-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const pageContent = document.querySelector('.page-content');
    pageContent.insertBefore(alertDiv, pageContent.firstChild);
    
    setTimeout(() => alertDiv.remove(), 4000);
}
</script>
@endpush
