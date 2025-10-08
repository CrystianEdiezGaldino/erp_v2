// Stock Management JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize stock functionality
    initializeStockFilters();
    initializeStockActions();
    initializeStockTable();
    initializeStockAlerts();
});

// Stock Filters
function initializeStockFilters() {
    const filterForm = document.querySelector('.stock-filter-body form');
    if (!filterForm) return;

    // Auto-submit on filter change
    const filterSelects = filterForm.querySelectorAll('select');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            // Add loading state
            const submitBtn = filterForm.querySelector('.stock-btn-primary');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="lucide-loader-2 animate-spin"></i>';
                submitBtn.disabled = true;
            }
            
            // Submit form after short delay
            setTimeout(() => {
                filterForm.submit();
            }, 300);
        });
    });

    // Clear filters functionality
    const clearFiltersBtn = document.createElement('button');
    clearFiltersBtn.type = 'button';
    clearFiltersBtn.className = 'stock-btn stock-btn-secondary ms-2';
    clearFiltersBtn.innerHTML = '<i class="lucide-x me-2"></i>Limpar';
    clearFiltersBtn.addEventListener('click', clearFilters);
    
    const submitBtnContainer = filterForm.querySelector('.col-md-1 .d-grid');
    if (submitBtnContainer) {
        submitBtnContainer.appendChild(clearFiltersBtn);
    }
}

function clearFilters() {
    const filterForm = document.querySelector('.stock-filter-body form');
    if (!filterForm) return;

    // Reset all form fields
    filterForm.reset();
    
    // Remove URL parameters and reload
    const url = new URL(window.location);
    url.search = '';
    window.location.href = url.toString();
}

// Stock Actions
function initializeStockActions() {
    // Quick stock actions
    const actionButtons = document.querySelectorAll('.stock-action-btn');
    actionButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const action = this.title;
            if (action === 'Saída' || action === 'Ajustar') {
                if (!confirm(`Confirma a ${action.toLowerCase()} de estoque?`)) {
                    e.preventDefault();
                }
            }
        });
    });

    // Bulk actions
    initializeBulkActions();
}

function initializeBulkActions() {
    // Add checkboxes to table rows
    const table = document.querySelector('.stock-table');
    if (!table) return;

    // Add master checkbox to header
    const headerRow = table.querySelector('thead tr');
    if (headerRow) {
        const masterCheckCell = document.createElement('th');
        masterCheckCell.innerHTML = '<input type="checkbox" class="form-check-input" id="selectAll">';
        headerRow.insertBefore(masterCheckCell, headerRow.firstChild);
    }

    // Add checkboxes to each row
    const bodyRows = table.querySelectorAll('tbody tr');
    bodyRows.forEach(row => {
        const checkCell = document.createElement('td');
        checkCell.innerHTML = '<input type="checkbox" class="form-check-input row-checkbox">';
        row.insertBefore(checkCell, row.firstChild);
    });

    // Master checkbox functionality
    const masterCheck = document.getElementById('selectAll');
    const rowChecks = document.querySelectorAll('.row-checkbox');
    
    if (masterCheck) {
        masterCheck.addEventListener('change', function() {
            rowChecks.forEach(check => {
                check.checked = this.checked;
            });
            updateBulkActions();
        });
    }

    // Individual checkbox functionality
    rowChecks.forEach(check => {
        check.addEventListener('change', updateBulkActions);
    });

    // Add bulk actions toolbar
    addBulkActionsToolbar();
}

