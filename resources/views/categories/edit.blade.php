@extends('layouts.app')

@section('title', 'Editar Categoria')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="bi bi-pencil me-2"></i>
                    Editar Categoria
                </h1>
                <div class="btn-group">
                    <a href="{{ route('products.categories.show', $category) }}" class="btn btn-outline-info">
                        <i class="bi bi-eye me-1"></i>
                        Visualizar
                    </a>
                    <a href="{{ route('products.categories.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-tags me-2"></i>
                                Informações da Categoria
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('products.categories.update', $category) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">
                                                Nome <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" 
                                                   name="name" 
                                                   value="{{ old('name', $category->name) }}" 
                                                   required 
                                                   maxlength="100"
                                                   placeholder="Ex: Bebidas, Lanches, Doces...">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">Ordem de Exibição</label>
                                            <input type="number" 
                                                   class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" 
                                                   name="sort_order" 
                                                   value="{{ old('sort_order', $category->sort_order) }}" 
                                                   min="0"
                                                   placeholder="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Menor número aparece primeiro</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Descrição</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3" 
                                              maxlength="500"
                                              placeholder="Descrição opcional da categoria...">{{ old('description', $category->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Máximo 500 caracteres</div>
                                </div>

                                <div class="mb-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="active" 
                                               name="active" 
                                               value="1" 
                                               {{ old('active', $category->active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            <strong>Categoria Ativa</strong>
                                        </label>
                                        <div class="form-text">Categorias inativas não aparecem na seleção de produtos</div>
                                    </div>
                                </div>

                                <!-- Informações adicionais -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">
                                                    <i class="bi bi-box me-1"></i>
                                                    Produtos Vinculados
                                                </h6>
                                                <p class="card-text mb-0">
                                                    <span class="badge bg-info fs-6">{{ $category->products_count ?? 0 }}</span>
                                                    produtos nesta categoria
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">
                                                    <i class="bi bi-clock me-1"></i>
                                                    Última Atualização
                                                </h6>
                                                <p class="card-text mb-0">
                                                    {{ $category->updated_at->format('d/m/Y H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('products.categories.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Atualizar Categoria
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus no campo nome
    document.getElementById('name').focus();
    
    // Contador de caracteres para descrição
    const descriptionField = document.getElementById('description');
    const maxLength = 500;
    
    // Criar elemento contador
    const counter = document.createElement('div');
    counter.className = 'form-text text-end';
    counter.style.marginTop = '5px';
    descriptionField.parentNode.appendChild(counter);
    
    function updateCounter() {
        const remaining = maxLength - descriptionField.value.length;
        counter.textContent = `${descriptionField.value.length}/${maxLength} caracteres`;
        counter.className = remaining < 50 ? 'form-text text-end text-warning' : 'form-text text-end';
    }
    
    descriptionField.addEventListener('input', updateCounter);
    updateCounter(); // Inicializar contador
});
</script>
@endpush
@endsection