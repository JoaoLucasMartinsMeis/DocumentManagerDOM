@extends('layouts.dashboard')

@section('title', 'Upload de Documento')

@section('content')
<div class="container-fluid content-container">
    
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            
            <div class="text-center mb-4">
                <h1 class="h3 fw-bold text-dark mb-0">Upload de Documento</h1>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="mb-5">
                        <h6 class="fw-bold text-center mb-4">O que você deseja fazer?</h6>
                        <div class="row justify-content-center">
                            <div class="col-md-5 mb-3">
                                <div class="form-check text-center p-3 border rounded-3 hover-purple" style="cursor: pointer;">
                                    <input class="form-check-input" type="radio" name="tipo_upload" id="novo_documento" value="novo"
                                        {{ !isset($documentoOriginal) ? 'checked' : '' }}>
                                    <label class="form-check-label w-100" for="novo_documento" style="cursor: pointer;">
                                        <div class="mb-2">
                                            <i class="fas fa-plus-circle fa-2x text-purple mb-2"></i>
                                        </div>
                                        <strong class="d-block mb-1">Criar Novo Documento (v1)</strong>
                                        <small class="text-muted">Criar um documento completamente novo</small>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-5 mb-3">
                                <div class="form-check text-center p-3 border rounded-3 hover-purple" style="cursor: pointer;">
                                    <input class="form-check-input" type="radio" name="tipo_upload" id="nova_versao" value="versao"
                                        {{ isset($documentoOriginal) ? 'checked' : '' }}>
                                    <label class="form-check-label w-100" for="nova_versao" style="cursor: pointer;">
                                        <div class="mb-2">
                                            <i class="fas fa-code-branch fa-2x text-purple mb-2"></i>
                                        </div>
                                        <strong class="d-block mb-1">Adicionar Versão a Documento Existente</strong>
                                        <small class="text-muted">Atualizar um documento existente</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="wrapper-seletor" class="mb-4 p-3 bg-light border rounded" style="display: none;">
                        <label for="documento_selecionado" class="form-label fw-bold">Selecione o Documento Original:</label>
                        <select class="form-control" id="documento_selecionado">
                            <option value="">-- Buscar documento --</option>
                            @foreach($documentos as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->nome_documento }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Ao selecionar, os dados abaixo serão preenchidos automaticamente.</div>
                    </div>

                    <form action="{{ route('documentos.store') }}" method="POST" enctype="multipart/form-data" id="form-upload">
                        @csrf
                        
                        <input type="hidden" name="de_documento_id" id="de_documento_id" value="{{ $documentoOriginal->id ?? '' }}">

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nome_documento" class="form-label fw-bold text-secondary">Nome do Documento <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-file-alt text-purple"></i>
                                    </span>
                                    <input type="text" class="form-control input-purple-focus" id="nome_documento" name="nome_documento" required
                                        maxlength="50"
                                        value="{{ old('nome_documento', $documentoOriginal->nome_documento ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="data_documento" class="form-label fw-bold text-secondary">Data do Documento <span class="text-danger">*</span></label>
                                <input type="date" class="form-control input-purple-focus" id="data_documento" name="data_documento" required
                                    max="{{ date('Y-m-d') }}"
                                    value="{{ old('data_documento', isset($documentoOriginal) ? $documentoOriginal->data_documento->format('Y-m-d') : date('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="categoria_id" class="form-label fw-bold text-secondary">Categoria</label>
                                <select class="form-control input-purple-focus" id="categoria_id" name="categoria_id">
                                    <option value="">Sem categoria</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" 
                                            {{ old('categoria_id', $documentoOriginal->categoria_id ?? '') == $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->nome }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="localizacao_fisica" class="form-label fw-bold text-secondary">Localização Física</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-map-marker-alt text-purple"></i>
                                    </span>
                                    <input type="text" class="form-control input-purple-focus" id="localizacao_fisica" name="localizacao_fisica"
                                        value="{{ old('localizacao_fisica', $documentoOriginal->localizacao_fisica ?? '') }}"
                                        placeholder="Ex: Armário A, Gaveta 2">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="arquivo" class="form-label fw-bold text-secondary">Arquivo (Upload) <span class="text-danger">*</span></label>
                            <input type="file" class="form-control input-purple-focus" id="arquivo" name="arquivo" required>
                            <div class="form-text mt-2">
                                Formatos: PDF, DOCX, PNG, JPG (Máx 10MB). 
                                <span id="aviso-versao" class="text-primary fw-bold" style="display: none;">Este arquivo será salvo como a próxima versão do documento selecionado.</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('documentos.index') }}" class="btn btn-light border px-4">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-purple px-4" id="btn-salvar">
                                <i class="fas fa-upload me-2"></i>Salvar Documento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Redirecionar automaticamente após salvar
    document.addEventListener('DOMContentLoaded', function() {
        const formUpload = document.getElementById('form-upload');
        if (formUpload) {
            formUpload.addEventListener('submit', function() {
                // Mostrar feedback visual
                setTimeout(function() {
                    window.location.href = '{{ route('documentos.index') }}';
                }, 500);
            });
        }
    });
</script>

