@extends('layouts.dashboard')

@section('title', 'Upload de Documento')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Upload de Documento</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('documentos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if(isset($documentoOriginal))
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Criando nova versão de: <strong>{{ $documentoOriginal->nome_documento }}</strong>
                        <input type="hidden" name="de_documento_id" value="{{ $documentoOriginal->id }}">
                    </div>
                @endif

                <div class="mb-3">
                    <label for="nome_documento" class="form-label">Nome do Documento *</label>
                    <input type="text" class="form-control" id="nome_documento" name="nome_documento"
                        value="{{ old('nome_documento', $documentoOriginal->nome_documento ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="data_documento" class="form-label">Data do Documento *</label>
                    <input type="date" class="form-control" id="data_documento" name="data_documento"
                        value="{{ old('data_documento', $documentoOriginal->data_documento ?? date('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label for="localizacao_fisica" class="form-label">Localização Física</label>
                    <input type="text" class="form-control" id="localizacao_fisica" name="localizacao_fisica"
                        value="{{ old('localizacao_fisica', $documentoOriginal->localizacao_fisica ?? '') }}">
                </div>

                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoria</label>
                    <select class="form-control" id="categoria_id" name="categoria_id">
                        <option value="">Selecione uma categoria</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('categoria_id', $documentoOriginal->categoria_id ?? '') == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="arquivo" class="form-label">Arquivo *</label>
                    <input type="file" class="form-control" id="arquivo" name="arquivo" required>
                    <div class="form-text">Formatos permitidos: PDF, DOCX, PNG, JPG. Tamanho máximo: 10MB.</div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('documentos.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </div>

                @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const fileInput = document.getElementById('arquivo');

                            const fileData = sessionStorage.getItem('uploadedFile');
                            const fileName = sessionStorage.getItem('uploadedFileName');
                            const fileType = sessionStorage.getItem('uploadedFileType');

                            if (fileData && fileInput) {
                                fetch(fileData)
                                    .then(res => res.blob())
                                    .then(blob => {
                                        const file = new File([blob], fileName, { type: fileType });

                                        const dataTransfer = new DataTransfer();
                                        dataTransfer.items.add(file);
                                        fileInput.files = dataTransfer.files;

                                        sessionStorage.clear();
                                    });
                            }
                        });
                    </script>
                @endpush

            </form>
        </div>
    </div>
@endsection