# 🗄️ Modelos de Dados e Relacionamentos - Sistema ERP

## Visão Geral

Este documento descreve a estrutura de dados do Sistema ERP, incluindo todos os modelos Eloquent, relacionamentos, campos e regras de negócio implementadas.

## 📊 Diagrama de Relacionamentos

```
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│    Users    │────│ Role_User   │────│    Roles    │
└─────────────┘    └─────────────┘    └─────────────┘
       │                                      │
       │                               ┌─────────────┐
       │                               │ Permissions │
       │                               └─────────────┘
       │                                      │
       │                               ┌─────────────┐
       │                               │Role_Permiss.│
       │                               └─────────────┘
       │
       ├── CashOpenings ──── CashClosings
       │        │
       │        ├── CashMovements
       │        └── Sales ──── SaleItems
       │                 │
       │                 └── Payments ──── PaymentMethods
       │
       └── InventoryAdjustments
                │
         ┌─────────────┐
         │ Ingredients │──── Suppliers
         └─────────────┘
                │
         ┌─────────────┐
         │StockMovement│
         └─────────────┘
                │
         ┌─────────────┐    ┌─────────────┐
         │  Products   │────│ Categories  │
         └─────────────┘    └─────────────┘
                │
         ┌─────────────┐
         │ProductComp. │
         └─────────────┘
```

## 👥 Módulo de Autenticação e Autorização

### User (Usuários)
**Tabela:** `users`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome completo | Obrigatório |
| email | varchar(255) | Email único | Obrigatório, único |
| email_verified_at | timestamp | Data verificação email | Nullable |
| password | varchar(255) | Senha criptografada | Obrigatório |
| remember_token | varchar(100) | Token "lembrar-me" | Nullable |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `roles()` - BelongsToMany com Role (pivot: role_user)
- `activeRoles()` - Apenas papéis ativos
- `cashOpenings()` - HasMany com CashOpening
- `sales()` - HasMany com Sale
- `cashMovements()` - HasMany com CashMovement
- `inventoryAdjustments()` - HasMany com InventoryAdjustment

**Traits:** HasApiTokens, HasFactory, Notifiable

### Role (Papéis/Perfis)
**Tabela:** `roles`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome interno | Obrigatório, único |
| display_name | varchar(255) | Nome exibição | Obrigatório |
| description | text | Descrição do papel | Nullable |
| active | boolean | Status ativo | Default: true |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `users()` - BelongsToMany com User
- `permissions()` - BelongsToMany com Permission
- `activeUsers()` - Apenas usuários ativos
- `activePermissions()` - Apenas permissões ativas

### Permission (Permissões)
**Tabela:** `permissions`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome interno | Obrigatório, único |
| display_name | varchar(255) | Nome exibição | Obrigatório |
| description | text | Descrição | Nullable |
| module | varchar(100) | Módulo sistema | Obrigatório |
| active | boolean | Status ativo | Default: true |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `roles()` - BelongsToMany com Role

## 💰 Módulo de Caixa

### CashRegister (Caixas)
**Tabela:** `cash_registers`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome do caixa | Obrigatório |
| location | varchar(255) | Localização | Nullable |
| description | text | Descrição | Nullable |
| active | boolean | Status ativo | Default: true |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `cashOpenings()` - HasMany com CashOpening
- `activeCashOpening()` - HasOne (caixa aberto)

**Métodos:**
- `isOpen()` - Verifica se caixa está aberto

### CashOpening (Aberturas de Caixa)
**Tabela:** `cash_openings`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| cash_register_id | bigint | FK para caixa | Obrigatório |
| user_id | bigint | FK para usuário | Obrigatório |
| initial_amount | decimal(10,2) | Valor inicial | Obrigatório |
| opened_at | timestamp | Data/hora abertura | Obrigatório |
| notes | text | Observações | Nullable |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `cashRegister()` - BelongsTo com CashRegister
- `user()` - BelongsTo com User
- `cashClosing()` - HasOne com CashClosing
- `cashMovements()` - HasMany com CashMovement
- `sales()` - HasMany com Sale

