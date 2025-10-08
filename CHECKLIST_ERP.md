# 📋 CHECKLIST - ERP de Vendas para Restaurantes

## 📝 Descrição do Projeto

**ERP-v2** é um sistema completo de gestão desenvolvido para automatizar e centralizar todas as operações de restaurantes — desde o atendimento no balcão ou mesa até o controle de estoque, financeiro e gestão de colaboradores.

### 🎯 Objetivo
Criar um sistema modular, intuitivo e adaptável a diferentes tamanhos de operação, desde lanchonetes até redes completas de restaurantes.

### 🏗️ Arquitetura
- **Framework:** Laravel 10
- **Banco de Dados:** MySQL
- **Frontend:** Blade Templates + Bootstrap/Tailwind
- **Autenticação:** Laravel Sanctum
- **Estrutura:** MVC Pattern

---

## 🗄️ Estrutura do Banco de Dados

### Tabelas Principais:

#### 👥 Usuários e Permissões
- [x] ✅ `users` - Dados dos colaboradores (expandido com CPF, telefone, salário, etc.)
- [x] ✅ `roles` - Níveis de acesso (Admin, Gerente, Atendente, Cozinha)
- [x] ✅ `permissions` - Permissões específicas por módulo
- [x] ✅ `role_user` - Relacionamento usuário-função com metadados
- [x] ✅ `role_permission` - Relacionamento papel-permissão

#### 💰 Módulo Financeiro/Caixa
- [x] ✅ `cash_registers` - Registros de caixa
- [x] ✅ `cash_openings` - Aberturas de caixa
- [x] ✅ `cash_closings` - Fechamentos de caixa
- [x] ✅ `cash_movements` - Movimentações (sangria, suprimento)
- [x] ✅ `sales` - Vendas realizadas
- [x] ✅ `sale_items` - Itens das vendas
- [x] ✅ `payment_methods` - Formas de pagamento
- [x] ✅ `payments` - Pagamentos das vendas

#### 🍔 Produtos e Estoque
- [x] ✅ `categories` - Categorias de produtos
- [x] ✅ `products` - Produtos finais (pratos, bebidas)
- [x] ✅ `ingredients` - Insumos/ingredientes
- [x] ✅ `product_compositions` - Composição dos produtos
- [x] ✅ `suppliers` - Fornecedores
- [x] ✅ `stock_movements` - Movimentações de estoque
- [x] ✅ `inventory_adjustments` - Ajustes de inventário

#### 📊 Relatórios e Controle
- [ ] 🔄 `daily_reports` - Relatórios diários
- [ ] 🔄 `product_costs` - Custos dos produtos
- [ ] 🔄 `stock_alerts` - Alertas de estoque mínimo

---

## 🚀 FASES DE DESENVOLVIMENTO

### 📋 FASE 1: CONFIGURAÇÃO INICIAL
- [x] ✅ Projeto Laravel 10 criado
- [x] ✅ Configuração inicial do .env
- [x] ✅ Configurar banco de dados MySQL
- [x] ✅ Instalar dependências adicionais (Bootstrap/Tailwind)
- [x] ✅ Configurar Laravel Sanctum para autenticação

### 📋 FASE 2: ESTRUTURA DO BANCO
- [x] ✅ Migration: Tabelas de usuários e permissões
- [x] ✅ Migration: Tabelas do módulo financeiro
- [x] ✅ Migration: Tabelas de produtos e estoque
- [x] ✅ Seeders: Dados iniciais (roles, permissions)
- [x] ✅ Seeders: Métodos de pagamento padrão
- [x] ✅ Seeders: Dados iniciais de produtos e estoque
- [x] ✅ Models: User, Role, Permission com relacionamentos completos
- [x] ✅ Models: Módulo financeiro (CashRegister, Sale, Payment, etc.)
- [x] ✅ Models: Módulo de produtos e estoque completo

### 📋 FASE 3: AUTENTICAÇÃO E AUTORIZAÇÃO
- [x] ✅ Sistema de login/logout com Sanctum
- [x] ✅ Middleware de autorização por permissões
- [x] ✅ API RESTful para autenticação
- [x] ✅ Gestão de usuários (CRUD completo)
- [x] ✅ Sistema de verificação de permissões
- [x] ✅ Dashboard principal com menu baseado em permissões

