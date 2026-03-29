<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of payment methods.
     */
    public function index(Request $request): JsonResponse
    {
        $query = PaymentMethod::query();

        // Filtrar apenas ativos se solicitado
        if ($request->get('active_only', false)) {
            $query->active();
        }

        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }

        $paymentMethods = $query->ordered()->get()->map(function ($method) {
            return [
                'id' => $method->id,
                'name' => $method->name,
                'display_name' => $method->display_name,
                'description' => $method->description,
                'requires_change' => $method->requires_change,
                'requires_authorization' => $method->requires_authorization,
                'fee_percentage' => $method->fee_percentage,
                'fee_fixed' => $method->fee_fixed,
                'active' => $method->active,
                'sort_order' => $method->sort_order,
                'created_at' => $method->created_at,
                'updated_at' => $method->updated_at
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $paymentMethods
        ]);
    }

    /**
     * Store a newly created payment method.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:payment_methods,name',
            'display_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'requires_change' => 'boolean',
            'requires_authorization' => 'boolean',
            'fee_percentage' => 'nullable|numeric|min:0|max:100',
            'fee_fixed' => 'nullable|numeric|min:0',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        try {
            DB::beginTransaction();

            // Se não foi informado sort_order, usar o próximo disponível
            $sortOrder = $request->sort_order ?? (PaymentMethod::max('sort_order') + 1);

            $paymentMethod = PaymentMethod::create([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'requires_change' => $request->get('requires_change', false),
                'requires_authorization' => $request->get('requires_authorization', false),
                'fee_percentage' => $request->fee_percentage,
                'fee_fixed' => $request->fee_fixed,
                'active' => $request->get('active', true),
                'sort_order' => $sortOrder
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Método de pagamento criado com sucesso.',
                'data' => [
                    'id' => $paymentMethod->id,
                    'name' => $paymentMethod->name,
                    'display_name' => $paymentMethod->display_name,
                    'active' => $paymentMethod->active
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar método de pagamento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified payment method.
     */
    public function show(string $id): JsonResponse
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $paymentMethod->id,
                'name' => $paymentMethod->name,
                'display_name' => $paymentMethod->display_name,
                'description' => $paymentMethod->description,
                'requires_change' => $paymentMethod->requires_change,
                'requires_authorization' => $paymentMethod->requires_authorization,
                'fee_percentage' => $paymentMethod->fee_percentage,
                'fee_fixed' => $paymentMethod->fee_fixed,
                'active' => $paymentMethod->active,
                'sort_order' => $paymentMethod->sort_order,
                'created_at' => $paymentMethod->created_at,
                'updated_at' => $paymentMethod->updated_at,
                'payments_count' => $paymentMethod->payments()->count(),
                'total_amount' => $paymentMethod->payments()->sum('amount')
            ]
        ]);
    }

    /**
     * Update the specified payment method.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('payment_methods', 'name')->ignore($paymentMethod->id)
            ],
            'display_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'requires_change' => 'boolean',
            'requires_authorization' => 'boolean',
            'fee_percentage' => 'nullable|numeric|min:0|max:100',
            'fee_fixed' => 'nullable|numeric|min:0',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        try {
            DB::beginTransaction();

            $paymentMethod->update([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'requires_change' => $request->get('requires_change', false),
                'requires_authorization' => $request->get('requires_authorization', false),
                'fee_percentage' => $request->fee_percentage,
                'fee_fixed' => $request->fee_fixed,
                'active' => $request->get('active', true),
                'sort_order' => $request->sort_order ?? $paymentMethod->sort_order
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Método de pagamento atualizado com sucesso.',
                'data' => [
                    'id' => $paymentMethod->id,
                    'name' => $paymentMethod->name,
                    'display_name' => $paymentMethod->display_name,
                    'active' => $paymentMethod->active
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar método de pagamento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of payment method.
     */
    public function toggleActive(string $id): JsonResponse
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        try {
            DB::beginTransaction();

            $paymentMethod->update([
                'active' => !$paymentMethod->active
            ]);

            DB::commit();

            $status = $paymentMethod->active ? 'ativado' : 'desativado';

            return response()->json([
                'success' => true,
                'message' => "Método de pagamento {$status} com sucesso.",
                'data' => [
                    'id' => $paymentMethod->id,
                    'name' => $paymentMethod->name,
                    'display_name' => $paymentMethod->display_name,
                    'active' => $paymentMethod->active
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao alterar status do método de pagamento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate fee for a given amount.
     */
    public function calculateFee(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01'
        ]);

        $paymentMethod = PaymentMethod::findOrFail($id);
        $amount = $request->amount;
        $fee = $paymentMethod->calculateFee($amount);

        return response()->json([
            'success' => true,
            'data' => [
                'payment_method' => $paymentMethod->display_name,
                'amount' => $amount,
                'fee_percentage' => $paymentMethod->fee_percentage,
                'fee_fixed' => $paymentMethod->fee_fixed,
                'calculated_fee' => $fee,
                'total_amount' => $amount + $fee,
                'net_amount' => $amount - $fee
            ]
        ]);
    }

    /**
     * Get payment method statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $query = PaymentMethod::with(['payments' => function ($query) use ($request) {
            if ($request->has('start_date')) {
                $query->whereHas('sale', function ($saleQuery) use ($request) {
                    $saleQuery->whereDate('sale_date', '>=', $request->start_date);
                });
            }
            if ($request->has('end_date')) {
                $query->whereHas('sale', function ($saleQuery) use ($request) {
                    $saleQuery->whereDate('sale_date', '<=', $request->end_date);
                });
            }
        }]);

        $paymentMethods = $query->get()->map(function ($method) {
            $payments = $method->payments;
            $totalAmount = $payments->sum('amount');
            $totalFees = $payments->sum(function ($payment) use ($method) {
                return $method->calculateFee($payment->amount);
            });

            return [
                'id' => $method->id,
                'name' => $method->name,
                'display_name' => $method->display_name,
                'active' => $method->active,
                'statistics' => [
                    'total_transactions' => $payments->count(),
                    'total_amount' => $totalAmount,
                    'total_fees' => $totalFees,
                    'average_transaction' => $payments->count() > 0 ? $totalAmount / $payments->count() : 0,
                    'percentage_of_total' => 0 // Será calculado depois
                ]
            ];
        });

        // Calcular percentual do total
        $grandTotal = $paymentMethods->sum('statistics.total_amount');
        $paymentMethods = $paymentMethods->map(function ($method) use ($grandTotal) {
            $method['statistics']['percentage_of_total'] = $grandTotal > 0 
                ? ($method['statistics']['total_amount'] / $grandTotal) * 100 
                : 0;
            return $method;
        });

        return response()->json([
            'success' => true,
            'period' => [
                'start_date' => $request->start_date ?? 'N/A',
                'end_date' => $request->end_date ?? 'N/A'
            ],
            'data' => $paymentMethods,
            'summary' => [
                'total_methods' => $paymentMethods->count(),
                'active_methods' => $paymentMethods->where('active', true)->count(),
                'total_transactions' => $paymentMethods->sum('statistics.total_transactions'),
                'total_amount' => $grandTotal,
                'total_fees' => $paymentMethods->sum('statistics.total_fees')
            ]
        ]);
    }

    /**
     * Reorder payment methods.
     */
    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'payment_methods' => 'required|array',
            'payment_methods.*.id' => 'required|exists:payment_methods,id',
            'payment_methods.*.sort_order' => 'required|integer|min:0'
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->payment_methods as $methodData) {
                PaymentMethod::where('id', $methodData['id'])
                    ->update(['sort_order' => $methodData['sort_order']]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ordem dos métodos de pagamento atualizada com sucesso.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao reordenar métodos de pagamento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified payment method.
     */
    public function destroy(string $id): JsonResponse
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        // Verificar se há pagamentos associados
        if ($paymentMethod->payments()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível excluir um método de pagamento que possui transações associadas.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $paymentMethod->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Método de pagamento excluído com sucesso.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir método de pagamento: ' . $e->getMessage()
            ], 500);
        }
    }
}