<style>
    /* Estilos Auxiliares para Create/Edit */
    :root {
        --purple-primary: #9370DB;
    }
    .text-purple { color: var(--purple-primary) !important; }
    
    .input-purple-focus:focus {
        border-color: var(--purple-primary);
        box-shadow: 0 0 0 0.25rem rgba(147, 112, 219, 0.25);
    }
    
    .hover-purple:hover {
        color: var(--purple-primary) !important;
        border-color: var(--purple-primary) !important;
    }
    
    .content-container {
        max-width: 1200px; 
        margin: 0 auto;
    }
    
    .btn-purple {
        background-color: var(--purple-primary);
        border-color: var(--purple-primary);
        color: white;
    }
    .btn-purple:hover {
        background-color: #7B68EE;
        border-color: #7B68EE;
    }
</style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Dados dos documentos para preenchimento rápido (JSON do PHP)
            // Usamos 'values' para garantir que seja um array limpo indexado
            const documentosDisponiveis = @json($documentos->values()); 

            // Elementos DOM
            const radioNovo = document.getElementById('novo_documento');
            const radioVersao = document.getElementById('nova_versao');
            const wrapperSeletor = document.getElementById('wrapper-seletor');
            const selectDocumento = document.getElementById('documento_selecionado');
            const hiddenId = document.getElementById('de_documento_id');
            const avisoVersao = document.getElementById('aviso-versao');
            const btnSalvar = document.getElementById('btn-salvar');

            // Campos do formulário
            const inputNome = document.getElementById('nome_documento');
            const inputData = document.getElementById('data_documento');
            const selectCategoria = document.getElementById('categoria_id');
            const inputLocal = document.getElementById('localizacao_fisica');

            // --- Lógica de Alternância (Novo vs Versão) ---
            function toggleMode() {
                if (radioVersao.checked) {
                    wrapperSeletor.style.display = 'block';
                    avisoVersao.style.display = 'inline';
                    btnSalvar.innerHTML = '<i class="fas fa-code-branch me-1"></i> Criar Nova Versão';
                } else {
                    wrapperSeletor.style.display = 'none';
                    avisoVersao.style.display = 'none';
                    btnSalvar.innerHTML = '<i class="fas fa-save me-1"></i> Salvar Documento';
                    
                    // Limpar formulário se voltar para "Novo" (Opcional, mas recomendado)
                    limparFormulario(); 
                }
            }

            // --- Lógica de Seleção de Documento ---
            selectDocumento.addEventListener('change', function() {
                const docId = this.value;
                if (!docId) return;

                // Procura o documento no JSON
                // == solto para pegar string vs int
                const doc = documentosDisponiveis.find(d => d.id == docId);

                if (doc) {
                    // Preenche campos
                    hiddenId.value = doc.id;
                    inputNome.value = doc.nome_documento;
                    inputLocal.value = doc.localizacao_fisica || '';
                    
                    // Formata data (vem como string do banco, ex: 2023-01-01 00:00:00)
                    if (doc.data_documento) {
                        inputData.value = doc.data_documento.split('T')[0].split(' ')[0];
                    }

                    // Trava Categoria (Requisito: não pode mudar)
                    selectCategoria.value = doc.categoria_id || '';
                    travarCategoria(true);
                }
            });

            function travarCategoria(travado) {
                if (travado) {
                    // Visualmente desabilitado, mas enviável
                    selectCategoria.style.pointerEvents = 'none'; 
                    selectCategoria.style.backgroundColor = '#e9ecef'; 
                } else {
                    selectCategoria.style.pointerEvents = 'auto';
                    selectCategoria.style.backgroundColor = '';
                }
            }

            function limparFormulario() {
                hiddenId.value = '';
                // Não limpamos Nome e Arquivo aqui para não estragar o Drag and Drop
                // inputNome.value = ''; 
                // inputData.value = '{{ date("Y-m-d") }}';
                inputLocal.value = '';
                selectCategoria.value = '';
                selectDocumento.value = '';
                travarCategoria(false);
            }

            // Event Listeners
            radioNovo.addEventListener('change', toggleMode);
            radioVersao.addEventListener('change', toggleMode);

            // Inicialização (Caso de edição ou erro de validação)
            toggleMode();
        });

        document.addEventListener('DOMContentLoaded', function() {
        const inputArquivo = document.querySelector('input[name="arquivo"]');
        const inputNome = document.querySelector('input[name="nome_documento"]');
        
        if (inputArquivo && inputNome) {
            inputArquivo.addEventListener('change', function(e) {
                if (this.files.length > 0) {
                    const fileName = this.files[0].name;
                    // Se o campo de nome estiver vazio, preenche com o nome do arquivo (sem extensão)
                    if (!inputNome.value.trim()) {
                        inputNome.value = fileName.replace(/\.[^/.]+$/, "");
                        console.log('Nome preenchido automaticamente:', inputNome.value);
                    }
                    
                    // Feedback visual
                    this.style.borderColor = '#9370DB';
                    setTimeout(() => this.style.borderColor = '', 2000);
                }
            });
        }
        
        // Verificar se há arquivo no sessionStorage (fallback)
        setTimeout(function() {
            const pendingName = sessionStorage.getItem('pendingUploadName');
            if (pendingName && inputNome && !inputNome.value.trim()) {
                inputNome.value = pendingName.replace(/\.[^/.]+$/, "");
                sessionStorage.removeItem('pendingUploadName');
                console.log('Nome preenchido via sessionStorage fallback');
            }
        }, 500);
    }); 
    </script>
    @vite(['resources/js/documentos.js'])
    @endpush
@endsection