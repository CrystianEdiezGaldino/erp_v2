# 🛒 MANUAL DO SISTEMA PDV (Ponto de Venda)

## 📋 Visão Geral

Sistema completo de Ponto de Venda (PDV) desenvolvido para vendas presenciais, com interface moderna, intuitiva e funcional.

---

## ✨ FUNCIONALIDADES PRINCIPAIS

### 1. 🔍 Busca de Produtos

#### Métodos de Busca:
- **Digite o nome do produto** e pressione ENTER
- **Escaneie o código de barras** com leitor
- **Busca automática** enquanto digita (sugestões em tempo real)
- **Listar todos os produtos** através do botão "Listar Produtos"

#### Atalhos:
- `ENTER` - Adicionar produto ao carrinho
- `F4` - Focar no campo de busca
- `ESC` - Limpar campo de busca

---

### 2. 🛒 Carrinho de Compras

#### Funcionalidades:
- ✅ Adicionar produtos com quantidade personalizada
- ✅ Aumentar/diminuir quantidade com botões + e -
- ✅ Editar quantidade diretamente no campo
- ✅ Remover itens individualmente
- ✅ Limpar carrinho completo
- ✅ Visualizar subtotal por item
- ✅ Contador de itens no carrinho

#### Interface:
```
┌────────────────────────────────────────────────────┐
│ Produto          │ Código │ Qtd │ Unit. │ Total    │
├────────────────────────────────────────────────────┤
│ Produto A        │ 001    │ [2] │ 10,00 │ 20,00    │
│ Produto B        │ 002    │ [1] │ 15,50 │ 15,50    │
└────────────────────────────────────────────────────┘
```

---

### 3. 💰 Sistema de Pagamento

#### Múltiplas Formas de Pagamento:
- 💵 **Dinheiro** - com cálculo automático de troco
- 📱 **PIX** - pagamento instantâneo
- 💳 **Cartão de Crédito** - com código de autorização
- 💳 **Cartão de Débito** - com código de autorização
- 🎟️ **Vale Alimentação/Refeição**
- 🎫 **Outros métodos** configuráveis

#### Funcionalidades de Pagamento:
- ✅ **Pagamento dividido** - Aceitar múltiplos métodos na mesma venda
- ✅ **Cálculo de troco** automático para pagamento em dinheiro
- ✅ **Valores parciais** - Cliente pode pagar parte em uma forma e parte em outra
- ✅ **Controle de valores** - Sistema valida se o total foi completamente pago
- ✅ **Listagem de pagamentos** - Visualizar todos os pagamentos adicionados

#### Exemplo de Pagamento Dividido:
```
Total da Venda: R$ 150,00

Pagamento 1: PIX        - R$ 100,00
Pagamento 2: Dinheiro   - R$ 60,00
              Recebido: - R$ 60,00
              Troco:    - R$ 10,00
              
Total Pago: R$ 150,00 ✅
Troco: R$ 10,00
```

---

### 4. 🎯 Desconto

#### Tipos de Desconto:
- **Desconto no total** - Aplicado ao valor final da venda
- Campo de entrada em reais (R$)
- Atualização automática do total

---

### 5. 👤 Cliente (Opcional)

#### Informações do Cliente:
- Nome completo
- CPF/CNPJ
- Dados salvos para emissão de nota fiscal futura
- Útil para sistema de fidelidade

---

### 6. 🧾 Finalização da Venda

#### Processo de Finalização:

1. **Validações Automáticas:**
   - ✅ Caixa deve estar aberto
   - ✅ Carrinho não pode estar vazio
   - ✅ Total pago deve ser >= Total da venda

2. **Registro no Sistema:**
   - Gera número único de venda (formato: YYYYMMDD0001)
   - Salva todos os itens
   - Salva todas as formas de pagamento
   - Vincula ao caixa aberto
   - Registra operador responsável

