<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cupom de Venda #{{ $sale->sale_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            padding: 20px;
            max-width: 300px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 10px;
            margin: 2px 0;
        }
        
        .section {
            margin-bottom: 15px;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        
        table th {
            text-align: left;
            font-size: 10px;
            padding: 5px 0;
            border-bottom: 1px solid #000;
        }
        
        table td {
            padding: 5px 0;
            font-size: 11px;
        }
        
        .item-name {
            font-weight: bold;
        }
        
        .text-right {
            text-align: right;
        }
        
        .totals {
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .total-line {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 13px;
        }
        
        .total-line.grand-total {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #000;
        }
        
        .payments {
            background: #f5f5f5;
            padding: 10px;
            margin: 10px 0;
            border: 1px dashed #000;
        }
        
        .payment-item {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        
        .footer {
            text-align: center;
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 15px;
            font-size: 10px;
        }
        
        .barcode {
            text-align: center;
            margin: 15px 0;
            font-family: 'Libre Barcode 39', monospace;
            font-size: 36px;
            letter-spacing: 2px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    <div class="header">
        <h1>ERP v2</h1>
        <p>CUPOM NÃO FISCAL</p>
        <p>---------------------------------</p>
        <p>Sistema de Gestão Empresarial</p>
        <p>Tel: (41) 3000-0000</p>
    </div>
    
    <!-- Informações da Venda -->
    <div class="section">
        <div class="info-row">
            <span>Nº VENDA:</span>
            <strong>#{{ $sale->sale_number }}</strong>
        </div>
        <div class="info-row">
            <span>DATA/HORA:</span>
            <span>{{ $sale->sale_date->format('d/m/Y H:i:s') }}</span>
        </div>
        <div class="info-row">
            <span>OPERADOR:</span>
            <span>{{ $sale->user->name }}</span>
        </div>
        @if($sale->customer_name)
        <div class="info-row">
            <span>CLIENTE:</span>
            <span>{{ $sale->customer_name }}</span>
        </div>
        @endif
        @if($sale->customer_document)
        <div class="info-row">
            <span>CPF/CNPJ:</span>
            <span>{{ $sale->customer_document }}</span>
        </div>
        @endif
    </div>
    
    <!-- Itens da Venda -->
    <div class="section">
        <div class="section-title">ITENS DA VENDA</div>
        <table>
            <thead>
                <tr>
                    <th>PRODUTO</th>
                    <th class="text-right">QTD</th>
                    <th class="text-right">UNIT.</th>
                    <th class="text-right">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->saleItems as $item)
                <tr>
                    <td colspan="4" class="item-name">{{ $item->product_name }}</td>
                </tr>
                <tr>
                    <td><small>{{ $item->product_code ?? 'N/A' }}</small></td>
                    <td class="text-right">{{ number_format($item->quantity, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Totais -->
    <div class="totals">
        <div class="total-line">
            <span>SUBTOTAL:</span>
            <span>R$ {{ number_format($sale->subtotal, 2, ',', '.') }}</span>
        </div>
        
        @if($sale->discount_amount > 0)
        <div class="total-line">
            <span>DESCONTO:</span>
            <span>R$ {{ number_format($sale->discount_amount, 2, ',', '.') }}</span>
        </div>
        @endif
        
        <div class="total-line grand-total">
            <span>TOTAL:</span>
            <span>R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</span>
        </div>
    </div>
    
    <!-- Formas de Pagamento -->
    <div class="payments">
        <div class="section-title">FORMAS DE PAGAMENTO</div>
        @foreach($sale->payments as $payment)
        <div class="payment-item">
            <span>{{ $payment->paymentMethod->display_name }}:</span>
            <span>R$ {{ number_format($payment->amount, 2, ',', '.') }}</span>
        </div>
        @if($payment->change_amount > 0)
        <div class="payment-item">
            <span style="margin-left: 10px;">└─ Troco:</span>
            <span>R$ {{ number_format($payment->change_amount, 2, ',', '.') }}</span>
        </div>
        @endif
        @endforeach
        
        <div class="payment-item" style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed #000;">
            <strong>TOTAL PAGO:</strong>
            <strong>R$ {{ number_format($sale->payments->sum('amount'), 2, ',', '.') }}</strong>
        </div>
        @if($sale->payments->sum('change_amount') > 0)
        <div class="payment-item">
            <strong>TROCO TOTAL:</strong>
            <strong>R$ {{ number_format($sale->payments->sum('change_amount'), 2, ',', '.') }}</strong>
        </div>
        @endif
    </div>
    
    <!-- Código de Barras (simulado) -->
    <div class="barcode">
        *{{ $sale->sale_number }}*
    </div>
    
    <!-- Rodapé -->
    <div class="footer">
        <p>---------------------------------</p>
        <p>OBRIGADO PELA PREFERÊNCIA!</p>
        <p>VOLTE SEMPRE!</p>
        <p>---------------------------------</p>
        <p>{{ now()->format('d/m/Y H:i:s') }}</p>
        <p>www.erpsistema.com.br</p>
    </div>
    
    <!-- Botão de Impressão (não aparece na impressão) -->
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 14px; cursor: pointer;">
            🖨️ Imprimir Cupom
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 14px; cursor: pointer; margin-left: 10px;">
            ❌ Fechar
        </button>
    </div>
    
    <script>
        // Auto-imprimir ao abrir (opcional)
        // window.onload = () => window.print();
    </script>
</body>
</html>

