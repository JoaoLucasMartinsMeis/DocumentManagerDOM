@extends('layouts.dashboard')

@section('title', 'Documentos')

@push('styles')
    <style>
        /* Estilos específicos da página de documentos */
        .document-row {
            transition: var(--transition);
            cursor: pointer;
            border-bottom: 1px solid var(--color-gray-200);
        }

        .document-row:hover {
            background-color: rgba(147, 112, 219, 0.05);
        }

        .document-icon {
            font-size: 1.8rem;
            display: inline-block;
            min-width: 40px;
        }

        .document-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            align-items: center;
        }

        .empty-state {
            padding: 80px 20px;
            text-align: center;
            color: var(--color-gray-600);
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            color: var(--color-gray-400);
        }

        /* Badge para versão */
        .badge-versao {
            background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark));
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 6px 12px;
            border-radius: 20px;
            min-width: 60px;
            text-align: center;
        }

        /* Badge para categoria */
        .badge-categoria {
            background-color: rgba(147, 112, 219, 0.15);
            color: white;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
        }

        /* Container da tabela */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--color-gray-200);
            background: white;
        }

        /* Cabeçalho da tabela */
        .table-header {
            background: linear-gradient(135deg, var(--color-gray-100), var(--color-gray-200));
            padding: 15px 20px;
            border-bottom: 2px solid var(--color-gray-300);
            display: grid;
            grid-template-columns: 50px 2fr 1fr 1fr 1fr 1fr 120px;
            gap: 15px;
            align-items: center;
            font-weight: 600;
            color: var(--color-gray-800);
        }

        /* Linhas da tabela */
        .table-row {
            display: grid;
            grid-template-columns: 50px 2fr 1fr 1fr 1fr 1fr 120px;
            gap: 15px;
            padding: 15px 20px;
            align-items: center;
            border-bottom: 1px solid var(--color-gray-200);
        }

        .table-row:last-child {
            border-bottom: none;
        }

        /* Dropdown de ordenação */
        .ordenacao-dropdown {
            position: relative;
            display: inline-block;
        }

        .ordenacao-opcoes {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 250px;
            box-shadow: var(--box-shadow-hover);
            z-index: 1000;
            border-radius: var(--border-radius);
            overflow: hidden;
            border: 1px solid var(--color-gray-200);
        }

        .ordenacao-opcoes.show {
            display: block;
        }

        .ordenacao-item {
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            color: var(--color-gray-700);
            transition: var(--transition);
            border-bottom: 1px solid var(--color-gray-100);
        }

        .ordenacao-item:last-child {
            border-bottom: none;
        }

        .ordenacao-item:hover {
            background-color: rgba(147, 112, 219, 0.1);
            color: var(--color-primary);
        }

        .ordenacao-item.active {
            background-color: var(--color-primary);
            color: white;
        }

        /* Responsividade */
        @media (max-width: 1400px) {

            .table-header,
            .table-row {
                grid-template-columns: 50px 1.5fr 0.8fr 0.8fr 0.8fr 0.8fr 110px;
                gap: 12px;
                padding: 12px 15px;
            }

            .table-header {
                padding: 12px 15px;
            }
        }

        @media (max-width: 1200px) {
            .table-container {
                overflow-x: auto;
            }

            .table-header,
            .table-row {
                min-width: 1000px;
            }
        }
    </style>
@endpush

