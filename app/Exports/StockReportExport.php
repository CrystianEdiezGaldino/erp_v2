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

class StockReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $ingredients;
    protected $stats;

    public function __construct($ingredients, $stats)
    {
        $this->ingredients = $ingredients;
        $this->stats = $stats;
    }

    public function collection()
    {
        return $this->ingredients;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Ingrediente',
            'Fornecedor',
            'Estoque Atual',
            'Estoque Mínimo',
            'Unidade',
            'Valor Unitário',
            'Valor Total',
            'Status',
            'Última Movimentação'
        ];
    }

    public function map($ingredient): array
    {
        $status = 'Normal';
        if ($ingredient->current_stock <= 0) {
            $status = 'Sem Estoque';
        } elseif ($ingredient->current_stock <= $ingredient->minimum_stock) {
            $status = 'Estoque Baixo';
        }

        return [
            $ingredient->id,
            $ingredient->name,
            $ingredient->supplier->name ?? 'N/A',
            $ingredient->current_stock,
            $ingredient->minimum_stock,
            $ingredient->unit ?? 'UN',
            'R$ '.number_format((float) ($ingredient->cost_per_unit ?? 0), 2, ',', '.'),
            'R$ '.number_format((float) $ingredient->current_stock * (float) ($ingredient->cost_per_unit ?? 0), 2, ',', '.'),
            $status,
            $ingredient->stock_movements_max_created_at
                ? \Carbon\Carbon::parse($ingredient->stock_movements_max_created_at)->format('d/m/Y H:i')
                : 'N/A',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
            
            // Style the header row
            'A1:J1' => [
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
        return 'Relatório de Estoque';
    }
}