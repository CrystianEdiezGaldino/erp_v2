<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductComposition;
use App\Models\Ingredient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    /**
     * Criar produto com composições
     */
    public function createProduct(array $productData, array $compositions = []): Product
    {
        return DB::transaction(function () use ($productData, $compositions) {
            $product = Product::create($productData);

            if (!empty($compositions)) {
                $this->updateProductCompositions($product, $compositions);
            }

            return $product->load('compositions.ingredient');
        });
    }

    /**
     * Atualizar produto com composições
     */
    public function updateProduct(Product $product, array $productData, array $compositions = []): Product
    {
        return DB::transaction(function () use ($product, $productData, $compositions) {
            // Atualizar dados do produto
            $product->update($productData);

            // Atualizar composições se fornecidas
            if (!empty($compositions)) {
                $this->updateProductCompositions($product, $compositions);
            }

            return $product->load('compositions.ingredient');
        });
    }

    /**
     * Atualizar composições do produto
     */
    public function updateProductCompositions(Product $product, array $compositions): void
    {
        DB::transaction(function () use ($product, $compositions) {
            // Remover composições existentes
            $product->compositions()->delete();

            // Adicionar novas composições
            foreach ($compositions as $composition) {
                $ingredient = Ingredient::findOrFail($composition['ingredient_id']);
                
                ProductComposition::create([
                    'product_id' => $product->id,
                    'ingredient_id' => $composition['ingredient_id'],
                    'quantity' => $composition['quantity'],
                    'cost' => $composition['quantity'] * $ingredient->cost_per_unit
                ]);
            }

            // Recalcular custo do produto
            $this->calculateProductCost($product);
        });
    }

    /**
     * Calcular custo do produto baseado nas composições
     */
    public function calculateProductCost(Product $product): float
    {
        $totalCost = $product->compositions()->sum(DB::raw('quantity * cost'));
        
        $product->update(['cost_price' => $totalCost]);
        
        // Recalcular margem de lucro se preço de venda estiver definido
        if ($product->sale_price > 0) {
            $this->updateProfitMargin($product);
        }

        return $totalCost;
    }

    /**
     * Atualizar margem de lucro do produto
     */
    public function updateProfitMargin(Product $product): float
    {
        if ($product->cost_price > 0 && $product->sale_price > 0) {
            $profitMargin = (($product->sale_price - $product->cost_price) / $product->cost_price) * 100;
            $product->update(['profit_margin' => $profitMargin]);
            return $profitMargin;
        }

        return 0;
    }

    /**
     * Calcular preço de venda baseado na margem desejada
     */
    public function calculateSalePrice(Product $product, float $desiredMargin): float
    {
        if ($product->cost_price > 0) {
            $salePrice = $product->cost_price * (1 + ($desiredMargin / 100));
            $product->update([
                'sale_price' => $salePrice,
                'profit_margin' => $desiredMargin
            ]);
            return $salePrice;
        }

        return 0;
    }

    /**
     * Verificar se produto pode ser produzido
     */
    public function canProduceProduct(Product $product, int $quantity = 1): array
    {
        $product->load('compositions.ingredient');
        $canProduce = true;
        $missingIngredients = [];

        foreach ($product->compositions as $composition) {
            $requiredQuantity = $composition->quantity * $quantity;
            $availableQuantity = $composition->ingredient->current_stock;

            if ($availableQuantity < $requiredQuantity) {
                $canProduce = false;
                $missingIngredients[] = [
                    'ingredient' => $composition->ingredient->name,
                    'required' => $requiredQuantity,
                    'available' => $availableQuantity,
                    'missing' => $requiredQuantity - $availableQuantity,
                    'unit' => $composition->ingredient->unit
                ];
            }
        }

        return [
            'can_produce' => $canProduce,
            'missing_ingredients' => $missingIngredients
        ];
    }

    /**
     * Obter produtos com baixo estoque de ingredientes
     */
    public function getProductsWithLowStockIngredients(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::whereHas('compositions.ingredient', function ($query) {
            $query->whereRaw('current_stock <= minimum_stock');
        })->with(['compositions.ingredient' => function ($query) {
            $query->whereRaw('current_stock <= minimum_stock');
        }])->get();
    }

    /**
     * Duplicar produto
     */
    public function duplicateProduct(Product $originalProduct, string $newName): Product
    {
        return DB::transaction(function () use ($originalProduct, $newName) {
            $originalProduct->load('compositions');

            // Criar novo produto
            $newProduct = Product::create([
                'name' => $newName,
                'description' => $originalProduct->description,
                'category_id' => $originalProduct->category_id,
                'sale_price' => $originalProduct->sale_price,
                'cost_price' => $originalProduct->cost_price,
                'profit_margin' => $originalProduct->profit_margin,
                'preparation_time' => $originalProduct->preparation_time,
                'available' => false, // Novo produto inicia como indisponível
                'active' => true,
                'sort_order' => $originalProduct->sort_order
            ]);

            // Duplicar composições
            foreach ($originalProduct->compositions as $composition) {
                ProductComposition::create([
                    'product_id' => $newProduct->id,
                    'ingredient_id' => $composition->ingredient_id,
                    'quantity' => $composition->quantity,
                    'cost' => $composition->cost
                ]);
            }

            return $newProduct->load('compositions.ingredient');
        });
    }

    /**
     * Upload de imagem do produto
     */
    public function uploadProductImage(Product $product, $imageFile): string
    {
        // Remover imagem anterior se existir
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Fazer upload da nova imagem
        $imagePath = $imageFile->store('products', 'public');
        
        $product->update(['image' => $imagePath]);

        return $imagePath;
    }

    /**
     * Remover imagem do produto
     */
    public function removeProductImage(Product $product): void
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
            $product->update(['image' => null]);
        }
    }

    /**
     * Obter produtos por categoria
     */
    public function getProductsByCategory(int $categoryId, bool $activeOnly = true): \Illuminate\Database\Eloquent\Collection
    {
        $query = Product::where('category_id', $categoryId);

        if ($activeOnly) {
            $query->active();
        }

        return $query->ordered()->get();
    }

    /**
     * Obter produtos disponíveis para venda
     */
    public function getAvailableProducts(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::active()->available()->ordered()->get();
    }

    /**
     * Atualizar custos de todos os produtos
     */
    public function updateAllProductsCosts(): int
    {
        $products = Product::with('compositions')->get();
        $updatedCount = 0;

        foreach ($products as $product) {
            if ($product->compositions->count() > 0) {
                $this->calculateProductCost($product);
                $updatedCount++;
            }
        }

        return $updatedCount;
    }

    /**
     * Obter relatório de produtos
     */
    public function getProductsReport(): array
    {
        $totalProducts = Product::count();
        $activeProducts = Product::active()->count();
        $availableProducts = Product::available()->count();
        $productsWithCompositions = Product::has('compositions')->count();
        $productsWithoutCompositions = Product::doesntHave('compositions')->count();

        $averageSalePrice = Product::active()->avg('sale_price');
        $averageCostPrice = Product::active()->avg('cost_price');
        $averageProfitMargin = Product::active()->avg('profit_margin');

        return [
            'totals' => [
                'total_products' => $totalProducts,
                'active_products' => $activeProducts,
                'available_products' => $availableProducts,
                'products_with_compositions' => $productsWithCompositions,
                'products_without_compositions' => $productsWithoutCompositions
            ],
            'averages' => [
                'average_sale_price' => round($averageSalePrice, 2),
                'average_cost_price' => round($averageCostPrice, 2),
                'average_profit_margin' => round($averageProfitMargin, 2)
            ]
        ];
    }
}