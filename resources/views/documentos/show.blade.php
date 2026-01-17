@extends('layouts.dashboard')

@section('title', $documento->nome_documento)

@push('styles')
<style>
    :root {
        --color-primary: #9370DB;
        --color-primary-dark: #7B68EE;
        --color-gray-100: #f8f9fa;
        --color-gray-200: #e9ecef;
        --color-gray-600: #6c757d;
        --color-gray-700: #495057;
        --color-gray-800: #343a40;
        --border-radius: 12px;
        --box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        --box-shadow-hover: 0 4px 20px rgba(0,0,0,0.15);
        --transition: all 0.3s ease;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark));
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #17a2b8, #138496);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745, #20c997);
    }

    .text-purple { color: var(--color-primary) !important; }

    .info-item {
        margin-bottom: 1rem;
    }

    .info-label {
        font-weight: 600;
        color: var(--color-gray-700);
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
        display: block;
    }

    .info-value {
        font-size: 1rem;
        color: var(--color-gray-800);
    }

    .badge-categoria {
        background-color: rgba(147, 112, 219, 0.15);
        color: var(--color-primary);
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
    }

    .content-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .card {
        border: none;
        box-shadow: var(--box-shadow);
        transition: var(--transition);
    }

    .card:hover {
        box-shadow: var(--box-shadow-hover);
    }

    .table th {
        border-top: none;
        font-weight: 600;
        color: var(--color-gray-700);
    }

    .table td {
        vertical-align: middle;
    }

    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn:hover {
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="container-fluid content-container">

    <!-- Header com título e ações -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">{{ $documento->nome_documento }}</h1>
            <p class="text-muted mb-0">Detalhes e histórico do documento</p>
        </div>
        <div class="d-flex gap-2">
            @if($documento->podeVisualizar())
                <a href="{{ route('documentos.show', $documento) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-eye me-1"></i>Visualizar
                </a>
            @endif
            <a href="{{ route('documentos.download', $documento) }}" class="btn btn-success">
                <i class="fas fa-download me-1"></i>Download
            </a>
            <a href="{{ route('documentos.edit', $documento) }}" class="btn btn-outline-secondary">
                <i class="fas fa-edit me-1"></i>Editar
            </a>
        </div>
    </div>

    <!-- Informações do Documento -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informações do Documento
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Nome do Documento</label>
                                <div class="info-value">{{ $documento->nome_documento }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Data do Documento</label>
                                <div class="info-value">{{ $documento->dataFormatada('data_documento') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Data de Cadastro</label>
                                <div class="info-value">{{ $documento->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Última Modificação</label>
                                <div class="info-value">{{ $documento->updated_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Categoria</label>
                                <div class="info-value">
                                    @if($documento->categoria)
                                        <span class="badge-categoria">{{ $documento->categoria->nome }}</span>
                                    @else
                                        <span class="text-muted">Sem categoria</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Localização Física</label>
                                <div class="info-value">{{ $documento->localizacao_fisica ?? 'Não informado' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-gradient-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-alt me-2"></i>Arquivo Atual
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas {{ $documento->icone() }} fa-4x text-purple"></i>
                    </div>
                    <h6 class="mb-2">{{ $documento->extensao }}</h6>
                    <p class="text-muted mb-1">{{ $documento->tamanhoFormatado() }}</p>
                    <p class="text-muted mb-0">{{ $documento->versoes->count() }} versão(ões)</p>
                </div>
            </div>
        </div>
    <!-- Histórico de Versões -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-history me-2"></i>Histórico de Versões
            </h5>
            <a href="{{ route('documentos.create', ['de_documento_id' => $documento->id]) }}" class="btn btn-light btn-sm">
                <i class="fas fa-plus me-1"></i>Nova Versão
            </a>
        </div>
        <div class="card-body">
            @if($documento->versoes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Versão</th>
                                <th>Data</th>
                                <th>Tamanho</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documento->versoes->sortByDesc('numero_versao') as $versao)
                            <tr>
                                <td>
                                    <span class="badge {{ $versao->isAtual() ? 'bg-success' : 'bg-secondary' }}">
                                        v{{ $versao->numero_versao }}
                                        @if($versao->isAtual())
                                            <i class="fas fa-check ms-1"></i>
                                        @endif
                                    </span>
                                </td>
                                <td>{{ $versao->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $versao->tamanhoFormatado() }}</td>
                                <td>
                                    @if(!$versao->isAtual())
                                    <form action="{{ route('versoes.restaurar', $versao) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning me-1"
                                           onclick="return confirm('Restaurar esta versão?')" title="Restaurar">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('versoes.download', $versao) }}" class="btn btn-sm btn-outline-success"
                                       title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Nenhuma versão adicional encontrada.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Ações de Documento -->
    <div class="d-flex justify-content-center gap-2 mt-4">
        <a href="{{ route('documentos.index') }}" class="btn btn-light border">
            <i class="fas fa-arrow-left me-1"></i>Voltar para Documentos
        </a>
        <form action="{{ route('documentos.destroy', $documento) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger"
                    onclick="return confirm('Tem certeza que deseja excluir este documento?')">
                <i class="fas fa-trash me-1"></i>Excluir Documento
            </button>
        </form>
    </div>
</div>
                <button type="submit" class="btn btn-outline-danger" 
                        onclick="return confirm('Tem certeza? Todas as versões serão excluídas.')">
                    <i class="fas fa-trash me-1"></i>Excluir
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Histórico de Versões -->
<div class="card mt-4">
    <div class="card-header">
        <h6 class="card-title mb-0"><i class="fas fa-history me-2"></i>Histórico de Versões</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Versão</th>
                        <th>Data</th>
                        <th>Tamanho</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documento->versoes->sortByDesc('numero_versao') as $versao)
                    <tr>
                        <td>
                            <span class="badge {{ $versao->isAtual() ? 'bg-success' : 'bg-secondary' }}">
                                v{{ $versao->numero_versao }}
                            </span>
                        </td>
                        <td>{{ $versao->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $versao->tamanhoFormatado() }}</td>
                        <td>
                            @if(!$versao->isAtual())
                            <a href="{{ route('versoes.restaurar', $versao) }}" class="btn btn-sm btn-outline-warning"
                               onclick="return confirm('Restaurar esta versão?')">
                                <i class="fas fa-undo"></i>
                            </a>
                            @endif
                            <a href="{{ route('versoes.download', $versao) }}" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-download"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection