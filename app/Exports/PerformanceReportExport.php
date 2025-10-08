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

class PerformanceReportExport implements WithMultipleSheets
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new PerformanceSummarySheet($this->data),
            new SalesPerformanceSheet($this->data['sales_performance'] ?? []),
            new UserPerformanceSheet($this->data['user_performance'] ?? []),
            new ProductPerformanceSheet($this->data['product_performance'] ?? [])
        ];
    }
}

class PerformanceSummarySheet implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return [
            ['Crescimento da Receita', number_format($this->data['revenue_growth'] ?? 0, 2, ',', '.') . '%'],
            ['Taxa de Conversão', number_format($this->data['conversion_rate'] ?? 0, 2, ',', '.') . '%'],
            ['Itens por Venda', number_format($this->data['items_per_sale'] ?? 0, 2, ',', '.')],
            ['Ticket Médio', 'R$ ' . number_format($this->data['average_ticket'] ?? 0, 2, ',', '.')],
            ['Total de Vendas', $this->data['total_sales'] ?? 0],
            ['Receita Total', 'R$ ' . number_format($this->data['total_revenue'] ?? 0, 2, ',', '.')],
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
        return 'Resumo de Desempenho';
    }
}

class SalesPerformanceSheet implements FromArray, WithHeadings, WithStyles, WithTitle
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
                $item['sales_count'] ?? 0,
                'R$ ' . number_format($item['total_revenue'] ?? 0, 2, ',', '.'),
                'R$ ' . number_format($item['average_ticket'] ?? 0, 2, ',', '.')
            ];
        }
        return $result;
    }

    public function headings(): array
    {
        return ['Data', 'Vendas', 'Receita', 'Ticket Médio'];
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
        return 'Desempenho de Vendas';
    }
}

class UserPerformanceSheet implements FromArray, WithHeadings, WithStyles, WithTitle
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
                $item['name'] ?? '',
                $item['sales_count'] ?? 0,
                'R$ ' . number_format($item['total_revenue'] ?? 0, 2, ',', '.'),
                'R$ ' . number_format($item['average_ticket'] ?? 0, 2, ',', '.')
            ];
        }
        return $result;
    }

    public function headings(): array
    {
        return ['Vendedor', 'Vendas', 'Receita', 'Ticket Médio'];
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
        return 'Desempenho por Vendedor';
    }
}

class ProductPerformanceSheet implements FromArray, WithHeadings, WithStyles, WithTitle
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
                $item['name'] ?? '',
                $item['quantity_sold'] ?? 0,
                'R$ ' . number_format($item['total_revenue'] ?? 0, 2, ',', '.'),
                'R$ ' . number_format($item['average_price'] ?? 0, 2, ',', '.')
            ];
        }
        return $result;
    }

    public function headings(): array
    {
        return ['Produto', 'Quantidade Vendida', 'Receita', 'Preço Médio'];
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
        return 'Desempenho por Produto';
    }
}