function addBulkActionsToolbar() {
    const tableCard = document.querySelector('.stock-table-card');
    if (!tableCard) return;

    const toolbar = document.createElement('div');
    toolbar.className = 'stock-bulk-actions';
    toolbar.style.display = 'none';
    toolbar.innerHTML = `
        <div class="d-flex align-items-center gap-3">
            <span class="selected-count">0 itens selecionados</span>
            <button type="button" class="stock-btn stock-btn-success" onclick="bulkStockEntry()">
                <i class="lucide-arrow-down-circle me-2"></i>Entrada em Lote
            </button>
            <button type="button" class="stock-btn stock-btn-danger" onclick="bulkStockExit()">
                <i class="lucide-arrow-up-circle me-2"></i>Saída em Lote
            </button>
            <button type="button" class="stock-btn stock-btn-warning" onclick="bulkStockAdjust()">
                <i class="lucide-settings me-2"></i>Ajuste em Lote
            </button>
        </div>
    `;

    tableCard.insertBefore(toolbar, tableCard.querySelector('.stock-table-body'));
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    const toolbar = document.querySelector('.stock-bulk-actions');
    const countSpan = toolbar?.querySelector('.selected-count');

    if (toolbar && countSpan) {
        if (checkedBoxes.length > 0) {
            toolbar.style.display = 'block';
            countSpan.textContent = `${checkedBoxes.length} itens selecionados`;
        } else {
            toolbar.style.display = 'none';
        }
    }
}

// Stock Table Enhancements
function initializeStockTable() {
    const table = document.querySelector('.stock-table');
    if (!table) return;

    // Add sorting functionality
    addTableSorting(table);
    
    // Add row hover effects
    addRowHoverEffects(table);
    
    // Add responsive table controls
    addResponsiveTableControls();
}

function addTableSorting(table) {
    const headers = table.querySelectorAll('thead th');
    headers.forEach((header, index) => {
        if (index === 0) return; // Skip checkbox column
        
        header.style.cursor = 'pointer';
        header.addEventListener('click', () => sortTable(table, index));
        
        // Add sort indicator
        const sortIcon = document.createElement('i');
        sortIcon.className = 'lucide-chevrons-up-down ms-2';
        header.appendChild(sortIcon);
    });
}

function sortTable(table, columnIndex) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    // Determine sort direction
    const header = table.querySelectorAll('thead th')[columnIndex];
    const isAscending = !header.classList.contains('sort-desc');
    
    // Remove previous sort classes
    table.querySelectorAll('thead th').forEach(th => {
        th.classList.remove('sort-asc', 'sort-desc');
    });
    
    // Add current sort class
    header.classList.add(isAscending ? 'sort-asc' : 'sort-desc');
    
    // Sort rows
    rows.sort((a, b) => {
        const aText = a.cells[columnIndex].textContent.trim();
        const bText = b.cells[columnIndex].textContent.trim();
        
        // Try to parse as numbers
        const aNum = parseFloat(aText.replace(/[^\d.-]/g, ''));
        const bNum = parseFloat(bText.replace(/[^\d.-]/g, ''));
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return isAscending ? aNum - bNum : bNum - aNum;
        }
        
        return isAscending ? aText.localeCompare(bText) : bText.localeCompare(aText);
    });
    
    // Reorder rows in DOM
    rows.forEach(row => tbody.appendChild(row));
}

function addRowHoverEffects(table) {
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
}

function addResponsiveTableControls() {
    const tableContainer = document.querySelector('.stock-table-responsive');
    if (!tableContainer) return;

    // Add horizontal scroll indicators
    const scrollIndicator = document.createElement('div');
    scrollIndicator.className = 'table-scroll-indicator';
    scrollIndicator.innerHTML = '<i class="lucide-chevron-right"></i> Role para ver mais';
    
    tableContainer.appendChild(scrollIndicator);
    
    // Show/hide scroll indicator based on scroll position
    tableContainer.addEventListener('scroll', function() {
        const isScrollable = this.scrollWidth > this.clientWidth;
        const isAtEnd = this.scrollLeft >= (this.scrollWidth - this.clientWidth - 10);
        
        if (isScrollable && !isAtEnd) {
            scrollIndicator.style.display = 'block';
        } else {
            scrollIndicator.style.display = 'none';
        }
    });
    
    // Initial check
    tableContainer.dispatchEvent(new Event('scroll'));
}

// Stock Alerts
function initializeStockAlerts() {
    // Auto-refresh alerts every 5 minutes
    setInterval(refreshStockAlerts, 5 * 60 * 1000);
    
    // Add dismiss functionality to alerts
    const alerts = document.querySelectorAll('.stock-alert');
    alerts.forEach(alert => {
        const dismissBtn = document.createElement('button');
        dismissBtn.type = 'button';
        dismissBtn.className = 'btn-close';
        dismissBtn.addEventListener('click', () => {
            alert.style.display = 'none';
        });
        alert.appendChild(dismissBtn);
    });
}

