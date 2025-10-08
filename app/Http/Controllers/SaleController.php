<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\CashOpening;
use App\Models\PaymentMethod;
use App\Models\StockMovement;
use App\Models\Ingredient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class SaleController extends Controller
{
    /**
     * Display the POS interface
     */
    public function index()
    {
        return view('sales.index');
    }

    /**
     * Search products for POS
     */
    public function searchProducts(Request $request)
    {
        $query = $request->input('query', '');
        
        $productsQuery = Product::where('active', true)
            ->where('available', true)
            ->with(['category', 'compositions.ingredient']);
        
        if ($query) {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('barcode', $query)
                  ->orWhere('sku', $query);
            });
        }
        
        $products = $productsQuery
            ->limit($query ? 10 : 50)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->barcode ?? $product->sku,
                    'price' => $product->sale_price,
                    'stock' => $product->can_be_produced ? 'Disponível' : 'Sem estoque',
                    'category' => $product->category->name ?? 'Sem categoria',
                    'has_ingredients' => $product->compositions->count() > 0
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get active payment methods
     */
    public function getPaymentMethods()
    {
        $methods = PaymentMethod::where('active', true)
            ->orderBy('display_name')
            ->get()
            ->map(function ($method) {
                return [
                    'id' => $method->id,
                    'name' => $method->name,
                    'display_name' => $method->display_name,
                    'requires_change' => in_array($method->name, ['cash', 'money']),
                    'requires_authorization' => in_array($method->name, ['credit', 'debit'])
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $methods
        ]);
    }

    /**
     * Store a new sale
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string',
            'items.*.product_code' => 'nullable|string',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.subtotal' => 'required|numeric|min:0',
            'payments' => 'required|array|min:1',
            'payments.*.method_id' => 'required|exists:payment_methods,id',
            'payments.*.amount' => 'required|numeric|min:0.01',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'customer_name' => 'nullable|string',
            'customer_document' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();
        
        try {
            // Verificar se há caixa aberto
            $currentOpening = CashOpening::whereDoesntHave('cashClosing')
                ->whereDate('opened_at', Carbon::today())
                ->first();

            if (!$currentOpening) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum caixa está aberto. Por favor, abra um caixa antes de realizar vendas.'
                ], 400);
            }

            // Gerar número da venda
            $saleNumber = $this->generateSaleNumber();

            // Calcular subtotal
            $subtotal = collect($request->items)->sum('subtotal');

            // Criar venda
            $sale = Sale::create([
                'sale_number' => $saleNumber,
                'cash_opening_id' => $currentOpening->id,
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'discount_amount' => $request->discount_amount ?? 0,
                'total_amount' => $request->total_amount,
                'status' => 'completed',
                'customer_name' => $request->customer_name,
                'customer_document' => $request->customer_document,
                'notes' => $request->notes,
                'sale_date' => now(),
            ]);

            // Adicionar itens da venda e descontar ingredientes do estoque
            foreach ($request->items as $item) {
                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_name' => $item['product_name'],
                    'product_code' => $item['product_code'] ?? null,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Descontar ingredientes do estoque se produto tiver ID
                if (isset($item['id'])) {
                    $this->deductStockForProduct($item['id'], $item['quantity'], $sale->id);
                }
            }

            // Adicionar pagamentos
            foreach ($request->payments as $payment) {
                Payment::create([
                    'sale_id' => $sale->id,
                    'payment_method_id' => $payment['method_id'],
                    'amount' => $payment['amount'],
                    'received_amount' => $payment['received_amount'] ?? $payment['amount'],
                    'change_amount' => $payment['change_amount'] ?? 0,
                    'authorization_code' => $payment['authorization_code'] ?? null,
                    'payment_date' => now(),
                    'status' => 'approved',
                ]);
            }

            DB::commit();

            // Carregar relacionamentos
            $sale->load(['saleItems', 'payments.paymentMethod', 'user']);

            return response()->json([
                'success' => true,
                'message' => 'Venda finalizada com sucesso!',
                'data' => [
                    'sale' => $sale,
                    'sale_number' => $saleNumber,
                    'total_amount' => $sale->total_amount,
                    'total_paid' => $sale->payments->sum('amount'),
                    'total_change' => $sale->payments->sum('change_amount'),
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao finalizar venda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sale details
     */
    public function show($id)
    {
        $sale = Sale::with(['saleItems', 'payments.paymentMethod', 'user', 'cashOpening'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $sale
        ]);
    }

    /**
     * Get sales history
     */
    public function history(Request $request)
    {
        $query = Sale::with(['user', 'payments'])
            ->orderBy('sale_date', 'desc');

        // Filtros
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sale_number', 'LIKE', "%{$search}%")
                  ->orWhere('customer_name', 'LIKE', "%{$search}%")
                  ->orWhere('customer_document', 'LIKE', "%{$search}%");
            });
        }

        $sales = $query->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $sales
        ]);
    }

    /**
     * Cancel a sale
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        DB::beginTransaction();
        
        try {
            $sale = Sale::findOrFail($id);

            // Verificar se pode cancelar
            if ($sale->status === 'cancelled') {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta venda já foi cancelada'
                ], 400);
            }

            // Atualizar status
            $sale->update([
                'status' => 'cancelled',
                'notes' => ($sale->notes ? $sale->notes . "\n\n" : '') . 
                          "CANCELADA EM: " . now()->format('d/m/Y H:i') . 
                          "\nMOTIVO: " . $request->reason .
                          "\nUSUÁRIO: " . Auth::user()->name
            ]);

            // Cancelar pagamentos
            $sale->payments()->update(['status' => 'cancelled']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Venda cancelada com sucesso'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao cancelar venda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate receipt/ticket for printing
     */
    public function generateReceipt($id)
    {
        $sale = Sale::with(['saleItems', 'payments.paymentMethod', 'user', 'cashOpening'])
            ->findOrFail($id);

        return view('sales.receipt', compact('sale'));
    }

    /**
     * Generate PDF receipt
     */
    public function generateReceiptPdf($id)
    {
        try {
            $sale = Sale::with(['saleItems', 'payments.paymentMethod', 'user', 'cashOpening'])
                ->findOrFail($id);

            // Gerar PDF usando a view
            $pdf = PDF::loadView('sales.receipt-pdf', compact('sale'))
                ->setPaper([0, 0, 226.77, 841.89], 'portrait') // 80mm de largura
                ->setOption('margin-top', 0)
                ->setOption('margin-right', 0)
                ->setOption('margin-bottom', 0)
                ->setOption('margin-left', 0)
                ->setOption('dpi', 150);

            return $pdf->download("cupom-venda-{$sale->sale_number}.pdf");
            
        } catch (\Exception $e) {
            // Log do erro
            \Log::error('Erro ao gerar PDF da venda ' . $id . ': ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Retornar erro em JSON se for AJAX, ou redirecionar
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao gerar PDF: ' . $e->getMessage()
                ], 500);
            }
            
            // Fallback: mostrar erro e sugerir impressão normal
            return back()->with('error', 'Erro ao gerar PDF. Erro: ' . $e->getMessage());
        }
    }

    /**
     * Get daily sales summary
     */
    public function dailySummary()
    {
        $today = Carbon::today();

        $summary = [
            'total_sales' => Sale::whereDate('sale_date', $today)
                ->where('status', 'completed')
                ->count(),
            'total_amount' => Sale::whereDate('sale_date', $today)
                ->where('status', 'completed')
                ->sum('total_amount'),
            'total_discount' => Sale::whereDate('sale_date', $today)
                ->where('status', 'completed')
                ->sum('discount_amount'),
            'average_ticket' => Sale::whereDate('sale_date', $today)
                ->where('status', 'completed')
                ->avg('total_amount'),
            'cancelled_sales' => Sale::whereDate('sale_date', $today)
                ->where('status', 'cancelled')
                ->count(),
            'payment_methods' => Payment::whereHas('sale', function ($query) use ($today) {
                    $query->whereDate('sale_date', $today)
                          ->where('status', 'completed');
                })
                ->with('paymentMethod')
                ->get()
                ->groupBy('payment_method_id')
                ->map(function ($payments, $methodId) {
                    return [
                        'method' => $payments->first()->paymentMethod->display_name,
                        'count' => $payments->count(),
                        'total' => $payments->sum('amount')
                    ];
                })
                ->values()
        ];

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    /**
     * Generate unique sale number
     */
    private function generateSaleNumber()
    {
        $date = now()->format('Ymd');
        $lastSale = Sale::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastSale ? (intval(substr($lastSale->sale_number, -4)) + 1) : 1;

        return $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Deduct ingredients from stock when product is sold
     */
    private function deductStockForProduct($productId, $quantity, $saleId)
    {
        $product = Product::with('compositions.ingredient')->find($productId);
        
        if (!$product || $product->compositions->count() === 0) {
            return; // Produto não tem composição, não desconta estoque
        }

        // Para cada ingrediente na composição do produto
        foreach ($product->compositions as $composition) {
            $ingredient = $composition->ingredient;
            $quantityToDeduct = $composition->quantity * $quantity; // Quantidade do ingrediente * quantidade vendida
            
            // Verificar se há estoque suficiente
            if ($ingredient->current_stock < $quantityToDeduct) {
                // Log de aviso, mas continua a venda (pode ser configurado para bloquear)
                \Log::warning("Estoque insuficiente para ingrediente {$ingredient->name}. Necessário: {$quantityToDeduct}, Disponível: {$ingredient->current_stock}");
            }
            
            // Descontar do estoque
            $previousStock = $ingredient->current_stock;
            $ingredient->current_stock -= $quantityToDeduct;
            $ingredient->save();
            
            // Registrar movimentação de estoque
            StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'user_id' => Auth::id(),
                'type' => 'out', // Saída
                'reason' => 'sale', // Motivo: venda
                'quantity' => $quantityToDeduct,
                'stock_before' => $previousStock,
                'stock_after' => $ingredient->current_stock,
                'unit_cost' => $ingredient->cost_per_unit,
                'total_cost' => $quantityToDeduct * $ingredient->cost_per_unit,
                'sale_id' => $saleId,
                'notes' => "Venda de produto: {$product->name} (Qtd vendida: {$quantity} un) - Ingrediente usado: {$quantityToDeduct} {$ingredient->unit}",
            ]);
        }
    }
}

