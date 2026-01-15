@extends('layouts.dashboard')

@section('title', 'Documentos')

@push('styles')
    <style>
        /* Estilos específicos da página de documentos */

        .dropdown-menu {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: none;
            border-radius: 10px;
            padding: 8px 0;
        }

        .dropdown-item {
            padding: 10px 20px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background-color: rgba(147, 112, 219, 0.1);
            color: var(--color-primary);
        }

        /* Ajuste para os botões de ação */
        .btn-sm {
            padding: 6px 12px;
        }

        .document-row {
            transition: var(--transition);
            cursor: pointer;
        }

        .document-row:hover {
            background-color: rgba(147, 112, 219, 0.05);
        }

        .document-icon {
            font-size: 1.8rem;
        }

        .document-actions {
            opacity: 0;
            transition: var(--transition);
        }

        .document-row:hover .document-actions {
            opacity: 1;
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

        /* Dropdown de ordenação */
        .ordenacao-dropdown {
            position: relative;
            display: inline-block;
        }

        .ordenacao-opcoes {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            box-shadow: var(--box-shadow-hover);
            z-index: 1;
            border-radius: var(--border-radius);
            overflow: hidden;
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
        }

        .ordenacao-item:hover {
            background-color: var(--color-gray-100);
            color: var(--color-primary);
        }
    </style>
@endpush

@section('content')
<div class="page-header mb-5">
    <h1 class="page-title">Meus Documentos</h1>

    <div class="d-flex gap-3 align-items-center">
        <!-- Dropdown de Ordenação -->
        <div class="ordenacao-dropdown">
            <button class="btn btn-outline-purple" id="btn-ordenar">
                <i class="fas fa-sort me-2"></i>Listar
                <i class="fas fa-chevron-down ms-2"></i>
            </button>
            <div class="ordenacao-opcoes card mt-2" id="ordenar-opcoes">
                <div class="card-body p-0">
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'created_at_desc']) }}"
                        class="ordenacao-item">
                        <i class="fas fa-calendar-plus me-2"></i>Data de Cadastro (Recente)
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'created_at_asc']) }}" class="ordenacao-item">
                        <i class="fas fa-calendar-minus me-2"></i>Data de Cadastro (Antigo)
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'data_documento_desc']) }}"
                        class="ordenacao-item">
                        <i class="fas fa-file-signature me-2"></i>Data do Documento (Recente)
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'data_documento_asc']) }}"
                        class="ordenacao-item">
                        <i class="fas fa-file-contract me-2"></i>Data do Documento (Antigo)
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'nome_asc']) }}" class="ordenacao-item">
                        <i class="fas fa-sort-alpha-down me-2"></i>Ordem Alfabética (A-Z)
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'nome_desc']) }}" class="ordenacao-item">
                        <i class="fas fa-sort-alpha-up me-2"></i>Ordem Alfabética (Z-A)
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'tamanho_asc']) }}" class="ordenacao-item">
                        <i class="fas fa-sort-numeric-down me-2"></i>Tamanho (Menor-Maior)
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['ordenar' => 'tamanho_desc']) }}" class="ordenacao-item">
                        <i class="fas fa-sort-numeric-up me-2"></i>Tamanho (Maior-Menor)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Zona de Drag and Drop -->
<div class="card mb-4" id="drop-zone">
    <div class="card-body text-center py-4">
        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
        <h5>Arraste e solte arquivos aqui</h5>
        <p class="text-muted mb-0">Solte arquivos para iniciar o upload</p>
    </div>
</div>

<!-- Lista de Documentos -->
@if($documentos->count() > 0)
    <div class="card">
        <div class="card-header bg-transparent">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted">
                        <i class="fas fa-file-alt me-1"></i>
                        {{ $documentos->total() }} documento(s)
                    </span>
                </div>
                <div class="text-muted">
                    Página {{ $documentos->currentPage() }} de {{ $documentos->lastPage() }}
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr class="bg-light">
                            <th style="width: 50px;"></th>
                            <th>Nome do Documento</th>
                            <th style="width: 120px;">Tamanho</th>
                            <th style="width: 150px;">Categoria</th>
                            <th style="width: 120px;">Data Doc.</th>
                            <th style="width: 150px;">Cadastrado em</th>
                            <th style="width: 80px;" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documentos as $documento)
                            <tr class="document-row align-middle">
                                <!-- Ícone -->
                                <td class="text-center">
                                    <span class="document-icon">{{ $documento->icone() }}</span>
                                </td>

                                <!-- Nome -->
                                <td>
                                    <div>
                                        <strong class="d-block">{{ $documento->nome_documento }}</strong>
                                        <small class="text-muted">
                                            {{ strtoupper($documento->extensao) }}
                                            @if($documento->localizacao_fisica)
                                                • {{ $documento->localizacao_fisica }}
                                            @endif
                                        </small>
                                    </div>
                                </td>

                                <!-- Tamanho -->
                                <td>
                                    <span class="badge bg-light text-dark px-3 py-2">
                                        {{ $documento->tamanhoFormatado() }}
                                    </span>
                                </td>

                                <!-- Categoria -->
                                <td>
                                    @if($documento->categoria)
                                        <span class="badge-category">{{ $documento->categoria->nome }}</span>
                                    @else
                                        <span class="text-muted">Sem categoria</span>
                                    @endif
                                </td>

                                <!-- Data do Documento -->
                                <td>
                                    {{ $documento->dataFormatada('data_documento') }}
                                </td>

                                <!-- Data de Cadastro -->
                                <td>
                                    <small class="text-muted">
                                        {{ $documento->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </td>

                                <!-- Ações -->
                                <td class="text-end document-actions">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary border-0" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <!-- Abrir -->
                                            @if($documento->podeVisualizar())
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('documentos.show', $documento) }}"
                                                        target="_blank">
                                                        <i class="fas fa-eye me-2"></i>Abrir
                                                    </a>
                                                </li>
                                            @endif

                                            <!-- Download -->
                                            <li>
                                                <a class="dropdown-item" href="{{ route('documentos.download', $documento) }}">
                                                    <i class="fas fa-download me-2"></i>Download
                                                </a>
                                            </li>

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
                                </td>
                            </tr>

                            <!-- Modal: Histórico de Versões -->
                            @include('documentos.modals.versoes', ['documento' => $documento])

                            <!-- Modal: Informações -->
                            @include('documentos.modals.info', ['documento' => $documento])

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paginação -->
        @if($documentos->hasPages())
            <div class="card-footer bg-transparent">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Mostrando {{ $documentos->firstItem() }} a {{ $documentos->lastItem() }} de {{ $documentos->total() }}
                    </div>
                    <div>
                        {{ $documentos->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@else
    <!-- Estado Vazio -->
    <div class="card">
        <div class="card-body empty-state">
            <i class="fas fa-folder-open empty-state-icon"></i>
            <h4 class="text-muted mb-3">Nenhum documento encontrado</h4>
            <p class="text-muted mb-4">
                Comece fazendo upload do seu primeiro documento!
            </p>
            <a href="{{ route('documentos.create') }}" class="btn btn-purple btn-lg">
                <i class="fas fa-upload me-2"></i>Upload do Primeiro Documento
            </a>
        </div>
    </div>
@endif

@push('scripts')
    <script src="{{ asset('js/documentos.js') }}" defer></script>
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
    </script>
@endpush