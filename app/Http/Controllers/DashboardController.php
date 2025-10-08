<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Ingredient;
use App\Models\User;
use App\Models\CashOpening;
use App\Models\CashClosing;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();
        
        // Estatísticas gerais
        $stats = $this->getGeneralStats();
        
        // Dados para gráficos
        $chartData = $this->getChartData();
        
        // Alertas importantes
        $alerts = $this->getAlerts();
        
        // Atividades recentes
        $recentActivities = $this->getRecentActivities();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                    'charts' => $chartData,
                    'alerts' => $alerts,
                    'activities' => $recentActivities,
                    'user' => $user->load('roles.permissions')
                ]
            ]);
        }

        return view('dashboard.index', compact('stats', 'chartData', 'alerts', 'recentActivities', 'user'));
    }

    /**
     * Get general statistics
     */
    private function getGeneralStats(): array
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $thisWeek = Carbon::now()->startOfWeek();
        $lastWeek = Carbon::now()->subWeek()->startOfWeek();
        
        // Vendas de hoje e ontem para comparação
        $todaySales = Sale::whereDate('sale_date', $today)->sum('total_amount');
        $yesterdaySales = Sale::whereDate('sale_date', $yesterday)->sum('total_amount');
        $todaySalesCount = Sale::whereDate('sale_date', $today)->count();
        $yesterdaySalesCount = Sale::whereDate('sale_date', $yesterday)->count();
        
        // Vendas do mês atual e anterior
        $thisMonthSales = Sale::where('sale_date', '>=', $thisMonth)->sum('total_amount');
        $lastMonthSales = Sale::whereBetween('sale_date', [$lastMonth, $thisMonth])->sum('total_amount');
        
        // Ticket médio
        $averageTicketToday = $todaySalesCount > 0 ? $todaySales / $todaySalesCount : 0;
        $averageTicketYesterday = $yesterdaySalesCount > 0 ? $yesterdaySales / $yesterdaySalesCount : 0;
        
        // Meta mensal (exemplo: R$ 50.000)
        $monthlyGoal = 50000;
        $monthlyProgress = ($thisMonthSales / $monthlyGoal) * 100;
        
        // Crescimento percentual
        $salesGrowth = $yesterdaySales > 0 ? (($todaySales - $yesterdaySales) / $yesterdaySales) * 100 : 0;
        $ticketGrowth = $averageTicketYesterday > 0 ? (($averageTicketToday - $averageTicketYesterday) / $averageTicketYesterday) * 100 : 0;
        
        return [
            'sales' => [
                'today' => $todaySales,
                'yesterday' => $yesterdaySales,
                'month' => $thisMonthSales,
                'last_month' => $lastMonthSales,
                'count_today' => $todaySalesCount,
                'count_yesterday' => $yesterdaySalesCount,
                'count_month' => Sale::where('sale_date', '>=', $thisMonth)->count(),
                'growth_percentage' => round($salesGrowth, 1),
                'average_ticket_today' => $averageTicketToday,
                'average_ticket_yesterday' => $averageTicketYesterday,
                'ticket_growth_percentage' => round($ticketGrowth, 1),
            ],
            'monthly_goal' => [
                'target' => $monthlyGoal,
                'current' => $thisMonthSales,
                'percentage' => round($monthlyProgress, 1),
                'remaining' => $monthlyGoal - $thisMonthSales,
                'days_left' => Carbon::now()->endOfMonth()->diffInDays(Carbon::now()),
            ],
            'products' => [
                'total' => Product::count(),
                'active' => Product::where('active', true)->count(),
                'inactive' => Product::where('active', false)->count(),
            ],
            'ingredients' => [
                'total' => Ingredient::count(),
                'active' => Ingredient::where('active', true)->count(),
                'low_stock' => Ingredient::whereColumn('current_stock', '<=', 'minimum_stock')->count(),
                'expired' => Ingredient::where('expiry_date', '<', now())->count(),
                'expiring_soon' => Ingredient::whereBetween('expiry_date', [now(), now()->addDays(7)])->count(),
                'out_of_stock' => Ingredient::where('current_stock', '<=', 0)->count(),
                'total_value' => Ingredient::selectRaw('SUM(current_stock * cost_per_unit) as total')->value('total') ?? 0,
            ],
            'users' => [
                'total' => User::count(),
                'active' => User::where('active', true)->count(),
                'online' => User::where('last_login_at', '>=', now()->subMinutes(15))->count(),
            ],
            'cash' => [
                'open_registers' => CashOpening::whereDoesntHave('cashClosing')->count(),
                'total_registers' => CashOpening::count(),
                'total_today' => CashOpening::whereDate('opened_at', $today)->sum('initial_amount'),
                'total_cash_flow' => $this->getTotalCashFlow($today),
            ],
            'performance' => [
                'best_selling_product' => $this->getBestSellingProduct(),
                'conversion_rate' => $this->getConversionRate(),
                'customer_satisfaction' => 4.5, // Placeholder - implementar sistema de avaliação
            ]
        ];
    }

    /**
     * Get total cash flow for a specific date
     */
    private function getTotalCashFlow($date): float
    {
        $cashClosings = CashClosing::whereDate('closed_at', $date)->get();
        return $cashClosings->sum(function($closing) {
            return $closing->final_amount - $closing->cashOpening->initial_amount;
        });
    }

    /**
     * Get best selling product
     */
    private function getBestSellingProduct(): ?string
    {
        $bestProduct = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.sale_date', '>=', Carbon::now()->subDays(30))
            ->select('sale_items.product_name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('sale_items.product_name')
            ->orderBy('total_sold', 'desc')
            ->first();

        return $bestProduct ? $bestProduct->product_name : null;
    }

    /**
     * Get conversion rate (placeholder - implementar lógica específica)
     */
    private function getConversionRate(): float
    {
        // Placeholder - implementar lógica baseada em visitas vs vendas
        return 65.5;
    }

    /**
     * Get chart data
     */
    private function getChartData(): array
    {
        // Vendas dos últimos 7 dias
        $salesChart = Sale::select(
            DB::raw('DATE(sale_date) as date'),
            DB::raw('SUM(total_amount) as total'),
            DB::raw('COUNT(*) as count')
        )
        ->where('sale_date', '>=', Carbon::now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        // Top 5 produtos mais vendidos
        $topProducts = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.sale_date', '>=', Carbon::now()->subDays(30))
            ->select('sale_items.product_name as name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('sale_items.product_name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Movimentações de estoque dos últimos 7 dias
        $stockMovements = StockMovement::select(
            DB::raw('DATE(created_at) as date'),
            'type',
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->groupBy('date', 'type')
        ->orderBy('date')
        ->get();

        return [
            'sales' => $salesChart,
            'top_products' => $topProducts,
            'stock_movements' => $stockMovements
        ];
    }

    /**
     * Get important alerts
     */
    private function getAlerts(): array
    {
        $alerts = [];

        // Ingredientes com estoque baixo
        $lowStockIngredients = Ingredient::whereColumn('current_stock', '<=', 'minimum_stock')
            ->where('active', true)
            ->count();

        if ($lowStockIngredients > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Estoque Baixo',
                'message' => "{$lowStockIngredients} ingrediente(s) com estoque baixo",
                'action' => route('ingredients.ingredients.index', ['low_stock' => 1]),
                'icon' => 'fas fa-exclamation-triangle'
            ];
        }

        // Ingredientes vencidos
        $expiredIngredients = Ingredient::where('expiry_date', '<', now())
            ->where('active', true)
            ->count();

        if ($expiredIngredients > 0) {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'Produtos Vencidos',
                'message' => "{$expiredIngredients} ingrediente(s) vencido(s)",
                'action' => route('ingredients.ingredients.index', ['expired' => 1]),
                'icon' => 'fas fa-times-circle'
            ];
        }

        // Ingredientes vencendo em 7 dias
        $expiringSoon = Ingredient::whereBetween('expiry_date', [now(), now()->addDays(7)])
            ->where('active', true)
            ->count();

        if ($expiringSoon > 0) {
            $alerts[] = [
                'type' => 'info',
                'title' => 'Vencimento Próximo',
                'message' => "{$expiringSoon} ingrediente(s) vencendo em 7 dias",
                'action' => route('ingredients.ingredients.index', ['expiring_soon' => 1]),
                'icon' => 'fas fa-clock'
            ];
        }

        // Caixas abertos há mais de 12 horas
        $oldOpenCash = CashOpening::whereDoesntHave('cashClosing')
            ->where('opened_at', '<', now()->subHours(12))
            ->count();

        if ($oldOpenCash > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Caixas Abertos',
                'message' => "{$oldOpenCash} caixa(s) aberto(s) há mais de 12 horas",
                'action' => route('cash.index'),
                'icon' => 'fas fa-cash-register'
            ];
        }

        return $alerts;
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities(): array
    {
        $activities = [];

        // Últimas vendas
        $recentSales = Sale::with(['user'])
            ->orderBy('sale_date', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentSales as $sale) {
            $activities[] = [
                'type' => 'sale',
                'title' => 'Nova Venda',
                'description' => "Venda #{$sale->sale_number} - R$ " . number_format($sale->total_amount, 2, ',', '.'),
                'user' => $sale->user->name,
                'time' => $sale->sale_date,
                'icon' => 'fas fa-shopping-cart',
                'color' => 'success'
            ];
        }

        // Últimas movimentações de estoque
        $recentMovements = StockMovement::with(['ingredient', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentMovements as $movement) {
            $activities[] = [
                'type' => 'stock',
                'title' => 'Movimentação de Estoque',
                'description' => "{$movement->type} - {$movement->ingredient->name} ({$movement->quantity} {$movement->ingredient->unit_of_measure})",
                'user' => $movement->user->name,
                'time' => $movement->created_at,
                'icon' => 'fas fa-boxes',
                'color' => $movement->type === 'entry' ? 'info' : 'warning'
            ];
        }

        // Ordenar por data
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return array_slice($activities, 0, 10);
    }
}