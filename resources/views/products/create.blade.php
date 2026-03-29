@extends('layouts.app')

@section('title', 'Novo Produto')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    Novo Produto
                </h1>
                <a href="{{ route('products.products.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>
            </div>

            <form action="{{ route('products.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <!-- Informações Básicas -->
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Informações Básicas
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">
                                                Nome do Produto <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" 
                                                   name="name" 
                                                   value="{{ old('name') }}" 
                                                   required 
                                                   maxlength="255"
                                                   placeholder="Ex: Hambúrguer Tradicional">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="category_id" class="form-label">
                                                Categoria <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                                    id="category_id" 
                                                    name="category_id" 
                                                    required>
                                                <option value="">Selecione...</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" 
                                                            {{ old('category_id', request('category_id')) == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Descrição</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3" 
                                              maxlength="1000"
                                              placeholder="Descrição detalhada do produto...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="sku" class="form-label">SKU</label>
                                            <input type="text" 
                                                   class="form-control @error('sku') is-invalid @enderror" 
                                                   id="sku" 
                                                   name="sku" 
                                                   value="{{ old('sku') }}" 
                                                   maxlength="50"
                                                   placeholder="Ex: HAMB001">
                                            @error('sku')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="barcode" class="form-label">Código de Barras</label>
                                            <input type="text" 
                                                   class="form-control @error('barcode') is-invalid @enderror" 
                                                   id="barcode" 
                                                   name="barcode" 
                                                   value="{{ old('barcode') }}" 
                                                   maxlength="50"
                                                   placeholder="Ex: 7891234567890">
                                            @error('barcode')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="preparation_time" class="form-label">Tempo de Preparo (min)</label>
                                            <input type="number" 
                                                   class="form-control @error('preparation_time') is-invalid @enderror" 
                                                   id="preparation_time" 
                                                   name="preparation_time" 
                                                   value="{{ old('preparation_time', 0) }}" 
                                                   min="0"
                                                   placeholder="0">
                                            @error('preparation_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Preços e Custos -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-currency-dollar me-2"></i>
                                    Preços e Custos
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="sale_price" class="form-label">
                                                Preço de Venda <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">R$</span>
                                                <input type="number" 
                                                       class="form-control @error('sale_price') is-invalid @enderror" 
                                                       id="sale_price" 
                                                       name="sale_price" 
                                                       value="{{ old('sale_price') }}" 
                                                       step="0.01" 
                                                       min="0" 
                                                       required
                                                       placeholder="0,00">
                                            </div>
                                            @error('sale_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="cost_price" class="form-label">Preço de Custo</label>
                                            <div class="input-group">
                                                <span class="input-group-text">R$</span>
                                                <input type="number" 
                                                       class="form-control @error('cost_price') is-invalid @enderror" 
                                                       id="cost_price" 
                                                       name="cost_price" 
                                                       value="{{ old('cost_price') }}" 
                                                       step="0.01" 
                                                       min="0"
                                                       placeholder="0,00">
                                            </div>
                                            @error('cost_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="profit_margin" class="form-label">Margem de Lucro (%)</label>
                                            <div class="input-group">
                                                <input type="number" 
                                                       class="form-control @error('profit_margin') is-invalid @enderror" 
                                                       id="profit_margin" 
                                                       name="profit_margin" 
                                                       value="{{ old('profit_margin') }}" 
                                                       step="0.1" 
                                                       min="0"
                                                       placeholder="0,0">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            @error('profit_margin')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ingredientes -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-list-ul me-2"></i>
                                    Ingredientes/Composição
                                </h5>
                            </div>
                            <div class="card-body">
                                <div id="ingredients-container">
                                    <div class="ingredient-row row mb-3">
                                        <div class="col-md-6">
                                            <select class="form-select ingredient-select" name="ingredients[0][ingredient_id]">
                                                <option value="">Selecione um ingrediente...</option>
                                                @foreach($ingredients as $ingredient)
                                                    <option value="{{ $ingredient->id }}" data-unit="{{ $ingredient->unit }}">
                                                        {{ $ingredient->name }} ({{ $ingredient->unit }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="ingredients[0][quantity]" 
                                                   placeholder="Quantidade" 
                                                   step="0.001" 
                                                   min="0">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="ingredients[0][cost]" 
                                                   placeholder="Custo" 
                                                   step="0.01" 
                                                   min="0">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger remove-ingredient" disabled>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary" id="add-ingredient">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Adicionar Ingrediente
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <!-- Imagem -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-image me-2"></i>
                                    Imagem do Produto
                                </h5>
                            </div>
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <div id="image-preview" class="border rounded p-3 mb-3" style="min-height: 200px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                        <div class="text-muted">
                                            <i class="bi bi-image display-4"></i>
                                            <p class="mt-2">Nenhuma imagem selecionada</p>
                                        </div>
                                    </div>
                                    <input type="file" 
                                           class="form-control @error('image') is-invalid @enderror" 
                                           id="image" 
                                           name="image" 
                                           accept="image/*">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Formatos aceitos: JPG, PNG, GIF. Máximo 2MB.</div>
                                </div>
                            </div>
                        </div>

                        <!-- Configurações -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-gear me-2"></i>
                                    Configurações
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Ordem de Exibição</label>
                                    <input type="number" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" 
                                           name="sort_order" 
                                           value="{{ old('sort_order', 0) }}" 
                                           min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="active" 
                                               name="active" 
                                               value="1" 
                                               {{ old('active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            <strong>Produto Ativo</strong>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="available" 
                                               name="available" 
                                               value="1" 
                                               {{ old('available', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="available">
                                            <strong>Disponível para Venda</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ações -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Salvar Produto
                                    </button>
                                    <a href="{{ route('products.products.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Cancelar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let ingredientIndex = 1;
    
    // Preview da imagem
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('image-preview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px;">`;
            };
            reader.readAsDataURL(file);
        } else {
            preview.innerHTML = `
                <div class="text-muted">
                    <i class="bi bi-image display-4"></i>
                    <p class="mt-2">Nenhuma imagem selecionada</p>
                </div>
            `;
        }
    });
    
    // Adicionar ingrediente
    document.getElementById('add-ingredient').addEventListener('click', function() {
        const container = document.getElementById('ingredients-container');
        const newRow = document.createElement('div');
        newRow.className = 'ingredient-row row mb-3';
        newRow.innerHTML = `
            <div class="col-md-6">
                <select class="form-select ingredient-select" name="ingredients[${ingredientIndex}][ingredient_id]">
                    <option value="">Selecione um ingrediente...</option>
                    @foreach($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}" data-unit="{{ $ingredient->unit }}">
                            {{ $ingredient->name }} ({{ $ingredient->unit }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" 
                       class="form-control" 
                       name="ingredients[${ingredientIndex}][quantity]" 
                       placeholder="Quantidade" 
                       step="0.001" 
                       min="0">
            </div>
            <div class="col-md-2">
                <input type="number" 
                       class="form-control" 
                       name="ingredients[${ingredientIndex}][cost]" 
                       placeholder="Custo" 
                       step="0.01" 
                       min="0">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger remove-ingredient">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
        ingredientIndex++;
        updateRemoveButtons();
    });
    
    // Remover ingrediente
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-ingredient')) {
            e.target.closest('.ingredient-row').remove();
            updateRemoveButtons();
        }
    });
    
    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.ingredient-row');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-ingredient');
            removeBtn.disabled = rows.length === 1;
        });
    }
    
    // Auto-focus no nome
    document.getElementById('name').focus();
});
</script>
@endpush
@endsection