@section('content')
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 20px;">
        <!-- Zona de Drag and Drop (também clicável) -->
        <div class="card mb-2" id="drop-zone" onclick="window.location.href='{{ route('documentos.create') }}'"
            style="cursor: pointer; margin-top: 0;">
            <div class="card-body text-center py-4">
                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                <h5>Arraste e solte arquivos aqui</h5>
                <p class="text-muted mb-0">Clique ou solte arquivos para iniciar o upload</p>
            </div>
        </div>

        <!-- Header com Título Centralizado e Botão à Direita -->
        <div class="mb-4 mt-3" style="position: relative; text-align: center;">
            <h1 class="fw-bold text-dark" style="font-size: 3rem; margin-bottom: 10px;">Meus Documentos</h1>
            
            <!-- Dropdown de Ordenação (posicionado à direita) -->
            @if($documentos->count() > 0)
                <div class="ordenacao-dropdown" style="position: absolute; right: 0; top: 0;">
                    <button class="btn btn-outline-purple" id="btn-ordenar">
                        <i class="fas fa-sort me-2"></i>Listar
                        <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <div class="ordenacao-opcoes card mt-2" id="ordenar-opcoes">
                        <div class="card-body p-0">
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'created_at_desc']) }}"
                                class="ordenacao-item {{ (!request('ordenar') || request('ordenar') == 'created_at_desc') ? 'active' : '' }}">
                                <i class="fas fa-calendar-plus me-2"></i>Data de Cadastro (Recente)
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'created_at_asc']) }}"
                                class="ordenacao-item {{ request('ordenar') == 'created_at_asc' ? 'active' : '' }}">
                                <i class="fas fa-calendar-minus me-2"></i>Data de Cadastro (Antigo)
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'data_documento_desc']) }}"
                                class="ordenacao-item {{ request('ordenar') == 'data_documento_desc' ? 'active' : '' }}">
                                <i class="fas fa-file-signature me-2"></i>Data do Documento (Recente)
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'data_documento_asc']) }}"
                                class="ordenacao-item {{ request('ordenar') == 'data_documento_asc' ? 'active' : '' }}">
                                <i class="fas fa-file-contract me-2"></i>Data do Documento (Antigo)
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'nome_asc']) }}"
                                class="ordenacao-item {{ request('ordenar') == 'nome_asc' ? 'active' : '' }}">
                                <i class="fas fa-sort-alpha-down me-2"></i>Ordem Alfabética (A-Z)
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'nome_desc']) }}"
                                class="ordenacao-item {{ request('ordenar') == 'nome_desc' ? 'active' : '' }}">
                                <i class="fas fa-sort-alpha-up me-2"></i>Ordem Alfabética (Z-A)
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Lista de Documentos -->
        @if($documentos->count() > 0)
            <div class="table-container">
            <!-- Cabeçalho -->
            <div class="table-header">
                <div class="text-center"></div>
                <div>Nome do Documento</div>
                <div>Tamanho</div>
                <div>Categoria</div>
                <div>Data do Documento</div>
                <div>Modificado</div>
                <div class="text-end">Ações</div>
            </div>

            <!-- Documentos -->
            @foreach($documentos as $documento)
                @if($loop->first)
                    {{-- Debug: Verificar se categoria está carregada --}}
                    {{-- {{ dd($documento->categoria) }} --}}
                @endif
                <div class="table-row document-row">
                    <!-- Ícone -->
                    <div class="text-center">
                        <span class="document-icon">{!! $documento->icone() !!}</span>
                    </div>

                    <!-- Nome -->
                    <div>
                        <strong class="d-block mb-1 nome-documento">{{ $documento->nome_documento }}</strong>
                        <small class="text-muted">
                            {{ strtoupper($documento->extensao) }}
                            @if($documento->localizacao_fisica)
                                • <span class="localizacao-fisica">{{ $documento->localizacao_fisica }}</span>
                            @endif
                        </small>
                    </div>

                    <!-- Tamanho -->
                    <div>
                        <span class="badge bg-light text-dark px-3 py-2">
                            {{ $documento->tamanhoFormatado() }}
                        </span>
                    </div>

                    <!-- Categoria -->
                    <div>
                        @if($documento->categoria)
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

                    <!-- Ações -->
                    <div class="document-actions">
                        <!-- Botão de Download -->
                        <a href="{{ route('documentos.download', $documento) }}" class="btn btn-sm btn-outline-primary"
                            title="Download">
                            <i class="fas fa-download"></i>
                        </a>

                        <!-- Menu de Três Pontos -->
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary border-0" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <!-- Abrir -->
                                @if($documento->podeVisualizar())
                                    <li>
                                        <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                            data-bs-target="#viewerModalGlobal"
                                            data-file-url="{{ route('documentos.visualizar-arquivo', $documento) }}"
                                            data-file-name="{{ $documento->nome_documento }}"
                                            data-file-type="{{ optional($documento->versoes->first())->mime_type ?? $documento->mime_type }}">
                                            <i class="fas fa-eye me-2"></i>Abrir
                                        </a>
                                    </li>
                                @endif

                                <!-- Histórico de Versões -->
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                        data-bs-target="#versoesModal{{ $documento->id }}">
                                        <i class="fas fa-history me-2"></i>Histórico de Versões
                                        <span class="badge bg-info ms-2">{{ $documento->versoes->count() }}</span>
                                    </a>
                                </li>

                                <!-- Adicionar Nova Versão -->
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('documentos.create', ['de_documento_id' => $documento->id]) }}">
                                        <i class="fas fa-plus-circle me-2"></i>Nova Versão
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <!-- Informações -->
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                        data-bs-target="#infoModal{{ $documento->id }}">
                                        <i class="fas fa-info-circle me-2"></i>Informações
                                    </a>
                                </li>

                                <!-- Editar -->
                                <li>
                                    <a class="dropdown-item" href="{{ route('documentos.edit', $documento) }}">
                                        <i class="fas fa-edit me-2"></i>Editar
                                    </a>
                                </li>

                                <!-- Excluir -->
                                <li>
                                    <form action="{{ route('documentos.destroy', $documento) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger"
                                            onclick="return confirmarExclusao(event, 'Excluir este documento? Todas as versões serão perdidas.')">
                                            <i class="fas fa-trash me-2"></i>Excluir
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Modal: Visualizador de Documento -->
                @include('documentos.modals.viewer')

                <!-- Modal: Histórico de Versões -->
                @include('documentos.modals.versoes')

                <!-- Modal: Informações -->
                @include('documentos.modals.info')
            @endforeach

            <!-- Paginação -->
            @if($documentos->hasPages())
                <div class="card-footer bg-transparent border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Mostrando {{ $documentos->firstItem() }} a {{ $documentos->lastItem() }} de {{ $documentos->total() }}
                        </div>
                        <div>
                            {{ $documentos->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
            @endif

            <div id="noResults" class="alert alert-info d-none mt-3">
                <i class="fas fa-search me-2"></i>Nenhum documento encontrado com o termo pesquisado.
            </div>
        </div>
    @else
        <!-- Estado Vazio -->
        <div class="card">
            <div class="card-body empty-state">
                <i class="fas fa-folder-open empty-state-icon"></i>
                <h4 class="text-muted mb-3">Nenhum documento encontrado</h4>
                <p class="text-muted mb-4">
                    @if(request()->hasAny(['search', 'modificado', 'datado_de', 'tipo', 'categoria']))
                        Nenhum documento corresponde aos filtros aplicados.
                        <a href="{{ route('documentos.index') }}" class="text-primary">Limpar filtros</a>
                    @else
                        Comece fazendo upload do seu primeiro documento!
                    @endif
                </p>
                <a href="{{ route('documentos.create') }}" class="btn btn-purple btn-lg">
                    <i class="fas fa-upload me-2"></i>Upload do Primeiro Documento
                </a>
            </div>
        </div>
    @endif
    </div>

    @push('scripts')
        @vite(['resources/js/documentos.js'])
        <script>
            // Scripts específicos da página
            document.addEventListener('DOMContentLoaded', function () {
                // Ordenação
                const btnOrdenar = document.getElementById('btn-ordenar');
                const ordenarOpcoes = document.getElementById('ordenar-opcoes');

                if (btnOrdenar && ordenarOpcoes) {
                    btnOrdenar.addEventListener('click', function (e) {
                        e.stopPropagation();
                        ordenarOpcoes.classList.toggle('show');
                    });

                    document.addEventListener('click', function (e) {
                        if (!btnOrdenar.contains(e.target) && !ordenarOpcoes.contains(e.target)) {
                            ordenarOpcoes.classList.remove('show');
                        }
                    });

                    ordenarOpcoes.addEventListener('click', function (e) {
                        e.stopPropagation();
                    });
                }

                // Drag and drop
                const dropZone = document.getElementById('drop-zone');
                if (dropZone) {
                    ['dragenter', 'dragover'].forEach(event => {
                        dropZone.addEventListener(event, function (e) {
                            e.preventDefault();
                            this.classList.add('border-primary', 'border-2');
                        });
                    });

                    ['dragleave', 'drop'].forEach(event => {
                        dropZone.addEventListener(event, function (e) {
                            e.preventDefault();
                            this.classList.remove('border-primary', 'border-2');
                        });
                    });

                    dropZone.addEventListener('drop', function (e) {
                        e.preventDefault();
                        const files = e.dataTransfer.files;
                        if (files.length > 0) {
                            window.location.href = '{{ route("documentos.create") }}';
                        }
                    });
                }
            });

            function confirmarExclusao(event, mensagem) {
                if (!confirm(mensagem)) {
                    event.preventDefault();
                    return false;
                }
                return true;
            }

            // Script de Pesquisa Reativa para Documentos
            const searchInput = document.getElementById('documentSearch');
            const tableRows = document.querySelectorAll('.document-row');
            const noResults = document.getElementById('noResults');

            if (searchInput) {
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                    }
                });

                searchInput.addEventListener('keyup', function (e) {
                    const term = e.target.value.toLowerCase().trim();
                    let visibleCount = 0;

                    tableRows.forEach(row => {
                        // Pega o nome do documento
                        const nameElement = row.querySelector('.nome-documento');
                        const name = nameElement ? nameElement.textContent.toLowerCase() : '';

                        // Pega a localização física
                        const locationElement = row.querySelector('.localizacao-fisica');
                        const location = locationElement ? locationElement.textContent.toLowerCase() : '';

                        if (name.includes(term) || location.includes(term)) {
                            row.style.display = '';
                            visibleCount++;
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    // Mostra mensagem de "sem resultados" se necessário
                    if (visibleCount === 0 && tableRows.length > 0) {
                        noResults.classList.remove('d-none');
                    } else {
                        noResults.classList.add('d-none');
                    }
                });
            }
        </script>
    @endpush
@endsection