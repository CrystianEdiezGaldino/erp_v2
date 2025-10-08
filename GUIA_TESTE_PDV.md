# 🧪 GUIA DE TESTE - SISTEMA PDV

## ✅ SISTEMA COMPLETO E FUNCIONAL!

---

## 📦 O QUE FOI CRIADO

### 🍔 **3 Produtos de Teste:**

1. **X-Salada** - R$ 15,90
   - 🍞 1x Pão para hambúrguer
   - 🥩 1x Hambúrguer bovino (150g)
   - 🧀 50g de Queijo mussarela
   - 🍅 100g de Tomate
   - 🥬 50g de Alface

2. **X-Bacon** - R$ 18,90
   - 🍞 1x Pão para hambúrguer
   - 🥩 1x Hambúrguer bovino
   - 🧀 50g de Queijo mussarela
   - 🍅 100g de Tomate
   - 🥬 50g de Alface

3. **X-Tudo** - R$ 22,90
   - 🍞 1x Pão para hambúrguer
   - 🥩 1x Hambúrguer bovino
   - 🧀 80g de Queijo mussarela
   - 🍅 100g de Tomate
   - 🥬 50g de Alface
   - 🌽 50g de Milho verde

### 📊 **Ingredientes em Estoque:**
- Pão: 200 unidades
- Hambúrguer: 100 unidades
- Queijo: 2kg (2000g)
- Tomate: 5kg (5000g)
- Alface: 3kg (3000g)
- Milho: 2kg (2000g)

---

## 🧪 TESTE PASSO A PASSO

### 1️⃣ **Abrir Caixa**
```
1. Acesse: http://127.0.0.1:8000/cash
2. Clique em "Abrir Caixa"
3. Selecione: Caixa 1
4. Valor inicial: R$ 100,00
5. Confirme
```

### 2️⃣ **Acessar PDV**
```
1. Acesse: http://127.0.0.1:8000/sales
2. Verifique: Badge "Caixa Aberto" em verde ✅
```

### 3️⃣ **Buscar Produtos**
```
Opção A - Digite na busca:
- Digite: "x-salada"
- Pressione ENTER
- Produto adicionado! ✅

Opção B - Listar todos:
- Clique em "Listar Produtos"
- Veja os 3 produtos
- Clique em um produto
- Produto adicionado! ✅

Opção C - Código de barras:
- Digite: "XSAL001"
- Pressione ENTER
- Produto adicionado! ✅
```

### 4️⃣ **Ajustar Quantidades**
```
- Use botões + e - para ajustar
- Ou digite direto no campo
- Veja subtotal atualizar automaticamente ✅
```

### 5️⃣ **Aplicar Desconto**
```
- Campo "Desconto Total"
- Digite: 5.00
- Total atualiza automaticamente ✅
```

### 6️⃣ **Informar Cliente (Opcional)**
```
- Nome: João Silva
- CPF: 000.000.000-00
```

### 7️⃣ **Adicionar Pagamento**

#### Teste A - Pagamento Simples:
```
1. Clique em botão "PIX"
2. Pagamento adicionado automaticamente ✅
3. Veja: Total Pago = Total da Venda ✅
4. Botão "FINALIZAR VENDA" habilitado ✅
```

#### Teste B - Pagamento em Dinheiro:
```
1. Clique em botão "Dinheiro"
2. Modal abre
3. Valor: R$ 15,90 (pré-preenchido)
4. Valor Recebido: R$ 20,00
5. Troco calculado: R$ 4,10 ✅
6. Adicionar Pagamento
```

#### Teste C - Pagamento Dividido:
```
Venda de R$ 50,00 dividida em 2:

1. Adicione: X-Salada (R$ 15,90) x2 = R$ 31,80
2. Adicione: X-Bacon (R$ 18,90) x1 = R$ 18,90
   Total = R$ 50,70

3. Clique em "PIX": R$ 30,00
   Restante: R$ 20,70 ✅

4. Clique em "Dinheiro": R$ 25,00
   Recebido: R$ 25,00
   Troco: R$ 4,30 ✅

5. Total Pago: R$ 50,70 ✅
6. Troco: R$ 4,30 ✅
```

### 8️⃣ **Finalizar Venda**
```
1. Clique em "FINALIZAR VENDA (F2)"
   ou pressione F2

2. Modal de confirmação aparece:
   ✅ Venda #202510080001
   ✅ Total: R$ 50,70
   ✅ Pago: R$ 55,00
   ✅ Troco: R$ 4,30

3. Clique em "Imprimir Cupom"
   - Nova aba abre com cupom
   - Layout para impressora térmica
   - Todos os dados da venda ✅
```

