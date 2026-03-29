<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CashController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\Api\PaymentMethodController as ApiPaymentMethodController;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rota raiz - redireciona usuários autenticados para dashboard, outros para login
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Rotas públicas (sem autenticação)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout (requer autenticação)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rotas protegidas por autenticação
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Módulo de Caixa/PDV
    Route::prefix('cash')->name('cash.')->group(function () {
        Route::get('/', [CashController::class, 'index'])->name('index');
        Route::get('/daily-report', [CashController::class, 'dailyReport'])->name('daily-report');
        Route::post('/open', [CashController::class, 'open'])->name('open');
        Route::post('/{id}/close', [CashController::class, 'close'])->name('close');
        Route::post('/{id}/movement', [CashController::class, 'movement'])->name('movement');
        Route::get('/history', [CashController::class, 'history'])->name('history');
        
        Route::get('/movements', function () {
            return view('cash.movements');
        })->name('movements');
    });
    
    // Módulo de Vendas
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', [SaleController::class, 'index'])->name('index');
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::get('/history', [SaleController::class, 'history'])->name('history');
        Route::get('/daily-summary', [SaleController::class, 'dailySummary'])->name('daily-summary');
        Route::get('/search-products', [SaleController::class, 'searchProducts'])->name('search-products');
        Route::get('/payment-methods', [SaleController::class, 'getPaymentMethods'])->name('payment-methods');
        Route::get('/{id}', [SaleController::class, 'show'])->name('show');
        Route::get('/{id}/receipt', [SaleController::class, 'generateReceipt'])->name('receipt');
        Route::get('/{id}/receipt/pdf', [SaleController::class, 'generateReceiptPdf'])->name('receipt.pdf');
        Route::post('/{id}/cancel', [SaleController::class, 'cancel'])->name('cancel');
    });
    
    // Módulo de Formas de Pagamento (sessão web + JSON para o mesmo path com Ajax)
    Route::prefix('payment-methods')->name('payment-methods.')->group(function () {
        Route::get('/', function (Request $request) {
            if ($request->ajax() || $request->wantsJson()) {
                return app(ApiPaymentMethodController::class)->index($request);
            }

            return view('payment-methods.index');
        })->name('index');

        Route::post('/reorder', [ApiPaymentMethodController::class, 'reorder'])->name('reorder');
        Route::post('/', [ApiPaymentMethodController::class, 'store'])->name('store');
        Route::put('/{id}', [ApiPaymentMethodController::class, 'update'])->whereNumber('id')->name('update');
        Route::post('/{id}/toggle-active', [ApiPaymentMethodController::class, 'toggleActive'])->whereNumber('id')->name('toggle-active');
        Route::delete('/{id}', [ApiPaymentMethodController::class, 'destroy'])->whereNumber('id')->name('destroy');

        Route::get('/{id}/statistics', function (string $id) {
            $pm = PaymentMethod::with(['payments.sale'])->findOrFail($id);
            $payments = $pm->payments()->latest()->limit(20)->get();
            $totalAmount = (float) $pm->payments()->sum('amount');

            return response()->json([
                'success' => true,
                'data' => [
                    'total_transactions' => $pm->payments()->count(),
                    'total_amount' => $totalAmount,
                    'average_amount' => $pm->payments()->count() > 0
                        ? $totalAmount / $pm->payments()->count()
                        : 0,
                    'usage_percentage' => 0,
                    'recent_transactions' => $payments->map(function ($p) {
                        return [
                            'created_at' => $p->created_at?->toIso8601String(),
                            'sale_number' => $p->sale?->sale_number ?? '-',
                            'amount' => (float) $p->amount,
                        ];
                    })->values(),
                ],
            ]);
        })->whereNumber('id')->name('statistics');
    });
    
    // Relatórios
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/daily', [ReportsController::class, 'daily'])->name('daily');
        Route::get('/daily/export', [ReportsController::class, 'dailyExport'])->name('daily.export');
        Route::get('/sales', [ReportsController::class, 'sales'])->name('sales');
        Route::get('/movements', [ReportsController::class, 'movements'])->name('movements');
        Route::get('/stock', [ReportsController::class, 'stock'])->name('stock');
        Route::get('/financial', [ReportsController::class, 'financial'])->name('financial');
        Route::get('/performance', [ReportsController::class, 'performance'])->name('performance');
    });

    // Exportações de Relatórios
    Route::prefix('exports')->name('exports.')->group(function () {
        Route::get('/sales', [App\Http\Controllers\ExportController::class, 'salesReport'])->name('sales');
        Route::get('/financial', [App\Http\Controllers\ExportController::class, 'financialReport'])->name('financial');
        Route::get('/performance', [App\Http\Controllers\ExportController::class, 'performanceReport'])->name('performance');
        Route::get('/stock', [App\Http\Controllers\ExportController::class, 'stockReport'])->name('stock');
    });

    // Módulo de Produtos
    Route::prefix('products')->name('products.')->group(function () {
        // Categorias
        Route::resource('categories', CategoryController::class);
        Route::patch('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        Route::get('categories-options', [CategoryController::class, 'options'])->name('categories.options');
        
        // Produtos
        Route::resource('products', ProductController::class);
        Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
        Route::patch('products/{product}/toggle-availability', [ProductController::class, 'toggleAvailability'])->name('products.toggle-availability');
        Route::post('products/{product}/calculate-cost', [ProductController::class, 'calculateCost'])->name('products.calculate-cost');
        Route::get('products-options', [ProductController::class, 'options'])->name('products.options');
    });

    // Módulo de Ingredientes
    Route::prefix('ingredients')->name('ingredients.')->group(function () {
        Route::resource('ingredients', IngredientController::class);
        Route::patch('ingredients/{ingredient}/toggle-status', [IngredientController::class, 'toggleStatus'])->name('ingredients.toggle-status');
        Route::get('low-stock', [IngredientController::class, 'lowStock'])->name('ingredients.low-stock');
        Route::get('expiring-soon', [IngredientController::class, 'expiringSoon'])->name('ingredients.expiring-soon');
        Route::get('ingredients-options', [IngredientController::class, 'options'])->name('ingredients.options');
    });

    // Módulo de Fornecedores
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::resource('suppliers', SupplierController::class);
        Route::patch('suppliers/{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])->name('suppliers.toggle-status');
        Route::get('suppliers-options', [SupplierController::class, 'options'])->name('suppliers.options');
    });

    // Módulo de Estoque
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/movements', [StockController::class, 'movements'])->name('movements');
        Route::get('/movements/create', function (\Illuminate\Http\Request $request) {
            return redirect()->route('stock.movements', $request->query());
        })->name('movements.create');
        Route::get('/adjustments', [StockController::class, 'adjustments'])->name('adjustments');
        Route::get('/adjustments/create', function (\Illuminate\Http\Request $request) {
            return redirect()->route('stock.adjustments', $request->query());
        })->name('adjustments.create');
        Route::post('/add', [StockController::class, 'addStock'])->name('add');
        Route::post('/remove', [StockController::class, 'removeStock'])->name('remove');
        Route::post('/adjust', [StockController::class, 'adjustStock'])->name('adjust');
        Route::get('/low-stock', [StockController::class, 'lowStock'])->name('low-stock');
        Route::get('/report', [StockController::class, 'stockReport'])->name('report');
    });

    // Módulo de Sistema
    Route::prefix('system')->name('system.')->group(function () {
        // Usuários
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
        
        // Papéis e Permissões
        Route::resource('roles', RoleController::class);
        Route::patch('roles/{role}/toggle-status', [RoleController::class, 'toggleStatus'])->name('roles.toggle-status');
        
        // Configurações
        Route::get('/settings', function () {
            return view('system.settings.index');
        })->name('settings.index');
    });
});