function refreshStockAlerts() {
    // Fetch updated alerts via AJAX
    fetch('/stock/alerts')
        .then(response => response.json())
        .then(data => {
            updateAlertCounts(data);
        })
        .catch(error => console.error('Error refreshing alerts:', error));
}

function updateAlertCounts(data) {
    // Update alert badges in the UI
    const lowStockBadge = document.querySelector('.stock-alert-low .badge');
    const expiredBadge = document.querySelector('.stock-alert-expired .badge');
    const expiringBadge = document.querySelector('.stock-alert-expiring .badge');
    
    if (lowStockBadge && data.lowStock !== undefined) {
        lowStockBadge.textContent = data.lowStock;
    }
    if (expiredBadge && data.expired !== undefined) {
        expiredBadge.textContent = data.expired;
    }
    if (expiringBadge && data.expiring !== undefined) {
        expiringBadge.textContent = data.expiring;
    }
}

// Bulk Actions Functions
function bulkStockEntry() {
    const selectedRows = getSelectedRows();
    if (selectedRows.length === 0) {
        alert('Selecione pelo menos um item.');
        return;
    }
    
    const quantity = prompt('Digite a quantidade para entrada em lote:');
    if (!quantity || isNaN(quantity)) return;
    
    // Process bulk entry
    processBulkAction('entry', selectedRows, quantity);
}

function bulkStockExit() {
    const selectedRows = getSelectedRows();
    if (selectedRows.length === 0) {
        alert('Selecione pelo menos um item.');
        return;
    }
    
    const quantity = prompt('Digite a quantidade para saída em lote:');
    if (!quantity || isNaN(quantity)) return;
    
    if (!confirm(`Confirma a saída de ${quantity} unidades para ${selectedRows.length} itens?`)) {
        return;
    }
    
    // Process bulk exit
    processBulkAction('exit', selectedRows, quantity);
}

function bulkStockAdjust() {
    const selectedRows = getSelectedRows();
    if (selectedRows.length === 0) {
        alert('Selecione pelo menos um item.');
        return;
    }
    
    const adjustment = prompt('Digite o valor do ajuste (positivo ou negativo):');
    if (!adjustment || isNaN(adjustment)) return;
    
    if (!confirm(`Confirma o ajuste de ${adjustment} unidades para ${selectedRows.length} itens?`)) {
        return;
    }
    
    // Process bulk adjustment
    processBulkAction('adjust', selectedRows, adjustment);
}

function getSelectedRows() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    return Array.from(checkedBoxes).map(checkbox => {
        const row = checkbox.closest('tr');
        return {
            id: row.dataset.ingredientId,
            name: row.querySelector('strong').textContent
        };
    });
}

function processBulkAction(action, items, quantity) {
    // Show loading state
    const toolbar = document.querySelector('.stock-bulk-actions');
    const originalContent = toolbar.innerHTML;
    toolbar.innerHTML = '<div class="text-center"><i class="lucide-loader-2 animate-spin me-2"></i>Processando...</div>';
    
    // Prepare data
    const data = {
        action: action,
        items: items,
        quantity: parseFloat(quantity),
        _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
    };
    
    // Send request
    fetch('/stock/bulk-action', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': data._token
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            // Reload page to show updated data
            window.location.reload();
        } else {
            alert('Erro ao processar ação em lote: ' + result.message);
            toolbar.innerHTML = originalContent;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao processar ação em lote.');
        toolbar.innerHTML = originalContent;
    });
}

// Utility Functions
function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(value);
}

function formatDate(date) {
    return new Intl.DateTimeFormat('pt-BR').format(new Date(date));
}

// Export functions for global access
window.stockManager = {
    clearFilters,
    bulkStockEntry,
    bulkStockExit,
    bulkStockAdjust,
    refreshStockAlerts
};