### CashClosing (Fechamentos de Caixa)
**Tabela:** `cash_closings`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| cash_opening_id | bigint | FK para abertura | Obrigatório |
| user_id | bigint | FK para usuário | Obrigatório |
| expected_amount | decimal(10,2) | Valor esperado | Obrigatório |
| actual_amount | decimal(10,2) | Valor real | Obrigatório |
| difference | decimal(10,2) | Diferença | Calculado |
| total_sales | decimal(10,2) | Total vendas | Obrigatório |
| total_withdrawals | decimal(10,2) | Total retiradas | Obrigatório |
| total_deposits | decimal(10,2) | Total depósitos | Obrigatório |
| closed_at | timestamp | Data/hora fechamento | Obrigatório |
| notes | text | Observações | Nullable |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `cashOpening()` - BelongsTo com CashOpening
- `user()` - BelongsTo com User

**Métodos:**
- `hasDifference()` - Verifica se há diferença
- `hasPositiveDifference()` - Verifica sobra
- `hasNegativeDifference()` - Verifica falta
- `calculateDifference()` - Calcula diferença

### CashMovement (Movimentações de Caixa)
**Tabela:** `cash_movements`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| cash_opening_id | bigint | FK para abertura | Obrigatório |
| user_id | bigint | FK para usuário | Obrigatório |
| type | enum | Tipo movimentação | withdrawal/deposit |
| amount | decimal(10,2) | Valor | Obrigatório |
| reason | varchar(255) | Motivo | Obrigatório |
| notes | text | Observações | Nullable |
| movement_at | timestamp | Data/hora movimento | Obrigatório |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `cashOpening()` - BelongsTo com CashOpening
- `user()` - BelongsTo com User

**Métodos:**
- `isWithdrawal()` - Verifica se é retirada
- `isDeposit()` - Verifica se é depósito

## 🛒 Módulo de Vendas

### Sale (Vendas)
**Tabela:** `sales`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| sale_number | varchar(50) | Número da venda | Único |
| cash_opening_id | bigint | FK para abertura caixa | Obrigatório |
| user_id | bigint | FK para vendedor | Obrigatório |
| subtotal | decimal(10,2) | Subtotal | Obrigatório |
| discount_amount | decimal(10,2) | Valor desconto | Default: 0 |
| total_amount | decimal(10,2) | Valor total | Obrigatório |
| status | enum | Status venda | completed/cancelled |
| customer_name | varchar(255) | Nome cliente | Nullable |
| customer_document | varchar(20) | Documento cliente | Nullable |
| notes | text | Observações | Nullable |
| sale_date | timestamp | Data venda | Obrigatório |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `cashOpening()` - BelongsTo com CashOpening
- `user()` - BelongsTo com User
- `saleItems()` - HasMany com SaleItem
- `payments()` - HasMany com Payment

### SaleItem (Itens da Venda)
**Tabela:** `sale_items`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| sale_id | bigint | FK para venda | Obrigatório |
| product_name | varchar(255) | Nome produto | Obrigatório |
| product_code | varchar(100) | Código produto | Nullable |
| unit_price | decimal(10,2) | Preço unitário | Obrigatório |
| quantity | decimal(8,3) | Quantidade | Obrigatório |
| subtotal | decimal(10,2) | Subtotal item | Calculado |
| notes | text | Observações | Nullable |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `sale()` - BelongsTo com Sale

**Métodos:**
- `calculateSubtotal()` - Calcula subtotal
- `updateSubtotal()` - Atualiza subtotal

### Payment (Pagamentos)
**Tabela:** `payments`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| sale_id | bigint | FK para venda | Obrigatório |
| payment_method_id | bigint | FK para método | Obrigatório |
| amount | decimal(10,2) | Valor pagamento | Obrigatório |
| received_amount | decimal(10,2) | Valor recebido | Nullable |
| change_amount | decimal(10,2) | Valor troco | Nullable |
| authorization_code | varchar(100) | Código autorização | Nullable |
| transaction_id | varchar(100) | ID transação | Nullable |
| notes | text | Observações | Nullable |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `sale()` - BelongsTo com Sale
- `paymentMethod()` - BelongsTo com PaymentMethod

**Métodos:**
- `requiresChange()` - Verifica se requer troco

