@extends('layouts.app')

@section('title', 'Visualizar Fornecedor')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="bi bi-truck me-2"></i>
            {{ $supplier->name }}
            @if(!$supplier->is_active)
                <span class="badge bg-secondary ms-2">Inativo</span>
            @endif
        </h4>
        <div>
            <a href="{{ route('suppliers.suppliers.edit', $supplier) }}" class="btn btn-primary me-2">
                <i class="bi bi-pencil"></i> Editar
            </a>
            <a href="{{ route('suppliers.suppliers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Conteúdo Principal -->
        <div class="col-lg-8">
            <!-- Informações Básicas -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informações Básicas</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Nome do Fornecedor</label>
                                <p class="mb-0">{{ $supplier->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Razão Social</label>
                                <p class="mb-0">{{ $supplier->company_name ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">CNPJ</label>
                                <p class="mb-0">{{ $supplier->cnpj ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">CPF</label>
                                <p class="mb-0">{{ $supplier->cpf ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($supplier->description)
                    <div class="mb-3">
                        <label class="form-label text-muted">Descrição</label>
                        <p class="mb-0">{{ $supplier->description }}</p>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Status</label>
                                <p class="mb-0">
                                    @if($supplier->is_active)
                                        <span class="badge bg-success">Ativo</span>
                                    @else
                                        <span class="badge bg-secondary">Inativo</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Ordem de Exibição</label>
                                <p class="mb-0">{{ $supplier->sort_order }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Criado em</label>
                                <p class="mb-0">{{ $supplier->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Última atualização</label>
                                <p class="mb-0">{{ $supplier->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações de Contato -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informações de Contato</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">E-mail</label>
                                <p class="mb-0">
                                    @if($supplier->email)
                                        <a href="mailto:{{ $supplier->email }}">{{ $supplier->email }}</a>
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Website</label>
                                <p class="mb-0">
                                    @if($supplier->website)
                                        <a href="{{ $supplier->website }}" target="_blank">{{ $supplier->website }}</a>
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Telefone</label>
                                <p class="mb-0">
                                    @if($supplier->phone)
                                        <a href="tel:{{ $supplier->phone }}">{{ $supplier->phone }}</a>
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">WhatsApp</label>
                                <p class="mb-0">
                                    @if($supplier->whatsapp)
                                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $supplier->whatsapp) }}" target="_blank" class="text-success">
                                            <i class="bi bi-whatsapp"></i> {{ $supplier->whatsapp }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($supplier->contact_person)
                    <div class="mb-3">
                        <label class="form-label text-muted">Pessoa de Contato</label>
                        <p class="mb-0">{{ $supplier->contact_person }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Endereço -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Endereço</h5>
                </div>
                <div class="card-body">
                    @if($supplier->address || $supplier->city || $supplier->state)
                    <div class="mb-3">
                        <label class="form-label text-muted">Endereço Completo</label>
                        <p class="mb-0">
                            @if($supplier->address)
                                {{ $supplier->address }}
                                @if($supplier->number), {{ $supplier->number }}@endif
                                @if($supplier->complement) - {{ $supplier->complement }}@endif
                                <br>
                            @endif
                            @if($supplier->neighborhood){{ $supplier->neighborhood }}<br>@endif
                            @if($supplier->city){{ $supplier->city }}@endif
                            @if($supplier->state) - {{ $supplier->state }}@endif
                            @if($supplier->zip_code)<br>CEP: {{ $supplier->zip_code }}@endif
                            @if($supplier->country)<br>{{ $supplier->country }}@endif
                        </p>
                    </div>
                    @else
                    <p class="text-muted mb-0">Nenhum endereço cadastrado</p>
                    @endif
                </div>
            </div>

            <!-- Informações Bancárias -->
            @if($supplier->bank_name || $supplier->bank_agency || $supplier->bank_account || $supplier->pix_key)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informações Bancárias</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Banco</label>
                                <p class="mb-0">{{ $supplier->bank_name ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Agência</label>
                                <p class="mb-0">{{ $supplier->bank_agency ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Conta</label>
                                <p class="mb-0">{{ $supplier->bank_account ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Chave PIX</label>
                                <p class="mb-0">{{ $supplier->pix_key ?: '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Ingredientes Fornecidos -->
            @if($supplier->ingredients->count() > 0)
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Ingredientes Fornecidos ({{ $supplier->ingredients->count() }})</h5>
                    <a href="{{ route('ingredients.ingredients.index', ['supplier' => $supplier->id]) }}" class="btn btn-sm btn-outline-primary">
                        Ver todos
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ingrediente</th>
                                    <th>Unidade</th>
                                    <th>Custo Unitário</th>
                                    <th>Estoque Atual</th>
                                    <th>Estoque Mínimo</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($supplier->ingredients->take(10) as $ingredient)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($ingredient->image)
                                                <img src="{{ asset('storage/' . $ingredient->image) }}" 
                                             alt="{{ $ingredient->name }}" 
                                             class="rounded me-2 img-small">
                                            @else
                                                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center img-small">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $ingredient->name }}</strong>
                                                @if($ingredient->description)
                                                    <br><small class="text-muted">{{ Str::limit($ingredient->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $ingredient->unit }}</td>
                                    <td>R$ {{ number_format($ingredient->cost_per_unit, 2, ',', '.') }}</td>
                                    <td>
                                        @if($ingredient->current_stock <= 0)
                                            <span class="badge bg-danger">{{ $ingredient->current_stock }}</span>
                                        @elseif($ingredient->current_stock <= $ingredient->minimum_stock)
                                            <span class="badge bg-warning">{{ $ingredient->current_stock }}</span>
                                        @elseif($ingredient->current_stock <= ($ingredient->minimum_stock * 1.5))
                                            <span class="badge bg-info">{{ $ingredient->current_stock }}</span>
                                        @else
                                            <span class="badge bg-success">{{ $ingredient->current_stock }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $ingredient->minimum_stock }}</td>
                                    <td>
                                        @if($ingredient->is_active)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-secondary">Inativo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('ingredients.ingredients.show', $ingredient) }}" 
                                               class="btn btn-outline-info" title="Visualizar">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('ingredients.ingredients.edit', $ingredient) }}" 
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
                    @if($supplier->ingredients->count() > 10)
                    <div class="text-center mt-3">
                        <small class="text-muted">Mostrando 10 de {{ $supplier->ingredients->count() }} ingredientes</small>
                    </div>
                    @endif
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-box-seam display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Nenhum ingrediente cadastrado</h5>
                    <p class="text-muted">Este fornecedor ainda não possui ingredientes associados.</p>
                    <a href="{{ route('ingredients.ingredients.create', ['supplier' => $supplier->id]) }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Adicionar Ingrediente
                    </a>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Ações Rápidas -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ações Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('suppliers.suppliers.edit', $supplier) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Editar Fornecedor
                        </a>
                        
                        @if($supplier->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $supplier->whatsapp) }}" 
                           target="_blank" class="btn btn-success">
                            <i class="bi bi-whatsapp"></i> Contatar via WhatsApp
                        </a>
                        @endif

                        @if($supplier->email)
                        <a href="mailto:{{ $supplier->email }}" class="btn btn-outline-info">
                            <i class="bi bi-envelope"></i> Enviar E-mail
                        </a>
                        @endif

                        <button type="button" class="btn btn-outline-warning" onclick="toggleSupplierStatus({{ $supplier->id }})">
                            @if($supplier->is_active)
                                <i class="bi bi-pause-circle"></i> Desativar
                            @else
                                <i class="bi bi-play-circle"></i> Ativar
                            @endif
                        </button>

                        <a href="{{ route('ingredients.ingredients.create', ['supplier' => $supplier->id]) }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-lg"></i> Adicionar Ingrediente
                        </a>

                        <button type="button" class="btn btn-outline-danger" onclick="deleteSupplier({{ $supplier->id }})">
                            <i class="bi bi-trash"></i> Excluir Fornecedor
                        </button>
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
                                <h4 class="text-primary mb-0">{{ $supplier->ingredients->count() }}</h4>
                                <small class="text-muted">Ingredientes</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success mb-0">{{ $supplier->ingredients->where('is_active', true)->count() }}</h4>
                            <small class="text-muted">Ativos</small>
                        </div>
                    </div>
                    
                    @if($supplier->ingredients->count() > 0)
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h5 class="text-warning mb-0">{{ $supplier->ingredients->filter(function($ingredient) { return $ingredient->current_stock <= $ingredient->minimum_stock; })->count() }}</h5>
                                <small class="text-muted">Estoque Baixo</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h5 class="text-info mb-0">R$ {{ number_format($supplier->ingredients->sum(function($ingredient) { return $ingredient->current_stock * $ingredient->cost_per_unit; }), 2, ',', '.') }}</h5>
                            <small class="text-muted">Valor Total</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Informações de Contato Rápido -->
            @if($supplier->phone || $supplier->whatsapp || $supplier->email)
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Contato Rápido</h5>
                </div>
                <div class="card-body">
                    @if($supplier->phone)
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-telephone text-primary me-2"></i>
                        <a href="tel:{{ $supplier->phone }}" class="text-decoration-none">{{ $supplier->phone }}</a>
                    </div>
                    @endif

                    @if($supplier->whatsapp)
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-whatsapp text-success me-2"></i>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $supplier->whatsapp) }}" 
                           target="_blank" class="text-decoration-none">{{ $supplier->whatsapp }}</a>
                    </div>
                    @endif

                    @if($supplier->email)
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-envelope text-info me-2"></i>
                        <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">{{ $supplier->email }}</a>
                    </div>
                    @endif

                    @if($supplier->contact_person)
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person text-secondary me-2"></i>
                        <span>{{ $supplier->contact_person }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleSupplierStatus(supplierId) {
    if (confirm('Tem certeza que deseja alterar o status deste fornecedor?')) {
        fetch(`/suppliers/${supplierId}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao alterar status do fornecedor');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao alterar status do fornecedor');
        });
    }
}

function deleteSupplier(supplierId) {
    if (confirm('Tem certeza que deseja excluir este fornecedor? Esta ação não pode ser desfeita.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/suppliers/${supplierId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection