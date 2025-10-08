<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $sales;
    protected $stats;

    public function __construct($sales, $stats)
    {
        $this->sales = $sales;
        $this->stats = $stats;
    }

    public function collection()
    {
        return $this->sales;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Data',
            'Vendedor',
            'Método de Pagamento',
            'Itens',
            'Total',
            'Status'
        ];
    }

    public function map($sale): array
    {
        return [
            $sale->id,
            $sale->created_at->format('d/m/Y H:i'),
            $sale->user->name ?? 'N/A',
            $sale->payment_method ?? 'N/A',
            $sale->items_count ?? 0,
            'R$ ' . number_format($sale->total, 2, ',', '.'),
            $sale->status ?? 'Concluída'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
            
            // Style the header row
            'A1:G1' => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4472C4']
                ],
                'font' => [
                    'color' => ['argb' => 'FFFFFFFF'],
                    'bold' => true
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Relatório de Vendas';
    }
}