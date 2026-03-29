<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório Diário</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; margin: 0; padding: 16px; }
        h1 { font-size: 18px; margin: 0 0 8px 0; }
        .period { color: #444; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f0f0f0; }
        .text-end { text-align: right; }
        .section { font-weight: bold; margin: 12px 0 6px 0; }
    </style>
</head>
<body>
    <h1>Relatório diário de vendas</h1>
    <p class="period">Período: {{ $periodLabel }}</p>

    @php
        $s = $data['summary'] ?? [];
    @endphp
    <p><strong>Vendas:</strong> {{ $s['total_sales'] ?? 0 }} &nbsp;|&nbsp;
       <strong>Valor total:</strong> R$ {{ number_format((float) ($s['total_amount'] ?? 0), 2, ',', '.') }}</p>

    <div class="section">Formas de pagamento</div>
    <table>
        <thead>
            <tr><th>Forma</th><th class="text-end">Qtd</th><th class="text-end">Valor</th></tr>
        </thead>
        <tbody>
            @foreach($s['payment_methods'] ?? [] as $pm)
            <tr>
                <td>{{ $pm['name'] }}</td>
                <td class="text-end">{{ $pm['count'] }}</td>
                <td class="text-end">R$ {{ number_format((float) $pm['amount'], 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @php $m = $data['movements'] ?? []; @endphp
    <div class="section">Movimentações de caixa</div>
    <table>
        <tr><th>Tipo</th><th class="text-end">Qtd</th><th class="text-end">Valor</th></tr>
        <tr>
            <td>Suprimentos</td>
            <td class="text-end">{{ $m['supplies']['count'] ?? 0 }}</td>
            <td class="text-end">R$ {{ number_format((float) ($m['supplies']['amount'] ?? 0), 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Sangrias</td>
            <td class="text-end">{{ $m['withdrawals']['count'] ?? 0 }}</td>
            <td class="text-end">R$ {{ number_format((float) ($m['withdrawals']['amount'] ?? 0), 2, ',', '.') }}</td>
        </tr>
    </table>

    <div class="section">Vendas</div>
    <table>
        <thead>
            <tr>
                <th>Nº</th>
                <th>Data/Hora</th>
                <th class="text-end">Itens</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['sales'] ?? [] as $sale)
            <tr>
                <td>{{ $sale['sale_number'] }}</td>
                <td>{{ $sale['created_at'] }}</td>
                <td class="text-end">{{ $sale['items_count'] }}</td>
                <td class="text-end">R$ {{ number_format((float) $sale['total_amount'], 2, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4">Nenhuma venda no período.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
