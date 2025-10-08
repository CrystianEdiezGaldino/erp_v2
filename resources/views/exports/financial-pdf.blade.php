<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório Financeiro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .period {
            color: #666;
            margin-top: 5px;
        }
        .stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .stat-item {
            text-align: center;
            flex: 1;
        }
        .stat-value {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            color: #666;
            margin-top: 5px;
            font-size: 11px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .positive {
            color: #28a745;
        }
        .negative {
            color: #dc3545;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório Financeiro</h1>
        <div class="period">{{ $stats['period'] }}</div>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value">R$ {{ number_format($stats['total_revenue'], 2, ',', '.') }}</div>
            <div class="stat-label">Receita Total</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">R$ {{ number_format($stats['cost_of_goods_sold'], 2, ',', '.') }}</div>
            <div class="stat-label">Custo dos Produtos</div>
        </div>
        <div class="stat-item">
            <div class="stat-value {{ $stats['gross_profit'] >= 0 ? 'positive' : 'negative' }}">
                R$ {{ number_format($stats['gross_profit'], 2, ',', '.') }}
            </div>
            <div class="stat-label">Lucro Bruto</div>
        </div>
        <div class="stat-item">
            <div class="stat-value {{ $stats['gross_margin'] >= 0 ? 'positive' : 'negative' }}">
                {{ number_format($stats['gross_margin'], 2, ',', '.') }}%
            </div>
            <div class="stat-label">Margem Bruta</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Resumo das Vendas</div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Vendedor</th>
                    <th>Método de Pagamento</th>
                    <th class="text-right">Valor</th>
                    <th class="text-right">Custo</th>
                    <th class="text-right">Lucro</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    @php
                        $saleCost = 0;
                        foreach($sale->items as $item) {
                            if($item->product && $item->product->cost_price) {
                                $saleCost += $item->product->cost_price * $item->quantity;
                            }
                        }
                        $saleProfit = $sale->total - $saleCost;
                    @endphp
                    <tr>
                        <td>{{ $sale->id }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->user->name ?? 'N/A' }}</td>
                        <td>{{ $sale->payment_method ?? 'N/A' }}</td>
                        <td class="text-right">R$ {{ number_format($sale->total, 2, ',', '.') }}</td>
                        <td class="text-right">R$ {{ number_format($saleCost, 2, ',', '.') }}</td>
                        <td class="text-right {{ $saleProfit >= 0 ? 'positive' : 'negative' }}">
                            R$ {{ number_format($saleProfit, 2, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Nenhuma venda encontrada no período.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Relatório gerado em {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>