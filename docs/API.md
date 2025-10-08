# 🔌 Documentação da API - Sistema ERP

## Visão Geral

A API do Sistema ERP fornece endpoints RESTful para integração com sistemas externos e desenvolvimento de aplicações mobile. Todos os endpoints requerem autenticação via Laravel Sanctum.

## 🔐 Autenticação

### Base URL
```
https://seu-dominio.com/api
```

### Headers Obrigatórios
```http
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token}
```

### Login
```http
POST /api/login
```

**Request Body:**
```json
{
    "email": "admin@admin.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "Administrador",
            "email": "admin@admin.com",
            "role": "admin"
        },
        "token": "1|abc123def456..."
    }
}
```

### Logout
```http
POST /api/logout
```

### Perfil do Usuário
```http
GET /api/me
```

### Alterar Senha
```http
POST /api/change-password
```

**Request Body:**
```json
{
    "current_password": "senha_atual",
    "password": "nova_senha",
    "password_confirmation": "nova_senha"
}
```

## 👥 Gestão de Usuários

### Listar Usuários
```http
GET /api/users
```

**Query Parameters:**
- `page` (int): Página da paginação
- `per_page` (int): Itens por página (máx: 100)
- `search` (string): Busca por nome ou email
- `role` (string): Filtrar por perfil
- `status` (string): active|inactive

