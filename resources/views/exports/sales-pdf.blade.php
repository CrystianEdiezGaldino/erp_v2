<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Vendas</title>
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
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Vendas</h1>
        <div class="period">{{ $stats['period'] }}</div>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value">{{ $stats['total_sales'] }}</div>
            <div class="stat-label">Total de Vendas</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">R$ {{ number_format($stats['total_amount'], 2, ',', '.') }}</div>
            <div class="stat-label">Valor Total</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">R$ {{ number_format($stats['average_ticket'], 2, ',', '.') }}</div>
            <div class="stat-label">Ticket Médio</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $stats['total_items'] }}</div>
            <div class="stat-label">Total de Itens</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Data</th>
                <th>Vendedor</th>
                <th>Método</th>
                <th class="text-center">Itens</th>
                <th class="text-right">Total</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->user->name ?? 'N/A' }}</td>
                    <td>{{ $sale->payment_method ?? 'N/A' }}</td>
                    <td class="text-center">{{ $sale->items_count ?? 0 }}</td>
                    <td class="text-right">R$ {{ number_format($sale->total, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $sale->status ?? 'Concluída' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Nenhuma venda encontrada no período.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Relatório gerado em {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>