### 📋 FASE 4: MÓDULO DE CAIXA (PDV)
- [x] ✅ Interface de abertura de caixa
- [x] ✅ Tela de vendas (PDV)
- [x] ✅ Registro de vendas com múltiplas formas de pagamento
- [x] ✅ Funcionalidade de sangria
- [x] ✅ Funcionalidade de suprimento
- [x] ✅ Fechamento de caixa
- [x] ✅ Relatório de movimentação diária
- [x] ✅ Controllers: CashController, SaleController, PaymentMethodController
- [x] ✅ API Routes: Rotas completas implementadas
- [x] ✅ Dashboard principal com indicadores
- [x] ✅ Interface de gerenciamento de formas de pagamento
- [x] ✅ Sistema completo de PDV funcional

### 📋 FASE 5: GESTÃO DE PRODUTOS
- [x] ✅ CRUD de categorias
- [x] ✅ CRUD de produtos
- [x] ✅ CRUD de ingredientes/insumos
- [x] ✅ Sistema de composição de produtos
- [x] ✅ Cálculo automático de custos
- [x] ✅ Gestão de fornecedores
- [x] ✅ Controllers completos para todos os módulos
- [x] ✅ API Routes implementadas
- [x] ✅ Web Routes implementadas
- [x] ✅ Service classes para lógica de negócio
- [x] ✅ Views para categorias (index, create, edit, show)
- [x] ✅ Views para produtos (edit, show) - concluído
- [x] ✅ Views para ingredientes - concluído
- [x] ✅ Views para fornecedores - concluído
- [x] ✅ Correção da rota de logout - concluído

### 📋 FASE 6: CONTROLE DE ESTOQUE
- [x] ✅ Entrada de mercadorias
- [x] ✅ Baixa automática por vendas
- [x] ✅ Ajustes manuais de inventário
- [x] ✅ Alertas de estoque mínimo
- [x] ✅ Controle de validade
- [x] ✅ Relatórios de movimentação
- [x] ✅ Controllers e Services implementados
- [x] ✅ API e Web Routes implementadas
- [x] ✅ Views para controle de estoque

### 📋 FASE 7: RELATÓRIOS E DASHBOARDS
- [x] ✅ Dashboard principal com KPIs
- [x] ✅ Relatórios de vendas
- [x] ✅ Relatórios financeiros
- [x] ✅ Relatórios de estoque
- [x] ✅ Relatórios de desempenho
- [x] ✅ Exportação para PDF/Excel

### 📋 FASE 8: OTIMIZAÇÕES E MELHORIAS
- [ ] 🔄 Interface responsiva
- [ ] 🔄 Validações e tratamento de erros
- [ ] 🔄 Logs de auditoria
- [ ] 🔄 Backup automático
- [ ] 🔄 Testes automatizados
- [ ] 🔄 Documentação técnica

---

## 📐 Regras de Negócio

### 💰 Caixa/PDV
1. **Abertura obrigatória:** Caixa deve ser aberto antes de qualquer venda
2. **Fundo de troco:** Valor inicial deve ser informado na abertura
3. **Sangria autorizada:** Apenas gerentes podem autorizar sangrias
4. **Fechamento completo:** Cálculo automático de diferenças
5. **Rastreabilidade:** Todas as ações devem ser logadas com usuário responsável

### 👥 Usuários e Permissões
1. **Administrador:** Acesso total ao sistema
2. **Gerente:** Gestão operacional, relatórios e autorizações
3. **Atendente/Caixa:** Apenas PDV e vendas
4. **Cozinha:** Visualização de comandas em preparo
5. **Login único:** Cada colaborador deve ter credenciais individuais

### 🍔 Produtos e Estoque
1. **Composição obrigatória:** Produtos devem ter ingredientes definidos
2. **Baixa automática:** Venda deve reduzir estoque automaticamente
3. **Estoque mínimo:** Sistema deve alertar quando atingir limite
4. **Custo dinâmico:** Preço de custo deve ser atualizado a cada entrada
5. **Validade controlada:** Produtos perecíveis devem ter data de vencimento

### 📊 Relatórios
1. **Dados em tempo real:** Informações sempre atualizadas
2. **Filtros por período:** Relatórios devem permitir seleção de datas
3. **Exportação:** Possibilidade de gerar PDF e Excel
4. **Auditoria:** Histórico de todas as operações
5. **Performance:** Indicadores de vendas e margem de lucro

---

## 🎨 Interface e Experiência

