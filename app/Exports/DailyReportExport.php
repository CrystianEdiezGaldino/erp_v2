<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class DailyReportExport implements FromArray, WithTitle
{
    public function __construct(
        protected array $data,
        protected string $periodLabel
    ) {}

    public function array(): array
    {
        $summary = $this->data['summary'] ?? [];
        $rows = [
            ['Relatório diário de vendas'],
            ['Período', $this->periodLabel],
            [],
            ['Total de vendas (qtd)', $summary['total_sales'] ?? 0],
            ['Valor total (R$)', number_format((float) ($summary['total_amount'] ?? 0), 2, ',', '.')],
            [],
            ['Forma de pagamento', 'Qtd', 'Valor (R$)'],
        ];

        foreach ($summary['payment_methods'] ?? [] as $pm) {
            $rows[] = [
                $pm['name'] ?? '',
                $pm['count'] ?? 0,
                number_format((float) ($pm['amount'] ?? 0), 2, ',', '.'),
            ];
        }

        $movements = $this->data['movements'] ?? [];
        $rows[] = [];
        $rows[] = ['Movimentações de caixa', 'Qtd', 'Valor (R$)'];
        $rows[] = [
            'Suprimentos',
            $movements['supplies']['count'] ?? 0,
            number_format((float) ($movements['supplies']['amount'] ?? 0), 2, ',', '.'),
        ];
        $rows[] = [
            'Sangrias',
            $movements['withdrawals']['count'] ?? 0,
            number_format((float) ($movements['withdrawals']['amount'] ?? 0), 2, ',', '.'),
        ];

        $rows[] = [];
        $rows[] = ['Nº venda', 'Data/Hora', 'Itens', 'Subtotal', 'Desconto', 'Total', 'Pagamentos'];

        foreach ($this->data['sales'] ?? [] as $sale) {
            $pay = collect($sale['payments'] ?? [])->map(fn ($p) => ($p['method_name'] ?? '').': '.number_format((float) ($p['amount'] ?? 0), 2, ',', '.'))->implode('; ');
            $rows[] = [
                $sale['sale_number'] ?? '',
                $sale['created_at'] ?? '',
                $sale['items_count'] ?? 0,
                number_format((float) ($sale['subtotal_amount'] ?? 0), 2, ',', '.'),
                number_format((float) ($sale['discount_amount'] ?? 0), 2, ',', '.'),
                number_format((float) ($sale['total_amount'] ?? 0), 2, ',', '.'),
                $pay,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Relatório diário';
    }
}