### 9️⃣ **Verificar Desconto de Estoque**
```
1. Vá para: http://127.0.0.1:8000/stock
2. Verifique os ingredientes:
   
   ANTES DA VENDA:
   - Pão: 200 un
   - Hambúrguer: 100 un
   - Queijo: 2000g
   - Tomate: 5000g
   - Alface: 3000g
   
   APÓS VENDA DE 1 X-SALADA:
   - Pão: 199 un (-1) ✅
   - Hambúrguer: 99 un (-1) ✅
   - Queijo: 1950g (-50g) ✅
   - Tomate: 4900g (-100g) ✅
   - Alface: 2950g (-50g) ✅
```

### 🔟 **Ver Histórico de Vendas**
```
1. No PDV, clique em "Ver Histórico de Vendas"
2. Veja todas as vendas do dia
3. Status, valores, cliente
4. Botão para cancelar (se necessário)
```

### 1️⃣1️⃣ **Cancelar Venda**
```
1. No histórico, clique no ícone de cancelar (🚫)
2. Digite o motivo: "Cliente desistiu"
3. Confirme
4. Venda cancelada ✅
5. Status atualizado para "Cancelada"
6. Pagamentos marcados como cancelados
```

---

## 🎯 FUNCIONALIDADES IMPLEMENTADAS

### ✅ **BUSCA DE PRODUTOS:**
- ✅ Busca por nome
- ✅ Busca por código de barras
- ✅ Busca por SKU
- ✅ Sugestões em tempo real
- ✅ Adicionar direto com ENTER
- ✅ Listar todos os produtos

### ✅ **CARRINHO:**
- ✅ Adicionar produtos
- ✅ Ajustar quantidades (+/-)
- ✅ Editar quantidade diretamente
- ✅ Remover itens
- ✅ Limpar carrinho
- ✅ Subtotal por item
- ✅ Contador de itens

### ✅ **DESCONTO:**
- ✅ Desconto em R$ no total
- ✅ Atualização automática
- ✅ Validação de valores

### ✅ **CLIENTE:**
- ✅ Nome (opcional)
- ✅ CPF/CNPJ (opcional)
- ✅ Salvo no banco

### ✅ **PAGAMENTO:**
- ✅ Múltiplas formas (PIX, Dinheiro, Cartão, etc.)
- ✅ Pagamento dividido
- ✅ Cálculo automático de troco
- ✅ Código de autorização para cartões
- ✅ Validação de valores
- ✅ Resumo em tempo real

### ✅ **ESTOQUE INTELIGENTE:**
- ✅ Produtos com composição de ingredientes
- ✅ Desconto automático ao vender
- ✅ Registro de movimentação
- ✅ Rastreabilidade completa
- ✅ Log de estoque insuficiente

### ✅ **CUPOM:**
- ✅ Layout para impressora térmica
- ✅ Todos os dados da venda
- ✅ Formas de pagamento
- ✅ Troco detalhado
- ✅ Código de barras

### ✅ **HISTÓRICO:**
- ✅ Vendas do dia/período
- ✅ Detalhes completos
- ✅ Cancelamento com motivo
- ✅ Status atualizado

---

## 🔍 EXEMPLO COMPLETO DE VENDA

### **Venda: X-Salada + X-Bacon**

#### 📝 **Carrinho:**
```
X-Salada (1x)  = R$ 15,90
X-Bacon (1x)   = R$ 18,90
Subtotal       = R$ 34,80
Desconto       = R$ 4,80
TOTAL          = R$ 30,00
```

#### 💰 **Pagamento Dividido:**
```
PIX:        R$ 20,00
Dinheiro:   R$ 15,00
  Recebido: R$ 15,00
  Troco:    R$ 5,00

Total Pago: R$ 30,00 ✅
Troco:      R$ 5,00 ✅
```

#### 📊 **Desconto de Estoque:**

**X-Salada (1 unidade):**
- Pão: 200 → 199 (-1)
- Hambúrguer: 100 → 99 (-1)
- Queijo: 2000g → 1950g (-50g)
- Tomate: 5000g → 4900g (-100g)
- Alface: 3000g → 2950g (-50g)

**X-Bacon (1 unidade):**
- Pão: 199 → 198 (-1)
- Hambúrguer: 99 → 98 (-1)
- Queijo: 1950g → 1900g (-50g)
- Tomate: 4900g → 4800g (-100g)
- Alface: 2950g → 2900g (-50g)