### PaymentMethod (Métodos de Pagamento)
**Tabela:** `payment_methods`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(100) | Nome interno | Obrigatório, único |
| display_name | varchar(255) | Nome exibição | Obrigatório |
| description | text | Descrição | Nullable |
| requires_change | boolean | Requer troco | Default: false |
| requires_authorization | boolean | Requer autorização | Default: false |
| fee_percentage | decimal(5,2) | Taxa percentual | Default: 0 |
| fee_fixed | decimal(10,2) | Taxa fixa | Default: 0 |
| active | boolean | Status ativo | Default: true |
| sort_order | integer | Ordem exibição | Default: 0 |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `payments()` - HasMany com Payment

**Métodos:**
- `calculateFee($amount)` - Calcula taxa

## 📦 Módulo de Produtos

### Category (Categorias)
**Tabela:** `categories`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome categoria | Obrigatório |
| description | text | Descrição | Nullable |
| color | varchar(7) | Cor hexadecimal | Nullable |
| icon | varchar(50) | Ícone | Nullable |
| active | boolean | Status ativo | Default: true |
| sort_order | integer | Ordem exibição | Default: 0 |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `products()` - HasMany com Product

### Product (Produtos)
**Tabela:** `products`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome produto | Obrigatório |
| description | text | Descrição | Nullable |
| category_id | bigint | FK para categoria | Obrigatório |
| sale_price | decimal(10,2) | Preço venda | Obrigatório |
| cost_price | decimal(10,2) | Preço custo | Nullable |
| profit_margin | decimal(5,2) | Margem lucro % | Nullable |
| barcode | varchar(50) | Código barras | Nullable, único |
| sku | varchar(100) | SKU | Nullable, único |
| image | varchar(255) | Caminho imagem | Nullable |
| preparation_time | integer | Tempo preparo (min) | Nullable |
| available | boolean | Disponível venda | Default: true |
| active | boolean | Status ativo | Default: true |
| sort_order | integer | Ordem exibição | Default: 0 |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `category()` - BelongsTo com Category
- `compositions()` - HasMany com ProductComposition
- `ingredients()` - BelongsToMany via ProductComposition

### ProductComposition (Composição de Produtos)
**Tabela:** `product_compositions`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| product_id | bigint | FK para produto | Obrigatório |
| ingredient_id | bigint | FK para ingrediente | Obrigatório |
| quantity | decimal(8,3) | Quantidade usada | Obrigatório |
| cost | decimal(10,2) | Custo calculado | Nullable |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `product()` - BelongsTo com Product
- `ingredient()` - BelongsTo com Ingredient

**Métodos:**
- `getTotalCostAttribute()` - Custo total
- `updateCost()` - Atualiza custo
- `checkAvailability()` - Verifica disponibilidade

## 🥘 Módulo de Ingredientes

### Ingredient (Ingredientes)
**Tabela:** `ingredients`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome ingrediente | Obrigatório |
| description | text | Descrição | Nullable |
| unit | varchar(20) | Unidade medida | Obrigatório |
| current_stock | decimal(10,3) | Estoque atual | Default: 0 |
| minimum_stock | decimal(10,3) | Estoque mínimo | Default: 0 |
| cost_per_unit | decimal(10,2) | Custo por unidade | Obrigatório |
| expiry_date | date | Data validade | Nullable |
| supplier_id | bigint | FK para fornecedor | Nullable |
| barcode | varchar(50) | Código barras | Nullable |
| perishable | boolean | É perecível | Default: false |
| active | boolean | Status ativo | Default: true |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `supplier()` - BelongsTo com Supplier
- `products()` - BelongsToMany via ProductComposition
- `stockMovements()` - HasMany com StockMovement
- `inventoryAdjustments()` - HasMany com InventoryAdjustment

### Supplier (Fornecedores)
**Tabela:** `suppliers`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| name | varchar(255) | Nome fornecedor | Obrigatório |
| company_name | varchar(255) | Razão social | Nullable |
| cnpj | varchar(18) | CNPJ | Nullable |
| cpf | varchar(14) | CPF | Nullable |
| email | varchar(255) | Email | Nullable |
| phone | varchar(20) | Telefone | Nullable |
| whatsapp | varchar(20) | WhatsApp | Nullable |
| address | text | Endereço | Nullable |
| city | varchar(100) | Cidade | Nullable |
| state | varchar(2) | Estado | Nullable |
| zip_code | varchar(10) | CEP | Nullable |
| notes | text | Observações | Nullable |
| active | boolean | Status ativo | Default: true |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `ingredients()` - HasMany com Ingredient

