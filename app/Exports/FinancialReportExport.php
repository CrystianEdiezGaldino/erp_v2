<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FinancialReportExport implements WithMultipleSheets
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new FinancialSummarySheet($this->data),
            new DailyRevenueSheet($this->data['daily_revenue'] ?? []),
            new PaymentAnalysisSheet($this->data['payment_analysis'] ?? [])
        ];
    }
}

class FinancialSummarySheet implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return [
            ['Receita Total', 'R$ ' . number_format($this->data['total_revenue'] ?? 0, 2, ',', '.')],
            ['Custo dos Produtos Vendidos', 'R$ ' . number_format($this->data['cogs'] ?? 0, 2, ',', '.')],
            ['Lucro Bruto', 'R$ ' . number_format($this->data['gross_profit'] ?? 0, 2, ',', '.')],
            ['Margem Bruta', number_format($this->data['gross_margin'] ?? 0, 2, ',', '.') . '%'],
            ['Total de Vendas', $this->data['total_sales'] ?? 0],
            ['Ticket Médio', 'R$ ' . number_format($this->data['average_ticket'] ?? 0, 2, ',', '.')],
        ];
    }

    public function headings(): array
    {
        return ['Métrica', 'Valor'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:B1' => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4472C4']
                ],
                'font' => [
                    'color' => ['argb' => 'FFFFFFFF'],
                    'bold' => true
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Resumo Financeiro';
    }
}

class DailyRevenueSheet implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $result = [];
        foreach ($this->data as $item) {
            $result[] = [
                $item['date'] ?? '',
                'R$ ' . number_format($item['revenue'] ?? 0, 2, ',', '.'),
                $item['sales_count'] ?? 0
            ];
        }
        return $result;
    }

    public function headings(): array
    {
        return ['Data', 'Receita', 'Número de Vendas'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:C1' => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4472C4']
                ],
                'font' => [
                    'color' => ['argb' => 'FFFFFFFF'],
                    'bold' => true
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Receita Diária';
    }
}

class PaymentAnalysisSheet implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $result = [];
        foreach ($this->data as $item) {
            $result[] = [
                $item['method'] ?? '',
                'R$ ' . number_format($item['total'] ?? 0, 2, ',', '.'),
                $item['count'] ?? 0,
                number_format($item['percentage'] ?? 0, 2, ',', '.') . '%'
            ];
        }
        return $result;
    }

    public function headings(): array
    {
        return ['Método de Pagamento', 'Total', 'Quantidade', 'Percentual'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:D1' => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4472C4']
                ],
                'font' => [
                    'color' => ['argb' => 'FFFFFFFF'],
                    'bold' => true
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Análise de Pagamentos';
    }
}