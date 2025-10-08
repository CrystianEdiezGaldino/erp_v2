<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CashRegister;
use App\Models\CashOpening;
use App\Models\CashClosing;
use App\Models\CashMovement;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CashController extends Controller
{
    /**
     * Display a listing of cash registers.
     */
    public function index(): JsonResponse
    {
        $cashRegisters = CashRegister::active()
            ->with(['activeCashOpening.user'])
            ->get()
            ->map(function ($register) {
                return [
                    'id' => $register->id,
                    'name' => $register->name,
                    'location' => $register->location,
                    'description' => $register->description,
                    'is_open' => $register->isOpen(),
                    'active_opening' => $register->activeCashOpening ? [
                        'id' => $register->activeCashOpening->id,
                        'initial_amount' => $register->activeCashOpening->initial_amount,
                        'opened_at' => $register->activeCashOpening->opened_at,
                        'user' => $register->activeCashOpening->user->name,
                        'expected_amount' => $register->activeCashOpening->expected_amount,
                        'total_sales' => $register->activeCashOpening->total_sales,
                        'total_movements' => $register->activeCashOpening->total_movements,
                    ] : null,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $cashRegisters
        ]);
    }

    /**
     * Open a cash register.
     */
    public function open(Request $request): JsonResponse
    {
        $request->validate([
            'cash_register_id' => 'required|exists:cash_registers,id',
            'initial_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500'
        ]);

        $cashRegister = CashRegister::findOrFail($request->cash_register_id);

        // Verificar se o caixa já está aberto
        if ($cashRegister->isOpen()) {
            return response()->json([
                'success' => false,
                'message' => 'Este caixa já está aberto.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $cashOpening = CashOpening::create([
                'cash_register_id' => $request->cash_register_id,
                'user_id' => Auth::id(),
                'initial_amount' => $request->initial_amount,
                'opened_at' => now(),
                'notes' => $request->notes
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Caixa aberto com sucesso.',
                'data' => [
                    'id' => $cashOpening->id,
                    'cash_register' => $cashRegister->name,
                    'initial_amount' => $cashOpening->initial_amount,
                    'opened_at' => $cashOpening->opened_at,
                    'user' => Auth::user()->name
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao abrir o caixa: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Close a cash register.
     */
    public function close(Request $request): JsonResponse
    {
        $request->validate([
            'cash_opening_id' => 'required|exists:cash_openings,id',
            'actual_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500'
        ]);

        $cashOpening = CashOpening::with(['cashRegister', 'sales', 'cashMovements'])
            ->findOrFail($request->cash_opening_id);

        // Verificar se o caixa já foi fechado
        if ($cashOpening->isClosed()) {
            return response()->json([
                'success' => false,
                'message' => 'Este caixa já foi fechado.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Calcular totais
            $totalSales = $cashOpening->sales()->where('status', 'completed')->sum('total_amount');
            $totalWithdrawals = $cashOpening->cashMovements()->where('type', 'withdrawal')->sum('amount');
            $totalDeposits = $cashOpening->cashMovements()->where('type', 'deposit')->sum('amount');
            $expectedAmount = $cashOpening->initial_amount + $totalSales + $totalDeposits - $totalWithdrawals;
            $difference = $request->actual_amount - $expectedAmount;

            $cashClosing = CashClosing::create([
                'cash_opening_id' => $request->cash_opening_id,
                'user_id' => Auth::id(),
                'expected_amount' => $expectedAmount,
                'actual_amount' => $request->actual_amount,
                'difference' => $difference,
                'total_sales' => $totalSales,
                'total_withdrawals' => $totalWithdrawals,
                'total_deposits' => $totalDeposits,
                'closed_at' => now(),
                'notes' => $request->notes
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Caixa fechado com sucesso.',
                'data' => [
                    'id' => $cashClosing->id,
                    'cash_register' => $cashOpening->cashRegister->name,
                    'expected_amount' => $expectedAmount,
                    'actual_amount' => $request->actual_amount,
                    'difference' => $difference,
                    'total_sales' => $totalSales,
                    'total_withdrawals' => $totalWithdrawals,
                    'total_deposits' => $totalDeposits,
                    'closed_at' => $cashClosing->closed_at,
                    'user' => Auth::user()->name
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao fechar o caixa: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add cash movement (withdrawal or deposit).
     */
    public function movement(Request $request): JsonResponse
    {
        $request->validate([
            'cash_opening_id' => 'required|exists:cash_openings,id',
            'type' => 'required|in:withdrawal,deposit',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500'
        ]);

        $cashOpening = CashOpening::with('cashRegister')->findOrFail($request->cash_opening_id);

        // Verificar se o caixa está aberto
        if ($cashOpening->isClosed()) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível fazer movimentações em um caixa fechado.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $cashMovement = CashMovement::create([
                'cash_opening_id' => $request->cash_opening_id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'amount' => $request->amount,
                'reason' => $request->reason,
                'notes' => $request->notes,
                'movement_at' => now()
            ]);

            DB::commit();

            $movementType = $request->type === 'withdrawal' ? 'Sangria' : 'Suprimento';

            return response()->json([
                'success' => true,
                'message' => $movementType . ' registrada com sucesso.',
                'data' => [
                    'id' => $cashMovement->id,
                    'type' => $cashMovement->type,
                    'amount' => $cashMovement->amount,
                    'reason' => $cashMovement->reason,
                    'movement_at' => $cashMovement->movement_at,
                    'user' => Auth::user()->name
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao registrar movimentação: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cash opening details.
     */
    public function show(string $id): JsonResponse
    {
        $cashOpening = CashOpening::with([
            'cashRegister',
            'user',
            'cashClosing.user',
            'sales' => function ($query) {
                $query->where('status', 'completed');
            },
            'cashMovements.user'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $cashOpening->id,
                'cash_register' => [
                    'id' => $cashOpening->cashRegister->id,
                    'name' => $cashOpening->cashRegister->name,
                    'location' => $cashOpening->cashRegister->location
                ],
                'initial_amount' => $cashOpening->initial_amount,
                'opened_at' => $cashOpening->opened_at,
                'opened_by' => $cashOpening->user->name,
                'is_closed' => $cashOpening->isClosed(),
                'expected_amount' => $cashOpening->expected_amount,
                'total_sales' => $cashOpening->total_sales,
                'total_movements' => $cashOpening->total_movements,
                'closing' => $cashOpening->cashClosing ? [
                    'id' => $cashOpening->cashClosing->id,
                    'expected_amount' => $cashOpening->cashClosing->expected_amount,
                    'actual_amount' => $cashOpening->cashClosing->actual_amount,
                    'difference' => $cashOpening->cashClosing->difference,
                    'total_sales' => $cashOpening->cashClosing->total_sales,
                    'total_withdrawals' => $cashOpening->cashClosing->total_withdrawals,
                    'total_deposits' => $cashOpening->cashClosing->total_deposits,
                    'closed_at' => $cashOpening->cashClosing->closed_at,
                    'closed_by' => $cashOpening->cashClosing->user->name,
                    'notes' => $cashOpening->cashClosing->notes
                ] : null,
                'sales' => $cashOpening->sales->map(function ($sale) {
                    return [
                        'id' => $sale->id,
                        'sale_number' => $sale->sale_number,
                        'total_amount' => $sale->total_amount,
                        'sale_date' => $sale->sale_date,
                        'customer_name' => $sale->customer_name
                    ];
                }),
                'movements' => $cashOpening->cashMovements->map(function ($movement) {
                    return [
                        'id' => $movement->id,
                        'type' => $movement->type,
                        'amount' => $movement->amount,
                        'reason' => $movement->reason,
                        'movement_at' => $movement->movement_at,
                        'user' => $movement->user->name,
                        'notes' => $movement->notes
                    ];
                })
            ]
        ]);
    }

    /**
     * Get daily cash report.
     */
    public function dailyReport(Request $request): JsonResponse
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        
        $cashOpenings = CashOpening::with([
            'cashRegister',
            'user',
            'cashClosing.user',
            'sales' => function ($query) use ($date) {
                $query->where('status', 'completed')
                      ->whereDate('sale_date', $date);
            },
            'cashMovements' => function ($query) use ($date) {
                $query->whereDate('movement_at', $date);
            }
        ])
        ->whereDate('opened_at', $date)
        ->get();

        $report = $cashOpenings->map(function ($opening) {
            $totalSales = $opening->sales->sum('total_amount');
            $totalWithdrawals = $opening->cashMovements->where('type', 'withdrawal')->sum('amount');
            $totalDeposits = $opening->cashMovements->where('type', 'deposit')->sum('amount');

            return [
                'cash_register' => $opening->cashRegister->name,
                'opened_by' => $opening->user->name,
                'opened_at' => $opening->opened_at,
                'initial_amount' => $opening->initial_amount,
                'total_sales' => $totalSales,
                'total_withdrawals' => $totalWithdrawals,
                'total_deposits' => $totalDeposits,
                'expected_amount' => $opening->initial_amount + $totalSales + $totalDeposits - $totalWithdrawals,
                'is_closed' => $opening->isClosed(),
                'closing' => $opening->cashClosing ? [
                    'actual_amount' => $opening->cashClosing->actual_amount,
                    'difference' => $opening->cashClosing->difference,
                    'closed_at' => $opening->cashClosing->closed_at,
                    'closed_by' => $opening->cashClosing->user->name
                ] : null,
                'sales_count' => $opening->sales->count(),
                'movements_count' => $opening->cashMovements->count()
            ];
        });

        return response()->json([
            'success' => true,
            'date' => $date,
            'data' => $report,
            'summary' => [
                'total_cash_registers' => $report->count(),
                'total_sales' => $report->sum('total_sales'),
                'total_withdrawals' => $report->sum('total_withdrawals'),
                'total_deposits' => $report->sum('total_deposits'),
                'closed_registers' => $report->where('is_closed', true)->count(),
                'open_registers' => $report->where('is_closed', false)->count()
            ]
        ]);
    }
}
