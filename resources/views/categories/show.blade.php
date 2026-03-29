@extends('layouts.app')

@section('title', 'Categoria: ' . $category->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="bi bi-tags me-2"></i>
                    {{ $category->name }}
                    @if(!$category->active)
                        <span class="badge bg-secondary ms-2">Inativo</span>
                    @endif
                </h1>
                <div class="btn-group">
                    <a href="{{ route('products.categories.edit', $category) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>
                        Editar
                    </a>
                    <form action="{{ route('products.categories.toggle-status', $category) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="btn btn-{{ $category->active ? 'warning' : 'success' }}">
                            <i class="bi bi-{{ $category->active ? 'pause' : 'play' }} me-1"></i>
                            {{ $category->active ? 'Desativar' : 'Ativar' }}
                        </button>
                    </form>
                    <a href="{{ route('products.categories.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Informações da Categoria -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                Informações
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label text-muted">Nome</label>
                                <p class="fw-bold">{{ $category->name }}</p>
                            </div>

                            @if($category->description)
                                <div class="mb-3">
                                    <label class="form-label text-muted">Descrição</label>
                                    <p>{{ $category->description }}</p>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label text-muted">Status</label>
                                <p>
                                    @if($category->active)
                                        <span class="badge bg-success">Ativo</span>
                                    @else
                                        <span class="badge bg-secondary">Inativo</span>
                                    @endif
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted">Ordem de Exibição</label>
                                <p><span class="badge bg-light text-dark">{{ $category->sort_order }}</span></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted">Criado em</label>
                                <p>{{ $category->created_at->format('d/m/Y H:i') }}</p>
                            </div>

                            <div class="mb-0">
                                <label class="form-label text-muted">Última atualização</label>
                                <p>{{ $category->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Estatísticas -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-graph-up me-2"></i>
                                Estatísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-primary mb-1">{{ $category->products_count ?? 0 }}</h4>
                                        <small class="text-muted">Produtos</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success mb-1">{{ $category->active_products_count ?? 0 }}</h4>
                                    <small class="text-muted">Ativos</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produtos da Categoria -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-box me-2"></i>
                                Produtos da Categoria
                            </h5>
                            <a href="{{ route('products.products.create', ['category_id' => $category->id]) }}" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>
                                Novo Produto
                            </a>
                        </div>
                        <div class="card-body">
                            @if($category->products && $category->products->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Produto</th>
                                                <th>SKU</th>
                                                <th>Preço</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($category->products->take(10) as $product)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if($product->image)
                                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="rounded me-2 img-profile">
                                                            @else
                                                                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center img-profile">
                                                                    <i class="bi bi-image text-muted"></i>
                                                                </div>
                                                            @endif
                                                            <div>
                                                                <strong>{{ $product->name }}</strong>
                                                                @if($product->description)
                                                                    <br><small class="text-muted">{{ Str::limit($product->description, 30) }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <code>{{ $product->sku ?? '-' }}</code>
                                                    </td>
                                                    <td>
                                                        <strong class="text-success">R$ {{ number_format($product->sale_price, 2, ',', '.') }}</strong>
                                                    </td>
                                                    <td>
                                                        @if($product->active && $product->available)
                                                            <span class="badge bg-success">Disponível</span>
                                                        @elseif($product->active && !$product->available)
                                                            <span class="badge bg-warning">Indisponível</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inativo</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ route('products.products.show', $product) }}" 
                                                               class="btn btn-outline-info" title="Visualizar">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ route('products.products.edit', $product) }}" 
                                                               class="btn btn-outline-primary" title="Editar">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if($category->products->count() > 10)
                                    <div class="text-center mt-3">
                                        <a href="{{ route('products.products.index', ['category_id' => $category->id]) }}" 
                                           class="btn btn-outline-primary">
                                            Ver todos os {{ $category->products->count() }} produtos
                                            <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-box display-1 text-muted"></i>
                                    <h5 class="mt-3">Nenhum produto nesta categoria</h5>
                                    <p class="text-muted">Comece adicionando produtos a esta categoria.</p>
                                    <a href="{{ route('products.products.create', ['category_id' => $category->id]) }}" 
                                       class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Adicionar Produto
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection