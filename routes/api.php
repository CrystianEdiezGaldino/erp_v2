<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Api\CashController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rotas públicas (sem autenticação)
Route::post('/login', [AuthController::class, 'login']);

// Rotas protegidas (com autenticação)
Route::middleware('auth:sanctum')->group(function () {
    // Autenticação
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    
    // Usuários - com controle de permissões
    Route::middleware('permission:users.view')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{user}', [UserController::class, 'show']);
    });
    
    Route::middleware('permission:users.create')->group(function () {
        Route::post('/users', [UserController::class, 'store']);
    });
    
    Route::middleware('permission:users.edit')->group(function () {
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::patch('/users/{user}', [UserController::class, 'update']);
        Route::post('/users/{user}/activate', [UserController::class, 'activate']);
    });
    
    Route::middleware('permission:users.delete')->group(function () {
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
    
    // Papéis - com controle de permissões
    Route::middleware('permission:roles.view')->group(function () {
        Route::get('/roles', [RoleController::class, 'index']);
        Route::get('/roles/{role}', [RoleController::class, 'show']);
    });
    
    Route::middleware('permission:roles.create')->group(function () {
        Route::post('/roles', [RoleController::class, 'store']);
    });
    
    Route::middleware('permission:roles.edit')->group(function () {
        Route::put('/roles/{role}', [RoleController::class, 'update']);
        Route::patch('/roles/{role}', [RoleController::class, 'update']);
    });
    
    Route::middleware('permission:roles.delete')->group(function () {
        Route::delete('/roles/{role}', [RoleController::class, 'destroy']);
    });
    
    // ========================================
    // MÓDULO DE CAIXA/PDV
    // ========================================
    
    // Métodos de Pagamento - Acesso básico para operadores de caixa
    Route::middleware('permission:cash.operate')->group(function () {
        Route::get('/payment-methods', [PaymentMethodController::class, 'index']);
        Route::get('/payment-methods/{id}', [PaymentMethodController::class, 'show']);
        Route::post('/payment-methods/{id}/calculate-fee', [PaymentMethodController::class, 'calculateFee']);
    });
    
    // Métodos de Pagamento - Gestão completa para administradores
    Route::middleware('permission:payment_methods.manage')->group(function () {
        Route::post('/payment-methods', [PaymentMethodController::class, 'store']);
        Route::put('/payment-methods/{id}', [PaymentMethodController::class, 'update']);
        Route::patch('/payment-methods/{id}', [PaymentMethodController::class, 'update']);
        Route::delete('/payment-methods/{id}', [PaymentMethodController::class, 'destroy']);
        Route::post('/payment-methods/{id}/toggle-active', [PaymentMethodController::class, 'toggleActive']);
        Route::post('/payment-methods/reorder', [PaymentMethodController::class, 'reorder']);
        Route::get('/payment-methods/statistics', [PaymentMethodController::class, 'statistics']);
    });
    
    // Operações de Caixa - Operadores de caixa
    Route::middleware('permission:cash.operate')->group(function () {
        // Consultas básicas
        Route::get('/cash', [CashController::class, 'index']);
        Route::get('/cash/{id}', [CashController::class, 'show']);
        Route::get('/cash/daily-report', [CashController::class, 'dailyReport']);
        
        // Operações básicas de caixa
        Route::post('/cash/open', [CashController::class, 'open']);
        Route::post('/cash/{id}/close', [CashController::class, 'close']);
        Route::post('/cash/{id}/movement', [CashController::class, 'movement']);
    });
    
    // Vendas (PDV) - Operadores de caixa
    Route::middleware('permission:cash.operate')->group(function () {
        // Operações de venda
        Route::get('/sales', [SaleController::class, 'index']);
        Route::post('/sales', [SaleController::class, 'store']);
        Route::get('/sales/{id}', [SaleController::class, 'show']);
        Route::post('/sales/{id}/cancel', [SaleController::class, 'cancel']);
        
        // Relatórios básicos de vendas
        Route::get('/sales/summary', [SaleController::class, 'summary']);
    });
    
    // Gestão Avançada de Caixa - Supervisores e Administradores
    Route::middleware('permission:cash.manage')->group(function () {
        // Relatórios avançados de caixa
        Route::get('/cash/reports/detailed', [CashController::class, 'detailedReport']);
        Route::get('/cash/reports/movements', [CashController::class, 'movementsReport']);
        
        // Relatórios avançados de vendas
        Route::get('/sales/reports/detailed', [SaleController::class, 'detailedReport']);
        Route::get('/sales/reports/by-period', [SaleController::class, 'reportByPeriod']);
        Route::get('/sales/reports/by-payment-method', [SaleController::class, 'reportByPaymentMethod']);
    });
    
    // Auditoria e Controle - Apenas Administradores
    Route::middleware('permission:cash.audit')->group(function () {
        // Auditoria de caixa
        Route::get('/cash/audit', [CashController::class, 'auditReport']);
        Route::get('/cash/{id}/audit', [CashController::class, 'auditCashOpening']);
        
        // Auditoria de vendas
        Route::get('/sales/audit', [SaleController::class, 'auditReport']);
        Route::get('/sales/{id}/audit', [SaleController::class, 'auditSale']);
        
        // Correções administrativas
        Route::post('/cash/{id}/force-close', [CashController::class, 'forceClose']);
        Route::post('/sales/{id}/force-cancel', [SaleController::class, 'forceCancel']);
    });

    // ========================================
    // MÓDULO DE PRODUTOS E ESTOQUE
    // ========================================
    
    // Categorias - Acesso básico para consulta
    Route::middleware('permission:products.view')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{category}', [CategoryController::class, 'show']);
        Route::get('/categories/options', [CategoryController::class, 'options']);
    });
    
    // Categorias - Gestão completa
    Route::middleware('permission:products.manage')->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::patch('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
        Route::post('/categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus']);
    });
    
    // Produtos - Acesso básico para consulta
    Route::middleware('permission:products.view')->group(function () {
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{product}', [ProductController::class, 'show']);
        Route::get('/products/options', [ProductController::class, 'options']);
    });
    
    // Produtos - Gestão completa
    Route::middleware('permission:products.manage')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::patch('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
        Route::post('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus']);
        Route::post('/products/{product}/toggle-availability', [ProductController::class, 'toggleAvailability']);
        Route::post('/products/{product}/calculate-cost', [ProductController::class, 'calculateCost']);
    });
    
    // Ingredientes - Acesso básico para consulta
    Route::middleware('permission:inventory.view')->group(function () {
        Route::get('/ingredients', [IngredientController::class, 'index']);
        Route::get('/ingredients/{ingredient}', [IngredientController::class, 'show']);
        Route::get('/ingredients/options', [IngredientController::class, 'options']);
        Route::get('/ingredients/low-stock', [IngredientController::class, 'lowStock']);
        Route::get('/ingredients/expiring-soon', [IngredientController::class, 'expiringSoon']);
    });
    
    // Ingredientes - Gestão completa
    Route::middleware('permission:inventory.manage')->group(function () {
        Route::post('/ingredients', [IngredientController::class, 'store']);
        Route::put('/ingredients/{ingredient}', [IngredientController::class, 'update']);
        Route::patch('/ingredients/{ingredient}', [IngredientController::class, 'update']);
        Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'destroy']);
    });
    
    // Fornecedores - Acesso básico para consulta
    Route::middleware('permission:suppliers.view')->group(function () {
        Route::get('/suppliers', [SupplierController::class, 'index']);
        Route::get('/suppliers/{supplier}', [SupplierController::class, 'show']);
        Route::get('/suppliers/options', [SupplierController::class, 'options']);
    });
    
    // Fornecedores - Gestão completa
    Route::middleware('permission:suppliers.manage')->group(function () {
        Route::post('/suppliers', [SupplierController::class, 'store']);
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update']);
        Route::patch('/suppliers/{supplier}', [SupplierController::class, 'update']);
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy']);
        Route::post('/suppliers/{supplier}/toggle-status', [SupplierController::class, 'toggleStatus']);
    });
    
    // Controle de Estoque - Acesso básico para consulta
    Route::middleware('permission:inventory.view')->group(function () {
        Route::get('/stock', [StockController::class, 'index']);
        Route::get('/stock/movements', [StockController::class, 'movements']);
        Route::get('/stock/adjustments', [StockController::class, 'adjustments']);
        Route::get('/stock/low-stock', [StockController::class, 'lowStock']);
        Route::get('/stock/report', [StockController::class, 'stockReport']);
    });
    
    // Controle de Estoque - Operações de movimentação
    Route::middleware('permission:inventory.manage')->group(function () {
        Route::post('/stock/add', [StockController::class, 'addStock']);
        Route::post('/stock/remove', [StockController::class, 'removeStock']);
        Route::post('/stock/adjust', [StockController::class, 'adjustStock']);
    });
    
    // Rota original do Laravel
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
