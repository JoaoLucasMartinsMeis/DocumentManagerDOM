@extends('layouts.dashboard') <!-- MUDAR AQUI TAMBÉM -->

@section('title', 'Nova Categoria')

@section('content')
<div class="card mx-auto" style="max-width: 600px;">
    <div class="card-header">
        <h5 class="card-title mb-0">Nova Categoria</h5>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categorias.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nome" class="form-label">Nome da Categoria *</label>
                <input
                    type="text"
                    name="nome"
                    id="nome"
                    class="form-control"
                    value="{{ old('nome') }}"
                    placeholder="Ex: RH, Financeiro, Jurídico"
                    required
                >
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-purple">
                    <i class="fas fa-save me-2"></i>Salvar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection