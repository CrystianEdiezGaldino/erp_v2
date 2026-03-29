@extends('layouts.app')

@section('title', 'Editar Ingrediente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="bi bi-basket me-2"></i>
            Editar Ingrediente: {{ $ingredient->name }}
        </h4>
        <div>
            <a href="{{ route('ingredients.ingredients.show', $ingredient) }}" class="btn btn-outline-info me-2">
                <i class="bi bi-eye"></i> Visualizar
            </a>
            <a href="{{ route('ingredients.ingredients.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <form action="{{ route('ingredients.ingredients.update', $ingredient) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <!-- Formulário Principal -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informações Básicas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nome *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $ingredient->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="supplier_id" class="form-label">Fornecedor</label>
                                    <select class="form-select @error('supplier_id') is-invalid @enderror" 
                                            id="supplier_id" name="supplier_id">
                                        <option value="">Selecione um fornecedor</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" 
                                                {{ old('supplier_id', $ingredient->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Descrição</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $ingredient->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="unit" class="form-label">Unidade de Medida *</label>
                                    <select class="form-select @error('unit') is-invalid @enderror" 
                                            id="unit" name="unit" required>
                                        <option value="">Selecione</option>
                                        <option value="kg" {{ old('unit', $ingredient->unit) == 'kg' ? 'selected' : '' }}>Quilograma (kg)</option>
                                        <option value="g" {{ old('unit', $ingredient->unit) == 'g' ? 'selected' : '' }}>Grama (g)</option>
                                        <option value="l" {{ old('unit', $ingredient->unit) == 'l' ? 'selected' : '' }}>Litro (l)</option>
                                        <option value="ml" {{ old('unit', $ingredient->unit) == 'ml' ? 'selected' : '' }}>Mililitro (ml)</option>
                                        <option value="un" {{ old('unit', $ingredient->unit) == 'un' ? 'selected' : '' }}>Unidade (un)</option>
                                        <option value="pct" {{ old('unit', $ingredient->unit) == 'pct' ? 'selected' : '' }}>Pacote (pct)</option>
                                        <option value="cx" {{ old('unit', $ingredient->unit) == 'cx' ? 'selected' : '' }}>Caixa (cx)</option>
                                    </select>
                                    @error('unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="cost_per_unit" class="form-label">Custo por Unidade *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="number" class="form-control @error('cost_per_unit') is-invalid @enderror" 
                                               id="cost_per_unit" name="cost_per_unit" 
                                               value="{{ old('cost_per_unit', $ingredient->cost_per_unit) }}" 
                                               step="0.01" min="0" required>
                                    </div>
                                    @error('cost_per_unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="minimum_stock" class="form-label">Estoque Mínimo *</label>
                                    <input type="number" class="form-control @error('minimum_stock') is-invalid @enderror" 
                                           id="minimum_stock" name="minimum_stock" 
                                           value="{{ old('minimum_stock', $ingredient->minimum_stock) }}" 
                                           step="0.001" min="0" required>
                                    @error('minimum_stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="current_stock" class="form-label">Estoque Atual</label>
                                    <input type="number" class="form-control @error('current_stock') is-invalid @enderror" 
                                           id="current_stock" name="current_stock" 
                                           value="{{ old('current_stock', $ingredient->current_stock) }}" 
                                           step="0.001" min="0">
                                    @error('current_stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Para ajustes de estoque, use o módulo de controle de estoque.
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expiry_date" class="form-label">Data de Validade</label>
                                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                           id="expiry_date" name="expiry_date" 
                                           value="{{ old('expiry_date', $ingredient->expiry_date ? $ingredient->expiry_date->format('Y-m-d') : '') }}">
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Histórico de Movimentações -->
                @if($ingredient->stockMovements && $ingredient->stockMovements->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Últimas Movimentações de Estoque</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Tipo</th>
                                        <th>Quantidade</th>
                                        <th>Motivo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ingredient->stockMovements->take(5) as $movement)
                                    <tr>
                                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $movement->type === 'in' ? 'success' : 'danger' }}">
                                                {{ $movement->type === 'in' ? 'Entrada' : 'Saída' }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $movement->type === 'in' ? '+' : '-' }}{{ number_format($movement->quantity, 3, ',', '.') }} {{ $ingredient->unit }}
                                        </td>
                                        <td>{{ $movement->reason ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            <a href="{{ route('stock.movements', ['ingredient_id' => $ingredient->id]) }}" class="btn btn-sm btn-outline-primary">
                                Ver Todas as Movimentações
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Upload de Imagem -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Imagem do Ingrediente</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div id="image-preview" class="border rounded p-3 mb-3" style="min-height: 200px; background-color: #f8f9fa;">
                                @if($ingredient->image)
                                    <img src="{{ asset('storage/' . $ingredient->image) }}" class="img-fluid rounded" style="max-height: 200px;">
                                @else
                                    <i class="bi bi-image display-4 text-muted"></i>
                                    <p class="text-muted mt-2">Nenhuma imagem</p>
                                @endif
                            </div>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Formatos aceitos: JPG, PNG, GIF (máx. 2MB)</small>
                            @if($ingredient->image)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="form-check-label text-danger" for="remove_image">
                                        Remover imagem atual
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Configurações -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Configurações</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Ordem de Exibição</label>
                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                   id="sort_order" name="sort_order" 
                                   value="{{ old('sort_order', $ingredient->sort_order) }}" min="0">
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', $ingredient->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Ingrediente ativo
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Estatísticas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h6 class="text-muted mb-1">Produtos</h6>
                                    <h4 class="mb-0">{{ $ingredient->productCompositions->count() }}</h4>
                                </div>
                            </div>
                            <div class="col-6">
                                <h6 class="text-muted mb-1">Valor Total</h6>
                                <h4 class="mb-0">R$ {{ number_format($ingredient->current_stock * $ingredient->cost_per_unit, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ações -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Atualizar Ingrediente
                            </button>
                            <a href="{{ route('ingredients.ingredients.show', $ingredient) }}" class="btn btn-outline-info">
                                <i class="bi bi-eye"></i> Visualizar
                            </a>
                            <a href="{{ route('ingredients.ingredients.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg"></i> Cancelar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px;">`;
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        @if($ingredient->image)
            preview.innerHTML = `<img src="{{ asset('storage/' . $ingredient->image) }}" class="img-fluid rounded" style="max-height: 200px;">`;
        @else
            preview.innerHTML = `
                <i class="bi bi-image display-4 text-muted"></i>
                <p class="text-muted mt-2">Nenhuma imagem</p>
            `;
        @endif
    }
}

// Formatação automática de valores monetários
document.getElementById('cost_per_unit').addEventListener('input', function(e) {
    let value = e.target.value;
    if (value && !isNaN(value)) {
        e.target.value = parseFloat(value).toFixed(2);
    }
});
</script>
@endsection