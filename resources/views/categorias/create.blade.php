@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nova Categoria</h1>

    {{-- Exibir erros de validação --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nome" class="form-label">Nome da Categoria</label>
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

        <button type="submit" class="btn btn-primary">
            Salvar
        </button>

        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
            Voltar
        </a>
    </form>
</div>
@endsection