**Accessors:**
- `getFormattedCnpjAttribute()` - CNPJ formatado
- `getFormattedCpfAttribute()` - CPF formatado
- `getFormattedPhoneAttribute()` - Telefone formatado

## 📊 Módulo de Estoque

### StockMovement (Movimentações de Estoque)
**Tabela:** `stock_movements`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| ingredient_id | bigint | FK para ingrediente | Obrigatório |
| user_id | bigint | FK para usuário | Obrigatório |
| type | enum | Tipo movimento | in/out |
| quantity | decimal(10,3) | Quantidade | Obrigatório |
| unit_cost | decimal(10,2) | Custo unitário | Nullable |
| total_cost | decimal(10,2) | Custo total | Nullable |
| reason | varchar(255) | Motivo | Obrigatório |
| reference_type | varchar(100) | Tipo referência | Nullable |
| reference_id | bigint | ID referência | Nullable |
| notes | text | Observações | Nullable |
| movement_date | timestamp | Data movimento | Obrigatório |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `ingredient()` - BelongsTo com Ingredient
- `user()` - BelongsTo com User

### InventoryAdjustment (Ajustes de Inventário)
**Tabela:** `inventory_adjustments`

| Campo | Tipo | Descrição | Regras |
|-------|------|-----------|--------|
| id | bigint | Chave primária | Auto increment |
| ingredient_id | bigint | FK para ingrediente | Obrigatório |
| user_id | bigint | FK para usuário | Obrigatório |
| type | enum | Tipo ajuste | increase/decrease |
| previous_quantity | decimal(10,3) | Quantidade anterior | Obrigatório |
| adjusted_quantity | decimal(10,3) | Quantidade ajustada | Obrigatório |
| difference | decimal(10,3) | Diferença | Calculado |
| reason | varchar(255) | Motivo | Obrigatório |
| notes | text | Observações | Nullable |
| adjustment_date | timestamp | Data ajuste | Obrigatório |
| created_at | timestamp | Data criação | Auto |
| updated_at | timestamp | Data atualização | Auto |

**Relacionamentos:**
- `ingredient()` - BelongsTo com Ingredient
- `user()` - BelongsTo com User

## 🔒 Regras de Negócio

### Autenticação
- Usuários devem ter pelo menos um papel ativo
- Senhas são criptografadas com bcrypt
- Tokens de API são gerenciados pelo Laravel Sanctum

### Caixa
- Apenas um caixa pode estar aberto por vez por usuário
- Fechamento de caixa calcula automaticamente diferenças
- Movimentações só podem ser feitas em caixas abertos

### Vendas
- Vendas só podem ser realizadas com caixa aberto
- Itens de venda calculam subtotal automaticamente
- Status de venda: completed, cancelled

### Estoque
- Movimentações de estoque atualizam automaticamente o estoque atual
- Ajustes de inventário registram diferenças
- Ingredientes podem ter estoque mínimo configurado

### Produtos
- Produtos podem ter composição de ingredientes
- Custo de produtos é calculado baseado nos ingredientes
- Produtos podem estar ativos mas indisponíveis para venda

## 📈 Índices e Performance

### Índices Principais
- `users.email` - Único
- `sales.sale_number` - Único
- `products.barcode` - Único
- `products.sku` - Único
- `cash_openings.cash_register_id, opened_at`
- `sales.cash_opening_id, sale_date`
- `stock_movements.ingredient_id, movement_date`

### Soft Deletes
Nenhum modelo utiliza soft deletes. Registros são mantidos para auditoria através de campos `active` ou status específicos.

## 🔄 Eventos e Observers

### Eventos Automáticos
- **SaleItem**: Calcula subtotal ao salvar
- **ProductComposition**: Atualiza custo ao salvar
- **StockMovement**: Atualiza estoque do ingrediente
- **InventoryAdjustment**: Atualiza estoque do ingrediente

### Validações
- Todas as validações são implementadas nos FormRequests
- Regras de negócio são aplicadas nos Services
- Constraints de banco garantem integridade referencial

---

**Versão do Documento: 1.0**  
**Última Atualização: Janeiro 2025**