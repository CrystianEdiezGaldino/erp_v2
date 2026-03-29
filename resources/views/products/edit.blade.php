@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Editar Produto: {{ $product->name }}
                    </h5>
                    <div>
                        <a href="{{ route('products.products.show', $product) }}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-eye"></i> Visualizar
                        </a>
                        <a href="{{ route('products.products.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Informações Básicas -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nome do Produto *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Categoria *</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">Selecione uma categoria</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <label for="description" class="form-label">Descrição</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Códigos e Identificação -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label for="sku" class="form-label">SKU</label>
                                <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                       id="sku" name="sku" value="{{ old('sku', $product->sku) }}">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="barcode" class="form-label">Código de Barras</label>
                                <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                                       id="barcode" name="barcode" value="{{ old('barcode', $product->barcode) }}">
                                @error('barcode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="preparation_time" class="form-label">Tempo de Preparo (min)</label>
                                <input type="number" class="form-control @error('preparation_time') is-invalid @enderror" 
                                       id="preparation_time" name="preparation_time" min="0" 
                                       value="{{ old('preparation_time', $product->preparation_time) }}">
                                @error('preparation_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Preços -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label for="sale_price" class="form-label">Preço de Venda *</label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" class="form-control @error('sale_price') is-invalid @enderror" 
                                           id="sale_price" name="sale_price" step="0.01" min="0" 
                                           value="{{ old('sale_price', $product->sale_price) }}" required>
                                </div>
                                @error('sale_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="cost_price" class="form-label">Preço de Custo</label>
                                <div class="input-group">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" class="form-control @error('cost_price') is-invalid @enderror" 
                                           id="cost_price" name="cost_price" step="0.01" min="0" 
                                           value="{{ old('cost_price', $product->cost_price) }}">
                                </div>
                                @error('cost_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="profit_margin" class="form-label">Margem de Lucro (%)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('profit_margin') is-invalid @enderror" 
                                           id="profit_margin" name="profit_margin" step="0.01" min="0" max="100" 
                                           value="{{ old('profit_margin', $product->profit_margin) }}">
                                    <span class="input-group-text">%</span>
                                </div>
                                @error('profit_margin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Ingredientes -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Ingredientes</h6>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addIngredient">
                                    <i class="bi bi-plus"></i> Adicionar Ingrediente
                                </button>
                            </div>
                            <div id="ingredientsList">
                                @foreach($product->compositions as $index => $composition)
                                <div class="ingredient-item border rounded p-3 mb-2">
                                    <div class="row align-items-center">
                                        <div class="col-md-5">
                                            <select class="form-select" name="ingredients[{{ $index }}][ingredient_id]" required>
                                                <option value="">Selecione um ingrediente</option>
                                                @foreach($ingredients as $ingredient)
                                                    <option value="{{ $ingredient->id }}" 
                                                            {{ $composition->ingredient_id == $ingredient->id ? 'selected' : '' }}>
                                                        {{ $ingredient->name }} ({{ $ingredient->unit }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" class="form-control" 
                                                   name="ingredients[{{ $index }}][quantity]" 
                                                   placeholder="Quantidade" step="0.001" min="0" 
                                                   value="{{ $composition->quantity }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" class="form-control" 
                                                   name="ingredients[{{ $index }}][cost]" 
                                                   placeholder="Custo unitário" step="0.01" min="0" 
                                                   value="{{ $composition->cost }}" required>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-ingredient">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i> Atualizar Produto
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="calculateCost()">
                                    <i class="bi bi-calculator"></i> Calcular Custo
                                </button>
                            </div>
                            <a href="{{ route('products.products.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Upload de Imagem -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-image me-2"></i>
                        Imagem do Produto
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($product->image)
                            <img id="imagePreview" src="{{ asset('storage/' . $product->image) }}" 
                                 alt="Imagem do produto" class="img-fluid rounded" style="max-height: 200px;">
                        @else
                            <img id="imagePreview" src="https://via.placeholder.com/200x200?text=Sem+Imagem" 
                                 alt="Sem imagem" class="img-fluid rounded" style="max-height: 200px;">
                        @endif
                    </div>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                           id="image" name="image" accept="image/*" onchange="previewImage(this)">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Formatos aceitos: JPG, PNG, GIF (máx. 2MB)</small>
                </div>
            </div>

            <!-- Configurações -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-gear me-2"></i>
                        Configurações
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">Ordem de Exibição</label>
                        <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                               id="sort_order" name="sort_order" min="0" 
                               value="{{ old('sort_order', $product->sort_order) }}">
                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Produto Ativo
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" 
                               {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_available">
                            Disponível para Venda
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let ingredientIndex = {{ count($product->compositions) }};

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

document.getElementById('addIngredient').addEventListener('click', function() {
    const ingredientsList = document.getElementById('ingredientsList');
    const newIngredient = document.createElement('div');
    newIngredient.className = 'ingredient-item border rounded p-3 mb-2';
    newIngredient.innerHTML = `
        <div class="row align-items-center">
            <div class="col-md-5">
                <select class="form-select" name="ingredients[${ingredientIndex}][ingredient_id]" required>
                    <option value="">Selecione um ingrediente</option>
                    @foreach($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control" name="ingredients[${ingredientIndex}][quantity]" 
                       placeholder="Quantidade" step="0.001" min="0" required>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control" name="ingredients[${ingredientIndex}][cost]" 
                       placeholder="Custo unitário" step="0.01" min="0" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-ingredient">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    ingredientsList.appendChild(newIngredient);
    ingredientIndex++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-ingredient') || e.target.parentElement.classList.contains('remove-ingredient')) {
        const ingredientItem = e.target.closest('.ingredient-item');
        ingredientItem.remove();
    }
});

function calculateCost() {
    const ingredients = document.querySelectorAll('.ingredient-item');
    let totalCost = 0;
    
    ingredients.forEach(function(ingredient) {
        const quantity = parseFloat(ingredient.querySelector('input[name*="[quantity]"]').value) || 0;
        const cost = parseFloat(ingredient.querySelector('input[name*="[cost]"]').value) || 0;
        totalCost += quantity * cost;
    });
    
    document.getElementById('cost_price').value = totalCost.toFixed(2);
    
    // Calcular margem de lucro se preço de venda estiver preenchido
    const salePrice = parseFloat(document.getElementById('sale_price').value) || 0;
    if (salePrice > 0 && totalCost > 0) {
        const margin = ((salePrice - totalCost) / salePrice) * 100;
        document.getElementById('profit_margin').value = margin.toFixed(2);
    }
}
</script>
@endsection