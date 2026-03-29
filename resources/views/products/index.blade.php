@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="bi bi-box me-2"></i>
                    Produtos
                </h1>
                <a href="{{ route('products.products.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Novo Produto
                </a>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('products.products.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Buscar</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Nome, SKU ou código...">
                        </div>
                        <div class="col-md-2">
                            <label for="category_id" class="form-label">Categoria</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">Todas</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Todos</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativo</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inativo</option>
                                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Disponível</option>
                                <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="sort" class="form-label">Ordenar por</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nome</option>
                                <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Mais recente</option>
                                <option value="sale_price" {{ request('sort') == 'sale_price' ? 'selected' : '' }}>Preço</option>
                                <option value="sort_order" {{ request('sort') == 'sort_order' ? 'selected' : '' }}>Ordem</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="per_page" class="form-label">Por página</label>
                            <select class="form-select" id="per_page" name="per_page">
                                <option value="12" {{ request('per_page') == '12' ? 'selected' : '' }}>12</option>
                                <option value="24" {{ request('per_page') == '24' ? 'selected' : '' }}>24</option>
                                <option value="48" {{ request('per_page') == '48' ? 'selected' : '' }}>48</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-outline-primary me-2">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="{{ route('products.products.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista de Produtos -->
            <div class="card">
                <div class="card-body">
                    @if($products->count() > 0)
                        <div class="row">
                            @foreach($products as $product)
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                    <div class="card h-100 product-card">
                                        <!-- Imagem do Produto -->
                                        <div class="position-relative">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     class="card-img-top" 
                                                     alt="{{ $product->name }}"
                                                     style="height: 200px; object-fit: cover;">
                                            @else
                                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                     style="height: 200px;">
                                                    <i class="bi bi-image display-4 text-muted"></i>
                                                </div>
                                            @endif
                                            
                                            <!-- Status Badges -->
                                            <div class="position-absolute top-0 start-0 p-2">
                                                @if(!$product->active)
                                                    <span class="badge bg-secondary">Inativo</span>
                                                @elseif(!$product->available)
                                                    <span class="badge bg-warning">Indisponível</span>
                                                @else
                                                    <span class="badge bg-success">Disponível</span>
                                                @endif
                                            </div>

                                            <!-- Categoria -->
                                            @if($product->category)
                                                <div class="position-absolute top-0 end-0 p-2">
                                                    <span class="badge bg-primary">{{ $product->category->name }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="card-body d-flex flex-column">
                                            <h6 class="card-title">{{ $product->name }}</h6>
                                            
                                            @if($product->description)
                                                <p class="card-text text-muted small">
                                                    {{ Str::limit($product->description, 60) }}
                                                </p>
                                            @endif

                                            <div class="mt-auto">
                                                <!-- Preços -->
                                                <div class="mb-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <strong class="text-success fs-5">
                                                            R$ {{ number_format($product->sale_price, 2, ',', '.') }}
                                                        </strong>
                                                        @if($product->profit_margin > 0)
                                                            <small class="text-muted">
                                                                {{ number_format($product->profit_margin, 1) }}% lucro
                                                            </small>
                                                        @endif
                                                    </div>
                                                    @if($product->cost_price > 0)
                                                        <small class="text-muted">
                                                            Custo: R$ {{ number_format($product->cost_price, 2, ',', '.') }}
                                                        </small>
                                                    @endif
                                                </div>

                                                <!-- Informações adicionais -->
                                                <div class="mb-3">
                                                    @if($product->sku)
                                                        <small class="text-muted d-block">SKU: {{ $product->sku }}</small>
                                                    @endif
                                                    @if($product->preparation_time > 0)
                                                        <small class="text-muted d-block">
                                                            <i class="bi bi-clock me-1"></i>
                                                            {{ $product->preparation_time }} min
                                                        </small>
                                                    @endif
                                                </div>

                                                <!-- Ações -->
                                                <div class="btn-group w-100" role="group">
                                                    <a href="{{ route('products.products.show', $product) }}" 
                                                       class="btn btn-outline-info btn-sm" title="Visualizar">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('products.products.edit', $product) }}" 
                                                       class="btn btn-outline-primary btn-sm" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('products.products.toggle-status', $product) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                class="btn btn-outline-{{ $product->active ? 'warning' : 'success' }} btn-sm" 
                                                                title="{{ $product->active ? 'Desativar' : 'Ativar' }}">
                                                            <i class="bi bi-{{ $product->active ? 'pause' : 'play' }}"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('products.products.toggle-availability', $product) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                class="btn btn-outline-{{ $product->available ? 'secondary' : 'info' }} btn-sm" 
                                                                title="{{ $product->available ? 'Marcar Indisponível' : 'Marcar Disponível' }}">
                                                            <i class="bi bi-{{ $product->available ? 'eye-slash' : 'eye' }}"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Paginação -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Mostrando {{ $products->firstItem() }} a {{ $products->lastItem() }} 
                                de {{ $products->total() }} produtos
                            </div>
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-box display-1 text-muted"></i>
                            <h4 class="mt-3">Nenhum produto encontrado</h4>
                            <p class="text-muted">Comece criando seu primeiro produto.</p>
                            <a href="{{ route('products.products.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>
                                Criar Produto
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.product-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.card-img-top {
    transition: transform 0.2s ease-in-out;
}

.product-card:hover .card-img-top {
    transform: scale(1.02);
}
</style>
@endpush
@endsection