### Características da UI/UX:
- [ ] 🔄 Design responsivo (mobile-first)
- [ ] 🔄 Interface intuitiva e rápida
- [ ] 🔄 Cores e ícones padronizados
- [ ] 🔄 Feedback visual para ações
- [ ] 🔄 Atalhos de teclado para PDV
- [ ] 🔄 Modo escuro/claro

---

## 🔧 Tecnologias e Dependências

### Backend:
- [x] ✅ Laravel 10
- [x] ✅ Laravel Sanctum (API Authentication)
- [ ] 🔄 Laravel Excel (Exportação)
- [ ] 🔄 Barryvdh/DomPDF (Relatórios PDF)

### Frontend:
- [x] ✅ Bootstrap 5 (via CDN)
- [x] ✅ Axios (HTTP Client)
- [x] ✅ Chart.js (Gráficos)
- [x] ✅ SortableJS (Tabelas interativas)
- [x] ✅ Bootstrap Icons

### Banco de Dados:
- [x] ✅ MySQL 8.0+
- [ ] 🔄 Redis (Cache e sessões)

---

## 📈 Métricas de Sucesso

### KPIs do Sistema:
- [ ] 🔄 Tempo de resposta < 2 segundos
- [ ] 🔄 Disponibilidade > 99%
- [ ] 🔄 Precisão de estoque > 98%
- [ ] 🔄 Satisfação do usuário > 4.5/5
- [ ] 🔄 Redução de erros operacionais > 80%

---

## 📝 Observações Importantes

1. **Backup:** Implementar rotina de backup automático diário
2. **Segurança:** Criptografia de dados sensíveis
3. **Performance:** Otimização de consultas e cache
4. **Escalabilidade:** Preparar para múltiplas unidades
5. **Manutenção:** Logs detalhados para troubleshooting

---

## 🎯 Progresso Atual

### ✅ **CONCLUÍDO:**
- **Sistema de Autenticação Completo**: Login/logout, tokens Sanctum, middleware de permissões
- **Estrutura de Usuários e Permissões**: 5 papéis predefinidos, 28 permissões organizadas por módulo
- **API RESTful**: Endpoints protegidos com controle de acesso granular
- **Banco de Dados**: Migrations executadas, seeders populados, usuário admin criado
- **Models e Relacionamentos**: User, Role, Permission com relacionamentos many-to-many
- **Middleware de Segurança**: Verificação automática de permissões nas rotas
- **Módulo Financeiro - Estrutura**: 8 tabelas criadas (cash_registers, sales, payments, etc.)
- **Models do Caixa**: 8 models implementados com relacionamentos completos
- **Seeders Financeiros**: PaymentMethodSeeder com 7 métodos de pagamento padrão
- **Módulo de Caixa/PDV Completo**: Sistema funcional de ponto de venda
- **Controllers Financeiros**: CashController, SaleController, PaymentMethodController implementados
- **Interfaces de Usuário**: 7 telas completas (Dashboard, Caixa, PDV, Relatórios, etc.)
- **API Routes Completas**: 25+ endpoints para módulo de caixa com controle de permissões
- **Sistema de Relatórios**: Relatórios diários com gráficos e exportação
- **Dashboard Operacional**: Indicadores em tempo real e ações rápidas

### 🔄 **EM ANDAMENTO:**
- **Preparação para Fase 5**: Gestão de Produtos e Estoque

### 📊 **Estatísticas:**
- **Tabelas criadas**: 16 (8 autenticação + 8 módulo financeiro)
- **Seeders executados**: 4 (RoleSeeder, PermissionSeeder, RolePermissionSeeder, PaymentMethodSeeder)
- **Controllers criados**: 6 (AuthController, UserController, RoleController, CashController, SaleController, PaymentMethodController)
- **Models implementados**: 11 (User, Role, Permission + 8 do módulo financeiro)
- **Middleware implementado**: CheckPermission
- **Rotas API**: 25+ endpoints com controle de permissões
- **Interfaces criadas**: 7 telas completas (Dashboard, Caixa, PDV, Movimentações, Fechamento, Relatórios, Formas de Pagamento)
- **Funcionalidades implementadas**: Sistema completo de PDV operacional

---

**Status do Projeto:** 🚀 Em Desenvolvimento Ativo  
**Última Atualização:** 07/01/2025  
**Responsável:** Crystian  
**Versão:** 1.0.0  
**Fase Atual:** FASE 4 - CONCLUÍDA ✅ | Próxima: FASE 5 - Gestão de Produtos