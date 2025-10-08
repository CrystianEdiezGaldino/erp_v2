<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Sale;
use App\Models\CashRegister;
use App\Models\CashOpening;
use App\Models\CashClosing;
use App\Models\CashMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashController extends Controller
{
    /**
     * Display the cash management page
     */
    public function index(Request $request)
    {
        // Se for requisição AJAX, retorna dados dos caixas físicos
        if ($request->expectsJson()) {
            $cashRegisters = CashRegister::where('active', true)
                ->select('id', 'name', 'location', 'description')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $cashRegisters
            ]);
        }

        // Caso contrário, retorna a view
        return view('cash.index');
    }

    /**
     * Get daily report
     */
    public function dailyReport()
    {
        $today = Carbon::today();
        
        // Buscar abertura de caixa do dia
        $currentOpening = CashOpening::with('user')
            ->whereDate('opened_at', $today)
            ->whereDoesntHave('cashClosing')
            ->first();

        $totalSales = 0;
        $salesCount = 0;
        $currentBalance = 0;
        $withdrawals = 0;
        $supplies = 0;

        if ($currentOpening) {
            // Calcular vendas do caixa
            $totalSales = Sale::where('cash_opening_id', $currentOpening->id)
                ->where('status', 'completed')
                ->sum('total_amount');
            
            $salesCount = Sale::where('cash_opening_id', $currentOpening->id)
                ->where('status', 'completed')
                ->count();
            
            // Calcular movimentações
            $withdrawals = CashMovement::where('cash_opening_id', $currentOpening->id)
                ->where('type', 'withdrawal')
                ->sum('amount');
                
            $supplies = CashMovement::where('cash_opening_id', $currentOpening->id)
                ->where('type', 'supply')
                ->sum('amount');

            $currentBalance = $currentOpening->initial_amount + $totalSales - $withdrawals + $supplies;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'current_opening' => $currentOpening,
                'total_sales' => $totalSales,
                'sales_count' => $salesCount,
                'total_withdrawals' => $withdrawals,
                'total_supplies' => $supplies,
                'current_balance' => $currentBalance
            ]
        ]);
    }

    /**
     * Open cash register
     */
    public function open(Request $request)
    {
        $request->validate([
            'cash_register_id' => 'required|exists:cash_registers,id',
            'initial_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        // Verificar se já existe um caixa aberto para este cash_register hoje
        $existingOpening = CashOpening::where('cash_register_id', $request->cash_register_id)
            ->whereDate('opened_at', Carbon::today())
            ->whereDoesntHave('cashClosing')
            ->first();

        if ($existingOpening) {
            return response()->json([
                'success' => false,
                'message' => 'Este caixa já está aberto hoje'
            ], 400);
        }

        $cashOpening = CashOpening::create([
            'cash_register_id' => $request->cash_register_id,
            'user_id' => Auth::id(), // Usuário que está abrindo o caixa
            'opened_at' => now(),
            'initial_amount' => $request->initial_amount,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Caixa aberto com sucesso',
            'data' => $cashOpening->load('cashRegister', 'user')
        ], 201);
    }

    /**
     * Close cash register
     */
    public function close(Request $request, $id)
    {
        $request->validate([
            'final_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $cashOpening = CashOpening::findOrFail($id);

        // Verificar se já está fechado
        if ($cashOpening->cashClosing) {
            return response()->json([
                'success' => false,
                'message' => 'Este caixa já está fechado'
            ], 400);
        }

        // Calcular totais de vendas
        $totalSales = Sale::where('cash_opening_id', $id)
            ->where('status', 'completed')
            ->sum('total_amount');
        
        $salesCount = Sale::where('cash_opening_id', $id)
            ->where('status', 'completed')
            ->count();
        
        // Calcular movimentações
        $withdrawals = CashMovement::where('cash_opening_id', $id)
            ->where('type', 'withdrawal')
            ->sum('amount');
        $supplies = CashMovement::where('cash_opening_id', $id)
            ->where('type', 'supply')
            ->sum('amount');

        $expectedAmount = $cashOpening->initial_amount + $totalSales - $withdrawals + $supplies;
        $difference = $request->final_amount - $expectedAmount;

        $cashClosing = CashClosing::create([
            'cash_opening_id' => $id,
            'closed_by' => Auth::id(),
            'closed_at' => now(),
            'final_amount' => $request->final_amount,
            'expected_amount' => $expectedAmount,
            'difference' => $difference,
            'total_sales' => $totalSales,
            'total_withdrawals' => $withdrawals,
            'total_supplies' => $supplies,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Caixa fechado com sucesso! {$salesCount} venda(s) registrada(s).",
            'data' => $cashClosing
        ]);
    }

    /**
     * Add cash movement (withdrawal or supply)
     */
    public function movement(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:withdrawal,supply',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:500'
        ]);

        $cashOpening = CashOpening::findOrFail($id);

        // Verificar se o caixa está aberto
        if ($cashOpening->cashClosing) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível realizar movimentações em um caixa fechado'
            ], 400);
        }

        $movement = CashMovement::create([
            'cash_opening_id' => $id,
            'user_id' => Auth::id(),
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->type === 'withdrawal' ? 'Sangria realizada com sucesso' : 'Suprimento realizado com sucesso',
            'data' => $movement
        ], 201);
    }

    /**
     * Get cash history
     */
    public function history()
    {
        $openings = CashOpening::with(['user', 'cashClosing'])
            ->orderBy('opened_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($opening) {
                // Calcular vendas do caixa
                $totalSales = Sale::where('cash_opening_id', $opening->id)
                    ->where('status', 'completed')
                    ->sum('total_amount');
                
                $salesCount = Sale::where('cash_opening_id', $opening->id)
                    ->where('status', 'completed')
                    ->count();
                
                return [
                    'id' => $opening->id,
                    'opened_at' => $opening->opened_at,
                    'user' => $opening->user,
                    'initial_amount' => $opening->initial_amount,
                    'final_amount' => $opening->cashClosing->final_amount ?? null,
                    'status' => $opening->cashClosing ? 'closed' : 'open',
                    'total_sales' => $totalSales,
                    'sales_count' => $salesCount,
                    'total_withdrawals' => $opening->cashClosing->total_withdrawals ?? 0,
                    'total_supplies' => $opening->cashClosing->total_supplies ?? 0,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $openings
        ]);
    }
}

