<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Documentos</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #9370DB; padding-bottom: 20px; }
        .header h1 { color: #333; margin: 0; font-size: 24px; }
        .header .subtitle { color: #666; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #9370DB; color: white; text-align: left; padding: 10px; font-weight: 600; }
        td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        .badge { background: #e9ecef; padding: 3px 8px; border-radius: 10px; font-size: 11px; }
        .footer { margin-top: 40px; text-align: center; color: #666; font-size: 11px; border-top: 1px solid #ddd; padding-top: 10px; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Documentos</h1>
        <div class="subtitle">
            Gerado em: {{ $data_geracao }} | Usuário: {{ $usuario }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Tamanho</th>
                <th>Categoria</th>
                <th>Data Documento</th>
                <th>Data Cadastro</th>
                <th>Localização</th>
            </tr>
        </thead>
        <tbody>
            @foreach($documentos as $documento)
            <tr>
                <td>{{ $documento->nome_documento }}</td>
                <td><span class="badge">{{ strtoupper($documento->extensao) }}</span></td>
                <td>{{ $documento->tamanhoFormatado() }}</td>
                <td>{{ $documento->categoria->nome ?? 'Sem categoria' }}</td>
                <td>{{ $documento->dataFormatada('data_documento') }}</td>
                <td>{{ $documento->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $documento->localizacao_fisica ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total de documentos: {{ $documentos->count() }} | 
        DOM Documents &copy; {{ date('Y') }}
    </div>
</body>
</html>