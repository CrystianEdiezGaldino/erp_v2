<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Sale;
use App\Models\Ingredient;
use App\Models\Category;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesReportExport;
use App\Exports\FinancialReportExport;
use App\Exports\PerformanceReportExport;
use App\Exports\StockReportExport;

class ExportController extends Controller
{
    public function salesReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Buscar dados das vendas
        $query = Sale::with(['user', 'items.product'])
            ->whereBetween('created_at', [$startDate, $endDate]);
            
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        $sales = $query->orderBy('created_at', 'desc')->get();
        
        // Calcular estatísticas
        $stats = [
            'total_sales' => $sales->count(),
            'total_amount' => $sales->sum('total'),
            'average_ticket' => $sales->count() > 0 ? $sales->sum('total') / $sales->count() : 0,
            'total_items' => $sales->sum('items_count'),
            'period' => Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y')
        ];
        
        if ($format === 'excel') {
            return Excel::download(new SalesReportExport($sales, $stats), 'relatorio-vendas-' . date('Y-m-d') . '.xlsx');
        }
        
        // PDF
        $pdf = Pdf::loadView('exports.sales-pdf', compact('sales', 'stats'));
        return $pdf->download('relatorio-vendas-' . date('Y-m-d') . '.pdf');
    }
    
    public function financialReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Buscar dados financeiros
        $sales = Sale::whereBetween('created_at', [$startDate, $endDate])->get();
        
        $totalRevenue = $sales->sum('total');
        $costOfGoodsSold = $this->calculateCostOfGoodsSold($sales);
        $grossProfit = $totalRevenue - $costOfGoodsSold;
        $grossMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;
        
        $stats = [
            'total_revenue' => $totalRevenue,
            'cost_of_goods_sold' => $costOfGoodsSold,
            'gross_profit' => $grossProfit,
            'gross_margin' => $grossMargin,
            'period' => Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y')
        ];
        
        if ($format === 'excel') {
            return Excel::download(new FinancialReportExport($sales, $stats), 'relatorio-financeiro-' . date('Y-m-d') . '.xlsx');
        }
        
        // PDF
        $pdf = Pdf::loadView('exports.financial-pdf', compact('sales', 'stats'));
        return $pdf->download('relatorio-financeiro-' . date('Y-m-d') . '.pdf');
    }
    
    public function performanceReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Buscar dados de desempenho
        $sales = Sale::with(['user', 'items.product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
            
        // Desempenho por usuário
        $userPerformance = $sales->groupBy('user_id')->map(function ($userSales) {
            $user = $userSales->first()->user;
            return [
                'name' => $user->name,
                'sales_count' => $userSales->count(),
                'total_revenue' => $userSales->sum('total'),
                'average_ticket' => $userSales->count() > 0 ? $userSales->sum('total') / $userSales->count() : 0
            ];
        })->sortByDesc('total_revenue')->values();
        
        // Desempenho por produto
        $productPerformance = collect();
        foreach ($sales as $sale) {
            foreach ($sale->items as $item) {
                $existing = $productPerformance->firstWhere('id', $item->product_id);
                if ($existing) {
                    $existing['quantity_sold'] += $item->quantity;
                    $existing['revenue'] += $item->subtotal;
                } else {
                    $productPerformance->push([
                        'id' => $item->product_id,
                        'name' => $item->product->name,
                        'quantity_sold' => $item->quantity,
                        'revenue' => $item->subtotal,
                        'profit_margin' => $item->product->profit_margin ?? 0
                    ]);
                }
            }
        }
        $productPerformance = $productPerformance->sortByDesc('revenue')->values();
        
        $stats = [
            'total_sales' => $sales->count(),
            'total_revenue' => $sales->sum('total'),
            'average_ticket' => $sales->count() > 0 ? $sales->sum('total') / $sales->count() : 0,
            'user_performance' => $userPerformance,
            'product_performance' => $productPerformance,
            'period' => Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y')
        ];
        
        if ($format === 'excel') {
            return Excel::download(new PerformanceReportExport($stats), 'relatorio-desempenho-' . date('Y-m-d') . '.xlsx');
        }
        
        // PDF
        $pdf = Pdf::loadView('exports.performance-pdf', compact('stats'));
        return $pdf->download('relatorio-desempenho-' . date('Y-m-d') . '.pdf');
    }
    
    public function stockReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        
        $query = Ingredient::with('category');
        
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'low':
                    $query->whereRaw('stock_quantity <= minimum_stock AND stock_quantity > 0');
                    break;
                case 'out':
                    $query->where('stock_quantity', '<=', 0);
                    break;
                case 'normal':
                    $query->whereRaw('stock_quantity > minimum_stock');
                    break;
            }
        }
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $ingredients = $query->orderBy('name')->get();
        
        $stats = [
            'total_items' => $ingredients->count(),
            'total_value' => $ingredients->sum(function($ingredient) {
                return $ingredient->stock_quantity * $ingredient->cost_price;
            }),
            'low_stock' => $ingredients->where('stock_quantity', '<=', function($ingredient) {
                return $ingredient->minimum_stock;
            })->where('stock_quantity', '>', 0)->count(),
            'out_of_stock' => $ingredients->where('stock_quantity', '<=', 0)->count(),
        ];
        
        if ($format === 'excel') {
            return Excel::download(new StockReportExport($ingredients, $stats), 'relatorio-estoque-' . date('Y-m-d') . '.xlsx');
        }
        
        // PDF
        $pdf = Pdf::loadView('exports.stock-pdf', compact('ingredients', 'stats'));
        return $pdf->download('relatorio-estoque-' . date('Y-m-d') . '.pdf');
    }
    
    private function calculateCostOfGoodsSold($sales)
    {
        $totalCost = 0;
        
        foreach ($sales as $sale) {
            foreach ($sale->items as $item) {
                $product = $item->product;
                if ($product && $product->cost_price) {
                    $totalCost += $product->cost_price * $item->quantity;
                }
            }
        }
        
        return $totalCost;
    }
}