3. **Tela de Confirmação:**
   - ✅ Mensagem de sucesso
   - ✅ Número da venda
   - ✅ Resumo dos valores
   - ✅ Opções de impressão/envio

---

### 7. 🖨️ Cupom Não Fiscal

#### Informações no Cupom:
```
================================
         ERP v2
     CUPOM NÃO FISCAL
================================

Nº VENDA: #202510080001
DATA/HORA: 08/10/2025 14:30:15
OPERADOR: João Silva
CLIENTE: Maria Santos

--------------------------------
ITENS DA VENDA
--------------------------------
Produto A
001            2.00   10.00  20.00

Produto B
002            1.00   15.50  15.50

--------------------------------
SUBTOTAL:              R$ 35,50
DESCONTO:              R$  5,00
--------------------------------
TOTAL:                 R$ 30,50
================================

FORMAS DE PAGAMENTO
PIX:                   R$ 20,00
Dinheiro:              R$ 15,00
  └─ Troco:            R$  4,50

TOTAL PAGO:            R$ 30,50
TROCO TOTAL:           R$  4,50

================================
   OBRIGADO PELA PREFERÊNCIA!
        VOLTE SEMPRE!
================================
```

#### Opções de Envio:
- 🖨️ **Imprimir** - Impressora térmica (80mm)
- 📧 **E-mail** - Enviar cupom por e-mail
- 📱 **WhatsApp** - Compartilhar via WhatsApp

---

### 8. 📊 Histórico de Vendas

#### Funcionalidades:
- ✅ Listar vendas do dia
- ✅ Filtrar por período
- ✅ Buscar por número da venda ou cliente
- ✅ Visualizar detalhes completos
- ✅ Cancelar vendas (com motivo)
- ✅ Reimprimir cupom

#### Informações Exibidas:
- Número da venda
- Data/hora
- Cliente
- Valor total
- Status (Concluída/Cancelada/Pendente)
- Botões de ação

---

### 9. ⏸️ Suspender Venda

#### Como Funciona:
1. Durante uma venda, clique em "Suspender"
2. Venda é salva temporariamente
3. Pode iniciar nova venda
4. Usar F9 para recuperar venda suspensa

---

## ⌨️ ATALHOS DE TECLADO

| Tecla | Ação |
|-------|------|
| `F2` | Finalizar Venda |
| `F4` | Focar na Busca de Produtos |
| `F9` | Recuperar Venda Suspensa |
| `ESC` | Limpar Busca |
| `ENTER` | Adicionar Produto (na busca) |

---

## 🔐 SEGURANÇA E VALIDAÇÕES

### Validações Implementadas:
- ✅ Caixa deve estar aberto para realizar vendas
- ✅ Quantidade mínima de produtos: 1
- ✅ Valor mínimo: R$ 0,01
- ✅ Pagamento completo antes de finalizar
- ✅ Troco calculado automaticamente
- ✅ Registro de operador em cada venda
- ✅ Log de cancelamentos com motivo

---

## 📱 FLUXO DE USO COMPLETO

### Cenário: Venda de R$ 100,00 dividida em 2 pagamentos

1. **Abrir o PDV** (`/sales`)
2. **Verificar caixa** (deve estar aberto)
3. **Buscar produtos:**
   - Digite "Produto A" → ENTER
   - Escaneie código de barras "123456789"
4. **Ajustar quantidades** no carrinho
5. **Aplicar desconto** (opcional): R$ 10,00
6. **Informar cliente** (opcional):
   - Nome: João Silva
   - CPF: 000.000.000-00
7. **Adicionar pagamentos:**
   - Clique em "PIX" → R$ 50,00 ✅
   - Clique em "Dinheiro" → R$ 60,00
     - Recebido: R$ 60,00
     - Troco: R$ 10,00 ✅
8. **Finalizar Venda** (F2)
9. **Tela de confirmação:**
   - Venda #202510080001 ✅
   - Total: R$ 90,00
   - Pago: R$ 100,00
   - Troco: R$ 10,00
