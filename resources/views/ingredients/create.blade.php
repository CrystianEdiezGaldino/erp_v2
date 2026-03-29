@extends('layouts.app')

@section('title', 'Novo Ingrediente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="bi bi-basket me-2"></i>
            Novo Ingrediente
        </h4>
        <a href="{{ route('ingredients.ingredients.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <form action="{{ route('ingredients.ingredients.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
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
                                           id="name" name="name" value="{{ old('name') }}" required>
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
                                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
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
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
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
                                        <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Quilograma (kg)</option>
                                        <option value="g" {{ old('unit') == 'g' ? 'selected' : '' }}>Grama (g)</option>
                                        <option value="l" {{ old('unit') == 'l' ? 'selected' : '' }}>Litro (l)</option>
                                        <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Mililitro (ml)</option>
                                        <option value="un" {{ old('unit') == 'un' ? 'selected' : '' }}>Unidade (un)</option>
                                        <option value="pct" {{ old('unit') == 'pct' ? 'selected' : '' }}>Pacote (pct)</option>
                                        <option value="cx" {{ old('unit') == 'cx' ? 'selected' : '' }}>Caixa (cx)</option>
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
                                               value="{{ old('cost_per_unit') }}" 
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
                                           value="{{ old('minimum_stock') }}" 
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
                                           value="{{ old('current_stock', 0) }}" 
                                           step="0.001" min="0">
                                    @error('current_stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expiry_date" class="form-label">Data de Validade</label>
                                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                           id="expiry_date" name="expiry_date" 
                                           value="{{ old('expiry_date') }}">
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                                <i class="bi bi-image display-4 text-muted"></i>
                                <p class="text-muted mt-2">Nenhuma imagem selecionada</p>
                            </div>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*" onchange="previewImage(this)">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Formatos aceitos: JPG, PNG, GIF (máx. 2MB)</small>
                        </div>
                    </div>
                </div>

                <!-- Configurações -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Configurações</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Ordem de Exibição</label>
                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                   id="sort_order" name="sort_order" 
                                   value="{{ old('sort_order', 0) }}" min="0">
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Ingrediente ativo
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Ações -->
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Salvar Ingrediente
                            </button>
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
        preview.innerHTML = `
            <i class="bi bi-image display-4 text-muted"></i>
            <p class="text-muted mt-2">Nenhuma imagem selecionada</p>
        `;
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