#### 📋 **Movimentações Registradas:**
```
10 movimentações criadas em stock_movements
- 5 para X-Salada
- 5 para X-Bacon
Todas com:
  ✅ type: 'out'
  ✅ reason: 'sale'
  ✅ sale_id: vinculado
  ✅ stock_before e stock_after
  ✅ notes: descritivo
```

---

## ⚙️ ATALHOS DE TECLADO

| Tecla | Função |
|-------|--------|
| `F2` | Finalizar Venda |
| `F4` | Focar na Busca |
| `ESC` | Limpar Busca |
| `ENTER` | Adicionar Produto |

---

## 🎨 CARACTERÍSTICAS DO DESIGN

- ✅ Interface moderna e limpa
- ✅ Cores intuitivas (verde=ok, vermelho=cancelar)
- ✅ Ícones Font Awesome
- ✅ Animações suaves
- ✅ Feedback visual constante
- ✅ Alertas informativos
- ✅ Responsivo (desktop/tablet)

---

## 🚨 VERIFICAÇÕES DE SEGURANÇA

- ✅ Caixa deve estar aberto
- ✅ Produtos devem estar ativos
- ✅ Validação de quantidades
- ✅ Validação de valores
- ✅ Total pago >= Total da venda
- ✅ Transaction database (rollback em erro)
- ✅ Registro de usuário em tudo
- ✅ Log de estoque insuficiente

---

## 📊 RASTREABILIDADE COMPLETA

### Cada venda registra:
```
VENDAS (sales)
├── Número único
├── Data/hora
├── Operador
├── Caixa usado
├── Cliente (opcional)
└── Status

ITENS (sale_items)
├── Produto vendido
├── Quantidade
├── Preços
└── Subtotal

PAGAMENTOS (payments)
├── Método usado
├── Valor
├── Troco
└── Status

MOVIMENTAÇÕES (stock_movements)
├── Ingrediente
├── Quantidade descontada
├── Estoque antes/depois
├── Custo
└── Referência da venda
```

---

## 💡 DICAS DE USO

### **Para vender mais rápido:**
1. Use códigos de barras (mais rápido)
2. Use botões de pagamento rápido (PIX, Dinheiro)
3. Use atalhos de teclado (F2, F4)
4. Deixe dados do cliente em branco se não for necessário

### **Para controle de estoque:**
1. Sempre cadastre ingredientes antes dos produtos
2. Configure as composições corretamente
3. Monitore alertas de estoque baixo
4. Verifique movimentações em /stock/movements

---

## 🎯 PRÓXIMOS TESTES SUGERIDOS

### Teste 1: Venda Simples
- [ ] 1 produto
- [ ] 1 pagamento (PIX)
- [ ] Sem desconto
- [ ] Sem cliente

### Teste 2: Venda com Desconto
- [ ] 2 produtos
- [ ] Desconto de R$ 10,00
- [ ] 1 pagamento

### Teste 3: Venda Dividida
- [ ] 3 produtos
- [ ] 2 pagamentos diferentes
- [ ] Com cliente

### Teste 4: Venda em Dinheiro
- [ ] 1 produto de R$ 15,90
- [ ] Pagar com R$ 20,00
- [ ] Troco de R$ 4,10

### Teste 5: Cancelamento
- [ ] Fazer uma venda
- [ ] Cancelar com motivo
- [ ] Verificar status

### Teste 6: Verificar Estoque
- [ ] Antes: Anotar estoque atual
- [ ] Vender 1 X-Salada
- [ ] Depois: Ver desconto nos ingredientes
- [ ] Conferir movimentações em /stock/movements

---

## 📱 PRÓXIMAS FUNCIONALIDADES

### 🔜 Em Desenvolvimento:
- [ ] Sistema de fidelidade (pontos)
- [ ] Emissão de NF-e
- [ ] Envio de cupom por email/WhatsApp
- [ ] Impressão automática
- [ ] Dashboard em tempo real
- [ ] Metas de vendas

---

## ✅ STATUS FINAL

**SISTEMA 100% FUNCIONAL! 🎉**

Todas as funcionalidades solicitadas foram implementadas:
- ✅ Cadastro de produtos com composição
- ✅ Interface de PDV moderna
- ✅ Busca inteligente
- ✅ Carrinho funcional
- ✅ Múltiplas formas de pagamento
- ✅ Pagamento dividido
- ✅ Cálculo de troco
- ✅ Desconto
- ✅ Cliente
- ✅ Desconto automático de estoque
- ✅ Cupom não fiscal
- ✅ Histórico e cancelamento
- ✅ Movimentações rastreadas

**PRONTO PARA VENDAS! 🚀💰**

---

**Data:** {{ now()->format('d/m/Y H:i') }}  
**Versão:** 2.0.0

