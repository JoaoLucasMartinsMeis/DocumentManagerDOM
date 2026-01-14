@extends('layouts.dashboard')

@section('title', $documento->nome_documento)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">{{ $documento->nome_documento }}</h5>
        <div>
            @if($documento->podeVisualizar())
                <a href="{{ route('documentos.show', $documento) }}" target="_blank" class="btn btn-primary btn-sm">
                    <i class="fas fa-eye me-1"></i>Visualizar
                </a>
            @endif
            <a href="{{ route('documentos.download', $documento) }}" class="btn btn-success btn-sm">
                <i class="fas fa-download me-1"></i>Download
            </a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Data do Documento:</th>
                        <td>{{ $documento->dataFormatada('data_documento') }}</td>
                    </tr>
                    <tr>
                        <th>Data de Cadastro:</th>
                        <td>{{ $documento->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Categoria:</th>
                        <td>
                            @if($documento->categoria)
                                <span class="badge bg-info">{{ $documento->categoria->nome }}</span>
                            @else
                                <span class="text-muted">Sem categoria</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Localização Física:</th>
                        <td>{{ $documento->localizacao_fisica ?? 'Não informado' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Tipo:</th>
                        <td><span class="badge bg-secondary">{{ strtoupper($documento->extensao) }}</span></td>
                    </tr>
                    <tr>
                        <th>Tamanho:</th>
                        <td>{{ $documento->tamanhoFormatado() }}</td>
                    </tr>
                    <tr>
                        <th>Versões:</th>
                        <td><span class="badge bg-dark">{{ $documento->versoes->count() }}</span></td>
                    </tr>
                    <tr>
                        <th>Última Atualização:</th>
                        <td>{{ $documento->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Ações -->
        <div class="mt-4 border-top pt-3">
            <a href="{{ route('documentos.create', ['de_documento_id' => $documento->id]) }}" class="btn btn-warning">
                <i class="fas fa-plus-circle me-1"></i>Nova Versão
            </a>
            <a href="{{ route('documentos.edit', $documento) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit me-1"></i>Editar
            </a>
            <form action="{{ route('documentos.destroy', $documento) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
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
                        <th>Observações</th>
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
                        <td>{{ $versao->observacoes }}</td>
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