**Response:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "João Silva",
            "email": "joao@empresa.com",
            "role": "vendedor",
            "status": "active",
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "total": 10,
        "per_page": 15
    }
}
```

### Criar Usuário
```http
POST /api/users
```

**Request Body:**
```json
{
    "name": "Maria Santos",
    "email": "maria@empresa.com",
    "password": "senha123",
    "role_id": 2,
    "status": "active"
}
```

### Visualizar Usuário
```http
GET /api/users/{id}
```

### Atualizar Usuário
```http
PUT /api/users/{id}
PATCH /api/users/{id}
```

### Ativar/Desativar Usuário
```http
POST /api/users/{id}/activate
```

### Deletar Usuário
```http
DELETE /api/users/{id}
```

## 🏷️ Gestão de Perfis

### Listar Perfis
```http
GET /api/roles
```

### Criar Perfil
```http
POST /api/roles
```

### Visualizar Perfil
```http
GET /api/roles/{id}
```

### Atualizar Perfil
```http
PUT /api/roles/{id}
```

### Deletar Perfil
```http
DELETE /api/roles/{id}
```

## 💳 Métodos de Pagamento

### Listar Métodos
```http
GET /api/payment-methods
```

### Visualizar Método
```http
GET /api/payment-methods/{id}
```

### Calcular Taxa
```http
POST /api/payment-methods/{id}/calculate-fee
```

**Request Body:**
```json
{
    "amount": 100.00
}
```

### Criar Método
```http
POST /api/payment-methods
```

### Atualizar Método
```http
PUT /api/payment-methods/{id}
```

### Ativar/Desativar
```http
POST /api/payment-methods/{id}/toggle-active
```

### Reordenar Métodos
```http
POST /api/payment-methods/reorder
```

### Estatísticas
```http
GET /api/payment-methods/statistics
```

## 💰 Gestão de Caixa

### Listar Caixas
```http
GET /api/cash
```

**Query Parameters:**
- `date_from` (date): Data inicial
- `date_to` (date): Data final
- `status` (string): open|closed
- `user_id` (int): Filtrar por usuário

### Visualizar Caixa
```http
GET /api/cash/{id}
```

### Relatório Diário
```http
GET /api/cash/daily-report
```

### Abrir Caixa
```http
POST /api/cash/open
```

**Request Body:**
```json
{
    "initial_amount": 100.00,
    "notes": "Abertura do caixa"
}
```

### Fechar Caixa
```http
POST /api/cash/{id}/close
```

**Request Body:**
```json
{
    "final_amount": 500.00,
    "notes": "Fechamento do caixa"
}
```

### Movimentação de Caixa
```http
POST /api/cash/{id}/movement
```

**Request Body:**
```json
{
    "type": "sangria", // sangria|reforco
    "amount": 50.00,
    "description": "Sangria para troco"
}
```

### Relatórios Detalhados
```http
GET /api/cash/reports/detailed
GET /api/cash/reports/movements
```

### Auditoria
```http
GET /api/cash/audit
GET /api/cash/{id}/audit
```

### Forçar Fechamento
```http
POST /api/cash/{id}/force-close
```

## 🛒 Gestão de Vendas

### Listar Vendas
```http
GET /api/sales
```

**Query Parameters:**
- `date_from` (date): Data inicial
- `date_to` (date): Data final
- `status` (string): completed|cancelled
- `payment_method_id` (int): Método de pagamento
- `user_id` (int): Vendedor

### Criar Venda
```http
POST /api/sales
```

**Request Body:**
```json
{
    "items": [
        {
            "product_id": 1,
            "quantity": 2,
            "unit_price": 15.50
        }
    ],
    "payment_method_id": 1,
    "amount_paid": 50.00,
    "discount": 0.00,
    "notes": "Venda balcão"
}
```

### Visualizar Venda
```http
GET /api/sales/{id}
```

### Cancelar Venda
```http
POST /api/sales/{id}/cancel
```

### Resumo de Vendas
```http
GET /api/sales/summary
```

### Relatórios de Vendas
```http
GET /api/sales/reports/detailed
GET /api/sales/reports/by-period
GET /api/sales/reports/by-payment-method
```

### Auditoria de Vendas
```http
GET /api/sales/audit
GET /api/sales/{id}/audit
```

## 📦 Gestão de Produtos

### Categorias

#### Listar Categorias
```http
GET /api/categories
```

#### Opções de Categorias
```http
GET /api/categories/options
```

#### Criar Categoria
```http
POST /api/categories
```

**Request Body:**
```json
{
    "name": "Bebidas",
    "description": "Bebidas diversas",
    "status": "active"
}
```

#### Visualizar Categoria
```http
GET /api/categories/{id}
```

#### Atualizar Categoria
```http
PUT /api/categories/{id}
```

#### Ativar/Desativar
```http
POST /api/categories/{id}/toggle-status
```

#### Deletar Categoria
```http
DELETE /api/categories/{id}
```

### Produtos

#### Listar Produtos
```http
GET /api/products
```

**Query Parameters:**
- `category_id` (int): Filtrar por categoria
- `status` (string): active|inactive
- `available` (boolean): Disponível para venda
- `search` (string): Busca por nome

#### Opções de Produtos
```http
GET /api/products/options
```

#### Criar Produto
```http
POST /api/products
```

**Request Body:**
```json
{
    "name": "Hambúrguer Artesanal",
    "description": "Hambúrguer com carne artesanal",
    "category_id": 1,
    "price": 25.90,
    "cost": 12.00,
    "barcode": "7891234567890",
    "status": "active",
    "available": true
}
```

#### Visualizar Produto
```http
GET /api/products/{id}
```

#### Atualizar Produto
```http
PUT /api/products/{id}
```

#### Ativar/Desativar
```http
POST /api/products/{id}/toggle-status
```

#### Disponibilizar/Indisponibilizar
```http
POST /api/products/{id}/toggle-availability
```

#### Calcular Custo
```http
POST /api/products/{id}/calculate-cost
```

#### Deletar Produto
```http
DELETE /api/products/{id}
```

## 🥘 Gestão de Ingredientes

### Listar Ingredientes
```http
GET /api/ingredients
```

**Query Parameters:**
- `category_id` (int): Filtrar por categoria
- `supplier_id` (int): Filtrar por fornecedor
- `low_stock` (boolean): Apenas estoque baixo
- `search` (string): Busca por nome

### Opções de Ingredientes
```http
GET /api/ingredients/options
```

### Estoque Baixo
```http
GET /api/ingredients/low-stock
```

### Vencimento Próximo
```http
GET /api/ingredients/expiring-soon
```

### Criar Ingrediente
```http
POST /api/ingredients
```

**Request Body:**
```json
{
    "name": "Carne Bovina",
    "unit": "kg",
    "cost_per_unit": 35.00,
    "current_stock": 10.5,
    "minimum_stock": 2.0,
    "supplier_id": 1,
    "expiry_date": "2024-12-31"
}
```

### Visualizar Ingrediente
```http
GET /api/ingredients/{id}
```

### Atualizar Ingrediente
```http
PUT /api/ingredients/{id}
```

### Deletar Ingrediente
```http
DELETE /api/ingredients/{id}
```

## 🏢 Gestão de Fornecedores

### Listar Fornecedores
```http
GET /api/suppliers
```

### Opções de Fornecedores
```http
GET /api/suppliers/options
```

### Criar Fornecedor
```http
POST /api/suppliers
```

**Request Body:**
```json
{
    "name": "Fornecedor ABC Ltda",
    "contact_name": "João Silva",
    "email": "contato@fornecedor.com",
    "phone": "(11) 99999-9999",
    "address": "Rua das Flores, 123",
    "cnpj": "12.345.678/0001-90",
    "status": "active"
}
```

### Visualizar Fornecedor
```http
GET /api/suppliers/{id}
```

### Atualizar Fornecedor
```http
PUT /api/suppliers/{id}
```

### Ativar/Desativar
```http
POST /api/suppliers/{id}/toggle-status
```

### Deletar Fornecedor
```http
DELETE /api/suppliers/{id}
```

## 📊 Gestão de Estoque

### Visualizar Estoque
```http
GET /api/stock
```

### Movimentações
```http
GET /api/stock/movements
```

### Ajustes
```http
GET /api/stock/adjustments
```

### Estoque Baixo
```http
GET /api/stock/low-stock
```

### Relatório de Estoque
```http
GET /api/stock/report
```

### Adicionar Estoque
```http
POST /api/stock/add
```

**Request Body:**
```json
{
    "ingredient_id": 1,
    "quantity": 5.0,
    "cost_per_unit": 35.00,
    "supplier_id": 1,
    "notes": "Compra semanal"
}
```

### Remover Estoque
```http
POST /api/stock/remove
```

**Request Body:**
```json
{
    "ingredient_id": 1,
    "quantity": 2.0,
    "reason": "Vencimento",
    "notes": "Produto vencido"
}
```

### Ajustar Estoque
```http
POST /api/stock/adjust
```

**Request Body:**
```json
{
    "ingredient_id": 1,
    "new_quantity": 8.5,
    "reason": "Inventário",
    "notes": "Ajuste após inventário"
}
```

## 📈 Códigos de Status HTTP

- `200` - OK: Requisição bem-sucedida
- `201` - Created: Recurso criado com sucesso
- `204` - No Content: Operação bem-sucedida sem conteúdo
- `400` - Bad Request: Dados inválidos
- `401` - Unauthorized: Não autenticado
- `403` - Forbidden: Sem permissão
- `404` - Not Found: Recurso não encontrado
- `422` - Unprocessable Entity: Erro de validação
- `500` - Internal Server Error: Erro interno

## 🔒 Permissões

### Níveis de Acesso
- **admin**: Acesso total ao sistema
- **manager**: Gestão de vendas e relatórios
- **cashier**: Operação de caixa e vendas
- **viewer**: Apenas visualização

### Permissões Específicas
- `users.view`, `users.create`, `users.edit`, `users.delete`
- `roles.view`, `roles.create`, `roles.edit`, `roles.delete`
- `cash.operate`, `cash.manage`, `cash.audit`
- `products.view`, `products.manage`
- `inventory.view`, `inventory.manage`
- `suppliers.view`, `suppliers.manage`
- `payment_methods.manage`

## 📝 Exemplos de Uso

### Fluxo Completo de Venda

1. **Login**
```bash
curl -X POST /api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"vendedor@empresa.com","password":"senha123"}'
```

2. **Abrir Caixa**
```bash
curl -X POST /api/cash/open \
  -H "Authorization: Bearer {token}" \
  -d '{"initial_amount":100.00}'
```

3. **Criar Venda**
```bash
curl -X POST /api/sales \
  -H "Authorization: Bearer {token}" \
  -d '{
    "items":[{"product_id":1,"quantity":2,"unit_price":15.50}],
    "payment_method_id":1,
    "amount_paid":50.00
  }'
```

4. **Fechar Caixa**
```bash
curl -X POST /api/cash/{id}/close \
  -H "Authorization: Bearer {token}" \
  -d '{"final_amount":500.00}'
```

## 🚨 Rate Limiting

- **Autenticação**: 5 tentativas por minuto
- **API Geral**: 60 requisições por minuto
- **Relatórios**: 10 requisições por minuto

## 📞 Suporte

Para dúvidas sobre a API:
- 📧 Email: api@sistema-erp.com
- 📚 Documentação: https://docs.sistema-erp.com
- 🐛 Issues: https://github.com/sistema-erp/issues

---

**Versão da API: v1.0**