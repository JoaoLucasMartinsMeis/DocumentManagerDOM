@extends('layouts.dashboard')

@section('title', 'Relatórios Avançados')

@push('styles')
    @vite('resources/css/relatorios.css')
@endpush

@section('content')
    <div style="text-align: center; margin-bottom: 20px;">
        <h1 class="fw-bold text-dark" style="font-size: 3rem; margin-bottom: 10px;">Relatórios</h1>
    </div>

    <div class="row">
        <!-- Filtros -->
        <div class="col-lg-12 mb-4">
            <div class="filtro-card">
                <div class="filtro-header">
                    <i class="fas fa-filter me-2"></i>Filtros Avançados
                </div>
                <div class="filtro-body">
                    <form action="{{ route('documentos.relatorios') }}" method="GET" id="formFiltros">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nome</label>
                                <input type="text" name="nome" class="form-control" value="{{ request('nome') }}" placeholder="Nome do documento..." maxlength="50">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Localização Física</label>
                                <input type="text" name="localizacao" class="form-control" value="{{ request('localizacao') }}" placeholder="Ex: Armário A...">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Categoria</label>
                                <select name="categoria_id" class="form-select">
                                    <option value="">Todas as categorias</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->nome }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tipo</label>
                                <select name="tipo" class="form-select">
                                    <option value="">Todos os tipos</option>
                                    <option value="pdf" {{ request('tipo') == 'pdf' ? 'selected' : '' }}>PDF</option>
                                    <option value="docx" {{ request('tipo') == 'docx' ? 'selected' : '' }}>DOCX</option>
                                    <option value="png" {{ request('tipo') == 'png' ? 'selected' : '' }}>PNG</option>
                                    <option value="jpg" {{ request('tipo') == 'jpg' ? 'selected' : '' }}>JPG</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Data do Documento (De)</label>
                                <input type="date" name="data_doc_inicio" class="form-control" value="{{ request('data_doc_inicio') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Data do Documento (Até)</label>
                                <input type="date" name="data_doc_fim" class="form-control" value="{{ request('data_doc_fim') }}">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Data de Modificação (De)</label>
                                <input type="date" name="modificado_inicio" class="form-control" value="{{ request('modificado_inicio') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Data de Modificação (Até)</label>
                                <input type="date" name="modificado_fim" class="form-control" value="{{ request('modificado_fim') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tamanho (KB)</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" name="tamanho_min" class="form-control" placeholder="Mín" value="{{ request('tamanho_min') }}">
                                    <span class="input-group-text">-</span>
                                    <input type="number" step="0.1" name="tamanho_max" class="form-control" placeholder="Máx" value="{{ request('tamanho_max') }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-search me-2"></i>Aplicar Filtros
                            </button>

                            <a href="{{ route('documentos.relatorios') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-eraser me-2"></i>Limpar
                            </a>

                            <button type="submit" name="exportar_pdf" value="true" class="btn btn-danger">
                                <i class="fas fa-file-pdf me-2"></i>Exportar PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Resultados -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="resultados-card">
                <div class="resultados-header">
                    <h5 class="mb-0 text-dark">Resultados</h5>
                    <span class="badge bg-light text-dark border">
                        {{ $documentos->total() }} documentos encontrados
                    </span>
                </div>

                @if(count($filtrosLegiveis) > 0)
                    <div class="bg-light p-3 border-bottom">
                        <small class="fw-bold text-muted me-2">Filtros aplicados:</small>
                        @foreach($filtrosLegiveis as $filtro)
                            <span class="badge-filtro">{{ $filtro }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="table-container">
                    @if($documentos->count() > 0)
                        <!-- Cabeçalho -->
                        <div class="table-header">
                            <div class="text-center"></div>
                            <div>Nome do Documento</div>
                            <div>Tamanho</div>
                            <div>Categoria</div>
                            <div>Data do Documento</div>
                            <div>Modificado</div>
                        </div>

                        <!-- Documentos -->
                        @foreach($documentos as $documento)
                            <div class="table-row">
                                <!-- Ícone -->
                                <div class="text-center">
                                    <span class="document-icon">{!! $documento->icone() !!}</span>
                                </div>

                                <!-- Nome -->
                                <div>
                                    <strong class="d-block mb-1">{{ $documento->nome_documento }}</strong>
                                    <small class="text-muted">
                                        {{ strtoupper($documento->extensao) }}
                                        @if($documento->localizacao_fisica)
                                            • <span>{{ $documento->localizacao_fisica }}</span>
                                        @endif
                                    </small>
                                </div>

                                <!-- Tamanho -->
                                <div>
                                    <span class="badge bg-light text-dark px-3 py-2">
                                        {{ $documento->tamanhoEmKB() }}
                                    </span>
                                </div>

                                <!-- Categoria -->
                                <div>
                                    @if($documento->categoria && !empty($documento->categoria->nome))
                                        <span class="badge-categoria">{{ $documento->categoria->nome }}</span>
                                    @else
                                        <span class="text-muted">Sem categoria</span>
                                    @endif
                                </div>

                                <!-- Data do Documento -->
                                <div>
                                    {{ $documento->dataFormatada('data_documento') }}
                                </div>

                                <!-- Modificado -->
                                <div>
                                    {{ $documento->dataFormatada('updated_at') }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h5>Nenhum documento encontrado</h5>
                            <p>Ajuste os filtros para encontrar os documentos desejados.</p>
                        </div>
                    @endif
                </div>

                @if($documentos->hasPages())
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-center pt-3">
                        {{ $documentos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection