<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Estoque</title>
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
        .alert {
            color: #dc3545;
        }
        .warning {
            color: #ffc107;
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
        .status-out {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-low {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-normal {
            background-color: #d4edda;
            color: #155724;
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
        <h1>Relatório de Estoque</h1>
        <div class="period">Gerado em {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-value">{{ $stats['total_items'] }}</div>
            <div class="stat-label">Total de Itens</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">R$ {{ number_format($stats['total_value'], 2, ',', '.') }}</div>
            <div class="stat-label">Valor Total</div>
        </div>
        <div class="stat-item">
            <div class="stat-value warning">{{ $stats['low_stock'] }}</div>
            <div class="stat-label">Estoque Baixo</div>
        </div>
        <div class="stat-item">
            <div class="stat-value alert">{{ $stats['out_of_stock'] }}</div>
            <div class="stat-label">Sem Estoque</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ingrediente</th>
                <th>Fornecedor</th>
                <th class="text-center">Estoque Atual</th>
                <th class="text-center">Estoque Mínimo</th>
                <th class="text-right">Valor Unitário</th>
                <th class="text-right">Valor Total</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ingredients as $ingredient)
                @php
                    $status = 'Normal';
                    $statusClass = 'status-normal';
                    
                    if ($ingredient->current_stock <= 0) {
                        $status = 'Sem Estoque';
                        $statusClass = 'status-out';
                    } elseif ($ingredient->current_stock <= $ingredient->minimum_stock) {
                        $status = 'Estoque Baixo';
                        $statusClass = 'status-low';
                    }
                    
                    $totalValue = $ingredient->current_stock * $ingredient->cost_per_unit;
                @endphp
                <tr>
                    <td>{{ $ingredient->id }}</td>
                    <td>{{ $ingredient->name }}</td>
                    <td>{{ $ingredient->supplier->name ?? 'N/A' }}</td>
                    <td class="text-center">{{ $ingredient->current_stock }}</td>
                    <td class="text-center">{{ $ingredient->minimum_stock }}</td>
                    <td class="text-right">R$ {{ number_format($ingredient->cost_per_unit, 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($totalValue, 2, ',', '.') }}</td>
                    <td class="text-center {{ $statusClass }}">{{ $status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Nenhum ingrediente encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Relatório gerado em {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>