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
            font-size: 11px;
            line-height: 1.3;
            padding: 8px 12px;
            width: 90%;
            max-width: 80mm;
            margin: 0 auto;
         
        }
        
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }
        
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .header p {
            font-size: 9px;
            margin: 2px 0;
        }
        
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 2px;
        }
        
        .info-row span:first-child {
            display: table-cell;
            width: 45%;
            padding-right: 5px;
        }
        
        .info-row span:last-child {
            display: table-cell;
            width: 55%;
            text-align: right;
            font-weight: bold;
            padding-left: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
            table-layout: fixed;
        }
        
        table th {
            text-align: left;
            font-size: 9px;
            padding: 4px 2px;
            border-bottom: 1px solid #000;
        }
        
        table th:nth-child(1) { width: 40%; }
        table th:nth-child(2) { width: 15%; }
        table th:nth-child(3) { width: 20%; }
        table th:nth-child(4) { width: 25%; }
        
        table td {
            padding: 3px 2px;
            font-size: 10px;
            word-wrap: break-word;
        }
        
        table td:nth-child(2),
        table td:nth-child(3),
        table td:nth-child(4) {
            text-align: right;
        }
        
        .item-name {
            font-weight: bold;
        }
        
        .text-right {
            text-align: right;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        
        .total-line {
            display: table;
            width: 100%;
            margin: 3px 0;
            font-size: 11px;
        }
        
        .total-line span:first-child {
            display: table-cell;
            width: 55%;
            padding-right: 5px;
        }
        
        .total-line span:last-child {
            display: table-cell;
            width: 45%;
            text-align: right;
            padding-left: 5px;
        }
        
        .grand-total {
            font-size: 14px;
            font-weight: bold;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 2px solid #000;
        }
        
        .payments {
            background: #f5f5f5;
            padding: 8px 6px;
            margin: 8px 0;
            border: 1px dashed #000;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        
        .footer {
            text-align: center;
            border-top: 2px dashed #000;
            padding-top: 8px;
            margin-top: 12px;
            font-size: 9px;
        }
        
        .barcode {
            text-align: center;
            margin: 10px 0;
            font-family: 'Libre Barcode 39', monospace;
            font-size: 32px;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    <div class="header">
        <h1>⚡ ERP v2</h1>
        <p>================================</p>
        <p>CUPOM NÃO FISCAL</p>
        <p>Sistema de Gestão Empresarial</p>
        <p>Tel: (41) 3000-0000</p>
    </div>
    
    <!-- Informações da Venda -->
    <div style="margin: 8px 0;">
        <div class="info-row">
            <span>Nº VENDA:</span>
            <span>#{{ $sale->sale_number }}</span>
        </div>
        <div class="info-row">
            <span>DATA/HORA:</span>
            <span>{{ $sale->sale_date->format('d/m/Y H:i') }}</span>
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
    
    <div class="divider"></div>
    
    <!-- Itens da Venda -->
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
                <td style="font-size: 8px; color: #666;">{{ $item->product_code ?? 'N/A' }}</td>
                <td class="text-right">{{ number_format($item->quantity, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->unit_price, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->subtotal, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider"></div>
    
    <!-- Totais -->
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
    
    <div class="divider"></div>
    
    <!-- Formas de Pagamento -->
    <div class="payments">
        <div class="section-title">FORMAS DE PAGAMENTO</div>
        @foreach($sale->payments as $payment)
        <div class="total-line" style="font-size: 10px;">
            <span>{{ $payment->paymentMethod->display_name }}:</span>
            <span>R$ {{ number_format($payment->amount, 2, ',', '.') }}</span>
        </div>
        @if($payment->change_amount > 0)
        <div class="total-line" style="font-size: 9px; margin-left: 10px;">
            <span>└─ Troco:</span>
            <span>R$ {{ number_format($payment->change_amount, 2, ',', '.') }}</span>
        </div>
        @endif
        @endforeach
        
        <div class="divider"></div>
        
        <div class="total-line" style="font-weight: bold;">
            <span>TOTAL PAGO:</span>
            <span>R$ {{ number_format($sale->payments->sum('amount'), 2, ',', '.') }}</span>
        </div>
        @if($sale->payments->sum('change_amount') > 0)
        <div class="total-line" style="font-weight: bold;">
            <span>TROCO TOTAL:</span>
            <span>R$ {{ number_format($sale->payments->sum('change_amount'), 2, ',', '.') }}</span>
        </div>
        @endif
    </div>
    
    <!-- Código de Barras -->
    <div class="barcode">
        *{{ $sale->sale_number }}*
    </div>
    
    <!-- Rodapé -->
    <div class="footer">
        <p>================================</p>
        <p><strong>OBRIGADO PELA PREFERÊNCIA!</strong></p>
        <p><strong>VOLTE SEMPRE!</strong></p>
        <p>================================</p>
        <p style="margin-top: 6px;">{{ now()->format('d/m/Y H:i:s') }}</p>
        <p>www.erpsistema.com.br</p>
    </div>
</body>
</html>

