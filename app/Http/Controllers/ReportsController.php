<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Models\Sale;
use App\Models\Ingredient;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\CashOpening;
use App\Models\CashMovement;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Exports\DailyReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    /**
     * Relatório diário (HTML) e dados JSON para o painel interativo.
     */
    public function daily(Request $request): View|JsonResponse
    {
        if (! $request->filled('start_date') || ! $request->filled('end_date')) {
            return view('reports.daily');
        }

        if (! $request->ajax() && ! $request->expectsJson()) {
            return view('reports.daily');
        }

        $cashRegisterId = $request->get('cash_register_id');

        $data = $this->buildDailyReportData(
            $request->get('start_date'),
            $request->get('end_date'),
            $cashRegisterId !== null && $cashRegisterId !== '' ? (int) $cashRegisterId : null
        );

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Exportação PDF/Excel do relatório diário.
     */
    public function dailyExport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $cashRegisterId = $request->get('cash_register_id');
        $format = $request->get('format', 'pdf');

        $data = $this->buildDailyReportData(
            $startDate,
            $endDate,
            $cashRegisterId !== null && $cashRegisterId !== '' ? (int) $cashRegisterId : null
        );

        $periodLabel = Carbon::parse($startDate)->format('d/m/Y').' — '.Carbon::parse($endDate)->format('d/m/Y');

        if ($format === 'excel') {
            return Excel::download(
                new DailyReportExport($data, $periodLabel),
                'relatorio-diario-'.date('Y-m-d').'.xlsx'
            );
        }

        $pdf = Pdf::loadView('exports.daily-pdf', [
            'data' => $data,
            'periodLabel' => $periodLabel,
        ]);

        return $pdf->download('relatorio-diario-'.date('Y-m-d').'.pdf');
    }

    /**
     * Display sales reports.
     */
    public function sales(Request $request): View|JsonResponse
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $paymentMethod = $request->get('payment_method');
        $userId = $request->get('user_id');

        $salesQuery = Sale::with(['user', 'saleItems.product', 'payments.paymentMethod'])
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed');

        if ($paymentMethod) {
            $salesQuery->whereHas('payments', function ($query) use ($paymentMethod) {
                $query->where('payment_method_id', $paymentMethod);
            });
        }

        if ($userId) {
            $salesQuery->where('user_id', $userId);
        }

        $sales = $salesQuery->orderBy('sale_date', 'desc')->get();

        // Estatísticas avançadas
        $stats = [
            'total_sales' => $sales->count(),
            'total_amount' => $sales->sum('total_amount'),
            'average_sale' => $sales->count() > 0 ? $sales->sum('total_amount') / $sales->count() : 0,
            'total_items' => $sales->sum(function ($sale) {
                return $sale->saleItems->sum('quantity');
            }),
            'sales_by_hour' => $this->getSalesByHour($sales),
            'sales_by_payment_method' => $this->getSalesByPaymentMethod($sales),
            'top_products' => $this->getTopProducts($sales),
            'daily_comparison' => $this->getDailyComparison($startDate, $endDate)
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $sales,
                'stats' => $stats,
                'period' => ['start_date' => $startDate, 'end_date' => $endDate]
            ]);
        }

        $paymentMethods = PaymentMethod::where('active', true)->get();
        $users = \App\Models\User::where('active', true)->get();

        return view('reports.sales', compact('sales', 'stats', 'startDate', 'endDate', 'paymentMethods', 'users'));
    }

    /**
     * Display financial reports.
     */
    public function financial(Request $request): View|JsonResponse
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        // Receitas
        $totalRevenue = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('total_amount');

        // Custos dos produtos vendidos
        $costOfGoodsSold = $this->calculateCostOfGoodsSold($startDate, $endDate);

        // Movimentações de caixa
        $cashMovements = $this->getCashMovements($startDate, $endDate);

        // Análise por forma de pagamento
        $paymentAnalysis = $this->getPaymentAnalysis($startDate, $endDate);

        // Margem de lucro
        $grossProfit = $totalRevenue - $costOfGoodsSold;
        $grossMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;

        $stats = [
            'total_revenue' => $totalRevenue,
            'cost_of_goods_sold' => $costOfGoodsSold,
            'gross_profit' => $grossProfit,
            'gross_margin' => $grossMargin,
            'cash_movements' => $cashMovements,
            'payment_analysis' => $paymentAnalysis,
            'daily_revenue' => $this->getDailyRevenue($startDate, $endDate),
            'monthly_comparison' => $this->getMonthlyComparison($startDate, $endDate)
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'period' => ['start_date' => $startDate, 'end_date' => $endDate]
            ]);
        }

        return view('reports.financial', compact('stats', 'startDate', 'endDate'));
    }

    /**
     * Display performance reports.
     */
    public function performance(Request $request): View|JsonResponse
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $stats = [
            'sales_performance' => $this->getSalesPerformance($startDate, $endDate),
            'user_performance' => $this->getUserPerformance($startDate, $endDate),
            'product_performance' => $this->getProductPerformance($startDate, $endDate),
            'hourly_performance' => $this->getHourlyPerformance($startDate, $endDate),
            'conversion_metrics' => $this->getConversionMetrics($startDate, $endDate),
            'growth_metrics' => $this->getGrowthMetrics($startDate, $endDate)
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'period' => ['start_date' => $startDate, 'end_date' => $endDate]
            ]);
        }

        return view('reports.performance', compact('stats', 'startDate', 'endDate'));
    }

    /**
     * Display movements reports.
     */
    public function movements(Request $request): View|JsonResponse
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $movements = StockMovement::with(['ingredient', 'user'])
            ->whereBetween('movement_date', [$startDate, $endDate])
            ->orderBy('movement_date', 'desc')
            ->get();

        $stats = [
            'total_movements' => $movements->count(),
            'total_in' => $movements->where('type', 'in')->sum('quantity'),
            'total_out' => $movements->where('type', 'out')->sum('quantity'),
            'total_adjustment' => $movements->where('type', 'adjustment')->sum('quantity')
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $movements,
                'stats' => $stats,
                'period' => ['start_date' => $startDate, 'end_date' => $endDate]
            ]);
        }

        return view('reports.movements', compact('movements', 'stats', 'startDate', 'endDate'));
    }

    /**
     * Display stock reports.
     */
    public function stock(Request $request): View|JsonResponse
    {
        $query = Ingredient::with('supplier')
            ->withMax('stockMovements', 'created_at');

        if ($request->filled('supplier')) {
            $query->where('supplier_id', $request->supplier);
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'low':
                    $query->whereRaw('current_stock <= minimum_stock AND current_stock > 0');
                    break;
                case 'out':
                    $query->where('current_stock', '<=', 0);
                    break;
                case 'normal':
                    $query->whereRaw('current_stock > minimum_stock');
                    break;
            }
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $ingredients = $query->orderBy('name')->paginate(20);

        $stats = [
            'total_items' => Ingredient::count(),
            'total_value' => (float) Ingredient::sum(DB::raw('current_stock * cost_per_unit')),
            'low_stock' => Ingredient::whereRaw('current_stock <= minimum_stock AND current_stock > 0')->count(),
            'out_of_stock' => Ingredient::where('current_stock', '<=', 0)->count(),
        ];

        $supplierStats = DB::table('ingredients')
            ->leftJoin('suppliers', 'ingredients.supplier_id', '=', 'suppliers.id')
            ->selectRaw('ingredients.supplier_id')
            ->selectRaw('MAX(COALESCE(suppliers.name, ?)) as name', ['Sem fornecedor'])
            ->selectRaw('SUM(ingredients.current_stock * ingredients.cost_per_unit) as total_value')
            ->groupBy('ingredients.supplier_id')
            ->orderByDesc('total_value')
            ->get()
            ->map(function ($row) {
                $row->total_value = (float) $row->total_value;

                return $row;
            });

        $suppliers = Supplier::orderBy('name')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'ingredients' => $ingredients,
                'stats' => $stats,
                'supplierStats' => $supplierStats,
            ]);
        }

        return view('reports.stock', compact('ingredients', 'stats', 'suppliers', 'supplierStats'));
    }

    // Helper methods for advanced analytics

    private function getSalesByHour($sales)
    {
        return $sales->groupBy(function ($sale) {
            return $sale->sale_date->format('H');
        })->map(function ($hourSales) {
            return [
                'count' => $hourSales->count(),
                'total' => $hourSales->sum('total_amount')
            ];
        });
    }

    private function getSalesByPaymentMethod($sales)
    {
        $paymentData = [];
        foreach ($sales as $sale) {
            foreach ($sale->payments as $payment) {
                $method = $payment->paymentMethod->name;
                if (!isset($paymentData[$method])) {
                    $paymentData[$method] = ['count' => 0, 'total' => 0];
                }
                $paymentData[$method]['count']++;
                $paymentData[$method]['total'] += $payment->amount;
            }
        }
        return $paymentData;
    }

    private function getTopProducts($sales)
    {
        $productData = [];
        foreach ($sales as $sale) {
            foreach ($sale->saleItems as $item) {
                $productId = $item->product_id;
                if (!isset($productData[$productId])) {
                    $productData[$productId] = [
                        'name' => $item->product->name,
                        'quantity' => 0,
                        'revenue' => 0
                    ];
                }
                $productData[$productId]['quantity'] += $item->quantity;
                $productData[$productId]['revenue'] += $item->subtotal;
            }
        }
        
        return collect($productData)->sortByDesc('revenue')->take(10);
    }

    private function getDailyComparison($startDate, $endDate)
    {
        $currentPeriod = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('total_amount');

        $previousStart = Carbon::parse($startDate)->subDays(Carbon::parse($endDate)->diffInDays(Carbon::parse($startDate)) + 1);
        $previousEnd = Carbon::parse($startDate)->subDay();

        $previousPeriod = Sale::whereBetween('sale_date', [$previousStart, $previousEnd])
            ->where('status', 'completed')
            ->sum('total_amount');

        $growth = $previousPeriod > 0 ? (($currentPeriod - $previousPeriod) / $previousPeriod) * 100 : 0;

        return [
            'current' => $currentPeriod,
            'previous' => $previousPeriod,
            'growth' => $growth
        ];
    }

    private function calculateCostOfGoodsSold($startDate, $endDate)
    {
        // sale_items não tem product_id: usa snapshot product_code/product_name (igual ao PDV)
        return (float) DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->leftJoin('products', function ($join) {
                $join->whereRaw('(
                    (products.sku = sale_items.product_code
                        AND sale_items.product_code IS NOT NULL
                        AND sale_items.product_code != \'\')
                    OR
                    ((sale_items.product_code IS NULL OR sale_items.product_code = \'\')
                        AND products.name = sale_items.product_name)
                )');
            })
            ->whereBetween('sales.sale_date', [$startDate, $endDate])
            ->where('sales.status', 'completed')
            ->sum(DB::raw('sale_items.quantity * COALESCE(products.cost_price, 0)'));
    }

    private function getCashMovements($startDate, $endDate)
    {
        return CashOpening::with(['movements'])
            ->whereBetween('opening_date', [$startDate, $endDate])
            ->get()
            ->map(function ($cash) {
                return [
                    'date' => $cash->opening_date,
                    'opening_amount' => $cash->opening_amount,
                    'closing_amount' => $cash->closing_amount,
                    'total_sales' => $cash->movements->where('type', 'sale')->sum('amount'),
                    'total_withdrawals' => $cash->movements->where('type', 'withdrawal')->sum('amount')
                ];
            });
    }

    private function getPaymentAnalysis($startDate, $endDate)
    {
        return Payment::with('paymentMethod')
            ->whereHas('sale', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('sale_date', [$startDate, $endDate])
                      ->where('status', 'completed');
            })
            ->get()
            ->groupBy('paymentMethod.name')
            ->map(function ($payments, $method) {
                return [
                    'method' => $method,
                    'count' => $payments->count(),
                    'total' => $payments->sum('amount'),
                    'percentage' => 0 // Will be calculated in the view
                ];
            });
    }

    private function getDailyRevenue($startDate, $endDate)
    {
        return Sale::selectRaw('DATE(sale_date) as date, SUM(total_amount) as revenue')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    private function getMonthlyComparison($startDate, $endDate)
    {
        $currentMonth = Carbon::parse($startDate)->format('Y-m');
        $previousMonth = Carbon::parse($startDate)->subMonth()->format('Y-m');

        $current = Sale::whereRaw("DATE_FORMAT(sale_date, '%Y-%m') = ?", [$currentMonth])
            ->where('status', 'completed')
            ->sum('total_amount');

        $previous = Sale::whereRaw("DATE_FORMAT(sale_date, '%Y-%m') = ?", [$previousMonth])
            ->where('status', 'completed')
            ->sum('total_amount');

        return [
            'current' => $current,
            'previous' => $previous,
            'growth' => $previous > 0 ? (($current - $previous) / $previous) * 100 : 0
        ];
    }

    private function getSalesPerformance($startDate, $endDate)
    {
        $sales = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        return [
            'total_sales' => $sales->count(),
            'total_revenue' => $sales->sum('total_amount'),
            'average_ticket' => $sales->count() > 0 ? $sales->sum('total_amount') / $sales->count() : 0,
            'sales_per_day' => $sales->groupBy(function ($sale) {
                return $sale->sale_date->format('Y-m-d');
            })->map->count()
        ];
    }

    private function getUserPerformance($startDate, $endDate)
    {
        return \App\Models\User::with(['sales' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed');
        }])
        ->get()
        ->map(function ($user) {
            return [
                'name' => $user->name,
                'sales_count' => $user->sales->count(),
                'total_revenue' => $user->sales->sum('total_amount'),
                'average_ticket' => $user->sales->count() > 0 ? $user->sales->sum('total_amount') / $user->sales->count() : 0
            ];
        })
        ->sortByDesc('total_revenue');
    }

    private function getProductPerformance($startDate, $endDate)
    {
        return Product::with(['saleItems.sale' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate])
                  ->where('status', 'completed');
        }])
        ->get()
        ->map(function ($product) {
            $validSaleItems = $product->saleItems->filter(function ($item) {
                return $item->sale !== null;
            });

            return [
                'name' => $product->name,
                'quantity_sold' => $validSaleItems->sum('quantity'),
                'revenue' => $validSaleItems->sum('subtotal'),
                'profit_margin' => $product->sale_price > 0 ? (($product->sale_price - $product->cost_price) / $product->sale_price) * 100 : 0
            ];
        })
        ->sortByDesc('revenue');
    }

    private function getHourlyPerformance($startDate, $endDate)
    {
        return Sale::selectRaw('HOUR(sale_date) as hour, COUNT(*) as sales_count, SUM(total_amount) as revenue')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
    }

    private function getConversionMetrics($startDate, $endDate)
    {
        // Placeholder for conversion metrics - would need additional tracking
        return [
            'conversion_rate' => 85.5, // Example value
            'average_items_per_sale' => Sale::whereBetween('sale_date', [$startDate, $endDate])
                ->where('status', 'completed')
                ->with('saleItems')
                ->get()
                ->avg(function ($sale) {
                    return $sale->saleItems->sum('quantity');
                }) ?? 0
        ];
    }

    private function getGrowthMetrics($startDate, $endDate)
    {
        $currentPeriodDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
        $previousStart = Carbon::parse($startDate)->subDays($currentPeriodDays);
        $previousEnd = Carbon::parse($startDate)->subDay();

        $currentRevenue = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('total_amount');

        $previousRevenue = Sale::whereBetween('sale_date', [$previousStart, $previousEnd])
            ->where('status', 'completed')
            ->sum('total_amount');

        return [
            'revenue_growth' => $previousRevenue > 0 ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 : 0,
            'current_revenue' => $currentRevenue,
            'previous_revenue' => $previousRevenue
        ];
    }

    /**
     * Monta o payload do relatório diário (JSON e exportações).
     */
    private function buildDailyReportData(string $startDate, string $endDate, ?int $cashRegisterId): array
    {
        $from = Carbon::parse($startDate)->startOfDay();
        $to = Carbon::parse($endDate)->endOfDay();

        $salesQuery = Sale::with(['user', 'saleItems', 'payments.paymentMethod'])
            ->whereBetween('sale_date', [$from, $to])
            ->where('status', 'completed');

        if ($cashRegisterId) {
            $salesQuery->whereHas('cashOpening', function ($q) use ($cashRegisterId) {
                $q->where('cash_register_id', $cashRegisterId);
            });
        }

        $sales = $salesQuery->orderBy('sale_date', 'desc')->get();

        $paymentBuckets = [];
        foreach ($sales as $sale) {
            foreach ($sale->payments as $payment) {
                $method = $payment->paymentMethod;
                $label = $method ? ($method->display_name ?: $method->name) : '—';
                if (! isset($paymentBuckets[$label])) {
                    $paymentBuckets[$label] = ['name' => $label, 'count' => 0, 'amount' => 0.0];
                }
                $paymentBuckets[$label]['count']++;
                $paymentBuckets[$label]['amount'] += (float) $payment->amount;
            }
        }

        $payment_methods = array_values($paymentBuckets);
        $total_amount = (float) $sales->sum('total_amount');
        $total_sales = $sales->count();

        $hourlyAmounts = array_fill(0, 24, 0.0);
        foreach ($sales as $sale) {
            $h = (int) $sale->sale_date->format('G');
            $hourlyAmounts[$h] += (float) $sale->total_amount;
        }

        $hourly_sales = collect(range(0, 23))->map(function ($h) use ($hourlyAmounts) {
            return [
                'hour' => $h,
                'amount' => round($hourlyAmounts[$h], 2),
            ];
        })->all();

        $movementRows = CashMovement::query()
            ->whereHas('cashOpening', function ($q) use ($from, $to, $cashRegisterId) {
                $q->whereBetween('opened_at', [$from, $to]);
                if ($cashRegisterId) {
                    $q->where('cash_register_id', $cashRegisterId);
                }
            })
            ->selectRaw('type, COUNT(*) as cnt, COALESCE(SUM(amount), 0) as total')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $deposit = $movementRows->get('deposit');
        $withdrawal = $movementRows->get('withdrawal');

        $movements = [
            'supplies' => [
                'count' => (int) ($deposit->cnt ?? 0),
                'amount' => (float) ($deposit->total ?? 0),
            ],
            'withdrawals' => [
                'count' => (int) ($withdrawal->cnt ?? 0),
                'amount' => (float) ($withdrawal->total ?? 0),
            ],
        ];

        $salesPayload = $sales->map(function ($sale) {
            return [
                'sale_number' => $sale->sale_number,
                'created_at' => $sale->sale_date->toIso8601String(),
                'items_count' => (int) $sale->saleItems->sum('quantity'),
                'subtotal_amount' => (float) $sale->subtotal,
                'discount_amount' => (float) $sale->discount_amount,
                'total_amount' => (float) $sale->total_amount,
                'payments' => $sale->payments->map(function ($p) {
                    $m = $p->paymentMethod;

                    return [
                        'method_name' => $m ? ($m->display_name ?: $m->name) : '—',
                        'amount' => (float) $p->amount,
                    ];
                })->values()->all(),
                'user' => $sale->user ? ['name' => $sale->user->name] : null,
            ];
        })->values()->all();

        return [
            'summary' => [
                'total_amount' => round($total_amount, 2),
                'total_sales' => $total_sales,
                'payment_methods' => $payment_methods,
            ],
            'hourly_sales' => $hourly_sales,
            'movements' => $movements,
            'sales' => $salesPayload,
            'comparative' => [],
        ];
    }
}