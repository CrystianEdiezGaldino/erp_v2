<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\CashOpening;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Sale::with(['user', 'cashOpening.cashRegister', 'saleItems', 'payments.paymentMethod'])
            ->orderBy('sale_date', 'desc');

        // Filtros
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date')) {
            $query->whereDate('sale_date', $request->date);
        }

        if ($request->has('cash_opening_id')) {
            $query->where('cash_opening_id', $request->cash_opening_id);
        }

        $sales = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $sales->items(),
            'pagination' => [
                'current_page' => $sales->currentPage(),
                'last_page' => $sales->lastPage(),
                'per_page' => $sales->perPage(),
                'total' => $sales->total()
            ]
        ]);
    }

    /**
     * Store a newly created sale.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'cash_opening_id' => 'required|exists:cash_openings,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_document' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.product_code' => 'nullable|string|max:50',
            'items.*.unit_price' => 'required|numeric|min:0.01',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.notes' => 'nullable|string|max:255',
            'payments' => 'required|array|min:1',
            'payments.*.payment_method_id' => 'required|exists:payment_methods,id',
            'payments.*.amount' => 'required|numeric|min:0.01',
            'payments.*.received_amount' => 'nullable|numeric|min:0',
            'payments.*.authorization_code' => 'nullable|string|max:50',
            'payments.*.transaction_id' => 'nullable|string|max:100',
            'payments.*.notes' => 'nullable|string|max:255'
        ]);

        // Verificar se o caixa está aberto
        $cashOpening = CashOpening::findOrFail($request->cash_opening_id);
        if ($cashOpening->isClosed()) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível registrar vendas em um caixa fechado.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Calcular totais dos itens
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['unit_price'] * $item['quantity'];
            }

            // Calcular total dos pagamentos
            $totalPayments = array_sum(array_column($request->payments, 'amount'));

            // Verificar se o total dos pagamentos confere com o subtotal
            if (abs($totalPayments - $subtotal) > 0.01) {
                return response()->json([
                    'success' => false,
                    'message' => 'O total dos pagamentos não confere com o valor da venda.'
                ], 422);
            }

            // Gerar número da venda
            $saleNumber = $this->generateSaleNumber();

            // Criar a venda
            $sale = Sale::create([
                'sale_number' => $saleNumber,
                'cash_opening_id' => $request->cash_opening_id,
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'discount_amount' => 0, // Por enquanto sem desconto
                'total_amount' => $subtotal,
                'status' => 'completed',
                'customer_name' => $request->customer_name,
                'customer_document' => $request->customer_document,
                'notes' => $request->notes,
                'sale_date' => now()
            ]);

            // Criar os itens da venda
            foreach ($request->items as $itemData) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_name' => $itemData['product_name'],
                    'product_code' => $itemData['product_code'] ?? null,
                    'unit_price' => $itemData['unit_price'],
                    'quantity' => $itemData['quantity'],
                    'subtotal' => $itemData['unit_price'] * $itemData['quantity'],
                    'notes' => $itemData['notes'] ?? null
                ]);
            }

            // Criar os pagamentos
            foreach ($request->payments as $paymentData) {
                $paymentMethod = PaymentMethod::findOrFail($paymentData['payment_method_id']);
                
                $receivedAmount = $paymentData['received_amount'] ?? $paymentData['amount'];
                $changeAmount = 0;

                // Calcular troco se necessário
                if ($paymentMethod->requires_change && $receivedAmount > $paymentData['amount']) {
                    $changeAmount = $receivedAmount - $paymentData['amount'];
                }

                Payment::create([
                    'sale_id' => $sale->id,
                    'payment_method_id' => $paymentData['payment_method_id'],
                    'amount' => $paymentData['amount'],
                    'received_amount' => $receivedAmount,
                    'change_amount' => $changeAmount,
                    'authorization_code' => $paymentData['authorization_code'] ?? null,
                    'transaction_id' => $paymentData['transaction_id'] ?? null,
                    'notes' => $paymentData['notes'] ?? null
                ]);
            }

            DB::commit();

            // Carregar a venda com relacionamentos para retorno
            $sale->load(['saleItems', 'payments.paymentMethod', 'cashOpening.cashRegister']);

            return response()->json([
                'success' => true,
                'message' => 'Venda registrada com sucesso.',
                'data' => [
                    'id' => $sale->id,
                    'sale_number' => $sale->sale_number,
                    'total_amount' => $sale->total_amount,
                    'status' => $sale->status,
                    'sale_date' => $sale->sale_date,
                    'customer_name' => $sale->customer_name,
                    'items_count' => $sale->saleItems->count(),
                    'payments_count' => $sale->payments->count()
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao registrar a venda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified sale.
     */
    public function show(string $id): JsonResponse
    {
        $sale = Sale::with([
            'user',
            'cashOpening.cashRegister',
            'saleItems',
            'payments.paymentMethod'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $sale->id,
                'sale_number' => $sale->sale_number,
                'cash_register' => $sale->cashOpening->cashRegister->name,
                'user' => $sale->user->name,
                'subtotal' => $sale->subtotal,
                'discount_amount' => $sale->discount_amount,
                'total_amount' => $sale->total_amount,
                'status' => $sale->status,
                'customer_name' => $sale->customer_name,
                'customer_document' => $sale->customer_document,
                'notes' => $sale->notes,
                'sale_date' => $sale->sale_date,
                'items' => $sale->saleItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_name' => $item->product_name,
                        'product_code' => $item->product_code,
                        'unit_price' => $item->unit_price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal,
                        'notes' => $item->notes
                    ];
                }),
                'payments' => $sale->payments->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'payment_method' => $payment->paymentMethod->display_name,
                        'amount' => $payment->amount,
                        'received_amount' => $payment->received_amount,
                        'change_amount' => $payment->change_amount,
                        'authorization_code' => $payment->authorization_code,
                        'transaction_id' => $payment->transaction_id,
                        'notes' => $payment->notes
                    ];
                }),
                'total_paid' => $sale->total_paid,
                'remaining_amount' => $sale->remaining_amount,
                'is_fully_paid' => $sale->isFullyPaid()
            ]
        ]);
    }

    /**
     * Cancel a sale.
     */
    public function cancel(string $id): JsonResponse
    {
        $sale = Sale::with('cashOpening')->findOrFail($id);

        // Verificar se a venda pode ser cancelada
        if ($sale->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Esta venda já foi cancelada.'
            ], 422);
        }

        // Verificar se o caixa ainda está aberto
        if ($sale->cashOpening->isClosed()) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível cancelar vendas de um caixa já fechado.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $sale->update([
                'status' => 'cancelled'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Venda cancelada com sucesso.',
                'data' => [
                    'id' => $sale->id,
                    'sale_number' => $sale->sale_number,
                    'status' => $sale->status
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao cancelar a venda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sales summary for a specific period.
     */
    public function summary(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'cash_opening_id' => 'nullable|exists:cash_openings,id'
        ]);

        $query = Sale::where('status', 'completed');

        if ($request->has('start_date')) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }

        if ($request->has('cash_opening_id')) {
            $query->where('cash_opening_id', $request->cash_opening_id);
        }

        $sales = $query->with(['payments.paymentMethod'])->get();

        // Agrupar por método de pagamento
        $paymentSummary = [];
        foreach ($sales as $sale) {
            foreach ($sale->payments as $payment) {
                $methodName = $payment->paymentMethod->display_name;
                if (!isset($paymentSummary[$methodName])) {
                    $paymentSummary[$methodName] = [
                        'count' => 0,
                        'total' => 0
                    ];
                }
                $paymentSummary[$methodName]['count']++;
                $paymentSummary[$methodName]['total'] += $payment->amount;
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'period' => [
                    'start_date' => $request->start_date ?? 'N/A',
                    'end_date' => $request->end_date ?? 'N/A'
                ],
                'summary' => [
                    'total_sales' => $sales->count(),
                    'total_amount' => $sales->sum('total_amount'),
                    'average_sale' => $sales->count() > 0 ? $sales->sum('total_amount') / $sales->count() : 0,
                    'total_items' => $sales->sum(function ($sale) {
                        return $sale->saleItems->sum('quantity');
                    })
                ],
                'payment_methods' => $paymentSummary,
                'hourly_distribution' => $sales->groupBy(function ($sale) {
                    return $sale->sale_date->format('H');
                })->map(function ($hourSales) {
                    return [
                        'count' => $hourSales->count(),
                        'total' => $hourSales->sum('total_amount')
                    ];
                })
            ]
        ]);
    }

    /**
     * Generate a unique sale number.
     */
    private function generateSaleNumber(): string
    {
        $date = now()->format('Ymd');
        $lastSale = Sale::whereDate('sale_date', now())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastSale ? (int) substr($lastSale->sale_number, -4) + 1 : 1;

        return $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
