<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\InventoryAdjustment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    /**
     * Adicionar estoque de ingrediente
     */
    public function addStock(int $ingredientId, float $quantity, float $unitCost, string $reason, ?string $notes = null, ?int $userId = null): StockMovement
    {
        return DB::transaction(function () use ($ingredientId, $quantity, $unitCost, $reason, $notes, $userId) {
            $ingredient = Ingredient::findOrFail($ingredientId);
            $stockBefore = $ingredient->current_stock;
            $stockAfter = $stockBefore + $quantity;
            $totalCost = $quantity * $unitCost;

            // Criar movimento de estoque
            $movement = StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => StockMovement::TYPE_IN,
                'reason' => $reason,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'total_cost' => $totalCost,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'user_id' => $userId ?? Auth::id(),
                'notes' => $notes
            ]);

            // Atualizar estoque do ingrediente
            $ingredient->update([
                'current_stock' => $stockAfter,
                'cost_per_unit' => $unitCost
            ]);

            return $movement;
        });
    }

    /**
     * Remover estoque de ingrediente
     */
    public function removeStock(int $ingredientId, float $quantity, string $reason, ?string $notes = null, ?int $userId = null, ?int $saleId = null): StockMovement
    {
        return DB::transaction(function () use ($ingredientId, $quantity, $reason, $notes, $userId, $saleId) {
            $ingredient = Ingredient::findOrFail($ingredientId);
            
            if ($ingredient->current_stock < $quantity) {
                throw new \Exception('Quantidade insuficiente em estoque. Disponível: ' . $ingredient->current_stock . ' ' . $ingredient->unit);
            }

            $stockBefore = $ingredient->current_stock;
            $stockAfter = $stockBefore - $quantity;
            $totalCost = $quantity * $ingredient->cost_per_unit;

            // Criar movimento de estoque
            $movement = StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => StockMovement::TYPE_OUT,
                'reason' => $reason,
                'quantity' => $quantity,
                'unit_cost' => $ingredient->cost_per_unit,
                'total_cost' => $totalCost,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'user_id' => $userId ?? Auth::id(),
                'sale_id' => $saleId,
                'notes' => $notes
            ]);

            // Atualizar estoque do ingrediente
            $ingredient->update(['current_stock' => $stockAfter]);

            return $movement;
        });
    }

    /**
     * Ajustar estoque de ingrediente
     */
    public function adjustStock(int $ingredientId, float $newQuantity, string $reason, ?string $notes = null, ?int $userId = null): InventoryAdjustment
    {
        return DB::transaction(function () use ($ingredientId, $newQuantity, $reason, $notes, $userId) {
            $ingredient = Ingredient::findOrFail($ingredientId);
            $quantityBefore = $ingredient->current_stock;
            $quantityAfter = $newQuantity;
            $difference = $quantityAfter - $quantityBefore;
            $type = $difference >= 0 ? InventoryAdjustment::TYPE_INCREASE : InventoryAdjustment::TYPE_DECREASE;
            $totalImpact = abs($difference) * $ingredient->cost_per_unit;

            // Criar ajuste de inventário
            $adjustment = InventoryAdjustment::create([
                'ingredient_id' => $ingredient->id,
                'type' => $type,
                'reason' => $reason,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'difference' => $difference,
                'unit_cost' => $ingredient->cost_per_unit,
                'total_impact' => $totalImpact,
                'user_id' => $userId ?? Auth::id(),
                'notes' => $notes
            ]);

            // Atualizar estoque do ingrediente
            $ingredient->update(['current_stock' => $quantityAfter]);

            return $adjustment;
        });
    }

    /**
     * Consumir ingredientes para produção de produto
     */
    public function consumeIngredientsForProduction(int $productId, int $quantity = 1, ?int $saleId = null): array
    {
        $product = Product::with('compositions.ingredient')->findOrFail($productId);
        $movements = [];

        if (!$product->canBeProduced($quantity)) {
            throw new \Exception('Não há ingredientes suficientes para produzir ' . $quantity . ' unidade(s) do produto ' . $product->name);
        }

        DB::transaction(function () use ($product, $quantity, $saleId, &$movements) {
            foreach ($product->compositions as $composition) {
                $requiredQuantity = $composition->quantity * $quantity;
                
                $movement = $this->removeStock(
                    $composition->ingredient_id,
                    $requiredQuantity,
                    StockMovement::REASON_PRODUCTION,
                    "Produção de {$quantity} unidade(s) do produto {$product->name}",
                    Auth::id(),
                    $saleId
                );

                $movements[] = $movement;
            }
        });

        return $movements;
    }

    /**
     * Verificar ingredientes com estoque baixo
     */
    public function getLowStockIngredients(): \Illuminate\Database\Eloquent\Collection
    {
        return Ingredient::lowStock()->with('supplier')->get();
    }

    /**
     * Verificar ingredientes próximos ao vencimento
     */
    public function getExpiringSoonIngredients(int $days = 7): \Illuminate\Database\Eloquent\Collection
    {
        return Ingredient::expiringSoon($days)->with('supplier')->get();
    }

    /**
     * Calcular valor total do estoque
     */
    public function getTotalStockValue(): float
    {
        return Ingredient::all()->sum(function ($ingredient) {
            return $ingredient->current_stock * $ingredient->cost_per_unit;
        });
    }

    /**
     * Obter relatório de movimentações por período
     */
    public function getMovementReport(\DateTime $startDate, \DateTime $endDate, ?int $ingredientId = null): array
    {
        $query = StockMovement::with(['ingredient', 'user'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($ingredientId) {
            $query->where('ingredient_id', $ingredientId);
        }

        $movements = $query->orderBy('created_at', 'desc')->get();

        $totalIn = $movements->where('type', StockMovement::TYPE_IN)->sum('total_cost');
        $totalOut = $movements->where('type', StockMovement::TYPE_OUT)->sum('total_cost');

        return [
            'movements' => $movements,
            'summary' => [
                'total_movements' => $movements->count(),
                'total_in' => $totalIn,
                'total_out' => $totalOut,
                'net_movement' => $totalIn - $totalOut
            ]
        ];
    }

    /**
     * Verificar se um produto pode ser produzido
     */
    public function canProduceProduct(int $productId, int $quantity = 1): bool
    {
        $product = Product::with('compositions.ingredient')->findOrFail($productId);
        return $product->canBeProduced($quantity);
    }

    /**
     * Obter ingredientes necessários para produção
     */
    public function getRequiredIngredientsForProduction(int $productId, int $quantity = 1): array
    {
        $product = Product::with('compositions.ingredient')->findOrFail($productId);
        $required = [];

        foreach ($product->compositions as $composition) {
            $requiredQuantity = $composition->quantity * $quantity;
            $available = $composition->ingredient->current_stock;
            
            $required[] = [
                'ingredient' => $composition->ingredient,
                'required_quantity' => $requiredQuantity,
                'available_quantity' => $available,
                'sufficient' => $available >= $requiredQuantity,
                'missing_quantity' => max(0, $requiredQuantity - $available)
            ];
        }

        return $required;
    }

    /**
     * Processar entrada de estoque por compra
     */
    public function processPurchase(array $items, ?string $notes = null): array
    {
        $movements = [];

        DB::transaction(function () use ($items, $notes, &$movements) {
            foreach ($items as $item) {
                $movement = $this->addStock(
                    $item['ingredient_id'],
                    $item['quantity'],
                    $item['unit_cost'],
                    StockMovement::REASON_PURCHASE,
                    $notes
                );

                $movements[] = $movement;
            }
        });

        return $movements;
    }
}