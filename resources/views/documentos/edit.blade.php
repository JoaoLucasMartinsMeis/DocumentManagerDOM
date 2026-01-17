@extends('layouts.dashboard')

@section('title', 'Editar Documento')

@section('content')
<div class="container-fluid content-container">
    
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 fw-bold text-dark mb-0">Editar Documento</h1>
                <a href="{{ route('documentos.index') }}" class="btn btn-light text-muted border hover-purple">
                    <i class="fas fa-arrow-left me-1"></i> Voltar
                </a>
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
                    
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning mb-4 rounded-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Atenção:</strong> Aqui você edita apenas as informações do documento. 
                        Para alterar o arquivo, vá em "Novo Documento" e selecione "Nova Versão".
                    </div>

                    <form action="{{ route('documentos.update', $documento->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nome_documento" class="form-label fw-bold text-secondary">Nome do Documento <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-file-alt text-purple"></i>
                                </span>
                                <input type="text" class="form-control input-purple-focus" id="nome_documento" name="nome_documento" 
                                    value="{{ old('nome_documento', $documento->nome_documento) }}" maxlength="50" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="data_documento" class="form-label fw-bold text-secondary">Data do Documento <span class="text-danger">*</span></label>
                                <input type="date" class="form-control input-purple-focus" id="data_documento" name="data_documento" 
                                    max="{{ date('Y-m-d') }}"
                                    value="{{ old('data_documento', $documento->data_documento->format('Y-m-d')) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="categoria_id" class="form-label fw-bold text-secondary">Categoria</label>
                                <select class="form-control input-purple-focus" id="categoria_id" name="categoria_id">
                                    <option value="">Sem categoria</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" 
                                            {{ old('categoria_id', $documento->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->nome }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="localizacao_fisica" class="form-label fw-bold text-secondary">Localização Física</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-map-marker-alt text-purple"></i>
                                </span>
                                <input type="text" class="form-control input-purple-focus" id="localizacao_fisica" name="localizacao_fisica" 
                                    value="{{ old('localizacao_fisica', $documento->localizacao_fisica) }}">
                            </div>
                        </div>

                        <div class="alert bg-purple-light text-dark border-0 d-flex align-items-center mb-4 rounded-3 p-3">
                            <i class="fas fa-info-circle text-purple me-3 fa-lg"></i>
                            <div class="small">
                                <strong>Versão Atual:</strong> {{ $documento->versoes->count() }}<br>
                                <strong>Última Atualização:</strong> {{ $documento->updated_at->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('documentos.index') }}" class="btn btn-light border px-4">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-purple px-4">
                                <i class="fas fa-sync-alt me-2"></i> Atualizar Informações
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos Auxiliares para Create/Edit */
    :root {
        --purple-primary: #9370DB;
        --purple-light: #F3F0FA;
    }
    .text-purple { color: var(--purple-primary) !important; }
    .bg-purple-light { background-color: var(--purple-light) !important; }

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
@endsection