10. **Imprimir cupom** 🖨️

---

## 🎨 INTERFACE

### Layout:
```
┌─────────────────────────────────────┬──────────────────┐
│ 🔍 Busca de Produtos                │ 👤 Cliente       │
│ [Digite ou escaneie código...]      │ Nome: _______    │
│                                     │ CPF: ________    │
│ 🛒 Carrinho (3 itens)               ├──────────────────┤
│ ┌─────────────────────────────────┐ │ 💵 Resumo        │
│ │ Produto    │Qtd│ Preço │ Total  │ │ Subtotal: 100,00│
│ │ Item 1     │ 2 │ 25,00 │ 50,00  │ │ Desconto:  10,00│
│ │ Item 2     │ 1 │ 50,00 │ 50,00  │ │ ──────────────  │
│ └─────────────────────────────────┘ │ TOTAL:     90,00│
│                                     ├──────────────────┤
│                                     │ 💳 Pagamento     │
│                                     │ [PIX] [Dinheiro] │
│                                     │ [Crédito] [Mais] │
│                                     │                  │
│                                     │ ✅ FINALIZAR (F2)│
└─────────────────────────────────────┴──────────────────┘
```

---

## 🛠️ CONFIGURAÇÃO NECESSÁRIA

### Antes de Usar:

1. **Abrir um Caixa:**
   - Ir em `/cash`
   - Clicar em "Abrir Caixa"
   - Selecionar caixa físico (Caixa 1, 2, etc.)
   - Informar valor inicial (troco)

2. **Cadastrar Produtos:**
   - Ir em `/products/products`
   - Cadastrar produtos com preços

3. **Configurar Métodos de Pagamento:**
   - Ir em `/payment-methods`
   - Ativar métodos desejados

---

## 📊 RELATÓRIOS E ESTATÍSTICAS

### Informações Disponíveis:
- Total de vendas do dia
- Valor médio por venda (ticket médio)
- Produtos mais vendidos
- Formas de pagamento mais utilizadas
- Histórico completo de vendas

---

## ❌ CANCELAMENTO DE VENDAS

### Como Cancelar:
1. Abrir histórico de vendas
2. Localizar venda
3. Clicar em "Cancelar"
4. Informar motivo do cancelamento
5. Confirmar

### Observações:
- Venda cancelada não pode ser recuperada
- Motivo do cancelamento é registrado
- Usuário e data/hora são registrados

---

## 🆘 RESOLUÇÃO DE PROBLEMAS

### "Caixa Fechado"
**Problema:** Não é possível finalizar vendas  
**Solução:** Abra um caixa em `/cash`

### "Nenhum produto encontrado"
**Problema:** Busca não retorna produtos  
**Solução:** Verifique se há produtos cadastrados e ativos

### "Valor pago insuficiente"
**Problema:** Botão finalizar desabilitado  
**Solução:** Adicione pagamentos até cobrir o valor total

### "Erro ao finalizar venda"
**Problema:** Venda não é registrada  
**Solução:** Verifique conexão com banco de dados e logs do sistema

---

## 🚀 PRÓXIMAS FUNCIONALIDADES

### Em Desenvolvimento:
- [ ] Sistema de fidelidade (pontos por compra)
- [ ] Emissão de nota fiscal eletrônica (NF-e)
- [ ] Integração com impressora térmica
- [ ] Envio automático de cupom por e-mail/WhatsApp
- [ ] Relatório de vendas por operador
- [ ] Metas de vendas diárias
- [ ] Dashboard em tempo real

---

## 📞 SUPORTE

Para dúvidas ou problemas, consulte a documentação técnica em:
- `/docs/API.md`
- `/docs/ARQUITETURA.md`
- `/docs/MODELOS_DADOS.md`

---

**Versão:** 2.0.0  
**Última Atualização:** {{ date('d/m/Y') }}

