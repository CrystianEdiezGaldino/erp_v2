<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Desempenho</title>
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
            page-break-inside: avoid;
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
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        .top-performer {
            background-color: #d4edda;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Desempenho</h1>
        <div class="period">{{ $stats['period'] }}</div>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value">{{ $stats['total_sales'] }}</div>
            <div class="stat-label">Total de Vendas</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">R$ {{ number_format($stats['total_revenue'], 2, ',', '.') }}</div>
            <div class="stat-label">Receita Total</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">R$ {{ number_format($stats['average_ticket'], 2, ',', '.') }}</div>
            <div class="stat-label">Ticket Médio</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Desempenho por Vendedor</div>
        <table>
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Vendedor</th>
                    <th class="text-center">Vendas</th>
                    <th class="text-right">Receita</th>
                    <th class="text-right">Ticket Médio</th>
                    <th class="text-right">% do Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['user_performance'] as $index => $user)
                    <tr class="{{ $index === 0 ? 'top-performer' : '' }}">
                        <td class="text-center">{{ $index + 1 }}º</td>
                        <td>{{ $user['name'] }}</td>
                        <td class="text-center">{{ $user['sales_count'] }}</td>
                        <td class="text-right">R$ {{ number_format($user['total_revenue'], 2, ',', '.') }}</td>
                        <td class="text-right">R$ {{ number_format($user['average_ticket'], 2, ',', '.') }}</td>
                        <td class="text-right">
                            {{ $stats['total_revenue'] > 0 ? number_format(($user['total_revenue'] / $stats['total_revenue']) * 100, 2, ',', '.') : '0,00' }}%
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Nenhum dado de vendedor encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Desempenho por Produto</div>
        <table>
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Produto</th>
                    <th class="text-center">Qtd. Vendida</th>
                    <th class="text-right">Receita</th>
                    <th class="text-right">Margem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['product_performance']->take(10) as $index => $product)
                    <tr class="{{ $index === 0 ? 'top-performer' : '' }}">
                        <td class="text-center">{{ $index + 1 }}º</td>
                        <td>{{ $product['name'] }}</td>
                        <td class="text-center">{{ $product['quantity_sold'] }}</td>
                        <td class="text-right">R$ {{ number_format($product['revenue'], 2, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($product['profit_margin'], 2, ',', '.') }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Nenhum dado de produto encontrado.</td>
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